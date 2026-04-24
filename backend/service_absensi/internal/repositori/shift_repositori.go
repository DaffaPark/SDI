package repositori

import (
	"service_absensi/internal/model"
	"gorm.io/gorm"
)

type ShiftRepositori struct {
	db *gorm.DB
}

func NewShiftRepositori(db *gorm.DB) *ShiftRepositori {
	return &ShiftRepositori{db: db}
}

func (r *ShiftRepositori) AmbilSemua() ([]model.Shift, error) {
	var shifts []model.Shift
	err := r.db.Find(&shifts).Error
	return shifts, err
}

func (r *ShiftRepositori) AmbilByID(id uint) (*model.Shift, error) {
	var shift model.Shift
	err := r.db.First(&shift, id).Error
	return &shift, err
}

func (r *ShiftRepositori) Buat(shift *model.Shift) error {
	return r.db.Create(shift).Error
}

func (r *ShiftRepositori) Perbarui(shift *model.Shift) error {
	return r.db.Save(shift).Error
}

func (r *ShiftRepositori) Hapus(id uint) error {
	return r.db.Delete(&model.Shift{}, id).Error
}