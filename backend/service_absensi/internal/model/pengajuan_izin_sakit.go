package model

import "time"

type PengajuanIzinSakit struct {
	IDPengajuanIzinSakit uint      `gorm:"primaryKey;column:id_pengajuan_izin_sakit" json:"id_pengajuan_izin_sakit"`
	IDPegawai            uint      `gorm:"column:id_pegawai" json:"id_pegawai"`
	TglPengajuan         time.Time `gorm:"column:tgl_pengajuan" json:"tgl_pengajuan"`
	Jenis                uint      `gorm:"column:jenis" json:"jenis"`
	IDShift              uint      `gorm:"column:id_shift" json:"id_shift"`
	Alasan               string    `gorm:"column:alasan" json:"alasan"`
	SuratSakit           *string   `gorm:"column:surat_sakit" json:"surat_sakit"`
	Status               string    `gorm:"column:status" json:"status"`
	Catatan              *string   `gorm:"column:catatan" json:"catatan"`
	Dibuat               time.Time `gorm:"column:dibuat" json:"dibuat"`
}

func (PengajuanIzinSakit) TableName() string {
	return "pegawai_pengajuan_izin_sakit"
}
