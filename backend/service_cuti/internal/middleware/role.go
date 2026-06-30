package middleware

import "github.com/gofiber/fiber/v2"

func PerluRole(roles ...string) fiber.Handler {
	return func(c *fiber.Ctx) error {
		userRoles, ok := c.Locals("roles").([]string)
		if !ok {
			return c.Status(fiber.StatusForbidden).JSON(fiber.Map{"pesan": "Tidak dapat membaca role pengguna"})
		}
		for _, required := range roles {
			for _, userRole := range userRoles {
				if userRole == required {
					return c.Next()
				}
			}
		}
		return c.Status(fiber.StatusForbidden).JSON(fiber.Map{"pesan": "Anda tidak memiliki izin"})
	}
}