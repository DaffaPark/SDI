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
	shiftPengendali *pengendali.ShiftPengendali,
	jadwalAdminPengendali *pengendali.JadwalAdminPengendali,
	absensiAdminPengendali *pengendali.AbsensiAdminPengendali,
	tukarDinasPengendali *pengendali.TukarDinasPengendali,
	pengajuanAbsenPengendali *pengendali.PengajuanAbsenPengendali,
	pengajuanIzinSakitPengendali *pengendali.PengajuanIzinSakitPengendali,
) {
	api := app.Group("/api/v1")
	api.Use(middleware.AuthMiddleware())

	// Rute karyawan
	api.Get("/jadwal/hari-ini", jadwalPengendali.AmbilJadwalHariIni)
	api.Get("/jadwal/bulanan", jadwalPengendali.AmbilJadwalBulanan)
	api.Post("/absensi/masuk", absensiPengendali.AbsenMasuk)
	api.Post("/absensi/pulang", absensiPengendali.AbsenPulang)
	api.Get("/absensi/riwayat", absensiPengendali.AmbilRiwayatAbsensi)
	api.Get("/absensi/rekap", absensiPengendali.AmbilRekapBulanan)
	api.Get("/absensi/riwayat-presensi", absensiPengendali.AmbilRiwayatPresensi)
	api.Post("/tukar-dinas", tukarDinasPengendali.Buat)
	// Rute untuk karyawan mengajukan perbaikan absen
	api.Post("/pengajuan-absen", pengajuanAbsenPengendali.Buat)
	api.Post("/pengajuan-izin-sakit", pengajuanIzinSakitPengendali.Buat)

	admin := api.Group("/admin")
	admin.Get("/jadwal", jadwalAdminPengendali.AmbilSemua)
	admin.Post("/jadwal/batch", jadwalAdminPengendali.BuatBatch)
	admin.Delete("/jadwal", jadwalAdminPengendali.Hapus)
	admin.Get("/shift", shiftPengendali.AmbilSemua)
	admin.Get("/shift/:id", shiftPengendali.AmbilByID)
	admin.Post("/shift", shiftPengendali.Buat)
	admin.Put("/shift/:id", shiftPengendali.Perbarui)
	admin.Delete("/shift/:id", shiftPengendali.Hapus)

	admin.Get("/absensi", absensiAdminPengendali.AmbilSemua)
	admin.Post("/absensi", absensiAdminPengendali.TambahManual)
	admin.Put("/absensi/:id", absensiAdminPengendali.Update)
	admin.Delete("/absensi/:id", absensiAdminPengendali.Hapus)

	absen := admin.Group("/pengajuan-absen")
	absen.Get("/", pengajuanAbsenPengendali.AmbilSemua)
	absen.Put("/:id", pengajuanAbsenPengendali.UpdateStatus)

	izinSakit := admin.Group("/pengajuan-izin-sakit")
	izinSakit.Get("/", pengajuanIzinSakitPengendali.AmbilSemua)
	izinSakit.Put("/:id", pengajuanIzinSakitPengendali.UpdateStatus)
}
