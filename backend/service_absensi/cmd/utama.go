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

	keycloakCfg := konfigurasi.MuatKeycloakKonfig()
	middleware.InisialisasiAuth(keycloakCfg)

	basisdata.SambungkanDB(konfig)

	jadwalRepo := repositori.NewJadwalRepositori(basisdata.DB)
	absensiRepo := repositori.NewAbsensiRepositori(basisdata.DB)
	shiftRepo := repositori.NewShiftRepositori(basisdata.DB)

	jadwalLayanan := layanan.NewJadwalLayanan(jadwalRepo)
	absensiLayanan := layanan.NewAbsensiLayanan(absensiRepo, jadwalRepo)
	shiftLayanan := layanan.NewShiftLayanan(shiftRepo)

	jadwalPengendali := pengendali.NewJadwalPengendali(jadwalLayanan)
	absensiPengendali := pengendali.NewAbsensiPengendali(absensiLayanan)
	shiftAdminPengendali := pengendali.NewShiftPengendali(shiftLayanan)
	jadwalAdminPengendali := pengendali.NewJadwalAdminPengendali(jadwalLayanan)

	absensiAdminLayanan := layanan.NewAbsensiAdminLayanan(absensiRepo)
	absensiAdminPengendali := pengendali.NewAbsensiAdminPengendali(absensiAdminLayanan)

	tukarDinasRepo := repositori.NewTukarDinasRepositori(basisdata.DB)
	tukarDinasLayanan := layanan.NewTukarDinasLayanan(tukarDinasRepo)
	tukarDinasPengendali := pengendali.NewTukarDinasPengendali(tukarDinasLayanan)

	pengajuanAbsenRepo := repositori.NewPengajuanAbsenRepositori(basisdata.DB)
	pengajuanAbsenLayanan := layanan.NewPengajuanAbsenLayanan(pengajuanAbsenRepo)
	pengajuanAbsenPengendali := pengendali.NewPengajuanAbsenPengendali(pengajuanAbsenLayanan)

	app := fiber.New()
	app.Use(logger.New())

	rute.SetupRute(app, absensiPengendali, jadwalPengendali, shiftAdminPengendali, jadwalAdminPengendali, absensiAdminPengendali, tukarDinasPengendali, pengajuanAbsenPengendali)

	log.Printf("Service Absensi berjalan di port %s", konfig.ServerPort)
	log.Fatal(app.Listen(":" + konfig.ServerPort))
}