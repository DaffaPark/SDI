package model

type Shift struct {
	IDShift   uint   `gorm:"primaryKey;column:id_shift" json:"id_shift"`
	KodeShift string `gorm:"column:kode_shift" json:"kode_shift"`
	NamaShift string `gorm:"column:nama_shift" json:"nama_shift"`
}
func (Shift) TableName() string { return "shift" }