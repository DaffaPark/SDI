package pengendali

import (
	"crypto/md5"
	"fmt"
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
	cari := c.Query("cari", "")
	page, _ := strconv.Atoi(c.Query("page", "1"))
	perPage, _ := strconv.Atoi(c.Query("per_page", "20"))

	if page < 1 {
		page = 1
	}
	if perPage < 1 || perPage > 100 {
		perPage = 20
	}

	users, total, err := p.layanan.AmbilDenganPagination(cari, page, perPage)
	if err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": "Gagal mengambil data user"})
	}

	totalHalaman := int(total) / perPage
	if int(total)%perPage != 0 {
		totalHalaman++
	}

	return c.JSON(fiber.Map{
		"data":          users,
		"total":         total,
		"page":          page,
		"per_page":      perPage,
		"total_halaman": totalHalaman,
	})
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
	// Hash password dengan MD5 sesuai skema existing
	if user.Password != "" {
		user.Password = fmt.Sprintf("%x", md5.Sum([]byte(user.Password)))
	}
	if err := p.layanan.Buat(&user); err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": "Gagal menambah user"})
	}
	return c.Status(201).JSON(user)
}

func (p *UserPengendali) Perbarui(c *fiber.Ctx) error {
    id, _ := strconv.ParseUint(c.Params("id"), 10, 32)

    var input struct {
        Username string `json:"username"`
        IDLevel  uint   `json:"id_level"`
        IDUnit   string `json:"id_unit"`
        Password string `json:"password"`
    }

    if err := c.BodyParser(&input); err != nil {
        return c.Status(400).JSON(fiber.Map{"pesan": "Format data tidak valid"})
    }

    user := &model.User{
        IDUser:   uint(id),
        Username: input.Username,
        IDLevel:  input.IDLevel,
        IDUnit:   input.IDUnit,
    }

    // Hash password jika diisi
    if input.Password != "" {
        user.Password = fmt.Sprintf("%x", md5.Sum([]byte(input.Password)))
    }

    if err := p.layanan.Perbarui(user); err != nil {
        return c.Status(500).JSON(fiber.Map{"pesan": "Gagal memperbarui user"})
    }
    return c.JSON(fiber.Map{"pesan": "Berhasil diperbarui"})
}

func (p *UserPengendali) ToggleStatus(c *fiber.Ctx) error {
	id, _ := strconv.ParseUint(c.Params("id"), 10, 32)
	if err := p.layanan.ToggleStatus(uint(id)); err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": "Gagal mengubah status user"})
	}
	return c.JSON(fiber.Map{"pesan": "Status berhasil diubah"})
}

func (p *UserPengendali) Hapus(c *fiber.Ctx) error {
	id, _ := strconv.ParseUint(c.Params("id"), 10, 32)
	if err := p.layanan.Hapus(uint(id)); err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": "Gagal menghapus user"})
	}
	return c.SendStatus(fiber.StatusNoContent)
}

func (p *UserPengendali) AmbilSemuaLevel(c *fiber.Ctx) error {
	levels, err := p.layanan.AmbilSemuaLevel()
	if err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": "Gagal mengambil data level"})
	}
	return c.JSON(levels)
}