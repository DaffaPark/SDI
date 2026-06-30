package main

import (
    "log"
    "service_penggajian/internal/basisdata"
    "service_penggajian/internal/konfigurasi"
    "service_penggajian/internal/layanan"
    "service_penggajian/internal/middleware"
    "service_penggajian/internal/pengendali"
    "service_penggajian/internal/repositori"
    "service_penggajian/internal/rute"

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

    slipRepo := repositori.NewSlipGajiRepositori(basisdata.DB)
    kompensasiRepo := repositori.NewKompensasiRepositori(basisdata.DB)

    penggajianLayanan := layanan.NewPenggajianLayanan(slipRepo, kompensasiRepo)
    kompensasiAdminLayanan := layanan.NewKompensasiLayanan(kompensasiRepo)

    penggajianPengendali := pengendali.NewPenggajianPengendali(penggajianLayanan)
    kompensasiAdminPengendali := pengendali.NewKompensasiPengendali(kompensasiAdminLayanan)
    slipAdminPengendali := pengendali.NewSlipAdminPengendali(penggajianLayanan)

    app := fiber.New()
    app.Use(logger.New())

    rute.SetupRute(app, penggajianPengendali, kompensasiAdminPengendali, slipAdminPengendali)

    log.Printf("Service Penggajian berjalan di port %s", konfig.ServerPort)
    log.Fatal(app.Listen(":" + konfig.ServerPort))
}