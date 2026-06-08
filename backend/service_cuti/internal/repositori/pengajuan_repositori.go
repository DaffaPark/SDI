package repositori

import (
	"service_cuti/internal/model"
	"gorm.io/gorm"
)

type PengajuanRepo struct { db *gorm.DB }

func NewPengajuanRepo(db *gorm.DB) *PengajuanRepo { return &PengajuanRepo{db: db} }

func (r *PengajuanRepo) Create(p *model.CutiPengajuan) error {
	return r.db.Create(p).Error
}

func (r *PengajuanRepo) FindByID(id uint) (*model.CutiPengajuan, error) {
	var p model.CutiPengajuan
	err := r.db.First(&p, id).Error
	return &p, err
}

func (r *PengajuanRepo) Update(p *model.CutiPengajuan) error {
	return r.db.Save(p).Error
}

func (r *PengajuanRepo) ListByPegawai(idPegawai uint) ([]model.CutiPengajuan, error) {
	var list []model.CutiPengajuan
	err := r.db.Where("id_pegawai = ?", idPegawai).Order("created_at DESC").Find(&list).Error
	return list, err
}

func (r *PengajuanRepo) ListAllPengajuan(status string, bulan, tahun int) ([]model.CutiPengajuan, error) {
	var list []model.CutiPengajuan
	q := r.db
	if status != "" {
		q = q.Where("status_keseluruhan = ?", status)
	}
	if bulan > 0 && tahun > 0 {
		q = q.Where("MONTH(tanggal_mulai) = ? AND YEAR(tanggal_mulai) = ?", bulan, tahun)
	}
	err := q.Order("created_at DESC").Find(&list).Error
	return list, err
}