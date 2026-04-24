package layanan

import (
	"errors"
	"service_cuti/internal/model"
	"service_cuti/internal/repositori"
)

type KategoriLayanan struct {
	repo *repositori.KategoriRepositori
}

func NewKategoriLayanan(repo *repositori.KategoriRepositori) *KategoriLayanan {
	return &KategoriLayanan{repo: repo}
}

func (l *KategoriLayanan) AmbilSemua() ([]model.KategoriCuti, error) {
	return l.repo.AmbilSemua()
}

func (l *KategoriLayanan) AmbilByID(id uint) (*model.KategoriCuti, error) {
	return l.repo.AmbilByID(id)
}

func (l *KategoriLayanan) Buat(kategori *model.KategoriCuti) error {
	if kategori.Nama == "" {
		return errors.New("Nama kategori wajib diisi")
	}
	if kategori.Jenis == 0 {
		return errors.New("Jenis kategori wajib dipilih")
	}
	return l.repo.Buat(kategori)
}

func (l *KategoriLayanan) Perbarui(kategori *model.KategoriCuti) error {
	if kategori.IDKategori == 0 {
		return errors.New("ID kategori tidak valid")
	}
	return l.repo.Perbarui(kategori)
}

func (l *KategoriLayanan) Hapus(id uint) error {
	return l.repo.Hapus(id)
}