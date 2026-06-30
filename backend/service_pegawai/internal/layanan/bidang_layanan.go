package layanan

import (
	"errors"
	"service_pegawai/internal/model"
	"service_pegawai/internal/repositori"
)

type BidangLayanan struct {
	repo *repositori.BidangRepositori
}

func NewBidangLayanan(repo *repositori.BidangRepositori) *BidangLayanan {
	return &BidangLayanan{repo: repo}
}

func (l *BidangLayanan) AmbilSemua() ([]model.Bidang, error) {
	return l.repo.AmbilSemua()
}

func (l *BidangLayanan) AmbilByID(id uint) (*model.Bidang, error) {
	return l.repo.AmbilByID(id)
}

func (l *BidangLayanan) Buat(bidang *model.Bidang) error {
	if bidang.NamaBidang == "" {
		return errors.New("Nama bidang wajib diisi")
	}
	return l.repo.Buat(bidang)
}

func (l *BidangLayanan) Perbarui(bidang *model.Bidang) error {
	return l.repo.Perbarui(bidang)
}

func (l *BidangLayanan) Hapus(id uint) error {
	return l.repo.Hapus(id)
}