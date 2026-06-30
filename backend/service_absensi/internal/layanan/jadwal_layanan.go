package layanan

import (
	"service_absensi/internal/model"
	"service_absensi/internal/repositori"
)

type JadwalLayanan struct {
	jadwalRepo *repositori.JadwalRepositori
}

func NewJadwalLayanan(jadwalRepo *repositori.JadwalRepositori) *JadwalLayanan {
	return &JadwalLayanan{jadwalRepo: jadwalRepo}
}

func (l *JadwalLayanan) AmbilJadwalHariIni(idPegawai uint) (*model.Jadwal, error) {
	return l.jadwalRepo.AmbilJadwalHariIni(idPegawai)
}

func (l *JadwalLayanan) AmbilJadwalBulanan(idPegawai uint, bulan, tahun int) ([]model.Jadwal, error) {
	return l.jadwalRepo.AmbilJadwalBulanan(idPegawai, bulan, tahun)
}

func (l *JadwalLayanan) BuatBatch(jadwal []model.Jadwal) error {
	return l.jadwalRepo.BuatBatch(jadwal)
}

func (l *JadwalLayanan) AmbilSemuaAdmin(idUnit uint, bulan, tahun int, cari string) ([]model.Jadwal, error) {
	return l.jadwalRepo.AmbilSemuaAdmin(idUnit, bulan, tahun, cari)
}

func (l *JadwalLayanan) HapusJadwal(idPegawai uint, tanggal string) error {
	return l.jadwalRepo.HapusByPegawaiTanggal(idPegawai, tanggal)
}