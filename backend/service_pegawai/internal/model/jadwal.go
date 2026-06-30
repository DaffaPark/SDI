package model

import "time"

type Jadwal struct {
	IDJadwal  uint      `gorm:"primaryKey;column:id_pegawai_jadwal" json:"id_jadwal"`
	IDPegawai uint      `gorm:"column:id_pegawai" json:"id_pegawai"`
	IDShift   uint      `gorm:"column:id_shift_int" json:"id_shift"`
	Tanggal   time.Time `gorm:"column:tgl_jadwal" json:"tanggal"`
	Shift     *Shift    `gorm:"foreignKey:IDShift;references:IDShift" json:"shift,omitempty"`
}

func (Jadwal) TableName() string {
	return "pegawai_jadwal"
}
