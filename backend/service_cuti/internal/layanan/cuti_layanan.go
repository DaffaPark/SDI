package layanan

import (
	"time"
	"service_cuti/internal/model"
	"service_cuti/internal/repositori"
)

type CutiLayanan struct {
	pengajuanRepo *repositori.PengajuanRepositori
	approvalRepo  *repositori.ApprovalRepositori
}

func NewCutiLayanan(pengajuanRepo *repositori.PengajuanRepositori, approvalRepo *repositori.ApprovalRepositori) *CutiLayanan {
	return &CutiLayanan{pengajuanRepo, approvalRepo}
}

func (l *CutiLayanan) BuatPengajuan(idPegawai uint, req *model.PengajuanCuti, approvers []uint) error {
	req.KodeEnc = generateKode(18)
	req.IDPegawai = idPegawai
	req.StatusPengajuan = 1
	req.Dibuat = time.Now()

	// Legacy fields: cukup set ke 0, tanggal akan diisi default oleh DB
	req.KaUnit = 0
	req.KonfKaUnit = 0
	req.KabagKabid = 0
	req.KonfKabagKabid = 0
	req.KasubagKasie = 0
	req.KonfKasubagKasie = 0

	err := l.pengajuanRepo.BuatPengajuan(req)
	if err != nil {
		return err
	}

	for i, idApprover := range approvers {
		approval := &model.Approval{
			IDPengajuan:   req.IDPengajuan,
			Urutan:        uint(i + 1),
			PeranApprover: "approver",
			IDApprover:    &idApprover,
			Keputusan:     "PENDING",
		}
		if err := l.approvalRepo.BuatApproval(approval); err != nil {
			return err
		}
	}
	return nil
}

func (l *CutiLayanan) AmbilPengajuanPegawai(idPegawai uint) ([]model.PengajuanCuti, error) {
	return l.pengajuanRepo.AmbilSemuaPengajuan(idPegawai)
}

func (l *CutiLayanan) SetujuiApproval(idApproval uint, idApprover uint, catatan *string) error {
    if err := l.approvalRepo.UpdateKeputusan(idApproval, "DISETUJUI", catatan); err != nil {
        return err
    }

    idPengajuan, err := l.approvalRepo.GetIDPengajuan(idApproval)
    if err != nil {
        return err
    }

    // Update status pengajuan menjadi "selesai" (2)
    if err := l.pengajuanRepo.UpdateStatus(idPengajuan, 2); err != nil {
        return err
    }
    return nil
}

func (l *CutiLayanan) TolakApproval(idApproval uint, idApprover uint, catatan *string) error {
    if err := l.approvalRepo.UpdateKeputusan(idApproval, "DITOLAK", catatan); err != nil {
        return err
    }

    idPengajuan, err := l.approvalRepo.GetIDPengajuan(idApproval)
    if err != nil {
        return err
    }

    // Update status pengajuan menjadi "batal" (0)
    if err := l.pengajuanRepo.UpdateStatus(idPengajuan, 0); err != nil {
        return err
    }
    return nil
}

func generateKode(n int) string {
	const chars = "0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ"
	b := make([]byte, n)
	for i := range b {
		b[i] = chars[time.Now().UnixNano()%int64(len(chars))]
	}
	return string(b)
}

func (l *CutiLayanan) AmbilSemuaAdmin(status string, idUnit uint, bulan, tahun int) ([]model.PengajuanCuti, error) {
	return l.pengajuanRepo.AmbilSemuaAdmin(status, idUnit, bulan, tahun)
}

func (l *CutiLayanan) UpdateStatusPengajuan(idPengajuan uint, status uint) error {
    return l.pengajuanRepo.UpdateStatusDirect(idPengajuan, status)
}
