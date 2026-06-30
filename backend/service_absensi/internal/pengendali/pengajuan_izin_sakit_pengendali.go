package pengendali

import (
	"service_absensi/internal/layanan"
	"service_absensi/internal/model"
	"strconv"
	"time"

	"github.com/gofiber/fiber/v2"
)

type PengajuanIzinSakitPengendali struct {
	layanan *layanan.PengajuanIzinSakitLayanan
}

func NewPengajuanIzinSakitPengendali(layanan *layanan.PengajuanIzinSakitLayanan) *PengajuanIzinSakitPengendali {
	return &PengajuanIzinSakitPengendali{layanan: layanan}
}

func (p *PengajuanIzinSakitPengendali) Buat(c *fiber.Ctx) error {
	var req model.PengajuanIzinSakit
	if err := c.BodyParser(&req); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Format data tidak valid"})
	}
	if err := p.layanan.Buat(&req); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": err.Error()})
	}
	return c.Status(201).JSON(req)
}

func (p *PengajuanIzinSakitPengendali) AmbilSemua(c *fiber.Ctx) error {
	status := c.Query("status")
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
	return c.JSON(fiber.Map{"data": list})
}

func (p *PengajuanIzinSakitPengendali) UpdateStatus(c *fiber.Ctx) error {
	id, err := strconv.ParseUint(c.Params("id"), 10, 32)
	if err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "ID pengajuan tidak valid"})
	}
	var req struct {
		Status  string  `json:"status"`
		Catatan *string `json:"catatan"`
	}
	if err := c.BodyParser(&req); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Format data tidak valid"})
	}
	if req.Status == "" {
		req.Status = "pending"
	}
	if err := p.layanan.UpdateStatus(uint(id), req.Status, req.Catatan); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": err.Error()})
	}
	return c.JSON(fiber.Map{"pesan": "Status berhasil diupdate", "waktu": time.Now()})
}
