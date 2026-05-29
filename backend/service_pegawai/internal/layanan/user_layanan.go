package layanan

import (
	"service_pegawai/internal/model"
	"service_pegawai/internal/repositori"
)

type UserLayanan struct {
	repo *repositori.UserRepositori
}

func NewUserLayanan(repo *repositori.UserRepositori) *UserLayanan {
	return &UserLayanan{repo: repo}
}

func (l *UserLayanan) AmbilSemua(cari string, limit int) ([]model.User, error) {
	return l.repo.AmbilSemua(cari, limit)
}

func (l *UserLayanan) AmbilByID(id uint) (*model.User, error) {
	return l.repo.AmbilByID(id)
}

func (l *UserLayanan) Buat(user *model.User) error {
	return l.repo.Buat(user)
}

func (l *UserLayanan) Perbarui(user *model.User) error {
	return l.repo.Perbarui(user)
}

func (l *UserLayanan) ToggleStatus(id uint) error {
	user, err := l.repo.AmbilByID(id)
	if err != nil {
		return err
	}
	newStatus := 1
	if user.LoginOnline == 1 {
		newStatus = 0
	}
	return l.repo.PerbaruiStatus(id, newStatus)
}

func (l *UserLayanan) Hapus(id uint) error {
	return l.repo.Hapus(id)
}

func (l *UserLayanan) AmbilSemuaLevel() ([]model.UserLevel, error) {
	return l.repo.AmbilSemuaLevel()
}

func (s *UserLayanan) AmbilDenganPagination(cari string, page, perPage int) ([]model.User, int64, error) {
	return s.repo.AmbilDenganPagination(cari, page, perPage)
}