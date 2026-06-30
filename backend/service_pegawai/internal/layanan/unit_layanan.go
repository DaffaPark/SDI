package layanan

import (
	"service_pegawai/internal/model"
	"service_pegawai/internal/repositori"
)

type UnitLayanan struct {
	repo *repositori.UnitRepositori
}

func NewUnitLayanan(repo *repositori.UnitRepositori) *UnitLayanan {
	return &UnitLayanan{repo: repo}
}

func (l *UnitLayanan) AmbilSemua() ([]model.UnitKerja, error) {
	return l.repo.AmbilSemua()
}

func (l *UnitLayanan) AmbilByID(id uint) (*model.UnitKerja, error) {
	return l.repo.AmbilByID(id)
}

func (l *UnitLayanan) Buat(unit *model.UnitKerja) error {
	return l.repo.Buat(unit)
}

func (l *UnitLayanan) Perbarui(unit *model.UnitKerja) error {
	return l.repo.Perbarui(unit)
}

func (l *UnitLayanan) Hapus(id uint) error {
	return l.repo.Hapus(id)
}