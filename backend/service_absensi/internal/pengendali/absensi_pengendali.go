package pengendali

import (
	"encoding/json"
	"log"
	"service_absensi/internal/layanan"
	"strconv"
	"strings"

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
	// LewatiValidasiGeo: true HANYA dikirim oleh service Laravel setelah
	// password karyawan terverifikasi untuk kasus absen pulang lebih awal
	// (sebelum jadwal pulang). Endpoint ini tidak terekspos langsung ke
	// browser, jadi flag ini aman dipercaya (datang dari server-to-server call).
	LewatiValidasiGeo bool `json:"lewati_validasi_geo"`
}

func parseAbsenRequest(c *fiber.Ctx) (AbsenRequest, error) {
	var req AbsenRequest

	// 1) Normal parser
	if err := c.BodyParser(&req); err == nil {
		return req, nil
	}

	// 2) Fallback: JSON decode dari raw body
	raw := strings.TrimSpace(string(c.Body()))
	if raw == "" {
		return req, fiber.NewError(fiber.StatusBadRequest, "body request kosong")
	}
	if err := json.Unmarshal([]byte(raw), &req); err != nil {
		return req, err
	}
	return req, nil
}

func (p *AbsensiPengendali) AbsenMasuk(c *fiber.Ctx) error {
	req, err := parseAbsenRequest(c)
	if err != nil {
		log.Printf("DEBUG AbsenMasuk - Gagal parsing body: %v", err)
		return c.Status(400).JSON(fiber.Map{"pesan": "Format request tidak valid", "error": err.Error()})
	}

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
	req, err := parseAbsenRequest(c)
	if err != nil {
		log.Printf("DEBUG AbsenPulang - Gagal parsing body: %v", err)
		return c.Status(400).JSON(fiber.Map{"pesan": "Format request tidak valid", "error": err.Error()})
	}

	if req.IDPegawai == 0 {
		return c.Status(400).JSON(fiber.Map{"pesan": "ID pegawai wajib diisi"})
	}

	absensi, err := p.absensiLayanan.AbsenPulang(req.IDPegawai, req.Latitude, req.Longitude, req.LewatiValidasiGeo)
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

func (p *AbsensiPengendali) AmbilRiwayatPresensi(c *fiber.Ctx) error {
	idPegawaiStr := c.Query("id_pegawai")
	bulanStr := c.Query("bulan")
	tahunStr := c.Query("tahun")

	idPegawai, _ := strconv.ParseUint(idPegawaiStr, 10, 32)
	bulan, _ := strconv.Atoi(bulanStr)
	tahun, _ := strconv.Atoi(tahunStr)

	if idPegawai == 0 || bulan == 0 || tahun == 0 {
		return c.Status(400).JSON(fiber.Map{"pesan": "Parameter tidak lengkap"})
	}

	riwayat, err := p.absensiLayanan.AmbilRiwayatPresensi(uint(idPegawai), bulan, tahun)
	if err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": "Gagal mengambil riwayat presensi"})
	}
	return c.JSON(riwayat)
}