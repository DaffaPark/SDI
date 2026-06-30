package middleware

import (
	"log"
	"github.com/gofiber/fiber/v2"
)

func PerluRole(roles ...string) fiber.Handler {
	return func(c *fiber.Ctx) error {
		userRoles, ok := c.Locals("roles").([]string)
		if !ok {
			log.Println("ERROR: Tidak dapat membaca role pengguna")
			return c.Status(fiber.StatusForbidden).JSON(fiber.Map{
				"pesan": "Tidak dapat membaca role pengguna",
			})
		}

		log.Printf("DEBUG: User roles: %v, Required: %v", userRoles, roles)

		for _, required := range roles {
			for _, userRole := range userRoles {
				if userRole == required {
					log.Printf("DEBUG: Role cocok: %s", userRole)
					return c.Next()
				}
			}
		}

		log.Printf("DEBUG: Role tidak cocok")
		return c.Status(fiber.StatusForbidden).JSON(fiber.Map{
			"pesan": "Anda tidak memiliki izin untuk mengakses resource ini",
		})
	}
}