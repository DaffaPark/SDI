package layanan

import (
    "errors"
    "service_absensi/internal/model"
    "service_absensi/internal/repositori"
    "time"
	"strings"
)

type TukarDinasLayanan struct {
    repo *repositori.TukarDinasRepositori
}

func NewTukarDinasLayanan(repo *repositori.TukarDinasRepositori) *TukarDinasLayanan {
    return &TukarDinasLayanan{repo: repo}
}

func (l *TukarDinasLayanan) Buat(tukar *model.TukarDinas) error {
    if tukar.IDPegawai1 == 0 || tukar.IDPegawai2 == 0 {
        return errors.New("ID pegawai tidak boleh kosong")
    }
    if tukar.IDShift1 == 0 || tukar.IDShift2 == 0 {
        return errors.New("ID shift tidak boleh kosong")
    }
    if strings.TrimSpace(tukar.TglTukar1) == "" || strings.TrimSpace(tukar.TglTukar2) == "" {
        return errors.New("Tanggal tukar tidak boleh kosong")
    }
    // Validasi format tanggal sederhana
    if _, err := time.Parse("2006-01-02", tukar.TglTukar1); err != nil {
        return errors.New("Format tanggal tukar 1 tidak valid (YYYY-MM-DD)")
    }
    if _, err := time.Parse("2006-01-02", tukar.TglTukar2); err != nil {
        return errors.New("Format tanggal tukar 2 tidak valid (YYYY-MM-DD)")
    }
    tukar.Status = "pending"
    tukar.Dibuat = time.Now()
    tukar.Diubah = time.Now()
    return l.repo.Buat(tukar)
}

func (l *TukarDinasLayanan) AmbilSemua(status string, idPegawai uint) ([]model.TukarDinasDetail, error) {
    return l.repo.AmbilSemua(status, idPegawai)
}

func (l *TukarDinasLayanan) UpdateStatus(id uint, status string) error {
    return l.repo.UpdateStatus(id, status)
}