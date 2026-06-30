package pengendali

import (
	"service_pegawai/internal/layanan"
	"service_pegawai/internal/model"
	"strconv"

	"github.com/gofiber/fiber/v2"
)

type PegawaiPengendali struct {
	layanan *layanan.PegawaiLayanan
}

func NewPegawaiPengendali(layanan *layanan.PegawaiLayanan) *PegawaiPengendali {
	return &PegawaiPengendali{layanan: layanan}
}

func (p *PegawaiPengendali) AmbilSemua(c *fiber.Ctx) error {
	batas, _ := strconv.Atoi(c.Query("batas", "1000"))
	halaman, _ := strconv.Atoi(c.Query("halaman", "1"))

	pegawai, err := p.layanan.AmbilSemua(batas, halaman)
	if err != nil {
		return c.Status(fiber.StatusInternalServerError).JSON(fiber.Map{
			"pesan": "Gagal mengambil data pegawai",
			"error": err.Error(),
		})
	}
	return c.JSON(pegawai)
}

func (p *PegawaiPengendali) AmbilBerdasarkanID(c *fiber.Ctx) error {
	idParam := c.Params("id")
	id, err := strconv.ParseUint(idParam, 10, 32)
	if err != nil {
		return c.Status(fiber.StatusBadRequest).JSON(fiber.Map{
			"pesan": "ID tidak valid",
		})
	}

	pegawai, err := p.layanan.AmbilBerdasarkanID(uint(id))
	if err != nil {
		return c.Status(fiber.StatusNotFound).JSON(fiber.Map{
			"pesan": "Pegawai tidak ditemukan",
		})
	}
	return c.JSON(pegawai)
}

func (p *PegawaiPengendali) CariByNIK(c *fiber.Ctx) error {
	nik := c.Query("nik")
	if nik == "" {
		return c.Status(400).JSON(fiber.Map{"pesan": "NIK wajib diisi"})
	}

	pegawai, err := p.layanan.CariByNIK(nik)
	if err != nil {
		return c.Status(404).JSON(fiber.Map{"pesan": "Pegawai tidak ditemukan"})
	}
	return c.JSON(pegawai)
}

func (p *PegawaiPengendali) Tambah(c *fiber.Ctx) error {
	var pegawai model.Pegawai
	if err := c.BodyParser(&pegawai); err != nil {
		return c.Status(fiber.StatusBadRequest).JSON(fiber.Map{
			"pesan": "Format data tidak valid",
			"error": err.Error(),
		})
	}

	if err := p.layanan.Tambah(&pegawai); err != nil {
		return c.Status(fiber.StatusBadRequest).JSON(fiber.Map{
			"pesan": err.Error(),
		})
	}
	return c.Status(fiber.StatusCreated).JSON(pegawai)
}

func (p *PegawaiPengendali) Perbarui(c *fiber.Ctx) error {
	idParam := c.Params("id")
	id, err := strconv.ParseUint(idParam, 10, 32)
	if err != nil {
		return c.Status(fiber.StatusBadRequest).JSON(fiber.Map{
			"pesan": "ID tidak valid",
		})
	}

	var pegawai model.Pegawai
	if err := c.BodyParser(&pegawai); err != nil {
		return c.Status(fiber.StatusBadRequest).JSON(fiber.Map{
			"pesan": "Format data tidak valid",
			"error": err.Error(),
		})
	}
	pegawai.IDPegawai = uint(id)

	if err := p.layanan.Perbarui(&pegawai); err != nil {
		return c.Status(fiber.StatusBadRequest).JSON(fiber.Map{
			"pesan": err.Error(),
		})
	}
	return c.JSON(pegawai)
}

func (p *PegawaiPengendali) PerbaruiPJ(c *fiber.Ctx) error {
	idParam := c.Params("id")
	id, err := strconv.ParseUint(idParam, 10, 32)
	if err != nil {
		return c.Status(fiber.StatusBadRequest).JSON(fiber.Map{
			"pesan": "ID pegawai tidak valid",
		})
	}

	var input struct {
		PJ uint `json:"pj" form:"pj"`
	}
	if err := c.BodyParser(&input); err != nil {
		return c.Status(fiber.StatusBadRequest).JSON(fiber.Map{
			"pesan": "Format data tidak valid",
			"error": err.Error(),
		})
	}

	if err := p.layanan.PerbaruiPJ(uint(id), input.PJ); err != nil {
		return c.Status(fiber.StatusBadRequest).JSON(fiber.Map{
			"pesan": err.Error(),
		})
	}

	return c.JSON(fiber.Map{
		"pesan":      "PJ berhasil diperbarui",
		"id_pegawai": uint(id),
		"pj":         input.PJ,
	})
}

func (p *PegawaiPengendali) Hapus(c *fiber.Ctx) error {
	idParam := c.Params("id")
	id, err := strconv.ParseUint(idParam, 10, 32)
	if err != nil {
		return c.Status(fiber.StatusBadRequest).JSON(fiber.Map{
			"pesan": "ID tidak valid",
		})
	}

	if err := p.layanan.Hapus(uint(id)); err != nil {
		return c.Status(fiber.StatusInternalServerError).JSON(fiber.Map{
			"pesan": "Gagal menghapus pegawai",
			"error": err.Error(),
		})
	}
	return c.SendStatus(fiber.StatusNoContent)
}
