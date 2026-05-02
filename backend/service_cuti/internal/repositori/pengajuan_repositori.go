package repositori

import (
	"service_cuti/internal/model"
	"gorm.io/gorm"
)

type PengajuanRepositori struct {
	db *gorm.DB
}

func NewPengajuanRepositori(db *gorm.DB) *PengajuanRepositori {
	return &PengajuanRepositori{db: db}
}

func (r *PengajuanRepositori) BuatPengajuan(pengajuan *model.PengajuanCuti) error {
    return r.db.Omit(
        "KonfKaunitTgl",
        "KonfKabagKabidTgl",
        "KonfKasubagKasieTgl",
    ).Create(pengajuan).Error
}

func (r *PengajuanRepositori) AmbilSemuaPengajuan(idPegawai uint) ([]model.PengajuanCuti, error) {
	var pengajuan []model.PengajuanCuti
	err := r.db.Preload("Kategori").Where("id_pegawai = ?", idPegawai).Order("dibuat DESC").Find(&pengajuan).Error
	return pengajuan, err
}

func (r *PengajuanRepositori) AmbilPengajuanByID(id uint) (*model.PengajuanCuti, error) {
	var p model.PengajuanCuti
	err := r.db.Preload("Kategori").First(&p, id).Error
	return &p, err
}
func (r *PengajuanRepositori) UpdateStatus(idPengajuan uint, status uint) error {
    return r.db.Model(&model.PengajuanCuti{}).
        Where("id_pengambilan_cuti = ?", idPengajuan).
        Update("status_pengambilan", status).Error
}

func (r *PengajuanRepositori) UpdateStatusDirect(idPengajuan uint, status uint) error {
    return r.db.Model(&model.PengajuanCuti{}).Where("id_pengambilan_cuti = ?", idPengajuan).Update("status_pengambilan", status).Error
}

// AmbilSemuaAdmin mengambil semua pengajuan dengan filter
func (r *PengajuanRepositori) AmbilSemuaAdmin(status string, idUnit uint, bulan, tahun int) ([]model.PengajuanCuti, error) {
	var pengajuan []model.PengajuanCuti
	query := r.db.Preload("Kategori").Joins("JOIN pegawai ON pegawai.id_pegawai = pegawai_pengambilan_cuti.id_pegawai")
	
	if status != "" {
		// status: proses (1), selesai (2), batal (0)
		var statusInt uint
		switch status {
		case "proses": statusInt = 1
		case "selesai": statusInt = 2
		case "batal": statusInt = 0
		}
		if status != "" {
			query = query.Where("status_pengambilan = ?", statusInt)
		}
	}
	if idUnit > 0 {
		query = query.Where("pegawai.id_unit = ?", idUnit)
	}
	if bulan > 0 && tahun > 0 {
		query = query.Where("MONTH(tgl_cuti) = ? AND YEAR(tgl_cuti) = ?", bulan, tahun)
	}
	
	err := query.Order("dibuat DESC").Find(&pengajuan).Error
	return pengajuan, err
}