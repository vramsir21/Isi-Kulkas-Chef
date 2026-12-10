-- Skema Database Isi Kulkas Chef
-- Tanggal: 2026-12-10
-- Kompatibel MySQL 8.0+ (utf8mb4_unicode_ci)
-- Semua tabel master/transaksi menggunakan 6 kolom audit INT UNSIGNED dan soft delete

CREATE DATABASE IF NOT EXISTS `db_isi_kulkas`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `db_isi_kulkas`;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS `tb_daftar_belanja`;
DROP TABLE IF EXISTS `tb_stok_mutasi`;
DROP TABLE IF EXISTS `tb_bahan`;
DROP TABLE IF EXISTS `tb_kategori_bahan`;
DROP TABLE IF EXISTS `tb_login_attempts`;
DROP TABLE IF EXISTS `tb_users_groups`;
DROP TABLE IF EXISTS `tb_users`;
DROP TABLE IF EXISTS `tb_groups`;

CREATE TABLE `tb_groups` (
  `id` MEDIUMINT(8) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(20) NOT NULL,
  `description` VARCHAR(100) NOT NULL,
  `created_at` INT(11) UNSIGNED DEFAULT NULL,
  `created_by` INT(11) UNSIGNED DEFAULT NULL,
  `updated_at` INT(11) UNSIGNED DEFAULT NULL,
  `updated_by` INT(11) UNSIGNED DEFAULT NULL,
  `deleted_at` INT(11) UNSIGNED DEFAULT NULL,
  `deleted_by` INT(11) UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tb_users` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `ip_address` VARCHAR(45) NOT NULL,
  `username` VARCHAR(100) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `salt` VARCHAR(255) DEFAULT NULL,
  `email` VARCHAR(254) NOT NULL,
  `activation_selector` VARCHAR(255) DEFAULT NULL,
  `activation_code` VARCHAR(255) DEFAULT NULL,
  `forgotten_password_selector` VARCHAR(255) DEFAULT NULL,
  `forgotten_password_code` VARCHAR(255) DEFAULT NULL,
  `forgotten_password_time` INT(11) UNSIGNED DEFAULT NULL,
  `remember_selector` VARCHAR(255) DEFAULT NULL,
  `remember_code` VARCHAR(255) DEFAULT NULL,
  `created_on` INT(11) UNSIGNED NOT NULL,
  `last_login` INT(11) UNSIGNED DEFAULT NULL,
  `active` TINYINT(1) UNSIGNED DEFAULT 1,
  `first_name` VARCHAR(50) DEFAULT NULL,
  `last_name` VARCHAR(50) DEFAULT NULL,
  `company` VARCHAR(100) DEFAULT NULL,
  `phone` VARCHAR(20) DEFAULT NULL,
  `created_at` INT(11) UNSIGNED DEFAULT NULL,
  `created_by` INT(11) UNSIGNED DEFAULT NULL,
  `updated_at` INT(11) UNSIGNED DEFAULT NULL,
  `updated_by` INT(11) UNSIGNED DEFAULT NULL,
  `deleted_at` INT(11) UNSIGNED DEFAULT NULL,
  `deleted_by` INT(11) UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uc_email` (`email`),
  UNIQUE KEY `uc_username` (`username`),
  UNIQUE KEY `uc_activation_selector` (`activation_selector`),
  UNIQUE KEY `uc_forgotten_password_selector` (`forgotten_password_selector`),
  UNIQUE KEY `uc_remember_selector` (`remember_selector`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tb_users_groups` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) UNSIGNED NOT NULL,
  `group_id` MEDIUMINT(8) UNSIGNED NOT NULL,
  `created_at` INT(11) UNSIGNED DEFAULT NULL,
  `created_by` INT(11) UNSIGNED DEFAULT NULL,
  `updated_at` INT(11) UNSIGNED DEFAULT NULL,
  `updated_by` INT(11) UNSIGNED DEFAULT NULL,
  `deleted_at` INT(11) UNSIGNED DEFAULT NULL,
  `deleted_by` INT(11) UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uc_users_groups` (`user_id`, `group_id`),
  KEY `fk_users_groups_users1_idx` (`user_id`),
  KEY `fk_users_groups_groups1_idx` (`group_id`),
  CONSTRAINT `fk_users_groups_users1` FOREIGN KEY (`user_id`) REFERENCES `tb_users` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION,
  CONSTRAINT `fk_users_groups_groups1` FOREIGN KEY (`group_id`) REFERENCES `tb_groups` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tb_login_attempts` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `ip_address` VARCHAR(45) NOT NULL,
  `login` VARCHAR(100) NOT NULL,
  `time` INT(11) UNSIGNED DEFAULT NULL,
  `created_at` INT(11) UNSIGNED DEFAULT NULL,
  `created_by` INT(11) UNSIGNED DEFAULT NULL,
  `updated_at` INT(11) UNSIGNED DEFAULT NULL,
  `updated_by` INT(11) UNSIGNED DEFAULT NULL,
  `deleted_at` INT(11) UNSIGNED DEFAULT NULL,
  `deleted_by` INT(11) UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_ip_login` (`ip_address`, `login`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tb_kategori_bahan` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) UNSIGNED NOT NULL,
  `nama` VARCHAR(100) NOT NULL,
  `deskripsi` VARCHAR(255) DEFAULT NULL,
  `warna` VARCHAR(20) NOT NULL DEFAULT '#15803d',
  `created_at` INT(11) UNSIGNED DEFAULT NULL,
  `created_by` INT(11) UNSIGNED DEFAULT NULL,
  `updated_at` INT(11) UNSIGNED DEFAULT NULL,
  `updated_by` INT(11) UNSIGNED DEFAULT NULL,
  `deleted_at` INT(11) UNSIGNED DEFAULT NULL,
  `deleted_by` INT(11) UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_kategori_user_deleted` (`user_id`, `deleted_at`),
  CONSTRAINT `fk_kategori_user` FOREIGN KEY (`user_id`) REFERENCES `tb_users` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tb_bahan` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) UNSIGNED NOT NULL,
  `kategori_id` INT(11) UNSIGNED NOT NULL,
  `nama` VARCHAR(150) NOT NULL,
  `stok` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `satuan` VARCHAR(30) NOT NULL DEFAULT 'pcs',
  `stok_minimum` DECIMAL(10,2) NOT NULL DEFAULT 1.00,
  `tanggal_kedaluwarsa` DATE DEFAULT NULL,
  `lokasi_simpan` VARCHAR(50) NOT NULL DEFAULT 'Chiller',
  `foto_path` VARCHAR(255) DEFAULT NULL,
  `catatan` TEXT DEFAULT NULL,
  `created_at` INT(11) UNSIGNED DEFAULT NULL,
  `created_by` INT(11) UNSIGNED DEFAULT NULL,
  `updated_at` INT(11) UNSIGNED DEFAULT NULL,
  `updated_by` INT(11) UNSIGNED DEFAULT NULL,
  `deleted_at` INT(11) UNSIGNED DEFAULT NULL,
  `deleted_by` INT(11) UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_bahan_user_deleted` (`user_id`, `deleted_at`),
  KEY `idx_bahan_kategori` (`kategori_id`),
  KEY `idx_bahan_exp` (`tanggal_kedaluwarsa`),
  CONSTRAINT `fk_bahan_user` FOREIGN KEY (`user_id`) REFERENCES `tb_users` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION,
  CONSTRAINT `fk_bahan_kategori` FOREIGN KEY (`kategori_id`) REFERENCES `tb_kategori_bahan` (`id`) ON DELETE RESTRICT ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tb_stok_mutasi` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) UNSIGNED NOT NULL,
  `bahan_id` INT(11) UNSIGNED NOT NULL,
  `jenis` ENUM('masuk','keluar','pakai') NOT NULL DEFAULT 'pakai',
  `jumlah` DECIMAL(10,2) NOT NULL,
  `stok_sebelum` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `stok_sesudah` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `catatan` TEXT DEFAULT NULL,
  `created_at` INT(11) UNSIGNED DEFAULT NULL,
  `created_by` INT(11) UNSIGNED DEFAULT NULL,
  `updated_at` INT(11) UNSIGNED DEFAULT NULL,
  `updated_by` INT(11) UNSIGNED DEFAULT NULL,
  `deleted_at` INT(11) UNSIGNED DEFAULT NULL,
  `deleted_by` INT(11) UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_mutasi_user_deleted` (`user_id`, `deleted_at`),
  KEY `idx_mutasi_bahan` (`bahan_id`),
  CONSTRAINT `fk_mutasi_user` FOREIGN KEY (`user_id`) REFERENCES `tb_users` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION,
  CONSTRAINT `fk_mutasi_bahan` FOREIGN KEY (`bahan_id`) REFERENCES `tb_bahan` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tb_daftar_belanja` (
  `id` INT(11) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) UNSIGNED NOT NULL,
  `bahan_id` INT(11) UNSIGNED DEFAULT NULL,
  `nama_item` VARCHAR(150) NOT NULL,
  `jumlah_beli` DECIMAL(10,2) NOT NULL DEFAULT 1.00,
  `satuan` VARCHAR(30) NOT NULL DEFAULT 'pcs',
  `prioritas` ENUM('tinggi','sedang','rendah') NOT NULL DEFAULT 'sedang',
  `status` ENUM('belum','dibeli') NOT NULL DEFAULT 'belum',
  `catatan` TEXT DEFAULT NULL,
  `created_at` INT(11) UNSIGNED DEFAULT NULL,
  `created_by` INT(11) UNSIGNED DEFAULT NULL,
  `updated_at` INT(11) UNSIGNED DEFAULT NULL,
  `updated_by` INT(11) UNSIGNED DEFAULT NULL,
  `deleted_at` INT(11) UNSIGNED DEFAULT NULL,
  `deleted_by` INT(11) UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_belanja_user_deleted` (`user_id`, `deleted_at`),
  KEY `idx_belanja_bahan` (`bahan_id`),
  CONSTRAINT `fk_belanja_user` FOREIGN KEY (`user_id`) REFERENCES `tb_users` (`id`) ON DELETE CASCADE ON UPDATE NO ACTION,
  CONSTRAINT `fk_belanja_bahan` FOREIGN KEY (`bahan_id`) REFERENCES `tb_bahan` (`id`) ON DELETE SET NULL ON UPDATE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;

-- Seed Groups
INSERT INTO `tb_groups` (`id`, `name`, `description`, `created_at`, `created_by`) VALUES
(1, 'admin', 'Administrator Sistem', UNIX_TIMESTAMP(), 1),
(2, 'members', 'Pengguna Dapur', UNIX_TIMESTAMP(), 1);

-- Seed Users (Password: 'password')
INSERT INTO `tb_users` (`id`, `ip_address`, `username`, `password`, `email`, `created_on`, `active`, `first_name`, `last_name`, `phone`, `created_at`, `created_by`) VALUES
(1, '127.0.0.1', 'administrator', '$2y$10$Ql4jHhvfO5stivS15Hx8u.yKAyivmiwvCsao2lLNTqScYrE6H/6NK', 'admin@example.com', UNIX_TIMESTAMP(), 1, 'Chef', 'Admin', '081234567890', UNIX_TIMESTAMP(), 1),
(2, '127.0.0.1', 'chefdemo', '$2y$10$Ql4jHhvfO5stivS15Hx8u.yKAyivmiwvCsao2lLNTqScYrE6H/6NK', 'chef@example.com', UNIX_TIMESTAMP(), 1, 'Sari', 'Pratiwi', '081298765432', UNIX_TIMESTAMP(), 1);

INSERT INTO `tb_users_groups` (`id`, `user_id`, `group_id`, `created_at`, `created_by`) VALUES
(1, 1, 1, UNIX_TIMESTAMP(), 1),
(2, 2, 2, UNIX_TIMESTAMP(), 1);

-- Seed Kategori Bahan (User 1 & User 2)
INSERT INTO `tb_kategori_bahan` (`id`, `user_id`, `nama`, `deskripsi`, `warna`, `created_at`, `created_by`) VALUES
(1, 1, 'Sayuran & Buah', 'Sayuran hijau, umbi, dan buah segar', '#15803d', UNIX_TIMESTAMP(), 1),
(2, 1, 'Protein & Daging', 'Daging ayam, ikan, tahu, dan tempe', '#b91c1c', UNIX_TIMESTAMP(), 1),
(3, 1, 'Susu & Telur', 'Produk olahan susu, keju, dan telur', '#1d4ed8', UNIX_TIMESTAMP(), 1),
(4, 1, 'Bumbu & Saus', 'Bawang, cabai, kecap, dan saus masak', '#b45309', UNIX_TIMESTAMP(), 1),
(5, 1, 'Karbohidrat & Roti', 'Nasi, beras, roti, dan mie', '#6d28d9', UNIX_TIMESTAMP(), 1),
(6, 1, 'Minuman & Lainnya', 'Minuman dingin dan pelengkap harian', '#0f766e', UNIX_TIMESTAMP(), 1),
(7, 2, 'Sayuran Segar', 'Kategori khusus pengguna demo', '#15803d', UNIX_TIMESTAMP(), 2),
(8, 2, 'Lauk Harian', 'Protein dan lauk untuk demo member', '#b91c1c', UNIX_TIMESTAMP(), 2);

-- Seed Bahan Kulkas (User 1 - variasi aman, segera kedaluwarsa < 3 hari, kedaluwarsa, dan stok menipis)
INSERT INTO `tb_bahan` (`id`, `user_id`, `kategori_id`, `nama`, `stok`, `satuan`, `stok_minimum`, `tanggal_kedaluwarsa`, `lokasi_simpan`, `catatan`, `created_at`, `created_by`) VALUES
(1, 1, 1, 'Bayam Segar', 2.00, 'ikat', 1.00, DATE_ADD(CURDATE(), INTERVAL 1 DAY), 'Laci Sayur', 'Segera masak tumis atau sayur bening', UNIX_TIMESTAMP(), 1),
(2, 1, 2, 'Dada Ayam Fillet', 500.00, 'gram', 250.00, DATE_ADD(CURDATE(), INTERVAL 2 DAY), 'Chiller', 'Sudah dipotong dadu untuk tumisan', UNIX_TIMESTAMP(), 1),
(3, 1, 2, 'Tahu Putih', 4.00, 'buah', 2.00, CURDATE(), 'Chiller', 'Gunakan hari ini sebelum asam', UNIX_TIMESTAMP(), 1),
(4, 1, 3, 'Susu UHT Full Cream', 1.00, 'liter', 1.00, DATE_SUB(CURDATE(), INTERVAL 2 DAY), 'Rak Pintu', 'Periksa bau sebelum dikonsumsi', UNIX_TIMESTAMP(), 1),
(5, 1, 5, 'Roti Tawar Gandum', 1.00, 'bungkus', 1.00, DATE_SUB(CURDATE(), INTERVAL 1 DAY), 'Pantry', 'Lewat batas simpan', UNIX_TIMESTAMP(), 1),
(6, 1, 3, 'Telur Ayam Negeri', 10.00, 'butir', 4.00, DATE_ADD(CURDATE(), INTERVAL 12 DAY), 'Rak Pintu', 'Simpan di rak telur utama', UNIX_TIMESTAMP(), 1),
(7, 1, 4, 'Bawang Putih', 2.00, 'siung', 5.00, DATE_ADD(CURDATE(), INTERVAL 20 DAY), 'Pantry', 'Stok menipis, perlu beli ulang', UNIX_TIMESTAMP(), 1),
(8, 1, 4, 'Bawang Merah', 8.00, 'siung', 4.00, DATE_ADD(CURDATE(), INTERVAL 18 DAY), 'Pantry', 'Stok cukup untuk minggu ini', UNIX_TIMESTAMP(), 1),
(9, 1, 4, 'Kecap Manis', 0.00, 'botol', 1.00, DATE_ADD(CURDATE(), INTERVAL 90 DAY), 'Rak Pintu', 'Habis terpakai kemarin', UNIX_TIMESTAMP(), 1),
(10, 1, 1, 'Tomat Merah', 2.00, 'buah', 4.00, DATE_ADD(CURDATE(), INTERVAL 4 DAY), 'Laci Sayur', 'Stok di bawah batas minimum', UNIX_TIMESTAMP(), 1),
(11, 1, 1, 'Wortel Organik', 4.00, 'buah', 2.00, DATE_ADD(CURDATE(), INTERVAL 7 DAY), 'Laci Sayur', 'Cocok untuk sup atau capcay', UNIX_TIMESTAMP(), 1),
(12, 1, 2, 'Tempe Kedelai', 2.00, 'papan', 1.00, DATE_ADD(CURDATE(), INTERVAL 3 DAY), 'Chiller', 'Bisa digoreng atau ditumis', UNIX_TIMESTAMP(), 1),
(13, 2, 7, 'Kangkung Organik', 2.00, 'ikat', 1.00, DATE_ADD(CURDATE(), INTERVAL 2 DAY), 'Laci Sayur', 'Data demo user member', UNIX_TIMESTAMP(), 2);

-- Seed Mutasi Stok
INSERT INTO `tb_stok_mutasi` (`id`, `user_id`, `bahan_id`, `jenis`, `jumlah`, `stok_sebelum`, `stok_sesudah`, `catatan`, `created_at`, `created_by`) VALUES
(1, 1, 6, 'masuk', 12.00, 0.00, 12.00, 'Belanja mingguan pasar pagi', UNIX_TIMESTAMP() - 172800, 1),
(2, 1, 6, 'pakai', 2.00, 12.00, 10.00, 'Masak telur dadar sarapan', UNIX_TIMESTAMP() - 86400, 1),
(3, 1, 9, 'masuk', 1.00, 0.00, 1.00, 'Stok botol baru', UNIX_TIMESTAMP() - 259200, 1),
(4, 1, 9, 'pakai', 1.00, 1.00, 0.00, 'Habis untuk semur ayam', UNIX_TIMESTAMP() - 43200, 1),
(5, 1, 2, 'masuk', 500.00, 0.00, 500.00, 'Pembelian dada ayam segar', UNIX_TIMESTAMP() - 129600, 1),
(6, 1, 7, 'keluar', 3.00, 5.00, 2.00, 'Dipakai bumbu tumis sayuran', UNIX_TIMESTAMP() - 21600, 1);

-- Seed Daftar Belanja
INSERT INTO `tb_daftar_belanja` (`id`, `user_id`, `bahan_id`, `nama_item`, `jumlah_beli`, `satuan`, `prioritas`, `status`, `catatan`, `created_at`, `created_by`) VALUES
(1, 1, 9, 'Kecap Manis', 2.00, 'botol', 'tinggi', 'belum', 'Stok habis di rak pintu', UNIX_TIMESTAMP() - 36000, 1),
(2, 1, 7, 'Bawang Putih', 10.00, 'siung', 'tinggi', 'belum', 'Stok tinggal 2 siung', UNIX_TIMESTAMP() - 18000, 1),
(3, 1, 10, 'Tomat Merah', 6.00, 'buah', 'sedang', 'belum', 'Untuk stok sayur dan sambal', UNIX_TIMESTAMP() - 7200, 1),
(4, 1, 6, 'Telur Ayam Negeri', 10.00, 'butir', 'rendah', 'dibeli', 'Sudah dibeli di warung', UNIX_TIMESTAMP() - 172800, 1);
