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

func (u *UserPengendali) AmbilSemua(c *fiber.Ctx) error {
	cari := c.Query("cari")
	pageStr := c.Query("page")
	perPageStr := c.Query("per_page")
	if cari != "" || pageStr != "" || perPageStr != "" {
		page, _ := strconv.Atoi(pageStr)
		perPage, _ := strconv.Atoi(perPageStr)
		users, total, err := u.layanan.AmbilDenganPaginationDetail(cari, page, perPage)
		if err != nil {
			return c.Status(500).JSON(fiber.Map{"pesan": err.Error()})
		}
		return c.JSON(fiber.Map{
			"data":     users,
			"total":    total,
			"page":     page,
			"per_page": perPage,
		})
	}

	levelStr := c.Query("level")
	minLevelStr := c.Query("min_level")
	var level, minLevel uint
	if levelStr != "" {
		l, _ := strconv.ParseUint(levelStr, 10, 32)
		level = uint(l)
	}
	if minLevelStr != "" {
		ml, _ := strconv.ParseUint(minLevelStr, 10, 32)
		minLevel = uint(ml)
	}
	users, err := u.layanan.AmbilSemuaDenganNama(level, minLevel)
	if err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": err.Error()})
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

func (p *UserPengendali) UbahPassword(c *fiber.Ctx) error {
	id, err := strconv.ParseUint(c.Params("id"), 10, 32)
	if err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "ID user tidak valid"})
	}

	var input struct {
		PasswordLama       string `json:"password_lama"`
		PasswordBaru       string `json:"password_baru"`
		KonfirmasiPassword string `json:"konfirmasi_password"`
	}

	if err := c.BodyParser(&input); err != nil {
		return c.Status(400).JSON(fiber.Map{"pesan": "Format data tidak valid"})
	}

	if input.PasswordLama == "" || input.PasswordBaru == "" || input.KonfirmasiPassword == "" {
		return c.Status(422).JSON(fiber.Map{"pesan": "Semua field password wajib diisi"})
	}
	if input.PasswordBaru != input.KonfirmasiPassword {
		return c.Status(422).JSON(fiber.Map{"pesan": "Password baru dan konfirmasi harus sama"})
	}

	if err := p.layanan.UbahPassword(uint(id), input.PasswordLama, input.PasswordBaru); err != nil {
		return c.Status(422).JSON(fiber.Map{"pesan": err.Error()})
	}

	return c.JSON(fiber.Map{"pesan": "Password berhasil diperbarui"})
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

// AmbilApprovers - Query users untuk approval chain
// GET /admin/users/approvers?id_unit={unit}&level={level}&min_level={level}
func (p *UserPengendali) AmbilApprovers(c *fiber.Ctx) error {
	idUnitStr := c.Query("id_unit", "")
	levelStr := c.Query("level", "")
	minLevelStr := c.Query("min_level", "")

	var filters map[string]interface{}
	filters = make(map[string]interface{})

	if idUnitStr != "" {
		filters["id_unit"] = idUnitStr
	}

	if levelStr != "" {
		if level, err := strconv.ParseUint(levelStr, 10, 32); err == nil {
			filters["id_level"] = uint(level)
		}
	}

	if minLevelStr != "" {
		if minLevel, err := strconv.ParseUint(minLevelStr, 10, 32); err == nil {
			filters["min_level"] = uint(minLevel)
		}
	}

	users, err := p.layanan.AmbilApprovers(filters)
	if err != nil {
		return c.Status(500).JSON(fiber.Map{"pesan": "Gagal mengambil data approvers"})
	}

	return c.JSON(users)
}
