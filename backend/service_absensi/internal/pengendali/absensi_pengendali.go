package pengendali

import (
	"service_absensi/internal/layanan"
	"strconv"
	"log"
	"github.com/gofiber/fiber/v2"
)

type AbsensiPengendali struct {
	absensiLayanan *layanan.AbsensiLayanan
}

func NewAbsensiPengendali(absensiLayanan *layanan.AbsensiLayanan) *AbsensiPengendali {
	return &AbsensiPengendali{absensiLayanan: absensiLayanan}
}

type AbsenRequest struct {
	IDPegawai uint    `json:"id_pegawai"`
	Latitude  float64 `json:"latitude"`
	Longitude float64 `json:"longitude"`
}

func (p *AbsensiPengendali) AbsenMasuk(c *fiber.Ctx) error {
    var req AbsenRequest
    if err := c.BodyParser(&req); err != nil {
        log.Printf("DEBUG AbsenMasuk - Gagal parsing body: %v", err)
        return c.Status(400).JSON(fiber.Map{"pesan": "Format request tidak valid", "error": err.Error()})
    }

    // 🔍 Debug: cetak isi yang diterima
    log.Printf("DEBUG AbsenMasuk - Diterima: id_pegawai=%d, lat=%f, long=%f", req.IDPegawai, req.Latitude, req.Longitude)

    if req.IDPegawai == 0 {
        log.Printf("DEBUG AbsenMasuk - id_pegawai kosong")
        return c.Status(400).JSON(fiber.Map{"pesan": "ID pegawai wajib diisi"})
    }

    absensi, err := p.absensiLayanan.AbsenMasuk(req.IDPegawai, req.Latitude, req.Longitude)
    if err != nil {
        log.Printf("DEBUG AbsenMasuk - Layanan error: %v", err)
        return c.Status(400).JSON(fiber.Map{"pesan": err.Error()})
    }

    return c.Status(201).JSON(absensi)
}

func (p *AbsensiPengendali) AbsenPulang(c *fiber.Ctx) error {
	var req AbsenRequest
	if err := c.BodyParser(&req); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Format request tidak valid"})
	}

	if req.IDPegawai == 0 {
		return c.Status(400).JSON(fiber.Map{"pesan": "ID pegawai wajib diisi"})
	}

	absensi, err := p.absensiLayanan.AbsenPulang(req.IDPegawai, req.Latitude, req.Longitude)
	if err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": err.Error()})
	}
	return c.JSON(absensi)
}

func (p *AbsensiPengendali) AmbilRiwayatAbsensi(c *fiber.Ctx) error {
	idPegawaiStr := c.Query("id_pegawai")
	bulanStr := c.Query("bulan")
	tahunStr := c.Query("tahun")

	idPegawai, _ := strconv.ParseUint(idPegawaiStr, 10, 32)
	bulan, _ := strconv.Atoi(bulanStr)
	tahun, _ := strconv.Atoi(tahunStr)

	if idPegawai == 0 || bulan == 0 || tahun == 0 {
		return c.Status(400).JSON(fiber.Map{"pesan": "Parameter tidak lengkap"})
	}

	riwayat, err := p.absensiLayanan.AmbilRiwayatAbsensi(uint(idPegawai), bulan, tahun)
	if err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": "Gagal mengambil riwayat absensi"})
	}
	return c.JSON(riwayat)
}

func (p *AbsensiPengendali) AmbilRekapBulanan(c *fiber.Ctx) error {
    idPegawaiStr := c.Query("id_pegawai")
    bulanStr := c.Query("bulan")
    tahunStr := c.Query("tahun")

    idPegawai, _ := strconv.ParseUint(idPegawaiStr, 10, 32)
    bulan, _ := strconv.Atoi(bulanStr)
    tahun, _ := strconv.Atoi(tahunStr)

    if idPegawai == 0 || bulan == 0 || tahun == 0 {
        return c.Status(400).JSON(fiber.Map{"pesan": "Parameter tidak lengkap"})
    }

    rekap, err := p.absensiLayanan.AmbilRekapBulanan(uint(idPegawai), bulan, tahun)
    if err != nil {
        return c.Status(500).JSON(fiber.Map{"pesan": "Gagal mengambil rekap absensi"})
    }
    return c.JSON(rekap)
}