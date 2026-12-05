-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Server version: 8.0.30
-- PHP Version: 8.3

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_toko_parfum`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE IF NOT EXISTS `admin` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `admin` (`id`, `username`, `password`, `nama_lengkap`) VALUES
(1, 'admintp', 'HMNS Alpha', 'Admin Toko Parfum');

-- --------------------------------------------------------

--
-- Table structure for table `members`
--

CREATE TABLE IF NOT EXISTS `members` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `no_telepon` varchar(15) NOT NULL,
  `alamat` text NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Password untuk kedua akun demo member: member123
INSERT INTO `members` (`id`, `nama_lengkap`, `email`, `password`, `no_telepon`, `alamat`) VALUES
(1, 'Imanuel Valen', 'member@tomorrowparfum.com', '$2y$10$AsBWOXIVNtvfStINLwb0V.e/xcoVIhsU1QrlFxHGBjPToiEVN/32K', '081234567890', 'Jl. Bukit Soka No. 123, Salatiga'),
(2, 'Felix Darmasaputra', 'felix@tomorrowparfum.com', '$2y$10$AsBWOXIVNtvfStINLwb0V.e/xcoVIhsU1QrlFxHGBjPToiEVN/32K', '081298765432', 'Jl. Diponegoro No. 45, Salatiga');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE IF NOT EXISTS `produk` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_parfum` varchar(100) NOT NULL,
  `merk` varchar(50) NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `stok` int NOT NULL DEFAULT '0',
  `deskripsi` text,
  `kategori` varchar(30) DEFAULT NULL,
  `gambar_url` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `produk` (`id`, `nama_parfum`, `merk`, `harga`, `stok`, `deskripsi`, `kategori`, `gambar_url`) VALUES
(1, 'God Of Love', 'Heaven Scent', '185000.00', 15, 'Aroma floral dan woody yang elegan dan memikat, cocok untuk acara malam hari dan formal.', 'Best Seller', 'Heaven Scent - God Of Love.jpg'),
(2, 'Her', 'Heaven Scent', '165000.00', 20, 'Aroma manis buah berry dan vanilla lembut, memberikan kesan segar, feminin, dan elegan.', 'Reguler', 'Heaven cent-her.jpg'),
(3, 'Lotion Potion', 'The Body Tale', '195000.00', 10, 'Perpaduan aroma citrus segar dan musk menenangkan untuk kesegaran tubuh sepanjang hari.', 'New Release', 'The Body Tale - Lotion Potion.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `transaksi`
--

CREATE TABLE IF NOT EXISTS `transaksi` (
  `id` int NOT NULL AUTO_INCREMENT,
  `member_id` bigint unsigned DEFAULT NULL,
  `kode_pesanan` varchar(20) DEFAULT NULL,
  `nama_pelanggan` varchar(100) NOT NULL,
  `no_telepon` varchar(15) NOT NULL,
  `alamat_pengiriman` text NOT NULL,
  `total_bayar` decimal(10,2) DEFAULT NULL,
  `metode_pembayaran` varchar(50) DEFAULT NULL,
  `status` enum('pending','diproses','selesai','batal') DEFAULT 'pending',
  `notif_user` tinyint(1) NOT NULL DEFAULT '0',
  `tanggal` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_pesanan` (`kode_pesanan`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `transaksi` (`id`, `member_id`, `kode_pesanan`, `nama_pelanggan`, `no_telepon`, `alamat_pengiriman`, `total_bayar`, `metode_pembayaran`, `status`, `notif_user`, `tanggal`) VALUES
(1, 1, 'TP-DEMO1', 'Imanuel Valen', '081234567890', 'Jl. Bukit Soka No. 123, Salatiga', '185000.00', 'Transfer Bank BCA', 'selesai', 0, '2026-12-01 10:00:00'),
(2, 1, 'TP-DEMO2', 'Imanuel Valen', '081234567890', 'Jl. Bukit Soka No. 123, Salatiga', '360000.00', 'GoPay', 'diproses', 1, '2026-12-03 14:30:00');

-- --------------------------------------------------------

--
-- Table structure for table `detail_transaksi`
--

CREATE TABLE IF NOT EXISTS `detail_transaksi` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `transaksi_id` bigint unsigned NOT NULL,
  `produk_id` bigint unsigned DEFAULT NULL,
  `nama_parfum` varchar(100) NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `qty` int unsigned NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

INSERT INTO `detail_transaksi` (`id`, `transaksi_id`, `produk_id`, `nama_parfum`, `harga`, `qty`, `subtotal`) VALUES
(1, 1, 1, 'God Of Love', '185000.00', 1, '185000.00'),
(2, 2, 2, 'Her', '165000.00', 1, '165000.00'),
(3, 2, 3, 'Lotion Potion', '195000.00', 1, '195000.00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
