package layanan

import (
	"service_pegawai/internal/model"
	"service_pegawai/internal/repositori"
)

type LookupLayanan struct {
	repo *repositori.LookupRepositori
}

func NewLookupLayanan(repo *repositori.LookupRepositori) *LookupLayanan {
	return &LookupLayanan{repo: repo}
}

func (l *LookupLayanan) AmbilStatusKawin() ([]model.StatusKawin, error) {
	return l.repo.AmbilStatusKawin()
}

func (l *LookupLayanan) AmbilGolonganDarah() ([]model.GolonganDarah, error) {
	return l.repo.AmbilGolonganDarah()
}

func (l *LookupLayanan) AmbilPendidikan() ([]model.Pendidikan, error) {
	return l.repo.AmbilPendidikan()
}
