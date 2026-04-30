package repositori

import (
	"service_absensi/internal/model"
	"strings"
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

func (r *TukarDinasRepositori) AmbilSemua(status string) ([]model.TukarDinasDetail, error) {
	var detail []model.TukarDinasDetail

	query := `
		SELECT 
			t.id_tukar_dinas,
			t.id_pegawai_1,
			t.id_pegawai_2,
			t.tgl_tukar_1,
			t.tgl_tukar_2,
			t.id_shift_1,
			t.id_shift_2,
			t.status,
			t.dibuat,
			t.diubah,
			COALESCE(p1.nama_pegawai, '') AS nama_pegawai_1,
			COALESCE(p2.nama_pegawai, '') AS nama_pegawai_2,
			COALESCE(s1.kode_shift, '') AS kode_shift_1,
			COALESCE(s2.kode_shift, '') AS kode_shift_2,
			COALESCE(s1.nama_shift, '') AS nama_shift_1,
			COALESCE(s2.nama_shift, '') AS nama_shift_2
		FROM pegawai_tukar_dinas t
		LEFT JOIN pegawai p1 ON p1.id_pegawai = t.id_pegawai_1
		LEFT JOIN pegawai p2 ON p2.id_pegawai = t.id_pegawai_2
		LEFT JOIN shift s1 ON s1.id_shift = t.id_shift_1
		LEFT JOIN shift s2 ON s2.id_shift = t.id_shift_2
	`

	var conditions []string
	var args []interface{}
	if status != "" {
		conditions = append(conditions, "t.status = ?")
		args = append(args, status)
	}
	if len(conditions) > 0 {
		query += " WHERE " + strings.Join(conditions, " AND ")
	}

	query += " ORDER BY t.dibuat DESC"

	err := r.db.Raw(query, args...).Scan(&detail).Error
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