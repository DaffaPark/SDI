package layanan

import (
	"errors"
	"service_pegawai/internal/model"
	"service_pegawai/internal/repositori"
)

type JabatanLayanan struct {
	repo *repositori.JabatanRepositori
}

func NewJabatanLayanan(repo *repositori.JabatanRepositori) *JabatanLayanan {
	return &JabatanLayanan{repo: repo}
}

func (l *JabatanLayanan) AmbilSemua() ([]model.Jabatan, error) {
	return l.repo.AmbilSemua()
}

func (l *JabatanLayanan) AmbilByID(id uint) (*model.Jabatan, error) {
	if id == 0 {
		return nil, errors.New("ID tidak valid")
	}
	return l.repo.AmbilByID(id)
}

func (l *JabatanLayanan) Buat(jabatan *model.Jabatan) error {
	if jabatan.NamaJabatan == "" {
		return errors.New("Nama jabatan wajib diisi")
	}
	return l.repo.Buat(jabatan)
}

func (l *JabatanLayanan) Perbarui(jabatan *model.Jabatan) error {
	if jabatan.IDJabatan == 0 {
		return errors.New("ID jabatan tidak valid")
	}
	if jabatan.NamaJabatan == "" {
		return errors.New("Nama jabatan wajib diisi")
	}
	return l.repo.Perbarui(jabatan)
}

func (l *JabatanLayanan) Hapus(id uint) error {
	if id == 0 {
		return errors.New("ID tidak valid")
	}
	return l.repo.Hapus(id)
}