package repositori

import (
	"service_cuti/internal/model"
	"gorm.io/gorm"
)

type PegawaiRepo struct { db *gorm.DB }

func NewPegawaiRepo(db *gorm.DB) *PegawaiRepo { return &PegawaiRepo{db: db} }

func (r *PegawaiRepo) FindByID(id uint) (*model.Pegawai, error) {
	var p model.Pegawai
	err := r.db.First(&p, id).Error
	return &p, err
}