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