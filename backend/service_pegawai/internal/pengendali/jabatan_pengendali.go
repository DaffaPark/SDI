package pengendali

import (
	"service_pegawai/internal/layanan"
	"service_pegawai/internal/model"
	"strconv"

	"github.com/gofiber/fiber/v2"
)

type JabatanPengendali struct {
	layanan *layanan.JabatanLayanan
}

func NewJabatanPengendali(layanan *layanan.JabatanLayanan) *JabatanPengendali {
	return &JabatanPengendali{layanan: layanan}
}

// AmbilSemua mengembalikan semua data jabatan
func (p *JabatanPengendali) AmbilSemua(c *fiber.Ctx) error {
	jabatan, err := p.layanan.AmbilSemua()
	if err != nil {
		return c.Status(fiber.StatusInternalServerError).JSON(fiber.Map{
			"pesan": "Gagal mengambil data jabatan",
			"error": err.Error(),
		})
	}
	return c.JSON(jabatan)
}

// AmbilByID mengembalikan satu data jabatan berdasarkan ID
func (p *JabatanPengendali) AmbilByID(c *fiber.Ctx) error {
	idParam := c.Params("id")
	id, err := strconv.ParseUint(idParam, 10, 32)
	if err != nil {
		return c.Status(fiber.StatusBadRequest).JSON(fiber.Map{
			"pesan": "ID tidak valid",
		})
	}

	jabatan, err := p.layanan.AmbilByID(uint(id))
	if err != nil {
		return c.Status(fiber.StatusNotFound).JSON(fiber.Map{
			"pesan": "Jabatan tidak ditemukan",
		})
	}
	return c.JSON(jabatan)
}

// Buat menambah data jabatan baru
func (p *JabatanPengendali) Buat(c *fiber.Ctx) error {
	var jabatan model.Jabatan
	if err := c.BodyParser(&jabatan); err != nil {
		return c.Status(fiber.StatusBadRequest).JSON(fiber.Map{
			"pesan": "Format data tidak valid",
			"error": err.Error(),
		})
	}

	if err := p.layanan.Buat(&jabatan); err != nil {
		return c.Status(fiber.StatusBadRequest).JSON(fiber.Map{
			"pesan": err.Error(),
		})
	}
	return c.Status(fiber.StatusCreated).JSON(jabatan)
}

// Perbarui memperbarui data jabatan
func (p *JabatanPengendali) Perbarui(c *fiber.Ctx) error {
	idParam := c.Params("id")
	id, err := strconv.ParseUint(idParam, 10, 32)
	if err != nil {
		return c.Status(fiber.StatusBadRequest).JSON(fiber.Map{
			"pesan": "ID tidak valid",
		})
	}

	var jabatan model.Jabatan
	if err := c.BodyParser(&jabatan); err != nil {
		return c.Status(fiber.StatusBadRequest).JSON(fiber.Map{
			"pesan": "Format data tidak valid",
			"error": err.Error(),
		})
	}
	jabatan.IDJabatan = uint(id)

	if err := p.layanan.Perbarui(&jabatan); err != nil {
		return c.Status(fiber.StatusBadRequest).JSON(fiber.Map{
			"pesan": err.Error(),
		})
	}
	return c.JSON(jabatan)
}

// Hapus menghapus data jabatan
func (p *JabatanPengendali) Hapus(c *fiber.Ctx) error {
	idParam := c.Params("id")
	id, err := strconv.ParseUint(idParam, 10, 32)
	if err != nil {
		return c.Status(fiber.StatusBadRequest).JSON(fiber.Map{
			"pesan": "ID tidak valid",
		})
	}

	if err := p.layanan.Hapus(uint(id)); err != nil {
		return c.Status(fiber.StatusInternalServerError).JSON(fiber.Map{
			"pesan": "Gagal menghapus jabatan",
			"error": err.Error(),
		})
	}
	return c.SendStatus(fiber.StatusNoContent)
}