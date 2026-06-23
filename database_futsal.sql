-- --------------------------------------------------------
-- Database: db_futsal
-- --------------------------------------------------------

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS=0;

-- Tabel users
CREATE TABLE IF NOT EXISTS `users` (
  `id_user` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `no_hp` varchar(15) DEFAULT NULL,
  `role` enum('admin','pelanggan') DEFAULT 'pelanggan',
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Admin default (password: admin123)
INSERT INTO `users` (`nama`, `email`, `password`, `role`) VALUES
('Administrator', 'admin@futsalku.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Tabel lapangan
CREATE TABLE IF NOT EXISTS `lapangan` (
  `id_lapangan` int NOT NULL AUTO_INCREMENT,
  `nama_lapangan` varchar(100) NOT NULL,
  `jenis_lapangan` varchar(50) DEFAULT NULL,
  `harga_per_jam` int NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `status` enum('tersedia','maintenance') DEFAULT 'tersedia',
  PRIMARY KEY (`id_lapangan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `lapangan` (`nama_lapangan`, `jenis_lapangan`, `harga_per_jam`, `deskripsi`, `status`) VALUES
('Lapangan A', 'Vinyl', 100000, 'Lapangan futsal dengan lantai vinyl berkualitas tinggi, dilengkapi lampu LED.', 'tersedia'),
('Lapangan B', 'Rumput Sintetis', 120000, 'Lapangan futsal rumput sintetis premium, cocok untuk latihan dan pertandingan.', 'tersedia'),
('Lapangan C', 'Vinyl', 90000, 'Lapangan futsal vinyl standar, harga terjangkau untuk latihan harian.', 'tersedia');

-- Tabel booking
CREATE TABLE IF NOT EXISTS `booking` (
  `id_booking` int NOT NULL AUTO_INCREMENT,
  `id_user` int NOT NULL,
  `id_lapangan` int NOT NULL,
  `tanggal` date NOT NULL,
  `jam_mulai` time NOT NULL,
  `jam_selesai` time NOT NULL,
  `total_harga` int DEFAULT NULL,
  `status` enum('pending','disetujui','selesai','dibatalkan') DEFAULT 'pending',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_booking`),
  KEY `id_user` (`id_user`),
  KEY `id_lapangan` (`id_lapangan`),
  CONSTRAINT `booking_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`),
  CONSTRAINT `booking_ibfk_2` FOREIGN KEY (`id_lapangan`) REFERENCES `lapangan` (`id_lapangan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Tabel pembayaran
CREATE TABLE IF NOT EXISTS `pembayaran` (
  `id_pembayaran` int NOT NULL AUTO_INCREMENT,
  `id_booking` int NOT NULL,
  `jumlah_bayar` int NOT NULL,
  `metode_bayar` enum('transfer','tunai','qris') DEFAULT 'transfer',
  `bukti_bayar` varchar(255) DEFAULT NULL,
  `status_bayar` enum('menunggu','lunas','gagal') DEFAULT 'menunggu',
  `tanggal_bayar` timestamp DEFAULT CURRENT_TIMESTAMP,
  `catatan` text DEFAULT NULL,
  PRIMARY KEY (`id_pembayaran`),
  KEY `id_booking` (`id_booking`),
  CONSTRAINT `pembayaran_ibfk_1` FOREIGN KEY (`id_booking`) REFERENCES `booking` (`id_booking`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

SET FOREIGN_KEY_CHECKS=1;
