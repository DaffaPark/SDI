package layanan

import (
	"errors"
	"service_absensi/internal/model"
	"service_absensi/internal/repositori"
)

type ShiftLayanan struct {
	repo *repositori.ShiftRepositori
}

func NewShiftLayanan(repo *repositori.ShiftRepositori) *ShiftLayanan {
	return &ShiftLayanan{repo: repo}
}

func (l *ShiftLayanan) AmbilSemua() ([]model.Shift, error) {
	return l.repo.AmbilSemua()
}

func (l *ShiftLayanan) AmbilByID(id uint) (*model.Shift, error) {
	return l.repo.AmbilByID(id)
}

func (l *ShiftLayanan) Buat(shift *model.Shift) error {
	if shift.KodeShift == "" || shift.NamaShift == "" {
		return errors.New("Kode dan nama shift wajib diisi")
	}
	return l.repo.Buat(shift)
}

func (l *ShiftLayanan) Perbarui(shift *model.Shift) error {
	return l.repo.Perbarui(shift)
}

func (l *ShiftLayanan) Hapus(id uint) error {
	return l.repo.Hapus(id)
}