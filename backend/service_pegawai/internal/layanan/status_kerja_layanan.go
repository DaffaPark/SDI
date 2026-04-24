package layanan

import (
	"errors"
	"service_pegawai/internal/model"
	"service_pegawai/internal/repositori"
)

type StatusKerjaLayanan struct {
	repo *repositori.StatusKerjaRepositori
}

func NewStatusKerjaLayanan(repo *repositori.StatusKerjaRepositori) *StatusKerjaLayanan {
	return &StatusKerjaLayanan{repo: repo}
}

func (l *StatusKerjaLayanan) AmbilSemua() ([]model.StatusKerja, error) {
	return l.repo.AmbilSemua()
}

func (l *StatusKerjaLayanan) AmbilByID(id uint) (*model.StatusKerja, error) {
	return l.repo.AmbilByID(id)
}

func (l *StatusKerjaLayanan) Buat(status *model.StatusKerja) error {
	if status.NamaStatusKerja == "" {
		return errors.New("Nama status kerja wajib diisi")
	}
	return l.repo.Buat(status)
}

func (l *StatusKerjaLayanan) Perbarui(status *model.StatusKerja) error {
	return l.repo.Perbarui(status)
}

func (l *StatusKerjaLayanan) Hapus(id uint) error {
	return l.repo.Hapus(id)
}