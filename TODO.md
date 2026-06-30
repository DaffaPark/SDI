# 📝 Project TODO List - Codex AI Agent

Berikut adalah daftar perbaikan bug dan penyesuaian fitur yang harus diselesaikan. Pastikan untuk memperbarui status dari `[ ]` menjadi `[x]` setelah menyelesaikan setiap tugas.

---

## 🐛 Perbaikan Bug (Bug Fixes)

### - [x] 1. Perbaikan Searchbar Halaman Manajemen Akun (Admin)
- **Masalah:** Fitur pencarian (*searchbar*) pada halaman admin untuk manajemen akun tidak berfungsi dengan benar (tidak menyaring data atau tidak merespons input).
- **Tindakan:** - Periksa *data binding* atau query pencarian pada komponen backend halaman manajemen akun.
  - Pastikan parameter pencarian mencakup kolom yang sesuai di database (seperti nama, email, atau username).

### - [x] 2. Perbaikan Logika Absen Masuk & Sinkronisasi Timezone
- **Masalah:** Muncul pesan *"Anda belum absen masuk hari ini"* padahal user sudah melakukan absen. Selain itu, input waktu yang terbaca salah/tidak akurat.
- **Tindakan:**
  - Perbaiki logika validasi status presensi harian untuk memastikan sistem mengenali data absen yang sudah masuk hari ini.
  - Paksa (enforce) sistem untuk menangkap dan menyimpan input waktu menggunakan **Waktu Sistem dengan Timezone `Asia/Makassar` (WITA)**.
  - Pastikan query pengecekan data *`whereDate`* hari ini disesuaikan dengan konfigurasi timezone tersebut.

### - [x] 3. Perbaikan Riwayat Presensi & Informasi Cuti/Izin/Sakit
- **Masalah:** Data riwayat presensi karyawan serta informasi terkait pengajuan cuti, izin, dan sakit tidak terbaca atau tidak muncul di halaman terkait.
- **Tindakan:** - Periksa relasi database (ORM) atau endpoint API yang bertugas menarik data riwayat dan dokumen absensi.
  - Pastikan query filter berdasarkan ID karyawan aktif sudah benar dan data berhasil di-*render* ke komponen UI.

---

## ⚙️ Penyesuaian Fitur & UI/UX (Enhancements)

### - [x] 4. Mengubah Format Input Jam ke 24 Jam
- **Masalah:** Input komponen jam saat ini masih menggunakan format 12 jam (AM/PM).
- **Tindakan:** - Ubah properti/konfigurasi pada komponen *time picker* di seluruh form terkait agar menggunakan format **24 jam** (*HH:mm*).
  - Hilangkan opsi atau format AM/PM dari tampilan input.

### - [x] 5. Mengaktifkan Fitur Edit Penanggung Jawab di Halaman Profil
- **Masalah:** Kolom penanggung jawab di halaman profil saat ini tidak dapat diubah (seharusnya bisa di-edit).
- **Tindakan:** - Ubah status komponen input "Penanggung Jawab" pada form profil dari *read-only* / *disabled* menjadi dapat di-edit.
  - Tambahkan atau perbarui fungsi *update/save* pada controller/komponen profil agar perubahan penanggung jawab tersimpan dengan benar ke database.
