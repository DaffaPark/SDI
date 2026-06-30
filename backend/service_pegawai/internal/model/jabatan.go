package model

type Jabatan struct {
	IDJabatan   uint   `gorm:"primaryKey;column:id_jabatan" json:"id_jabatan"`
	NamaJabatan string `gorm:"column:nama_jabatan" json:"nama_jabatan"`
}

func (Jabatan) TableName() string {
	return "pegawai_jabatan"
}