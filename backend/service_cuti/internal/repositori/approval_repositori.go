package repositori

import (
	"service_cuti/internal/model"
	"gorm.io/gorm"
)

type ApprovalRepositori struct {
	db *gorm.DB
}

func NewApprovalRepositori(db *gorm.DB) *ApprovalRepositori {
	return &ApprovalRepositori{db: db}
}

func (r *ApprovalRepositori) BuatApproval(approval *model.Approval) error {
	return r.db.Create(approval).Error
}

func (r *ApprovalRepositori) AmbilApprovalByPengajuan(idPengajuan uint) ([]model.Approval, error) {
	var approvals []model.Approval
	err := r.db.Where("id_pengajuan = ?", idPengajuan).Order("urutan ASC").Find(&approvals).Error
	return approvals, err
}

func (r *ApprovalRepositori) UpdateKeputusan(idApproval uint, keputusan string, catatan *string) error {
    updates := map[string]interface{}{
        "keputusan":          keputusan,
        "tanggal_keputusan":  gorm.Expr("NOW()"),
    }
    if catatan != nil {
        updates["catatan"] = catatan
    }
    return r.db.Model(&model.Approval{}).Where("id_approval = ?", idApproval).Updates(updates).Error
}

func (r *ApprovalRepositori) FindByID(id uint) (*model.Approval, error) {
    var approval model.Approval
    err := r.db.First(&approval, id).Error
    return &approval, err
}

func (r *ApprovalRepositori) GetIDPengajuan(idApproval uint) (uint, error) {
    var idPengajuan uint
    err := r.db.Table("pengajuan_cuti_approval").
        Select("id_pengajuan").
        Where("id_approval = ?", idApproval).
        Scan(&idPengajuan).Error
    return idPengajuan, err
}

func (r *ApprovalRepositori) AmbilApprovalByID(id uint) (*model.Approval, error) {
    var approval model.Approval
    err := r.db.First(&approval, id).Error
    return &approval, err
}