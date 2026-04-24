package model

import "time"

type Approval struct {
	IDApproval       uint       `gorm:"primaryKey;column:id_approval" json:"id_approval"`
	IDPengajuan      uint       `gorm:"column:id_pengajuan" json:"id_pengajuan"`
	Urutan           uint       `gorm:"column:urutan" json:"urutan"`
	PeranApprover    string     `gorm:"column:peran_approver" json:"peran_approver"`
	IDApprover       *uint      `gorm:"column:id_approver" json:"id_approver"`
	Keputusan        string     `gorm:"column:keputusan" json:"keputusan"` // PENDING, DISETUJUI, DITOLAK
	TanggalKeputusan *time.Time `gorm:"column:tanggal_keputusan" json:"tanggal_keputusan"`
	Catatan          *string    `gorm:"column:catatan" json:"catatan"`
}

func (Approval) TableName() string {
	return "pengajuan_cuti_approval"
}