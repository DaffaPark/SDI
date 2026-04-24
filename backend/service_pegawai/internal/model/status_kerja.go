package model

type StatusKerja struct {
	IDStatusKerja   uint   `gorm:"primaryKey;column:id_status_kerja" json:"id_status_kerja"`
	NamaStatusKerja string `gorm:"column:nama_status_kerja" json:"nama_status_kerja"`
}

func (StatusKerja) TableName() string {
	return "pegawai_status_kerja"
}