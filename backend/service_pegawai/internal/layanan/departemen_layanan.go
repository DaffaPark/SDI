package layanan

import (
	"errors"
	"service_pegawai/internal/model"
	"service_pegawai/internal/repositori"
)

type DepartemenLayanan struct {
	repo *repositori.DepartemenRepositori
}

func NewDepartemenLayanan(repo *repositori.DepartemenRepositori) *DepartemenLayanan {
	return &DepartemenLayanan{repo: repo}
}

func (l *DepartemenLayanan) AmbilSemua() ([]model.Departemen, error) {
	return l.repo.AmbilSemua()
}

func (l *DepartemenLayanan) AmbilByID(id uint) (*model.Departemen, error) {
	return l.repo.AmbilByID(id)
}

func (l *DepartemenLayanan) Buat(departemen *model.Departemen) error {
	if departemen.NamaDepartemen == "" {
		return errors.New("Nama departemen wajib diisi")
	}
	return l.repo.Buat(departemen)
}

func (l *DepartemenLayanan) Perbarui(departemen *model.Departemen) error {
	return l.repo.Perbarui(departemen)
}

func (l *DepartemenLayanan) Hapus(id uint) error {
	return l.repo.Hapus(id)
}