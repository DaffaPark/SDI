package pengendali

import (
	"service_penggajian/internal/layanan"
	"service_penggajian/internal/model"
	"log"
	"github.com/gofiber/fiber/v2"
)

type SlipAdminPengendali struct {
	layanan *layanan.PenggajianLayanan
}

func NewSlipAdminPengendali(layanan *layanan.PenggajianLayanan) *SlipAdminPengendali {
	return &SlipAdminPengendali{layanan: layanan}
}

type BatchSlipReq struct {
	Slip []model.SlipGaji `json:"slip"`
}

func (p *SlipAdminPengendali) BuatBatch(c *fiber.Ctx) error {
	var req BatchSlipReq
	if err := c.BodyParser(&req); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Format data tidak valid"})
	}

	if len(req.Slip) == 0 {
		return c.Status(400).JSON(fiber.Map{"pesan": "Data slip tidak boleh kosong"})
	}

	if err := p.layanan.BuatBatchSlip(req.Slip); err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": "Gagal menyimpan slip gaji"})
	}
	return c.Status(201).JSON(fiber.Map{"pesan": "Slip gaji berhasil disimpan", "jumlah": len(req.Slip)})
}

func (p *SlipAdminPengendali) Buat(c *fiber.Ctx) error {
    var slip model.SlipGaji
    if err := c.BodyParser(&slip); err != nil {
        log.Printf("DEBUG SlipAdmin Buat - Gagal parsing body: %v", err)
        return c.Status(400).JSON(fiber.Map{"pesan": "Format data tidak valid", "error": err.Error()})
    }

    // Debug: cetak data yang diterima
    log.Printf("DEBUG SlipAdmin Buat - Diterima: no_rek=%s, tahun=%d, bulan=%d, gaji_pokok=%.2f",
        slip.NoRek, slip.Tahun, slip.Bulan, slip.GajiPokok)

    if err := p.layanan.BuatSlipSingle(&slip); err != nil {
        log.Printf("DEBUG SlipAdmin Buat - Layanan error: %v", err)
        return c.Status(400).JSON(fiber.Map{"pesan": err.Error()})
    }
    return c.Status(201).JSON(slip)
}