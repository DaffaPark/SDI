package layanan

import (
	"errors"
	"service_absensi/internal/model"
	"service_absensi/internal/repositori"
)

type AbsensiAdminLayanan struct {
	repo *repositori.AbsensiRepositori
}

func NewAbsensiAdminLayanan(repo *repositori.AbsensiRepositori) *AbsensiAdminLayanan {
	return &AbsensiAdminLayanan{repo: repo}
}

func (l *AbsensiAdminLayanan) AmbilSemuaAdmin(idUnit uint, bulan, tahun int, cari string) ([]model.Absensi, error) {
	return l.repo.AmbilSemuaAdmin(idUnit, bulan, tahun, cari)
}

func (l *AbsensiAdminLayanan) Update(id uint, akun uint, data map[string]interface{}) error {
	if akun != 0 {
		data["akun"] = akun
	}
	return l.repo.UpdateAbsensi(id, data)
}

func (l *AbsensiAdminLayanan) Hapus(id uint) error {
	return l.repo.HapusAbsensi(id)
}

func (l *AbsensiAdminLayanan) TambahManual(absensi *model.Absensi) error {
	if absensi.IDPegawai == 0 {
		return errors.New("id pegawai wajib")
	}
	return l.repo.TambahManual(absensi)
}
