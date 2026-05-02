package layanan

import (
    "errors"
    "service_absensi/internal/model"
    "service_absensi/internal/repositori"
    "time"
)

type PengajuanAbsenLayanan struct {
    repo *repositori.PengajuanAbsenRepositori
}

func NewPengajuanAbsenLayanan(repo *repositori.PengajuanAbsenRepositori) *PengajuanAbsenLayanan {
    return &PengajuanAbsenLayanan{repo: repo}
}

func (l *PengajuanAbsenLayanan) Buat(p *model.PengajuanLupaAbsen) error {
    if p.IDPegawai == 0 {
        return errors.New("ID pegawai wajib diisi")
    }
    if p.Tanggal == "" {
        return errors.New("Tanggal wajib diisi")
    }
    if p.JamMasuk == "" || p.JamPulang == "" {
        return errors.New("Jam masuk dan pulang wajib diisi")
    }
    p.Status = "pending"
    p.Dibuat = time.Now()
    return l.repo.Buat(p)
}

func (l *PengajuanAbsenLayanan) AmbilSemua(status string, idPegawai uint) ([]model.PengajuanLupaAbsen, error) {
    return l.repo.AmbilSemua(status, idPegawai)
}

func (l *PengajuanAbsenLayanan) UpdateStatus(id uint, status string) error {
    return l.repo.UpdateStatus(id, status)
}