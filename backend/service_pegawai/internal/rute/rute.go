package rute

import (
	"service_pegawai/internal/middleware"
	"service_pegawai/internal/pengendali"

	"github.com/gofiber/fiber/v2"
)

func SetupRute(
	app *fiber.App,
	pegawaiPengendali *pengendali.PegawaiPengendali,
	lookupPengendali *pengendali.LookupPengendali,
	unitPengendali *pengendali.UnitPengendali,
	jabatanPengendali *pengendali.JabatanPengendali,
	bidangPengendali *pengendali.BidangPengendali,
	departemenPengendali *pengendali.DepartemenPengendali,
	statusKerjaPengendali *pengendali.StatusKerjaPengendali,
	userPengendali *pengendali.UserPengendali,
) {
	api := app.Group("/api/v1")
	api.Get("/health", func(c *fiber.Ctx) error { return c.SendString("OK") })

	// ========== PEGAWAI (dengan auth) ==========
	pegawai := api.Group("/pegawai")
	pegawai.Use(middleware.AuthMiddleware())
	pegawai.Get("/", pegawaiPengendali.AmbilSemua)
	pegawai.Get("/cari", pegawaiPengendali.CariByNIK)
	pegawai.Put("/:id/pj", pegawaiPengendali.PerbaruiPJ)
	pegawai.Get("/:id", pegawaiPengendali.AmbilBerdasarkanID)
	pegawai.Post("/", pegawaiPengendali.Tambah)
	pegawai.Put("/:id", pegawaiPengendali.Perbarui)
	pegawai.Delete("/:id", pegawaiPengendali.Hapus)

	// ========== ADMIN (semua di bawah /api/v1/admin) ==========
	admin := api.Group("/admin")
	admin.Use(middleware.AuthMiddleware())

	admin.Get("/status-kawin", lookupPengendali.AmbilStatusKawin)
	admin.Get("/golongan-darah", lookupPengendali.AmbilGolonganDarah)
	admin.Get("/pendidikan", lookupPengendali.AmbilPendidikan)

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

	// ========== USER MANAGEMENT ==========
	user := admin.Group("/user")
	// Endpoint khusus approvers (untuk service_cuti), harus sebelum /:id
	user.Get("/approvers", userPengendali.AmbilApprovers)
	user.Get("/", userPengendali.AmbilSemua)
	user.Get("/:id", userPengendali.AmbilByID)
	user.Post("/", userPengendali.Buat)
	user.Put("/password/:id", userPengendali.UbahPassword)
	user.Put("/:id/password", userPengendali.UbahPassword)
	user.Put("/:id", userPengendali.Perbarui)
	user.Put("/:id/toggle-status", userPengendali.ToggleStatus)
	user.Delete("/:id", userPengendali.Hapus)

	// Level
	level := admin.Group("/level")
	level.Get("/", userPengendali.AmbilSemuaLevel)

	// ⭐ Endpoint untuk service_cuti (filter by level dan min_level)
	// Menggunakan userPengendali.AmbilSemua yang sudah mendukung query parameter
	admin.Get("/users", userPengendali.AmbilSemua)
}
