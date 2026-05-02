package repositori

import (
	"service_absensi/internal/model"
	"gorm.io/gorm"
)

type TukarDinasRepositori struct {
	db *gorm.DB
}

func NewTukarDinasRepositori(db *gorm.DB) *TukarDinasRepositori {
	return &TukarDinasRepositori{db: db}
}

func (r *TukarDinasRepositori) Buat(tukar *model.TukarDinas) error {
	return r.db.Create(tukar).Error
}

// AmbilSemua mengembalikan semua pengajuan tukar dinas dengan JOIN
func (r *TukarDinasRepositori) AmbilSemua(status string, idPegawai uint) ([]model.TukarDinasDetail, error) {
	var detail []model.TukarDinasDetail

	query := r.db.Table("pegawai_tukar_dinas").
		Select(`pegawai_tukar_dinas.*,
				p1.nama_pegawai as nama_pegawai_1,
				p2.nama_pegawai as nama_pegawai_2,
				s1.kode_shift as kode_shift_1,
				s2.kode_shift as kode_shift_2,
				s1.nama_shift as nama_shift_1,
				s2.nama_shift as nama_shift_2`).
		Joins("LEFT JOIN pegawai p1 ON p1.id_pegawai = pegawai_tukar_dinas.id_pegawai_1").
		Joins("LEFT JOIN pegawai p2 ON p2.id_pegawai = pegawai_tukar_dinas.id_pegawai_2").
		Joins("LEFT JOIN shift s1 ON s1.id_shift = pegawai_tukar_dinas.id_shift_1").
		Joins("LEFT JOIN shift s2 ON s2.id_shift = pegawai_tukar_dinas.id_shift_2")

	if status != "" {
		query = query.Where("pegawai_tukar_dinas.status = ?", status)
	}
	if idPegawai > 0 {
		query = query.Where("pegawai_tukar_dinas.id_pegawai_1 = ? OR pegawai_tukar_dinas.id_pegawai_2 = ?", idPegawai, idPegawai)
	}

	err := query.Order("pegawai_tukar_dinas.dibuat DESC").Find(&detail).Error
	return detail, err
}

func (r *TukarDinasRepositori) AmbilByID(id uint) (*model.TukarDinas, error) {
	var tukar model.TukarDinas
	err := r.db.First(&tukar, id).Error
	return &tukar, err
}

func (r *TukarDinasRepositori) UpdateStatus(id uint, status string) error {
	return r.db.Model(&model.TukarDinas{}).Where("id_tukar_dinas = ?", id).Updates(map[string]interface{}{
		"status": status,
		"diubah": gorm.Expr("NOW()"),
	}).Error
}

func (r *TukarDinasRepositori) Hapus(id uint) error {
	return r.db.Delete(&model.TukarDinas{}, id).Error
}