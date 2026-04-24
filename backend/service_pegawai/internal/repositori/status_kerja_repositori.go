package repositori

import (
	"service_pegawai/internal/model"
	"gorm.io/gorm"
)

type StatusKerjaRepositori struct {
	db *gorm.DB
}

func NewStatusKerjaRepositori(db *gorm.DB) *StatusKerjaRepositori {
	return &StatusKerjaRepositori{db: db}
}

func (r *StatusKerjaRepositori) AmbilSemua() ([]model.StatusKerja, error) {
	var status []model.StatusKerja
	err := r.db.Find(&status).Error
	return status, err
}

func (r *StatusKerjaRepositori) AmbilByID(id uint) (*model.StatusKerja, error) {
	var status model.StatusKerja
	err := r.db.First(&status, id).Error
	return &status, err
}

func (r *StatusKerjaRepositori) Buat(status *model.StatusKerja) error {
	return r.db.Create(status).Error
}

func (r *StatusKerjaRepositori) Perbarui(status *model.StatusKerja) error {
	return r.db.Save(status).Error
}

func (r *StatusKerjaRepositori) Hapus(id uint) error {
	return r.db.Delete(&model.StatusKerja{}, id).Error
}