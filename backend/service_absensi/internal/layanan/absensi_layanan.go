package layanan

import (
	"errors"
	"fmt"
	"math"
	"service_absensi/internal/model"
	"service_absensi/internal/repositori"
	"strings"
	"time"
)

const (
	LatitudeRS  = -3.307298 // ganti dengan koordinat RS yang benar
	LongitudeRS = 114.589217
	RadiusMeter = 200 // bisa diperbesar menjadi 300
)

type AbsensiLayanan struct {
	absensiRepo *repositori.AbsensiRepositori
	jadwalRepo  *repositori.JadwalRepositori
}

func haversine(lat1, lon1, lat2, lon2 float64) float64 {
	const R = 6371000 // radius bumi dalam meter
	phi1 := lat1 * math.Pi / 180
	phi2 := lat2 * math.Pi / 180
	deltaPhi := (lat2 - lat1) * math.Pi / 180
	deltaLambda := (lon2 - lon1) * math.Pi / 180

	a := math.Sin(deltaPhi/2)*math.Sin(deltaPhi/2) +
		math.Cos(phi1)*math.Cos(phi2)*
			math.Sin(deltaLambda/2)*math.Sin(deltaLambda/2)
	c := 2 * math.Atan2(math.Sqrt(a), math.Sqrt(1-a))

	return R * c
}

func NewAbsensiLayanan(absensiRepo *repositori.AbsensiRepositori, jadwalRepo *repositori.JadwalRepositori) *AbsensiLayanan {
	return &AbsensiLayanan{
		absensiRepo: absensiRepo,
		jadwalRepo:  jadwalRepo,
	}
}

func wita() *time.Location {
	loc, err := time.LoadLocation("Asia/Makassar")
	if err != nil {
		loc = time.FixedZone("WITA", 8*3600)
	}
	return loc
}

func nowWITA() time.Time {
	return time.Now().In(wita())
}

func dateOnlyWITA(t time.Time) time.Time {
	t = t.In(wita())
	// Use noon so a date-only value cannot drift to the previous day if a DB
	// driver normalizes the time through UTC before writing a DATE column.
	return time.Date(t.Year(), t.Month(), t.Day(), 12, 0, 0, 0, wita())
}

func (l *AbsensiLayanan) AbsenMasuk(idPegawai uint, lat, long float64) (*model.Absensi, error) {
	// Cek jadwal hari ini
	jadwal, err := l.jadwalRepo.AmbilJadwalHariIni(idPegawai)
	if err != nil {
		return nil, errors.New("tidak ada jadwal hari ini")
	}
	if jadwal.Shift != nil && jadwal.Shift.IsLibur {
		return nil, errors.New("hari ini libur")
	}

	// Validasi radius (dinonaktifkan sementara untuk pengujian)
	jarak := haversine(LatitudeRS, LongitudeRS, lat, long)
	if jarak > RadiusMeter {
		return nil, fmt.Errorf("anda berada di luar area RS (%.0f meter)", jarak)
	}

	// Cek apakah sudah absen
	existing, _ := l.absensiRepo.AmbilAbsensiHariIni(idPegawai)
	if existing != nil && existing.JamMasuk != nil {
		return nil, errors.New("sudah absen masuk hari ini")
	}

	now := nowWITA()
	jamMasuk := now.Format("15:04:05")

	absensi := &model.Absensi{
		IDPegawai:      idPegawai,
		Tanggal:        dateOnlyWITA(now),
		JamMasuk:       &jamMasuk,
		LatitudeMasuk:  &lat,
		LongitudeMasuk: &long,
	}

	if existing != nil {
		absensi.IDAbsensi = existing.IDAbsensi
	}

	err = l.absensiRepo.SimpanAbsensi(absensi)
	return absensi, err
}

func (l *AbsensiLayanan) AbsenPulang(idPegawai uint, lat, long float64, lewatiValidasiGeo bool) (*model.Absensi, error) {
	absensi, err := l.absensiRepo.AmbilAbsensiHariIni(idPegawai)
	if err != nil {
		return nil, errors.New("belum absen masuk hari ini")
	}
	if absensi.JamPulang != nil {
		return nil, errors.New("sudah absen pulang hari ini")
	}

	// Validasi radius dilewati untuk kasus absen pulang lebih awal yang
	// sudah dikonfirmasi via password di Laravel (lihat KaryawanController::absenPulang).
	if !lewatiValidasiGeo {
		jarak := haversine(LatitudeRS, LongitudeRS, lat, long)
		if jarak > RadiusMeter {
			return nil, fmt.Errorf("anda berada di luar area RS (%.0f meter)", jarak)
		}
	}

	now := nowWITA()
	jamPulang := now.Format("15:04:05")
	absensi.JamPulang = &jamPulang

	// Hanya simpan koordinat jika memang dikirim (saat pulang lebih awal
	// tanpa cek geo, lat/long dikirim 0,0 sehingga tidak perlu disimpan).
	if !lewatiValidasiGeo {
		absensi.LatitudePulang = &lat
		absensi.LongitudePulang = &long
	}

	err = l.absensiRepo.SimpanAbsensi(absensi)
	return absensi, err
}

func (l *AbsensiLayanan) AmbilRiwayatAbsensi(idPegawai uint, bulan, tahun int) ([]model.Absensi, error) {
	return l.absensiRepo.AmbilRiwayatAbsensi(idPegawai, bulan, tahun)
}

func (l *AbsensiLayanan) AmbilRiwayatPresensi(idPegawai uint, bulan, tahun int) ([]model.RiwayatPresensi, error) {
	jadwal, err := l.jadwalRepo.AmbilJadwalBulanan(idPegawai, bulan, tahun)
	if err != nil {
		return nil, err
	}

	absensi, err := l.absensiRepo.AmbilRiwayatAbsensi(idPegawai, bulan, tahun)
	if err != nil {
		return nil, err
	}

	cuti, err := l.absensiRepo.AmbilCutiBulanan(idPegawai, bulan, tahun)
	if err != nil {
		cuti = []model.CutiBulanan{}
	}

	jadwalByTanggal := make(map[string]model.Jadwal, len(jadwal))
	for _, item := range jadwal {
		key := item.Tanggal.Format("2006-01-02")
		jadwalByTanggal[key] = item
	}

	absensiByTanggal := make(map[string]model.Absensi, len(absensi))
	for _, item := range absensi {
		key := item.Tanggal.Format("2006-01-02")
		absensiByTanggal[key] = item
	}

	cutiByTanggal := make(map[string]model.CutiBulanan, len(cuti))
	for _, item := range cuti {
		key := item.Tanggal.Format("2006-01-02")
		cutiByTanggal[key] = item
	}

	keys := map[string]struct{}{}
	for k := range jadwalByTanggal {
		keys[k] = struct{}{}
	}
	for k := range absensiByTanggal {
		keys[k] = struct{}{}
	}
	for k := range cutiByTanggal {
		keys[k] = struct{}{}
	}

	riwayat := make([]model.RiwayatPresensi, 0, len(keys))
	for tanggal := range keys {
		item := model.RiwayatPresensi{Tanggal: tanggal}

		if j, ok := jadwalByTanggal[tanggal]; ok {
			item.HasSchedule = true
			if j.Shift != nil {
				item.JadwalMasuk = formatJam(j.Shift.JamMasuk)
				item.JadwalPulang = formatJam(j.Shift.JamPulang)
				item.IsLibur = j.Shift.IsLibur
			}
		}

		if a, ok := absensiByTanggal[tanggal]; ok {
			item.HasAttendance = a.JamMasuk != nil || a.JamPulang != nil
			if a.JamMasuk != nil {
				item.JamMasuk = formatJam(*a.JamMasuk)
			}
			if a.JamPulang != nil {
				item.JamPulang = formatJam(*a.JamPulang)
			}
		}

		if c, ok := cutiByTanggal[tanggal]; ok {
			status, kategori := klasifikasiKategoriCuti(c.NamaKategori)
			item.Status = status
			item.Kategori = kategori
		} else if item.IsLibur {
			item.Status = "libur"
		} else if item.HasAttendance {
			item.Status = "hadir"
		} else if item.HasSchedule {
			item.Status = "kosong"
		}

		item.TelatMenit = hitungTelatMenit(tanggal, item.JadwalMasuk, item.JamMasuk)
		riwayat = append(riwayat, item)
	}

	for i := 0; i < len(riwayat)-1; i++ {
		for j := i + 1; j < len(riwayat); j++ {
			if riwayat[i].Tanggal > riwayat[j].Tanggal {
				riwayat[i], riwayat[j] = riwayat[j], riwayat[i]
			}
		}
	}

	return riwayat, nil
}

func (l *AbsensiLayanan) AmbilRekapBulanan(idPegawai uint, bulan, tahun int) (map[string]interface{}, error) {
	rows, err := l.AmbilRiwayatPresensi(idPegawai, bulan, tahun)
	if err != nil {
		return l.absensiRepo.AmbilRekapBulanan(idPegawai, bulan, tahun)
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
		switch row.Status {
		case "hadir":
			rekap["hadir"]++
		case "cuti":
			rekap["cuti"]++
		case "izin":
			rekap["izin"]++
		case "sakit":
			rekap["sakit"]++
		case "libur":
		default:
			if row.HasSchedule && !row.HasAttendance {
				rekap["alpa"]++
			}
		}

		if row.TelatMenit > 0 {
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

func asString(v interface{}) string {
	switch val := v.(type) {
	case string:
		return val
	case []byte:
		return string(val)
	default:
		return ""
	}
}

func asBool(v interface{}) bool {
	switch val := v.(type) {
	case bool:
		return val
	case int:
		return val != 0
	case int64:
		return val != 0
	case uint:
		return val != 0
	case uint64:
		return val != 0
	default:
		return false
	}
}

func asInt(v interface{}) int {
	switch val := v.(type) {
	case int:
		return val
	case int64:
		return int(val)
	case uint:
		return int(val)
	case uint64:
		return int(val)
	case float64:
		return int(val)
	default:
		return 0
	}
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
