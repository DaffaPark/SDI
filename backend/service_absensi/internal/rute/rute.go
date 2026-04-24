package rute

import (
	"service_absensi/internal/middleware"
	"service_absensi/internal/pengendali"

	"github.com/gofiber/fiber/v2"
)

func SetupRute(
	app *fiber.App,
	absensiPengendali *pengendali.AbsensiPengendali,
	jadwalPengendali *pengendali.JadwalPengendali,
	shiftAdminPengendali *pengendali.ShiftPengendali,
	jadwalAdminPengendali *pengendali.JadwalAdminPengendali,
) {
	api := app.Group("/api/v1")
	api.Get("/health", func(c *fiber.Ctx) error { return c.SendString("OK") })

	// Jadwal (karyawan)
	jadwal := api.Group("/jadwal")
	jadwal.Use(middleware.AuthMiddleware())
	jadwal.Get("/hari-ini", jadwalPengendali.AmbilJadwalHariIni)
	jadwal.Get("/bulanan", jadwalPengendali.AmbilJadwalBulanan)

	// Absensi (karyawan)
	absensi := api.Group("/absensi")
	absensi.Use(middleware.AuthMiddleware())
	absensi.Post("/masuk", absensiPengendali.AbsenMasuk)
	absensi.Post("/pulang", absensiPengendali.AbsenPulang)
	absensi.Get("/riwayat", absensiPengendali.AmbilRiwayatAbsensi)
	absensi.Get("/rekap", absensiPengendali.AmbilRekapBulanan)

	// Admin: Shift & Jadwal
	admin := api.Group("/admin")
	admin.Use(middleware.AuthMiddleware(), middleware.PerluRole("admin"))

	shift := admin.Group("/shift")
	shift.Get("/", shiftAdminPengendali.AmbilSemua)
	shift.Get("/:id", shiftAdminPengendali.AmbilByID)
	shift.Post("/", shiftAdminPengendali.Buat)
	shift.Put("/:id", shiftAdminPengendali.Perbarui)
	shift.Delete("/:id", shiftAdminPengendali.Hapus)

	jadwalAdmin := admin.Group("/jadwal")
	jadwalAdmin.Get("/", jadwalAdminPengendali.AmbilSemua)
	jadwalAdmin.Post("/batch", jadwalAdminPengendali.BuatBatch)
	jadwalAdmin.Delete("/", jadwalAdminPengendali.Hapus)
}