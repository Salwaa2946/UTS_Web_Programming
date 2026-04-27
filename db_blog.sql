-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 27, 2026 at 11:03 AM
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
-- Database: `db_blog`
--

-- --------------------------------------------------------

--
-- Table structure for table `artikel`
--

CREATE TABLE `artikel` (
  `id` int(11) NOT NULL,
  `id_penulis` int(11) NOT NULL,
  `id_kategori` int(11) NOT NULL,
  `judul` varchar(255) NOT NULL,
  `isi` text NOT NULL,
  `gambar` varchar(255) NOT NULL,
  `hari_tanggal` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `artikel`
--

INSERT INTO `artikel` (`id`, `id_penulis`, `id_kategori`, `judul`, `isi`, `gambar`, `hari_tanggal`) VALUES
(17, 32, 18, 'Maudy Ayunda, Perjalanan Hidupnya sebagai Sosok Inspiratif Generasi Muda', 'Ayunda Faza Maudya, yang sekarang dikenal sebagai Maudy Ayunda lahir di Jakarta pada tanggal 19 Desember 1994. Sejak kecil, ia telah menunjukkan bakatnya dalam seni, terutama dalam bidang musik dan akting,Maudy menyelesaikan pendidikan dasar dan pendidikan menengah di British School Jakarta. Kemudian melanjutkan bangku perkuliahannya di Universitas Oxford, Inggris, dan mengambil jurusan Philosophy, Politics, and Economics (PPE).\r\nUntuk jenjang master, Maudy diterima di Universitas Stanford, Amerika Serikat. Di sana, ia mengambil dua program, yaitu Master of Business Administration (MBA) dan Master of Education (M.Ed). Keputusannya untuk melanjutkan studi ke Stanford menjadi inspirasi bagi banyak generasi muda Indonesia untuk tidak hanya mengejar mimpi dan karier, tetapi juga pendidikan tinggi.\r\n', '1777278345.png', 'Senin, 27 April 2026 | 15:23'),
(18, 29, 17, 'Perkembangan Teknologi Web di Era Digital', 'Perkembangan teknologi web saat ini sangat pesat, terutama dengan hadirnya berbagai framework modern seperti React, Vue, dan Laravel. Teknologi ini mempermudah pengembang dalam membangun aplikasi web yang dinamis dan responsif.\r\nSelain itu, konsep keamanan dalam pengembangan web juga semakin diperhatikan, seperti penggunaan prepared statement untuk mencegah SQL Injection dan sanitasi output untuk mencegah XSS.\r\n', '1777278230.png', 'Senin, 27 April 2026 | 15:23'),
(20, 30, 20, 'Tips Meningkatkan Produktivitas dalam Belajar', 'Produktivitas dalam belajar sangat dipengaruhi oleh manajemen waktu dan lingkungan belajar yang kondusif. Salah satu cara untuk meningkatkan produktivitas adalah dengan membuat jadwal belajar yang teratur.\r\nSelain itu, penting juga untuk menghindari distraksi seperti media sosial saat belajar. Dengan disiplin dan konsistensi, hasil belajar akan menjadi lebih optimal.\r\n', '1777278317.png', 'Senin, 27 April 2026 | 15:25');

-- --------------------------------------------------------

--
-- Table structure for table `kategori_artikel`
--

CREATE TABLE `kategori_artikel` (
  `id` int(11) NOT NULL,
  `nama_kategori` varchar(100) NOT NULL,
  `keterangan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategori_artikel`
--

INSERT INTO `kategori_artikel` (`id`, `nama_kategori`, `keterangan`) VALUES
(17, 'Teknologi', 'Perkembangan teknologi saat ini'),
(18, 'Sosok inspiratif', 'Sosok yang mengisnpirasi'),
(19, 'Pendidikan', 'Pentingnya pendidikan'),
(20, 'Motivasi', 'Motivasi untuk kita');

-- --------------------------------------------------------

--
-- Table structure for table `penulis`
--

CREATE TABLE `penulis` (
  `id` int(11) NOT NULL,
  `nama_depan` varchar(100) NOT NULL,
  `nama_belakang` varchar(100) NOT NULL,
  `user_name` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `foto` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `penulis`
--

INSERT INTO `penulis` (`id`, `nama_depan`, `nama_belakang`, `user_name`, `password`, `foto`) VALUES
(29, 'JEROME', 'POLIN', 'jerome.polin', '$2y$10$zjeVsMKAo7/Z/BZynucDk.L7NP9Ck9iUSqVFntjRZHPOJAr29iVlW', '1777277814.png'),
(30, 'NAJWA', 'SIHAB', 'inisihab', '$2y$10$RjZJv/agt.NtaJn6wXZKF.RYSCX7NW95P9/4O7UkNjpHPHWma1/8W', '1777277848.png'),
(32, 'MAUDY ', 'AYUNDA', 'maudyy.aynd', '$2y$10$/iRlLfXJ1PWC9sDU3vL0WeaBkHai6bFxPNbfix2da26KSHybeUyTi', '1777277900.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `artikel`
--
ALTER TABLE `artikel`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_artikel_penulis` (`id_penulis`),
  ADD KEY `fk_artikel_kategori` (`id_kategori`);

--
-- Indexes for table `kategori_artikel`
--
ALTER TABLE `kategori_artikel`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_nama_kategori` (`nama_kategori`);

--
-- Indexes for table `penulis`
--
ALTER TABLE `penulis`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_user_name` (`user_name`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `artikel`
--
ALTER TABLE `artikel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `kategori_artikel`
--
ALTER TABLE `kategori_artikel`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `penulis`
--
ALTER TABLE `penulis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `artikel`
--
ALTER TABLE `artikel`
  ADD CONSTRAINT `fk_artikel_kategori` FOREIGN KEY (`id_kategori`) REFERENCES `kategori_artikel` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_artikel_penulis` FOREIGN KEY (`id_penulis`) REFERENCES `penulis` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
