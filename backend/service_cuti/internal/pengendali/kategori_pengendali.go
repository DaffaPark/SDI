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

func NewKategoriPengendali(layanan *layanan.KategoriLayanan) *KategoriPengendali {
	return &KategoriPengendali{layanan: layanan}
}

func (p *KategoriPengendali) AmbilSemua(c *fiber.Ctx) error {
	kategori, err := p.layanan.AmbilSemua()
	if err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": "Gagal mengambil data kategori"})
	}
	return c.JSON(kategori)
}

func (p *KategoriPengendali) AmbilByID(c *fiber.Ctx) error {
	id, _ := strconv.ParseUint(c.Params("id"), 10, 32)
	kategori, err := p.layanan.AmbilByID(uint(id))
	if err != nil {
		return c.Status(404).JSON(fiber.Map{"pesan": "Kategori tidak ditemukan"})
	}
	return c.JSON(kategori)
}

func (p *KategoriPengendali) Buat(c *fiber.Ctx) error {
	var kategori model.KategoriCuti
	if err := c.BodyParser(&kategori); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Format data tidak valid"})
	}
	if err := p.layanan.Buat(&kategori); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": err.Error()})
	}
	return c.Status(201).JSON(kategori)
}

func (p *KategoriPengendali) Perbarui(c *fiber.Ctx) error {
	id, _ := strconv.ParseUint(c.Params("id"), 10, 32)
	var kategori model.KategoriCuti
	if err := c.BodyParser(&kategori); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Format data tidak valid"})
	}
	kategori.IDKategori = uint(id)
	if err := p.layanan.Perbarui(&kategori); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": err.Error()})
	}
	return c.JSON(kategori)
}

func (p *KategoriPengendali) Hapus(c *fiber.Ctx) error {
	id, _ := strconv.ParseUint(c.Params("id"), 10, 32)
	if err := p.layanan.Hapus(uint(id)); err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": "Gagal menghapus kategori"})
	}
	return c.SendStatus(fiber.StatusNoContent)
}