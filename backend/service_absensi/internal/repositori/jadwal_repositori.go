package repositori

import (
	"service_absensi/internal/model"
	"time"
	"gorm.io/gorm/clause"
	"gorm.io/gorm"
)

type JadwalRepositori struct {
	db *gorm.DB
}

func NewJadwalRepositori(db *gorm.DB) *JadwalRepositori {
	return &JadwalRepositori{db: db}
}

func (r *JadwalRepositori) AmbilJadwalHariIni(idPegawai uint) (*model.Jadwal, error) {
	var jadwal model.Jadwal
	today := time.Now().Format("2006-01-02")
	err := r.db.Preload("Shift").
		Where("id_pegawai = ? AND tgl_jadwal = ?", idPegawai, today).
		First(&jadwal).Error
	if err != nil {
		return nil, err
	}
	return &jadwal, nil
}

func (r *JadwalRepositori) AmbilJadwalBulanan(idPegawai uint, bulan, tahun int) ([]model.Jadwal, error) {
	var jadwal []model.Jadwal
	err := r.db.Preload("Shift").
		Where("id_pegawai = ? AND MONTH(tgl_jadwal) = ? AND YEAR(tgl_jadwal) = ?", idPegawai, bulan, tahun).
		Find(&jadwal).Error
	return jadwal, err
}

// BuatBatch menyimpan banyak jadwal sekaligus (replace jika konflik)
func (r *JadwalRepositori) BuatBatch(jadwal []model.Jadwal) error {
	return r.db.Clauses(clause.OnConflict{
		Columns:   []clause.Column{{Name: "id_pegawai"}, {Name: "tgl_jadwal"}},
		DoUpdates: clause.AssignmentColumns([]string{"id_shift_int"}),
	}).Create(&jadwal).Error
}

// AmbilSemuaAdmin mengambil jadwal dengan filter (admin)
func (r *JadwalRepositori) AmbilSemuaAdmin(idUnit uint, bulan, tahun int) ([]model.Jadwal, error) {
	var jadwal []model.Jadwal
	query := r.db.Preload("Shift").Joins("JOIN pegawai ON pegawai.id_pegawai = pegawai_jadwal.id_pegawai")
	if idUnit > 0 {
		query = query.Where("pegawai.id_unit = ?", idUnit)
	}
	err := query.Where("MONTH(tgl_jadwal) = ? AND YEAR(tgl_jadwal) = ?", bulan, tahun).
		Order("pegawai.nama_pegawai, tgl_jadwal").
		Find(&jadwal).Error
	return jadwal, err
}

// HapusByPegawaiTanggal menghapus jadwal tertentu
func (r *JadwalRepositori) HapusByPegawaiTanggal(idPegawai uint, tanggal string) error {
	return r.db.Where("id_pegawai = ? AND tgl_jadwal = ?", idPegawai, tanggal).Delete(&model.Jadwal{}).Error
}