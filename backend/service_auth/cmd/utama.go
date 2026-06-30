package main

import (
    "log"

    "auth-service/internal/basisdata"
    "auth-service/internal/konfigurasi"
    "auth-service/internal/pengendali"
    "auth-service/internal/repositori"

    "github.com/gofiber/fiber/v2"
)

func main() {
    cfg, err := konfigurasi.Load()
    if err != nil {
        log.Fatal("Gagal load config:", err)
    }

    basisdata.Connect(cfg)

    repo := repositori.NewAuthRepository(basisdata.DB)
    authPengendali := pengendali.NewAuthPengendali(repo, cfg.JWTSecret)

    app := fiber.New()

    app.Post("/auth/login", authPengendali.Login)

    log.Printf("Auth Service berjalan di port %s", cfg.ServerPort)
    log.Fatal(app.Listen(":" + cfg.ServerPort))
}