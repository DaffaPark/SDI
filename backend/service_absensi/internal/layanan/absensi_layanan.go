package layanan

import (
	"errors"
	"service_absensi/internal/model"
	"service_absensi/internal/repositori"
	"time"
	"math"
	"fmt"
)

const (
    LatitudeRS  = -3.307298   // ganti dengan koordinat RS yang benar
    LongitudeRS = 114.589217
    RadiusMeter = 200         // bisa diperbesar menjadi 300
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
    // jarak := haversine(LatitudeRS, LongitudeRS, lat, long)
    // if jarak > RadiusMeter {
    //     return nil, fmt.Errorf("anda berada di luar area RS (%.0f meter)", jarak)
    // }

    // Cek apakah sudah absen
    existing, _ := l.absensiRepo.AmbilAbsensiHariIni(idPegawai)
    if existing != nil && existing.JamMasuk != nil {
        return nil, errors.New("sudah absen masuk hari ini")
    }

    now := time.Now()
    jamMasuk := now.Format("15:04:05")

    absensi := &model.Absensi{
        IDPegawai:      idPegawai,
        Tanggal:        now,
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

func (l *AbsensiLayanan) AbsenPulang(idPegawai uint, lat, long float64) (*model.Absensi, error) {
    absensi, err := l.absensiRepo.AmbilAbsensiHariIni(idPegawai)
    if err != nil {
        return nil, errors.New("belum absen masuk hari ini")
    }
    if absensi.JamPulang != nil {
        return nil, errors.New("sudah absen pulang hari ini")
    }

    // Validasi radius
    jarak := haversine(LatitudeRS, LongitudeRS, lat, long)
    if jarak > RadiusMeter {
        return nil, fmt.Errorf("anda berada di luar area RS (%.0f meter)", jarak)
    }

    now := time.Now()
    jamPulang := now.Format("15:04:05")
    absensi.JamPulang = &jamPulang
    absensi.LatitudePulang = &lat
    absensi.LongitudePulang = &long

    err = l.absensiRepo.SimpanAbsensi(absensi)
    return absensi, err
}

func (l *AbsensiLayanan) AmbilRiwayatAbsensi(idPegawai uint, bulan, tahun int) ([]model.Absensi, error) {
	return l.absensiRepo.AmbilRiwayatAbsensi(idPegawai, bulan, tahun)
}

func (l *AbsensiLayanan) AmbilRekapBulanan(idPegawai uint, bulan, tahun int) (map[string]interface{}, error) {
    return l.absensiRepo.AmbilRekapBulanan(idPegawai, bulan, tahun)
}