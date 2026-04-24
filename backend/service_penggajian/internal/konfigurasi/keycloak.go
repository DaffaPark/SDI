package konfigurasi

import "os"

type KeycloakKonfig struct {
	URL      string
	Realm    string
	ClientID string
}

func MuatKeycloakKonfig() *KeycloakKonfig {
	return &KeycloakKonfig{
		URL:      os.Getenv("KEYCLOAK_URL"),
		Realm:    os.Getenv("KEYCLOAK_REALM"),
		ClientID: os.Getenv("KEYCLOAK_CLIENT_ID"),
	}
}