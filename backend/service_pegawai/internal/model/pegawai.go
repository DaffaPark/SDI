package model

import "time"

type Pegawai struct {
	IDPegawai      uint       `gorm:"primaryKey;column:id_pegawai" json:"id_pegawai"`
	NIK            *string    `gorm:"column:nik" json:"nik"`
	NoRek          *string    `gorm:"column:no_rek" json:"no_rek"`
	NoKTP          string     `gorm:"column:no_ktp;not null" json:"no_ktp"`
	NamaLengkap    string     `gorm:"column:nama_pegawai;not null" json:"nama_pegawai"`
	TempatLahir    *string    `gorm:"column:tmp_lahir" json:"tmp_lahir"`
	TanggalLahir   *time.Time `gorm:"column:tgl_lahir" json:"tgl_lahir"`
	JenisKelamin   *int       `gorm:"column:jk" json:"jk"`
	Alamat         *string    `gorm:"column:alamat" json:"alamat"`
	Telepon        *string    `gorm:"column:telpon" json:"telpon"`
	IDGolDarah     uint       `gorm:"column:id_golongan_darah;default:5" json:"id_golongan_darah"`
	IDPendidikan   *uint      `gorm:"column:id_pendidikan" json:"id_pendidikan"`
	PendTerakhir   *string    `gorm:"column:pend_terakhir" json:"pend_terakhir"`
	IDStatusKawin  *uint      `gorm:"column:id_status_kawin" json:"id_status_kawin"`
	NamaPasangan   *string    `gorm:"column:nama_pasangan" json:"nama_pasangan"`
	JumlahAnak     uint       `gorm:"column:jml_anak;default:0" json:"jml_anak"`
	TanggalMasuk   *time.Time `gorm:"column:tmt" json:"tmt"`
	IDUnit         *uint      `gorm:"column:id_unit" json:"id_unit"`
	IDJabatan      *uint      `gorm:"column:id_jabatan" json:"id_jabatan"`
	IDBidang       *uint      `gorm:"column:id_bidang" json:"id_bidang"`
	IDDepartemen   *uint      `gorm:"column:id_departemen" json:"id_departemen"`
	IDStatusKerja  *uint      `gorm:"column:id_status_kerja" json:"id_status_kerja"`
	GajiPokok      float64    `gorm:"column:gajih_pokok;default:0" json:"gajih_pokok"`
	TanggalPensiun *time.Time `gorm:"column:pensiun" json:"pensiun"`
	Status         uint       `gorm:"column:status;default:1" json:"status"`
	StatusShift    uint       `gorm:"column:status_shift;default:0" json:"status_shift"`
	// Field otomatis, tidak perlu diisi via API
	Dibuat       time.Time `gorm:"column:dibuat;default:CURRENT_TIMESTAMP" json:"-"`
	Diubah       time.Time `gorm:"column:diubah;default:CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP" json:"-"`
	IDEncrypt    string    `gorm:"column:id_encrypt;default:md5(str)" json:"-"`
	PetugasEntry uint      `gorm:"column:petugas_entry;default:0" json:"-"`
}

func (Pegawai) TableName() string {
	return "pegawai"
}