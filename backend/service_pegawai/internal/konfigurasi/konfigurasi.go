package konfigurasi

import (
	"os"

	"github.com/joho/godotenv"
)

type Konfigurasi struct {
	DBHost     string
	DBPort     string
	DBUser     string
	DBPassword string
	DBName     string
	ServerPort string
}

func MuatKonfigurasi() (*Konfigurasi, error) {
	err := godotenv.Load()
	if err != nil {
		return nil, err
	}

	return &Konfigurasi{
		DBHost:     os.Getenv("DB_HOST"),
		DBPort:     os.Getenv("DB_PORT"),
		DBUser:     os.Getenv("DB_USER"),
		DBPassword: os.Getenv("DB_PASSWORD"),
		DBName:     os.Getenv("DB_NAME"),
		ServerPort: os.Getenv("SERVER_PORT"),
	}, nil
}