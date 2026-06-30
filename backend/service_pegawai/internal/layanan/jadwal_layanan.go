package layanan

import (
	"service_pegawai/internal/model"
	"service_pegawai/internal/repositori"
)

type JadwalLayanan struct {
	repo *repositori.PegawaiRepositori
}

func NewJadwalLayanan(repo *repositori.PegawaiRepositori) *JadwalLayanan {
	return &JadwalLayanan{repo: repo}
}

func (l *JadwalLayanan) AmbilSemuaAdmin(idUnit uint, bulan, tahun int) ([]model.Jadwal, error) {
	return l.repo.AmbilJadwalAdmin(idUnit, bulan, tahun)
}

func (l *JadwalLayanan) BuatBatch(jadwal []model.Jadwal) error {
	return l.repo.BatchInsertJadwal(jadwal)
}

func (l *JadwalLayanan) HapusJadwal(idPegawai uint, tanggal string) error {
	return l.repo.HapusJadwal(idPegawai, tanggal)
}