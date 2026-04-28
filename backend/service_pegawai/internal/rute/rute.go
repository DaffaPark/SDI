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
	jadwalAdminPengendali *pengendali.JadwalAdminPengendali,
	userPengendali *pengendali.UserPengendali,
	userLevelPengendali *pengendali.UserLevelPengendali,
) {
	api := app.Group("/api/v1")
	api.Get("/health", func(c *fiber.Ctx) error { return c.SendString("OK") })

	// Rute Pegawai (semua role bisa lihat, admin bisa CRUD)
	pegawai := api.Group("/pegawai")
	pegawai.Use(middleware.AuthMiddleware())
	pegawai.Get("/", pegawaiPengendali.AmbilSemua)
	pegawai.Get("/cari", pegawaiPengendali.CariByNIK)
	pegawai.Get("/:id", pegawaiPengendali.AmbilBerdasarkanID)
	pegawai.Post("/", middleware.PerluRole("admin"), pegawaiPengendali.Tambah)
	pegawai.Put("/:id", middleware.PerluRole("admin"), pegawaiPengendali.Perbarui)
	pegawai.Delete("/:id", middleware.PerluRole("admin"), pegawaiPengendali.Hapus)



	// Rute Admin (khusus admin)
	admin := api.Group("/admin")
	admin.Use(middleware.AuthMiddleware(), middleware.PerluRole("admin"))

	admin.Post("/sync-keycloak", pegawaiPengendali.SyncKeycloak)

	level := admin.Group("/level")
	level.Get("/", userLevelPengendali.AmbilSemua)

	jadwalAdmin := admin.Group("/jadwal")
	jadwalAdmin.Get("/", jadwalAdminPengendali.AmbilSemua)
	jadwalAdmin.Post("/batch", jadwalAdminPengendali.BuatBatch)
	jadwalAdmin.Delete("/", jadwalAdminPengendali.Hapus)

	userAdmin := admin.Group("/user")
	userAdmin.Get("/", userPengendali.AmbilSemua)
	userAdmin.Get("/:id", userPengendali.AmbilByID)
	userAdmin.Post("/", userPengendali.Buat)
	userAdmin.Put("/:id", userPengendali.Perbarui)
	userAdmin.Delete("/:id", userPengendali.Hapus)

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

	
}