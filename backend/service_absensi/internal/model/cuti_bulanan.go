package model

import "time"

type CutiBulanan struct {
	Tanggal      time.Time `gorm:"column:tanggal" json:"tanggal"`
	NamaKategori string    `gorm:"column:nama_kategori" json:"nama_kategori"`
	Jenis        uint      `gorm:"column:jenis_kategori" json:"jenis_kategori"`
	Keterangan   string    `gorm:"column:keterangan" json:"keterangan"`
}
