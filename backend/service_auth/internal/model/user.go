package model

type User struct {
    IDUser    uint   `gorm:"column:id_user;primaryKey"`
    Username  string `gorm:"column:username"`
    Password  string `gorm:"column:password"`   // hash MD5 (tidak dipakai)
    NIK       string `gorm:"column:NIK"`
    IDPegawai uint   `gorm:"column:id_pegawai"`
    IDLevel   uint   `gorm:"column:id_level"`
    // tambahkan field lain jika diperlukan (id_unit, login_online, dll)
}

func (User) TableName() string {
    return "user"
}