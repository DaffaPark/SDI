package repositori

import (
	"gorm.io/gorm"
	"service_cuti/internal/model"
)

type PengambilanRepo struct{ db *gorm.DB }

func NewPengambilanRepo(db *gorm.DB) *PengambilanRepo { return &PengambilanRepo{db: db} }

func (r *PengambilanRepo) Create(p *model.CutiPengambilan) error {
	return r.db.Create(p).Error
}

func (r *PengambilanRepo) FindByID(id uint) (*model.CutiPengambilan, error) {
	var item model.CutiPengambilan
	err := r.db.First(&item, id).Error
	return &item, err
}

func (r *PengambilanRepo) Update(p *model.CutiPengambilan) error {
	return r.db.Save(p).Error
}

func (r *PengambilanRepo) FindByPegawai(idPegawai uint) ([]model.CutiPengambilan, error) {
	var list []model.CutiPengambilan
	err := r.db.Where("id_pegawai = ?", idPegawai).Order("tanggal_cuti ASC").Find(&list).Error
	return list, err
}

func (r *PengambilanRepo) HitungSudahDiambil(idPengajuan uint) (int, error) {
	var total int64
	err := r.db.Model(&model.CutiPengambilan{}).Where("id_pengajuan = ? AND status = ?", idPengajuan, "disetujui").Count(&total).Error
	return int(total), err
}
