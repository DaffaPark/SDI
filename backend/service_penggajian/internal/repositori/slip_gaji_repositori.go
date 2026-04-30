package repositori

import (
	"service_penggajian/internal/model"
	"gorm.io/gorm"
)

type SlipGajiRepositori struct {
	db *gorm.DB
}

func NewSlipGajiRepositori(db *gorm.DB) *SlipGajiRepositori {
	return &SlipGajiRepositori{db: db}
}

func (r *SlipGajiRepositori) AmbilByPegawai(idPegawai uint, tahun int) ([]model.SlipGaji, error) {
    var slip []model.SlipGaji
    err := r.db.Table("pegawai_slip_gaji").
        Select("pegawai_slip_gaji.*").
        Joins("JOIN pegawai ON pegawai.no_rek = pegawai_slip_gaji.no_rek").
        Where("pegawai.id_pegawai = ? AND pegawai_slip_gaji.tahun = ?", idPegawai, tahun).
        Order("pegawai_slip_gaji.bulan DESC").
        Find(&slip).Error
    return slip, err
}

func (r *SlipGajiRepositori) AmbilDetail(id uint) (*model.SlipGaji, error) {
	var slip model.SlipGaji
	err := r.db.First(&slip, id).Error
	return &slip, err
}

// BuatBatch menyimpan banyak slip gaji sekaligus
func (r *SlipGajiRepositori) BuatBatch(slips []model.SlipGaji) error {
	return r.db.Create(&slips).Error
}

func (r *SlipGajiRepositori) BuatSingle(slip *model.SlipGaji) error {
    return r.db.Create(slip).Error
}