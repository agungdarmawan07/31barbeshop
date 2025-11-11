-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 26, 2024 at 10:13 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_barbershop`
--

-- --------------------------------------------------------

--
-- Table structure for table `tb_keuangan`
--

CREATE TABLE `tb_keuangan` (
  `id` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `deskripsi` varchar(255) NOT NULL,
  `kategori` varchar(100) DEFAULT NULL,
  `jumlah` decimal(15,2) NOT NULL,
  `tipe` enum('Pemasukan','Pengeluaran') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_keuangan`
--

INSERT INTO `tb_keuangan` (`id`, `tanggal`, `deskripsi`, `kategori`, `jumlah`, `tipe`) VALUES
(2, '2024-11-27', 'mature', 'Pendapatan Pada 2024-11-26', 45000.00, 'Pemasukan'),
(3, '2024-11-27', 'Smith oil based', 'Pendapatan Pada 2024-11-26', 125000.00, 'Pemasukan'),
(4, '2024-11-27', 'mature', 'Pendapatan Pada 2024-11-26', 45000.00, 'Pemasukan');

-- --------------------------------------------------------

--
-- Table structure for table `tb_pelanggan`
--

CREATE TABLE `tb_pelanggan` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `nohp` varchar(15) NOT NULL,
  `tipe` varchar(100) NOT NULL,
  `produk` varchar(255) NOT NULL,
  `capster` varchar(100) NOT NULL,
  `biaya` decimal(10,2) NOT NULL,
  `tanggal` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_pelanggan`
--

INSERT INTO `tb_pelanggan` (`id`, `nama`, `nohp`, `tipe`, `produk`, `capster`, `biaya`, `tanggal`) VALUES
(2, 'budi', '0975432123', 'pangkas', 'mature', 'Agung', 45000.00, '2024-11-27'),
(3, 'asep', '09817651721', 'product', 'Smith oil based', 'Agung', 125000.00, '2024-11-27'),
(4, 'luky', '083447242983', 'pangkas', 'mature', 'amid', 45000.00, '2024-11-27');

-- --------------------------------------------------------

--
-- Table structure for table `tb_produk`
--

CREATE TABLE `tb_produk` (
  `id` int(11) NOT NULL,
  `nama_produk` varchar(255) NOT NULL,
  `tipe` varchar(255) NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `jumlah` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_produk`
--

INSERT INTO `tb_produk` (`id`, `nama_produk`, `tipe`, `harga`, `jumlah`) VALUES
(8, 'SMITH OIL BASED', 'product', 125000.00, 10),
(9, 'CHILD', 'pangkas', 40000.00, NULL),
(10, 'MATURE', 'pangkas', 45000.00, NULL),
(11, 'MUSTACHE AND BEARD', 'pangkas', 20000.00, NULL),
(12, 'HAIR LIGHT', 'pangkas', 180000.00, NULL),
(13, 'FULL COLOR', 'pangkas', 250000.00, NULL),
(14, 'SMITH WATER BASED', 'product', 130000.00, 10),
(15, 'HEXOM OIL BASED SMALL', 'product', 50000.00, 27),
(16, 'HEXOM OIL BASED BIG', 'product', 120000.00, 15),
(17, 'HEXOM WATER BASED 50 GR', 'product', 80000.00, 45);

-- --------------------------------------------------------

--
-- Table structure for table `tb_transaksi`
--

CREATE TABLE `tb_transaksi` (
  `id` int(11) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `nohp` varchar(15) NOT NULL,
  `tipe` varchar(100) NOT NULL,
  `produk` varchar(255) NOT NULL,
  `capster` varchar(100) NOT NULL,
  `tipe_pembayaran` varchar(25) NOT NULL,
  `biaya` decimal(10,2) NOT NULL,
  `tanggal` date DEFAULT curdate()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_transaksi`
--

INSERT INTO `tb_transaksi` (`id`, `nama`, `nohp`, `tipe`, `produk`, `capster`, `tipe_pembayaran`, `biaya`, `tanggal`) VALUES
(2, 'budi', '0975432123', 'pangkas', 'mature', 'Agung', 'Cash', 45000.00, '2024-11-26'),
(3, 'asep', '09817651721', 'product', 'Smith oil based', 'Agung', 'QRIS', 125000.00, '2024-11-26'),
(4, 'luky', '083447242983', 'pangkas', 'mature', 'amid', 'Transfer', 45000.00, '2024-11-26');

-- --------------------------------------------------------

--
-- Table structure for table `tb_users`
--

CREATE TABLE `tb_users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('Admin','Capster') NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `nama` varchar(255) DEFAULT NULL,
  `alamat` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `nohp` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_users`
--

INSERT INTO `tb_users` (`user_id`, `username`, `password`, `role`, `is_active`, `nama`, `alamat`, `email`, `nohp`) VALUES
(1, 'admin', 'admin', 'Admin', 1, NULL, NULL, NULL, NULL),
(2, 'Agung', 'agung123', 'Capster', 1, 'Agung Dermawan', 'Padang', 'Agung@gmail.com', '0812345678'),
(3, 'amid', 'amid123', 'Capster', 1, 'Abdul Hamid', 'Medan', 'amid@gmail', '0897654321');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tb_keuangan`
--
ALTER TABLE `tb_keuangan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_pelanggan`
--
ALTER TABLE `tb_pelanggan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_produk`
--
ALTER TABLE `tb_produk`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tb_users`
--
ALTER TABLE `tb_users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tb_keuangan`
--
ALTER TABLE `tb_keuangan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `tb_pelanggan`
--
ALTER TABLE `tb_pelanggan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tb_produk`
--
ALTER TABLE `tb_produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `tb_transaksi`
--
ALTER TABLE `tb_transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tb_users`
--
ALTER TABLE `tb_users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
