package model

type User struct {
	IDUser      uint   `gorm:"primaryKey;column:id_user" json:"id_user"`
	Username    string `gorm:"column:username" json:"username"`
	Password    string `gorm:"column:password" json:"-"`
	NIK         string `gorm:"column:NIK" json:"nik"`
	IDPegawai   uint   `gorm:"column:id_pegawai" json:"id_pegawai"`
	IDLevel     uint   `gorm:"column:id_level" json:"id_level"`
	IDUnit      string `gorm:"column:id_unit" json:"id_unit"`
	LoginOnline bool   `gorm:"column:login_online" json:"login_online"`
	Ket         string `gorm:"column:ket" json:"ket"`
}

func (User) TableName() string {
	return "user"
}