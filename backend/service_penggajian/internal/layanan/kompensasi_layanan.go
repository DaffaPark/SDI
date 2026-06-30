package layanan

import (
	"errors"
	"service_penggajian/internal/model"
	"service_penggajian/internal/repositori"
)

type KompensasiLayanan struct {
	repo *repositori.KompensasiRepositori
}

func NewKompensasiLayanan(repo *repositori.KompensasiRepositori) *KompensasiLayanan {
	return &KompensasiLayanan{repo: repo}
}

// Mapping jenis kompensasi ke nama tabel
var jenisTabelMap = map[string]string{
	"remunerasi":     "pegawai_remun",
	"snack":          "pegawai_snack",
	"lembur":         "pegawai_lembur",
	"thr":            "pegawai_thr",
	"jasa_langsung":  "pegawai_jasa_langsung",
	"jasa_pelayanan": "pegawai_jasa_pelayanan",
	"jasa_lain":      "pegawai_jasa_lain",
}

func (l *KompensasiLayanan) AmbilSemuaByPegawai(jenis string, idPegawai uint, tahun int, cari string, batas, halaman int) ([]model.Kompensasi, int64, error) {
	tabel, ok := jenisTabelMap[jenis]
	if !ok {
		return nil, 0, errors.New("jenis kompensasi tidak valid")
	}
	return l.repo.AmbilByPegawai(tabel, idPegawai, tahun, cari, batas, halaman)
}

func (l *KompensasiLayanan) AmbilByID(jenis string, id uint) (*model.Kompensasi, error) {
	tabel, ok := jenisTabelMap[jenis]
	if !ok {
		return nil, errors.New("jenis kompensasi tidak valid")
	}
	return l.repo.AmbilByID(tabel, id)
}

func (l *KompensasiLayanan) Buat(jenis string, kompensasi *model.Kompensasi) error {
	tabel, ok := jenisTabelMap[jenis]
	if !ok {
		return errors.New("jenis kompensasi tidak valid")
	}
	if kompensasi.IDPegawai == 0 {
		return errors.New("ID pegawai wajib diisi")
	}
	if kompensasi.Tahun == 0 || kompensasi.Bulan == 0 {
		return errors.New("Tahun dan bulan wajib diisi")
	}

	noRek, err := l.repo.AmbilNoRekPegawai(kompensasi.IDPegawai)
	if err != nil {
		return errors.New("pegawai tidak ditemukan")
	}
	if noRek == "" {
		return errors.New("nomor rekening pegawai belum terisi")
	}
	kompensasi.NoRek = noRek

	return l.repo.Buat(tabel, kompensasi)
}

func (l *KompensasiLayanan) Perbarui(jenis string, id uint, kompensasi *model.Kompensasi) error {
	tabel, ok := jenisTabelMap[jenis]
	if !ok {
		return errors.New("jenis kompensasi tidak valid")
	}

	if kompensasi.IDPegawai > 0 {
		noRek, err := l.repo.AmbilNoRekPegawai(kompensasi.IDPegawai)
		if err != nil {
			return errors.New("pegawai tidak ditemukan")
		}
		if noRek == "" {
			return errors.New("nomor rekening pegawai belum terisi")
		}
		kompensasi.NoRek = noRek
	}

	return l.repo.Perbarui(tabel, id, kompensasi)
}

func (l *KompensasiLayanan) Hapus(jenis string, id uint) error {
	tabel, ok := jenisTabelMap[jenis]
	if !ok {
		return errors.New("jenis kompensasi tidak valid")
	}
	return l.repo.Hapus(tabel, id)
}
