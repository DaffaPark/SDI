package pengendali

import (
	"service_pegawai/internal/layanan"

	"github.com/gofiber/fiber/v2"
)

type LookupPengendali struct {
	layanan *layanan.LookupLayanan
}

func NewLookupPengendali(layanan *layanan.LookupLayanan) *LookupPengendali {
	return &LookupPengendali{layanan: layanan}
}

func (l *LookupPengendali) AmbilStatusKawin(c *fiber.Ctx) error {
	list, err := l.layanan.AmbilStatusKawin()
	if err != nil {
		return c.Status(fiber.StatusInternalServerError).JSON(fiber.Map{"pesan": "Gagal mengambil data status kawin"})
	}
	return c.JSON(list)
}

func (l *LookupPengendali) AmbilGolonganDarah(c *fiber.Ctx) error {
	list, err := l.layanan.AmbilGolonganDarah()
	if err != nil {
		return c.Status(fiber.StatusInternalServerError).JSON(fiber.Map{"pesan": "Gagal mengambil data golongan darah"})
	}
	return c.JSON(list)
}

func (l *LookupPengendali) AmbilPendidikan(c *fiber.Ctx) error {
	list, err := l.layanan.AmbilPendidikan()
	if err != nil {
		return c.Status(fiber.StatusInternalServerError).JSON(fiber.Map{"pesan": "Gagal mengambil data pendidikan"})
	}
	return c.JSON(list)
}
