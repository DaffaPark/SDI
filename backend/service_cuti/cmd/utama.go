package main

import (
	"log"
	"service_cuti/internal/basisdata"
	"service_cuti/internal/konfigurasi"
	"service_cuti/internal/layanan"
	"service_cuti/internal/middleware"
	"service_cuti/internal/pengendali"
	"service_cuti/internal/repositori"
	"service_cuti/internal/rute"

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

	pengajuanRepo := repositori.NewPengajuanRepositori(basisdata.DB)
	approvalRepo := repositori.NewApprovalRepositori(basisdata.DB)
	kategoriRepo := repositori.NewKategoriRepositori(basisdata.DB)

	cutiLayanan := layanan.NewCutiLayanan(pengajuanRepo, approvalRepo)
	kategoriLayanan := layanan.NewKategoriLayanan(kategoriRepo)

	cutiPengendali := pengendali.NewCutiPengendali(cutiLayanan)
	kategoriPengendali := pengendali.NewKategoriPengendali(kategoriLayanan)
	cutiAdminPengendali := pengendali.NewCutiAdminPengendali(cutiLayanan)

	app := fiber.New()
	app.Use(logger.New())

	rute.SetupRute(app, cutiPengendali, kategoriPengendali, cutiAdminPengendali)

	log.Printf("Service Cuti berjalan di port %s", konfig.ServerPort)
	log.Fatal(app.Listen(":" + konfig.ServerPort))
}