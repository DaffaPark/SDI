-- --------------------------------------------------------
-- Tabel Referensi
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `ref_agama` (
  `id_agama` TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_agama` VARCHAR(50) NOT NULL,
  PRIMARY KEY (`id_agama`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `ref_golongan_darah` (
  `id_golongan_darah` TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_golongan_darah` VARCHAR(10) NOT NULL,
  PRIMARY KEY (`id_golongan_darah`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `ref_pendidikan` (
  `id_pendidikan` TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_pendidikan` VARCHAR(50) NOT NULL,
  PRIMARY KEY (`id_pendidikan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `ref_status_kawin` (
  `id_status_kawin` TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_status_kawin` VARCHAR(30) NOT NULL,
  PRIMARY KEY (`id_status_kawin`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `ref_hubungan_keluarga` (
  `id_hubungan` TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_hubungan` VARCHAR(30) NOT NULL,
  PRIMARY KEY (`id_hubungan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Wilayah
CREATE TABLE IF NOT EXISTS `ref_provinsi` (
  `id_provinsi` CHAR(2) NOT NULL,
  `nama_provinsi` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id_provinsi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `ref_kabupaten` (
  `id_kabupaten` CHAR(4) NOT NULL,
  `id_provinsi` CHAR(2) NOT NULL,
  `nama_kabupaten` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id_kabupaten`),
  KEY `fk_kab_prov` (`id_provinsi`),
  CONSTRAINT `fk_kab_prov` FOREIGN KEY (`id_provinsi`) REFERENCES `ref_provinsi` (`id_provinsi`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `ref_kecamatan` (
  `id_kecamatan` CHAR(6) NOT NULL,
  `id_kabupaten` CHAR(4) NOT NULL,
  `nama_kecamatan` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id_kecamatan`),
  KEY `fk_kec_kab` (`id_kabupaten`),
  CONSTRAINT `fk_kec_kab` FOREIGN KEY (`id_kabupaten`) REFERENCES `ref_kabupaten` (`id_kabupaten`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `ref_kelurahan` (
  `id_kelurahan` CHAR(10) NOT NULL,
  `id_kecamatan` CHAR(6) NOT NULL,
  `nama_kelurahan` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id_kelurahan`),
  KEY `fk_kel_kec` (`id_kecamatan`),
  CONSTRAINT `fk_kel_kec` FOREIGN KEY (`id_kecamatan`) REFERENCES `ref_kecamatan` (`id_kecamatan`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Kategori Cuti/Izin
CREATE TABLE IF NOT EXISTS `ref_kategori_cuti` (
  `id_kategori` TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_kategori` VARCHAR(50) NOT NULL,
  `jenis` TINYINT NOT NULL COMMENT '1=Cuti, 2=Izin, 3=Sakit, 4=Skorsing',
  PRIMARY KEY (`id_kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Profesi (untuk STR/SIP)
CREATE TABLE IF NOT EXISTS `ref_profesi` (
  `id_profesi` TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_profesi` VARCHAR(50) NOT NULL,
  PRIMARY KEY (`id_profesi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Status Kerja
CREATE TABLE IF NOT EXISTS `ref_status_kerja` (
  `id_status_kerja` TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_status_kerja` VARCHAR(30) NOT NULL,
  PRIMARY KEY (`id_status_kerja`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `unit_kerja` (
  `id_unit` SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_unit` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id_unit`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `bidang` (
  `id_bidang` TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_bidang` VARCHAR(50) NOT NULL,
  PRIMARY KEY (`id_bidang`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `departemen` (
  `id_departemen` TINYINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_departemen` VARCHAR(50) NOT NULL,
  PRIMARY KEY (`id_departemen`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `jabatan` (
  `id_jabatan` SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_jabatan` VARCHAR(60) NOT NULL,
  PRIMARY KEY (`id_jabatan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `pegawai` (
  `id_pegawai` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` CHAR(36) NOT NULL DEFAULT (UUID()) COMMENT 'UUID untuk komunikasi lintas service',
  `nik` VARCHAR(20) NOT NULL COMMENT 'Nomor Induk Karyawan',
  `no_rek` VARCHAR(30) DEFAULT NULL,
  `no_ktp` VARCHAR(20) NOT NULL,
  `nama_lengkap` VARCHAR(100) NOT NULL,
  `gelar_depan` VARCHAR(20) DEFAULT NULL,
  `gelar_belakang` VARCHAR(20) DEFAULT NULL,
  `tempat_lahir` VARCHAR(50) DEFAULT NULL,
  `tanggal_lahir` DATE DEFAULT NULL,
  `jenis_kelamin` ENUM('L','P') NOT NULL,
  `alamat` TEXT,
  `id_kelurahan` CHAR(10) DEFAULT NULL,
  `id_kecamatan` CHAR(6) DEFAULT NULL,
  `id_kabupaten` CHAR(4) DEFAULT NULL,
  `id_provinsi` CHAR(2) DEFAULT NULL,
  `telepon` VARCHAR(15) DEFAULT NULL,
  `email` VARCHAR(100) DEFAULT NULL,
  `id_golongan_darah` TINYINT UNSIGNED DEFAULT NULL,
  `id_pendidikan` TINYINT UNSIGNED DEFAULT NULL,
  `pendidikan_terakhir` VARCHAR(100) DEFAULT NULL,
  `id_status_kawin` TINYINT UNSIGNED DEFAULT NULL,
  `nama_pasangan` VARCHAR(100) DEFAULT NULL,
  `jumlah_anak` TINYINT UNSIGNED DEFAULT 0,
  `tanggal_masuk` DATE DEFAULT NULL COMMENT 'TMT',
  `tanggal_pensiun` DATE DEFAULT NULL,
  `id_unit` SMALLINT UNSIGNED DEFAULT NULL,
  `id_jabatan` SMALLINT UNSIGNED DEFAULT NULL,
  `id_bidang` TINYINT UNSIGNED DEFAULT NULL,
  `id_departemen` TINYINT UNSIGNED DEFAULT NULL,
  `id_status_kerja` TINYINT UNSIGNED DEFAULT NULL,
  `gaji_pokok` DECIMAL(15,2) DEFAULT 0,
  `status_shift` TINYINT(1) DEFAULT 0 COMMENT '0=Non-Shift, 1=Shift',
  `status_aktif` TINYINT(1) NOT NULL DEFAULT 1 COMMENT '1=Aktif, 0=Tidak Aktif',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_by` INT UNSIGNED DEFAULT NULL,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id_pegawai`),
  UNIQUE KEY `uk_pegawai_uuid` (`uuid`),
  UNIQUE KEY `uk_pegawai_nik` (`nik`),
  KEY `idx_pegawai_unit` (`id_unit`),
  KEY `idx_pegawai_status` (`status_aktif`),
  CONSTRAINT `fk_pegawai_gol_darah` FOREIGN KEY (`id_golongan_darah`) REFERENCES `ref_golongan_darah` (`id_golongan_darah`),
  CONSTRAINT `fk_pegawai_pendidikan` FOREIGN KEY (`id_pendidikan`) REFERENCES `ref_pendidikan` (`id_pendidikan`),
  CONSTRAINT `fk_pegawai_status_kawin` FOREIGN KEY (`id_status_kawin`) REFERENCES `ref_status_kawin` (`id_status_kawin`),
  CONSTRAINT `fk_pegawai_unit` FOREIGN KEY (`id_unit`) REFERENCES `unit_kerja` (`id_unit`),
  CONSTRAINT `fk_pegawai_jabatan` FOREIGN KEY (`id_jabatan`) REFERENCES `jabatan` (`id_jabatan`),
  CONSTRAINT `fk_pegawai_bidang` FOREIGN KEY (`id_bidang`) REFERENCES `bidang` (`id_bidang`),
  CONSTRAINT `fk_pegawai_departemen` FOREIGN KEY (`id_departemen`) REFERENCES `departemen` (`id_departemen`),
  CONSTRAINT `fk_pegawai_status_kerja` FOREIGN KEY (`id_status_kerja`) REFERENCES `ref_status_kerja` (`id_status_kerja`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `pegawai_legalitas` (
  `id_legalitas` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_pegawai` INT UNSIGNED NOT NULL,
  `jenis_legalitas` ENUM('STR','SIP','SIK','SIPA') NOT NULL,
  `id_profesi` TINYINT UNSIGNED DEFAULT NULL,
  `nomor_legalitas` VARCHAR(100) NOT NULL,
  `nama_pemilik` VARCHAR(100) NOT NULL,
  `no_ktp` VARCHAR(20) NOT NULL,
  `tanggal_terbit` DATE DEFAULT NULL,
  `tanggal_berakhir` DATE NOT NULL,
  `file_path` VARCHAR(255) DEFAULT NULL,
  `is_active` TINYINT(1) DEFAULT 1,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` INT UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id_legalitas`),
  KEY `idx_legalitas_pegawai` (`id_pegawai`),
  KEY `idx_legalitas_expire` (`tanggal_berakhir`),
  CONSTRAINT `fk_legalitas_pegawai` FOREIGN KEY (`id_pegawai`) REFERENCES `pegawai` (`id_pegawai`) ON DELETE CASCADE,
  CONSTRAINT `fk_legalitas_profesi` FOREIGN KEY (`id_profesi`) REFERENCES `ref_profesi` (`id_profesi`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `pegawai_dokumen` (
  `id_dokumen` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_pegawai` INT UNSIGNED NOT NULL,
  `jenis_dokumen` ENUM('KTP','KK','IJAZAH','SERTIFIKAT','LAINNYA') NOT NULL,
  `nama_file` VARCHAR(255) NOT NULL,
  `path_file` VARCHAR(500) NOT NULL,
  `keterangan` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_dokumen`),
  KEY `idx_dokumen_pegawai` (`id_pegawai`),
  CONSTRAINT `fk_dokumen_pegawai` FOREIGN KEY (`id_pegawai`) REFERENCES `pegawai` (`id_pegawai`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `shift` (
  `id_shift` SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `kode_shift` VARCHAR(10) NOT NULL,
  `nama_shift` VARCHAR(50) NOT NULL,
  `jam_masuk` TIME NOT NULL,
  `jam_pulang` TIME NOT NULL,
  `beban_jam` TINYINT UNSIGNED DEFAULT 0,
  `is_lintas_hari` TINYINT(1) DEFAULT 0 COMMENT 'Shift melewati tengah malam',
  `is_libur` TINYINT(1) DEFAULT 0 COMMENT 'Khusus untuk shift X (OFF)',
  PRIMARY KEY (`id_shift`),
  UNIQUE KEY `uk_shift_kode` (`kode_shift`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `pegawai_jadwal` (
  `id_jadwal` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_pegawai` INT UNSIGNED NOT NULL,
  `id_shift` SMALLINT UNSIGNED NOT NULL,
  `tanggal` DATE NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_jadwal`, `tanggal`),  -- untuk partisi nanti
  UNIQUE KEY `uk_jadwal_pegawai_tgl` (`id_pegawai`, `tanggal`),
  KEY `idx_jadwal_tanggal` (`tanggal`),
  CONSTRAINT `fk_jadwal_pegawai` FOREIGN KEY (`id_pegawai`) REFERENCES `pegawai` (`id_pegawai`) ON DELETE CASCADE,
  CONSTRAINT `fk_jadwal_shift` FOREIGN KEY (`id_shift`) REFERENCES `shift` (`id_shift`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
/*!50100 PARTITION BY RANGE (YEAR(tanggal))
( PARTITION p2022 VALUES LESS THAN (2023),
  PARTITION p2023 VALUES LESS THAN (2024),
  PARTITION p2024 VALUES LESS THAN (2025),
  PARTITION p2025 VALUES LESS THAN (2026),
  PARTITION p_future VALUES LESS THAN MAXVALUE
) */;

CREATE TABLE IF NOT EXISTS `pegawai_absensi` (
  `id_absensi` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_pegawai` INT UNSIGNED NOT NULL,
  `tanggal` DATE NOT NULL,
  `jam_masuk` TIME DEFAULT NULL,
  `latitude_masuk` DECIMAL(10,8) DEFAULT NULL,
  `longitude_masuk` DECIMAL(11,8) DEFAULT NULL,
  `jarak_masuk_meter` INT UNSIGNED DEFAULT NULL COMMENT 'Jarak dari titik RS',
  `jam_pulang` TIME DEFAULT NULL,
  `latitude_pulang` DECIMAL(10,8) DEFAULT NULL,
  `longitude_pulang` DECIMAL(11,8) DEFAULT NULL,
  `jarak_pulang_meter` INT UNSIGNED DEFAULT NULL,
  `sumber` TINYINT DEFAULT 1 COMMENT '1=GPS App, 2=Manual SDI, 3=Fingerprint',
  `edited_by` INT UNSIGNED DEFAULT NULL,
  `alasan_edit` TEXT,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_absensi`, `tanggal`),
  UNIQUE KEY `uk_absensi_pegawai_tgl` (`id_pegawai`, `tanggal`),
  KEY `idx_absensi_tanggal` (`tanggal`),
  CONSTRAINT `fk_absensi_pegawai` FOREIGN KEY (`id_pegawai`) REFERENCES `pegawai` (`id_pegawai`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
/*!50100 PARTITION BY RANGE (YEAR(tanggal)) ... */;

CREATE TABLE IF NOT EXISTS `pengajuan_cuti` (
  `id_pengajuan` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` CHAR(36) NOT NULL DEFAULT (UUID()),
  `id_pegawai` INT UNSIGNED NOT NULL,
  `jenis` ENUM('CUTI','IZIN','SAKIT','SKORSING') NOT NULL,
  `id_kategori` TINYINT UNSIGNED DEFAULT NULL,
  `tanggal_mulai` DATE NOT NULL,
  `tanggal_selesai` DATE NOT NULL,
  `total_hari` SMALLINT UNSIGNED NOT NULL,
  `keterangan` TEXT,
  `status` ENUM('PENDING','DISETUJUI','DITOLAK','DIBATALKAN') DEFAULT 'PENDING',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `created_by` INT UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id_pengajuan`),
  UNIQUE KEY `uk_pengajuan_uuid` (`uuid`),
  KEY `idx_pengajuan_pegawai` (`id_pegawai`),
  CONSTRAINT `fk_pengajuan_pegawai` FOREIGN KEY (`id_pegawai`) REFERENCES `pegawai` (`id_pegawai`),
  CONSTRAINT `fk_pengajuan_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `ref_kategori_cuti` (`id_kategori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Approval Steps yang Fleksibel
CREATE TABLE IF NOT EXISTS `pengajuan_cuti_approval` (
  `id_approval` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_pengajuan` INT UNSIGNED NOT NULL,
  `urutan` TINYINT UNSIGNED NOT NULL,
  `peran_approver` VARCHAR(50) NOT NULL COMMENT 'ka_unit, kabag, kasubag, dll',
  `id_approver` INT UNSIGNED DEFAULT NULL COMMENT 'id_pegawai yang menyetujui',
  `keputusan` ENUM('DISETUJUI','DITOLAK','PENDING') DEFAULT 'PENDING',
  `tanggal_keputusan` DATETIME DEFAULT NULL,
  `catatan` TEXT,
  PRIMARY KEY (`id_approval`),
  KEY `idx_approval_pengajuan` (`id_pengajuan`),
  CONSTRAINT `fk_approval_pengajuan` FOREIGN KEY (`id_pengajuan`) REFERENCES `pengajuan_cuti` (`id_pengajuan`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Saldo Cuti Tahunan
CREATE TABLE IF NOT EXISTS `saldo_cuti` (
  `id_saldo` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_pegawai` INT UNSIGNED NOT NULL,
  `tahun` SMALLINT UNSIGNED NOT NULL,
  `total_hari` SMALLINT UNSIGNED NOT NULL DEFAULT 12,
  `digunakan` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_saldo`),
  UNIQUE KEY `uk_saldo_pegawai_tahun` (`id_pegawai`, `tahun`),
  CONSTRAINT `fk_saldo_pegawai` FOREIGN KEY (`id_pegawai`) REFERENCES `pegawai` (`id_pegawai`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `pegawai_kompensasi` (
  `id_kompensasi` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_pegawai` INT UNSIGNED NOT NULL,
  `tahun` SMALLINT UNSIGNED NOT NULL,
  `bulan` TINYINT UNSIGNED NOT NULL,
  `jenis_kompensasi` ENUM('REMUNERASI','SNACK','LEMBUR','THR','JASA_LANGSUNG','JASA_PELAYANAN','JASA_LAIN') NOT NULL,
  `jumlah` DECIMAL(15,2) NOT NULL DEFAULT 0,
  `keterangan` TEXT,
  `uploaded_by` INT UNSIGNED DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_kompensasi`),
  UNIQUE KEY `uk_kompensasi_pegawai_periode` (`id_pegawai`, `tahun`, `bulan`, `jenis_kompensasi`),
  CONSTRAINT `fk_kompensasi_pegawai` FOREIGN KEY (`id_pegawai`) REFERENCES `pegawai` (`id_pegawai`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `pegawai_slip_gaji` (
  `id_slip` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_pegawai` INT UNSIGNED NOT NULL,
  `tahun` SMALLINT UNSIGNED NOT NULL,
  `bulan` TINYINT UNSIGNED NOT NULL,
  -- Pendapatan
  `gaji_pokok` DECIMAL(15,2) DEFAULT 0,
  `tunjangan_jabatan` DECIMAL(15,2) DEFAULT 0,
  `tunjangan_pasangan` DECIMAL(15,2) DEFAULT 0,
  `tunjangan_anak` DECIMAL(15,2) DEFAULT 0,
  `tunjangan_beras` DECIMAL(15,2) DEFAULT 0,
  `tunjangan_fungsional` DECIMAL(15,2) DEFAULT 0,
  `tkpp` DECIMAL(15,2) DEFAULT 0,
  -- Potongan
  `pot_koperasi_simpanan` DECIMAL(15,2) DEFAULT 0,
  `pot_koperasi_pinjaman` DECIMAL(15,2) DEFAULT 0,
  `pot_bank` DECIMAL(15,2) DEFAULT 0,
  `pot_piutang` DECIMAL(15,2) DEFAULT 0,
  `pot_baju_dinas` DECIMAL(15,2) DEFAULT 0,
  `pot_obat` DECIMAL(15,2) DEFAULT 0,
  `pot_lab` DECIMAL(15,2) DEFAULT 0,
  `pot_radiologi` DECIMAL(15,2) DEFAULT 0,
  `pot_infaq` DECIMAL(15,2) DEFAULT 0,
  `pot_absen` DECIMAL(15,2) DEFAULT 0,
  `pot_bpjs` DECIMAL(15,2) DEFAULT 0,
  `pot_sumbangan` DECIMAL(15,2) DEFAULT 0,
  `pot_lainnya` DECIMAL(15,2) DEFAULT 0,
  `pot_tambahan` DECIMAL(15,2) DEFAULT 0,
  -- Hasil Kalkulasi
  `total_pendapatan` DECIMAL(15,2) GENERATED ALWAYS AS (gaji_pokok + tunjangan_jabatan + tunjangan_pasangan + tunjangan_anak + tunjangan_beras + tunjangan_fungsional + tkpp) STORED,
  `total_potongan` DECIMAL(15,2) GENERATED ALWAYS AS (pot_koperasi_simpanan + pot_koperasi_pinjaman + pot_bank + pot_piutang + pot_baju_dinas + pot_obat + pot_lab + pot_radiologi + pot_infaq + pot_absen + pot_bpjs + pot_sumbangan + pot_lainnya + pot_tambahan) STORED,
  `gaji_bersih` DECIMAL(15,2) GENERATED ALWAYS AS (total_pendapatan - total_potongan) STORED,
  `hash_verifikasi` VARCHAR(64) DEFAULT NULL COMMENT 'Untuk QR Code',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_slip`),
  UNIQUE KEY `uk_slip_pegawai_periode` (`id_pegawai`, `tahun`, `bulan`),
  CONSTRAINT `fk_slip_pegawai` FOREIGN KEY (`id_pegawai`) REFERENCES `pegawai` (`id_pegawai`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;