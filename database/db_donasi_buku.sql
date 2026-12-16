-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 16, 2026 at 01:29 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_donasi_buku`
--

-- --------------------------------------------------------

--
-- Table structure for table `barang_donasi`
--

CREATE TABLE `barang_donasi` (
  `id_barang` int(11) NOT NULL,
  `id_donatur` int(11) NOT NULL,
  `judul_barang` varchar(150) NOT NULL,
  `kategori` enum('Buku Pelajaran','Novel/Bacaan','Alat Tulis') NOT NULL,
  `kondisi` varchar(50) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `foto` varchar(255) NOT NULL,
  `status` enum('tersedia','dipesan','selesai') DEFAULT 'tersedia'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `barang_donasi`
--

INSERT INTO `barang_donasi` (`id_barang`, `id_donatur`, `judul_barang`, `kategori`, `kondisi`, `deskripsi`, `foto`, `status`) VALUES
(2, 2, 'Buku HTML, PHP &MySQL untuk pemula', 'Buku Pelajaran', 'Layak pakai 90%', 'jumlah 1', '1797409002_WhatsApp Image 2026-12-14 at 07.47.20.jpeg', 'selesai');

-- --------------------------------------------------------

--
-- Table structure for table `klaim_donasi`
--

CREATE TABLE `klaim_donasi` (
  `id_klaim` int(11) NOT NULL,
  `id_barang` int(11) NOT NULL,
  `id_penerima` int(11) NOT NULL,
  `tanggal_klaim` datetime DEFAULT current_timestamp(),
  `status_klaim` enum('menunggu','disetujui','ditolak') DEFAULT 'menunggu'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `klaim_donasi`
--

INSERT INTO `klaim_donasi` (`id_klaim`, `id_barang`, `id_penerima`, `tanggal_klaim`, `status_klaim`) VALUES
(1, 2, 3, '2026-12-16 00:40:30', 'disetujui');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `no_wa` varchar(20) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `poin` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama`, `email`, `password`, `no_wa`, `role`, `poin`) VALUES
(1, 'Admin', 'admin@gmail.com', '$2y$10$14vUl.vy898kROmRQbQ3V.2TMZDYTZMIOqA56.6IBW0JTt2yVL8Ay', '08254110601019', 'admin', 0),
(2, 'User1', 'user@gmail.com', '$2y$10$XNMV9zwbPhS7CYkNpU1UyuWpNNOeNONx85ftdRmT3lWA5SwfRLuFK', '082541106010', 'user', 10),
(3, 'User2', 'user2@gmail.com', '$2y$10$WGRVxe5t5GKAruar/tC4l..suSoAAUQLZhCKnNXNkG6qS9FBoKhgm', '0281623102', 'user', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `barang_donasi`
--
ALTER TABLE `barang_donasi`
  ADD PRIMARY KEY (`id_barang`),
  ADD KEY `id_donatur` (`id_donatur`);

--
-- Indexes for table `klaim_donasi`
--
ALTER TABLE `klaim_donasi`
  ADD PRIMARY KEY (`id_klaim`),
  ADD KEY `id_barang` (`id_barang`),
  ADD KEY `id_penerima` (`id_penerima`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `barang_donasi`
--
ALTER TABLE `barang_donasi`
  MODIFY `id_barang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `klaim_donasi`
--
ALTER TABLE `klaim_donasi`
  MODIFY `id_klaim` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `barang_donasi`
--
ALTER TABLE `barang_donasi`
  ADD CONSTRAINT `barang_donasi_ibfk_1` FOREIGN KEY (`id_donatur`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;

--
-- Constraints for table `klaim_donasi`
--
ALTER TABLE `klaim_donasi`
  ADD CONSTRAINT `klaim_donasi_ibfk_1` FOREIGN KEY (`id_barang`) REFERENCES `barang_donasi` (`id_barang`) ON DELETE CASCADE,
  ADD CONSTRAINT `klaim_donasi_ibfk_2` FOREIGN KEY (`id_penerima`) REFERENCES `users` (`id_user`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
