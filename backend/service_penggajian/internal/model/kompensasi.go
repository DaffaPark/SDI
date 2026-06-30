package model

type Kompensasi struct {
    IDKompensasi uint    `gorm:"primaryKey;column:id_remun" json:"id_kompensasi"`
    IDPegawai    uint    `gorm:"column:id_pegawai" json:"id_pegawai"`
    NoRek        string  `gorm:"column:no_rek" json:"no_rek"`
    Tahun        uint    `gorm:"column:tahun" json:"tahun"`
    Bulan        uint    `gorm:"column:bulan" json:"bulan"`
    Jumlah       float64 `gorm:"column:remun" json:"jumlah"`
    Keterangan   string  `gorm:"column:ket" json:"keterangan"`
}