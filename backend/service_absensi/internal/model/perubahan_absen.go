package model

import "time"

type PerubahanAbsen struct {
	IDPerubahanAbsen uint      `gorm:"primaryKey;column:id_perubahan_absen" json:"id_perubahan_absen"`
	IDPegawai        uint      `gorm:"column:id_pegawai" json:"id_pegawai"`
	TglAbsen         time.Time `gorm:"column:tgl_absen;type:date" json:"tgl_absen"`
	JamMasukAwal     string    `gorm:"column:jam_masuk_awal" json:"jam_masuk_awal"`
	JamPulangAwal    string    `gorm:"column:jam_pulang_awal" json:"jam_pulang_awal"`
	JamMasuk         string    `gorm:"column:jam_masuk" json:"jam_masuk"`
	JamPulang        string    `gorm:"column:jam_pulang" json:"jam_pulang"`
	Akun             uint      `gorm:"column:akun" json:"akun"`
}

func (PerubahanAbsen) TableName() string {
	return "pegawai_perubahan_absen"
}
