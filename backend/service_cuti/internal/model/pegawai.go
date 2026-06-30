package model

type Pegawai struct {
	IDPegawai   uint   `gorm:"column:id_pegawai;primaryKey"`
	NamaPegawai string `gorm:"column:nama_pegawai"`
	IDUnit      uint   `gorm:"column:id_unit"`
	IDLevel     uint   `gorm:"column:id_level"`
}

func (Pegawai) TableName() string {
	return "pegawai"
}