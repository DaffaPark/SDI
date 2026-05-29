package middleware

import (
    "auth-service/internal/layanan"
    "strings"
    "github.com/gofiber/fiber/v2"
)

func AuthMiddleware(secret []byte) fiber.Handler {
    return func(c *fiber.Ctx) error {
        authHeader := c.Get("Authorization")
        if authHeader == "" || !strings.HasPrefix(authHeader, "Bearer ") {
            return c.Status(401).JSON(fiber.Map{"error": "Token tidak ditemukan"})
        }
        tokenString := authHeader[7:]

        claims, err := service.ValidateToken(tokenString, secret)
        if err != nil {
            return c.Status(401).JSON(fiber.Map{"error": "Token tidak valid"})
        }

        c.Locals("claims", claims)
        return c.Next()
    }
}