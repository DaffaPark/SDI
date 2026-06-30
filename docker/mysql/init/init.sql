-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.46 - MySQL Community Server - GPL
-- Server OS:                    Linux
-- HeidiSQL Version:             12.18.0.7304
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */
;
/*!40101 SET NAMES utf8 */
;
/*!50503 SET NAMES utf8mb4 */
;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */
;
/*!40103 SET TIME_ZONE='+00:00' */
;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */
;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */
;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */
;

-- Dumping structure for table sdi.cache
CREATE TABLE IF NOT EXISTS `cache` (
    `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `value` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `expiration` bigint NOT NULL,
    PRIMARY KEY (`key`),
    KEY `cache_expiration_index` (`expiration`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (
    `key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `owner` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `expiration` bigint NOT NULL,
    PRIMARY KEY (`key`),
    KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.diklat_sertifikat_acara
CREATE TABLE IF NOT EXISTS `diklat_sertifikat_acara` (
    `id_sertifikat_acara` int NOT NULL AUTO_INCREMENT,
    `kode_enc_sertifikat` char(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '0',
    `nomor_sertifikat` char(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '0',
    `tgl_sertifikat` date NOT NULL,
    `jenis_partisipan` tinyint NOT NULL DEFAULT '0',
    `nama_kegiatan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
    `partisipan` mediumint NOT NULL DEFAULT '0',
    `dibuat` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `diubah` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `petugas_entry` mediumint NOT NULL DEFAULT '0',
    PRIMARY KEY (`id_sertifikat_acara`),
    KEY `id_pegawai` (`partisipan`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 10 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = 'jenis partisipan : 1. Peserta 2. panitia';

-- Data exporting was unselected.

-- Dumping structure for table sdi.diklat_sertifikat_magang
CREATE TABLE IF NOT EXISTS `diklat_sertifikat_magang` (
    `id_sertifikat_magang` int NOT NULL AUTO_INCREMENT,
    `kode_enc_sertifikat` char(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '0',
    `nomor_sertifikat` char(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '0',
    `tgl_sertifikat` date NOT NULL,
    `jenis_asal` tinyint(1) NOT NULL DEFAULT '0',
    `nama_peserta` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
    `nim_nis` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
    `studi` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
    `asal_pendidikan` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
    `tgl_mulai` date NOT NULL,
    `tgl_berakhir` date NOT NULL,
    `kegiatan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
    `dibuat` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `diubah` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `petugas_entry` mediumint NOT NULL DEFAULT '0',
    PRIMARY KEY (`id_sertifikat_magang`),
    KEY `petugas_entry` (`petugas_entry`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = DYNAMIC COMMENT = 'jenis asal: 1. Sekolah 2. Kampus';

-- Data exporting was unselected.

-- Dumping structure for table sdi.dokumen
CREATE TABLE IF NOT EXISTS `dokumen` (
    `id_dokumen` int NOT NULL AUTO_INCREMENT,
    `tgl_upload` date NOT NULL,
    `jenis_dokumen` char(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `nama_dokumen` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `deskripsi` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `dibuat` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_dokumen`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 45 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.dokumen_pks_asper
CREATE TABLE IF NOT EXISTS `dokumen_pks_asper` (
    `id_dokumen_pks` int NOT NULL AUTO_INCREMENT,
    `id_asuransi` tinyint NOT NULL DEFAULT '0',
    `tgl_start` date NOT NULL,
    `tgl_end` date NOT NULL,
    `nama_dokumen` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `deskripsi` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `dibuat` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_dokumen_pks`) USING BTREE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = DYNAMIC;

-- Data exporting was unselected.

-- Dumping structure for table sdi.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
    `id` bigint unsigned NOT NULL AUTO_INCREMENT,
    `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.it_catatan_rapat
CREATE TABLE IF NOT EXISTS `it_catatan_rapat` (
    `id_rapat` int NOT NULL AUTO_INCREMENT,
    `judul_rapat` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
    `tanggal_rapat` date DEFAULT NULL,
    `pembahasan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
    `foto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
    PRIMARY KEY (`id_rapat`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.it_daftar_hadir_rapat
CREATE TABLE IF NOT EXISTS `it_daftar_hadir_rapat` (
    `id_daftar_hadir` int NOT NULL AUTO_INCREMENT,
    `tgl_rapat` date NOT NULL,
    `pembahasan` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '0',
    `notulen` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
    PRIMARY KEY (`id_daftar_hadir`)
) ENGINE = InnoDB AUTO_INCREMENT = 11 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.it_halaman
CREATE TABLE IF NOT EXISTS `it_halaman` (
    `id_halaman` int NOT NULL AUTO_INCREMENT,
    `kode_aplikasi` char(8) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
    `nama_halaman` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
    `update_commite` datetime NOT NULL,
    `user` mediumint NOT NULL DEFAULT '0',
    PRIMARY KEY (`id_halaman`),
    KEY `kode_aplikasi` (`kode_aplikasi`)
) ENGINE = InnoDB AUTO_INCREMENT = 32 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.it_halaman_commite
CREATE TABLE IF NOT EXISTS `it_halaman_commite` (
    `id_commite` int NOT NULL AUTO_INCREMENT,
    `id_halaman` int NOT NULL,
    `tgl` date NOT NULL,
    `jam` time NOT NULL,
    `user` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
    `deskripsi` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
    PRIMARY KEY (`id_commite`),
    KEY `id_halaman` (`id_halaman`)
) ENGINE = InnoDB AUTO_INCREMENT = 4 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.it_kegiatan
CREATE TABLE IF NOT EXISTS `it_kegiatan` (
    `id_kegiatan` char(8) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
    `nama_kegiatan` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '-',
    `waktu_kegiatan` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `id_staf` mediumint NOT NULL DEFAULT '0',
    `slide_aktif` tinyint NOT NULL DEFAULT '1',
    PRIMARY KEY (`id_kegiatan`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.it_pengajuan_reset_password
CREATE TABLE IF NOT EXISTS `it_pengajuan_reset_password` (
    `id_pengajuan_reset_password` int NOT NULL AUTO_INCREMENT,
    `pemohon` mediumint NOT NULL,
    `waktu_pengajuan` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `aplikasi` tinyint NOT NULL DEFAULT '0',
    `username` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
    `password_baru` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
    `penanggung_jawab` mediumint NOT NULL DEFAULT '0',
    `alasan` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
    PRIMARY KEY (`id_pengajuan_reset_password`),
    KEY `id_pegawai` (`pemohon`) USING BTREE
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = '1. SIMRS\r\n2. PENDAFTARAN ONLINE\r\n3. AKREDITASI';

-- Data exporting was unselected.

-- Dumping structure for table sdi.it_progres
CREATE TABLE IF NOT EXISTS `it_progres` (
    `kode_progres` char(8) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
    `kode_aplikasi` char(8) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '0',
    `tgl_mulai` date NOT NULL,
    `tgl_selesai` date NOT NULL,
    `durasi` tinyint NOT NULL DEFAULT '0',
    `programer` mediumint NOT NULL DEFAULT '0',
    `kategori` tinyint NOT NULL DEFAULT '0',
    `id_progres_status` tinyint NOT NULL DEFAULT '0',
    PRIMARY KEY (`kode_progres`),
    KEY `id_progres_status` (`id_progres_status`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = '1. pembuatan aplikasi\r\n2. pengembangan';

-- Data exporting was unselected.

-- Dumping structure for table sdi.it_progres_status
CREATE TABLE IF NOT EXISTS `it_progres_status` (
    `id_progres_status` int NOT NULL AUTO_INCREMENT,
    `nama_progres_status` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
    `presentase` tinyint DEFAULT NULL,
    PRIMARY KEY (`id_progres_status`)
) ENGINE = InnoDB AUTO_INCREMENT = 8 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.job_batches
CREATE TABLE IF NOT EXISTS `job_batches` (
    `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `total_jobs` int NOT NULL,
    `pending_jobs` int NOT NULL,
    `failed_jobs` int NOT NULL,
    `failed_job_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
    `cancelled_at` int DEFAULT NULL,
    `created_at` int NOT NULL,
    `finished_at` int DEFAULT NULL,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.jobs
CREATE TABLE IF NOT EXISTS `jobs` (
    `id` bigint unsigned NOT NULL AUTO_INCREMENT,
    `queue` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `attempts` smallint unsigned NOT NULL,
    `reserved_at` int unsigned DEFAULT NULL,
    `available_at` int unsigned NOT NULL,
    `created_at` int unsigned NOT NULL,
    PRIMARY KEY (`id`),
    KEY `jobs_queue_index` (`queue`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.kol_agama
CREATE TABLE IF NOT EXISTS `kol_agama` (
    `id_agama` tinyint unsigned NOT NULL AUTO_INCREMENT,
    `nama_agama` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    PRIMARY KEY (`id_agama`)
) ENGINE = InnoDB AUTO_INCREMENT = 7 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.kol_asuransi
CREATE TABLE IF NOT EXISTS `kol_asuransi` (
    `id_asuransi` tinyint unsigned NOT NULL AUTO_INCREMENT,
    `nama_asuransi` char(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    PRIMARY KEY (`id_asuransi`)
) ENGINE = InnoDB AUTO_INCREMENT = 77 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.kol_cara_bayar
CREATE TABLE IF NOT EXISTS `kol_cara_bayar` (
    `id_cara_bayar` tinyint unsigned NOT NULL AUTO_INCREMENT,
    `nama_cara_bayar` char(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `status` tinyint(1) NOT NULL,
    PRIMARY KEY (`id_cara_bayar`)
) ENGINE = InnoDB AUTO_INCREMENT = 7 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.kol_golongan_darah
CREATE TABLE IF NOT EXISTS `kol_golongan_darah` (
    `id_golongan_darah` tinyint unsigned NOT NULL AUTO_INCREMENT,
    `nama_golongan_darah` char(9) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    PRIMARY KEY (`id_golongan_darah`)
) ENGINE = InnoDB AUTO_INCREMENT = 6 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.kol_hubungan_keluarga
CREATE TABLE IF NOT EXISTS `kol_hubungan_keluarga` (
    `id_hubungan_keluarga` tinyint NOT NULL AUTO_INCREMENT,
    `nama_hubungan` char(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    PRIMARY KEY (`id_hubungan_keluarga`)
) ENGINE = InnoDB AUTO_INCREMENT = 16 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.kol_kabupaten
CREATE TABLE IF NOT EXISTS `kol_kabupaten` (
    `id_kab` char(4) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `id_prov` char(2) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `nama_kab` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `id_jenis` int NOT NULL,
    PRIMARY KEY (`id_kab`),
    KEY `id_prov` (`id_prov`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.kol_kategori_cuti_izin
CREATE TABLE IF NOT EXISTS `kol_kategori_cuti_izin` (
    `id_kategori` tinyint(1) NOT NULL AUTO_INCREMENT,
    `nama_kategori` char(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `jenis` tinyint NOT NULL DEFAULT '0',
    PRIMARY KEY (`id_kategori`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 16 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = DYNAMIC;

-- Data exporting was unselected.

-- Dumping structure for table sdi.kol_kecamatan
CREATE TABLE IF NOT EXISTS `kol_kecamatan` (
    `id_kec` char(6) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `id_kab` char(4) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `nama_kec` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    PRIMARY KEY (`id_kec`),
    KEY `id_kab` (`id_kab`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.kol_kelurahan
CREATE TABLE IF NOT EXISTS `kol_kelurahan` (
    `id_kel` char(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `id_kec` char(6) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `nama_kel` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `id_jenis` int NOT NULL,
    PRIMARY KEY (`id_kel`),
    KEY `id_kec` (`id_kec`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.kol_pbf
CREATE TABLE IF NOT EXISTS `kol_pbf` (
    `kode_pbf` char(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
    `nama_pbf` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    PRIMARY KEY (`kode_pbf`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.kol_pendidikan
CREATE TABLE IF NOT EXISTS `kol_pendidikan` (
    `id_pendidikan` tinyint unsigned NOT NULL,
    `nama_pendidikan` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    PRIMARY KEY (`id_pendidikan`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.kol_provinsi
CREATE TABLE IF NOT EXISTS `kol_provinsi` (
    `id_prov` char(2) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `nama_prov` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    PRIMARY KEY (`id_prov`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.kol_status_kawin
CREATE TABLE IF NOT EXISTS `kol_status_kawin` (
    `id_status_kawin` tinyint unsigned NOT NULL AUTO_INCREMENT,
    `nama_status_kawin` char(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    PRIMARY KEY (`id_status_kawin`)
) ENGINE = InnoDB AUTO_INCREMENT = 8 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
    `id` int unsigned NOT NULL AUTO_INCREMENT,
    `migration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `batch` int NOT NULL,
    PRIMARY KEY (`id`)
) ENGINE = InnoDB AUTO_INCREMENT = 6 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.mirm_surat_ket_kematian
CREATE TABLE IF NOT EXISTS `mirm_surat_ket_kematian` (
    `id_surat_ket_kematian` int NOT NULL AUTO_INCREMENT,
    `kode_surat` char(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
    `nomor_surat` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
    `tgl_surat` date NOT NULL,
    `nama_pasien` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
    `rm` char(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
    `tgl_lahir` date NOT NULL,
    `tmp_lahir` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
    `kelamin` tinyint(1) NOT NULL DEFAULT '0',
    `pekerjaan` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '0',
    `tgl_masuk` date NOT NULL,
    `jam_masuk` time NOT NULL DEFAULT '00:00:00',
    `tgl_kematian` date NOT NULL,
    `jam_kematian` time NOT NULL DEFAULT '00:00:00',
    `alamat` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '0',
    `permintaan_data_medis` tinyint NOT NULL DEFAULT '0',
    `nama_pj` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
    `tgl_lahir_pj` date NOT NULL,
    `alamat_pj` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
    `telpon_pj` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
    `keperluan` tinyint NOT NULL DEFAULT '0',
    `keperluan_lain` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
    `id_hub_kel` tinyint NOT NULL DEFAULT '0',
    `ttd` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
    `id_pegawai` mediumint NOT NULL DEFAULT '0',
    PRIMARY KEY (`id_surat_ket_kematian`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 794 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = DYNAMIC COMMENT = 'ttd 1 : direktur\r\n      2 : wadir';

-- Data exporting was unselected.

-- Dumping structure for table sdi.mirm_surat_ket_lahir
CREATE TABLE IF NOT EXISTS `mirm_surat_ket_lahir` (
    `id_surat_ket_lahir` int NOT NULL AUTO_INCREMENT,
    `kode_surat` char(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
    `nomor_surat` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
    `tgl_surat` date NOT NULL,
    `nama_bayi` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
    `rm` char(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
    `cara_lahir` tinyint(1) NOT NULL DEFAULT '0',
    `berat` smallint NOT NULL DEFAULT '0',
    `panjang` float(12, 2) NOT NULL DEFAULT '0.00',
    `jam` time NOT NULL DEFAULT '00:00:00',
    `kelamin` tinyint(1) NOT NULL DEFAULT '0',
    `nama_ayah` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '0',
    `nama_ibu` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '0',
    `alamat` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '0',
    `id_kel` char(10) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
    `id_kec` char(6) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
    `id_kab` char(4) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
    `id_prov` char(2) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
    `id_dokter` smallint NOT NULL DEFAULT '0',
    `id_pegawai` mediumint NOT NULL DEFAULT '0',
    PRIMARY KEY (`id_surat_ket_lahir`)
) ENGINE = InnoDB AUTO_INCREMENT = 4410 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.mirm_surat_ket_menunggu
CREATE TABLE IF NOT EXISTS `mirm_surat_ket_menunggu` (
    `id_surat_ket_menunggu` int NOT NULL AUTO_INCREMENT,
    `kode_surat` char(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
    `nomor_surat` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
    `tgl_surat` date NOT NULL,
    `nama_pasien` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
    `rm` char(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
    `umur_pasien` tinyint NOT NULL DEFAULT '0',
    `kelamin` tinyint(1) NOT NULL DEFAULT '0',
    `pekerjaan` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '0',
    `alamat` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '0',
    `kamar_dirawat` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
    `tgl_mulai` date NOT NULL,
    `tgl_akhir` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
    `nama_penunggu` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '0',
    `umur` tinyint NOT NULL DEFAULT '0',
    `pekerjaan_penunggu` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '0',
    `id_pegawai` mediumint NOT NULL DEFAULT '0',
    PRIMARY KEY (`id_surat_ket_menunggu`)
) ENGINE = InnoDB AUTO_INCREMENT = 704 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = DYNAMIC;

-- Data exporting was unselected.

-- Dumping structure for table sdi.mirm_surat_ket_opname
CREATE TABLE IF NOT EXISTS `mirm_surat_ket_opname` (
    `id_surat_ket_opname` int NOT NULL AUTO_INCREMENT,
    `kode_surat` char(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
    `nomor_surat` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
    `tgl_surat` date NOT NULL,
    `nama_pasien` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
    `rm` char(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
    `umur` tinyint NOT NULL DEFAULT '0',
    `kelamin` tinyint(1) NOT NULL DEFAULT '0',
    `pekerjaan` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '0',
    `alamat` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '0',
    `tgl_mulai` date NOT NULL,
    `tgl_akhir` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
    `kamar_dirawat` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
    `perlu_dx` tinyint NOT NULL DEFAULT '0',
    `dx` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
    `id_pegawai` mediumint NOT NULL DEFAULT '0',
    PRIMARY KEY (`id_surat_ket_opname`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 2694 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci ROW_FORMAT = DYNAMIC;

-- Data exporting was unselected.

-- Dumping structure for table sdi.mutu_anggota
CREATE TABLE IF NOT EXISTS `mutu_anggota` (
    `id_anggota` int NOT NULL AUTO_INCREMENT,
    `id_pegawai` mediumint DEFAULT NULL,
    `jabatan` tinyint DEFAULT NULL,
    `no_hp` char(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '0',
    `dibuat` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `diubah` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_anggota`),
    KEY `id_pegawai` (`id_pegawai`)
) ENGINE = InnoDB AUTO_INCREMENT = 12 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.mutu_anggota_jabatan
CREATE TABLE IF NOT EXISTS `mutu_anggota_jabatan` (
    `id_jabatan` tinyint NOT NULL AUTO_INCREMENT,
    `nama_jabatan` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
    PRIMARY KEY (`id_jabatan`)
) ENGINE = InnoDB AUTO_INCREMENT = 16 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.mutu_pengaduan_karyawan
CREATE TABLE IF NOT EXISTS `mutu_pengaduan_karyawan` (
    `id_pengaduan_karyawan` int NOT NULL AUTO_INCREMENT,
    `enkripsi` char(27) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT '',
    `nomor` char(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT '',
    `id_pegawai` mediumint NOT NULL DEFAULT '0',
    `no_hp` char(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '0',
    `samarkan_nama` tinyint NOT NULL DEFAULT '0',
    `tgl_kejadian` date NOT NULL,
    `jam_kejadian` time NOT NULL,
    `tempat_kejadian` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
    `kronologi_kejadian` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
    `admin` mediumint DEFAULT '0',
    `tanggapan_admin` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
    `responden` mediumint DEFAULT '0',
    `dokumen_tindak_lanjut` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
    `tanggapan_pj` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
    `id_status_pengaduan` tinyint DEFAULT '1',
    `dibuat` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_pengaduan_karyawan`),
    UNIQUE KEY `nomor` (`nomor`),
    KEY `id_pegawai` (`id_pegawai`),
    KEY `id_status_pengaduan` (`id_status_pengaduan`)
) ENGINE = InnoDB AUTO_INCREMENT = 4 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.mutu_pengaduan_notifikasi
CREATE TABLE IF NOT EXISTS `mutu_pengaduan_notifikasi` (
    `id_pengaduan_notifikasi` int NOT NULL AUTO_INCREMENT,
    `no_encrypt` char(27) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
    `pesan` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
    `user` int NOT NULL,
    `read` tinyint NOT NULL,
    `tipe` tinyint NOT NULL DEFAULT '1',
    `dibuat` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_pengaduan_notifikasi`),
    KEY `user` (`user`)
) ENGINE = InnoDB AUTO_INCREMENT = 16 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = '1. pelapor\r\n2. penerima';

-- Data exporting was unselected.

-- Dumping structure for table sdi.mutu_status_pengaduan
CREATE TABLE IF NOT EXISTS `mutu_status_pengaduan` (
    `id_status_pengaduan` tinyint NOT NULL AUTO_INCREMENT,
    `ket_status_pengaduan` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
    PRIMARY KEY (`id_status_pengaduan`)
) ENGINE = InnoDB AUTO_INCREMENT = 8 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
    `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `token` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `created_at` timestamp NULL DEFAULT NULL,
    PRIMARY KEY (`email`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.pegawai
CREATE TABLE IF NOT EXISTS `pegawai` (
    `id_pegawai` int unsigned NOT NULL AUTO_INCREMENT,
    `nik` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `no_rek` char(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `no_ktp` char(17) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `nama_pegawai` char(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `tmp_lahir` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `tgl_lahir` date DEFAULT NULL,
    `jk` tinyint DEFAULT NULL,
    `alamat` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `telpon` char(13) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
    `id_golongan_darah` tinyint unsigned NOT NULL DEFAULT '5',
    `id_pendidikan` tinyint DEFAULT NULL,
    `pend_terakhir` varchar(43) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `id_status_kawin` tinyint DEFAULT NULL,
    `nama_pasangan` varchar(22) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `jml_anak` tinyint NOT NULL DEFAULT '0',
    `tmt` date DEFAULT NULL,
    `pj` int unsigned DEFAULT NULL,
    `id_unit` tinyint DEFAULT NULL,
    `id_jabatan` tinyint DEFAULT NULL,
    `id_bidang` tinyint DEFAULT NULL,
    `id_departemen` tinyint DEFAULT NULL,
    `id_status_kerja` tinyint unsigned DEFAULT NULL,
    `gajih_pokok` decimal(15, 2) DEFAULT '0.00',
    `pensiun` date DEFAULT NULL,
    `dibuat` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `diubah` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `status` tinyint(1) NOT NULL DEFAULT '1',
    `status_shift` int NOT NULL DEFAULT '0',
    `id_encrypt` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'md5(str)',
    `petugas_entry` smallint NOT NULL DEFAULT '0',
    PRIMARY KEY (`id_pegawai`),
    KEY `id_golongan_darah` (`id_golongan_darah`),
    KEY `id_pendidikan` (`id_pendidikan`),
    KEY `nik` (`nik`),
    KEY `pj` (`pj`),
    KEY `id_unit_id_jabatan_id_bidang_id_departemen_id_status_kerja` (
        `id_unit`,
        `id_jabatan`,
        `id_bidang`,
        `id_departemen`,
        `id_status_kerja`
    ),
    KEY `pend_terakhir` (`pend_terakhir`),
    KEY `idx_pegawai_unit_status` (`id_unit`, `status`),
    KEY `idx_pegawai_nama` (`nama_pegawai`),
    KEY `fk_pegawai_status_kerja_final` (`id_status_kerja`),
    CONSTRAINT `fk_pegawai_pj` FOREIGN KEY (`pj`) REFERENCES `pegawai` (`id_pegawai`) ON DELETE SET NULL,
    CONSTRAINT `fk_pegawai_status_kerja_final` FOREIGN KEY (`id_status_kerja`) REFERENCES `pegawai_status_kerja` (`id_status_kerja`) ON DELETE SET NULL
) ENGINE = InnoDB AUTO_INCREMENT = 668 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.pegawai_absen_upacara
CREATE TABLE IF NOT EXISTS `pegawai_absen_upacara` (
    `id_absen_upacara` int NOT NULL AUTO_INCREMENT,
    `id_pegawai` mediumint NOT NULL,
    `tgl_absen` date NOT NULL,
    `jam_absen` time NOT NULL,
    `long_absen` char(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
    `lat_absen` char(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
    PRIMARY KEY (`id_absen_upacara`)
) ENGINE = InnoDB AUTO_INCREMENT = 5478 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.pegawai_absensi
CREATE TABLE IF NOT EXISTS `pegawai_absensi` (
    `id_absensi` int unsigned NOT NULL AUTO_INCREMENT,
    `id_pegawai` int unsigned NOT NULL,
    `tgl_absen` date NOT NULL,
    `jam_masuk` time DEFAULT NULL,
    `tgl_pulang` date DEFAULT NULL,
    `jam_pulang` time DEFAULT NULL,
    `long_masuk` decimal(11, 8) DEFAULT NULL,
    `lat_masuk` decimal(10, 8) DEFAULT NULL,
    `long_pulang` decimal(11, 8) DEFAULT NULL,
    `lat_pulang` decimal(10, 8) DEFAULT NULL,
    `user_edit` int unsigned DEFAULT NULL,
    PRIMARY KEY (`id_absensi`),
    UNIQUE KEY `id_pegawai` (`id_pegawai`, `tgl_absen`),
    KEY `idx_absensi_tgl_pegawai` (`tgl_absen`, `id_pegawai`),
    KEY `idx_absensi_tgl` (`tgl_absen`),
    CONSTRAINT `fk_absensi_pegawai` FOREIGN KEY (`id_pegawai`) REFERENCES `pegawai` (`id_pegawai`) ON DELETE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 340160 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.pegawai_bidang
CREATE TABLE IF NOT EXISTS `pegawai_bidang` (
    `id_bidang` tinyint(1) NOT NULL AUTO_INCREMENT,
    `nama_bidang` char(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    PRIMARY KEY (`id_bidang`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 9 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = DYNAMIC;

-- Data exporting was unselected.

-- Dumping structure for table sdi.pegawai_cuti
CREATE TABLE IF NOT EXISTS `pegawai_cuti` (
    `id_pegawai_cuti` int NOT NULL AUTO_INCREMENT,
    `id_pegawai` int NOT NULL,
    `kode_unik` char(13) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
    `tgl_cuti` date NOT NULL,
    `tahun` year NOT NULL DEFAULT '2000',
    `jenis` tinyint(1) NOT NULL,
    `id_kategori` tinyint(1) NOT NULL,
    `keterangan` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `dibuat` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_pegawai_cuti`),
    KEY `idx_cuti_tgl_pegawai` (`tgl_cuti`, `id_pegawai`),
    KEY `idx_cuti_tgl` (`tgl_cuti`)
) ENGINE = InnoDB AUTO_INCREMENT = 22625 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.pegawai_departemen
CREATE TABLE IF NOT EXISTS `pegawai_departemen` (
    `id_departemen` tinyint unsigned NOT NULL AUTO_INCREMENT,
    `nama_departemen` char(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `pns` tinyint unsigned NOT NULL,
    PRIMARY KEY (`id_departemen`)
) ENGINE = InnoDB AUTO_INCREMENT = 6 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.pegawai_dokter
CREATE TABLE IF NOT EXISTS `pegawai_dokter` (
    `id_dokter` mediumint NOT NULL AUTO_INCREMENT,
    `nama_dokter` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `id_dokter_bpjs` char(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `id_bagian` tinyint NOT NULL DEFAULT '0',
    `id_spesialis` tinyint NOT NULL DEFAULT '0',
    `id_unit` tinyint NOT NULL DEFAULT '0',
    `no_hp` char(13) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '-',
    `kuota_bpjs` tinyint NOT NULL DEFAULT '0',
    `kuota_umum` tinyint NOT NULL DEFAULT '0',
    `status_bpjs` tinyint(1) NOT NULL DEFAULT '0',
    `status_umum` tinyint(1) NOT NULL DEFAULT '0',
    `jam_praktek` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `jam_mulai` time NOT NULL,
    `jam_selesai` time NOT NULL,
    `hari_praktek` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `kode_panggil` char(2) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `id_status_aktif` tinyint(1) NOT NULL DEFAULT '1',
    `last_access` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_dokter`) USING BTREE
) ENGINE = InnoDB AUTO_INCREMENT = 243 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = COMPACT;

-- Data exporting was unselected.

-- Dumping structure for table sdi.pegawai_dokumen
CREATE TABLE IF NOT EXISTS `pegawai_dokumen` (
    `id` int NOT NULL AUTO_INCREMENT,
    `id_pegawai` int NOT NULL,
    `ktp` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `kk` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `surat_keterangan_kuliah` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY `id_pegawai` (`id_pegawai`)
) ENGINE = InnoDB AUTO_INCREMENT = 4 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.pegawai_jabatan
CREATE TABLE IF NOT EXISTS `pegawai_jabatan` (
    `id_jabatan` tinyint unsigned NOT NULL AUTO_INCREMENT,
    `nama_jabatan` varchar(52) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    PRIMARY KEY (`id_jabatan`)
) ENGINE = InnoDB AUTO_INCREMENT = 14 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.pegawai_jadwal
CREATE TABLE IF NOT EXISTS `pegawai_jadwal` (
    `id_pegawai_jadwal` int unsigned NOT NULL AUTO_INCREMENT,
    `id_pegawai` int unsigned DEFAULT NULL,
    `id_shift_int` smallint unsigned DEFAULT NULL,
    `tgl_jadwal` date DEFAULT NULL,
    PRIMARY KEY (`id_pegawai_jadwal`),
    UNIQUE KEY `tgl_jadwal` (`tgl_jadwal`, `id_pegawai`) USING BTREE,
    KEY `id_pegawai` (`id_pegawai`),
    KEY `idx_jadwal_tgl_pegawai` (`tgl_jadwal`, `id_pegawai`),
    KEY `fk_jadwal_shift` (`id_shift_int`),
    KEY `idx_jadwal_tgl` (`tgl_jadwal`),
    CONSTRAINT `fk_jadwal_pegawai` FOREIGN KEY (`id_pegawai`) REFERENCES `pegawai` (`id_pegawai`) ON DELETE CASCADE,
    CONSTRAINT `fk_jadwal_shift` FOREIGN KEY (`id_shift_int`) REFERENCES `shift` (`id_shift`) ON DELETE SET NULL
) ENGINE = InnoDB AUTO_INCREMENT = 780196 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.pegawai_jasa_lain
CREATE TABLE IF NOT EXISTS `pegawai_jasa_lain` (
    `id_jasa_lain` int NOT NULL AUTO_INCREMENT,
    `no_rek` char(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
    `id_pegawai` int unsigned DEFAULT NULL,
    `tahun` year NOT NULL DEFAULT '2000',
    `bulan` tinyint unsigned NOT NULL DEFAULT '1',
    `jasa_lain` decimal(15, 2) NOT NULL DEFAULT '0.00',
    `ket` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
    PRIMARY KEY (`id_jasa_lain`),
    KEY `no_rek` (`no_rek`),
    KEY `idx_jasa_lain_no_rek` (`no_rek`),
    KEY `fk_jasa_lain_pegawai` (`id_pegawai`),
    CONSTRAINT `fk_jasa_lain_pegawai` FOREIGN KEY (`id_pegawai`) REFERENCES `pegawai` (`id_pegawai`) ON DELETE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 25039 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.pegawai_jasa_langsung
CREATE TABLE IF NOT EXISTS `pegawai_jasa_langsung` (
    `id_jasa_langsung` int NOT NULL AUTO_INCREMENT,
    `no_rek` char(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
    `id_pegawai` int unsigned DEFAULT NULL,
    `tahun` year NOT NULL DEFAULT '2000',
    `bulan` tinyint unsigned NOT NULL DEFAULT '1',
    `jasa_langsung` decimal(15, 2) NOT NULL DEFAULT '0.00',
    `ket` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
    PRIMARY KEY (`id_jasa_langsung`) USING BTREE,
    KEY `idx_jasa_langsung_no_rek` (`no_rek`),
    KEY `fk_jasa_langsung_pegawai` (`id_pegawai`),
    CONSTRAINT `fk_jasa_langsung_pegawai` FOREIGN KEY (`id_pegawai`) REFERENCES `pegawai` (`id_pegawai`) ON DELETE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 8687 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = DYNAMIC;

-- Data exporting was unselected.

-- Dumping structure for table sdi.pegawai_jasa_pelayanan
CREATE TABLE IF NOT EXISTS `pegawai_jasa_pelayanan` (
    `id_jasa_pelayanan` int NOT NULL AUTO_INCREMENT,
    `no_rek` char(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
    `id_pegawai` int unsigned DEFAULT NULL,
    `tahun` year NOT NULL DEFAULT '2000',
    `bulan` tinyint unsigned NOT NULL DEFAULT '1',
    `jasa_pelayanan` decimal(15, 2) NOT NULL DEFAULT '0.00',
    `ket` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
    PRIMARY KEY (`id_jasa_pelayanan`) USING BTREE,
    KEY `idx_jasa_pelayanan_no_rek` (`no_rek`),
    KEY `fk_jasa_pelayanan_pegawai` (`id_pegawai`),
    CONSTRAINT `fk_jasa_pelayanan_pegawai` FOREIGN KEY (`id_pegawai`) REFERENCES `pegawai` (`id_pegawai`) ON DELETE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 30360 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = DYNAMIC;

-- Data exporting was unselected.

-- Dumping structure for table sdi.pegawai_legalitas
CREATE TABLE IF NOT EXISTS `pegawai_legalitas` (
    `id_legalitas` int NOT NULL AUTO_INCREMENT,
    `id_pegawai` mediumint NOT NULL,
    `nama_ktp` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `no_ktp` char(16) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
    `id_profesi` tinyint NOT NULL DEFAULT '0',
    `no_str` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
    `tgl_berakhir_str` date NOT NULL,
    `berkas_str` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
    `no_sip` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
    `tgl_berakhir_sip` date NOT NULL,
    `berkas_sip` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
    PRIMARY KEY (`id_legalitas`),
    KEY `id_pegawai` (`id_pegawai`)
) ENGINE = InnoDB AUTO_INCREMENT = 200 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.pegawai_legalitas_detail
CREATE TABLE IF NOT EXISTS `pegawai_legalitas_detail` (
    `id_detail` int unsigned NOT NULL AUTO_INCREMENT,
    `id_pegawai` int unsigned NOT NULL,
    `jenis_dokumen` enum('STR', 'SIP') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `nomor` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `tanggal_berakhir` date NOT NULL,
    `berkas` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `id_profesi` tinyint unsigned DEFAULT NULL,
    `nama_ktp` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `no_ktp` char(16) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_detail`),
    KEY `id_pegawai` (`id_pegawai`),
    CONSTRAINT `pegawai_legalitas_detail_ibfk_1` FOREIGN KEY (`id_pegawai`) REFERENCES `pegawai` (`id_pegawai`) ON DELETE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 922 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.pegawai_lembur
CREATE TABLE IF NOT EXISTS `pegawai_lembur` (
    `id_lembur` int NOT NULL AUTO_INCREMENT,
    `no_rek` char(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
    `id_pegawai` int unsigned DEFAULT NULL,
    `tahun` year NOT NULL DEFAULT '2000',
    `bulan` tinyint unsigned NOT NULL DEFAULT '1',
    `lembur` decimal(15, 2) NOT NULL DEFAULT '0.00',
    `ket` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
    PRIMARY KEY (`id_lembur`) USING BTREE,
    KEY `idx_lembur_no_rek` (`no_rek`),
    KEY `fk_lembur_pegawai` (`id_pegawai`),
    CONSTRAINT `fk_lembur_pegawai` FOREIGN KEY (`id_pegawai`) REFERENCES `pegawai` (`id_pegawai`) ON DELETE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 6226 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = DYNAMIC;

-- Data exporting was unselected.

-- Dumping structure for table sdi.pegawai_notifikasi
CREATE TABLE IF NOT EXISTS `pegawai_notifikasi` (
    `id_pegawai_notifikasi` int NOT NULL AUTO_INCREMENT,
    `tgl_aktif` date NOT NULL,
    `jenis_notifikasi` varchar(13) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `surat` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `keterangan` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    PRIMARY KEY (`id_pegawai_notifikasi`)
) ENGINE = InnoDB AUTO_INCREMENT = 5 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.pegawai_pengajuan_lupa_absen
CREATE TABLE IF NOT EXISTS `pegawai_pengajuan_lupa_absen` (
    `id_pengajuan_absen` int NOT NULL AUTO_INCREMENT,
    `id_pegawai` mediumint NOT NULL DEFAULT '0',
    `tgl_absen` date NOT NULL,
    `jam_absen_masuk` time NOT NULL,
    `jam_absen_pulang` time NOT NULL,
    `keterangan` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
    `status` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'pending',
    `dibuat` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_pengajuan_absen`),
    KEY `id_pegawai` (`id_pegawai`)
) ENGINE = InnoDB AUTO_INCREMENT = 840 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.pegawai_pengajuan_izin_sakit
CREATE TABLE IF NOT EXISTS `pegawai_pengajuan_izin_sakit` (
    `id_pengajuan_izin_sakit` int NOT NULL AUTO_INCREMENT,
    `id_pegawai` mediumint NOT NULL DEFAULT '0',
    `tgl_pengajuan` date NOT NULL,
    `jenis` tinyint NOT NULL DEFAULT '0' COMMENT '1 : izin, 2 : sakit',
    `id_shift` smallint unsigned NOT NULL DEFAULT '0',
    `alasan` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
    `surat_sakit` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `status` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'pending',
    `catatan` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
    `dibuat` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_pengajuan_izin_sakit`),
    KEY `id_pegawai` (`id_pegawai`),
    KEY `id_shift` (`id_shift`),
    KEY `status` (`status`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci COMMENT = 'pengajuan izin dan sakit karyawan';

-- Data exporting was unselected.

-- Dumping structure for table sdi.pegawai_pengambilan_cuti
CREATE TABLE IF NOT EXISTS `pegawai_pengambilan_cuti` (
    `id_pengambilan_cuti` int NOT NULL AUTO_INCREMENT,
    `kode_enc` char(18) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
    `id_pegawai` int NOT NULL,
    `tgl_cuti` date NOT NULL,
    `tahun` year NOT NULL DEFAULT '2000',
    `jenis` tinyint(1) NOT NULL,
    `id_kategori` tinyint(1) NOT NULL,
    `ka_unit` int unsigned NOT NULL DEFAULT '0',
    `konf_ka_unit` tinyint(1) NOT NULL DEFAULT '0',
    `konf_kaunit_tgl` date DEFAULT NULL,
    `kabag_kabid` int unsigned NOT NULL DEFAULT '0',
    `konf_kabag_kabid` tinyint(1) NOT NULL DEFAULT '0',
    `konf_kabag_kabid_tgl` date DEFAULT NULL,
    `kasubag_kasie` int unsigned NOT NULL DEFAULT '0',
    `konf_kasubag_kasie` tinyint(1) NOT NULL DEFAULT '0',
    `konf_kasubag_kasie_tgl` date DEFAULT NULL,
    `status_pengambilan` tinyint(1) NOT NULL DEFAULT '1',
    `kode_shift_awal` char(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `keterangan` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '-',
    `dibuat` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_pengambilan_cuti`) USING BTREE,
    KEY `id_pegawai` (`id_pegawai`)
) ENGINE = InnoDB AUTO_INCREMENT = 32 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = DYNAMIC COMMENT = 'status pengajuan 1 : diproses, 2 : Selesai, 0 : Batal';

-- Data exporting was unselected.

-- Dumping structure for table sdi.pegawai_perubahan_absen
CREATE TABLE IF NOT EXISTS `pegawai_perubahan_absen` (
    `id_perubahan_absen` int NOT NULL AUTO_INCREMENT,
    `id_pegawai` mediumint NOT NULL,
    `tgl_absen` date NOT NULL,
    `jam_masuk_awal` time NOT NULL,
    `jam_pulang_awal` time NOT NULL,
    `jam_masuk` time NOT NULL,
    `jam_pulang` time NOT NULL,
    `akun` mediumint NOT NULL,
    PRIMARY KEY (`id_perubahan_absen`),
    KEY `id_pegawai` (`id_pegawai`),
    KEY `akun` (`akun`)
) ENGINE = InnoDB AUTO_INCREMENT = 3962 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.pegawai_profesi
CREATE TABLE IF NOT EXISTS `pegawai_profesi` (
    `id_profesi` mediumint NOT NULL AUTO_INCREMENT,
    `nama_profesi` char(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
    PRIMARY KEY (`id_profesi`)
) ENGINE = InnoDB AUTO_INCREMENT = 13 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.pegawai_remun
CREATE TABLE IF NOT EXISTS `pegawai_remun` (
    `id_remun` int NOT NULL AUTO_INCREMENT,
    `no_rek` char(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
    `id_pegawai` int unsigned DEFAULT NULL,
    `tahun` year NOT NULL DEFAULT '2000',
    `bulan` tinyint unsigned NOT NULL DEFAULT '1',
    `remun` decimal(15, 2) NOT NULL DEFAULT '0.00',
    `ket` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
    PRIMARY KEY (`id_remun`),
    KEY `idx_no_rek` (`no_rek`),
    KEY `idx_remun_no_rek` (`no_rek`),
    KEY `fk_remun_pegawai` (`id_pegawai`),
    CONSTRAINT `fk_remun_pegawai` FOREIGN KEY (`id_pegawai`) REFERENCES `pegawai` (`id_pegawai`) ON DELETE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 27985 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.pegawai_slip_gaji
CREATE TABLE IF NOT EXISTS `pegawai_slip_gaji` (
    `id_slip_gaji` int unsigned NOT NULL AUTO_INCREMENT,
    `no_rek` char(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `tahun` year NOT NULL DEFAULT '2000',
    `bulan` tinyint unsigned NOT NULL DEFAULT '1',
    `gaji_pokok` decimal(15, 2) NOT NULL DEFAULT '0.00',
    `tj_jabatan` decimal(15, 2) NOT NULL DEFAULT '0.00',
    `tj_istri_suami` decimal(15, 2) NOT NULL DEFAULT '0.00',
    `tj_anak` decimal(15, 2) NOT NULL DEFAULT '0.00',
    `tkpp` decimal(15, 2) NOT NULL DEFAULT '0.00',
    `tj_fungsional` decimal(15, 2) NOT NULL DEFAULT '0.00',
    `tj_beras` decimal(15, 2) NOT NULL DEFAULT '0.00',
    `kop_simp_wajib` decimal(15, 2) NOT NULL DEFAULT '0.00',
    `bank` decimal(15, 2) NOT NULL DEFAULT '0.00',
    `piutang_umum` decimal(15, 2) NOT NULL DEFAULT '0.00',
    `baju_kain` decimal(15, 2) NOT NULL DEFAULT '0.00',
    `obat` decimal(15, 2) NOT NULL DEFAULT '0.00',
    `lab` decimal(15, 2) NOT NULL DEFAULT '0.00',
    `zakat` decimal(15, 2) NOT NULL DEFAULT '0.00',
    `absen` decimal(15, 2) NOT NULL DEFAULT '0.00',
    `angsuran_pinjaman_kop` decimal(15, 2) NOT NULL DEFAULT '0.00',
    `sumbangan` decimal(15, 2) NOT NULL DEFAULT '0.00',
    `lainnya` decimal(15, 2) NOT NULL DEFAULT '0.00',
    `radiologi` decimal(15, 2) NOT NULL DEFAULT '0.00',
    `jht_jp_bpjs` decimal(15, 2) NOT NULL DEFAULT '0.00',
    `lain_lain` decimal(15, 2) NOT NULL DEFAULT '0.00',
    `jht` decimal(15, 2) NOT NULL DEFAULT '0.00',
    `jp` decimal(15, 2) NOT NULL DEFAULT '0.00',
    `bpjs` decimal(15, 2) NOT NULL DEFAULT '0.00',
    PRIMARY KEY (`id_slip_gaji`),
    KEY `idx_slip_tahun_bulan` (`tahun`, `bulan`)
) ENGINE = InnoDB AUTO_INCREMENT = 27029 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.pegawai_snack
CREATE TABLE IF NOT EXISTS `pegawai_snack` (
    `id_snack` int NOT NULL AUTO_INCREMENT,
    `no_rek` char(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
    `id_pegawai` int unsigned DEFAULT NULL,
    `tahun` year NOT NULL DEFAULT '2000',
    `bulan` tinyint unsigned NOT NULL DEFAULT '1',
    `snack` decimal(15, 2) NOT NULL DEFAULT '0.00',
    `ket` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
    PRIMARY KEY (`id_snack`) USING BTREE,
    KEY `idx_snack_no_rek` (`no_rek`),
    KEY `fk_snack_pegawai` (`id_pegawai`),
    CONSTRAINT `fk_snack_pegawai` FOREIGN KEY (`id_pegawai`) REFERENCES `pegawai` (`id_pegawai`) ON DELETE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 24223 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = DYNAMIC;

-- Data exporting was unselected.

-- Dumping structure for table sdi.pegawai_status_kerja
CREATE TABLE IF NOT EXISTS `pegawai_status_kerja` (
    `id_status_kerja` tinyint unsigned NOT NULL AUTO_INCREMENT,
    `nama_status_kerja` char(20) NOT NULL DEFAULT '0',
    PRIMARY KEY (`id_status_kerja`)
) ENGINE = InnoDB AUTO_INCREMENT = 12 DEFAULT CHARSET = utf8mb3;

-- Data exporting was unselected.

-- Dumping structure for table sdi.pegawai_struktur_pj
CREATE TABLE IF NOT EXISTS `pegawai_struktur_pj` (
    `id_struktur_pj` int NOT NULL AUTO_INCREMENT,
    `id_pegawai` mediumint NOT NULL DEFAULT '0',
    `kaunit` mediumint NOT NULL DEFAULT '0',
    `kasubag_kasie` mediumint NOT NULL DEFAULT '0',
    `kabag_kabid` mediumint NOT NULL DEFAULT '0',
    `wadir` mediumint NOT NULL DEFAULT '0',
    `direktur` mediumint NOT NULL DEFAULT '0',
    PRIMARY KEY (`id_struktur_pj`),
    KEY `id_pegawai` (`id_pegawai`)
) ENGINE = InnoDB AUTO_INCREMENT = 512 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.pegawai_thr
CREATE TABLE IF NOT EXISTS `pegawai_thr` (
    `id_thr` int NOT NULL AUTO_INCREMENT,
    `no_rek` char(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
    `id_pegawai` int unsigned DEFAULT NULL,
    `tahun` year NOT NULL DEFAULT '2000',
    `bulan` tinyint unsigned NOT NULL DEFAULT '1',
    `thr` decimal(15, 2) NOT NULL DEFAULT '0.00',
    `ket` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
    PRIMARY KEY (`id_thr`) USING BTREE,
    KEY `idx_thr_no_rek` (`no_rek`),
    KEY `fk_thr_pegawai` (`id_pegawai`),
    CONSTRAINT `fk_thr_pegawai` FOREIGN KEY (`id_pegawai`) REFERENCES `pegawai` (`id_pegawai`) ON DELETE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 2656 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci ROW_FORMAT = DYNAMIC;

-- Data exporting was unselected.

-- Dumping structure for table sdi.pegawai_tukar_dinas
CREATE TABLE IF NOT EXISTS `pegawai_tukar_dinas` (
    `id_tukar_dinas` int NOT NULL AUTO_INCREMENT,
    `id_pegawai_1` int unsigned NOT NULL,
    `id_pegawai_2` int unsigned NOT NULL,
    `tgl_tukar_1` date NOT NULL,
    `tgl_tukar_2` date NOT NULL,
    `id_shift_1` smallint unsigned DEFAULT NULL,
    `id_shift_2` smallint unsigned DEFAULT NULL,
    `status` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
    `dibuat` datetime DEFAULT CURRENT_TIMESTAMP,
    `diubah` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_tukar_dinas`)
) ENGINE = InnoDB AUTO_INCREMENT = 3 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.pegawai_unit
CREATE TABLE IF NOT EXISTS `pegawai_unit` (
    `id_unit` tinyint NOT NULL AUTO_INCREMENT,
    `nama_unit` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    PRIMARY KEY (`id_unit`)
) ENGINE = InnoDB AUTO_INCREMENT = 58 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.pegawai_user_agent
CREATE TABLE IF NOT EXISTS `pegawai_user_agent` (
    `id_karyawan` smallint unsigned DEFAULT '0',
    `user_agent` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
    `dibuat` datetime DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.pembayaran_pbf
CREATE TABLE IF NOT EXISTS `pembayaran_pbf` (
    `id_transaksi` int NOT NULL AUTO_INCREMENT,
    `no_transaksi` char(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `tgl_faktur` date DEFAULT NULL,
    `jumlah` int NOT NULL DEFAULT '0',
    `keterangan` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
    `kode_pbf` char(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
    `id_bayar` date DEFAULT NULL,
    `id_status` tinyint(1) NOT NULL DEFAULT '0',
    PRIMARY KEY (`id_transaksi`)
) ENGINE = InnoDB AUTO_INCREMENT = 39744 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.pembayaran_pbf_bukti
CREATE TABLE IF NOT EXISTS `pembayaran_pbf_bukti` (
    `id_bukti` int NOT NULL AUTO_INCREMENT,
    `id_bayar` date NOT NULL,
    `kode_pbf` char(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
    `bukti` char(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '',
    PRIMARY KEY (`id_bukti`)
) ENGINE = InnoDB AUTO_INCREMENT = 2551 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.pembayaran_pbf_transfer
CREATE TABLE IF NOT EXISTS `pembayaran_pbf_transfer` (
    `id_pembayaran_pbf_transfer` int NOT NULL AUTO_INCREMENT,
    `id_bayar` date NOT NULL,
    `kode_pbf` char(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
    `biaya` int NOT NULL DEFAULT '0',
    PRIMARY KEY (`id_pembayaran_pbf_transfer`)
) ENGINE = InnoDB AUTO_INCREMENT = 4023 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.pengajuan_cuti_approval
CREATE TABLE IF NOT EXISTS `pengajuan_cuti_approval` (
    `id_approval` int unsigned NOT NULL AUTO_INCREMENT,
    `id_pengajuan` int NOT NULL,
    `urutan` tinyint unsigned NOT NULL,
    `peran_approver` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `id_approver` int unsigned DEFAULT NULL,
    `keputusan` enum(
        'PENDING',
        'DISETUJUI',
        'DITOLAK'
    ) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'PENDING',
    `tanggal_keputusan` datetime DEFAULT NULL,
    `catatan` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
    PRIMARY KEY (`id_approval`),
    KEY `id_pengajuan` (`id_pengajuan`),
    CONSTRAINT `pengajuan_cuti_approval_ibfk_1` FOREIGN KEY (`id_pengajuan`) REFERENCES `pegawai_pengambilan_cuti` (`id_pengambilan_cuti`) ON DELETE CASCADE
) ENGINE = InnoDB AUTO_INCREMENT = 47 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.sessions
CREATE TABLE IF NOT EXISTS `sessions` (
    `id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `user_id` bigint unsigned DEFAULT NULL,
    `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
    `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `last_activity` int NOT NULL,
    PRIMARY KEY (`id`),
    KEY `sessions_user_id_index` (`user_id`),
    KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.shift
CREATE TABLE IF NOT EXISTS `shift` (
    `id_shift` smallint unsigned NOT NULL AUTO_INCREMENT,
    `kode_shift` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `nama_shift` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `jam_masuk` time DEFAULT NULL,
    `jam_pulang` time DEFAULT NULL,
    `beban_jam` tinyint unsigned DEFAULT NULL,
    `is_libur` tinyint(1) DEFAULT '0' COMMENT '1 untuk shift libur (X)',
    `is_kuliah` tinyint(1) DEFAULT '0' COMMENT '1 untuk kuliah (KUL)',
    `is_skorsing` tinyint(1) DEFAULT '0' COMMENT '1 untuk skorsing (SKO)',
    PRIMARY KEY (`id_shift`),
    UNIQUE KEY `uk_shift_kode` (`kode_shift`)
) ENGINE = InnoDB AUTO_INCREMENT = 129 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.slip_gaji_md5
CREATE TABLE IF NOT EXISTS `slip_gaji_md5` (
    `id_slip_gaji` int DEFAULT NULL,
    `md5_gaji` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.surat_ket_gaji_karyawan
CREATE TABLE IF NOT EXISTS `surat_ket_gaji_karyawan` (
    `id_surat_ket_gaji_karyawan` int NOT NULL AUTO_INCREMENT,
    `no_rek` char(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '0',
    `tgl_surat` date NOT NULL,
    `nomor_surat` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '0',
    `tujuan_surat` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
    PRIMARY KEY (`id_surat_ket_gaji_karyawan`)
) ENGINE = InnoDB AUTO_INCREMENT = 6 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.tu_daftar_ekternal
CREATE TABLE IF NOT EXISTS `tu_daftar_ekternal` (
    `id_daftar_ekternal` int NOT NULL AUTO_INCREMENT,
    `kode_kunci` char(13) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '0',
    `kode_daftar_ekternal` int NOT NULL DEFAULT '0',
    `nama_instansi` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
    `alamat` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
    `telpon` char(13) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '0',
    `dibuat` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `diubah` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `id_pegawai` mediumint NOT NULL DEFAULT '0',
    PRIMARY KEY (`id_daftar_ekternal`)
) ENGINE = InnoDB AUTO_INCREMENT = 37 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.tu_disposisi
CREATE TABLE IF NOT EXISTS `tu_disposisi` (
    `id_disposisi` int NOT NULL AUTO_INCREMENT,
    `id_surat_masuk` int NOT NULL DEFAULT '0',
    `kode_kunci` char(17) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
    `tgl_surat` date NOT NULL,
    `tgl_surat_diterima` date NOT NULL,
    `asal_surat` tinyint(1) NOT NULL DEFAULT '0',
    `perihal` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
    `no_indeks` int NOT NULL DEFAULT '0',
    `no_surat` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '0',
    `masalah_unit` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
    `instruksi_informasi` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
    `isi_disposisi` varchar(512) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
    `diteruskan` varchar(512) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
    `dibuat` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `diubah` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `id_pegawai` mediumint NOT NULL DEFAULT '0',
    PRIMARY KEY (`id_disposisi`),
    KEY `id_surat_masuk` (`id_surat_masuk`)
) ENGINE = InnoDB AUTO_INCREMENT = 70 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.tu_surat_keluar
CREATE TABLE IF NOT EXISTS `tu_surat_keluar` (
    `id_surat_keluar` int NOT NULL AUTO_INCREMENT,
    `no_surat` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
    `kode_kunci` char(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '0',
    `lampiran` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
    `perihal` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
    `tgl_surat` date NOT NULL,
    `isi_surat` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
    `penerima_internal` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
    `jenis_surat` tinyint NOT NULL DEFAULT '0',
    `file_surat` char(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '0',
    `dibuat` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `diubah` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `id_pegawai` mediumint NOT NULL DEFAULT '0',
    PRIMARY KEY (`id_surat_keluar`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.tu_surat_masuk
CREATE TABLE IF NOT EXISTS `tu_surat_masuk` (
    `id_surat_masuk` int NOT NULL AUTO_INCREMENT,
    `kode_daftar_ekternal` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
    `id_unit_tujuan` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
    `id_karyawan` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
    `jenis_pengirim` tinyint(1) NOT NULL DEFAULT '0',
    `kode_kunci` char(18) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '0',
    `tgl_surat` date NOT NULL,
    `tgl_surat_diterima` date NOT NULL,
    `perihal` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '0',
    `no_indeks` int NOT NULL DEFAULT '0',
    `no_surat` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '0',
    `file_surat` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT '0',
    `file_disposisi` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
    `dibuat` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `diubah` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `id_pegawai` mediumint NOT NULL DEFAULT '0',
    PRIMARY KEY (`id_surat_masuk`),
    KEY `kode_daftar_ekternal` (`kode_daftar_ekternal`),
    KEY `id_unit_tujuan` (`id_unit_tujuan`) USING BTREE,
    KEY `id_karyawan` (`id_karyawan`)
) ENGINE = InnoDB AUTO_INCREMENT = 70 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.tu_unit_tujuan
CREATE TABLE IF NOT EXISTS `tu_unit_tujuan` (
    `id_unit_tujuan` int NOT NULL AUTO_INCREMENT,
    `nama_unit_tujuan` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
    PRIMARY KEY (`id_unit_tujuan`)
) ENGINE = InnoDB AUTO_INCREMENT = 39 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.unit
CREATE TABLE IF NOT EXISTS `unit` (
    `id_unit` tinyint unsigned NOT NULL,
    `nama_unit` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `id_unit_bpjs` char(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
    `kode_sp_bpjs` char(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
    `bpjs_aktif` tinyint unsigned NOT NULL DEFAULT '0',
    `bpjs_kuota` tinyint unsigned NOT NULL DEFAULT '0',
    `umum_aktif` tinyint unsigned NOT NULL DEFAULT '0',
    `umum_kuota` tinyint unsigned NOT NULL DEFAULT '0',
    `last_access` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_unit`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.user
CREATE TABLE IF NOT EXISTS `user` (
    `id_user` int unsigned NOT NULL AUTO_INCREMENT,
    `username` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `NIK` char(4) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
    `id_pegawai` smallint unsigned NOT NULL,
    `id_level` tinyint unsigned NOT NULL,
    `id_unit` char(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
    `login_online` tinyint(1) NOT NULL DEFAULT '1',
    `ket` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `id_komponen` tinyint NOT NULL DEFAULT '0',
    PRIMARY KEY (`id_user`)
) ENGINE = InnoDB AUTO_INCREMENT = 984 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.user_attributes
CREATE TABLE IF NOT EXISTS `user_attributes` (
    `id` bigint unsigned NOT NULL AUTO_INCREMENT,
    `keycloak_user_id` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `nik` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `id_pegawai` bigint unsigned DEFAULT NULL,
    `id_level` bigint unsigned DEFAULT NULL,
    `id_unit` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `created_at` timestamp NULL DEFAULT NULL,
    `updated_at` timestamp NULL DEFAULT NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `user_attributes_keycloak_user_id_unique` (`keycloak_user_id`)
) ENGINE = InnoDB AUTO_INCREMENT = 11 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.user_level
CREATE TABLE IF NOT EXISTS `user_level` (
    `id_level` tinyint unsigned NOT NULL,
    `nama_level` char(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `controller` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '-',
    PRIMARY KEY (`id_level`)
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.user_log
CREATE TABLE IF NOT EXISTS `user_log` (
    `id_log` int NOT NULL AUTO_INCREMENT,
    `id_user` int unsigned NOT NULL DEFAULT '0',
    `username` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `id_level` tinyint NOT NULL DEFAULT '0',
    `status` tinyint(1) NOT NULL DEFAULT '0',
    `ip_add` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
    `dibuat` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_log`),
    KEY `idx_user_log_user` (`id_user`, `dibuat`),
    KEY `idx_user_log_tanggal` (`dibuat`)
) ENGINE = InnoDB AUTO_INCREMENT = 1085735 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.user_log_arsip
CREATE TABLE IF NOT EXISTS `user_log_arsip` (
    `id_log` int NOT NULL AUTO_INCREMENT,
    `id_user` int unsigned NOT NULL DEFAULT '0',
    `username` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `id_level` tinyint NOT NULL DEFAULT '0',
    `status` tinyint(1) NOT NULL DEFAULT '0',
    `ip_add` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
    `dibuat` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id_log`),
    KEY `idx_user_log_user` (`id_user`, `dibuat`),
    KEY `idx_user_log_tanggal` (`dibuat`)
) ENGINE = InnoDB AUTO_INCREMENT = 446609 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for table sdi.users
CREATE TABLE IF NOT EXISTS `users` (
    `id` bigint unsigned NOT NULL AUTO_INCREMENT,
    `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `email_verified_at` timestamp NULL DEFAULT NULL,
    `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
    `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
    `created_at` timestamp NULL DEFAULT NULL,
    `updated_at` timestamp NULL DEFAULT NULL,
    `access_token` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
    `refresh_token` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
    PRIMARY KEY (`id`),
    UNIQUE KEY `users_email_unique` (`email`)
) ENGINE = InnoDB AUTO_INCREMENT = 9 DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Data exporting was unselected.

-- Dumping structure for view sdi.view_pegawai_kompensasi
-- Creating temporary table to overcome VIEW dependency errors
CREATE TABLE `view_pegawai_kompensasi` (
    `id_pegawai` INT UNSIGNED NOT NULL,
    `nama_pegawai` CHAR(50) NULL COLLATE 'utf8mb4_unicode_ci',
    `nik` VARCHAR(1) NULL COLLATE 'utf8mb4_unicode_ci',
    `tahun` YEAR NOT NULL,
    `bulan` TINYINT UNSIGNED NOT NULL,
    `jenis` VARCHAR(1) NOT NULL COLLATE 'utf8mb4_0900_ai_ci',
    `jumlah` DECIMAL(15, 2) NOT NULL,
    `keterangan` LONGTEXT NULL COLLATE 'utf8mb4_unicode_ci'
);

-- Dumping structure for view sdi.view_slip_gaji_bersih
-- Creating temporary table to overcome VIEW dependency errors
CREATE TABLE `view_slip_gaji_bersih` (
    `id_slip_gaji` INT UNSIGNED NOT NULL,
    `no_rek` CHAR(10) NOT NULL COLLATE 'utf8mb4_unicode_ci',
    `tahun` YEAR NOT NULL,
    `bulan` TINYINT UNSIGNED NOT NULL,
    `total_pendapatan` DECIMAL(21, 2) NOT NULL,
    `total_potongan` DECIMAL(28, 2) NOT NULL,
    `gaji_bersih` DECIMAL(29, 2) NOT NULL
);

-- Removing temporary table and create final VIEW structure
DROP TABLE IF EXISTS `view_pegawai_kompensasi`;

CREATE ALGORITHM = UNDEFINED SQL SECURITY DEFINER VIEW `view_pegawai_kompensasi` AS
select
    `p`.`id_pegawai` AS `id_pegawai`,
    `p`.`nama_pegawai` AS `nama_pegawai`,
    `p`.`nik` AS `nik`,
    `r`.`tahun` AS `tahun`,
    `r`.`bulan` AS `bulan`,
    'REMUNERASI' AS `jenis`,
    `r`.`remun` AS `jumlah`,
    `r`.`ket` AS `keterangan`
from (
        `pegawai_remun` `r`
        join `pegawai` `p` on (
            (
                `p`.`id_pegawai` = `r`.`id_pegawai`
            )
        )
    )
union all
select
    `p`.`id_pegawai` AS `id_pegawai`,
    `p`.`nama_pegawai` AS `nama_pegawai`,
    `p`.`nik` AS `nik`,
    `s`.`tahun` AS `tahun`,
    `s`.`bulan` AS `bulan`,
    'SNACK' AS `jenis`,
    `s`.`snack` AS `jumlah`,
    `s`.`ket` AS `ket`
from (
        `pegawai_snack` `s`
        join `pegawai` `p` on (
            (
                `p`.`id_pegawai` = `s`.`id_pegawai`
            )
        )
    )
union all
select
    `p`.`id_pegawai` AS `id_pegawai`,
    `p`.`nama_pegawai` AS `nama_pegawai`,
    `p`.`nik` AS `nik`,
    `l`.`tahun` AS `tahun`,
    `l`.`bulan` AS `bulan`,
    'LEMBUR' AS `jenis`,
    `l`.`lembur` AS `jumlah`,
    `l`.`ket` AS `ket`
from (
        `pegawai_lembur` `l`
        join `pegawai` `p` on (
            (
                `p`.`id_pegawai` = `l`.`id_pegawai`
            )
        )
    )
union all
select
    `p`.`id_pegawai` AS `id_pegawai`,
    `p`.`nama_pegawai` AS `nama_pegawai`,
    `p`.`nik` AS `nik`,
    `t`.`tahun` AS `tahun`,
    `t`.`bulan` AS `bulan`,
    'THR' AS `jenis`,
    `t`.`thr` AS `jumlah`,
    `t`.`ket` AS `ket`
from (
        `pegawai_thr` `t`
        join `pegawai` `p` on (
            (
                `p`.`id_pegawai` = `t`.`id_pegawai`
            )
        )
    )
union all
select
    `p`.`id_pegawai` AS `id_pegawai`,
    `p`.`nama_pegawai` AS `nama_pegawai`,
    `p`.`nik` AS `nik`,
    `jl`.`tahun` AS `tahun`,
    `jl`.`bulan` AS `bulan`,
    'JASA_LANGSUNG' AS `jenis`,
    `jl`.`jasa_langsung` AS `jumlah`,
    `jl`.`ket` AS `ket`
from (
        `pegawai_jasa_langsung` `jl`
        join `pegawai` `p` on (
            (
                `p`.`id_pegawai` = `jl`.`id_pegawai`
            )
        )
    )
union all
select
    `p`.`id_pegawai` AS `id_pegawai`,
    `p`.`nama_pegawai` AS `nama_pegawai`,
    `p`.`nik` AS `nik`,
    `jp`.`tahun` AS `tahun`,
    `jp`.`bulan` AS `bulan`,
    'JASA_PELAYANAN' AS `jenis`,
    `jp`.`jasa_pelayanan` AS `jumlah`,
    `jp`.`ket` AS `ket`
from (
        `pegawai_jasa_pelayanan` `jp`
        join `pegawai` `p` on (
            (
                `p`.`id_pegawai` = `jp`.`id_pegawai`
            )
        )
    )
union all
select
    `p`.`id_pegawai` AS `id_pegawai`,
    `p`.`nama_pegawai` AS `nama_pegawai`,
    `p`.`nik` AS `nik`,
    `jla`.`tahun` AS `tahun`,
    `jla`.`bulan` AS `bulan`,
    'JASA_LAIN' AS `jenis`,
    `jla`.`jasa_lain` AS `jumlah`,
    `jla`.`ket` AS `ket`
from (
        `pegawai_jasa_lain` `jla`
        join `pegawai` `p` on (
            (
                `p`.`id_pegawai` = `jla`.`id_pegawai`
            )
        )
    );

-- Removing temporary table and create final VIEW structure
DROP TABLE IF EXISTS `view_slip_gaji_bersih`;

CREATE ALGORITHM = UNDEFINED SQL SECURITY DEFINER VIEW `view_slip_gaji_bersih` AS
select
    `pegawai_slip_gaji`.`id_slip_gaji` AS `id_slip_gaji`,
    `pegawai_slip_gaji`.`no_rek` AS `no_rek`,
    `pegawai_slip_gaji`.`tahun` AS `tahun`,
    `pegawai_slip_gaji`.`bulan` AS `bulan`,
    (
        (
            (
                (
                    (
                        (
                            `pegawai_slip_gaji`.`gaji_pokok` + `pegawai_slip_gaji`.`tj_jabatan`
                        ) + `pegawai_slip_gaji`.`tj_istri_suami`
                    ) + `pegawai_slip_gaji`.`tj_anak`
                ) + `pegawai_slip_gaji`.`tkpp`
            ) + `pegawai_slip_gaji`.`tj_fungsional`
        ) + `pegawai_slip_gaji`.`tj_beras`
    ) AS `total_pendapatan`,
    (
        (
            (
                (
                    (
                        (
                            (
                                (
                                    (
                                        (
                                            (
                                                (
                                                    (
                                                        `pegawai_slip_gaji`.`kop_simp_wajib` + `pegawai_slip_gaji`.`bank`
                                                    ) + `pegawai_slip_gaji`.`piutang_umum`
                                                ) + `pegawai_slip_gaji`.`baju_kain`
                                            ) + `pegawai_slip_gaji`.`obat`
                                        ) + `pegawai_slip_gaji`.`lab`
                                    ) + `pegawai_slip_gaji`.`zakat`
                                ) + `pegawai_slip_gaji`.`absen`
                            ) + `pegawai_slip_gaji`.`angsuran_pinjaman_kop`
                        ) + `pegawai_slip_gaji`.`sumbangan`
                    ) + `pegawai_slip_gaji`.`lainnya`
                ) + `pegawai_slip_gaji`.`radiologi`
            ) + `pegawai_slip_gaji`.`jht_jp_bpjs`
        ) + `pegawai_slip_gaji`.`lain_lain`
    ) AS `total_potongan`,
    (
        (
            (
                (
                    (
                        (
                            (
                                `pegawai_slip_gaji`.`gaji_pokok` + `pegawai_slip_gaji`.`tj_jabatan`
                            ) + `pegawai_slip_gaji`.`tj_istri_suami`
                        ) + `pegawai_slip_gaji`.`tj_anak`
                    ) + `pegawai_slip_gaji`.`tkpp`
                ) + `pegawai_slip_gaji`.`tj_fungsional`
            ) + `pegawai_slip_gaji`.`tj_beras`
        ) - (
            (
                (
                    (
                        (
                            (
                                (
                                    (
                                        (
                                            (
                                                (
                                                    (
                                                        (
                                                            `pegawai_slip_gaji`.`kop_simp_wajib` + `pegawai_slip_gaji`.`bank`
                                                        ) + `pegawai_slip_gaji`.`piutang_umum`
                                                    ) + `pegawai_slip_gaji`.`baju_kain`
                                                ) + `pegawai_slip_gaji`.`obat`
                                            ) + `pegawai_slip_gaji`.`lab`
                                        ) + `pegawai_slip_gaji`.`zakat`
                                    ) + `pegawai_slip_gaji`.`absen`
                                ) + `pegawai_slip_gaji`.`angsuran_pinjaman_kop`
                            ) + `pegawai_slip_gaji`.`sumbangan`
                        ) + `pegawai_slip_gaji`.`lainnya`
                    ) + `pegawai_slip_gaji`.`radiologi`
                ) + `pegawai_slip_gaji`.`jht_jp_bpjs`
            ) + `pegawai_slip_gaji`.`lain_lain`
        )
    ) AS `gaji_bersih`
from `pegawai_slip_gaji`;

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */
;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */
;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */
;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */
;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */
;