package model

type Pegawai struct {
    IDPegawai uint   `gorm:"column:id_pegawai;primaryKey"`
    NIK       string `gorm:"column:nik"`
    NoRek     string `gorm:"column:no_rek"`
    Nama      string `gorm:"column:nama_pegawai"`
    IDUnit    uint   `gorm:"column:id_unit"`
}

func (Pegawai) TableName() string {
    return "pegawai"
}