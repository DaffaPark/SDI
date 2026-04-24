package repositori

import (
	"service_pegawai/internal/model"

	"gorm.io/gorm"
)

type PegawaiRepositori struct {
	db *gorm.DB
}

func NewPegawaiRepositori(db *gorm.DB) *PegawaiRepositori {
	return &PegawaiRepositori{db: db}
}

func (r *PegawaiRepositori) AmbilSemua(batas, halaman int) ([]model.Pegawai, error) {
	var pegawai []model.Pegawai
	offset := (halaman - 1) * batas
	err := r.db.Limit(batas).Offset(offset).Find(&pegawai).Error
	return pegawai, err
}

func (r *PegawaiRepositori) AmbilBerdasarkanID(id uint) (*model.Pegawai, error) {
	var pegawai model.Pegawai
	err := r.db.First(&pegawai, id).Error
	if err != nil {
		return nil, err
	}
	return &pegawai, nil
}

func (r *PegawaiRepositori) Tambah(pegawai *model.Pegawai) error {
	return r.db.Create(pegawai).Error
}

func (r *PegawaiRepositori) Perbarui(pegawai *model.Pegawai) error {
	// Save akan mengupdate semua field, termasuk yang kosong.
	// Untuk update partial bisa menggunakan Updates()
	return r.db.Save(pegawai).Error
}

func (r *PegawaiRepositori) Hapus(id uint) error {
	return r.db.Delete(&model.Pegawai{}, id).Error
}