package model

import "time"

type TukarDinas struct {
	IDTukarDinas uint      `gorm:"primaryKey;column:id_tukar_dinas" json:"id_tukar_dinas"`
	IDPegawai1   uint      `gorm:"column:id_pegawai_1" json:"id_pegawai_1"`
	IDPegawai2   uint      `gorm:"column:id_pegawai_2" json:"id_pegawai_2"`
	TglTukar1    string    `gorm:"column:tgl_tukar_1" json:"tgl_tukar_1"`
	TglTukar2    string    `gorm:"column:tgl_tukar_2" json:"tgl_tukar_2"`
	IDShift1     uint      `gorm:"column:id_shift_1" json:"id_shift_1"`
	IDShift2     uint      `gorm:"column:id_shift_2" json:"id_shift_2"`
	Status       string    `gorm:"column:status;default:pending" json:"status"`
	Dibuat       time.Time `gorm:"column:dibuat" json:"dibuat"`
	Diubah       time.Time `gorm:"column:diubah" json:"diubah"`
}

func (TukarDinas) TableName() string {
	return "pegawai_tukar_dinas"
}