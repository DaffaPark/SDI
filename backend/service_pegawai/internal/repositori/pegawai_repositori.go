package repositori

import (
	"gorm.io/gorm"
	"gorm.io/gorm/clause"
	"service_pegawai/internal/model"
)

type PegawaiRepositori struct {
	db *gorm.DB
}

type jadwalColumns struct {
	id      string
	tanggal string
	shift   string
}

func NewPegawaiRepositori(db *gorm.DB) *PegawaiRepositori {
	return &PegawaiRepositori{db: db}
}

func (r *PegawaiRepositori) hasTableColumn(tableName, columnName string) bool {
	columns, err := r.db.Migrator().ColumnTypes(tableName)
	if err != nil {
		return false
	}

	for _, column := range columns {
		if column.Name() == columnName {
			return true
		}
	}

	return false
}

func (r *PegawaiRepositori) jadwalColumns() jadwalColumns {
	if r.hasTableColumn("pegawai_jadwal", "tanggal") {
		return jadwalColumns{id: "id_jadwal", tanggal: "tanggal", shift: "id_shift"}
	}

	return jadwalColumns{id: "id_pegawai_jadwal", tanggal: "tgl_jadwal", shift: "id_shift_int"}
}

func (r *PegawaiRepositori) jadwalBaseQuery(cols jadwalColumns) *gorm.DB {
	return r.db.Table("pegawai_jadwal").
		Select("pegawai_jadwal." + cols.id + " AS id_jadwal, pegawai_jadwal.id_pegawai, pegawai_jadwal." + cols.shift + " AS id_shift, pegawai_jadwal." + cols.tanggal + " AS tanggal")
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

func (r *PegawaiRepositori) PerbaruiPJ(idPegawai, idPJ uint) error {
	tx := r.db.Table("pegawai").
		Where("id_pegawai = ?", idPegawai).
		Update("pj", idPJ)
	if tx.Error != nil {
		return tx.Error
	}
	if tx.RowsAffected == 0 {
		return gorm.ErrRecordNotFound
	}
	return nil
}

func (r *PegawaiRepositori) Hapus(id uint) error {
	return r.db.Delete(&model.Pegawai{}, id).Error
}

func (r *PegawaiRepositori) AmbilJadwalAdmin(idUnit uint, bulan, tahun int) ([]model.Jadwal, error) {
	var jadwal []model.Jadwal
	cols := r.jadwalColumns()
	query := r.jadwalBaseQuery(cols).Preload("Shift").Joins("JOIN pegawai ON pegawai.id_pegawai = pegawai_jadwal.id_pegawai")
	if idUnit > 0 {
		query = query.Where("pegawai.id_unit = ?", idUnit)
	}
	err := query.Where("MONTH(pegawai_jadwal."+cols.tanggal+") = ? AND YEAR(pegawai_jadwal."+cols.tanggal+") = ?", bulan, tahun).
		Order("pegawai.nama_pegawai, pegawai_jadwal." + cols.tanggal).
		Find(&jadwal).Error
	return jadwal, err
}

func (r *PegawaiRepositori) BatchInsertJadwal(jadwal []model.Jadwal) error {
	cols := r.jadwalColumns()
	rows := make([]map[string]interface{}, 0, len(jadwal))
	for _, item := range jadwal {
		rows = append(rows, map[string]interface{}{
			"id_pegawai": item.IDPegawai,
			cols.tanggal: item.Tanggal,
			cols.shift:   item.IDShift,
		})
	}

	return r.db.Table("pegawai_jadwal").Clauses(clause.OnConflict{
		Columns:   []clause.Column{{Name: "id_pegawai"}, {Name: cols.tanggal}},
		DoUpdates: clause.AssignmentColumns([]string{cols.shift}),
	}).Create(&rows).Error
}

func (r *PegawaiRepositori) HapusJadwal(idPegawai uint, tanggal string) error {
	cols := r.jadwalColumns()
	return r.db.Table("pegawai_jadwal").Where("id_pegawai = ? AND "+cols.tanggal+" = ?", idPegawai, tanggal).Delete(&model.Jadwal{}).Error
}

func (r *PegawaiRepositori) AmbilSemuaTanpaBatas() ([]model.Pegawai, error) {
	var pegawai []model.Pegawai
	err := r.db.Find(&pegawai).Error
	return pegawai, err
}
