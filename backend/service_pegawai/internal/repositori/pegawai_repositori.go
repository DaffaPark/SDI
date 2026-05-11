package repositori

import (
	"service_pegawai/internal/model"
 	"gorm.io/gorm/clause"
	"gorm.io/gorm"
)

type PegawaiRepositori struct {
	db *gorm.DB
}

func NewPegawaiRepositori(db *gorm.DB) *PegawaiRepositori {
	return &PegawaiRepositori{db: db}
}

func (r *PegawaiRepositori) AmbilSemua(batas, halaman int) ([]model.Pegawai, error) {
	var pegawai []model.Pegawai
	offset := (halaman - 1) * batas
	err := r.db.Limit(batas).Offset(offset).Find(&pegawai).Error
	return pegawai, err
}

func (r *PegawaiRepositori) AmbilBerdasarkanID(id uint) (*model.Pegawai, error) {
	var pegawai model.Pegawai
	err := r.db.First(&pegawai, id).Error
	if err != nil {
		return nil, err
	}
	return &pegawai, nil
}

func (r *PegawaiRepositori) CariByNIK(nik string) (*model.Pegawai, error) {
	var pegawai model.Pegawai
	err := r.db.Where("nik = ?", nik).First(&pegawai).Error
	if err != nil {
		return nil, err
	}
	return &pegawai, nil
}

func (r *PegawaiRepositori) Tambah(pegawai *model.Pegawai) error {
	return r.db.Create(pegawai).Error
}

func (r *PegawaiRepositori) Perbarui(pegawai *model.Pegawai) error {
	return r.db.Save(pegawai).Error
}

func (r *PegawaiRepositori) Hapus(id uint) error {
	return r.db.Delete(&model.Pegawai{}, id).Error
}

func (r *PegawaiRepositori) AmbilJadwalAdmin(idUnit uint, bulan, tahun int) ([]model.Jadwal, error) {
	var jadwal []model.Jadwal
	query := r.db.Preload("Shift").Joins("JOIN pegawai ON pegawai.id_pegawai = pegawai_jadwal.id_pegawai")
	if idUnit > 0 {
		query = query.Where("pegawai.id_unit = ?", idUnit)
	}
	err := query.Where("MONTH(tgl_jadwal) = ? AND YEAR(tgl_jadwal) = ?", bulan, tahun).
		Order("pegawai.nama_pegawai, tgl_jadwal").
		Find(&jadwal).Error
	return jadwal, err
}

func (r *PegawaiRepositori) BatchInsertJadwal(jadwal []model.Jadwal) error {
	return r.db.Clauses(clause.OnConflict{
		Columns:   []clause.Column{{Name: "id_pegawai"}, {Name: "tgl_jadwal"}},
		DoUpdates: clause.AssignmentColumns([]string{"id_shift_int"}),
	}).Create(&jadwal).Error
}

func (r *PegawaiRepositori) HapusJadwal(idPegawai uint, tanggal string) error {
	return r.db.Where("id_pegawai = ? AND tgl_jadwal = ?", idPegawai, tanggal).Delete(&model.Jadwal{}).Error
}

func (r *PegawaiRepositori) AmbilSemuaTanpaBatas() ([]model.Pegawai, error) {
    var pegawai []model.Pegawai
    err := r.db.Find(&pegawai).Error
    return pegawai, err
}