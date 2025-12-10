-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 10, 2025 at 03:10 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_pengaduan`
--

-- --------------------------------------------------------

--
-- Table structure for table `pengaduan`
--

CREATE TABLE `pengaduan` (
  `id` int(11) NOT NULL,
  `id_pelapor` int(11) NOT NULL,
  `tgl_pengaduan` timestamp NOT NULL DEFAULT current_timestamp(),
  `judul` varchar(255) NOT NULL,
  `isi_laporan` text NOT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `status` enum('menunggu','proses','selesai','tolak') NOT NULL DEFAULT 'menunggu'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pengaduan`
--

INSERT INTO `pengaduan` (`id`, `id_pelapor`, `tgl_pengaduan`, `judul`, `isi_laporan`, `foto`, `status`) VALUES
(18, 14, '2025-12-10 01:37:49', 'jalan rusak', 'ada jalan rusak di pitara', '6938ceed89e20.png', 'tolak');

-- --------------------------------------------------------

--
-- Table structure for table `tanggapan`
--

CREATE TABLE `tanggapan` (
  `id` int(11) NOT NULL,
  `id_pengaduan` int(11) NOT NULL,
  `id_petugas` int(11) NOT NULL,
  `tgl_tanggapan` timestamp NOT NULL DEFAULT current_timestamp(),
  `isi_tanggapan` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tanggapan`
--

INSERT INTO `tanggapan` (`id`, `id_pengaduan`, `id_petugas`, `tgl_tanggapan`, `isi_tanggapan`) VALUES
(32, 18, 9, '2025-12-10 01:38:29', 'akan diproses'),
(33, 18, 8, '2025-12-10 01:39:08', 'selesai'),
(34, 18, 8, '2025-12-10 01:39:22', 'adkasndkjawd');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `role` enum('pelapor','petugas','admin') NOT NULL DEFAULT 'pelapor',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama_lengkap`, `username`, `password`, `email`, `role`, `created_at`) VALUES
(4, 'ilham rae', 'rae', '$2y$10$wdIF/U6cJpvEim1f5sHXTekopHSRvMb7OUZgTJydr72GRQD37vKSq', 'ilhamrae@gmail.com', 'pelapor', '2025-12-09 04:07:56'),
(8, 'admin', 'admin', '$2y$10$foSWJ5iolR9MVl47W8JnSe9MiWRhVQZ9UZFdGg.BfTIdZE/5e3XAW', 'admin@gmail.com', 'admin', '2025-12-09 04:25:40'),
(9, 'petugas', 'petugas', '$2y$10$yxqOBaktVTZq.BXedGXvBuVDlJDfia0KVbhPwD4otORS5DiH.Y0ym', 'petugas@gmail.com', 'petugas', '2025-12-09 04:33:05'),
(10, 'dewi nur', 'dewi', '$2y$10$r6KbiKilF5wYhpeIIoRwK.6hm4gMWH2kREPHgU6u5FkyBpliDKJT2', 'dewi@gmail.com', 'pelapor', '2025-12-09 04:49:48'),
(11, 'abi', 'abi', '$2y$10$U/KOyBB154QevLU899cisursnxATydCF6uYGnDAPRjdS6Tb9pruHW', 'abi@abi.com', 'pelapor', '2025-12-09 05:02:33'),
(12, 'nana', 'nana', '$2y$10$pywFe5KtEhWLDVkjgd5i/ePVKTI49bSF4TtjuwV4cMCBXzLzV12IK', 'nana@gmail.com', 'pelapor', '2025-12-09 06:51:28'),
(13, 'rae', 'ilham', '$2y$10$WEMzyxliKIQI7yVUWyn9i.qV8W496Spald5Nx2bpuAtdPLoHcZaPi', NULL, 'petugas', '2025-12-09 09:38:23'),
(14, 'masyarakat', 'masyarakat', '$2y$10$cnsEhwZjHoPZwC/JV7liAebVtG0dFAsXYtB/OuzX2fqhB7ei.QPy2', 'awkjdaksnd@gmail.com', 'pelapor', '2025-12-10 01:37:16');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pengaduan`
--
ALTER TABLE `pengaduan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_pelapor` (`id_pelapor`);

--
-- Indexes for table `tanggapan`
--
ALTER TABLE `tanggapan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_tanggapan_pengaduan` (`id_pengaduan`),
  ADD KEY `fk_tanggapan_petugas` (`id_petugas`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pengaduan`
--
ALTER TABLE `pengaduan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `tanggapan`
--
ALTER TABLE `tanggapan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pengaduan`
--
ALTER TABLE `pengaduan`
  ADD CONSTRAINT `fk_pelapor` FOREIGN KEY (`id_pelapor`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tanggapan`
--
ALTER TABLE `tanggapan`
  ADD CONSTRAINT `fk_tanggapan_pengaduan` FOREIGN KEY (`id_pengaduan`) REFERENCES `pengaduan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_tanggapan_petugas` FOREIGN KEY (`id_petugas`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
