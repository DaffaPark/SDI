package main

import (
	"log"
	"service_absensi/internal/basisdata"
	"service_absensi/internal/konfigurasi"
	"service_absensi/internal/layanan"
	"service_absensi/internal/middleware"
	"service_absensi/internal/pengendali"
	"service_absensi/internal/repositori"
	"service_absensi/internal/rute"

	"github.com/gofiber/fiber/v2"
	"github.com/gofiber/fiber/v2/middleware/logger"
)

func main() {
	konfig, err := konfigurasi.MuatKonfigurasi()
	if err != nil {
		log.Fatal("Gagal memuat konfigurasi:", err)
	}

	// Inisialisasi middleware JWT internal
	middleware.InitAuth(konfig.JWTSecret)

	basisdata.SambungkanDB(konfig)

	jadwalRepo := repositori.NewJadwalRepositori(basisdata.DB)
	absensiRepo := repositori.NewAbsensiRepositori(basisdata.DB)
	shiftRepo := repositori.NewShiftRepositori(basisdata.DB)
	tukarDinasRepo := repositori.NewTukarDinasRepositori(basisdata.DB)
	pengajuanAbsenRepo := repositori.NewPengajuanAbsenRepositori(basisdata.DB)
	pengajuanIzinSakitRepo := repositori.NewPengajuanIzinSakitRepositori(basisdata.DB)

	jadwalLayanan := layanan.NewJadwalLayanan(jadwalRepo)
	absensiLayanan := layanan.NewAbsensiLayanan(absensiRepo, jadwalRepo)
	shiftLayanan := layanan.NewShiftLayanan(shiftRepo)
	tukarDinasLayanan := layanan.NewTukarDinasLayanan(tukarDinasRepo)
	pengajuanAbsenLayanan := layanan.NewPengajuanAbsenLayanan(pengajuanAbsenRepo)
	pengajuanIzinSakitLayanan := layanan.NewPengajuanIzinSakitLayanan(pengajuanIzinSakitRepo)
	absensiAdminLayanan := layanan.NewAbsensiAdminLayanan(absensiRepo)

	jadwalPengendali := pengendali.NewJadwalPengendali(jadwalLayanan)
	absensiPengendali := pengendali.NewAbsensiPengendali(absensiLayanan)
	shiftAdminPengendali := pengendali.NewShiftPengendali(shiftLayanan)
	jadwalAdminPengendali := pengendali.NewJadwalAdminPengendali(jadwalLayanan)
	absensiAdminPengendali := pengendali.NewAbsensiAdminPengendali(absensiAdminLayanan)
	tukarDinasPengendali := pengendali.NewTukarDinasPengendali(tukarDinasLayanan)
	pengajuanAbsenPengendali := pengendali.NewPengajuanAbsenPengendali(pengajuanAbsenLayanan)
	pengajuanIzinSakitPengendali := pengendali.NewPengajuanIzinSakitPengendali(pengajuanIzinSakitLayanan)

	app := fiber.New()
	app.Use(logger.New())

	rute.SetupRute(app, absensiPengendali, jadwalPengendali, shiftAdminPengendali, jadwalAdminPengendali, absensiAdminPengendali, tukarDinasPengendali, pengajuanAbsenPengendali, pengajuanIzinSakitPengendali)

	log.Printf("Service Absensi berjalan di port %s", konfig.ServerPort)
	log.Fatal(app.Listen(":" + konfig.ServerPort))
}
