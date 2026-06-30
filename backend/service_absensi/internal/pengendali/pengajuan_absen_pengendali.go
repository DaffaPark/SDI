package pengendali

import (
	"service_absensi/internal/layanan"
	"service_absensi/internal/middleware"
	"service_absensi/internal/model"
	"strconv"

	"github.com/gofiber/fiber/v2"
)

type PengajuanAbsenPengendali struct {
	layanan *layanan.PengajuanAbsenLayanan
}

func NewPengajuanAbsenPengendali(layanan *layanan.PengajuanAbsenLayanan) *PengajuanAbsenPengendali {
	return &PengajuanAbsenPengendali{layanan: layanan}
}

func (p *PengajuanAbsenPengendali) Buat(c *fiber.Ctx) error {
	var req model.PengajuanLupaAbsen
	if err := c.BodyParser(&req); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Format data tidak valid"})
	}

	if err := p.layanan.Buat(&req); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": err.Error()})
	}
	return c.Status(201).JSON(req)
}

func (p *PengajuanAbsenPengendali) AmbilSemua(c *fiber.Ctx) error {
	status := c.Query("status")
	// Menangani filter "all". Jika status adalah "all", kita ubah menjadi string kosong
	// agar service/repository tidak menerapkan filter status sama sekali.
	if status == "all" {
		status = ""
	}

	idPegawaiStr := c.Query("id_pegawai")
	var idPegawai uint64
	var err error
	if idPegawaiStr != "" {
		idPegawai, err = strconv.ParseUint(idPegawaiStr, 10, 32)
		if err != nil {
			return c.Status(400).JSON(fiber.Map{"pesan": "Parameter id_pegawai tidak valid"})
		}
	}

	list, err := p.layanan.AmbilSemua(status, uint(idPegawai))
	if err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": "Gagal mengambil data"})
	}
	// Standarisasi response agar selalu dalam bentuk object, sesuai harapan frontend
	return c.JSON(fiber.Map{"data": list})
}

func (p *PengajuanAbsenPengendali) UpdateStatus(c *fiber.Ctx) error {
	id, err := strconv.ParseUint(c.Params("id"), 10, 32)
	if err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "ID pengajuan tidak valid"})
	}
	claims := c.Locals("claims").(*middleware.Claims)
	var req struct {
		Status string `json:"status"`
	}
	if err := c.BodyParser(&req); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Format data tidak valid"})
	}
	if err := p.layanan.UpdateStatus(uint(id), req.Status, claims.PegawaiID); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": err.Error()})
	}
	return c.JSON(fiber.Map{"pesan": "Status berhasil diupdate"})
}
