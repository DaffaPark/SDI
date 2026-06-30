package repositori

import (
	"service_absensi/internal/model"

	"gorm.io/gorm"
)

type PengajuanIzinSakitRepositori struct {
	db *gorm.DB
}

func NewPengajuanIzinSakitRepositori(db *gorm.DB) *PengajuanIzinSakitRepositori {
	return &PengajuanIzinSakitRepositori{db: db}
}

func (r *PengajuanIzinSakitRepositori) Buat(p *model.PengajuanIzinSakit) error {
	return r.db.Create(p).Error
}

func (r *PengajuanIzinSakitRepositori) AmbilSemua(status string, idPegawai uint) ([]model.PengajuanIzinSakit, error) {
	var list []model.PengajuanIzinSakit
	query := r.db
	if status != "" {
		query = query.Where("status = ?", status)
	}
	if idPegawai > 0 {
		query = query.Where("id_pegawai = ?", idPegawai)
	}
	err := query.Order("dibuat DESC").Find(&list).Error
	return list, err
}

func (r *PengajuanIzinSakitRepositori) UpdateStatus(id uint, status string, catatan *string) error {
	updates := map[string]interface{}{"status": status, "catatan": catatan}
	return r.db.Model(&model.PengajuanIzinSakit{}).Where("id_pengajuan_izin_sakit = ?", id).Updates(updates).Error
}
