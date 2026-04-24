package model

type Bidang struct {
	IDBidang   uint   `gorm:"primaryKey;column:id_bidang" json:"id_bidang"`
	NamaBidang string `gorm:"column:nama_bidang" json:"nama_bidang"`
}

func (Bidang) TableName() string {
	return "pegawai_bidang"
}