package pengendali

import (
	"log"
	"service_cuti/internal/layanan"
	"service_cuti/internal/middleware"
	"service_cuti/internal/model"
	"strconv"
	"time"

	"github.com/gofiber/fiber/v2"
)

type CutiPengendali struct {
	layanan *layanan.CutiLayanan
	chain   *layanan.ApprovalChainLayanan
}

func NewCutiPengendali(l *layanan.CutiLayanan, chain *layanan.ApprovalChainLayanan) *CutiPengendali {
	return &CutiPengendali{layanan: l, chain: chain}
}

func (p *CutiPengendali) BuatPengajuan(c *fiber.Ctx) error {
	var req struct {
		IDPegawai      uint   `json:"id_pegawai"`
		Jenis          int    `json:"jenis"` // 1 = tahunan, 2 = besar
		TanggalMulai   string `json:"tanggal_mulai"`
		TanggalSelesai string `json:"tanggal_selesai"`
		TotalHari      int    `json:"total_hari"`
		Keterangan     string `json:"keterangan"`
		Approvers      []uint `json:"approvers"` // daftar approver dari Laravel
	}
	if err := c.BodyParser(&req); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Format tidak valid"})
	}
	tglMulai, err := time.Parse("2006-01-02", req.TanggalMulai)
	if err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Format tanggal_mulai tidak valid, gunakan YYYY-MM-DD"})
	}
	tglSelesai, err := time.Parse("2006-01-02", req.TanggalSelesai)
	if err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Format tanggal_selesai tidak valid, gunakan YYYY-MM-DD"})
	}

	// Konversi jenis cuti
	jenisCuti := "tahunan"
	if req.Jenis == 2 {
		jenisCuti = "besar"
	}

	var approvers []uint
	if len(req.Approvers) > 0 {
		// Gunakan approvers yang dikirim dari Laravel
		approvers = req.Approvers
	} else {
		// Fallback: generate approval chain jika tidak ada approvers
		claims := c.Locals("claims").(*middleware.Claims)
		unitPengaju := uint(1) // TODO: ambil dari service_pegawai nanti
		levelPengaju := claims.Level
		var err error
		approvers, err = p.chain.GenerateApprovalChain(levelPengaju, unitPengaju)
		if err != nil {
			return c.Status(400).JSON(fiber.Map{"pesan": "Gagal menentukan approval chain: " + err.Error()})
		}
	}

	pengajuan := &model.CutiPengajuan{
		IDPegawai:            req.IDPegawai,
		JenisCuti:            jenisCuti,
		TanggalMulai:         tglMulai,
		TanggalSelesai:       tglSelesai,
		LamaHari:             req.TotalHari,
		Alasan:               req.Keterangan,
		StatusApprovalAtasan: "pending",
		StatusApprovalSDI:    "pending",
		StatusKeseluruhan:    "pending",
		SisaCuti:             req.TotalHari,
	}
	if err := p.layanan.BuatPengajuan(req.IDPegawai, pengajuan, approvers); err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": err.Error()})
	}
	return c.Status(201).JSON(pengajuan)
}

// ========== Method lain (tidak diubah, hanya disertakan agar lengkap) ==========
func (p *CutiPengendali) AmbilPengajuanSaya(c *fiber.Ctx) error {
	idPegawaiStr := c.Query("id_pegawai")
	log.Println("AmbilPengajuanSaya: raw id_pegawai =", idPegawaiStr)
	if idPegawaiStr == "" {
		return c.Status(400).JSON(fiber.Map{"pesan": "Parameter id_pegawai wajib diisi"})
	}
	idPegawai, err := strconv.ParseUint(idPegawaiStr, 10, 32)
	if err != nil {
		log.Println("Parse error:", err)
		return c.Status(400).JSON(fiber.Map{"pesan": "ID pegawai tidak valid"})
	}
	log.Println("AmbilPengajuanSaya: parsed id =", idPegawai)
	list, err := p.layanan.AmbilPengajuanPegawai(uint(idPegawai))
	if err != nil {
		log.Println("Database error:", err)
		return c.Status(500).JSON(fiber.Map{"pesan": err.Error()})
	}
	log.Printf("AmbilPengajuanSaya: found %d records", len(list))
	return c.JSON(list)
}
func (p *CutiPengendali) AmbilPengajuanByID(c *fiber.Ctx) error {
	id, _ := strconv.ParseUint(c.Params("id"), 10, 32)
	if id == 0 {
		return c.Status(400).JSON(fiber.Map{"pesan": "ID pengajuan tidak valid"})
	}
	data, err := p.layanan.AmbilPengajuanByID(uint(id))
	if err != nil {
		return c.Status(404).JSON(fiber.Map{"pesan": "Pengajuan tidak ditemukan"})
	}
	return c.JSON(data)
}

func (p *CutiPengendali) SetujuiApproval(c *fiber.Ctx) error {
	id, _ := strconv.ParseUint(c.Params("id"), 10, 32)
	claims := c.Locals("claims").(*middleware.Claims)
	var req struct {
		Catatan *string `json:"catatan"`
	}
	if err := c.BodyParser(&req); err != nil {
		// Meskipun body opsional, jika ada dan formatnya salah, kita tangani
		return c.Status(400).JSON(fiber.Map{"pesan": "Format body tidak valid"})
	}
	if err := p.layanan.SetujuiApproval(uint(id), claims.PegawaiID, req.Catatan); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": err.Error()})
	}
	return c.JSON(fiber.Map{"pesan": "Berhasil disetujui"})
}

func (p *CutiPengendali) TolakApproval(c *fiber.Ctx) error {
	id, _ := strconv.ParseUint(c.Params("id"), 10, 32)
	claims := c.Locals("claims").(*middleware.Claims)
	var req struct {
		Catatan *string `json:"catatan"`
	}
	if err := c.BodyParser(&req); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Format body tidak valid"})
	}
	if err := p.layanan.TolakApproval(uint(id), claims.PegawaiID, req.Catatan); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": err.Error()})
	}
	return c.JSON(fiber.Map{"pesan": "Berhasil ditolak"})
}

func (p *CutiPengendali) BuatPengambilan(c *fiber.Ctx) error {
	var req struct {
		IDPengajuan uint   `json:"id_pengajuan"`
		TanggalCuti string `json:"tanggal_cuti"`
	}
	if err := c.BodyParser(&req); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Format tidak valid"})
	}
	claims := c.Locals("claims").(*middleware.Claims)
	tgl, err := time.Parse("2006-01-02", req.TanggalCuti)
	if err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Format tanggal_cuti tidak valid, gunakan YYYY-MM-DD"})
	}
	err = p.layanan.BuatPengambilan(claims.PegawaiID, req.IDPengajuan, tgl)
	if err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": err.Error()})
	}
	return c.JSON(fiber.Map{"pesan": "Cuti berhasil diambil"})
}

func (p *CutiPengendali) AmbilPengambilan(c *fiber.Ctx) error {
	idPegawaiStr := c.Query("id_pegawai")
	idPegawai, err := strconv.ParseUint(idPegawaiStr, 10, 32)
	if err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Parameter id_pegawai tidak valid"})
	}
	list, err := p.layanan.AmbilPengambilanPegawai(uint(idPegawai))
	if err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": "Gagal mengambil data"})
	}
	return c.JSON(list)
}

func (p *CutiPengendali) UpdateStatusPengambilan(c *fiber.Ctx) error {
	id, err := strconv.ParseUint(c.Params("id"), 10, 32)
	if err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "ID pengambilan tidak valid"})
	}
	var req struct {
		Status string `json:"status"`
	}
	if err := c.BodyParser(&req); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Format tidak valid"})
	}
	if err := p.layanan.UpdateStatusPengambilan(uint(id), req.Status); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": err.Error()})
	}
	return c.JSON(fiber.Map{"pesan": "Status pengambilan diperbarui"})
}

func (p *CutiPengendali) AmbilSisaCuti(c *fiber.Ctx) error {
	idPegawaiStr := c.Query("id_pegawai")
	tahunStr := c.Query("tahun", strconv.Itoa(time.Now().Year()))
	idPegawai, err := strconv.ParseUint(idPegawaiStr, 10, 32)
	if err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Parameter id_pegawai tidak valid"})
	}
	tahun, err := strconv.Atoi(tahunStr)
	if err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Parameter tahun tidak valid"})
	}
	sisa, err := p.layanan.HitungSisaCuti(uint(idPegawai), uint(tahun))
	if err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": err.Error()})
	}
	return c.JSON(fiber.Map{"sisa": sisa})
}

func (p *CutiPengendali) AmbilApprovalPending(c *fiber.Ctx) error {
	claims := c.Locals("claims").(*middleware.Claims)
	list, err := p.layanan.AmbilApprovalByApprover(claims.PegawaiID)
	if err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": err.Error()})
	}
	return c.JSON(list)
}

func (p *CutiPengendali) AmbilApprovalByID(c *fiber.Ctx) error {
	id, _ := strconv.ParseUint(c.Params("id"), 10, 32)
	if id == 0 {
		return c.Status(400).JSON(fiber.Map{"pesan": "ID approval tidak valid"})
	}
	data, err := p.layanan.AmbilApprovalByID(uint(id))
	if err != nil {
		return c.Status(404).JSON(fiber.Map{"pesan": "Approval tidak ditemukan"})
	}
	return c.JSON(data)
}

func (p *CutiPengendali) AmbilSemuaPengajuan(c *fiber.Ctx) error {
	status := c.Query("status")
	bulan, err := strconv.Atoi(c.Query("bulan", "0"))
	if err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Parameter bulan tidak valid"})
	}
	tahun, err := strconv.Atoi(c.Query("tahun", "0"))
	if err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Parameter tahun tidak valid"})
	}
	list, err := p.layanan.AmbilSemuaPengajuan(status, bulan, tahun)
	if err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": err.Error()})
	}
	// Standarisasi response agar selalu dalam bentuk object
	return c.JSON(fiber.Map{"data": list})
}

func (p *CutiPengendali) UpdateStatusPengajuan(c *fiber.Ctx) error {
	id, err := strconv.ParseUint(c.Params("id"), 10, 32)
	if err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "ID pengajuan tidak valid"})
	}
	var req struct {
		Status string `json:"status"`
	}
	if err := c.BodyParser(&req); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Format tidak valid"})
	}
	err = p.layanan.UpdateStatusPengajuan(uint(id), req.Status)
	if err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": err.Error()})
	}
	return c.JSON(fiber.Map{"pesan": "Status diperbarui"})
}
