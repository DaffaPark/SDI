package pengendali

import (
	"service_pegawai/internal/layanan"
	"service_pegawai/internal/model"
	"strconv"

	"github.com/gofiber/fiber/v2"
)

type BidangPengendali struct {
	layanan *layanan.BidangLayanan
}

func NewBidangPengendali(layanan *layanan.BidangLayanan) *BidangPengendali {
	return &BidangPengendali{layanan: layanan}
}

func (p *BidangPengendali) AmbilSemua(c *fiber.Ctx) error {
	bidang, err := p.layanan.AmbilSemua()
	if err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": "Gagal mengambil data bidang"})
	}
	return c.JSON(bidang)
}

func (p *BidangPengendali) AmbilByID(c *fiber.Ctx) error {
	id, _ := strconv.ParseUint(c.Params("id"), 10, 32)
	bidang, err := p.layanan.AmbilByID(uint(id))
	if err != nil {
		return c.Status(404).JSON(fiber.Map{"pesan": "Bidang tidak ditemukan"})
	}
	return c.JSON(bidang)
}

func (p *BidangPengendali) Buat(c *fiber.Ctx) error {
	var bidang model.Bidang
	if err := c.BodyParser(&bidang); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Format data tidak valid"})
	}
	if err := p.layanan.Buat(&bidang); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": err.Error()})
	}
	return c.Status(201).JSON(bidang)
}

func (p *BidangPengendali) Perbarui(c *fiber.Ctx) error {
	id, _ := strconv.ParseUint(c.Params("id"), 10, 32)
	var bidang model.Bidang
	if err := c.BodyParser(&bidang); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Format data tidak valid"})
	}
	bidang.IDBidang = uint(id)
	if err := p.layanan.Perbarui(&bidang); err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": err.Error()})
	}
	return c.JSON(bidang)
}

func (p *BidangPengendali) Hapus(c *fiber.Ctx) error {
	id, _ := strconv.ParseUint(c.Params("id"), 10, 32)
	if err := p.layanan.Hapus(uint(id)); err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": "Gagal menghapus bidang"})
	}
	return c.SendStatus(fiber.StatusNoContent)
}