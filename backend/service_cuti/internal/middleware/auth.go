package middleware

import (
    "strings"
    "github.com/gofiber/fiber/v2"
    "github.com/golang-jwt/jwt/v5"
)

type Claims struct {
    PegawaiID uint `json:"id_pegawai"`
    Level     uint `json:"id_level"`
    jwt.RegisteredClaims
}

var JWTSecret []byte

// InitAuth menerima secret dari konfigurasi — HARUS dipanggil dengan argumen
func InitAuth(secret string) {
    JWTSecret = []byte(secret)
}

func AuthMiddleware() fiber.Handler {
    return func(c *fiber.Ctx) error {
        authHeader := c.Get("Authorization")
        if authHeader == "" || !strings.HasPrefix(authHeader, "Bearer ") {
            return c.Status(401).JSON(fiber.Map{"error": "Token tidak ditemukan"})
        }
        tokenString := authHeader[7:]

        token, err := jwt.ParseWithClaims(tokenString, &Claims{}, func(t *jwt.Token) (interface{}, error) {
            return JWTSecret, nil
        })
        if err != nil || !token.Valid {
            return c.Status(401).JSON(fiber.Map{"error": "Token tidak valid"})
        }

        claims := token.Claims.(*Claims)
        c.Locals("claims", claims)
        return c.Next()
    }
}