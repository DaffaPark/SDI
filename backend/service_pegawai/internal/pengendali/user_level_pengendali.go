package pengendali

import (
    "service_pegawai/internal/layanan"
    "github.com/gofiber/fiber/v2"
)

type UserLevelPengendali struct {
    layanan *layanan.UserLevelLayanan
}

func NewUserLevelPengendali(layanan *layanan.UserLevelLayanan) *UserLevelPengendali {
    return &UserLevelPengendali{layanan: layanan}
}

func (p *UserLevelPengendali) AmbilSemua(c *fiber.Ctx) error {
    levels, err := p.layanan.AmbilSemua()
    if err != nil {
        return c.Status(500).JSON(fiber.Map{"pesan": "Gagal mengambil data level"})
    }
    return c.JSON(levels)
}