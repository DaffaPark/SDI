package repositori

import (
	"service_pegawai/internal/model"

	"gorm.io/gorm"
)

type JabatanRepositori struct {
	db *gorm.DB
}

func NewJabatanRepositori(db *gorm.DB) *JabatanRepositori {
	return &JabatanRepositori{db: db}
}

func (r *JabatanRepositori) AmbilSemua() ([]model.Jabatan, error) {
	var jabatan []model.Jabatan
	err := r.db.Find(&jabatan).Error
	return jabatan, err
}

func (r *JabatanRepositori) AmbilByID(id uint) (*model.Jabatan, error) {
	var jabatan model.Jabatan
	err := r.db.First(&jabatan, id).Error
	if err != nil {
		return nil, err
	}
	return &jabatan, nil
}

func (r *JabatanRepositori) Buat(jabatan *model.Jabatan) error {
	return r.db.Create(jabatan).Error
}

func (r *JabatanRepositori) Perbarui(jabatan *model.Jabatan) error {
	return r.db.Save(jabatan).Error
}

func (r *JabatanRepositori) Hapus(id uint) error {
	return r.db.Delete(&model.Jabatan{}, id).Error
}