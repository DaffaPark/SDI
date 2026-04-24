package main

import (
	"log"
	"service_pegawai/internal/basisdata"
	"service_pegawai/internal/konfigurasi"
	"service_pegawai/internal/layanan"
	"service_pegawai/internal/middleware"
	"service_pegawai/internal/pengendali"
	"service_pegawai/internal/repositori"
	"service_pegawai/internal/rute"

	"github.com/gofiber/fiber/v2"
	"github.com/gofiber/fiber/v2/middleware/logger"
)

func main() {
	// Muat konfigurasi database
	konfig, err := konfigurasi.MuatKonfigurasi()
	if err != nil {
		log.Fatal("Gagal memuat konfigurasi:", err)
	}

	// Muat konfigurasi Keycloak
	keycloakCfg := konfigurasi.MuatKeycloakKonfig()
	middleware.InisialisasiAuth(keycloakCfg)

	// Sambungkan ke basis data
	basisdata.SambungkanDB(konfig)

	// Repositori
	pegawaiRepo := repositori.NewPegawaiRepositori(basisdata.DB)
	unitRepo := repositori.NewUnitRepositori(basisdata.DB)
	jabatanRepo := repositori.NewJabatanRepositori(basisdata.DB)
	bidangRepo := repositori.NewBidangRepositori(basisdata.DB)
	departemenRepo := repositori.NewDepartemenRepositori(basisdata.DB)

	pegawaiLayanan := layanan.NewPegawaiLayanan(pegawaiRepo)
	unitLayanan := layanan.NewUnitLayanan(unitRepo)
	jabatanLayanan := layanan.NewJabatanLayanan(jabatanRepo)
	bidangLayanan := layanan.NewBidangLayanan(bidangRepo)
	departemenLayanan := layanan.NewDepartemenLayanan(departemenRepo)

	pegawaiPengendali := pengendali.NewPegawaiPengendali(pegawaiLayanan)
	unitPengendali := pengendali.NewUnitPengendali(unitLayanan)
	jabatanPengendali := pengendali.NewJabatanPengendali(jabatanLayanan)
	bidangPengendali := pengendali.NewBidangPengendali(bidangLayanan)
	departemenPengendali := pengendali.NewDepartemenPengendali(departemenLayanan)

	statusKerjaRepo := repositori.NewStatusKerjaRepositori(basisdata.DB)
	statusKerjaLayanan := layanan.NewStatusKerjaLayanan(statusKerjaRepo)
	statusKerjaPengendali := pengendali.NewStatusKerjaPengendali(statusKerjaLayanan)

	// Setup Fiber dan Rute
	app := fiber.New()
	app.Use(logger.New())

	rute.SetupRute(app, pegawaiPengendali, unitPengendali, jabatanPengendali, bidangPengendali, departemenPengendali, statusKerjaPengendali)
	// Jalankan server
	log.Printf("Server berjalan di port %s", konfig.ServerPort)
	log.Fatal(app.Listen(":" + konfig.ServerPort))
}