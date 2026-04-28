package layanan

import (
    "service_pegawai/internal/model"
    "service_pegawai/internal/repositori"
)

type UserLevelLayanan struct {
    repo *repositori.UserLevelRepositori
}

func NewUserLevelLayanan(repo *repositori.UserLevelRepositori) *UserLevelLayanan {
    return &UserLevelLayanan{repo: repo}
}

func (l *UserLevelLayanan) AmbilSemua() ([]model.UserLevel, error) {
    return l.repo.AmbilSemua()
}