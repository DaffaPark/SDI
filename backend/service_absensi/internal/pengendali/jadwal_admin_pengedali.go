package pengendali

import (
	"encoding/json"
	"service_absensi/internal/layanan"
	"service_absensi/internal/model"
	"strconv"
	"strings"
	"time"

	"github.com/gofiber/fiber/v2"
)

type JadwalAdminPengendali struct {
	layanan *layanan.JadwalLayanan
}

func NewJadwalAdminPengendali(layanan *layanan.JadwalLayanan) *JadwalAdminPengendali {
	return &JadwalAdminPengendali{layanan: layanan}
}

type BatchJadwalReq struct {
	Jadwal []struct {
		IDPegawai uint   `json:"id_pegawai"`
		Tanggal   string `json:"tanggal"`
		IDShift   uint   `json:"id_shift"`
	} `json:"jadwal"`
}

func (p *JadwalAdminPengendali) BuatBatch(c *fiber.Ctx) error {
	var req BatchJadwalReq

	// Parse utama via Fiber BodyParser
	if err := c.BodyParser(&req); err != nil || len(req.Jadwal) == 0 {
		// Fallback parse manual dari raw body (lebih robust untuk variasi client/PowerShell)
		raw := c.Body()
		if len(raw) == 0 {
			return c.Status(400).JSON(fiber.Map{"pesan": "Format data tidak valid"})
		}
		if err2 := json.Unmarshal(raw, &req); err2 != nil || len(req.Jadwal) == 0 {
			return c.Status(400).JSON(fiber.Map{"pesan": "Format data tidak valid"})
		}
	}

	var jadwal []model.Jadwal
	for _, item := range req.Jadwal {
		if item.IDPegawai == 0 || item.IDShift == 0 {
			return c.Status(400).JSON(fiber.Map{"pesan": "id_pegawai dan id_shift wajib diisi"})
		}

		// Terima format tanggal "YYYY-MM-DD" dan toleran jika ada waktu (ISO datetime)
		tanggal := strings.TrimSpace(item.Tanggal)
		if len(tanggal) >= 10 {
			tanggal = tanggal[:10]
		}

		tgl, err := time.Parse("2006-01-02", tanggal)
		if err != nil {
			return c.Status(400).JSON(fiber.Map{"pesan": "Format tanggal salah: " + item.Tanggal})
		}

		jadwal = append(jadwal, model.Jadwal{
			IDPegawai: item.IDPegawai,
			Tanggal:   tgl,
			IDShift:   item.IDShift,
		})
	}

	if len(jadwal) == 0 {
		return c.Status(400).JSON(fiber.Map{"pesan": "Data jadwal kosong"})
	}

	if err := p.layanan.BuatBatch(jadwal); err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": "Gagal menyimpan jadwal"})
	}
	return c.Status(201).JSON(fiber.Map{"pesan": "Jadwal berhasil disimpan"})
}

func (p *JadwalAdminPengendali) AmbilSemua(c *fiber.Ctx) error {
	idUnitStr := c.Query("id_unit")
	bulanStr := c.Query("bulan")
	tahunStr := c.Query("tahun")
	cariStr := c.Query("cari")

	idUnit, _ := strconv.ParseUint(idUnitStr, 10, 32)
	bulan, _ := strconv.Atoi(bulanStr)
	tahun, _ := strconv.Atoi(tahunStr)

	jadwal, err := p.layanan.AmbilSemuaAdmin(uint(idUnit), bulan, tahun, cariStr)
	if err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": "Gagal mengambil jadwal"})
	}
	return c.JSON(jadwal)
}

func (p *JadwalAdminPengendali) Hapus(c *fiber.Ctx) error {
	idPegawaiStr := c.Query("id_pegawai")
	tanggal := c.Query("tanggal")

	idPegawai, err := strconv.ParseUint(idPegawaiStr, 10, 32)
	if err != nil || tanggal == "" {
		return c.Status(400).JSON(fiber.Map{"pesan": "Parameter tidak lengkap"})
	}

	if err := p.layanan.HapusJadwal(uint(idPegawai), tanggal); err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": "Gagal menghapus jadwal"})
	}
	return c.SendStatus(fiber.StatusNoContent)
}
