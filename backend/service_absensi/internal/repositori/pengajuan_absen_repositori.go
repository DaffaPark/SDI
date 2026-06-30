package repositori

import (
	"errors"
	"service_absensi/internal/model"
	"strings"
	"time"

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

func (r *PengajuanAbsenRepositori) UpdateStatus(id uint, status string, akun uint) error {
	return r.db.Transaction(func(tx *gorm.DB) error {
		var pengajuan model.PengajuanLupaAbsen
		if err := tx.First(&pengajuan, "id_pengajuan_absen = ?", id).Error; err != nil {
			return err
		}

		if status == "disetujui" {
			if err := r.simpanAbsensiDariPengajuan(tx, &pengajuan, akun); err != nil {
				return err
			}
		}

		return tx.Model(&model.PengajuanLupaAbsen{}).
			Where("id_pengajuan_absen = ?", id).
			Update("status", status).Error
	})
}

func (r *PengajuanAbsenRepositori) simpanAbsensiDariPengajuan(tx *gorm.DB, pengajuan *model.PengajuanLupaAbsen, akun uint) error {
	tanggal, err := parseTanggalPengajuan(pengajuan.Tanggal)
	if err != nil {
		return err
	}

	var existing model.Absensi
	err = tx.Where("id_pegawai = ? AND DATE(tgl_absen) = ?", pengajuan.IDPegawai, tanggal.Format("2006-01-02")).First(&existing).Error
	if err != nil && !errors.Is(err, gorm.ErrRecordNotFound) {
		return err
	}

	jamMasuk := pengajuan.JamMasuk
	jamPulang := pengajuan.JamPulang

	if errors.Is(err, gorm.ErrRecordNotFound) {
		absensiBaru := model.Absensi{
			IDPegawai: pengajuan.IDPegawai,
			Tanggal:   time.Date(tanggal.Year(), tanggal.Month(), tanggal.Day(), 12, 0, 0, 0, wita()),
			JamMasuk:  &jamMasuk,
			JamPulang: &jamPulang,
		}
		if akun != 0 {
			absensiBaru.UserEdit = &akun
		}
		return tx.Create(&absensiBaru).Error
	}

	updates := map[string]interface{}{
		"jam_masuk":  jamMasuk,
		"jam_pulang": jamPulang,
		"tgl_absen":  tanggal.Format("2006-01-02"),
	}
	if akun != 0 {
		updates["user_edit"] = akun
	}

	return tx.Model(&model.Absensi{}).
		Where("id_absensi = ?", existing.IDAbsensi).
		Updates(updates).Error
}

func parseTanggalPengajuan(input string) (time.Time, error) {
	text := strings.TrimSpace(input)
	if text == "" {
		return time.Time{}, errors.New("tanggal pengajuan kosong")
	}

	layouts := []string{
		time.RFC3339,
		time.RFC3339Nano,
		"2006-01-02",
		"2006-01-02 15:04:05",
		"2006-01-02 15:04",
	}

	for _, layout := range layouts {
		if parsed, parseErr := time.ParseInLocation(layout, text, wita()); parseErr == nil {
			return parsed, nil
		}
	}

	if len(text) >= 10 {
		if parsed, parseErr := time.ParseInLocation("2006-01-02", text[:10], wita()); parseErr == nil {
			return parsed, nil
		}
	}

	return time.Time{}, errors.New("format tanggal pengajuan tidak valid")
}
