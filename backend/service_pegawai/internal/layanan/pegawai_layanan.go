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

func (l *PegawaiLayanan) CariByNIK(nik string) (*model.Pegawai, error) {
	return l.repo.CariByNIK(nik)
}

func (l *PegawaiLayanan) Tambah(pegawai *model.Pegawai) error {
	if pegawai.NIK == nil || *pegawai.NIK == "" {
		return errors.New("NIK wajib diisi")
	}
	return l.repo.Tambah(pegawai)
}

func (l *PegawaiLayanan) Perbarui(pegawai *model.Pegawai) error {
	if pegawai.IDPegawai == 0 {
		return errors.New("ID pegawai tidak valid")
	}
	_, err := l.repo.AmbilBerdasarkanID(pegawai.IDPegawai)
	if err != nil {
		return err
	}
	return l.repo.Perbarui(pegawai)
}

func (l *PegawaiLayanan) PerbaruiPJ(idPegawai, idPJ uint) error {
	if idPegawai == 0 || idPJ == 0 {
		return errors.New("ID pegawai dan PJ wajib diisi")
	}
	if idPegawai == idPJ {
		return errors.New("pegawai tidak dapat memilih diri sendiri sebagai PJ")
	}
	pegawai, err := l.repo.AmbilBerdasarkanID(idPegawai)
	if err != nil {
		return err
	}
	if pegawai.PJ != nil && *pegawai.PJ != 0 {
		if *pegawai.PJ == idPJ {
			return nil
		}
	}
	if _, err := l.repo.AmbilBerdasarkanID(idPJ); err != nil {
		return errors.New("pegawai PJ tidak ditemukan")
	}
	return l.repo.PerbaruiPJ(idPegawai, idPJ)
}

func (l *PegawaiLayanan) Hapus(id uint) error {
	if id == 0 {
		return errors.New("ID tidak valid")
	}
	return l.repo.Hapus(id)
}

func (l *PegawaiLayanan) AmbilSemuaTanpaBatas() ([]model.Pegawai, error) {
	return l.repo.AmbilSemuaTanpaBatas()
}
