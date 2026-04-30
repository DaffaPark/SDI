package rute

import (
	"service_penggajian/internal/middleware"
	"service_penggajian/internal/pengendali"

	"github.com/gofiber/fiber/v2"
)

func SetupRute(
	app *fiber.App,
	penggajianPengendali *pengendali.PenggajianPengendali,
	kompensasiAdminPengendali *pengendali.KompensasiPengendali,
	slipAdminPengendali *pengendali.SlipAdminPengendali,
) {
	api := app.Group("/api/v1")
	api.Get("/health", func(c *fiber.Ctx) error { return c.SendString("OK") })

	// Penggajian (karyawan)
	gaji := api.Group("/penggajian")
	gaji.Use(middleware.AuthMiddleware())
	gaji.Get("/slip", penggajianPengendali.AmbilSlipGaji)
	gaji.Get("/kompensasi", penggajianPengendali.AmbilKompensasi)

	// Admin
	admin := api.Group("/admin")
	admin.Use(middleware.AuthMiddleware(), middleware.PerluRole("admin"))

	adminKompensasi := admin.Group("/kompensasi")
	adminKompensasi.Get("/", kompensasiAdminPengendali.AmbilSemua)
	adminKompensasi.Get("/:id", kompensasiAdminPengendali.AmbilByID)
	adminKompensasi.Post("/", kompensasiAdminPengendali.Buat)
	adminKompensasi.Put("/:id", kompensasiAdminPengendali.Perbarui)
	adminKompensasi.Delete("/:id", kompensasiAdminPengendali.Hapus)

	adminSlip := admin.Group("/slip")
	adminSlip.Post("/batch", slipAdminPengendali.BuatBatch)
	adminSlip.Post("/", slipAdminPengendali.Buat)
}