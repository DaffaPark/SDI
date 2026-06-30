package model

type Departemen struct {
	IDDepartemen   uint   `gorm:"primaryKey;column:id_departemen" json:"id_departemen"`
	NamaDepartemen string `gorm:"column:nama_departemen" json:"nama_departemen"`
	PNS            uint   `gorm:"column:pns" json:"pns"` // tambahan, bisa diabaikan jika tidak perlu
}

func (Departemen) TableName() string {
	return "pegawai_departemen"
}