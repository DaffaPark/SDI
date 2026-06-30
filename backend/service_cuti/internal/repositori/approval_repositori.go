package repositori

import (
	"service_cuti/internal/model"
	"gorm.io/gorm"
)

type ApprovalRepo struct { db *gorm.DB }

func NewApprovalRepo(db *gorm.DB) *ApprovalRepo { return &ApprovalRepo{db: db} }

func (r *ApprovalRepo) Create(a *model.CutiApproval) error {
	return r.db.Create(a).Error
}

func (r *ApprovalRepo) UpdateKeputusan(id uint, keputusan string, catatan *string) error {
	updates := map[string]interface{}{"keputusan": keputusan}
	if catatan != nil {
		updates["catatan"] = catatan
	}
	return r.db.Model(&model.CutiApproval{}).Where("id = ?", id).Updates(updates).Error
}

func (r *ApprovalRepo) FindByID(id uint) (*model.CutiApproval, error) {
	var a model.CutiApproval
	err := r.db.First(&a, id).Error
	return &a, err
}

func (r *ApprovalRepo) FindByPengajuan(idPengajuan uint) ([]model.CutiApproval, error) {
	var list []model.CutiApproval
	err := r.db.Where("id_pengajuan = ?", idPengajuan).Order("urutan ASC").Find(&list).Error
	return list, err
}

func (r *ApprovalRepo) GetIDPengajuan(id uint) (uint, error) {
	var a model.CutiApproval
	err := r.db.Select("id_pengajuan").First(&a, id).Error
	return a.IDPengajuan, err
}

func (r *ApprovalRepo) CekSemuaDisetujui(idPengajuan uint) (bool, error) {
	var count int64
	err := r.db.Model(&model.CutiApproval{}).Where("id_pengajuan = ? AND keputusan != ?", idPengajuan, "DISETUJUI").Count(&count).Error
	return count == 0, err
}

func (r *ApprovalRepo) AmbilByApprover(idApprover uint) ([]model.CutiApproval, error) {
	var list []model.CutiApproval
	err := r.db.Where("id_approver = ? AND keputusan = ?", idApprover, "PENDING").Find(&list).Error
	return list, err
}