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

	middleware.InitAuth(konfig.JWTSecret)
	basisdata.SambungkanDB(konfig)
	db := basisdata.DB

	pengajuanRepo := repositori.NewPengajuanRepo(db)
	approvalRepo := repositori.NewApprovalRepo(db)
	pengambilanRepo := repositori.NewPengambilanRepo(db)
	kategoriRepo := repositori.NewKategoriRepo(db)
	pegawaiRepo := repositori.NewPegawaiRepo(db)

	cutiLayanan := layanan.NewCutiLayanan(pengajuanRepo, approvalRepo, pengambilanRepo, pegawaiRepo)
	kategoriLayanan := layanan.NewKategoriLayanan(kategoriRepo)
	chainLayanan := layanan.NewApprovalChainLayanan(konfig.PegawaiServiceURL)

	cutiPengendali := pengendali.NewCutiPengendali(cutiLayanan, chainLayanan)
	kategoriPengendali := pengendali.NewKategoriPengendali(kategoriLayanan)

	app := fiber.New()
	app.Use(logger.New())

	rute.SetupRute(app, cutiPengendali, kategoriPengendali)

	log.Printf("Service Cuti berjalan di port %s", konfig.ServerPort)
	log.Fatal(app.Listen(":" + konfig.ServerPort))
}