package konfigurasi

import (
    "os"
    "github.com/joho/godotenv"
)

type Config struct {
    DBHost            string
    DBPort            string
    DBUser            string
    DBPassword        string
    DBName            string
    JWTSecret         string
    ServerPort        string
    PegawaiServiceURL string
}

func MuatKonfigurasi() (*Config, error) {
    _ = godotenv.Load()
    return &Config{
        DBHost:            getEnv("DB_HOST", "localhost"),
        DBPort:            getEnv("DB_PORT", "3306"),
        DBUser:            getEnv("DB_USER", "sdi"),
        DBPassword:        getEnv("DB_PASSWORD", "sdiuser"),
        DBName:            getEnv("DB_NAME", "sdm"),
        JWTSecret:         getEnv("JWT_SECRET", "defaultsecret"),
        ServerPort:        getEnv("PORT", "3002"),
        PegawaiServiceURL: getEnv("PEGAWAI_SERVICE_URL", "http://service_pegawai:3000"),
    }, nil
}

func getEnv(key, fallback string) string {
    if val := os.Getenv(key); val != "" {
        return val
    }
    return fallback
}
