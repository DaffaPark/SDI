package pengendali

import (
	"service_pegawai/internal/layanan"
	"service_pegawai/internal/model"
	"strconv"

	"github.com/gofiber/fiber/v2"
)

type UserPengendali struct {
	layanan *layanan.UserLayanan
}

func NewUserPengendali(layanan *layanan.UserLayanan) *UserPengendali {
	return &UserPengendali{layanan: layanan}
}

func (p *UserPengendali) AmbilSemua(c *fiber.Ctx) error {
	users, err := p.layanan.AmbilSemua()
	if err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": "Gagal mengambil data"})
	}
	return c.JSON(users)
}

func (p *UserPengendali) AmbilByID(c *fiber.Ctx) error {
	id, _ := strconv.ParseUint(c.Params("id"), 10, 32)
	user, err := p.layanan.AmbilByID(uint(id))
	if err != nil {
		return c.Status(404).JSON(fiber.Map{"pesan": "User tidak ditemukan"})
	}
	return c.JSON(user)
}

func (p *UserPengendali) Buat(c *fiber.Ctx) error {
	var user model.User
	if err := c.BodyParser(&user); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Format data tidak valid"})
	}
	if err := p.layanan.Buat(&user); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": err.Error()})
	}
	return c.Status(201).JSON(user)
}

func (p *UserPengendali) Perbarui(c *fiber.Ctx) error {
	id, _ := strconv.ParseUint(c.Params("id"), 10, 32)
	var user model.User
	if err := c.BodyParser(&user); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Format data tidak valid"})
	}
	user.IDUser = uint(id)
	if err := p.layanan.Perbarui(&user); err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": err.Error()})
	}
	return c.JSON(user)
}

func (p *UserPengendali) Hapus(c *fiber.Ctx) error {
	id, _ := strconv.ParseUint(c.Params("id"), 10, 32)
	if err := p.layanan.Hapus(uint(id)); err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": "Gagal menghapus user"})
	}
	return c.SendStatus(fiber.StatusNoContent)
}