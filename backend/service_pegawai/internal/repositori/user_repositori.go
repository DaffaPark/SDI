package repositori

import (
	"service_pegawai/internal/model"
	"gorm.io/gorm"
)

type UserRepositori struct {
	db *gorm.DB
}

func NewUserRepositori(db *gorm.DB) *UserRepositori {
	return &UserRepositori{db: db}
}

func (r *UserRepositori) AmbilSemua() ([]model.User, error) {
	var users []model.User
	err := r.db.Find(&users).Error
	return users, err
}

func (r *UserRepositori) AmbilByID(id uint) (*model.User, error) {
	var user model.User
	err := r.db.First(&user, id).Error
	return &user, err
}

func (r *UserRepositori) Buat(user *model.User) error {
	return r.db.Create(user).Error
}

func (r *UserRepositori) Perbarui(user *model.User) error {
	return r.db.Save(user).Error
}

func (r *UserRepositori) Hapus(id uint) error {
	return r.db.Delete(&model.User{}, id).Error
}