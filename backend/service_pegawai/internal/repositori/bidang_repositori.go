package repositori

import (
	"service_pegawai/internal/model"
	"gorm.io/gorm"
)

type BidangRepositori struct {
	db *gorm.DB
}

func NewBidangRepositori(db *gorm.DB) *BidangRepositori {
	return &BidangRepositori{db: db}
}

func (r *BidangRepositori) AmbilSemua() ([]model.Bidang, error) {
	var bidang []model.Bidang
	err := r.db.Find(&bidang).Error
	return bidang, err
}

func (r *BidangRepositori) AmbilByID(id uint) (*model.Bidang, error) {
	var bidang model.Bidang
	err := r.db.First(&bidang, id).Error
	return &bidang, err
}

func (r *BidangRepositori) Buat(bidang *model.Bidang) error {
	return r.db.Create(bidang).Error
}

func (r *BidangRepositori) Perbarui(bidang *model.Bidang) error {
	return r.db.Save(bidang).Error
}

func (r *BidangRepositori) Hapus(id uint) error {
	return r.db.Delete(&model.Bidang{}, id).Error
}