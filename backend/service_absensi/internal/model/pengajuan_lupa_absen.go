package model

import "time"

type PengajuanLupaAbsen struct {
    IDPengajuan   uint      `gorm:"primaryKey;column:id_pengajuan_absen" json:"id_pengajuan"`
    IDPegawai     uint      `gorm:"column:id_pegawai" json:"id_pegawai"`
    Tanggal       string    `gorm:"column:tgl_absen" json:"tanggal"`
    JamMasuk      string    `gorm:"column:jam_absen_masuk" json:"jam_masuk"`
    JamPulang     string    `gorm:"column:jam_absen_pulang" json:"jam_pulang"`
    Keterangan    string    `gorm:"column:keterangan" json:"keterangan"`
    Status        string    `gorm:"default:pending" json:"status"` // pending, disetujui, ditolak
    Dibuat        time.Time `gorm:"column:dibuat" json:"dibuat"`
}

func (PengajuanLupaAbsen) TableName() string {
    return "pegawai_pengajuan_lupa_absen"
}