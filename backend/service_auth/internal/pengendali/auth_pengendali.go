package pengendali

import (
    "auth-service/internal/layanan"
    "auth-service/internal/repositori"
    "crypto/md5"
    "fmt"
    "log"
    "github.com/gofiber/fiber/v2"
)

type AuthPengendali struct {
    repo      *repositori.AuthRepository
    jwtSecret []byte
}

func NewAuthPengendali(repo *repositori.AuthRepository, secret string) *AuthPengendali {
    return &AuthPengendali{
        repo:      repo,
        jwtSecret: []byte(secret),
    }
}

type LoginRequest struct {
    Username string `json:"username"`
    Password string `json:"password"`
}

func (h *AuthPengendali) Login(c *fiber.Ctx) error {
    var req LoginRequest
    if err := c.BodyParser(&req); err != nil {
        log.Println("Error parsing body:", err)
        return c.Status(400).JSON(fiber.Map{"error": "Format request tidak valid"})
    }
    log.Printf("Request diterima: username=%s, password=%s", req.Username, req.Password)

    // 1. Cari user berdasarkan username
    user, err := h.repo.FindUserByUsername(req.Username)
    if err != nil {
        log.Println("FindUserByUsername error:", err)
        return c.Status(401).JSON(fiber.Map{"error": "Username atau password salah"})
    }
    log.Printf("User ditemukan: IDUser=%d, IDPegawai=%d, IDLevel=%d", user.IDUser, user.IDPegawai, user.IDLevel)

    // 2. Cari pegawai berdasarkan IDPegawai
    pegawai, err := h.repo.FindPegawaiByID(user.IDPegawai)
    if err != nil {
        log.Println("FindPegawaiByID error:", err)
        return c.Status(401).JSON(fiber.Map{"error": "Username atau password salah"})
    }
    log.Printf("Pegawai ditemukan: IDPegawai=%d, NoRek=%s, Nama=%s", pegawai.IDPegawai, pegawai.NoRek, pegawai.Nama)

    // 3. Validasi password
    if !validatePassword(user.Password, pegawai.NoRek, req.Password) {
        expected := ""
        if len(pegawai.NoRek) >= 6 {
            expected = pegawai.NoRek[len(pegawai.NoRek)-6:]
        }
        log.Printf("Password mismatch: expected=%s, got=%s", expected, req.Password)
        return c.Status(401).JSON(fiber.Map{"error": "Username atau password salah"})
    }
    log.Println("Password valid")

    // 4. Ambil level
    level := h.repo.GetLevelByUser(user)
    log.Printf("Level: %d", level)

    // 5. Generate token
    token, err := layanan.GenerateToken(h.jwtSecret, user.IDPegawai, level)
    if err != nil {
        log.Println("GenerateToken error:", err)
        return c.Status(500).JSON(fiber.Map{"error": "Gagal membuat token"})
    }
    log.Println("Token berhasil dibuat")

    return c.JSON(fiber.Map{
        "access_token": token,
        "token_type":   "Bearer",
        "id_pegawai":   user.IDPegawai,
        "nama":         pegawai.Nama,
        "level":        level,
        "username":     user.Username,
    })
}

func validatePassword(userPassword string, noRek string, inputPassword string) bool {
    // Cek password yang sudah direset (MD5) terlebih dahulu
    if userPassword != "" {
        md5Input := fmt.Sprintf("%x", md5.Sum([]byte(inputPassword)))
        if userPassword == md5Input {
            return true
        }
    }
    // Fallback: password default = 6 digit terakhir no_rek
    if len(noRek) >= 6 {
        return noRek[len(noRek)-6:] == inputPassword
    }
    return false
}