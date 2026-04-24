package layanan

import (
	"errors"
	"service_pegawai/internal/model"
	"service_pegawai/internal/repositori"
)

type PegawaiLayanan struct {
	repo *repositori.PegawaiRepositori
}

func NewPegawaiLayanan(repo *repositori.PegawaiRepositori) *PegawaiLayanan {
	return &PegawaiLayanan{repo: repo}
}

func (l *PegawaiLayanan) AmbilSemua(batas, halaman int) ([]model.Pegawai, error) {
	if batas <= 0 {
		batas = 10
	}
	if halaman <= 0 {
		halaman = 1
	}
	return l.repo.AmbilSemua(batas, halaman)
}

func (l *PegawaiLayanan) AmbilBerdasarkanID(id uint) (*model.Pegawai, error) {
	if id == 0 {
		return nil, errors.New("ID tidak valid")
	}
	return l.repo.AmbilBerdasarkanID(id)
}

func (l *PegawaiLayanan) Tambah(pegawai *model.Pegawai) error {
	if pegawai.NoKTP == "" {
		return errors.New("No KTP wajib diisi")
	}
	if pegawai.NamaLengkap == "" {
		return errors.New("Nama lengkap wajib diisi")
	}
	// Default akan diisi otomatis oleh GORM
	return l.repo.Tambah(pegawai)
}

func (l *PegawaiLayanan) Perbarui(pegawai *model.Pegawai) error {
	if pegawai.IDPegawai == 0 {
		return errors.New("ID pegawai tidak valid")
	}
	// Cek apakah data ada
	_, err := l.repo.AmbilBerdasarkanID(pegawai.IDPegawai)
	if err != nil {
		return err
	}
	return l.repo.Perbarui(pegawai)
}

func (l *PegawaiLayanan) Hapus(id uint) error {
	if id == 0 {
		return errors.New("ID tidak valid")
	}
	return l.repo.Hapus(id)
}