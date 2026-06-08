package model

import "time"

type CutiPengambilan struct {
	ID          uint      `gorm:"primaryKey"`
	IDPengajuan uint      `gorm:"column:id_pengajuan;not null"`
	IDPegawai   uint      `gorm:"column:id_pegawai;not null"`
	TanggalCuti time.Time `gorm:"column:tanggal_cuti"`
	Status      string    `gorm:"column:status;type:enum('pending','disetujui','ditolak');default:'pending'"`
	CreatedAt   time.Time
	UpdatedAt   time.Time
}

func (CutiPengambilan) TableName() string {
	return "cuti_pengambilan"
}