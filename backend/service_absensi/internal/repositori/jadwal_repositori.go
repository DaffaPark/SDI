package repositori

import (
	"service_absensi/internal/model"
	"strings"
	"time"

	"gorm.io/gorm"
	"gorm.io/gorm/clause"
)

// wita mengembalikan timezone Asia/Makassar (WITA, UTC+8).
// Fallback ke UTC+8 manual jika zona tidak tersedia di sistem.
func wita() *time.Location {
	loc, err := time.LoadLocation("Asia/Makassar")
	if err != nil {
		loc = time.FixedZone("WITA", 8*3600)
	}
	return loc
}

type JadwalRepositori struct {
	db *gorm.DB
}

type jadwalColumns struct {
	id      string
	tanggal string
	shift   string
}

func NewJadwalRepositori(db *gorm.DB) *JadwalRepositori {
	return &JadwalRepositori{db: db}
}

func (r *JadwalRepositori) hasTableColumn(tableName, columnName string) bool {
	columns, err := r.db.Migrator().ColumnTypes(tableName)
	if err != nil {
		return false
	}

	for _, column := range columns {
		if column.Name() == columnName {
			return true
		}
	}

	return false
}

// Ikuti mapping struktur model dari `backend/all_models.txt`:
//   - Jadwal.IDJadwal  -> column:id_pegawai_jadwal
//   - Jadwal.Tanggal   -> column:tgl_jadwal
//   - Jadwal.IDShift   -> field IDShift map ke `column:id_shift_int`,
//     tapi sumber kolom di DB bisa saja `id_shift_int` atau `id_shift`.
func (r *JadwalRepositori) columns() jadwalColumns {
	shiftSource := "id_shift_int"
	if !r.hasTableColumn("pegawai_jadwal", shiftSource) && r.hasTableColumn("pegawai_jadwal", "id_shift") {
		shiftSource = "id_shift"
	}

	return jadwalColumns{
		id:      "id_pegawai_jadwal",
		tanggal: "tgl_jadwal",
		shift:   shiftSource,
	}
}

func (r *JadwalRepositori) baseQuery(cols jadwalColumns) *gorm.DB {
	// Penting:
	// - Untuk field Tanggal (tag column:tgl_jadwal), hasil SELECT harus bernama tgl_jadwal
	//   agar mapper GORM tidak menghasilkan zero date (01 Jan).
	// - Shift harus mengambil kolom yang EXIST di DB (dynamic), jangan hardcode COALESCE
	//   ke id_shift_int karena pada beberapa schema kolom itu tidak ada.
	return r.db.Table("pegawai_jadwal").
		Select(
			"pegawai_jadwal." + cols.id + " AS id_pegawai_jadwal, " +
				"pegawai_jadwal.id_pegawai, " +
				"pegawai_jadwal." + cols.shift + " AS id_shift_int, " +
				"pegawai_jadwal." + cols.tanggal + " AS tgl_jadwal",
		)
}

func (r *JadwalRepositori) AmbilJadwalHariIni(idPegawai uint) (*model.Jadwal, error) {
	var jadwal model.Jadwal
	cols := r.columns()
	today := time.Now().In(wita()).Format("2006-01-02")

	err := r.baseQuery(cols).
		Preload("Shift").
		Where("pegawai_jadwal.id_pegawai = ? AND DATE(pegawai_jadwal."+cols.tanggal+") = ?", idPegawai, today).
		Take(&jadwal).Error
	if err != nil {
		return nil, err
	}
	return &jadwal, nil
}

func (r *JadwalRepositori) AmbilJadwalBulanan(idPegawai uint, bulan, tahun int) ([]model.Jadwal, error) {
	var jadwal []model.Jadwal
	cols := r.columns()

	err := r.baseQuery(cols).
		Preload("Shift").
		Where("pegawai_jadwal.id_pegawai = ? AND MONTH(DATE(pegawai_jadwal."+cols.tanggal+")) = ? AND YEAR(DATE(pegawai_jadwal."+cols.tanggal+")) = ?", idPegawai, bulan, tahun).
		Order("pegawai_jadwal." + cols.tanggal + " ASC").
		Find(&jadwal).Error
	return jadwal, err
}

// BuatBatch menyimpan banyak jadwal sekaligus (replace jika konflik)
func (r *JadwalRepositori) BuatBatch(jadwal []model.Jadwal) error {
	cols := r.columns()
	rows := make([]map[string]interface{}, 0, len(jadwal))
	for _, item := range jadwal {
		rows = append(rows, map[string]interface{}{
			"id_pegawai": item.IDPegawai,
			cols.tanggal: item.Tanggal,
			cols.shift:   item.IDShift,
		})
	}

	return r.db.Table("pegawai_jadwal").Clauses(clause.OnConflict{
		Columns:   []clause.Column{{Name: "id_pegawai"}, {Name: cols.tanggal}},
		DoUpdates: clause.AssignmentColumns([]string{cols.shift}),
	}).Create(&rows).Error
}

// AmbilSemuaAdmin mengambil jadwal dengan filter (admin)
func (r *JadwalRepositori) AmbilSemuaAdmin(idUnit uint, bulan, tahun int, cari string) ([]model.Jadwal, error) {
	var jadwal []model.Jadwal
	cols := r.columns()

	query := r.baseQuery(cols).
		Preload("Shift").
		Joins("JOIN pegawai ON pegawai.id_pegawai = pegawai_jadwal.id_pegawai")

	if idUnit > 0 {
		query = query.Where("pegawai.id_unit = ?", idUnit)
	}

	if cari != "" {
		searchQuery := "%" + strings.ToLower(cari) + "%"
		query = query.Where("LOWER(pegawai.nama_pegawai) LIKE ? OR LOWER(pegawai.nik) LIKE ?", searchQuery, searchQuery)
	}

	if bulan > 0 && tahun > 0 {
		query = query.Where("MONTH(DATE(pegawai_jadwal."+cols.tanggal+")) = ? AND YEAR(DATE(pegawai_jadwal."+cols.tanggal+")) = ?", bulan, tahun)
	}

	err := query.
		Order("pegawai.nama_pegawai, pegawai_jadwal." + cols.tanggal).
		Find(&jadwal).Error
	return jadwal, err
}

// HapusByPegawaiTanggal menghapus jadwal tertentu
func (r *JadwalRepositori) HapusByPegawaiTanggal(idPegawai uint, tanggal string) error {
	cols := r.columns()

	// normalisasi tanggal dari kemungkinan format ISO datetime
	tanggalNorm := strings.TrimSpace(tanggal)
	if len(tanggalNorm) >= 10 {
		tanggalNorm = tanggalNorm[:10]
	}

	return r.db.Table("pegawai_jadwal").
		Where("id_pegawai = ? AND DATE("+cols.tanggal+") = ?", idPegawai, tanggalNorm).
		Delete(&model.Jadwal{}).Error
}
