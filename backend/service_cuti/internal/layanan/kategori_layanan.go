package layanan

import (
	"errors"
	"service_cuti/internal/model"
	"service_cuti/internal/repositori"
)

type KategoriLayanan struct {
	repo *repositori.KategoriRepo
}

func NewKategoriLayanan(repo *repositori.KategoriRepo) *KategoriLayanan {
	return &KategoriLayanan{repo: repo}
}

func (l *KategoriLayanan) AmbilSemua() ([]model.KategoriCuti, error) {
	return l.repo.GetAll()
}

func (l *KategoriLayanan) AmbilByID(id uint) (*model.KategoriCuti, error) {
	return l.repo.GetByID(id)
}

func (l *KategoriLayanan) Buat(k *model.KategoriCuti) error {
	if k.Nama == "" {
		return errors.New("nama kategori wajib diisi")
	}
	return l.repo.Create(k)
}

func (l *KategoriLayanan) Perbarui(k *model.KategoriCuti) error {
	if k.IDKategori == 0 {
		return errors.New("ID tidak valid")
	}
	return l.repo.Update(k)
}

func (l *KategoriLayanan) Hapus(id uint) error {
	return l.repo.Delete(id)
}