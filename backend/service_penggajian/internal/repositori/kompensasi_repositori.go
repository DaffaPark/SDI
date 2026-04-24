package repositori

import (
	"service_penggajian/internal/model"
	"gorm.io/gorm"
)

type KompensasiRepositori struct {
	db *gorm.DB
}

func NewKompensasiRepositori(db *gorm.DB) *KompensasiRepositori {
	return &KompensasiRepositori{db: db}
}

// AmbilSemuaByPegawai mengambil semua kompensasi untuk pegawai tertentu dalam tahun tertentu
func (r *KompensasiRepositori) AmbilByPegawai(jenisTabel string, idPegawai uint, tahun int) ([]model.Kompensasi, error) {
    var kompensasi []model.Kompensasi
    err := r.db.Table(jenisTabel).
        Where("id_pegawai = ? AND tahun = ?", idPegawai, tahun).
        Order("bulan DESC").
        Find(&kompensasi).Error
    return kompensasi, err
}



// AmbilByID mengambil satu kompensasi berdasarkan ID
func (r *KompensasiRepositori) AmbilByID(jenisTabel string, id uint) (*model.Kompensasi, error) {
	var kompensasi model.Kompensasi
	err := r.db.Table(jenisTabel).First(&kompensasi, id).Error
	return &kompensasi, err
}

// Buat menambah data kompensasi baru
func (r *KompensasiRepositori) Buat(jenisTabel string, kompensasi *model.Kompensasi) error {
	return r.db.Table(jenisTabel).Create(kompensasi).Error
}

// Perbarui memperbarui data kompensasi
func (r *KompensasiRepositori) Perbarui(jenisTabel string, id uint, kompensasi *model.Kompensasi) error {
	return r.db.Table(jenisTabel).Where("id_remun = ?", id).Updates(kompensasi).Error
}

// Hapus menghapus data kompensasi
func (r *KompensasiRepositori) Hapus(jenisTabel string, id uint) error {
	return r.db.Table(jenisTabel).Delete(&model.Kompensasi{}, id).Error
}