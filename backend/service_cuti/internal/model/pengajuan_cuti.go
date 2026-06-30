package model

import "time"

type CutiPengajuan struct {
	ID                   uint      `gorm:"primaryKey"`
	IDPegawai            uint      `gorm:"column:id_pegawai;not null"`
	JenisCuti            string    `gorm:"column:jenis_cuti;type:enum('tahunan','besar');default:'tahunan'"`
	TanggalMulai         time.Time `gorm:"column:tanggal_mulai"`
	TanggalSelesai       time.Time `gorm:"column:tanggal_selesai"`
	LamaHari             int       `gorm:"column:lama_hari"`
	Alasan               string    `gorm:"column:alasan"`
	AlamatSelamaCuti     string    `gorm:"column:alamat_selama_cuti"`
	TeleponSelamaCuti    string    `gorm:"column:telepon_selama_cuti"`
	PejabatPenyetuju     string    `gorm:"column:pejabat_penyetuju"`
	StatusApprovalAtasan string    `gorm:"column:status_approval_atasan;type:enum('pending','disetujui','ditolak');default:'pending'"`
	StatusApprovalSDI    string    `gorm:"column:status_approval_sdi;type:enum('pending','disetujui','ditolak');default:'pending'"`
	StatusKeseluruhan    string    `gorm:"column:status_keseluruhan;type:enum('pending','disetujui','ditolak');default:'pending'"`
	SisaCuti             int       `gorm:"column:sisa_cuti;default:0"`
	CreatedAt            time.Time
	UpdatedAt            time.Time
}

func (CutiPengajuan) TableName() string {
	return "cuti_pengajuan"
}
