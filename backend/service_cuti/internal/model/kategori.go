package model

type KategoriCuti struct {
	IDKategori uint   `gorm:"primaryKey;column:id_kategori" json:"id_kategori"`
	Nama       string `gorm:"column:nama_kategori" json:"nama"`
	Jenis      uint   `gorm:"column:jenis" json:"jenis"` // 1=Cuti, 2=Izin, 3=Sakit, 4=Skorsing
}

func (KategoriCuti) TableName() string {
	return "kol_kategori_cuti_izin"
}