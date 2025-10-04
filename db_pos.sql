-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Sep 11, 2025 at 09:27 PM
-- Server version: 9.1.0
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_pos`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
CREATE TABLE IF NOT EXISTS `admins` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `username` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `role` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_delete` int NOT NULL DEFAULT '0' COMMENT '1 = Tidak muncul di data dan tidak bisa dipakai | 0 = Muncul dan bisa dipakai',
  `created_by` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_by` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `admins_username_IDX` (`username`) USING BTREE,
  KEY `admins_role_IDX` (`role`) USING BTREE,
  KEY `admins_is_delete_IDX` (`is_delete`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `nama`, `username`, `password`, `role`, `is_delete`, `created_by`, `created_at`, `updated_by`, `updated_at`) VALUES
(1, 'Administrator', 'admin', '$2y$10$/j3mDbDmceEdlGWddMKe7e4AaoVnNa5BsBjSsvf4uERbLXsbaGzVS', 'ADMIN', 0, 'Sistem', '2025-08-29 07:01:08', 'Sistem', '2025-09-10 13:21:52'),
(2, 'User', 'user', '$2y$10$xNOzlnIyB7E6iu66UlYRrONElA3QoKpHSvN1LTDSFt9qDBonQFhqm', 'ADMIN', 0, 'Sistem', '2025-08-29 07:01:08', 'Sistem', '2025-08-29 07:01:08'),
(3, 'Syifa Fitri', 'fitri123', '$2y$10$SaS2DE.9ZUCEZKU07CVTOu6jIFg5W8MZ6HiCWD7u4QiM5OXJ398Um', 'ADMIN', 0, 'Sistem', '2025-08-30 11:43:37', 'Sistem', '2025-09-10 11:20:04'),
(4, 'Heheh', 'heheh', '$2y$10$Z//lJwDzHiep7WmX.p5VS.UeQMza3d3CJJITnGKGeNzrA0L1fR9K6', 'ADMIN', 1, 'hehe', '0000-00-00 00:00:00', 'Sistem', '2025-09-08 11:49:10'),
(5, 'Hehe', 'hehe', '$2y$10$k8Ae/XO16zqQOkb5P651meGcoAAzGvK.pVlFeKBWaSfej5mUVsQBC', 'ADMIN', 1, 'Sistem', '2025-09-08 11:49:30', 'Sistem', '2025-09-10 15:03:03'),
(6, 'Nazi', 'UN', '$2y$10$e4SrAEBnQxfXSt4ZWetVcuXRjUshuGz.Hafy5..SlFzedxikfI6QK', 'ADMIN', 1, NULL, NULL, 'Sistem', '2025-09-10 14:13:18'),
(7, '232', 'et4', '$2y$10$MrQJVO.9JVXtQFPUiwdOcuBU.H3kWBWNzBtx4OVfMPXjdHsk8P6Xu', 'ADMIN', 1, 'Sistem', '2025-09-10 13:37:17', 'Sistem', '2025-09-10 13:37:30');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

DROP TABLE IF EXISTS `customers`;
CREATE TABLE IF NOT EXISTS `customers` (
  `customer_id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `alamat` varchar(100) NOT NULL,
  `total_order` int NOT NULL,
  PRIMARY KEY (`customer_id`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`customer_id`, `nama`, `alamat`, `total_order`) VALUES
(1, 'Arina', 'Kendal', 5),
(2, 'Miftah', 'Sragen', 7),
(3, 'Ucup', 'Bandung', 10);

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

DROP TABLE IF EXISTS `kategori`;
CREATE TABLE IF NOT EXISTS `kategori` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_kategori` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_aktif` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `created_by` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `kategori_is_aktif_IDX` (`is_aktif`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`, `is_aktif`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
(1, 'makanan', 1, NULL, NULL, NULL, NULL),
(2, 'minuman', 1, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `order`
--

DROP TABLE IF EXISTS `order`;
CREATE TABLE IF NOT EXISTS `order` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nonota` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tgl` date DEFAULT NULL,
  `id_customer` int DEFAULT NULL,
  `nama_customer` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `id_kasir` int DEFAULT NULL,
  `nama_kasir` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `total_qty` int NOT NULL DEFAULT '0',
  `total_harga` double DEFAULT '0',
  `total` double NOT NULL DEFAULT '0',
  `bayar` double NOT NULL DEFAULT '0',
  `is_completed` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `created_by` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_id_customer_IDX` (`id_customer`) USING BTREE,
  KEY `order_nama_customer_IDX` (`nama_customer`) USING BTREE,
  KEY `order_id_kasir_IDX` (`id_kasir`) USING BTREE,
  KEY `order_nama_kasir_IDX` (`nama_kasir`) USING BTREE,
  KEY `order_is_completed_IDX` (`is_completed`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order`
--

INSERT INTO `order` (`id`, `nonota`, `tgl`, `id_customer`, `nama_customer`, `id_kasir`, `nama_kasir`, `total_qty`, `total_harga`, `total`, `bayar`, `is_completed`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
(1, 'ORD-20250910160329', '2025-09-10', 3, 'Ucup', NULL, NULL, 3, 0, 22500, 25000, 1, '2025-09-10 09:03:29', 'admin', '2025-09-10 09:03:29', 'admin'),
(2, 'ORD-20250910160717', '2025-09-10', 3, 'Ucup', NULL, NULL, 3, 0, 20000, 20000, 1, '2025-09-10 09:07:17', 'admin', '2025-09-10 09:07:17', 'admin'),
(3, 'ORD-20250910160800', '2025-09-10', 3, 'Ucup', NULL, NULL, 2, 0, 14000, 15000, 1, '2025-09-10 09:08:00', 'admin', '2025-09-10 09:08:00', 'admin'),
(4, 'ORD-20250910160942', '2025-09-10', 3, 'Ucup', NULL, NULL, 2, 0, 14000, 15000, 1, '2025-09-10 09:09:42', 'admin', '2025-09-10 09:09:42', 'admin'),
(5, 'ORD-20250910161257', '2025-09-10', 2, 'Miftah', NULL, NULL, 4, 0, 27000, 30000, 1, '2025-09-10 09:12:57', 'admin', '2025-09-10 09:12:57', 'admin'),
(6, 'ORD-20250910161424', '2025-09-10', 2, 'Miftah', NULL, NULL, 5, 0, 33500, 40000, 1, '2025-09-10 09:14:24', 'admin', '2025-09-10 09:14:24', 'admin'),
(7, 'ORD-20250910180951', '2025-09-10', 1, 'Arina', NULL, NULL, 7, 0, 52500, 60000, 1, '2025-09-10 11:09:51', 'admin', '2025-09-10 11:09:51', 'admin'),
(8, 'ORD-20250910204613', '2025-09-10', 1, 'Arina', NULL, NULL, 1, 0, 7000, 10000, 1, '2025-09-10 13:46:13', 'Administrator', '2025-09-10 13:46:13', 'Administrator'),
(9, 'ORD-20250911202408', '2025-09-11', 2, 'Miftah', NULL, NULL, 3, 0, 26000, 26000, 1, '2025-09-11 13:24:08', 'Administrator', '2025-09-11 13:24:08', 'Administrator'),
(10, 'ORD-20250911203643', '2025-09-11', 2, 'Miftah', NULL, NULL, 4, 0, 21500, 21500, 1, '2025-09-11 13:36:43', 'Administrator', '2025-09-11 13:36:43', 'Administrator'),
(11, 'ORD-20250911210215', '2025-09-11', 2, 'Miftah', NULL, NULL, 3, 0, 26000, 26000, 1, '2025-09-11 14:02:15', 'Administrator', '2025-09-11 14:02:15', 'Administrator');

-- --------------------------------------------------------

--
-- Table structure for table `order_detail`
--

DROP TABLE IF EXISTS `order_detail`;
CREATE TABLE IF NOT EXISTS `order_detail` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nonota` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tgl` date DEFAULT NULL,
  `id_produk` int DEFAULT NULL,
  `nama_produk` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `qty` int NOT NULL DEFAULT '0',
  `harga_satuan` double NOT NULL DEFAULT '0',
  `total_harga` double NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `created_by` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=57 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_detail`
--

INSERT INTO `order_detail` (`id`, `nonota`, `tgl`, `id_produk`, `nama_produk`, `qty`, `harga_satuan`, `total_harga`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
(2, NULL, '2025-09-09', NULL, 'Test', 1, 0, 0, NULL, NULL, '2025-09-09 11:48:28', NULL),
(15, 'ORD-20250910145510', '2025-09-10', 8, '1 cup susu rasa vanilla', 2, 4000, 8000, '2025-09-10 07:55:10', 'admin', '2025-09-10 07:55:10', 'admin'),
(16, 'ORD-20250910145510', '2025-09-10', 2, '1 bungkus keripik usus', 1, 9500, 9500, '2025-09-10 07:55:10', 'admin', '2025-09-10 07:55:10', 'admin'),
(17, 'ORD-20250910145510', '2025-09-10', 8, '1 cup susu rasa vanilla', 2, 4000, 8000, '2025-09-10 07:55:10', 'admin', '2025-09-10 07:55:10', 'admin'),
(18, 'ORD-20250910145510', '2025-09-10', 2, '1 bungkus keripik usus', 1, 9500, 9500, '2025-09-10 07:55:10', 'admin', '2025-09-10 07:55:10', 'admin'),
(19, 'ORD-20250910145510', '2025-09-10', 8, '1 cup susu rasa vanilla', 2, 4000, 8000, '2025-09-10 07:55:10', 'admin', '2025-09-10 07:55:10', 'admin'),
(20, 'ORD-20250910145510', '2025-09-10', 2, '1 bungkus keripik usus', 1, 9500, 9500, '2025-09-10 07:55:10', 'admin', '2025-09-10 07:55:10', 'admin'),
(21, 'ORD-20250910145510', '2025-09-10', 8, '1 cup susu rasa vanilla', 2, 4000, 8000, '2025-09-10 07:55:10', 'admin', '2025-09-10 07:55:10', 'admin'),
(22, 'ORD-20250910145510', '2025-09-10', 2, '1 bungkus keripik usus', 1, 9500, 9500, '2025-09-10 07:55:10', 'admin', '2025-09-10 07:55:10', 'admin'),
(23, 'ORD-20250910145510', '2025-09-10', 8, '1 cup susu rasa vanilla', 2, 4000, 8000, '2025-09-10 07:55:10', 'admin', '2025-09-10 07:55:10', 'admin'),
(24, 'ORD-20250910145510', '2025-09-10', 2, '1 bungkus keripik usus', 1, 9500, 9500, '2025-09-10 07:55:10', 'admin', '2025-09-10 07:55:10', 'admin'),
(25, 'ORD-20250910160228', '2025-09-10', 4, '1 bungkus  keripik pisang', 1, 7000, 7000, '2025-09-10 09:02:28', 'admin', '2025-09-10 09:02:28', 'admin'),
(26, 'ORD-20250910160228', '2025-09-10', 6, '1 bungkus keripik singkong', 2, 8000, 16000, '2025-09-10 09:02:28', 'admin', '2025-09-10 09:02:28', 'admin'),
(27, 'ORD-20250910160329', '2025-09-10', 6, '1 bungkus keripik singkong', 2, 8000, 16000, '2025-09-10 09:03:29', 'admin', '2025-09-10 09:03:29', 'admin'),
(28, 'ORD-20250910160329', '2025-09-10', 3, '1 bungkus kerupuk tongkol', 1, 6500, 6500, '2025-09-10 09:03:29', 'admin', '2025-09-10 09:03:29', 'admin'),
(29, 'ORD-20250910160329', '2025-09-10', 6, '1 bungkus keripik singkong', 2, 8000, 16000, '2025-09-10 09:03:29', 'admin', '2025-09-10 09:03:29', 'admin'),
(30, 'ORD-20250910160329', '2025-09-10', 3, '1 bungkus kerupuk tongkol', 1, 6500, 6500, '2025-09-10 09:03:29', 'admin', '2025-09-10 09:03:29', 'admin'),
(31, 'ORD-20250910160329', '2025-09-10', 6, '1 bungkus keripik singkong', 2, 8000, 16000, '2025-09-10 09:03:29', 'admin', '2025-09-10 09:03:29', 'admin'),
(32, 'ORD-20250910160329', '2025-09-10', 3, '1 bungkus kerupuk tongkol', 1, 6500, 6500, '2025-09-10 09:03:29', 'admin', '2025-09-10 09:03:29', 'admin'),
(33, 'ORD-20250910160329', '2025-09-10', 6, '1 bungkus keripik singkong', 2, 8000, 16000, '2025-09-10 09:03:29', 'admin', '2025-09-10 09:03:29', 'admin'),
(34, 'ORD-20250910160329', '2025-09-10', 3, '1 bungkus kerupuk tongkol', 1, 6500, 6500, '2025-09-10 09:03:29', 'admin', '2025-09-10 09:03:29', 'admin'),
(35, 'ORD-20250910160717', '2025-09-10', 4, '1 bungkus  keripik pisang', 1, 7000, 7000, '2025-09-10 09:07:17', 'admin', '2025-09-10 09:07:17', 'admin'),
(36, 'ORD-20250910160717', '2025-09-10', 3, '1 bungkus kerupuk tongkol', 2, 6500, 13000, '2025-09-10 09:07:17', 'admin', '2025-09-10 09:07:17', 'admin'),
(37, 'ORD-20250910160800', '2025-09-10', 4, '1 bungkus  keripik pisang', 2, 7000, 14000, '2025-09-10 09:08:00', 'admin', '2025-09-10 09:08:00', 'admin'),
(38, 'ORD-20250910160942', '2025-09-10', 4, '1 bungkus  keripik pisang', 2, 7000, 14000, '2025-09-10 09:09:42', 'admin', '2025-09-10 09:09:42', 'admin'),
(39, 'ORD-20250910160942', '2025-09-10', 4, '1 bungkus  keripik pisang', 2, 7000, 14000, '2025-09-10 09:09:42', 'admin', '2025-09-10 09:09:42', 'admin'),
(40, 'ORD-20250910160942', '2025-09-10', 4, '1 bungkus  keripik pisang', 2, 7000, 14000, '2025-09-10 09:09:42', 'admin', '2025-09-10 09:09:42', 'admin'),
(41, 'ORD-20250910160942', '2025-09-10', 4, '1 bungkus  keripik pisang', 2, 7000, 14000, '2025-09-10 09:09:42', 'admin', '2025-09-10 09:09:42', 'admin'),
(42, 'ORD-20250910160942', '2025-09-10', 4, '1 bungkus  keripik pisang', 2, 7000, 14000, '2025-09-10 09:09:42', 'admin', '2025-09-10 09:09:42', 'admin'),
(43, 'ORD-20250910161257', '2025-09-10', 4, '1 bungkus  keripik pisang', 2, 7000, 14000, '2025-09-10 09:12:57', 'admin', '2025-09-10 09:12:57', 'admin'),
(44, 'ORD-20250910161257', '2025-09-10', 3, '1 bungkus kerupuk tongkol', 2, 6500, 13000, '2025-09-10 09:12:57', 'admin', '2025-09-10 09:12:57', 'admin'),
(45, 'ORD-20250910161424', '2025-09-10', 3, '1 bungkus kerupuk tongkol', 3, 6500, 19500, '2025-09-10 09:14:24', 'admin', '2025-09-10 09:14:24', 'admin'),
(46, 'ORD-20250910161424', '2025-09-10', 4, '1 bungkus  keripik pisang', 2, 7000, 14000, '2025-09-10 09:14:24', 'admin', '2025-09-10 09:14:24', 'admin'),
(47, 'ORD-20250910180951', '2025-09-10', 2, '1 bungkus keripik usus', 2, 9500, 19000, '2025-09-10 11:09:51', 'admin', '2025-09-10 11:09:51', 'admin'),
(48, 'ORD-20250910180951', '2025-09-10', 4, '1 bungkus  keripik pisang', 2, 7000, 14000, '2025-09-10 11:09:51', 'admin', '2025-09-10 11:09:51', 'admin'),
(49, 'ORD-20250910180951', '2025-09-10', 3, '1 bungkus kerupuk tongkol', 3, 6500, 19500, '2025-09-10 11:09:51', 'admin', '2025-09-10 11:09:51', 'admin'),
(50, 'ORD-20250910204613', '2025-09-10', 5, '1 bungkus basreng', 1, 7000, 7000, '2025-09-10 13:46:13', 'Administrator', '2025-09-10 13:46:13', 'Administrator'),
(51, 'ORD-20250911202408', '2025-09-11', 2, '1 bungkus keripik usus', 2, 9500, 19000, '2025-09-11 13:24:08', 'Administrator', '2025-09-11 13:24:08', 'Administrator'),
(52, 'ORD-20250911202408', '2025-09-11', 4, '1 bungkus  keripik pisang', 1, 7000, 7000, '2025-09-11 13:24:08', 'Administrator', '2025-09-11 13:24:08', 'Administrator'),
(53, 'ORD-20250911203643', '2025-09-11', 2, '1 bungkus keripik usus', 1, 9500, 9500, '2025-09-11 13:36:43', 'Administrator', '2025-09-11 13:36:43', 'Administrator'),
(54, 'ORD-20250911203643', '2025-09-11', 9, '1 cup kopi enak', 3, 4000, 12000, '2025-09-11 13:36:43', 'Administrator', '2025-09-11 13:36:43', 'Administrator'),
(55, 'ORD-20250911210215', '2025-09-11', 2, '1 bungkus keripik usus', 2, 9500, 19000, '2025-09-11 14:02:15', 'Administrator', '2025-09-11 14:02:15', 'Administrator'),
(56, 'ORD-20250911210215', '2025-09-11', 4, '1 bungkus  keripik pisang', 1, 7000, 7000, '2025-09-11 14:02:15', 'Administrator', '2025-09-11 14:02:15', 'Administrator');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

DROP TABLE IF EXISTS `produk`;
CREATE TABLE IF NOT EXISTS `produk` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_produk` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `foto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `satuan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `harga` double DEFAULT NULL,
  `stok` int DEFAULT '0',
  `id_kategori` int DEFAULT NULL,
  `kategori` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_aktif` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `created_by` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `produk_is_aktif_IDX` (`is_aktif`) USING BTREE,
  KEY `produk_id_kategori_IDX` (`id_kategori`) USING BTREE,
  KEY `produk_satuan_IDX` (`satuan`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id`, `nama_produk`, `foto`, `satuan`, `harga`, `stok`, `id_kategori`, `kategori`, `is_aktif`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
(2, '1 bungkus keripik usus', 'produk-1757422838.jpg', '250gr ', 9500, 93, 1, 'makanan', 1, '2025-09-11 13:35:50', 'Administrator', '2025-09-11 13:35:50', 'Administrator'),
(3, '1 bungkus kerupuk tongkol', 'produk-1757422799.jpeg', '250gr ', 6500, 92, 1, 'makanan', 1, '2025-09-09 12:59:59', 'admin', '2025-09-09 12:59:59', 'admin'),
(4, '1 bungkus  keripik pisang', 'produk-1757422787.jpg', '250gr ', 7000, 990, 1, 'makanan', 1, '2025-09-09 13:00:07', 'admin', '2025-09-09 13:00:07', 'admin'),
(5, '1 bungkus basreng', 'produk-1757422773.jpg', '250gr ', 7000, 99, 1, 'makanan', 1, '2025-09-09 12:59:33', 'admin', '2025-09-09 12:59:33', 'admin'),
(6, '1 bungkus keripik singkong', 'produk-1757422758.jpeg', '250gr ', 8000, 100, 1, 'makanan', 1, '2025-09-09 12:59:18', 'admin', '2025-09-09 12:59:18', 'admin'),
(7, '1 cup teh segar greentea', 'produk-1757422744.jpg', '350ml', 3000, 100, 2, 'minuman', 1, '2025-09-09 12:59:04', 'admin', '2025-09-09 12:59:04', 'admin'),
(8, '1 cup susu rasa vanilla', 'produk-1757422723.webp', '350ml', 4000, 100, 2, 'minuman', 1, '2025-09-09 12:58:43', 'admin', '2025-09-09 12:58:43', 'admin'),
(9, '1 cup kopi enak', 'produk-1757422703.jpg', '350ml', 4000, 6, 2, 'minuman', 1, '2025-09-09 12:58:23', 'admin', '2025-09-09 12:58:23', 'admin'),
(13, '1 bungkus krupuk seblak', 'produk-1757422821.webp', '250gr ', 7500, 0, 1, 'makanan', 1, '2025-09-09 13:00:21', 'admin', '2025-09-09 13:00:21', 'admin');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
