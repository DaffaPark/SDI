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

func (r *KompensasiRepositori) AmbilByPegawai(jenisTabel string, idPegawai uint, tahun int, cari string, batas, halaman int) ([]model.Kompensasi, int64, error) {
	var kompensasi []model.Kompensasi
	var total int64

	query := r.db.Table(jenisTabel).
		Select(jenisTabel + ".*, pegawai.nama_pegawai").
		Joins("JOIN pegawai ON pegawai.id_pegawai = " + jenisTabel + ".id_pegawai")

	if idPegawai > 0 {
		query = query.Where(jenisTabel+".id_pegawai = ?", idPegawai)
	}
	if tahun > 0 {
		query = query.Where(jenisTabel+".tahun = ?", tahun)
	}
	if cari != "" {
		query = query.Where("pegawai.nama_pegawai LIKE ? OR pegawai.nik LIKE ?", "%"+cari+"%", "%"+cari+"%")
	}

	query.Count(&total)

	offset := (halaman - 1) * batas
	err := query.Offset(offset).Limit(batas).Order(jenisTabel + ".bulan DESC").Find(&kompensasi).Error
	return kompensasi, total, err
}

func (r *KompensasiRepositori) AmbilNoRekPegawai(idPegawai uint) (string, error) {
	var pegawai struct {
		NoRek string `gorm:"column:no_rek"`
	}
	err := r.db.Table("pegawai").
		Select("no_rek").
		Where("id_pegawai = ?", idPegawai).
		Take(&pegawai).Error
	return pegawai.NoRek, err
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
