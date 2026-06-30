package rute

import "github.com/gofiber/fiber/v2"

// SetupRute dipertahankan untuk konsistensi struktur service.
// Endpoint utama auth saat ini didaftarkan langsung di cmd/utama.go.
func SetupRute(app *fiber.App, handler fiber.Handler) {
	if handler != nil {
		app.Use(handler)
	}
}
