package repositori

import (
	"service_pegawai/internal/model"
	"gorm.io/gorm"
)

type DepartemenRepositori struct {
	db *gorm.DB
}

func NewDepartemenRepositori(db *gorm.DB) *DepartemenRepositori {
	return &DepartemenRepositori{db: db}
}

func (r *DepartemenRepositori) AmbilSemua() ([]model.Departemen, error) {
	var departemen []model.Departemen
	err := r.db.Find(&departemen).Error
	return departemen, err
}

func (r *DepartemenRepositori) AmbilByID(id uint) (*model.Departemen, error) {
	var departemen model.Departemen
	err := r.db.First(&departemen, id).Error
	return &departemen, err
}

func (r *DepartemenRepositori) Buat(departemen *model.Departemen) error {
	return r.db.Create(departemen).Error
}

func (r *DepartemenRepositori) Perbarui(departemen *model.Departemen) error {
	return r.db.Save(departemen).Error
}

func (r *DepartemenRepositori) Hapus(id uint) error {
	return r.db.Delete(&model.Departemen{}, id).Error
}