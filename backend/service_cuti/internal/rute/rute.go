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
) {
	api := app.Group("/api/v1")
	api.Get("/health", func(c *fiber.Ctx) error { return c.SendString("OK") })

	api.Use(middleware.AuthMiddleware())

	cuti := api.Group("/cuti")
	cuti.Post("/pengajuan", cutiPengendali.BuatPengajuan)
	cuti.Get("/pengajuan", cutiPengendali.AmbilPengajuanSaya)
	cuti.Get("/pengajuan/:id", cutiPengendali.AmbilPengajuanByID)
	cuti.Post("/pengambilan", cutiPengendali.BuatPengambilan)
	cuti.Get("/pengambilan", cutiPengendali.AmbilPengambilan)
	cuti.Get("/sisa", cutiPengendali.AmbilSisaCuti)
	cuti.Get("/approvals/pending", cutiPengendali.AmbilApprovalPending)
	cuti.Get("/approval/:id", cutiPengendali.AmbilApprovalByID)
	cuti.Put("/approval/:id/setujui", cutiPengendali.SetujuiApproval)
	cuti.Put("/approval/:id/tolak", cutiPengendali.TolakApproval)

	admin := api.Group("/admin")
	kategori := admin.Group("/kategori-cuti")
	kategori.Get("/", kategoriPengendali.AmbilSemua)
	kategori.Get("/:id", kategoriPengendali.AmbilByID)
	kategori.Post("/", kategoriPengendali.Buat)
	kategori.Put("/:id", kategoriPengendali.Perbarui)
	kategori.Delete("/:id", kategoriPengendali.Hapus)

	adminCuti := admin.Group("/cuti")
	adminCuti.Get("/pengajuan", cutiPengendali.AmbilSemuaPengajuan)
	adminCuti.Put("/pengajuan/:id/status", cutiPengendali.UpdateStatusPengajuan)
}