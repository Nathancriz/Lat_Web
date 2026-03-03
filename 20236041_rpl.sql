-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 03, 2026 at 09:08 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `20236041.rpl`
--

-- --------------------------------------------------------

--
-- Table structure for table `pengiriman`
--

CREATE TABLE `pengiriman` (
  `id` int(11) NOT NULL,
  `no_resi` varchar(20) NOT NULL,
  `jenis_delivery` varchar(50) NOT NULL,
  `nama_pengirim` varchar(100) NOT NULL,
  `alamat_tujuan` text NOT NULL,
  `berat` float NOT NULL,
  `tanggal_kirim` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengiriman`
--

INSERT INTO `pengiriman` (`id`, `no_resi`, `jenis_delivery`, `nama_pengirim`, `alamat_tujuan`, `berat`, `tanggal_kirim`) VALUES
(1, 'EXP-BB0A9589', 'Kargo', 'a', 'a', 2, '2026-03-03 06:46:38'),
(2, 'EXP-D29F49CB', 'Kargo', 'aaa', 'aaaa', 12, '2026-03-03 06:51:04'),
(3, 'EXP-459B7217', 'Kargo', 'a', '1', 12, '2026-03-03 07:05:00'),
(4, 'EXP-2F3F8178', 'Kargo', 'a', 'a', 12, '2026-03-03 07:06:11'),
(5, 'EXP-A8773466', 'Kargo', 'a', '1', 12, '2026-03-03 07:10:09'),
(6, 'EXP-3FF4C428', 'Kargo', 'a', 'a', 12, '2026-03-03 07:12:09'),
(7, 'EXP-7EC4A263', 'Kargo', 'a', 'a', 12, '2026-03-03 07:16:59'),
(8, 'EXP-FB675BBD', 'Kargo', 'aa', 'a', 12, '2026-03-03 07:23:21'),
(9, 'EXP-2F6323AB', 'Kargo', 'a', 'a', 12, '2026-03-03 07:57:01');

-- --------------------------------------------------------

--
-- Table structure for table `pesan_bantuan`
--

CREATE TABLE `pesan_bantuan` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `pesan` text NOT NULL,
  `tanggal` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pesan_bantuan`
--

INSERT INTO `pesan_bantuan` (`id`, `email`, `pesan`, `tanggal`) VALUES
(1, 'a@gmail.com', 'asasdafwdwd', '2026-03-03 06:15:20'),
(2, 'a@gmail.com', 'a', '2026-03-03 07:17:23'),
(3, 'a@gmail.com', 'sadsadasasdadaedsd', '2026-03-03 07:25:12'),
(4, 'a@gmail.com', 'a', '2026-03-03 07:56:31');

-- --------------------------------------------------------

--
-- Table structure for table `servis`
--

CREATE TABLE `servis` (
  `id` int(11) NOT NULL,
  `nama_servis` varchar(100) NOT NULL,
  `deskripsi` text NOT NULL,
  `estimasi` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `servis`
--

INSERT INTO `servis` (`id`, `nama_servis`, `deskripsi`, `estimasi`) VALUES
(1, 'Kargo', 'Solusi pengiriman paket kargo yang efisien dan terjamin untuk bisnis maupun individu.', '3-7 Hari Kerja'),
(2, 'Reguler', 'Layanan pengiriman paket reguler harian untuk semua kebutuhan Anda.', '2-3 Hari Kerja'),
(3, 'Sameday', 'Paket sampai di hari yang sama untuk kebutuhan mendesak Anda.', 'Hari yang Sama');

-- --------------------------------------------------------

--
-- Table structure for table `statistik_pengiriman`
--

CREATE TABLE `statistik_pengiriman` (
  `id` int(11) NOT NULL,
  `tahun` year(4) NOT NULL,
  `volume` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `statistik_pengiriman`
--

INSERT INTO `statistik_pengiriman` (`id`, `tahun`, `volume`) VALUES
(1, '2021', 250),
(2, '2022', 480),
(3, '2023', 750),
(4, '2024', 980);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pengiriman`
--
ALTER TABLE `pengiriman`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `no_resi` (`no_resi`);

--
-- Indexes for table `pesan_bantuan`
--
ALTER TABLE `pesan_bantuan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `servis`
--
ALTER TABLE `servis`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `statistik_pengiriman`
--
ALTER TABLE `statistik_pengiriman`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pengiriman`
--
ALTER TABLE `pengiriman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `pesan_bantuan`
--
ALTER TABLE `pesan_bantuan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `servis`
--
ALTER TABLE `servis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `statistik_pengiriman`
--
ALTER TABLE `statistik_pengiriman`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
