package keycloak

import (
	"log"
	"bytes"
	"encoding/json"
	"fmt"
	"io"
	"net/http"
	"os"
)

type KeycloakClient struct {
	BaseURL      string
	Realm        string
	ClientID     string
	ClientSecret string
	AdminToken   string
}

func NewKeycloakClient() *KeycloakClient {
	return &KeycloakClient{
		BaseURL:      os.Getenv("KEYCLOAK_URL"),
		Realm:        os.Getenv("KEYCLOAK_REALM"),
		ClientID:     "sdi-admin-api",   // client baru
		ClientSecret: "u3Kqw9w3HCa2Q7ZBdgY25yjuhOJqcRBC", // ganti dengan secret dari langkah 1
	}
}

func (c *KeycloakClient) LoginAdmin() error {
	url := fmt.Sprintf("%s/realms/master/protocol/openid-connect/token", c.BaseURL)
	payload := "grant_type=password&client_id=admin-cli&username=admin&password=admin"

	resp, err := http.Post(url, "application/x-www-form-urlencoded", bytes.NewBufferString(payload))
	if err != nil {
		return err
	}
	defer resp.Body.Close()

	if resp.StatusCode != 200 {
		body, _ := io.ReadAll(resp.Body)
		return fmt.Errorf("gagal login admin: %s", body)
	}

	var result map[string]interface{}
	json.NewDecoder(resp.Body).Decode(&result)
	c.AdminToken = result["access_token"].(string)
	log.Println("Berhasil login sebagai admin master realm")
	return nil
}

// CreateUser membuat user baru di realm sdi
func (c *KeycloakClient) CreateUser(username, email, password string) error {
	url := fmt.Sprintf("%s/admin/realms/%s/users", c.BaseURL, c.Realm)

	user := map[string]interface{}{
		"username": username,
		"email":    email,
		"enabled":  true,
		"credentials": []map[string]interface{}{
			{
				"type":      "password",
				"value":     password,
				"temporary": false,
			},
		},
	}

	jsonData, _ := json.Marshal(user)
	req, _ := http.NewRequest("POST", url, bytes.NewBuffer(jsonData))
	req.Header.Set("Content-Type", "application/json")
	req.Header.Set("Authorization", "Bearer "+c.AdminToken)

	client := &http.Client{}
	resp, err := client.Do(req)
	if err != nil {
		return err
	}
	defer resp.Body.Close()

	if resp.StatusCode != 201 {
		body, _ := io.ReadAll(resp.Body)
		return fmt.Errorf("gagal membuat user: %s", body)
	}
	return nil
}

// AddRealmRole menambahkan role ke user
func (c *KeycloakClient) AddRealmRole(userID, roleName string) error {
	// Dapatkan role ID
	url := fmt.Sprintf("%s/admin/realms/%s/roles/%s", c.BaseURL, c.Realm, roleName)
	req, _ := http.NewRequest("GET", url, nil)
	req.Header.Set("Authorization", "Bearer "+c.AdminToken)
	client := &http.Client{}
	resp, err := client.Do(req)
	if err != nil {
		return err
	}
	defer resp.Body.Close()

	if resp.StatusCode != 200 {
		return fmt.Errorf("role %s tidak ditemukan", roleName)
	}

	var role map[string]interface{}
	json.NewDecoder(resp.Body).Decode(&role)

	// Tambahkan role ke user
	url = fmt.Sprintf("%s/admin/realms/%s/users/%s/role-mappings/realm", c.BaseURL, c.Realm, userID)
	roleData := []map[string]interface{}{role}
	jsonData, _ := json.Marshal(roleData)
	req, _ = http.NewRequest("POST", url, bytes.NewBuffer(jsonData))
	req.Header.Set("Content-Type", "application/json")
	req.Header.Set("Authorization", "Bearer "+c.AdminToken)

	resp, err = client.Do(req)
	if err != nil {
		return err
	}
	defer resp.Body.Close()

	if resp.StatusCode != 204 {
		body, _ := io.ReadAll(resp.Body)
		return fmt.Errorf("gagal menambahkan role: %s", body)
	}
	return nil
}