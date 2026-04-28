package model

type UserLevel struct {
    IDLevel   uint   `gorm:"primaryKey;column:id_level" json:"id_level"`
    NamaLevel string `gorm:"column:nama_level" json:"nama_level"`
}

func (UserLevel) TableName() string {
    return "user_level"
}