package model

import "time"

type CutiApproval struct {
	ID               uint       `gorm:"primaryKey"`
	IDPengajuan      uint       `gorm:"column:id_pengajuan;not null"`
	Urutan           int        `gorm:"column:urutan"`
	PeranApprover    string     `gorm:"column:peran_approver"`
	IDApprover       *uint      `gorm:"column:id_approver"`
	Keputusan        string     `gorm:"column:keputusan;type:enum('PENDING','DISETUJUI','DITOLAK');default:'PENDING'"`
	TanggalKeputusan *time.Time `gorm:"column:tanggal_keputusan"`
	Catatan          *string    `gorm:"column:catatan"`
}

func (CutiApproval) TableName() string {
	return "cuti_approval"
}