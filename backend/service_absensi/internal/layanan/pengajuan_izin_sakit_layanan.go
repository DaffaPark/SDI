package layanan

import (
	"errors"
	"service_absensi/internal/model"
	"service_absensi/internal/repositori"
	"time"
)

type PengajuanIzinSakitLayanan struct {
	repo *repositori.PengajuanIzinSakitRepositori
}

func NewPengajuanIzinSakitLayanan(repo *repositori.PengajuanIzinSakitRepositori) *PengajuanIzinSakitLayanan {
	return &PengajuanIzinSakitLayanan{repo: repo}
}

func (l *PengajuanIzinSakitLayanan) Buat(p *model.PengajuanIzinSakit) error {
	if p.IDPegawai == 0 {
		return errors.New("id_pegawai wajib diisi")
	}
	if p.TglPengajuan.IsZero() {
		return errors.New("tgl_pengajuan wajib diisi")
	}
	if p.Jenis != 1 && p.Jenis != 2 {
		return errors.New("jenis harus 1 atau 2")
	}
	if p.IDShift == 0 {
		return errors.New("id_shift wajib diisi")
	}
	if p.Alasan == "" {
		return errors.New("alasan wajib diisi")
	}
	p.Status = "pending"
	p.Dibuat = time.Now()
	return l.repo.Buat(p)
}

func (l *PengajuanIzinSakitLayanan) AmbilSemua(status string, idPegawai uint) ([]model.PengajuanIzinSakit, error) {
	return l.repo.AmbilSemua(status, idPegawai)
}

func (l *PengajuanIzinSakitLayanan) UpdateStatus(id uint, status string, catatan *string) error {
	if status != "pending" && status != "disetujui" && status != "ditolak" {
		return errors.New("status tidak valid")
	}
	return l.repo.UpdateStatus(id, status, catatan)
}
