package repositori

import (
	"service_absensi/internal/model"
	"strconv"
	"strings"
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
	today := time.Now().In(wita()).Format("2006-01-02")
	err := r.db.
		Where("id_pegawai = ? AND DATE(tgl_absen) = ?", idPegawai, today).
		First(&absensi).Error
	if err != nil {
		return nil, err
	}
	return &absensi, nil
}

func (r *AbsensiRepositori) SimpanAbsensi(absensi *model.Absensi) error {
	tanggal := absensi.Tanggal.In(wita()).Format("2006-01-02")

	data := map[string]interface{}{
		"id_pegawai": absensi.IDPegawai,
		"tgl_absen":  tanggal,
	}

	if absensi.JamMasuk != nil {
		data["jam_masuk"] = *absensi.JamMasuk
	}
	if absensi.LatitudeMasuk != nil {
		data["lat_masuk"] = *absensi.LatitudeMasuk
	}
	if absensi.LongitudeMasuk != nil {
		data["long_masuk"] = *absensi.LongitudeMasuk
	}
	if absensi.JamPulang != nil {
		data["jam_pulang"] = *absensi.JamPulang
	}
	if absensi.LatitudePulang != nil {
		data["lat_pulang"] = *absensi.LatitudePulang
	}
	if absensi.LongitudePulang != nil {
		data["long_pulang"] = *absensi.LongitudePulang
	}

	if absensi.IDAbsensi == 0 {
		return r.db.Table("pegawai_absensi").Create(data).Error
	}

	return r.db.Table("pegawai_absensi").
		Where("id_absensi = ?", absensi.IDAbsensi).
		Updates(data).Error
}

func (r *AbsensiRepositori) AmbilRiwayatAbsensi(idPegawai uint, bulan, tahun int) ([]model.Absensi, error) {
	var absensi []model.Absensi
	err := r.db.
		Where("id_pegawai = ? AND MONTH(tgl_absen) = ? AND YEAR(tgl_absen) = ?", idPegawai, bulan, tahun).
		Order("tgl_absen DESC").
		Find(&absensi).Error
	return absensi, err
}

func (r *AbsensiRepositori) AmbilCutiBulanan(idPegawai uint, bulan, tahun int) ([]model.CutiBulanan, error) {
	cutiByTanggal := map[string]model.CutiBulanan{}
	addRows := func(rows []model.CutiBulanan) {
		for _, row := range rows {
			key := row.Tanggal.Format("2006-01-02")
			if key != "0001-01-01" {
				cutiByTanggal[key] = row
			}
		}
	}

	if r.db.Migrator().HasTable("pegawai_cuti") {
		var rows []model.CutiBulanan
		err := r.db.Table("pegawai_cuti").
			Select(`
				pegawai_cuti.tgl_cuti AS tanggal,
				kol_kategori_cuti_izin.nama_kategori AS nama_kategori,
				kol_kategori_cuti_izin.jenis AS jenis_kategori,
				COALESCE(pegawai_cuti.keterangan, '') AS keterangan
			`).
			Joins("LEFT JOIN kol_kategori_cuti_izin ON kol_kategori_cuti_izin.id_kategori = pegawai_cuti.id_kategori").
			Where("pegawai_cuti.id_pegawai = ? AND MONTH(pegawai_cuti.tgl_cuti) = ? AND YEAR(pegawai_cuti.tgl_cuti) = ?", idPegawai, bulan, tahun).
			Find(&rows).Error
		if err != nil {
			return nil, err
		}
		addRows(rows)
	}

	if r.db.Migrator().HasTable("pegawai_pengambilan_cuti") {
		var rows []model.CutiBulanan
		err := r.db.Table("pegawai_pengambilan_cuti").
			Select(`
				pegawai_pengambilan_cuti.tgl_cuti AS tanggal,
				kol_kategori_cuti_izin.nama_kategori AS nama_kategori,
				kol_kategori_cuti_izin.jenis AS jenis_kategori,
				COALESCE(pegawai_pengambilan_cuti.keterangan, '') AS keterangan
			`).
			Joins("LEFT JOIN kol_kategori_cuti_izin ON kol_kategori_cuti_izin.id_kategori = pegawai_pengambilan_cuti.id_kategori").
			Where("pegawai_pengambilan_cuti.id_pegawai = ? AND pegawai_pengambilan_cuti.status_pengambilan = 2 AND MONTH(pegawai_pengambilan_cuti.tgl_cuti) = ? AND YEAR(pegawai_pengambilan_cuti.tgl_cuti) = ?", idPegawai, bulan, tahun).
			Find(&rows).Error
		if err != nil {
			return nil, err
		}
		addRows(rows)
	}

	if r.db.Migrator().HasTable("cuti_pengambilan") {
		var rows []model.CutiBulanan
		err := r.db.Table("cuti_pengambilan").
			Select(`
				cuti_pengambilan.tanggal_cuti AS tanggal,
				'Cuti' AS nama_kategori,
				0 AS jenis_kategori,
				'' AS keterangan
			`).
			Where("cuti_pengambilan.id_pegawai = ? AND cuti_pengambilan.status = 'disetujui' AND MONTH(cuti_pengambilan.tanggal_cuti) = ? AND YEAR(cuti_pengambilan.tanggal_cuti) = ?", idPegawai, bulan, tahun).
			Find(&rows).Error
		if err != nil {
			return nil, err
		}
		addRows(rows)
	}

	if r.db.Migrator().HasTable("cuti_pengajuan") {
		var rows []struct {
			JenisCuti      string    `gorm:"column:jenis_cuti"`
			TanggalMulai   time.Time `gorm:"column:tanggal_mulai"`
			TanggalSelesai time.Time `gorm:"column:tanggal_selesai"`
			Alasan         string    `gorm:"column:alasan"`
		}
		awalBulan := time.Date(tahun, time.Month(bulan), 1, 0, 0, 0, 0, wita())
		akhirBulan := awalBulan.AddDate(0, 1, -1)
		err := r.db.Table("cuti_pengajuan").
			Select("jenis_cuti, tanggal_mulai, tanggal_selesai, COALESCE(alasan, '') AS alasan").
			Where("id_pegawai = ? AND status_keseluruhan = 'disetujui' AND DATE(tanggal_mulai) <= ? AND DATE(tanggal_selesai) >= ?", idPegawai, akhirBulan.Format("2006-01-02"), awalBulan.Format("2006-01-02")).
			Find(&rows).Error
		if err != nil {
			return nil, err
		}
		for _, row := range rows {
			mulai := row.TanggalMulai
			selesai := row.TanggalSelesai
			if mulai.Before(awalBulan) {
				mulai = awalBulan
			}
			if selesai.After(akhirBulan) {
				selesai = akhirBulan
			}
			for tanggal := mulai; !tanggal.After(selesai); tanggal = tanggal.AddDate(0, 0, 1) {
				key := tanggal.Format("2006-01-02")
				cutiByTanggal[key] = model.CutiBulanan{
					Tanggal:      tanggal,
					NamaKategori: row.JenisCuti,
					Keterangan:   row.Alasan,
				}
			}
		}
	}

	cuti := make([]model.CutiBulanan, 0, len(cutiByTanggal))
	for _, row := range cutiByTanggal {
		cuti = append(cuti, row)
	}
	return cuti, nil
}

func (r *AbsensiRepositori) AmbilRiwayatPresensiRaw(idPegawai uint, bulan, tahun int) ([]map[string]interface{}, error) {
	var jadwal []model.Jadwal
	err := r.db.
		Table("pegawai_jadwal").
		Select(`
			pegawai_jadwal.id_pegawai_jadwal AS id_pegawai_jadwal,
			pegawai_jadwal.id_pegawai AS id_pegawai,
			pegawai_jadwal.id_shift_int AS id_shift_int,
			pegawai_jadwal.tgl_jadwal AS tgl_jadwal
		`).
		Joins("LEFT JOIN shift ON shift.id_shift = pegawai_jadwal.id_shift_int").
		Preload("Shift").
		Where("pegawai_jadwal.id_pegawai = ? AND MONTH(pegawai_jadwal.tgl_jadwal) = ? AND YEAR(pegawai_jadwal.tgl_jadwal) = ?", idPegawai, bulan, tahun).
		Order("pegawai_jadwal.tgl_jadwal ASC").
		Find(&jadwal).Error
	if err != nil {
		return nil, err
	}

	absensi, err := r.AmbilRiwayatAbsensi(idPegawai, bulan, tahun)
	if err != nil {
		return nil, err
	}

	cuti, err := r.AmbilCutiBulanan(idPegawai, bulan, tahun)
	if err != nil {
		cuti = []model.CutiBulanan{}
	}

	jadwalByTanggal := make(map[string]model.Jadwal)
	for _, item := range jadwal {
		key := item.Tanggal.Format("2006-01-02")
		jadwalByTanggal[key] = item
	}

	absensiByTanggal := make(map[string]model.Absensi)
	for _, item := range absensi {
		key := item.Tanggal.Format("2006-01-02")
		absensiByTanggal[key] = item
	}

	cutiByTanggal := make(map[string]model.CutiBulanan)
	for _, item := range cuti {
		key := item.Tanggal.Format("2006-01-02")
		cutiByTanggal[key] = item
	}

	keys := make(map[string]struct{})
	for k := range jadwalByTanggal {
		keys[k] = struct{}{}
	}
	for k := range absensiByTanggal {
		keys[k] = struct{}{}
	}
	for k := range cutiByTanggal {
		keys[k] = struct{}{}
	}

	rows := make([]map[string]interface{}, 0, len(keys))
	for tanggal := range keys {
		row := r.composeRiwayatRow(tanggal, jadwalByTanggal[tanggal], absensiByTanggal[tanggal], cutiByTanggal[tanggal])
		rows = append(rows, row)
	}

	// Urutkan ASC berdasarkan tanggal agar konsisten di frontend
	for i := 0; i < len(rows)-1; i++ {
		for j := i + 1; j < len(rows); j++ {
			if rows[i]["tanggal"].(string) > rows[j]["tanggal"].(string) {
				rows[i], rows[j] = rows[j], rows[i]
			}
		}
	}

	return rows, nil
}

func (r *AbsensiRepositori) composeRiwayatRow(
	tanggal string,
	jadwal model.Jadwal,
	absensi model.Absensi,
	cuti model.CutiBulanan,
) map[string]interface{} {
	jadwalMasuk := ""
	jadwalPulang := ""
	isLibur := false
	if jadwal.Shift != nil {
		jadwalMasuk = formatJam(jadwal.Shift.JamMasuk)
		jadwalPulang = formatJam(jadwal.Shift.JamPulang)
		isLibur = jadwal.Shift.IsLibur
	}

	jamMasuk := ""
	jamPulang := ""
	if absensi.JamMasuk != nil {
		jamMasuk = formatJam(*absensi.JamMasuk)
	}
	if absensi.JamPulang != nil {
		jamPulang = formatJam(*absensi.JamPulang)
	}

	status := "kosong"
	kategori := ""
	switch {
	case cuti.NamaKategori != "":
		status, kategori = klasifikasiKategoriCuti(cuti.NamaKategori)
	case isLibur:
		status = "libur"
	case jamMasuk != "" || jamPulang != "":
		status = "hadir"
	case jadwal.Shift != nil:
		status = "kosong"
	}

	telatMenit := hitungTelatMenit(tanggal, jadwalMasuk, jamMasuk)
	hasSchedule := jadwal.Shift != nil
	hasAttendance := jamMasuk != "" || jamPulang != ""

	return map[string]interface{}{
		"tanggal":          tanggal,
		"jadwal_masuk":     jadwalMasuk,
		"jam_masuk":        jamMasuk,
		"jadwal_pulang":    jadwalPulang,
		"jam_pulang":       jamPulang,
		"status":           status,
		"kategori":         kategori,
		"is_libur":         isLibur,
		"has_schedule":     hasSchedule,
		"has_attendance":   hasAttendance,
		"telat_menit":      telatMenit,
		"jadwal_has_shift": jadwal.Shift != nil,
	}
}

func (r *AbsensiRepositori) AmbilRekapBulanan(idPegawai uint, bulan, tahun int) (map[string]interface{}, error) {
	rows, err := r.AmbilRiwayatPresensiRaw(idPegawai, bulan, tahun)
	if err != nil {
		return map[string]interface{}{
			"hadir":     0,
			"terlambat": 0,
			"izin":      0,
			"sakit":     0,
			"alpa":      0,
		}, err
	}

	rekap := map[string]int{
		"hadir":     0,
		"terlambat": 0,
		"cuti":      0,
		"izin":      0,
		"sakit":     0,
		"alpa":      0,
	}

	for _, row := range rows {
		status, _ := row["status"].(string)
		switch strings.ToLower(strings.TrimSpace(status)) {
		case "hadir":
			rekap["hadir"]++
		case "cuti":
			rekap["cuti"]++
		case "izin":
			rekap["izin"]++
		case "sakit":
			rekap["sakit"]++
		case "libur":
			// tidak dihitung sebagai hadir/alpa
		default:
			if row["has_schedule"] == true && row["has_attendance"] != true {
				rekap["alpa"]++
			}
		}

		if telat, ok := row["telat_menit"].(int); ok && telat > 0 {
			rekap["terlambat"]++
		}
	}

	return map[string]interface{}{
		"hadir":     rekap["hadir"],
		"terlambat": rekap["terlambat"],
		"cuti":      rekap["cuti"],
		"izin":      rekap["izin"],
		"sakit":     rekap["sakit"],
		"alpa":      rekap["alpa"],
	}, nil
}

func formatJam(value string) string {
	value = strings.TrimSpace(value)
	if len(value) >= 8 {
		return value[:8]
	}
	if len(value) >= 5 {
		return value[:5]
	}
	return value
}

func klasifikasiKategoriCuti(nama string) (string, string) {
	namaLower := strings.ToLower(strings.TrimSpace(nama))
	switch {
	case strings.Contains(namaLower, "sakit"):
		return "sakit", "sakit"
	case strings.Contains(namaLower, "izin"):
		return "izin", "izin"
	default:
		return "cuti", "cuti"
	}
}

func hitungTelatMenit(tanggal string, jadwalMasuk string, jamMasuk string) int {
	if jadwalMasuk == "" || jamMasuk == "" {
		return 0
	}

	layout := "2006-01-02 15:04:05"
	jadwal, err1 := time.Parse(layout, tanggal+" "+jadwalMasuk)
	if err1 != nil {
		jadwal, err1 = time.Parse("2006-01-02 15:04", tanggal+" "+jadwalMasuk[:5])
		if err1 != nil {
			return 0
		}
	}

	masuk, err2 := time.Parse(layout, tanggal+" "+jamMasuk)
	if err2 != nil {
		masuk, err2 = time.Parse("2006-01-02 15:04", tanggal+" "+jamMasuk[:5])
		if err2 != nil {
			return 0
		}
	}

	if !masuk.After(jadwal) {
		return 0
	}

	return int(masuk.Sub(jadwal).Minutes())
}

func (r *AbsensiRepositori) AmbilSemuaAdmin(idUnit uint, bulan, tahun int, cari string) ([]model.Absensi, error) {
	var absensi []model.Absensi
	query := r.db.Table("pegawai_absensi").
		Select("pegawai_absensi.*, pegawai.nama_pegawai").
		Joins("JOIN pegawai ON pegawai.id_pegawai = pegawai_absensi.id_pegawai")

	if idUnit > 0 {
		query = query.Where("pegawai.id_unit = ?", idUnit)
	}
	if bulan > 0 && tahun > 0 {
		query = query.Where("MONTH(tgl_absen) = ? AND YEAR(tgl_absen) = ?", bulan, tahun)
	}
	if cari != "" {
		query = query.Where("pegawai.nama_pegawai LIKE ? OR pegawai.nik LIKE ?", "%"+cari+"%", "%"+cari+"%")
	}

	err := query.Order("tgl_absen DESC").Find(&absensi).Error
	return absensi, err
}

// UpdateAbsensi memperbarui jam masuk/pulang
func (r *AbsensiRepositori) UpdateAbsensi(id uint, data map[string]interface{}) error {
	return r.db.Transaction(func(tx *gorm.DB) error {
		var existing model.Absensi
		if err := tx.First(&existing, id).Error; err != nil {
			return err
		}

		jamMasukBaru := asString(data["jam_masuk"])
		jamPulangBaru := asString(data["jam_pulang"])
		akun := asUint(data["akun"])

		if jamMasukBaru != "" || jamPulangBaru != "" {
			perubahan := model.PerubahanAbsen{
				IDPegawai:     existing.IDPegawai,
				TglAbsen:      existing.Tanggal,
				JamMasukAwal:  asStringPtr(existing.JamMasuk),
				JamPulangAwal: asStringPtr(existing.JamPulang),
				JamMasuk:      firstNonEmpty(jamMasukBaru, asStringPtr(existing.JamMasuk)),
				JamPulang:     firstNonEmpty(jamPulangBaru, asStringPtr(existing.JamPulang)),
				Akun:          akun,
			}

			if err := tx.Create(&perubahan).Error; err != nil {
				return err
			}
		}

		if akun != 0 {
			data["user_edit"] = akun
		}

		return tx.Model(&model.Absensi{}).Where("id_absensi = ?", id).Updates(data).Error
	})
}

// HapusAbsensi menghapus record absensi
func (r *AbsensiRepositori) HapusAbsensi(id uint) error {
	return r.db.Delete(&model.Absensi{}, id).Error
}

func (r *AbsensiRepositori) TambahManual(absensi *model.Absensi) error {
	return r.db.Create(absensi).Error
}

func asString(v interface{}) string {
	switch val := v.(type) {
	case string:
		return strings.TrimSpace(val)
	case []byte:
		return strings.TrimSpace(string(val))
	default:
		return ""
	}
}

func asStringPtr(value *string) string {
	if value == nil {
		return ""
	}
	return strings.TrimSpace(*value)
}

func firstNonEmpty(values ...string) string {
	for _, value := range values {
		if trimmed := strings.TrimSpace(value); trimmed != "" {
			return trimmed
		}
	}
	return ""
}

func asUint(v interface{}) uint {
	switch val := v.(type) {
	case uint:
		return val
	case uint64:
		return uint(val)
	case int:
		if val > 0 {
			return uint(val)
		}
	case int64:
		if val > 0 {
			return uint(val)
		}
	case float64:
		if val > 0 {
			return uint(val)
		}
	case string:
		if parsed, err := strconv.ParseUint(strings.TrimSpace(val), 10, 32); err == nil {
			return uint(parsed)
		}
	}
	return 0
}
