package model

type StatusKawin struct {
	IDStatusKawin uint   `gorm:"primaryKey;column:id_status_kawin" json:"id_status_kawin"`
	NamaStatus    string `gorm:"column:nama_status_kawin" json:"nama_status_kawin"`
}

func (StatusKawin) TableName() string {
	return "kol_status_kawin"
}

type GolonganDarah struct {
	IDGolonganDarah uint   `gorm:"primaryKey;column:id_golongan_darah" json:"id_golongan_darah"`
	NamaGolongan    string `gorm:"column:nama_golongan_darah" json:"nama_golongan_darah"`
}

func (GolonganDarah) TableName() string {
	return "kol_golongan_darah"
}

type Pendidikan struct {
	IDPendidikan   uint   `gorm:"primaryKey;column:id_pendidikan" json:"id_pendidikan"`
	NamaPendidikan string `gorm:"column:nama_pendidikan" json:"nama_pendidikan"`
}

func (Pendidikan) TableName() string {
	return "kol_pendidikan"
}
