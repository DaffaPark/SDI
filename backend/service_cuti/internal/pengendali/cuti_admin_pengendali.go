package pengendali

import (
	"service_cuti/internal/layanan"
	"strconv"

	"github.com/gofiber/fiber/v2"
)

type CutiAdminPengendali struct {
	layanan *layanan.CutiLayanan
}

func NewCutiAdminPengendali(layanan *layanan.CutiLayanan) *CutiAdminPengendali {
	return &CutiAdminPengendali{layanan: layanan}
}

// AmbilSemuaPengajuan menangani GET /admin/cuti/pengajuan
func (p *CutiAdminPengendali) AmbilSemuaPengajuan(c *fiber.Ctx) error {
	status := c.Query("status") // proses, selesai, batal
	idUnitStr := c.Query("id_unit")
	bulanStr := c.Query("bulan")
	tahunStr := c.Query("tahun")

	idUnit, _ := strconv.ParseUint(idUnitStr, 10, 32)
	bulan, _ := strconv.Atoi(bulanStr)
	tahun, _ := strconv.Atoi(tahunStr)

	pengajuan, err := p.layanan.AmbilSemuaAdmin(status, uint(idUnit), bulan, tahun)
	if err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": "Gagal mengambil data pengajuan"})
	}
	return c.JSON(pengajuan)
}

func (p *CutiAdminPengendali) UpdateStatusPengajuan(c *fiber.Ctx) error {
    id, _ := strconv.ParseUint(c.Params("id"), 10, 32)
    var req struct {
        Status uint `json:"status"`
    }
    if err := c.BodyParser(&req); err != nil {
        return c.Status(400).JSON(fiber.Map{"pesan": "Format data tidak valid"})
    }
    
    if err := p.layanan.UpdateStatusPengajuan(uint(id), req.Status); err != nil {
        return c.Status(500).JSON(fiber.Map{"pesan": err.Error()})
    }
    return c.JSON(fiber.Map{"pesan": "Status pengajuan berhasil diupdate"})
}