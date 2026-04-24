package repositori

import (
	"service_absensi/internal/model"
	"time"

	"gorm.io/gorm"
)

type AbsensiRepositori struct {
	db *gorm.DB
}

func NewAbsensiRepositori(db *gorm.DB) *AbsensiRepositori {
	return &AbsensiRepositori{db: db}
}

func (r *AbsensiRepositori) AmbilAbsensiHariIni(idPegawai uint) (*model.Absensi, error) {
	var absensi model.Absensi
	today := time.Now().Format("2006-01-02")
	err := r.db.Where("id_pegawai = ? AND tgl_absen = ?", idPegawai, today).First(&absensi).Error
	if err != nil {
		return nil, err
	}
	return &absensi, nil
}

func (r *AbsensiRepositori) SimpanAbsensi(absensi *model.Absensi) error {
	return r.db.Save(absensi).Error
}

func (r *AbsensiRepositori) AmbilRiwayatAbsensi(idPegawai uint, bulan, tahun int) ([]model.Absensi, error) {
	var absensi []model.Absensi
	err := r.db.Where("id_pegawai = ? AND MONTH(tgl_absen) = ? AND YEAR(tgl_absen) = ?", idPegawai, bulan, tahun).
		Find(&absensi).Error
	return absensi, err
}

func (r *AbsensiRepositori) AmbilRekapBulanan(idPegawai uint, bulan, tahun int) (map[string]interface{}, error) {
    type Rekap struct {
        Hadir     int `json:"hadir"`
        Terlambat int `json:"terlambat"`
        Izin      int `json:"izin"`
        Sakit     int `json:"sakit"`
        Alpa      int `json:"alpa"`
    }
    
    var rekap Rekap
    // Query untuk menghitung kehadiran
    err := r.db.Raw(`
        SELECT 
            COUNT(CASE WHEN a.jam_masuk IS NOT NULL THEN 1 END) AS hadir,
            COUNT(CASE WHEN a.jam_masuk > s.jam_masuk THEN 1 END) AS terlambat,
            0 AS izin,
            0 AS sakit,
            COUNT(CASE WHEN j.id_pegawai_jadwal IS NOT NULL AND a.id_absensi IS NULL AND s.is_libur = 0 THEN 1 END) AS alpa
        FROM pegawai_jadwal j
        LEFT JOIN shift s ON j.id_shift_int = s.id_shift
        LEFT JOIN pegawai_absensi a ON j.id_pegawai = a.id_pegawai AND j.tgl_jadwal = a.tgl_absen
        WHERE j.id_pegawai = ? AND MONTH(j.tgl_jadwal) = ? AND YEAR(j.tgl_jadwal) = ?
    `, idPegawai, bulan, tahun).Scan(&rekap).Error
    
    return map[string]interface{}{
        "hadir":     rekap.Hadir,
        "terlambat": rekap.Terlambat,
        "izin":      rekap.Izin,
        "sakit":     rekap.Sakit,
        "alpa":      rekap.Alpa,
    }, err
}