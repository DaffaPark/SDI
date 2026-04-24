package repositori

import (
	"service_pegawai/internal/model"
	"gorm.io/gorm"
)

type UnitRepositori struct {
	db *gorm.DB
}

func NewUnitRepositori(db *gorm.DB) *UnitRepositori {
	return &UnitRepositori{db: db}
}

func (r *UnitRepositori) AmbilSemua() ([]model.UnitKerja, error) {
	var units []model.UnitKerja
	err := r.db.Find(&units).Error
	return units, err
}

func (r *UnitRepositori) AmbilByID(id uint) (*model.UnitKerja, error) {
	var unit model.UnitKerja
	err := r.db.First(&unit, id).Error
	return &unit, err
}

func (r *UnitRepositori) Buat(unit *model.UnitKerja) error {
	return r.db.Create(unit).Error
}

func (r *UnitRepositori) Perbarui(unit *model.UnitKerja) error {
	return r.db.Save(unit).Error
}

func (r *UnitRepositori) Hapus(id uint) error {
	return r.db.Delete(&model.UnitKerja{}, id).Error
}