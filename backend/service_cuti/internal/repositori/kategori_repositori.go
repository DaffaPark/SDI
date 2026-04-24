package repositori

import (
	"service_cuti/internal/model"
	"gorm.io/gorm"
)

type KategoriRepositori struct {
	db *gorm.DB
}

func NewKategoriRepositori(db *gorm.DB) *KategoriRepositori {
	return &KategoriRepositori{db: db}
}

func (r *KategoriRepositori) AmbilSemua() ([]model.KategoriCuti, error) {
	var kategori []model.KategoriCuti
	err := r.db.Find(&kategori).Error
	return kategori, err
}

func (r *KategoriRepositori) AmbilByID(id uint) (*model.KategoriCuti, error) {
	var kategori model.KategoriCuti
	err := r.db.First(&kategori, id).Error
	return &kategori, err
}

func (r *KategoriRepositori) Buat(kategori *model.KategoriCuti) error {
	return r.db.Create(kategori).Error
}

func (r *KategoriRepositori) Perbarui(kategori *model.KategoriCuti) error {
	return r.db.Save(kategori).Error
}

func (r *KategoriRepositori) Hapus(id uint) error {
	return r.db.Delete(&model.KategoriCuti{}, id).Error
}