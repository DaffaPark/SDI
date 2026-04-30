package layanan

import (
	"service_penggajian/internal/model"
	"service_penggajian/internal/repositori"
	"errors"
)

type PenggajianLayanan struct {
	slipRepo      *repositori.SlipGajiRepositori
	kompensasiRepo *repositori.KompensasiRepositori
}

func NewPenggajianLayanan(slipRepo *repositori.SlipGajiRepositori, kompensasiRepo *repositori.KompensasiRepositori) *PenggajianLayanan {
	return &PenggajianLayanan{slipRepo, kompensasiRepo}
}

func (l *PenggajianLayanan) AmbilSlipGaji(idPegawai uint, tahun int) ([]model.SlipGaji, error) {
    return l.slipRepo.AmbilByPegawai(idPegawai, tahun)
}

func (l *PenggajianLayanan) AmbilKompensasi(idPegawai uint, tahun int) ([]model.Kompensasi, int64, error) {
    return l.kompensasiRepo.AmbilByPegawai("view_pegawai_kompensasi", idPegawai, tahun, "", 1000, 1)
}
func (l *PenggajianLayanan) BuatBatchSlip(slips []model.SlipGaji) error {
	return l.slipRepo.BuatBatch(slips)
}
func (l *PenggajianLayanan) BuatSlipSingle(slip *model.SlipGaji) error {
    if slip.NoRek == "" {
        return errors.New("nomor rekening wajib diisi")
    }
    if slip.Tahun == 0 || slip.Bulan == 0 {
        return errors.New("tahun dan bulan wajib diisi")
    }
    return l.slipRepo.BuatSingle(slip)
}