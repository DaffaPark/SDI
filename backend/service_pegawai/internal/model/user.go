package model

type User struct {
	IDUser      uint   `gorm:"column:id_user;primaryKey" json:"id_user"`
	Username    string `gorm:"column:username"           json:"username"`
	Password    string `gorm:"column:password"           json:"password,omitempty"` // ✅ Ubah dari json:"-"
	NIK         string `gorm:"column:NIK"                json:"NIK"`
	IDPegawai   uint   `gorm:"column:id_pegawai"         json:"id_pegawai"`
	IDLevel     uint   `gorm:"column:id_level"           json:"id_level"`
	IDUnit      string `gorm:"column:id_unit"            json:"id_unit"`
	LoginOnline int    `gorm:"column:login_online"       json:"login_online"`
	Ket         string `gorm:"column:ket"                json:"ket"`
	IDKomponen  int    `gorm:"column:id_komponen"        json:"id_komponen"`
}

func (User) TableName() string { return "user" }

type UserLevel struct {
	IDLevel    uint   `gorm:"column:id_level;primaryKey" json:"id_level"`
	NamaLevel  string `gorm:"column:nama_level"          json:"nama_level"`
	Controller string `gorm:"column:controller"          json:"controller"`
}

func (UserLevel) TableName() string { return "user_level" }