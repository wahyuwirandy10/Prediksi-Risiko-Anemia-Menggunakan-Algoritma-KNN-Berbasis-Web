-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 08, 2026 at 02:11 AM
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
-- Database: `anemia_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `prediksi`
--

CREATE TABLE `prediksi` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `gender` tinyint(1) NOT NULL COMMENT '0=Perempuan, 1=Laki-laki',
  `hemoglobin` decimal(5,2) NOT NULL,
  `mch` decimal(5,2) NOT NULL,
  `mchc` decimal(5,2) NOT NULL,
  `mcv` decimal(5,2) NOT NULL,
  `hasil` tinyint(1) NOT NULL COMMENT '0=Tidak Anemia, 1=Anemia',
  `hasil_label` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `probabilitas_anemia` decimal(5,2) NOT NULL,
  `probabilitas_normal` decimal(5,2) NOT NULL,
  `tingkat_risiko` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `interpretasi` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `prediksi`
--

INSERT INTO `prediksi` (`id`, `user_id`, `gender`, `hemoglobin`, `mch`, `mchc`, `mcv`, `hasil`, `hasil_label`, `probabilitas_anemia`, `probabilitas_normal`, `tingkat_risiko`, `interpretasi`, `created_at`) VALUES
(1, 6, 0, '14.90', '22.70', '29.10', '83.70', 0, 'Tidak Anemia', '0.00', '100.00', 'Sangat Rendah', 'MCH rendah (< 27 pg) - kemungkinan anemia mikrositik|MCHC rendah (< 32 g/dL) - anemia hipokromik', '2026-06-07 14:44:24'),
(2, 6, 1, '9.00', '21.50', '29.60', '71.20', 1, 'Anemia', '100.00', '0.00', 'Sangat Tinggi', 'Hemoglobin rendah (< 12 g/dL) - indikator kuat anemia|MCH rendah (< 27 pg) - kemungkinan anemia mikrositik|MCHC rendah (< 32 g/dL) - anemia hipokromik|MCV rendah (< 80 fL) - anemia mikrositik', '2026-06-07 14:47:42'),
(3, 7, 0, '6.50', '16.20', '26.10', '62.00', 1, 'Anemia', '100.00', '0.00', 'Sangat Tinggi', 'Hemoglobin rendah (< 12 g/dL) - indikator kuat anemia|MCH rendah (< 27 pg) - kemungkinan anemia mikrositik|MCHC rendah (< 32 g/dL) - anemia hipokromik|MCV rendah (< 80 fL) - anemia mikrositik', '2026-06-07 16:09:48'),
(4, 7, 0, '21.00', '21.00', '34.00', '76.00', 0, 'Tidak Anemia', '0.00', '100.00', 'Sangat Rendah', 'MCH rendah (< 27 pg) - kemungkinan anemia mikrositik|MCV rendah (< 80 fL) - anemia mikrositik', '2026-06-07 17:22:13'),
(5, 7, 0, '12.70', '19.10', '29.80', '84.30', 0, 'Tidak Anemia', '0.00', '100.00', 'Sangat Rendah', 'Hemoglobin dalam batas rendah normal|MCH rendah (< 27 pg) - kemungkinan anemia mikrositik|MCHC rendah (< 32 g/dL) - anemia hipokromik', '2026-06-07 17:23:18'),
(6, 7, 0, '12.70', '19.10', '29.80', '84.30', 0, 'Tidak Anemia', '0.00', '100.00', 'Sangat Rendah', 'Hemoglobin dalam batas rendah normal|MCH rendah (< 27 pg) - kemungkinan anemia mikrositik|MCHC rendah (< 32 g/dL) - anemia hipokromik', '2026-06-07 17:23:19'),
(7, 7, 0, '12.70', '19.10', '29.80', '84.30', 0, 'Tidak Anemia', '0.00', '100.00', 'Sangat Rendah', 'Hemoglobin dalam batas rendah normal|MCH rendah (< 27 pg) - kemungkinan anemia mikrositik|MCHC rendah (< 32 g/dL) - anemia hipokromik', '2026-06-07 17:23:34'),
(8, 7, 0, '12.70', '19.10', '29.80', '84.30', 0, 'Tidak Anemia', '0.00', '100.00', 'Sangat Rendah', 'Hemoglobin dalam batas rendah normal|MCH rendah (< 27 pg) - kemungkinan anemia mikrositik|MCHC rendah (< 32 g/dL) - anemia hipokromik', '2026-06-07 17:24:17'),
(9, 7, 0, '12.70', '19.10', '29.80', '84.30', 1, 'Anemia', '60.00', '40.00', 'Tinggi', 'Hemoglobin dalam batas rendah normal|MCH rendah (< 27 pg) - kemungkinan anemia mikrositik|MCHC rendah (< 32 g/dL) - anemia hipokromik', '2026-06-07 17:26:02'),
(10, 7, 0, '12.70', '19.10', '29.80', '84.30', 0, 'Tidak Anemia', '0.00', '100.00', 'Sangat Rendah', 'Hemoglobin dalam batas rendah normal|MCH rendah (< 27 pg) - kemungkinan anemia mikrositik|MCHC rendah (< 32 g/dL) - anemia hipokromik', '2026-06-07 17:43:04'),
(11, 7, 0, '12.70', '19.10', '29.80', '84.30', 0, 'Tidak Anemia', '0.00', '100.00', 'Sangat Rendah', 'Hemoglobin dalam batas rendah normal|MCH rendah (< 27 pg) - kemungkinan anemia mikrositik|MCHC rendah (< 32 g/dL) - anemia hipokromik', '2026-06-07 17:43:05'),
(12, 7, 0, '12.70', '19.10', '29.80', '84.30', 0, 'Tidak Anemia', '0.00', '100.00', 'Sangat Rendah', 'Hemoglobin dalam batas rendah normal|MCH rendah (< 27 pg) - kemungkinan anemia mikrositik|MCHC rendah (< 32 g/dL) - anemia hipokromik', '2026-06-07 17:44:14'),
(13, 7, 0, '12.70', '19.10', '29.80', '84.30', 0, 'Tidak Anemia', '0.00', '100.00', 'Sangat Rendah', 'Hemoglobin dalam batas rendah normal|MCH rendah (< 27 pg) - kemungkinan anemia mikrositik|MCHC rendah (< 32 g/dL) - anemia hipokromik', '2026-06-07 17:44:16'),
(14, 7, 0, '12.70', '19.10', '29.80', '84.30', 0, 'Tidak Anemia', '0.00', '100.00', 'Sangat Rendah', 'Hemoglobin dalam batas rendah normal|MCH rendah (< 27 pg) - kemungkinan anemia mikrositik|MCHC rendah (< 32 g/dL) - anemia hipokromik', '2026-06-07 17:44:17'),
(15, 7, 0, '12.70', '19.10', '29.80', '84.30', 0, 'Tidak Anemia', '0.00', '100.00', 'Sangat Rendah', 'Hemoglobin dalam batas rendah normal|MCH rendah (< 27 pg) - kemungkinan anemia mikrositik|MCHC rendah (< 32 g/dL) - anemia hipokromik', '2026-06-07 17:44:17'),
(16, 7, 0, '12.70', '19.10', '29.80', '84.30', 0, 'Tidak Anemia', '0.00', '100.00', 'Sangat Rendah', 'Hemoglobin dalam batas rendah normal|MCH rendah (< 27 pg) - kemungkinan anemia mikrositik|MCHC rendah (< 32 g/dL) - anemia hipokromik', '2026-06-07 17:44:18'),
(17, 7, 0, '12.70', '19.10', '29.80', '84.30', 0, 'Tidak Anemia', '0.00', '100.00', 'Sangat Rendah', 'Hemoglobin dalam batas rendah normal|MCH rendah (< 27 pg) - kemungkinan anemia mikrositik|MCHC rendah (< 32 g/dL) - anemia hipokromik', '2026-06-07 17:44:19'),
(18, 7, 0, '12.70', '19.10', '29.80', '84.30', 0, 'Tidak Anemia', '0.00', '100.00', 'Sangat Rendah', 'Hemoglobin dalam batas rendah normal|MCH rendah (< 27 pg) - kemungkinan anemia mikrositik|MCHC rendah (< 32 g/dL) - anemia hipokromik', '2026-06-07 17:44:20'),
(19, 7, 0, '12.70', '19.10', '29.80', '84.30', 0, 'Tidak Anemia', '0.00', '100.00', 'Sangat Rendah', 'Hemoglobin dalam batas rendah normal|MCH rendah (< 27 pg) - kemungkinan anemia mikrositik|MCHC rendah (< 32 g/dL) - anemia hipokromik', '2026-06-07 17:44:20'),
(20, 7, 0, '12.70', '19.10', '29.80', '84.30', 0, 'Tidak Anemia', '0.00', '100.00', 'Sangat Rendah', 'Hemoglobin dalam batas rendah normal|MCH rendah (< 27 pg) - kemungkinan anemia mikrositik|MCHC rendah (< 32 g/dL) - anemia hipokromik', '2026-06-07 17:44:20'),
(21, 7, 0, '12.70', '19.10', '29.80', '84.30', 0, 'Tidak Anemia', '0.00', '100.00', 'Sangat Rendah', 'Hemoglobin dalam batas rendah normal|MCH rendah (< 27 pg) - kemungkinan anemia mikrositik|MCHC rendah (< 32 g/dL) - anemia hipokromik', '2026-06-07 17:44:21'),
(22, 7, 0, '12.70', '19.10', '29.80', '84.30', 0, 'Tidak Anemia', '0.00', '100.00', 'Sangat Rendah', 'Hemoglobin dalam batas rendah normal|MCH rendah (< 27 pg) - kemungkinan anemia mikrositik|MCHC rendah (< 32 g/dL) - anemia hipokromik', '2026-06-07 17:44:21'),
(23, 7, 0, '12.70', '19.10', '29.80', '84.30', 0, 'Tidak Anemia', '0.00', '100.00', 'Sangat Rendah', 'Hemoglobin dalam batas rendah normal|MCH rendah (< 27 pg) - kemungkinan anemia mikrositik|MCHC rendah (< 32 g/dL) - anemia hipokromik', '2026-06-07 17:44:22'),
(24, 7, 0, '12.70', '19.10', '29.80', '84.30', 0, 'Tidak Anemia', '0.00', '100.00', 'Sangat Rendah', 'Hemoglobin dalam batas rendah normal|MCH rendah (< 27 pg) - kemungkinan anemia mikrositik|MCHC rendah (< 32 g/dL) - anemia hipokromik', '2026-06-07 17:44:22'),
(25, 7, 0, '12.70', '19.10', '29.80', '84.30', 0, 'Tidak Anemia', '0.00', '100.00', 'Sangat Rendah', 'Hemoglobin dalam batas rendah normal|MCH rendah (< 27 pg) - kemungkinan anemia mikrositik|MCHC rendah (< 32 g/dL) - anemia hipokromik', '2026-06-07 17:44:38'),
(26, 7, 0, '12.70', '19.10', '29.80', '84.10', 0, 'Tidak Anemia', '0.00', '100.00', 'Sangat Rendah', 'Hemoglobin dalam batas rendah normal|MCH rendah (< 27 pg) - kemungkinan anemia mikrositik|MCHC rendah (< 32 g/dL) - anemia hipokromik', '2026-06-07 17:45:11'),
(27, 7, 0, '12.70', '19.10', '29.80', '84.10', 1, 'Anemia', '60.00', '40.00', 'Tinggi', 'Hemoglobin dalam batas rendah normal|MCH rendah (< 27 pg) - kemungkinan anemia mikrositik|MCHC rendah (< 32 g/dL) - anemia hipokromik', '2026-06-07 18:05:35'),
(28, 6, 0, '15.30', '28.90', '31.60', '76.30', 0, 'Tidak Anemia', '0.00', '100.00', 'Sangat Rendah', 'MCHC rendah (< 32 g/dL) - anemia hipokromik|MCV rendah (< 80 fL) - anemia mikrositik', '2026-06-07 18:44:19'),
(29, 6, 0, '11.30', '24.10', '30.80', '74.70', 1, 'Anemia', '60.00', '40.00', 'Tinggi', 'Hemoglobin rendah (< 12 g/dL) - indikator kuat anemia|MCH rendah (< 27 pg) - kemungkinan anemia mikrositik|MCHC rendah (< 32 g/dL) - anemia hipokromik|MCV rendah (< 80 fL) - anemia mikrositik', '2026-06-07 18:45:02');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `umur` int NOT NULL,
  `role` enum('admin','user') COLLATE utf8mb4_unicode_ci DEFAULT 'user',
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama`, `username`, `email`, `password`, `umur`, `role`, `avatar`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin', 'admin@anemia.ac.id', '0192023a7bbd73250516f069df18b500', 25, 'admin', NULL, '2026-06-07 13:17:09', '2026-06-07 13:17:09'),
(2, 'Budi Santoso', 'budi', 'budi@email.com', '482c811da5d5b4bc6d497ffa98491e38', 22, 'user', NULL, '2026-06-07 13:17:09', '2026-06-07 13:17:09'),
(3, 'Siti Rahayu', 'siti', 'siti@email.com', '482c811da5d5b4bc6d497ffa98491e38', 20, 'user', NULL, '2026-06-07 13:17:09', '2026-06-07 13:17:09'),
(6, 'Wahyu Wirandy', 'whywrdy10', 'wahyu.wirandy2003@gmail.com', '9cf444a025420febc819944735a80c1d', 22, 'user', NULL, '2026-06-07 13:59:00', '2026-06-07 13:59:00'),
(7, 'Ilfa Hani', 'hani', 'ilfahani93@gmail.com', '53346812f9a200de2e150cea383c3651', 21, 'user', NULL, '2026-06-07 14:52:28', '2026-06-07 14:52:28');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `prediksi`
--
ALTER TABLE `prediksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `prediksi`
--
ALTER TABLE `prediksi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `prediksi`
--
ALTER TABLE `prediksi`
  ADD CONSTRAINT `prediksi_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
