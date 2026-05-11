package layanan

import (
	"errors"
	"log"
	"service_pegawai/internal/keycloak"
	"service_pegawai/internal/model"
	"service_pegawai/internal/repositori"
)

type PegawaiLayanan struct {
	repo    *repositori.PegawaiRepositori
	KClient *keycloak.KeycloakClient // ✅ Ekspor field (huruf besar)
}

func NewPegawaiLayanan(repo *repositori.PegawaiRepositori, kClient *keycloak.KeycloakClient) *PegawaiLayanan {
	return &PegawaiLayanan{repo: repo, KClient: kClient} // ✅ Gunakan KClient
}

func (l *PegawaiLayanan) AmbilSemua(batas, halaman int) ([]model.Pegawai, error) {
	if batas <= 0 {
		batas = 10
	}
	if halaman <= 0 {
		halaman = 1
	}
	return l.repo.AmbilSemua(batas, halaman)
}

func (l *PegawaiLayanan) AmbilBerdasarkanID(id uint) (*model.Pegawai, error) {
	if id == 0 {
		return nil, errors.New("ID tidak valid")
	}
	return l.repo.AmbilBerdasarkanID(id)
}

func (l *PegawaiLayanan) CariByNIK(nik string) (*model.Pegawai, error) {
	return l.repo.CariByNIK(nik)
}

func (l *PegawaiLayanan) Tambah(pegawai *model.Pegawai) error {
	if pegawai.NIK == nil || *pegawai.NIK == "" {
		return errors.New("NIK wajib diisi")
	}
	// Simpan ke database
	if err := l.repo.Tambah(pegawai); err != nil {
		return err
	}

	// Daftarkan ke Keycloak
	go func() {
		username := *pegawai.NIK
		email := username + "@gmail.com"
		password := "rsib2026"

		if err := l.KClient.CreateUser(username, email, password); err != nil { // ✅ Gunakan KClient
			log.Printf("Gagal mendaftarkan user %s ke Keycloak: %v", username, err)
		} else {
			log.Printf("User %s berhasil didaftarkan ke Keycloak", username)
		}
	}()

	return nil
}

func (l *PegawaiLayanan) Perbarui(pegawai *model.Pegawai) error {
	if pegawai.IDPegawai == 0 {
		return errors.New("ID pegawai tidak valid")
	}
	_, err := l.repo.AmbilBerdasarkanID(pegawai.IDPegawai)
	if err != nil {
		return err
	}
	return l.repo.Perbarui(pegawai)
}

func (l *PegawaiLayanan) Hapus(id uint) error {
	if id == 0 {
		return errors.New("ID tidak valid")
	}
	return l.repo.Hapus(id)
}

func (l *PegawaiLayanan) AmbilSemuaTanpaBatas() ([]model.Pegawai, error) {
    return l.repo.AmbilSemuaTanpaBatas()
}	