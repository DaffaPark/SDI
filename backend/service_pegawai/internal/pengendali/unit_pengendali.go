package pengendali

import (
	"service_pegawai/internal/layanan"
	"service_pegawai/internal/model"
	"strconv"

	"github.com/gofiber/fiber/v2"
)

type UnitPengendali struct {
	layanan *layanan.UnitLayanan
}

func NewUnitPengendali(layanan *layanan.UnitLayanan) *UnitPengendali {
	return &UnitPengendali{layanan: layanan}
}

func (p *UnitPengendali) AmbilSemua(c *fiber.Ctx) error {
	units, err := p.layanan.AmbilSemua()
	if err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": "Gagal mengambil data unit"})
	}
	return c.JSON(units)
}

func (p *UnitPengendali) AmbilByID(c *fiber.Ctx) error {
	id, _ := strconv.ParseUint(c.Params("id"), 10, 32)
	unit, err := p.layanan.AmbilByID(uint(id))
	if err != nil {
		return c.Status(404).JSON(fiber.Map{"pesan": "Unit tidak ditemukan"})
	}
	return c.JSON(unit)
}

func (p *UnitPengendali) Buat(c *fiber.Ctx) error {
	var unit model.UnitKerja
	if err := c.BodyParser(&unit); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Format data tidak valid"})
	}
	if err := p.layanan.Buat(&unit); err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": "Gagal menambah unit"})
	}
	return c.Status(201).JSON(unit)
}

func (p *UnitPengendali) Perbarui(c *fiber.Ctx) error {
	id, _ := strconv.ParseUint(c.Params("id"), 10, 32)
	var unit model.UnitKerja
	if err := c.BodyParser(&unit); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Format data tidak valid"})
	}
	unit.IDUnit = uint(id)
	if err := p.layanan.Perbarui(&unit); err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": "Gagal memperbarui unit"})
	}
	return c.JSON(unit)
}

func (p *UnitPengendali) Hapus(c *fiber.Ctx) error {
	id, _ := strconv.ParseUint(c.Params("id"), 10, 32)
	if err := p.layanan.Hapus(uint(id)); err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": "Gagal menghapus unit"})
	}
	return c.SendStatus(fiber.StatusNoContent)
}