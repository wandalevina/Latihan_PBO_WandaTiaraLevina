-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 17, 2026 at 04:50 AM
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
-- Database: `db_latihan_pbo_trpl1b_wandatiaralevina`
--

-- --------------------------------------------------------

--
-- Table structure for table `tabel_tiket`
--

CREATE TABLE `tabel_tiket` (
  `id_tiket` int NOT NULL,
  `nama_film` varchar(100) NOT NULL,
  `jadwal_tayang` datetime NOT NULL,
  `jumlah_kursi` int NOT NULL,
  `harga_dasar_tiket` decimal(10,2) NOT NULL,
  `jenis_studio` enum('Regular','IMAX','Velvet') NOT NULL,
  `tipe_audio` varchar(50) DEFAULT NULL,
  `lokasi_baris` varchar(20) DEFAULT NULL,
  `kacamata_3d_id` varchar(20) DEFAULT NULL,
  `efek_gerak_fitur` varchar(100) DEFAULT NULL,
  `bantal_selimut_pack` varchar(50) DEFAULT NULL,
  `layanan_butler` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `tabel_tiket`
--

INSERT INTO `tabel_tiket` (`id_tiket`, `nama_film`, `jadwal_tayang`, `jumlah_kursi`, `harga_dasar_tiket`, `jenis_studio`, `tipe_audio`, `lokasi_baris`, `kacamata_3d_id`, `efek_gerak_fitur`, `bantal_selimut_pack`, `layanan_butler`) VALUES
(1, 'Avengers: Endgame', '2026-06-20 13:00:00', 2, '50000.00', 'Regular', 'Dolby 5.1', 'A', NULL, NULL, NULL, NULL),
(2, 'Spider-Man: No Way Home', '2026-06-20 15:30:00', 3, '50000.00', 'Regular', 'Dolby 5.1', 'B', NULL, NULL, NULL, NULL),
(3, 'Inside Out 2', '2026-06-21 10:00:00', 4, '45000.00', 'Regular', 'Stereo', 'C', NULL, NULL, NULL, NULL),
(4, 'Moana 2', '2026-06-21 12:30:00', 2, '45000.00', 'Regular', 'Stereo', 'D', NULL, NULL, NULL, NULL),
(5, 'Kung Fu Panda 4', '2026-06-21 15:00:00', 5, '50000.00', 'Regular', 'Dolby 5.1', 'E', NULL, NULL, NULL, NULL),
(6, 'Elemental', '2026-06-22 13:00:00', 3, '45000.00', 'Regular', 'Stereo', 'F', NULL, NULL, NULL, NULL),
(7, 'Frozen 3', '2026-06-22 16:00:00', 2, '50000.00', 'Regular', 'Dolby Atmos', 'G', NULL, NULL, NULL, NULL),
(8, 'Avatar: The Way of Water', '2026-06-20 14:00:00', 2, '100000.00', 'IMAX', 'Dolby Atmos', NULL, '3D001', 'Kursi Bergerak', NULL, NULL),
(9, 'Transformers One', '2026-06-20 17:00:00', 2, '100000.00', 'IMAX', 'Dolby Atmos', NULL, '3D002', 'Getaran', NULL, NULL),
(10, 'Dune: Part Two', '2026-06-21 14:00:00', 3, '110000.00', 'IMAX', 'Dolby Atmos', NULL, '3D003', 'Kursi Bergerak', NULL, NULL),
(11, 'Godzilla x Kong', '2026-06-21 18:00:00', 2, '110000.00', 'IMAX', 'Dolby Atmos', NULL, '3D004', 'Efek Angin', NULL, NULL),
(12, 'Interstellar', '2026-06-22 13:00:00', 4, '100000.00', 'IMAX', 'Dolby Atmos', NULL, '3D005', 'Getaran', NULL, NULL),
(13, 'The Batman', '2026-06-22 19:00:00', 2, '100000.00', 'IMAX', 'Dolby Atmos', NULL, '3D006', 'Efek Air', NULL, NULL),
(14, 'Jurassic World', '2026-06-23 16:00:00', 3, '110000.00', 'IMAX', 'Dolby Atmos', NULL, '3D007', 'Kursi Bergerak', NULL, NULL),
(15, 'Titanic', '2026-06-20 20:00:00', 2, '150000.00', 'Velvet', NULL, NULL, NULL, NULL, 'Premium', 'Ya'),
(16, 'La La Land', '2026-06-21 20:00:00', 2, '150000.00', 'Velvet', NULL, NULL, NULL, NULL, 'Premium', 'Ya'),
(17, 'The Notebook', '2026-06-22 20:00:00', 2, '155000.00', 'Velvet', NULL, NULL, NULL, NULL, 'Exclusive', 'Ya'),
(18, 'Me Before You', '2026-06-23 20:00:00', 2, '155000.00', 'Velvet', NULL, NULL, NULL, NULL, 'Exclusive', 'Ya'),
(19, 'Your Name', '2026-06-24 20:00:00', 3, '150000.00', 'Velvet', NULL, NULL, NULL, NULL, 'Premium', 'Ya'),
(20, 'A Silent Voice', '2026-06-25 20:00:00', 2, '150000.00', 'Velvet', NULL, NULL, NULL, NULL, 'Premium', 'Ya');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tabel_tiket`
--
ALTER TABLE `tabel_tiket`
  ADD PRIMARY KEY (`id_tiket`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tabel_tiket`
--
ALTER TABLE `tabel_tiket`
  MODIFY `id_tiket` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
