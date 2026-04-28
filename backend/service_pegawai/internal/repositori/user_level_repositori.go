package repositori

import (
    "service_pegawai/internal/model"
    "gorm.io/gorm"
)

type UserLevelRepositori struct {
    db *gorm.DB
}

func NewUserLevelRepositori(db *gorm.DB) *UserLevelRepositori {
    return &UserLevelRepositori{db: db}
}

func (r *UserLevelRepositori) AmbilSemua() ([]model.UserLevel, error) {
    var levels []model.UserLevel
    err := r.db.Find(&levels).Error
    return levels, err
}