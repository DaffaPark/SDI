package pengendali

import (
	"service_absensi/internal/layanan"
	"service_absensi/internal/model"
	"strconv"

	"github.com/gofiber/fiber/v2"
)

type ShiftPengendali struct {
	layanan *layanan.ShiftLayanan
}

func NewShiftPengendali(layanan *layanan.ShiftLayanan) *ShiftPengendali {
	return &ShiftPengendali{layanan: layanan}
}

func (p *ShiftPengendali) AmbilSemua(c *fiber.Ctx) error {
	shifts, err := p.layanan.AmbilSemua()
	if err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": "Gagal mengambil data shift"})
	}
	return c.JSON(shifts)
}

func (p *ShiftPengendali) AmbilByID(c *fiber.Ctx) error {
	id, _ := strconv.ParseUint(c.Params("id"), 10, 32)
	shift, err := p.layanan.AmbilByID(uint(id))
	if err != nil {
		return c.Status(404).JSON(fiber.Map{"pesan": "Shift tidak ditemukan"})
	}
	return c.JSON(shift)
}

func (p *ShiftPengendali) Buat(c *fiber.Ctx) error {
	var shift model.Shift
	if err := c.BodyParser(&shift); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Format data tidak valid"})
	}
	if err := p.layanan.Buat(&shift); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": err.Error()})
	}
	return c.Status(201).JSON(shift)
}

func (p *ShiftPengendali) Perbarui(c *fiber.Ctx) error {
	id, _ := strconv.ParseUint(c.Params("id"), 10, 32)
	var shift model.Shift
	if err := c.BodyParser(&shift); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Format data tidak valid"})
	}
	shift.IDShift = uint(id)
	if err := p.layanan.Perbarui(&shift); err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": err.Error()})
	}
	return c.JSON(shift)
}

func (p *ShiftPengendali) Hapus(c *fiber.Ctx) error {
	id, _ := strconv.ParseUint(c.Params("id"), 10, 32)
	if err := p.layanan.Hapus(uint(id)); err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": "Gagal menghapus shift"})
	}
	return c.SendStatus(fiber.StatusNoContent)
}