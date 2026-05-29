package konfigurasi

import (
    "os"
    "github.com/joho/godotenv"
)

type Config struct {
    DBHost     string
    DBPort     string
    DBUser     string
    DBPassword string
    DBName     string
    JWTSecret  string
    ServerPort string
}

func Load() (*Config, error) {
    _ = godotenv.Load() // abaikan jika .env tidak ada

    return &Config{
        DBHost:     getEnv("DB_HOST", "127.0.0.1"),
        DBPort:     getEnv("DB_PORT", "3306"),
        DBUser:     getEnv("DB_USER", "sdi"),
        DBPassword: getEnv("DB_PASSWORD", "sdiuser"),
        DBName:     getEnv("DB_NAME", "sdi_old_import"),
        JWTSecret:  getEnv("JWT_SECRET", "defaultsecret123"),
        ServerPort: getEnv("PORT", "4000"),
    }, nil
}

func getEnv(key, fallback string) string {
    if val := os.Getenv(key); val != "" {
        return val
    }
    return fallback
}