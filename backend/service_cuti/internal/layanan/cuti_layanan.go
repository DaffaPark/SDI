package layanan

import (
	"errors"
	"fmt"
	"service_cuti/internal/model"
	"service_cuti/internal/repositori"
	"time"
)

type CutiLayanan struct {
	pengajuanRepo   *repositori.PengajuanRepo
	approvalRepo    *repositori.ApprovalRepo
	pengambilanRepo *repositori.PengambilanRepo
	pegawaiRepo     *repositori.PegawaiRepo
}

func NewCutiLayanan(
	pengajuanRepo *repositori.PengajuanRepo,
	approvalRepo *repositori.ApprovalRepo,
	pengambilanRepo *repositori.PengambilanRepo,
	pegawaiRepo *repositori.PegawaiRepo,
) *CutiLayanan {
	return &CutiLayanan{
		pengajuanRepo:   pengajuanRepo,
		approvalRepo:    approvalRepo,
		pengambilanRepo: pengambilanRepo,
		pegawaiRepo:     pegawaiRepo,
	}
}

// BuatPengajuan untuk cuti tahunan/besar (rentang)
func (l *CutiLayanan) BuatPengajuan(idPegawai uint, req *model.CutiPengajuan, approvers []uint) error {
	lama := int(req.TanggalSelesai.Sub(req.TanggalMulai).Hours()/24) + 1
	req.LamaHari = lama
	req.IDPegawai = idPegawai
	req.StatusApprovalAtasan = "pending"
	req.StatusApprovalSDI = "pending"
	req.StatusKeseluruhan = "pending"
	req.SisaCuti = lama

	if err := l.pengajuanRepo.Create(req); err != nil {
		return err
	}
	for i, idApprover := range approvers {
		approval := &model.CutiApproval{
			IDPengajuan:   req.ID,
			Urutan:        i + 1,
			PeranApprover: fmt.Sprintf("approver_%d", i+1),
			IDApprover:    &idApprover,
			Keputusan:     "PENDING",
		}
		if err := l.approvalRepo.Create(approval); err != nil {
			return err
		}
	}
	return nil
}

func (l *CutiLayanan) AmbilPengajuanPegawai(idPegawai uint) ([]model.CutiPengajuan, error) {
	return l.pengajuanRepo.ListByPegawai(idPegawai)
}

func (l *CutiLayanan) AmbilPengajuanByID(id uint) (*model.CutiPengajuan, error) {
	return l.pengajuanRepo.FindByID(id)
}

func (l *CutiLayanan) SetujuiApproval(idApproval uint, idApprover uint, catatan *string) error {
	if err := l.approvalRepo.UpdateKeputusan(idApproval, "DISETUJUI", catatan); err != nil {
		return err
	}
	idPengajuan, _ := l.approvalRepo.GetIDPengajuan(idApproval)
	allApproved, err := l.approvalRepo.CekSemuaDisetujui(idPengajuan)
	if err != nil {
		return err
	}
	if allApproved {
		pengajuan, err := l.pengajuanRepo.FindByID(idPengajuan)
		if err != nil {
			return err
		}
		pengajuan.StatusKeseluruhan = "disetujui"
		return l.pengajuanRepo.Update(pengajuan)
	}
	return nil
}

func (l *CutiLayanan) TolakApproval(idApproval uint, idApprover uint, catatan *string) error {
	if err := l.approvalRepo.UpdateKeputusan(idApproval, "DITOLAK", catatan); err != nil {
		return err
	}
	idPengajuan, _ := l.approvalRepo.GetIDPengajuan(idApproval)
	pengajuan, err := l.pengajuanRepo.FindByID(idPengajuan)
	if err != nil {
		return err
	}
	pengajuan.StatusKeseluruhan = "ditolak"
	return l.pengajuanRepo.Update(pengajuan)
}

func (l *CutiLayanan) BuatPengambilan(idPegawai, idPengajuan uint, tanggalCuti time.Time) error {
	pengajuan, err := l.pengajuanRepo.FindByID(idPengajuan)
	if err != nil {
		return errors.New("pengajuan tidak ditemukan")
	}
	if pengajuan.IDPegawai != idPegawai {
		return errors.New("bukan milik anda")
	}
	if pengajuan.StatusKeseluruhan != "disetujui" {
		return errors.New("pengajuan cuti belum disetujui")
	}
	if pengajuan.SisaCuti <= 0 {
		return errors.New("tidak ada sisa cuti")
	}
	if tanggalCuti.Before(pengajuan.TanggalMulai) || tanggalCuti.After(pengajuan.TanggalSelesai) {
		return errors.New("tanggal cuti di luar periode")
	}
	ambilList, _ := l.pengambilanRepo.FindByPegawai(idPegawai)
	for _, a := range ambilList {
		if a.IDPengajuan == idPengajuan && a.TanggalCuti.Equal(tanggalCuti) {
			return errors.New("tanggal cuti sudah diambil")
		}
	}
	ambil := &model.CutiPengambilan{
		IDPengajuan: idPengajuan,
		IDPegawai:   idPegawai,
		TanggalCuti: tanggalCuti,
		Status:      "pending",
	}
	return l.pengambilanRepo.Create(ambil)
}

func (l *CutiLayanan) AmbilPengambilanPegawai(idPegawai uint) ([]model.CutiPengambilan, error) {
	return l.pengambilanRepo.FindByPegawai(idPegawai)
}

func (l *CutiLayanan) UpdateStatusPengambilan(id uint, status string) error {
	if status != "disetujui" && status != "ditolak" {
		return errors.New("status pengambilan tidak valid")
	}

	pengambilan, err := l.pengambilanRepo.FindByID(id)
	if err != nil {
		return errors.New("pengambilan cuti tidak ditemukan")
	}
	if pengambilan.Status == status {
		return nil
	}

	pengajuan, err := l.pengajuanRepo.FindByID(pengambilan.IDPengajuan)
	if err != nil {
		return errors.New("pengajuan cuti tidak ditemukan")
	}

	if status == "disetujui" && pengambilan.Status != "disetujui" {
		if pengajuan.SisaCuti <= 0 {
			return errors.New("tidak ada sisa cuti")
		}
		pengajuan.SisaCuti -= 1
		if err := l.pengajuanRepo.Update(pengajuan); err != nil {
			return err
		}
	}

	if status == "ditolak" && pengambilan.Status == "disetujui" {
		pengajuan.SisaCuti += 1
		if err := l.pengajuanRepo.Update(pengajuan); err != nil {
			return err
		}
	}

	pengambilan.Status = status
	return l.pengambilanRepo.Update(pengambilan)
}

func (l *CutiLayanan) HitungSisaCuti(idPegawai uint, tahun uint) (int, error) {
	pengajuanList, err := l.pengajuanRepo.ListByPegawai(idPegawai)
	if err != nil {
		return 0, err
	}
	totalCutiDisetujui := 0
	for _, p := range pengajuanList {
		if p.JenisCuti == "tahunan" && p.StatusKeseluruhan == "disetujui" && p.TanggalMulai.Year() == int(tahun) {
			totalCutiDisetujui += p.LamaHari
		}
	}
	pengambilan, _ := l.pengambilanRepo.FindByPegawai(idPegawai)
	totalDiambil := 0
	for _, a := range pengambilan {
		if a.TanggalCuti.Year() == int(tahun) && a.Status == "disetujui" {
			totalDiambil++
		}
	}
	sisa := totalCutiDisetujui - totalDiambil
	if sisa < 0 {
		sisa = 0
	}
	return sisa, nil
}

func (l *CutiLayanan) AmbilApprovalByApprover(idApprover uint) ([]model.CutiApproval, error) {
	return l.approvalRepo.AmbilByApprover(idApprover)
}

func (l *CutiLayanan) AmbilApprovalByID(id uint) (*model.CutiApproval, error) {
	return l.approvalRepo.FindByID(id)
}

func (l *CutiLayanan) AmbilSemuaPengajuan(status string, bulan, tahun int) ([]model.CutiPengajuan, error) {
	return l.pengajuanRepo.ListAllPengajuan(status, bulan, tahun)
}

func (l *CutiLayanan) UpdateStatusPengajuan(id uint, status string) error {
	pengajuan, err := l.pengajuanRepo.FindByID(id)
	if err != nil {
		return err
	}
	pengajuan.StatusKeseluruhan = status
	return l.pengajuanRepo.Update(pengajuan)
}
