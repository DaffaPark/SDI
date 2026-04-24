package middleware

import (
	"context"
	"fmt"
	"log"
	"strings"
	"sync"
	"time"

	"service_penggajian/internal/konfigurasi"

	"github.com/MicahParks/keyfunc/v2"
	"github.com/gofiber/fiber/v2"
	"github.com/golang-jwt/jwt/v5"
)

var (
	jwks        *keyfunc.JWKS
	once        sync.Once
	keycloakCfg *konfigurasi.KeycloakKonfig
)

// InisialisasiAuth dipanggil saat aplikasi mulai
func InisialisasiAuth(cfg *konfigurasi.KeycloakKonfig) {
	keycloakCfg = cfg
}

// AuthMiddleware memvalidasi token JWT dari Keycloak
func AuthMiddleware() fiber.Handler {
	// Inisialisasi JWKS hanya sekali
	once.Do(func() {
		jwksURL := fmt.Sprintf("%s/realms/%s/protocol/openid-connect/certs", keycloakCfg.URL, keycloakCfg.Realm)

		var err error
		options := keyfunc.Options{
			Ctx: context.Background(),
			RefreshErrorHandler: func(err error) {
				log.Printf("Gagal merefresh JWKS: %s", err.Error())
			},
			RefreshInterval: time.Hour,
		}

		jwks, err = keyfunc.Get(jwksURL, options)
		if err != nil {
			log.Fatalf("Gagal membuat JWKS dari %s: %s", jwksURL, err.Error())
		}
		log.Printf("Berhasil memuat JWKS dari %s", jwksURL)
	})

	return func(c *fiber.Ctx) error {
		authHeader := c.Get("Authorization")
		if authHeader == "" {
			return c.Status(fiber.StatusUnauthorized).JSON(fiber.Map{
				"pesan": "Header Authorization tidak ditemukan",
			})
		}

		parts := strings.Split(authHeader, " ")
		if len(parts) != 2 || parts[0] != "Bearer" {
			return c.Status(fiber.StatusUnauthorized).JSON(fiber.Map{
				"pesan": "Format header Authorization tidak valid",
			})
		}
		tokenString := parts[1]

		// Validasi token
		token, err := jwt.Parse(tokenString, jwks.Keyfunc)
		if err != nil {
			log.Printf("Gagal memvalidasi token: %v", err)
			return c.Status(fiber.StatusUnauthorized).JSON(fiber.Map{
				"pesan": "Token tidak valid atau kadaluarsa",
			})
		}

		if !token.Valid {
			return c.Status(fiber.StatusUnauthorized).JSON(fiber.Map{
				"pesan": "Token tidak valid",
			})
		}

		claims, ok := token.Claims.(jwt.MapClaims)
		if !ok {
			return c.Status(fiber.StatusUnauthorized).JSON(fiber.Map{
				"pesan": "Gagal membaca klaim token",
			})
		}

		// Verifikasi issuer
		expectedIssuer := fmt.Sprintf("%s/realms/%s", keycloakCfg.URL, keycloakCfg.Realm)
		if claims["iss"] != expectedIssuer {
			log.Printf("Issuer tidak cocok: %v != %v", claims["iss"], expectedIssuer)
			return c.Status(fiber.StatusUnauthorized).JSON(fiber.Map{
				"pesan": "Issuer token tidak valid",
			})
		}

		// Verifikasi audience (client ID)
		if !cekAudience(claims, keycloakCfg.ClientID) {
			log.Printf("Audience tidak cocok, diharapkan: %s", keycloakCfg.ClientID)
			return c.Status(fiber.StatusUnauthorized).JSON(fiber.Map{
				"pesan": "Audience token tidak valid",
			})
		}

		// Ekstrak role dari realm_access
		var roles []string
		if realmAccess, ok := claims["realm_access"].(map[string]interface{}); ok {
			if r, ok := realmAccess["roles"].([]interface{}); ok {
				for _, role := range r {
					if roleStr, ok := role.(string); ok {
						roles = append(roles, roleStr)
					}
				}
			}
		}

		// Simpan claims dan roles ke context
		c.Locals("claims", claims)
		c.Locals("roles", roles)

		return c.Next()
	}
}

// cekAudience memeriksa apakah clientID ada di dalam array audience token
func cekAudience(claims jwt.MapClaims, clientID string) bool {
	switch aud := claims["aud"].(type) {
	case string:
		return aud == clientID || aud == "account"
	case []interface{}:
		for _, v := range aud {
			if s, ok := v.(string); ok && (s == clientID || s == "account") {
				return true
			}
		}
	}
	return false
}