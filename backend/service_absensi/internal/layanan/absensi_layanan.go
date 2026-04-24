package layanan

import (
	"errors"
	"service_absensi/internal/model"
	"service_absensi/internal/repositori"
	"time"
)

type AbsensiLayanan struct {
	absensiRepo *repositori.AbsensiRepositori
	jadwalRepo  *repositori.JadwalRepositori
}

func NewAbsensiLayanan(absensiRepo *repositori.AbsensiRepositori, jadwalRepo *repositori.JadwalRepositori) *AbsensiLayanan {
	return &AbsensiLayanan{
		absensiRepo: absensiRepo,
		jadwalRepo:  jadwalRepo,
	}
}

func (l *AbsensiLayanan) AbsenMasuk(idPegawai uint, lat, long float64) (*model.Absensi, error) {
	jadwal, err := l.jadwalRepo.AmbilJadwalHariIni(idPegawai)
	if err != nil {
		return nil, errors.New("tidak ada jadwal hari ini")
	}
	if jadwal.Shift != nil && jadwal.Shift.IsLibur {
		return nil, errors.New("hari ini libur")
	}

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