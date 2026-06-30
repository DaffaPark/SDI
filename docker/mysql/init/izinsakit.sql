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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='pengajuan izin dan sakit karyawan';
