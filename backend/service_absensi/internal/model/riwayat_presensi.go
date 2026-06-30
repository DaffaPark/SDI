package model

type RiwayatPresensi struct {
	Tanggal       string `json:"tanggal"`
	JadwalMasuk   string `json:"jadwal_masuk"`
	JamMasuk      string `json:"jam_masuk,omitempty"`
	JadwalPulang  string `json:"jadwal_pulang"`
	JamPulang     string `json:"jam_pulang,omitempty"`
	Status        string `json:"status"`
	Kategori      string `json:"kategori,omitempty"`
	IsLibur       bool   `json:"is_libur"`
	HasSchedule   bool   `json:"has_schedule"`
	HasAttendance bool   `json:"has_attendance"`
	TelatMenit    int    `json:"telat_menit"`
}
