package repositori

import (
    "auth-service/internal/model"
    "gorm.io/gorm"
)

type AuthRepository struct {
    db *gorm.DB
}

func NewAuthRepository(db *gorm.DB) *AuthRepository {
    return &AuthRepository{db: db}
}

func (r *AuthRepository) FindUserByUsername(username string) (*model.User, error) {
    var user model.User
    err := r.db.Where("username = ?", username).First(&user).Error
    return &user, err
}

func (r *AuthRepository) FindPegawaiByID(idPegawai uint) (*model.Pegawai, error) {
    var pegawai model.Pegawai
    err := r.db.Where("id_pegawai = ?", idPegawai).First(&pegawai).Error
    return &pegawai, err
}

func (r *AuthRepository) GetLevelByUser(user *model.User) uint {
    if user.IDLevel != 0 {
        return user.IDLevel
    }
    var attr model.UserAttribute
    err := r.db.Where("id_pegawai = ?", user.IDPegawai).First(&attr).Error
    if err != nil {
        return 1
    }
    return attr.IDLevel
}