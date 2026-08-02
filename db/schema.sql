-- SIMRS (Sistem Informasi Rumah Sakit) Database Schema & Seed Data
-- Target Engine: MySQL 8.0 / MariaDB

CREATE DATABASE IF NOT EXISTS `simrs_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `simrs_db`;

-- --------------------------------------------------------
-- 1. Table structure for table `users`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `pembayaran`;
DROP TABLE IF EXISTS `resep_detail`;
DROP TABLE IF EXISTS `rekam_medis`;
DROP TABLE IF EXISTS `obat`;
DROP TABLE IF EXISTS `dokter`;
DROP TABLE IF EXISTS `pasien`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id_user` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `nama_lengkap` VARCHAR(100) NOT NULL,
  `role` ENUM('admin', 'dokter', 'kasir', 'pimpinan') NOT NULL DEFAULT 'admin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- 2. Table structure for table `pasien`
-- --------------------------------------------------------
CREATE TABLE `pasien` (
  `id_pasien` INT AUTO_INCREMENT PRIMARY KEY,
  `no_rm` VARCHAR(20) NOT NULL UNIQUE,
  `nama_pasien` VARCHAR(100) NOT NULL,
  `tgl_lahir` DATE NOT NULL,
  `jenis_kelamin` ENUM('L', 'P') NOT NULL,
  `alamat` TEXT,
  `no_telepon` VARCHAR(15),
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- 3. Table structure for table `dokter`
-- --------------------------------------------------------
CREATE TABLE `dokter` (
  `id_dokter` INT AUTO_INCREMENT PRIMARY KEY,
  `nama_dokter` VARCHAR(100) NOT NULL,
  `spesialisasi` VARCHAR(50) NOT NULL,
  `no_telepon` VARCHAR(15),
  `jadwal_praktik` VARCHAR(100)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- 4. Table structure for table `obat`
-- --------------------------------------------------------
CREATE TABLE `obat` (
  `id_obat` INT AUTO_INCREMENT PRIMARY KEY,
  `kode_obat` VARCHAR(20) NOT NULL UNIQUE,
  `nama_obat` VARCHAR(100) NOT NULL,
  `kategori` VARCHAR(50) NOT NULL,
  `stok` INT NOT NULL DEFAULT 0,
  `harga` DECIMAL(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- 5. Table structure for table `rekam_medis`
-- --------------------------------------------------------
CREATE TABLE `rekam_medis` (
  `id_rekam_medis` INT AUTO_INCREMENT PRIMARY KEY,
  `id_pasien` INT NOT NULL,
  `id_dokter` INT NOT NULL,
  `tgl_periksa` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `keluhan` TEXT,
  `diagnosa` TEXT,
  `biaya_dokter` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  CONSTRAINT `fk_rekam_medis_pasien` FOREIGN KEY (`id_pasien`) REFERENCES `pasien` (`id_pasien`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_rekam_medis_dokter` FOREIGN KEY (`id_dokter`) REFERENCES `dokter` (`id_dokter`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- 6. Table structure for table `resep_detail`
-- --------------------------------------------------------
CREATE TABLE `resep_detail` (
  `id_resep` INT AUTO_INCREMENT PRIMARY KEY,
  `id_rekam_medis` INT NOT NULL,
  `id_obat` INT NOT NULL,
  `jumlah` INT NOT NULL,
  `aturan_pakai` VARCHAR(100) NOT NULL,
  `subtotal` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  CONSTRAINT `fk_resep_detail_rekam_medis` FOREIGN KEY (`id_rekam_medis`) REFERENCES `rekam_medis` (`id_rekam_medis`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_resep_detail_obat` FOREIGN KEY (`id_obat`) REFERENCES `obat` (`id_obat`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- 7. Table structure for table `pembayaran`
-- --------------------------------------------------------
CREATE TABLE `pembayaran` (
  `id_pembayaran` INT AUTO_INCREMENT PRIMARY KEY,
  `no_pembayaran` VARCHAR(30) NOT NULL UNIQUE,
  `id_rekam_medis` INT NOT NULL,
  `total_bayar` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  `status_pembayaran` ENUM('Belum Lunas', 'Lunas') NOT NULL DEFAULT 'Belum Lunas',
  `tgl_pembayaran` DATETIME NULL,
  CONSTRAINT `fk_pembayaran_rekam_medis` FOREIGN KEY (`id_rekam_medis`) REFERENCES `rekam_medis` (`id_rekam_medis`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ========================================================
-- SEED DATA
-- ========================================================

-- Insert Default Admin & Pimpinan User (password: admin123)
INSERT INTO `users` (`id_user`, `username`, `password`, `nama_lengkap`, `role`) VALUES
(1, 'admin', '$2y$10$s/xQsYE9Qk9HfLwz7yd1xuhhMGcmkttubQuVo7XXBbOSr/LxQzurq', 'Administrator System', 'admin'),
(2, 'pimpinan', '$2y$10$s/xQsYE9Qk9HfLwz7yd1xuhhMGcmkttubQuVo7XXBbOSr/LxQzurq', 'Direktur Pimpinan RS', 'pimpinan');

