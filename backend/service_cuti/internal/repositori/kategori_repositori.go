package repositori

import (
	"service_cuti/internal/model"
	"gorm.io/gorm"
)

type KategoriRepo struct { db *gorm.DB }

func NewKategoriRepo(db *gorm.DB) *KategoriRepo { return &KategoriRepo{db: db} }

func (r *KategoriRepo) GetAll() ([]model.KategoriCuti, error) {
	var list []model.KategoriCuti
	err := r.db.Find(&list).Error
	return list, err
}

func (r *KategoriRepo) GetByID(id uint) (*model.KategoriCuti, error) {
	var k model.KategoriCuti
	err := r.db.First(&k, id).Error
	return &k, err
}

func (r *KategoriRepo) Create(k *model.KategoriCuti) error {
	return r.db.Create(k).Error
}

func (r *KategoriRepo) Update(k *model.KategoriCuti) error {
	return r.db.Save(k).Error
}

func (r *KategoriRepo) Delete(id uint) error {
	return r.db.Delete(&model.KategoriCuti{}, id).Error
}