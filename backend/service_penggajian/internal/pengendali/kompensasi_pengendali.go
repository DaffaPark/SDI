package pengendali

import (
	"service_penggajian/internal/layanan"
	"service_penggajian/internal/model"
	"strconv"

	"github.com/gofiber/fiber/v2"
)

type KompensasiPengendali struct {
	layanan *layanan.KompensasiLayanan
}

func NewKompensasiPengendali(layanan *layanan.KompensasiLayanan) *KompensasiPengendali {
	return &KompensasiPengendali{layanan: layanan}
}

// AmbilSemua menangani request GET /kompensasi?jenis=remunerasi&id_pegawai=1&tahun=2025
func (p *KompensasiPengendali) AmbilSemua(c *fiber.Ctx) error {
	jenis := c.Query("jenis", "remunerasi")
	idPegawaiStr := c.Query("id_pegawai")
	tahunStr := c.Query("tahun")
	cari := c.Query("cari")
	batasStr := c.Query("batas", "50")
	halamanStr := c.Query("halaman", "1")

	idPegawai, _ := strconv.ParseUint(idPegawaiStr, 10, 32)
	tahun, _ := strconv.Atoi(tahunStr)
	batas, _ := strconv.Atoi(batasStr)
	halaman, _ := strconv.Atoi(halamanStr)

	// Jika tidak ada filter, kembalikan array kosong
	if idPegawai == 0 && tahun == 0 && cari == "" {
		return c.JSON(fiber.Map{"data": []interface{}{}, "total": 0})
	}

	data, total, err := p.layanan.AmbilSemuaByPegawai(jenis, uint(idPegawai), tahun, cari, batas, halaman)
	if err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": err.Error()})
	}

	return c.JSON(fiber.Map{
		"data":    data,
		"total":   total,
		"halaman": halaman,
		"batas":   batas,
	})
}

// AmbilByID menangani request GET /kompensasi/:id?jenis=remunerasi
func (p *KompensasiPengendali) AmbilByID(c *fiber.Ctx) error {
	jenis := c.Query("jenis")
	id, _ := strconv.ParseUint(c.Params("id"), 10, 32)

	if jenis == "" {
		return c.Status(400).JSON(fiber.Map{"pesan": "Parameter jenis wajib diisi"})
	}

	data, err := p.layanan.AmbilByID(jenis, uint(id))
	if err != nil {
		return c.Status(404).JSON(fiber.Map{"pesan": "Data tidak ditemukan"})
	}
	return c.JSON(data)
}

// Buat menangani request POST /kompensasi?jenis=remunerasi
func (p *KompensasiPengendali) Buat(c *fiber.Ctx) error {
	jenis := c.Query("jenis")
	if jenis == "" {
		return c.Status(400).JSON(fiber.Map{"pesan": "Parameter jenis wajib diisi"})
	}

	var kompensasi model.Kompensasi
	if err := c.BodyParser(&kompensasi); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Format data tidak valid"})
	}

	if err := p.layanan.Buat(jenis, &kompensasi); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": err.Error()})
	}
	return c.Status(201).JSON(kompensasi)
}

// Perbarui menangani request PUT /kompensasi/:id?jenis=remunerasi
func (p *KompensasiPengendali) Perbarui(c *fiber.Ctx) error {
	jenis := c.Query("jenis")
	id, _ := strconv.ParseUint(c.Params("id"), 10, 32)

	if jenis == "" {
		return c.Status(400).JSON(fiber.Map{"pesan": "Parameter jenis wajib diisi"})
	}

	var kompensasi model.Kompensasi
	if err := c.BodyParser(&kompensasi); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Format data tidak valid"})
	}

	if err := p.layanan.Perbarui(jenis, uint(id), &kompensasi); err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": err.Error()})
	}
	return c.JSON(kompensasi)
}

// Hapus menangani request DELETE /kompensasi/:id?jenis=remunerasi
func (p *KompensasiPengendali) Hapus(c *fiber.Ctx) error {
	jenis := c.Query("jenis")
	id, _ := strconv.ParseUint(c.Params("id"), 10, 32)

	if jenis == "" {
		return c.Status(400).JSON(fiber.Map{"pesan": "Parameter jenis wajib diisi"})
	}

	if err := p.layanan.Hapus(jenis, uint(id)); err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": err.Error()})
	}
	return c.SendStatus(fiber.StatusNoContent)
}