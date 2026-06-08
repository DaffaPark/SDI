package pengendali

import (
	"service_cuti/internal/layanan"
	"service_cuti/internal/model"
	"strconv"
	"github.com/gofiber/fiber/v2"
)

type KategoriPengendali struct {
	layanan *layanan.KategoriLayanan
}

func NewKategoriPengendali(l *layanan.KategoriLayanan) *KategoriPengendali {
	return &KategoriPengendali{layanan: l}
}

func (p *KategoriPengendali) AmbilSemua(c *fiber.Ctx) error {
	list, err := p.layanan.AmbilSemua()
	if err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": err.Error()})
	}
	return c.JSON(list)
}

func (p *KategoriPengendali) AmbilByID(c *fiber.Ctx) error {
	id, _ := strconv.ParseUint(c.Params("id"), 10, 32)
	data, err := p.layanan.AmbilByID(uint(id))
	if err != nil {
		return c.Status(404).JSON(fiber.Map{"pesan": "Tidak ditemukan"})
	}
	return c.JSON(data)
}

func (p *KategoriPengendali) Buat(c *fiber.Ctx) error {
	var k model.KategoriCuti
	if err := c.BodyParser(&k); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Format tidak valid"})
	}
	if err := p.layanan.Buat(&k); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": err.Error()})
	}
	return c.Status(201).JSON(k)
}

func (p *KategoriPengendali) Perbarui(c *fiber.Ctx) error {
	id, _ := strconv.ParseUint(c.Params("id"), 10, 32)
	var k model.KategoriCuti
	if err := c.BodyParser(&k); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Format tidak valid"})
	}
	k.IDKategori = uint(id)
	if err := p.layanan.Perbarui(&k); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": err.Error()})
	}
	return c.JSON(k)
}

func (p *KategoriPengendali) Hapus(c *fiber.Ctx) error {
	id, _ := strconv.ParseUint(c.Params("id"), 10, 32)
	if err := p.layanan.Hapus(uint(id)); err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": err.Error()})
	}
	return c.SendStatus(fiber.StatusNoContent)
}