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

func (r *UserRepositori) AmbilDenganPagination(cari string, page, perPage int) ([]model.User, int64, error) {
	var users []model.User
	var total int64

	q := r.db.Model(&model.User{})
	if cari != "" {
		q = q.Where("username LIKE ? OR NIK LIKE ?", "%"+cari+"%", "%"+cari+"%")
	}

	q.Count(&total)

	offset := (page - 1) * perPage
	err := q.Limit(perPage).Offset(offset).Find(&users).Error
	return users, total, err
}

// Pertahankan AmbilSemua untuk kompatibilitas dengan layanan lain
func (r *UserRepositori) AmbilSemua(cari string, limit int) ([]model.User, error) {
	var users []model.User
	q := r.db.Model(&model.User{})
	if cari != "" {
		q = q.Where("username LIKE ? OR NIK LIKE ?", "%"+cari+"%", "%"+cari+"%")
	}
	if limit > 0 {
		q = q.Limit(limit)
	}
	err := q.Find(&users).Error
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
    updates := map[string]interface{}{
        "username": user.Username,
        "id_level": user.IDLevel,
        "id_unit":  user.IDUnit,
    }
    // Hanya update password jika dikirim
    if user.Password != "" {
        updates["password"] = user.Password
    }
    return r.db.Model(&model.User{}).
        Where("id_user = ?", user.IDUser).
        Updates(updates).Error
}

func (r *UserRepositori) PerbaruiStatus(id uint, status int) error {
	return r.db.Model(&model.User{}).Where("id_user = ?", id).
		Update("login_online", status).Error
}

func (r *UserRepositori) Hapus(id uint) error {
	return r.db.Delete(&model.User{}, id).Error
}

func (r *UserRepositori) AmbilSemuaLevel() ([]model.UserLevel, error) {
	var levels []model.UserLevel
	err := r.db.Find(&levels).Error
	return levels, err
}