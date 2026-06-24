-- ============================================
-- E-Clinic Database Schema
-- Import via phpMyAdmin: create DB `eclinic`, then import this file
-- ============================================

CREATE DATABASE IF NOT EXISTS `eclinic` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `eclinic`;

-- USERS (multi-role)
CREATE TABLE IF NOT EXISTS `users` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nik` VARCHAR(32) UNIQUE,
  `nama` VARCHAR(120) NOT NULL,
  `email` VARCHAR(120) UNIQUE NOT NULL,
  `no_hp` VARCHAR(20),
  `tgl_lahir` DATE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('pasien','dokter','resepsionis','apoteker') NOT NULL,
  `spesialis` VARCHAR(80) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- JADWAL DOKTER
CREATE TABLE IF NOT EXISTS `jadwal_dokter` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `dokter_id` INT NOT NULL,
  `hari` ENUM('Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu') NOT NULL,
  `jam_mulai` TIME NOT NULL,
  `jam_selesai` TIME NOT NULL,
  `kuota` INT DEFAULT 10,
  FOREIGN KEY (`dokter_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- BOOKING / APPOINTMENT
CREATE TABLE IF NOT EXISTS `appointments` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `kode_tiket` VARCHAR(20) UNIQUE NOT NULL,
  `pasien_id` INT NOT NULL,
  `dokter_id` INT NOT NULL,
  `tgl_kunjungan` DATE NOT NULL,
  `jam` TIME NOT NULL,
  `keluhan` TEXT,
  `status` ENUM('booked','arrived','in_consult','done','cancelled') DEFAULT 'booked',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`pasien_id`) REFERENCES `users`(`id`),
  FOREIGN KEY (`dokter_id`) REFERENCES `users`(`id`)
) ENGINE=InnoDB;

-- REKAM MEDIS
CREATE TABLE IF NOT EXISTS `rekam_medis` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `appointment_id` INT NOT NULL,
  `pasien_id` INT NOT NULL,
  `dokter_id` INT NOT NULL,
  `anamnesa` TEXT,
  `diagnosa` TEXT,
  `tindakan` TEXT,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`appointment_id`) REFERENCES `appointments`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- OBAT
CREATE TABLE IF NOT EXISTS `obat` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `kode` VARCHAR(30) UNIQUE NOT NULL,
  `nama` VARCHAR(120) NOT NULL,
  `satuan` VARCHAR(20) DEFAULT 'pcs',
  `harga` DECIMAL(12,2) DEFAULT 0,
  `stok` INT DEFAULT 0,
  `stok_min` INT DEFAULT 5
) ENGINE=InnoDB;

-- RESEP DIGITAL
CREATE TABLE IF NOT EXISTS `resep` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `rekam_medis_id` INT NOT NULL,
  `status` ENUM('baru','disiapkan','siap','diserahkan') DEFAULT 'baru',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`rekam_medis_id`) REFERENCES `rekam_medis`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS `resep_item` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `resep_id` INT NOT NULL,
  `obat_id` INT NOT NULL,
  `qty` INT NOT NULL,
  `aturan_pakai` VARCHAR(120),
  FOREIGN KEY (`resep_id`) REFERENCES `resep`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`obat_id`) REFERENCES `obat`(`id`)
) ENGINE=InnoDB;

-- TAGIHAN
CREATE TABLE IF NOT EXISTS `tagihan` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `appointment_id` INT NOT NULL,
  `biaya_konsultasi` DECIMAL(12,2) DEFAULT 0,
  `biaya_obat` DECIMAL(12,2) DEFAULT 0,
  `total` DECIMAL(12,2) DEFAULT 0,
  `metode` ENUM('tunai','non_tunai') DEFAULT 'tunai',
  `status` ENUM('belum_bayar','lunas') DEFAULT 'belum_bayar',
  `paid_at` TIMESTAMP NULL,
  FOREIGN KEY (`appointment_id`) REFERENCES `appointments`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ============================================
-- SEED DATA
-- Password default semua akun: "password"
-- hash: $2y$10$e0NRzM7sJ6JmJfQy5LkX0eYwQ0aJ7zZ8Vk3wQbF6bN4mB1l7C1Sxq
-- ============================================
INSERT INTO `users` (`nik`,`nama`,`email`,`no_hp`,`tgl_lahir`,`password`,`role`,`spesialis`) VALUES
('3201010101010001','Admin Resepsionis','admin@eclinic.test','08110000001','1990-01-01','$2y$10$e0NRzM7sJ6JmJfQy5LkX0eYwQ0aJ7zZ8Vk3wQbF6bN4mB1l7C1Sxq','resepsionis',NULL),
('3201010101010002','dr. Andi Pratama','dokter@eclinic.test','08110000002','1985-05-10','$2y$10$e0NRzM7sJ6JmJfQy5LkX0eYwQ0aJ7zZ8Vk3wQbF6bN4mB1l7C1Sxq','dokter','Umum'),
('3201010101010003','dr. Sari Wijaya','dokter2@eclinic.test','08110000003','1987-08-22','$2y$10$e0NRzM7sJ6JmJfQy5LkX0eYwQ0aJ7zZ8Vk3wQbF6bN4mB1l7C1Sxq','dokter','Anak'),
('3201010101010004','Apt. Budi Santoso','apoteker@eclinic.test','08110000004','1988-03-15','$2y$10$e0NRzM7sJ6JmJfQy5LkX0eYwQ0aJ7zZ8Vk3wQbF6bN4mB1l7C1Sxq','apoteker',NULL),
('3201010101010005','Pasien Demo','pasien@eclinic.test','08110000005','1995-07-20','$2y$10$e0NRzM7sJ6JmJfQy5LkX0eYwQ0aJ7zZ8Vk3wQbF6bN4mB1l7C1Sxq','pasien',NULL);

INSERT INTO `jadwal_dokter` (`dokter_id`,`hari`,`jam_mulai`,`jam_selesai`,`kuota`) VALUES
(2,'Senin','08:00:00','12:00:00',10),
(2,'Rabu','08:00:00','12:00:00',10),
(2,'Jumat','14:00:00','17:00:00',8),
(3,'Selasa','09:00:00','13:00:00',10),
(3,'Kamis','09:00:00','13:00:00',10);

INSERT INTO `obat` (`kode`,`nama`,`satuan`,`harga`,`stok`,`stok_min`) VALUES
('OBT001','Paracetamol 500mg','tablet',500,200,20),
('OBT002','Amoxicillin 500mg','kapsul',1500,150,20),
('OBT003','OBH Syrup 100ml','botol',12000,30,5),
('OBT004','Vitamin C 1000mg','tablet',2000,80,10),
('OBT005','Antasida Doen','tablet',700,60,10);
