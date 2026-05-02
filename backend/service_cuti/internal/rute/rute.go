package rute

import (
	"service_cuti/internal/middleware"
	"service_cuti/internal/pengendali"

	"github.com/gofiber/fiber/v2"
)

func SetupRute(
	app *fiber.App,
	cutiPengendali *pengendali.CutiPengendali,
	kategoriPengendali *pengendali.KategoriPengendali,
	cutiAdminPengendali *pengendali.CutiAdminPengendali,
) {
	api := app.Group("/api/v1")
	api.Get("/health", func(c *fiber.Ctx) error { return c.SendString("OK") })

	// Cuti (karyawan)
	cuti := api.Group("/cuti")
	cuti.Use(middleware.AuthMiddleware())
	cuti.Post("/pengajuan", cutiPengendali.BuatPengajuan)
	cuti.Get("/pengajuan", cutiPengendali.AmbilPengajuanSaya)
	cuti.Put("/approval/:id/setujui", middleware.PerluRole("admin", "atasan"), cutiPengendali.SetujuiApproval)
	cuti.Put("/approval/:id/tolak", middleware.PerluRole("admin", "atasan"), cutiPengendali.TolakApproval)
	

	// Kategori Cuti (publik, semua role bisa lihat)
kategoriPublic := api.Group("/kategori-cuti")
kategoriPublic.Use(middleware.AuthMiddleware())
kategoriPublic.Get("/", kategoriPengendali.AmbilSemua)


	// Admin
	admin := api.Group("/admin")
	admin.Use(middleware.AuthMiddleware(), middleware.PerluRole("admin"))

	kategori := admin.Group("/kategori-cuti")
	kategori.Get("/", kategoriPengendali.AmbilSemua)
	kategori.Get("/:id", kategoriPengendali.AmbilByID)
	kategori.Post("/", kategoriPengendali.Buat)
	kategori.Put("/:id", kategoriPengendali.Perbarui)
	kategori.Delete("/:id", kategoriPengendali.Hapus)

	adminCuti := admin.Group("/cuti")
	adminCuti.Get("/pengajuan", cutiAdminPengendali.AmbilSemuaPengajuan)
	adminCuti.Put("/pengajuan/:id/status", cutiAdminPengendali.UpdateStatusPengajuan)
}