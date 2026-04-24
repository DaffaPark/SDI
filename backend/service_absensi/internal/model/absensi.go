package model

import "time"

type Absensi struct {
	IDAbsensi        uint       `gorm:"primaryKey;column:id_absensi" json:"id_absensi"`
	IDPegawai        uint       `gorm:"column:id_pegawai" json:"id_pegawai"`
	Tanggal          time.Time  `gorm:"column:tgl_absen" json:"tanggal"`
	JamMasuk         *string    `gorm:"column:jam_masuk" json:"jam_masuk"`
	LatitudeMasuk    *float64   `gorm:"column:lat_masuk" json:"latitude_masuk"`
	LongitudeMasuk   *float64   `gorm:"column:long_masuk" json:"longitude_masuk"`
	JamPulang        *string    `gorm:"column:jam_pulang" json:"jam_pulang"`
	LatitudePulang   *float64   `gorm:"column:lat_pulang" json:"latitude_pulang"`
	LongitudePulang  *float64   `gorm:"column:long_pulang" json:"longitude_pulang"`
	UserEdit         *uint      `gorm:"column:user_edit" json:"user_edit"`
}

func (Absensi) TableName() string {
	return "pegawai_absensi"
}