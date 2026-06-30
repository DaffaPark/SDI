package repositori

import (
	"service_pegawai/internal/model"

	"gorm.io/gorm"
)

type LookupRepositori struct {
	db *gorm.DB
}

func NewLookupRepositori(db *gorm.DB) *LookupRepositori {
	return &LookupRepositori{db: db}
}

func (r *LookupRepositori) AmbilStatusKawin() ([]model.StatusKawin, error) {
	var list []model.StatusKawin
	err := r.db.Order("id_status_kawin ASC").Find(&list).Error
	return list, err
}

func (r *LookupRepositori) AmbilGolonganDarah() ([]model.GolonganDarah, error) {
	var list []model.GolonganDarah
	err := r.db.Order("id_golongan_darah ASC").Find(&list).Error
	return list, err
}

func (r *LookupRepositori) AmbilPendidikan() ([]model.Pendidikan, error) {
	var list []model.Pendidikan
	err := r.db.Order("id_pendidikan ASC").Find(&list).Error
	return list, err
}
