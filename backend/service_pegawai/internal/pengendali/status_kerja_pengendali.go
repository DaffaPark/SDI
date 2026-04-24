package pengendali

import (
	"service_pegawai/internal/layanan"
	"service_pegawai/internal/model"
	"strconv"

	"github.com/gofiber/fiber/v2"
)

type StatusKerjaPengendali struct {
	layanan *layanan.StatusKerjaLayanan
}

func NewStatusKerjaPengendali(layanan *layanan.StatusKerjaLayanan) *StatusKerjaPengendali {
	return &StatusKerjaPengendali{layanan: layanan}
}

func (p *StatusKerjaPengendali) AmbilSemua(c *fiber.Ctx) error {
	status, err := p.layanan.AmbilSemua()
	if err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": "Gagal mengambil data status kerja"})
	}
	return c.JSON(status)
}

func (p *StatusKerjaPengendali) AmbilByID(c *fiber.Ctx) error {
	id, _ := strconv.ParseUint(c.Params("id"), 10, 32)
	status, err := p.layanan.AmbilByID(uint(id))
	if err != nil {
		return c.Status(404).JSON(fiber.Map{"pesan": "Status kerja tidak ditemukan"})
	}
	return c.JSON(status)
}

func (p *StatusKerjaPengendali) Buat(c *fiber.Ctx) error {
	var status model.StatusKerja
	if err := c.BodyParser(&status); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Format data tidak valid"})
	}
	if err := p.layanan.Buat(&status); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": err.Error()})
	}
	return c.Status(201).JSON(status)
}

func (p *StatusKerjaPengendali) Perbarui(c *fiber.Ctx) error {
	id, _ := strconv.ParseUint(c.Params("id"), 10, 32)
	var status model.StatusKerja
	if err := c.BodyParser(&status); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Format data tidak valid"})
	}
	status.IDStatusKerja = uint(id)
	if err := p.layanan.Perbarui(&status); err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": err.Error()})
	}
	return c.JSON(status)
}

func (p *StatusKerjaPengendali) Hapus(c *fiber.Ctx) error {
	id, _ := strconv.ParseUint(c.Params("id"), 10, 32)
	if err := p.layanan.Hapus(uint(id)); err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": "Gagal menghapus status kerja"})
	}
	return c.SendStatus(fiber.StatusNoContent)
}