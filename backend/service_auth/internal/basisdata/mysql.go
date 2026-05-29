package basisdata

import (
    "auth-service/internal/konfigurasi"
    "fmt"
    "log"
    "gorm.io/driver/mysql"
    "gorm.io/gorm"
)

var DB *gorm.DB

func Connect(cfg *konfigurasi.Config) {
    dsn := fmt.Sprintf("%s:%s@tcp(%s:%s)/%s?charset=utf8mb4&parseTime=True&loc=Local",
        cfg.DBUser, cfg.DBPassword, cfg.DBHost, cfg.DBPort, cfg.DBName)
    var err error
    DB, err = gorm.Open(mysql.Open(dsn), &gorm.Config{})
    log.Println("Database connected to:", cfg.DBName)
    if err != nil {
        log.Fatal("Gagal koneksi database:", err)
    }
    log.Println("Database terkoneksi")
}