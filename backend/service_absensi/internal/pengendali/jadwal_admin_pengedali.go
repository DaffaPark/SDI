package pengendali

import (
	"service_absensi/internal/layanan"
	"service_absensi/internal/model"
	"strconv"
	"time"

	"github.com/gofiber/fiber/v2"
)

type JadwalAdminPengendali struct {
	layanan *layanan.JadwalLayanan
}

func NewJadwalAdminPengendali(layanan *layanan.JadwalLayanan) *JadwalAdminPengendali {
	return &JadwalAdminPengendali{layanan: layanan}
}

type BatchJadwalReq struct {
	Jadwal []struct {
		IDPegawai uint   `json:"id_pegawai"`
		Tanggal   string `json:"tanggal"`
		IDShift   uint   `json:"id_shift"`
	} `json:"jadwal"`
}

func (p *JadwalAdminPengendali) BuatBatch(c *fiber.Ctx) error {
	var req BatchJadwalReq
	if err := c.BodyParser(&req); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Format data tidak valid"})
	}

	var jadwal []model.Jadwal
	for _, item := range req.Jadwal {
		tgl, err := time.Parse("2006-01-02", item.Tanggal)
		if err != nil {
			return c.Status(400).JSON(fiber.Map{"pesan": "Format tanggal salah: " + item.Tanggal})
		}
		jadwal = append(jadwal, model.Jadwal{
			IDPegawai: item.IDPegawai,
			Tanggal:   tgl,
			IDShift:   item.IDShift,
		})
	}

	if err := p.layanan.BuatBatch(jadwal); err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": "Gagal menyimpan jadwal"})
	}
	return c.Status(201).JSON(fiber.Map{"pesan": "Jadwal berhasil disimpan"})
}

func (p *JadwalAdminPengendali) AmbilSemua(c *fiber.Ctx) error {
	idUnitStr := c.Query("id_unit")
	bulanStr := c.Query("bulan")
	tahunStr := c.Query("tahun")

	idUnit, _ := strconv.ParseUint(idUnitStr, 10, 32)
	bulan, _ := strconv.Atoi(bulanStr)
	tahun, _ := strconv.Atoi(tahunStr)

	if bulan == 0 || tahun == 0 {
		return c.Status(400).JSON(fiber.Map{"pesan": "Bulan dan tahun wajib diisi"})
	}

	jadwal, err := p.layanan.AmbilSemuaAdmin(uint(idUnit), bulan, tahun)
	if err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": "Gagal mengambil jadwal"})
	}
	return c.JSON(jadwal)
}

func (p *JadwalAdminPengendali) Hapus(c *fiber.Ctx) error {
	idPegawaiStr := c.Query("id_pegawai")
	tanggal := c.Query("tanggal")

	idPegawai, err := strconv.ParseUint(idPegawaiStr, 10, 32)
	if err != nil || tanggal == "" {
		return c.Status(400).JSON(fiber.Map{"pesan": "Parameter tidak lengkap"})
	}

	if err := p.layanan.HapusJadwal(uint(idPegawai), tanggal); err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": "Gagal menghapus jadwal"})
	}
	return c.SendStatus(fiber.StatusNoContent)
}