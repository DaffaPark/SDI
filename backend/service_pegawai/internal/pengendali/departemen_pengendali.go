package pengendali

import (
	"service_pegawai/internal/layanan"
	"service_pegawai/internal/model"
	"strconv"

	"github.com/gofiber/fiber/v2"
)

type DepartemenPengendali struct {
	layanan *layanan.DepartemenLayanan
}

func NewDepartemenPengendali(layanan *layanan.DepartemenLayanan) *DepartemenPengendali {
	return &DepartemenPengendali{layanan: layanan}
}

func (p *DepartemenPengendali) AmbilSemua(c *fiber.Ctx) error {
	departemen, err := p.layanan.AmbilSemua()
	if err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": "Gagal mengambil data departemen"})
	}
	return c.JSON(departemen)
}

func (p *DepartemenPengendali) AmbilByID(c *fiber.Ctx) error {
	id, _ := strconv.ParseUint(c.Params("id"), 10, 32)
	departemen, err := p.layanan.AmbilByID(uint(id))
	if err != nil {
		return c.Status(404).JSON(fiber.Map{"pesan": "Departemen tidak ditemukan"})
	}
	return c.JSON(departemen)
}

func (p *DepartemenPengendali) Buat(c *fiber.Ctx) error {
	var departemen model.Departemen
	if err := c.BodyParser(&departemen); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Format data tidak valid"})
	}
	if err := p.layanan.Buat(&departemen); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": err.Error()})
	}
	return c.Status(201).JSON(departemen)
}

func (p *DepartemenPengendali) Perbarui(c *fiber.Ctx) error {
	id, _ := strconv.ParseUint(c.Params("id"), 10, 32)
	var departemen model.Departemen
	if err := c.BodyParser(&departemen); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Format data tidak valid"})
	}
	departemen.IDDepartemen = uint(id)
	if err := p.layanan.Perbarui(&departemen); err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": err.Error()})
	}
	return c.JSON(departemen)
}

func (p *DepartemenPengendali) Hapus(c *fiber.Ctx) error {
	id, _ := strconv.ParseUint(c.Params("id"), 10, 32)
	if err := p.layanan.Hapus(uint(id)); err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": "Gagal menghapus departemen"})
	}
	return c.SendStatus(fiber.StatusNoContent)
}