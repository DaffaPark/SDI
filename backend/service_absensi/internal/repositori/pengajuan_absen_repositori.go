package repositori

import (
    "service_absensi/internal/model"
    "gorm.io/gorm"
)

type PengajuanAbsenRepositori struct {
    db *gorm.DB
}

func NewPengajuanAbsenRepositori(db *gorm.DB) *PengajuanAbsenRepositori {
    return &PengajuanAbsenRepositori{db: db}
}

func (r *PengajuanAbsenRepositori) Buat(p *model.PengajuanLupaAbsen) error {
    return r.db.Create(p).Error
}

func (r *PengajuanAbsenRepositori) AmbilSemua(status string, idPegawai uint) ([]model.PengajuanLupaAbsen, error) {
    var list []model.PengajuanLupaAbsen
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

func (r *PengajuanAbsenRepositori) UpdateStatus(id uint, status string) error {
    return r.db.Model(&model.PengajuanLupaAbsen{}).Where("id_pengajuan_absen = ?", id).Update("status", status).Error
}