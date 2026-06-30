package pengendali

import (
	"service_penggajian/internal/layanan"
	"strconv"

	"github.com/gofiber/fiber/v2"
)

type PenggajianPengendali struct {
	layanan *layanan.PenggajianLayanan
}

func NewPenggajianPengendali(layanan *layanan.PenggajianLayanan) *PenggajianPengendali {
	return &PenggajianPengendali{layanan: layanan}
}

func (p *PenggajianPengendali) AmbilSlipGaji(c *fiber.Ctx) error {
    idPegawaiStr := c.Query("id_pegawai")
    tahunStr := c.Query("tahun")

    idPegawai, _ := strconv.ParseUint(idPegawaiStr, 10, 32)
    tahun, _ := strconv.Atoi(tahunStr)

    if idPegawai == 0 || tahun == 0 {
        return c.Status(400).JSON(fiber.Map{"pesan": "Parameter tidak lengkap"})
    }

    slip, err := p.layanan.AmbilSlipGaji(uint(idPegawai), tahun)
    if err != nil {
        return c.Status(500).JSON(fiber.Map{"pesan": "Gagal mengambil slip gaji"})
    }
    return c.JSON(slip)
}

func (p *PenggajianPengendali) AmbilKompensasi(c *fiber.Ctx) error {
    idPegawaiStr := c.Query("id_pegawai")
    tahunStr := c.Query("tahun")

    idPegawai, _ := strconv.ParseUint(idPegawaiStr, 10, 32)
    tahun, _ := strconv.Atoi(tahunStr)

    if idPegawai == 0 || tahun == 0 {
        return c.Status(400).JSON(fiber.Map{"pesan": "Parameter tidak lengkap"})
    }

    kompensasi, total, err := p.layanan.AmbilKompensasi(uint(idPegawai), tahun)
    if err != nil {
        return c.Status(500).JSON(fiber.Map{"pesan": "Gagal mengambil data kompensasi"})
    }

    return c.JSON(fiber.Map{
        "data":  kompensasi,
        "total": total,
    })
}