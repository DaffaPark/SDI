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
	absensiAdminPengendali *pengendali.AbsensiAdminPengendali,
) {
	api := app.Group("/api/v1")
	api.Get("/health", func(c *fiber.Ctx) error { return c.SendString("OK") })

	// ========== KARYAWAN ==========
	// Rute Jadwal (karyawan)
	jadwal := api.Group("/jadwal")
	jadwal.Use(middleware.AuthMiddleware())
	jadwal.Get("/hari-ini", jadwalPengendali.AmbilJadwalHariIni)
	jadwal.Get("/bulanan", jadwalPengendali.AmbilJadwalBulanan)

	// Rute Absensi (karyawan)
	absensi := api.Group("/absensi")
	absensi.Use(middleware.AuthMiddleware())
	absensi.Post("/masuk", absensiPengendali.AbsenMasuk)
	absensi.Post("/pulang", absensiPengendali.AbsenPulang)
	absensi.Get("/riwayat", absensiPengendali.AmbilRiwayatAbsensi)
	absensi.Get("/rekap", absensiPengendali.AmbilRekapBulanan)

	// ========== ADMIN ==========
	admin := api.Group("/admin")
	admin.Use(middleware.AuthMiddleware(), middleware.PerluRole("admin"))

	// Shift
	shift := admin.Group("/shift")
	shift.Get("/", shiftAdminPengendali.AmbilSemua)
	shift.Get("/:id", shiftAdminPengendali.AmbilByID)
	shift.Post("/", shiftAdminPengendali.Buat)
	shift.Put("/:id", shiftAdminPengendali.Perbarui)
	shift.Delete("/:id", shiftAdminPengendali.Hapus)

	// Jadwal Admin
	jadwalAdmin := admin.Group("/jadwal")
	jadwalAdmin.Get("/", jadwalAdminPengendali.AmbilSemua)
	jadwalAdmin.Post("/batch", jadwalAdminPengendali.BuatBatch)
	jadwalAdmin.Delete("/", jadwalAdminPengendali.Hapus)

	// Absensi Admin
	absensiAdmin := admin.Group("/absensi")
	absensiAdmin.Get("/", absensiAdminPengendali.AmbilSemua)
	absensiAdmin.Put("/:id", absensiAdminPengendali.Update)
	absensiAdmin.Delete("/:id", absensiAdminPengendali.Hapus)
	absensiAdmin.Post("/", absensiAdminPengendali.TambahManual)
}