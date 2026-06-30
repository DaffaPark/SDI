package pengendali

import (
	"service_absensi/internal/layanan"
	"service_absensi/internal/middleware"
	"service_absensi/internal/model"
	"strconv"

	"github.com/gofiber/fiber/v2"
)

type AbsensiAdminPengendali struct {
	layanan *layanan.AbsensiAdminLayanan
}

func NewAbsensiAdminPengendali(layanan *layanan.AbsensiAdminLayanan) *AbsensiAdminPengendali {
	return &AbsensiAdminPengendali{layanan: layanan}
}

func (p *AbsensiAdminPengendali) AmbilSemua(c *fiber.Ctx) error {
	idUnitStr := c.Query("id_unit")
	bulanStr := c.Query("bulan")
	tahunStr := c.Query("tahun")
	cari := c.Query("cari") // <-- tambahkan

	idUnit, _ := strconv.ParseUint(idUnitStr, 10, 32)
	bulan, _ := strconv.Atoi(bulanStr)
	tahun, _ := strconv.Atoi(tahunStr)

	if bulan == 0 || tahun == 0 {
		return c.Status(400).JSON(fiber.Map{"pesan": "Bulan dan tahun wajib diisi"})
	}

	absensi, err := p.layanan.AmbilSemuaAdmin(uint(idUnit), bulan, tahun, cari)
	if err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": "Gagal mengambil data absensi"})
	}
	return c.JSON(absensi)
}

func (p *AbsensiAdminPengendali) Update(c *fiber.Ctx) error {
	id, _ := strconv.ParseUint(c.Params("id"), 10, 32)
	claims := c.Locals("claims").(*middleware.Claims)

	var data map[string]interface{}
	if err := c.BodyParser(&data); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Format data tidak valid"})
	}

	if err := p.layanan.Update(uint(id), claims.PegawaiID, data); err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": "Gagal mengupdate absensi"})
	}
	return c.JSON(fiber.Map{"pesan": "Absensi berhasil diperbarui"})
}

func (p *AbsensiAdminPengendali) Hapus(c *fiber.Ctx) error {
	id, _ := strconv.ParseUint(c.Params("id"), 10, 32)
	if err := p.layanan.Hapus(uint(id)); err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": "Gagal menghapus absensi"})
	}
	return c.SendStatus(fiber.StatusNoContent)
}

func (p *AbsensiAdminPengendali) TambahManual(c *fiber.Ctx) error {
	var req model.Absensi
	if err := c.BodyParser(&req); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Format data tidak valid"})
	}
	if err := p.layanan.TambahManual(&req); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": err.Error()})
	}
	return c.Status(201).JSON(req)
}
