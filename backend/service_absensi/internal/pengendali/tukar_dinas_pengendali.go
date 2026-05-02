package pengendali

import (
    "service_absensi/internal/layanan"
    "service_absensi/internal/model"
    "strconv"
    "github.com/gofiber/fiber/v2"
)

type TukarDinasPengendali struct {
    layanan *layanan.TukarDinasLayanan
}

func NewTukarDinasPengendali(layanan *layanan.TukarDinasLayanan) *TukarDinasPengendali {
    return &TukarDinasPengendali{layanan: layanan}
}

func (p *TukarDinasPengendali) Buat(c *fiber.Ctx) error {
    var req model.TukarDinas
    if err := c.BodyParser(&req); err != nil {
        return c.Status(400).JSON(fiber.Map{"pesan": "Format data tidak valid"})
    }
    if err := p.layanan.Buat(&req); err != nil {
        return c.Status(400).JSON(fiber.Map{"pesan": err.Error()})
    }
    return c.Status(201).JSON(req)
}

func (p *TukarDinasPengendali) AmbilSemua(c *fiber.Ctx) error {
    status := c.Query("status")
    idPegawaiStr := c.Query("id_pegawai")
    idPegawai, _ := strconv.ParseUint(idPegawaiStr, 10, 32)

    data, err := p.layanan.AmbilSemua(status, uint(idPegawai))
    if err != nil {
        return c.Status(500).JSON(fiber.Map{"pesan": "Gagal mengambil data"})
    }
    return c.JSON(data)
}

func (p *TukarDinasPengendali) UpdateStatus(c *fiber.Ctx) error {
    id, _ := strconv.ParseUint(c.Params("id"), 10, 32)
    var req struct {
        Status string `json:"status"`
    }
    if err := c.BodyParser(&req); err != nil {
        return c.Status(400).JSON(fiber.Map{"pesan": "Format data tidak valid"})
    }
    if err := p.layanan.UpdateStatus(uint(id), req.Status); err != nil {
        return c.Status(400).JSON(fiber.Map{"pesan": err.Error()})
    }
    return c.JSON(fiber.Map{"pesan": "Status berhasil diupdate"})
}