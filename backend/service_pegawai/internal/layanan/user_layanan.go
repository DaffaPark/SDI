package layanan

import (
	"errors"
	"service_pegawai/internal/model"
	"service_pegawai/internal/repositori"
)

type UserLayanan struct {
	repo *repositori.UserRepositori
}

func NewUserLayanan(repo *repositori.UserRepositori) *UserLayanan {
	return &UserLayanan{repo: repo}
}

func (l *UserLayanan) AmbilSemua() ([]model.User, error) { return l.repo.AmbilSemua() }
func (l *UserLayanan) AmbilByID(id uint) (*model.User, error) { return l.repo.AmbilByID(id) }

func (l *UserLayanan) Buat(user *model.User) error {
	if user.Username == "" {
		return errors.New("Username wajib diisi")
	}
	if user.Password == "" {
		return errors.New("Password wajib diisi")
	}
	return l.repo.Buat(user)
}

func (l *UserLayanan) Perbarui(user *model.User) error { return l.repo.Perbarui(user) }
func (l *UserLayanan) Hapus(id uint) error { return l.repo.Hapus(id) }