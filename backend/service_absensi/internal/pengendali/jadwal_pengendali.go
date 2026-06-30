package pengendali

import (
	"service_absensi/internal/layanan"
	"strconv"

	"github.com/gofiber/fiber/v2"
)

type JadwalPengendali struct {
	jadwalLayanan *layanan.JadwalLayanan
}

func NewJadwalPengendali(jadwalLayanan *layanan.JadwalLayanan) *JadwalPengendali {
	return &JadwalPengendali{jadwalLayanan: jadwalLayanan}
}

// internal/pengendali/jadwal_pengendali.go
func (p *JadwalPengendali) AmbilJadwalHariIni(c *fiber.Ctx) error {
    idPegawaiStr := c.Query("id_pegawai")
    idPegawai, err := strconv.ParseUint(idPegawaiStr, 10, 32)
    if err != nil || idPegawai == 0 {
        return c.Status(400).JSON(fiber.Map{"pesan": "ID pegawai tidak valid"})
    }

    jadwal, err := p.jadwalLayanan.AmbilJadwalHariIni(uint(idPegawai))
    if err != nil {
        // Jika data tidak ditemukan, kembalikan null dengan status 200
        return c.JSON(fiber.Map{
            "shift": nil,
            "pesan": "Tidak ada jadwal hari ini",
        })
    }
    return c.JSON(jadwal)
}

func (p *JadwalPengendali) AmbilJadwalBulanan(c *fiber.Ctx) error {
	idPegawaiStr := c.Query("id_pegawai")
	bulanStr := c.Query("bulan")
	tahunStr := c.Query("tahun")

	idPegawai, _ := strconv.ParseUint(idPegawaiStr, 10, 32)
	bulan, _ := strconv.Atoi(bulanStr)
	tahun, _ := strconv.Atoi(tahunStr)

	if idPegawai == 0 || bulan == 0 || tahun == 0 {
		return c.Status(400).JSON(fiber.Map{"pesan": "Parameter tidak lengkap"})
	}

	jadwal, err := p.jadwalLayanan.AmbilJadwalBulanan(uint(idPegawai), bulan, tahun)
	if err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": "Gagal mengambil jadwal"})
	}
	return c.JSON(jadwal)
}