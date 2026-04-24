package model

type Shift struct {
	IDShift   uint   `gorm:"primaryKey;column:id_shift" json:"id_shift"`
	KodeShift string `gorm:"column:kode_shift" json:"kode_shift"`
	NamaShift string `gorm:"column:nama_shift" json:"nama_shift"`
	JamMasuk  string `gorm:"column:jam_masuk" json:"jam_masuk"`
	JamPulang string `gorm:"column:jam_pulang" json:"jam_pulang"`
	BebanJam  uint   `gorm:"column:beban_jam" json:"beban_jam"`
	IsLibur   bool   `gorm:"column:is_libur" json:"is_libur"`
}

func (Shift) TableName() string {
	return "shift"
}