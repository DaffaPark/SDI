package pengendali

import (
	"service_cuti/internal/layanan"
	"service_cuti/internal/model"
	"strconv"
	"time"
    "log"
	"github.com/gofiber/fiber/v2"
)

type CutiPengendali struct {
	layanan *layanan.CutiLayanan
}

func NewCutiPengendali(layanan *layanan.CutiLayanan) *CutiPengendali {
	return &CutiPengendali{layanan: layanan}
}

type BuatPengajuanReq struct {
	IDPegawai  uint     `json:"id_pegawai"`   // <-- tambahkan ini
	Tanggal    string   `json:"tanggal"`
	Jenis      uint     `json:"jenis"`
	IDKategori uint     `json:"id_kategori"`
	Keterangan string   `json:"keterangan"`
	Approvers  []uint   `json:"approvers"`
}

func (p *CutiPengendali) BuatPengajuan(c *fiber.Ctx) error {
	 var req BuatPengajuanReq
    if err := c.BodyParser(&req); err != nil {
        return c.Status(400).JSON(fiber.Map{"pesan": "Format request tidak valid"})
    }
    if req.IDPegawai == 0 {
        return c.Status(400).JSON(fiber.Map{"pesan": "ID pegawai wajib diisi"})
    }

	tgl, err := time.Parse("2006-01-02", req.Tanggal)
	if err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Format tanggal salah"})
	}

	pengajuan := &model.PengajuanCuti{
		TanggalCuti: tgl,
		Tahun:       uint(tgl.Year()),
		Jenis:       req.Jenis,
		IDKategori:  req.IDKategori,
		Keterangan:  req.Keterangan,
	}

	if err := p.layanan.BuatPengajuan(req.IDPegawai, pengajuan, req.Approvers); err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": err.Error()})
	}
	return c.Status(201).JSON(pengajuan)
}

func (p *CutiPengendali) AmbilPengajuanSaya(c *fiber.Ctx) error {
    idPegawaiStr := c.Query("id_pegawai")
    idPegawai, err := strconv.ParseUint(idPegawaiStr, 10, 32)
    if err != nil || idPegawai == 0 {
        return c.Status(400).JSON(fiber.Map{"pesan": "ID pegawai tidak valid"})
    }
    pengajuan, err := p.layanan.AmbilPengajuanPegawai(uint(idPegawai))
    if err != nil {
        return c.Status(500).JSON(fiber.Map{"pesan": "Gagal mengambil data"})
    }
    return c.JSON(pengajuan)
}

type ApprovalReq struct {
    IDApprover uint   `json:"id_approver"`
    Catatan    string `json:"catatan"`
}

func (p *CutiPengendali) SetujuiApproval(c *fiber.Ctx) error {
    idApprovalStr := c.Params("id")
    idApproval, _ := strconv.ParseUint(idApprovalStr, 10, 32)

    var req ApprovalReq
    if err := c.BodyParser(&req); err != nil {
        log.Printf("DEBUG SetujuiApproval - Gagal parsing body: %v", err)
        return c.Status(400).JSON(fiber.Map{"pesan": "Format request tidak valid", "error": err.Error()})
    }

    // 🔍 Debug: lihat data yang diterima
    log.Printf("DEBUG SetujuiApproval - Diterima: id_approval=%d, id_approver=%d, catatan=%s",
        idApproval, req.IDApprover, req.Catatan)

    if req.IDApprover == 0 {
        log.Printf("DEBUG SetujuiApproval - id_approver kosong")
        return c.Status(400).JSON(fiber.Map{"pesan": "ID approver wajib diisi"})
    }

    var catatan *string
    if req.Catatan != "" {
        catatan = &req.Catatan
    }

    if err := p.layanan.SetujuiApproval(uint(idApproval), req.IDApprover, catatan); err != nil {
        log.Printf("DEBUG SetujuiApproval - Layanan error: %v", err)
        return c.Status(400).JSON(fiber.Map{"pesan": err.Error()})
    }

    return c.JSON(fiber.Map{"pesan": "Pengajuan disetujui"})
}

func (p *CutiPengendali) TolakApproval(c *fiber.Ctx) error {
    idApprovalStr := c.Params("id")
    idApproval, _ := strconv.ParseUint(idApprovalStr, 10, 32)

    var req ApprovalReq
    if err := c.BodyParser(&req); err != nil {
        return c.Status(400).JSON(fiber.Map{"pesan": "Format request tidak valid"})
    }
    if req.IDApprover == 0 {
        return c.Status(400).JSON(fiber.Map{"pesan": "ID approver wajib diisi"})
    }

    var catatan *string
    if req.Catatan != "" {
        catatan = &req.Catatan
    }

    if err := p.layanan.TolakApproval(uint(idApproval), req.IDApprover, catatan); err != nil {
        return c.Status(400).JSON(fiber.Map{"pesan": err.Error()})
    }
    return c.JSON(fiber.Map{"pesan": "Pengajuan ditolak"})
}