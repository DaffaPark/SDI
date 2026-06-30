package model

type UserAttribute struct {
    ID             uint   `gorm:"primaryKey"`
    KeycloakUserID string `gorm:"column:keycloak_user_id"`
    NIK            string `gorm:"column:nik"`
    IDPegawai      uint   `gorm:"column:id_pegawai"`
    IDLevel        uint   `gorm:"column:id_level"`
    IDUnit         string `gorm:"column:id_unit"`
}

func (UserAttribute) TableName() string {
    return "user_attributes"
}