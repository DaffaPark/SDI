package model

type UnitKerja struct {
	IDUnit   uint   `gorm:"primaryKey;column:id_unit" json:"id_unit"`
	NamaUnit string `gorm:"column:nama_unit" json:"nama_unit"`
}

func (UnitKerja) TableName() string {
	return "pegawai_unit"
}