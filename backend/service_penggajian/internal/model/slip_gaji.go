package model

type SlipGaji struct {
	IDSlipGaji       uint    `gorm:"primaryKey;column:id_slip_gaji" json:"id_slip_gaji"`
	NoRek            string  `gorm:"column:no_rek" json:"no_rek"`
	Tahun            uint    `gorm:"column:tahun" json:"tahun"`
	Bulan            uint    `gorm:"column:bulan" json:"bulan"`
	GajiPokok        float64 `gorm:"column:gaji_pokok;default:0" json:"gaji_pokok"`
	TjJabatan        float64 `gorm:"column:tj_jabatan;default:0" json:"tj_jabatan"`
	TjIstriSuami     float64 `gorm:"column:tj_istri_suami;default:0" json:"tj_istri_suami"`
	TjAnak           float64 `gorm:"column:tj_anak;default:0" json:"tj_anak"`
	Tkpp             float64 `gorm:"column:tkpp;default:0" json:"tkpp"`
	TjFungsional     float64 `gorm:"column:tj_fungsional;default:0" json:"tj_fungsional"`
	TjBeras          float64 `gorm:"column:tj_beras;default:0" json:"tj_beras"`
	KopSimpWajib     float64 `gorm:"column:kop_simp_wajib;default:0" json:"kop_simp_wajib"`
	Bank             float64 `gorm:"column:bank;default:0" json:"bank"`
	PiutangUmum      float64 `gorm:"column:piutang_umum;default:0" json:"piutang_umum"`
	BajuKain         float64 `gorm:"column:baju_kain;default:0" json:"baju_kain"`
	Obat             float64 `gorm:"column:obat;default:0" json:"obat"`
	Lab              float64 `gorm:"column:lab;default:0" json:"lab"`
	Zakat            float64 `gorm:"column:zakat;default:0" json:"zakat"`
	Absen            float64 `gorm:"column:absen;default:0" json:"absen"`
	AngsuranPinjaman float64 `gorm:"column:angsuran_pinjaman_kop;default:0" json:"angsuran_pinjaman_kop"`
	Sumbangan        float64 `gorm:"column:sumbangan;default:0" json:"sumbangan"`
	Lainnya          float64 `gorm:"column:lainnya;default:0" json:"lainnya"`
	Radiologi        float64 `gorm:"column:radiologi;default:0" json:"radiologi"`
	JhtJpBpjs        float64 `gorm:"column:jht_jp_bpjs;default:0" json:"jht_jp_bpjs"`
	LainLain         float64 `gorm:"column:lain_lain;default:0" json:"lain_lain"`
	Jht              float64 `gorm:"column:jht;default:0" json:"jht"`
	Jp               float64 `gorm:"column:jp;default:0" json:"jp"`
	Bpjs             float64 `gorm:"column:bpjs;default:0" json:"bpjs"`
}

func (SlipGaji) TableName() string {
	return "pegawai_slip_gaji"
}