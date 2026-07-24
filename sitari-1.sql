-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jul 24, 2026 at 09:08 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sitari`
--

-- --------------------------------------------------------

--
-- Table structure for table `aset`
--

CREATE TABLE `aset` (
  `id_aset` int NOT NULL,
  `kode_aset` varchar(30) NOT NULL,
  `nama_aset` varchar(255) NOT NULL,
  `id_kategori` int NOT NULL,
  `id_lokasi` int NOT NULL,
  `id_kondisi` int NOT NULL,
  `jumlah_total` int NOT NULL,
  `jumlah_tersedia` int NOT NULL,
  `tahun_perolehan` year DEFAULT NULL,
  `sumber_dana` varchar(255) DEFAULT NULL,
  `harga` decimal(10,0) DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `bisa_dipinjam` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `aset`
--

INSERT INTO `aset` (`id_aset`, `kode_aset`, `nama_aset`, `id_kategori`, `id_lokasi`, `id_kondisi`, `jumlah_total`, `jumlah_tersedia`, `tahun_perolehan`, `sumber_dana`, `harga`, `keterangan`, `bisa_dipinjam`) VALUES
(1, 'BR0001', 'Laptop ASUS VivoBook', 3, 1, 1, 2, 2, 2026, NULL, NULL, NULL, 0),
(2, 'BR0002', 'Kursi Kantor', 3, 1, 1, 12, 12, NULL, NULL, NULL, NULL, 0),
(3, 'BR0003', 'Mesin Potong Rumput', 3, 1, 1, 2, 2, NULL, NULL, NULL, NULL, 1),
(4, 'BG0001', 'Balai Desa', 1, 1, 1, 1, 1, NULL, NULL, NULL, NULL, 1),
(5, 'RU0001', 'Aula Serbaguna', 2, 1, 1, 1, 1, NULL, NULL, NULL, NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `aset_kategori`
--

CREATE TABLE `aset_kategori` (
  `id_kategori` int NOT NULL,
  `nama_kategori` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `aset_kategori`
--

INSERT INTO `aset_kategori` (`id_kategori`, `nama_kategori`) VALUES
(1, 'bangunan'),
(2, 'ruang'),
(3, 'barang');

-- --------------------------------------------------------

--
-- Table structure for table `aset_kondisi`
--

CREATE TABLE `aset_kondisi` (
  `id_kondisi` int NOT NULL,
  `nama_kondisi` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `aset_kondisi`
--

INSERT INTO `aset_kondisi` (`id_kondisi`, `nama_kondisi`) VALUES
(1, 'baik'),
(2, 'rusak ringan'),
(3, 'rusak berat'),
(4, 'dalam perbaikan');

-- --------------------------------------------------------

--
-- Table structure for table `aset_lokasi`
--

CREATE TABLE `aset_lokasi` (
  `id_lokasi` int NOT NULL,
  `nama_lokasi` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `aset_lokasi`
--

INSERT INTO `aset_lokasi` (`id_lokasi`, `nama_lokasi`) VALUES
(1, 'kantor desa'),
(2, 'luar kantor desa');

-- --------------------------------------------------------

--
-- Table structure for table `peminjam`
--

CREATE TABLE `peminjam` (
  `id_peminjam` int NOT NULL,
  `nama` varchar(255) NOT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `no_hp` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `peminjam`
--

INSERT INTO `peminjam` (`id_peminjam`, `nama`, `alamat`, `no_hp`) VALUES
(1, 'Puguh', 'Semarang', '0858-6715-1390'),
(2, 'Sisil', 'Semarang', '0895-4148-61796');

-- --------------------------------------------------------

--
-- Table structure for table `peminjaman`
--

CREATE TABLE `peminjaman` (
  `id_pinjam` int NOT NULL,
  `id_peminjam` int NOT NULL,
  `datetime_mulai` datetime NOT NULL,
  `datetime_selesai` datetime NOT NULL,
  `status` enum('dipinjam','dikembalikan','menunggu') NOT NULL DEFAULT 'menunggu'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `peminjaman`
--

INSERT INTO `peminjaman` (`id_pinjam`, `id_peminjam`, `datetime_mulai`, `datetime_selesai`, `status`) VALUES
(1, 1, '2026-07-27 09:00:00', '2026-07-27 11:00:00', 'menunggu'),
(2, 2, '2026-07-25 07:00:00', '2026-07-26 15:00:00', 'dipinjam');

-- --------------------------------------------------------

--
-- Table structure for table `peminjaman_detail`
--

CREATE TABLE `peminjaman_detail` (
  `id_detail` int NOT NULL,
  `id_pinjam` int NOT NULL,
  `id_aset` int NOT NULL,
  `jumlah` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `peminjaman_detail`
--

INSERT INTO `peminjaman_detail` (`id_detail`, `id_pinjam`, `id_aset`, `jumlah`) VALUES
(1, 1, 5, '1'),
(2, 2, 3, '1');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int NOT NULL,
  `nama` varchar(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','operator') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama`, `username`, `password`, `role`) VALUES
(1, 'Zidnan', 'zidnan', '$2y$10$gWA2g0alr7EtWYQY4LpUiuBZhp4b6p23YwiI3zQFjQLJ5rinzKH5y', 'admin'),
(2, 'Puguh', 'puguh', '$2y$10$m1Kd/HI8zFInpOjAJXZlZ.yTSaODSd0wu13nYHSsaXvxV/T4jZdNa', 'operator');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `aset`
--
ALTER TABLE `aset`
  ADD PRIMARY KEY (`id_aset`),
  ADD UNIQUE KEY `id_aset` (`id_aset`),
  ADD UNIQUE KEY `kode_aset` (`kode_aset`),
  ADD KEY `aset_fk3` (`id_kategori`),
  ADD KEY `aset_fk4` (`id_lokasi`),
  ADD KEY `aset_fk5` (`id_kondisi`);

--
-- Indexes for table `aset_kategori`
--
ALTER TABLE `aset_kategori`
  ADD PRIMARY KEY (`id_kategori`),
  ADD UNIQUE KEY `id_kategori` (`id_kategori`);

--
-- Indexes for table `aset_kondisi`
--
ALTER TABLE `aset_kondisi`
  ADD PRIMARY KEY (`id_kondisi`),
  ADD UNIQUE KEY `id_kondisi` (`id_kondisi`);

--
-- Indexes for table `aset_lokasi`
--
ALTER TABLE `aset_lokasi`
  ADD PRIMARY KEY (`id_lokasi`),
  ADD UNIQUE KEY `id_lokasi` (`id_lokasi`);

--
-- Indexes for table `peminjam`
--
ALTER TABLE `peminjam`
  ADD PRIMARY KEY (`id_peminjam`),
  ADD UNIQUE KEY `id_peminjam` (`id_peminjam`);

--
-- Indexes for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD PRIMARY KEY (`id_pinjam`),
  ADD UNIQUE KEY `id_pinjam` (`id_pinjam`),
  ADD KEY `peminjaman_fk1` (`id_peminjam`);

--
-- Indexes for table `peminjaman_detail`
--
ALTER TABLE `peminjaman_detail`
  ADD PRIMARY KEY (`id_detail`),
  ADD UNIQUE KEY `id_detail` (`id_detail`),
  ADD KEY `peminjaman_detail_fk1` (`id_pinjam`),
  ADD KEY `peminjaman_detail_fk2` (`id_aset`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id_user`),
  ADD UNIQUE KEY `id_user` (`id_user`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `aset`
--
ALTER TABLE `aset`
  MODIFY `id_aset` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `aset_kategori`
--
ALTER TABLE `aset_kategori`
  MODIFY `id_kategori` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `aset_kondisi`
--
ALTER TABLE `aset_kondisi`
  MODIFY `id_kondisi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `aset_lokasi`
--
ALTER TABLE `aset_lokasi`
  MODIFY `id_lokasi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `peminjam`
--
ALTER TABLE `peminjam`
  MODIFY `id_peminjam` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `peminjaman`
--
ALTER TABLE `peminjaman`
  MODIFY `id_pinjam` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `peminjaman_detail`
--
ALTER TABLE `peminjaman_detail`
  MODIFY `id_detail` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `aset`
--
ALTER TABLE `aset`
  ADD CONSTRAINT `aset_fk3` FOREIGN KEY (`id_kategori`) REFERENCES `aset_kategori` (`id_kategori`),
  ADD CONSTRAINT `aset_fk4` FOREIGN KEY (`id_lokasi`) REFERENCES `aset_lokasi` (`id_lokasi`),
  ADD CONSTRAINT `aset_fk5` FOREIGN KEY (`id_kondisi`) REFERENCES `aset_kondisi` (`id_kondisi`);

--
-- Constraints for table `peminjaman`
--
ALTER TABLE `peminjaman`
  ADD CONSTRAINT `peminjaman_fk1` FOREIGN KEY (`id_peminjam`) REFERENCES `peminjam` (`id_peminjam`);

--
-- Constraints for table `peminjaman_detail`
--
ALTER TABLE `peminjaman_detail`
  ADD CONSTRAINT `peminjaman_detail_fk1` FOREIGN KEY (`id_pinjam`) REFERENCES `peminjaman` (`id_pinjam`),
  ADD CONSTRAINT `peminjaman_detail_fk2` FOREIGN KEY (`id_aset`) REFERENCES `aset` (`id_aset`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
