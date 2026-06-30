package basisdata

import (
	"fmt"
	"log"
	"service_penggajian/internal/konfigurasi"

	"gorm.io/driver/mysql"
	"gorm.io/gorm"
)

var DB *gorm.DB

func SambungkanDB(konfig *konfigurasi.Konfigurasi) {
	dsn := fmt.Sprintf("%s:%s@tcp(%s:%s)/%s?charset=utf8mb4&parseTime=True&loc=Local",
		konfig.DBUser,
		konfig.DBPassword,
		konfig.DBHost,
		konfig.DBPort,
		konfig.DBName,
	)

	var err error
	DB, err = gorm.Open(mysql.Open(dsn), &gorm.Config{})
	if err != nil {
		log.Fatal("Gagal terhubung ke basis data:", err)
	}

	log.Println("Berhasil terhubung ke basis data")
}