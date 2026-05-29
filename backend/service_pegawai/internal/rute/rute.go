package rute

import (
	"service_pegawai/internal/middleware"
	"service_pegawai/internal/pengendali"

	"github.com/gofiber/fiber/v2"
)

func SetupRute(
	app *fiber.App,
	pegawaiPengendali *pengendali.PegawaiPengendali,
	unitPengendali *pengendali.UnitPengendali,
	jabatanPengendali *pengendali.JabatanPengendali,
	bidangPengendali *pengendali.BidangPengendali,
	departemenPengendali *pengendali.DepartemenPengendali,
	statusKerjaPengendali *pengendali.StatusKerjaPengendali,
	userPengendali *pengendali.UserPengendali,
) {
	api := app.Group("/api/v1")
	api.Get("/health", func(c *fiber.Ctx) error { return c.SendString("OK") })

	// Rute Pegawai
	pegawai := api.Group("/pegawai")
	pegawai.Use(middleware.AuthMiddleware())
	pegawai.Get("/", pegawaiPengendali.AmbilSemua)
	pegawai.Get("/cari", pegawaiPengendali.CariByNIK)
	pegawai.Get("/:id", pegawaiPengendali.AmbilBerdasarkanID)
	pegawai.Post("/", pegawaiPengendali.Tambah)
	pegawai.Put("/:id", pegawaiPengendali.Perbarui)
	pegawai.Delete("/:id", pegawaiPengendali.Hapus)

	// Admin routes
	admin := api.Group("/admin")
	admin.Use(middleware.AuthMiddleware())

	// Unit
	unit := admin.Group("/unit")
	unit.Get("/", unitPengendali.AmbilSemua)
	unit.Get("/:id", unitPengendali.AmbilByID)
	unit.Post("/", unitPengendali.Buat)
	unit.Put("/:id", unitPengendali.Perbarui)
	unit.Delete("/:id", unitPengendali.Hapus)

	// Jabatan
	jabatan := admin.Group("/jabatan")
	jabatan.Get("/", jabatanPengendali.AmbilSemua)
	jabatan.Get("/:id", jabatanPengendali.AmbilByID)
	jabatan.Post("/", jabatanPengendali.Buat)
	jabatan.Put("/:id", jabatanPengendali.Perbarui)
	jabatan.Delete("/:id", jabatanPengendali.Hapus)

	// Bidang
	bidang := admin.Group("/bidang")
	bidang.Get("/", bidangPengendali.AmbilSemua)
	bidang.Get("/:id", bidangPengendali.AmbilByID)
	bidang.Post("/", bidangPengendali.Buat)
	bidang.Put("/:id", bidangPengendali.Perbarui)
	bidang.Delete("/:id", bidangPengendali.Hapus)

	// Departemen
	departemen := admin.Group("/departemen")
	departemen.Get("/", departemenPengendali.AmbilSemua)
	departemen.Get("/:id", departemenPengendali.AmbilByID)
	departemen.Post("/", departemenPengendali.Buat)
	departemen.Put("/:id", departemenPengendali.Perbarui)
	departemen.Delete("/:id", departemenPengendali.Hapus)

	// Status Kerja
	statusKerja := admin.Group("/status-kerja")
	statusKerja.Get("/", statusKerjaPengendali.AmbilSemua)
	statusKerja.Get("/:id", statusKerjaPengendali.AmbilByID)
	statusKerja.Post("/", statusKerjaPengendali.Buat)
	statusKerja.Put("/:id", statusKerjaPengendali.Perbarui)
	statusKerja.Delete("/:id", statusKerjaPengendali.Hapus)

	// User & Level
	user := admin.Group("/user")
	user.Get("/", userPengendali.AmbilSemua)
	user.Get("/:id", userPengendali.AmbilByID)
	user.Post("/", userPengendali.Buat)
	user.Put("/:id", userPengendali.Perbarui)
	user.Put("/:id/toggle-status", userPengendali.ToggleStatus)
	user.Delete("/:id", userPengendali.Hapus)

	level := admin.Group("/level")
	level.Get("/", userPengendali.AmbilSemuaLevel)
}