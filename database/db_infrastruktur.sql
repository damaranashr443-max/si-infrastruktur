-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.4.3 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table db_infrastruktur.aset_infrastruktur
DROP TABLE IF EXISTS `aset_infrastruktur`;
CREATE TABLE IF NOT EXISTS `aset_infrastruktur` (
  `id_aset` int NOT NULL AUTO_INCREMENT,
  `kode_aset` varchar(30) NOT NULL,
  `nama_aset` varchar(100) NOT NULL,
  `kategori` enum('Kelistrikan','Jaringan','Pendingin/AC','Multimedia','Bangunan') NOT NULL,
  `id_lokasi` int NOT NULL,
  `kondisi` enum('Baik','Rusak Ringan','Rusak Berat') DEFAULT 'Baik',
  `tgl_pasang` date DEFAULT NULL,
  PRIMARY KEY (`id_aset`),
  UNIQUE KEY `kode_aset` (`kode_aset`),
  KEY `fk_aset_lokasi` (`id_lokasi`),
  CONSTRAINT `fk_aset_lokasi` FOREIGN KEY (`id_lokasi`) REFERENCES `lokasi` (`id_lokasi`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table db_infrastruktur.aset_infrastruktur: ~6 rows (approximately)
INSERT INTO `aset_infrastruktur` (`id_aset`, `kode_aset`, `nama_aset`, `kategori`, `id_lokasi`, `kondisi`, `tgl_pasang`) VALUES
	(1, 'INF-AC-001', 'AC Central Daikin 2 PK - Lab Pemrograman', 'Pendingin/AC', 2, 'Rusak Ringan', '2024-02-15'),
	(2, 'INF-NET-002', 'Router Mikrotik CCR1036 - Ruang Server', 'Jaringan', 1, 'Baik', '2024-01-10'),
	(3, 'INF-MUL-003', 'Proyektor Epson EB-X500 - Ruang 302', 'Multimedia', 3, 'Rusak Berat', '2023-08-20'),
	(4, 'INF-ELC-004', 'Panel Distribusi Listrik Utama (MDP)', 'Kelistrikan', 5, 'Baik', '2023-05-12'),
	(5, 'INF-NET-005', 'Access Point UniFi U6 Pro - Aula Utama', 'Jaringan', 4, 'Baik', '2025-01-18'),
	(6, 'INF-BGN-006', 'Pintu Kaca Otomatis Lobi Utama', 'Bangunan', 1, 'Rusak Ringan', '2023-11-05');

-- Dumping structure for table db_infrastruktur.laporan_maintenance
DROP TABLE IF EXISTS `laporan_maintenance`;
CREATE TABLE IF NOT EXISTS `laporan_maintenance` (
  `id_laporan` int NOT NULL AUTO_INCREMENT,
  `id_aset` int NOT NULL,
  `id_user` int NOT NULL,
  `tgl_lapor` date NOT NULL,
  `deskripsi_kerusakan` text NOT NULL,
  `status_perbaikan` enum('Pending','Proses','Selesai') DEFAULT 'Pending',
  `biaya_perbaikan` decimal(12,2) DEFAULT '0.00',
  PRIMARY KEY (`id_laporan`),
  KEY `fk_laporan_aset` (`id_aset`),
  KEY `fk_laporan_user` (`id_user`),
  CONSTRAINT `fk_laporan_aset` FOREIGN KEY (`id_aset`) REFERENCES `aset_infrastruktur` (`id_aset`) ON DELETE CASCADE,
  CONSTRAINT `fk_laporan_user` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table db_infrastruktur.laporan_maintenance: ~4 rows (approximately)
INSERT INTO `laporan_maintenance` (`id_laporan`, `id_aset`, `id_user`, `tgl_lapor`, `deskripsi_kerusakan`, `status_perbaikan`, `biaya_perbaikan`) VALUES
	(1, 1, 2, '2026-11-25', 'AC kurang dingin dan air menetes dari unit indoor saat jam kuliah siang.', 'Proses', 350000.00),
	(2, 3, 4, '2026-11-27', 'Lampu proyektor mati total dan muncul indikator merah berkedip.', 'Pending', 0.00),
	(3, 6, 2, '2026-11-28', 'Sensor gerak pintu lobi lambat merespons dan rel bawah agak macet.', 'Pending', 0.00),
	(4, 2, 4, '2026-11-10', 'Pemeliharaan rutin pembersihan debu fan router dan update firmware.', 'Selesai', 150000.00);

-- Dumping structure for table db_infrastruktur.lokasi
DROP TABLE IF EXISTS `lokasi`;
CREATE TABLE IF NOT EXISTS `lokasi` (
  `id_lokasi` int NOT NULL AUTO_INCREMENT,
  `nama_gedung` varchar(100) NOT NULL,
  `lantai` varchar(20) NOT NULL,
  `keterangan` text,
  PRIMARY KEY (`id_lokasi`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table db_infrastruktur.lokasi: ~5 rows (approximately)
INSERT INTO `lokasi` (`id_lokasi`, `nama_gedung`, `lantai`, `keterangan`) VALUES
	(1, 'Gedung Utama FTII', 'Lantai 1', 'Area Lobi, Ruang Tata Usaha, dan Ruang Server Utama'),
	(2, 'Gedung Utama FTII', 'Lantai 2', 'Ruang Kelas 201 - 206 dan Laboratorium Pemrograman'),
	(3, 'Gedung Utama FTII', 'Lantai 3', 'Ruang Kelas 301 - 305 dan Laboratorium Jaringan'),
	(4, 'Gedung Rektorat', 'Lantai 1', 'Aula Pertemuan Utama dan Ruang Rapat Pimpinan'),
	(5, 'Area Parkir & Taman', 'Ground', 'Pos Keamanan Gerbang Utama dan Panel Listrik Induk');

-- Dumping structure for table db_infrastruktur.users
DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id_user` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','teknisi') NOT NULL,
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table db_infrastruktur.users: ~3 rows (approximately)
INSERT INTO `users` (`id_user`, `nama`, `username`, `password`, `role`) VALUES
	(1, 'Mukholil Damar Anashr', 'damar', 'e10adc3949ba59abbe56e057f20f883e', 'admin'),
	(2, 'Putri Dwi Restu Setyaningrum', 'putri', 'e10adc3949ba59abbe56e057f20f883e', 'admin'),
	(3, 'Fauzan Akmal', 'fauzan', 'e10adc3949ba59abbe56e057f20f883e', 'teknisi'),
	(4, 'Muhammad Iqbal Raditya', 'iqbal', 'e10adc3949ba59abbe56e057f20f883e', 'teknisi');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
