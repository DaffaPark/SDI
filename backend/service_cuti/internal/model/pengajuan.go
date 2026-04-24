package model

import "time"

type PengajuanCuti struct {
	IDPengajuan     uint      `gorm:"primaryKey;column:id_pengambilan_cuti" json:"id_pengajuan"`
	KodeEnc         string    `gorm:"column:kode_enc" json:"kode_enc"`
	IDPegawai       uint      `gorm:"column:id_pegawai" json:"id_pegawai"`
	TanggalCuti     time.Time `gorm:"column:tgl_cuti" json:"tanggal"`
	Tahun           uint      `gorm:"column:tahun" json:"tahun"`
	Jenis           uint      `gorm:"column:jenis" json:"jenis"`
	IDKategori      uint      `gorm:"column:id_kategori" json:"id_kategori"`

	// Legacy approval fields (tidak digunakan tapi harus diisi)
	KaUnit            uint      `gorm:"column:ka_unit;default:0"`
	KonfKaUnit        uint      `gorm:"column:konf_ka_unit;default:0"`
	KonfKaunitTgl     time.Time `gorm:"column:konf_kaunit_tgl;default:'0000-00-00'"`
	KabagKabid        uint      `gorm:"column:kabag_kabid;default:0"`
	KonfKabagKabid    uint      `gorm:"column:konf_kabag_kabid;default:0"`
	KonfKabagKabidTgl time.Time `gorm:"column:konf_kabag_kabid_tgl;default:'0000-00-00'"`
	KasubagKasie      uint      `gorm:"column:kasubag_kasie;default:0"`
	KonfKasubagKasie  uint      `gorm:"column:konf_kasubag_kasie;default:0"`
	KonfKasubagKasieTgl time.Time `gorm:"column:konf_kasubag_kasie_tgl;default:'0000-00-00'"`

	StatusPengajuan uint      `gorm:"column:status_pengambilan;default:1" json:"status"`
	KodeShiftAwal   *string   `gorm:"column:kode_shift_awal" json:"kode_shift_awal"`
	Keterangan      string    `gorm:"column:keterangan;default:'-'" json:"keterangan"`
	Dibuat          time.Time `gorm:"column:dibuat" json:"dibuat"`

	Kategori *KategoriCuti `gorm:"foreignKey:IDKategori;references:IDKategori" json:"kategori,omitempty"`
}

func (PengajuanCuti) TableName() string {
	return "pegawai_pengambilan_cuti"
}