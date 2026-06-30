package layanan

import (
	"service_pegawai/internal/model"
	"service_pegawai/internal/repositori"
	"strconv"
)

type UserLayanan struct {
	repo *repositori.UserRepositori
}

func NewUserLayanan(repo *repositori.UserRepositori) *UserLayanan {
	return &UserLayanan{repo: repo}
}

func (l *UserLayanan) AmbilSemua(levelStr string, minLevelInt int) ([]model.User, error) {
	var users []model.User
	var err error

	if levelStr != "" {
		level, errConv := strconv.ParseUint(levelStr, 10, 32)
		if errConv != nil {
			return nil, errConv
		}
		users, err = l.repo.GetUsersByLevel(uint(level))
	} else if minLevelInt > 0 {
		users, err = l.repo.GetUsersByMinLevel(uint(minLevelInt))
	} else {
		// Jika tidak ada filter, ambil semua (atau bisa kosong)
		users, err = l.repo.GetUsersByMinLevel(0) // level >= 0 = semua
	}
	return users, err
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

func (l *UserLayanan) UbahPassword(id uint, passwordLama, passwordBaru string) error {
	return l.repo.UbahPassword(id, passwordLama, passwordBaru)
}

func (l *UserLayanan) AmbilSemuaLevel() ([]model.UserLevel, error) {
	return l.repo.AmbilSemuaLevel()
}

func (s *UserLayanan) AmbilDenganPagination(cari string, page, perPage int) ([]model.User, int64, error) {
	return s.repo.AmbilDenganPagination(cari, page, perPage)
}

func (s *UserLayanan) AmbilDenganPaginationDetail(cari string, page, perPage int) ([]map[string]interface{}, int64, error) {
	return s.repo.AmbilDenganPaginationDetail(cari, page, perPage)
}

func (l *UserLayanan) AmbilApprovers(filters map[string]interface{}) ([]model.User, error) {
	return l.repo.AmbilApprovers(filters)
}

func (l *UserLayanan) AmbilSemuaDenganNama(level, minLevel uint) ([]map[string]interface{}, error) {
	return l.repo.AmbilSemuaDenganNama(level, minLevel)
}
