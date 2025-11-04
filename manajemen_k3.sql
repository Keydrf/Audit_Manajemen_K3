-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 04, 2025 at 01:40 PM
-- Server version: 8.0.30
-- PHP Version: 8.3.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `manajemen_k3`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_k3`
--

CREATE TABLE `audit_k3` (
  `id_audit` int NOT NULL,
  `tanggal_audit` date NOT NULL,
  `nama_auditor` varchar(100) DEFAULT NULL,
  `area_audit` varchar(100) DEFAULT NULL,
  `elemen_diperiksa` varchar(150) DEFAULT NULL,
  `kriteria` text,
  `hasil` enum('Sesuai','Tidak Sesuai','Kurang Sesuai') DEFAULT NULL,
  `keterangan` text,
  `potensi_bahaya` varchar(150) DEFAULT NULL,
  `dampak` varchar(150) DEFAULT NULL,
  `likelihood` int DEFAULT NULL,
  `severity` int DEFAULT NULL,
  `risk_level` int DEFAULT NULL,
  `tindakan_perbaikan` text,
  `status_tindak_lanjut` enum('Belum Selesai','Dalam Proses','Selesai') DEFAULT 'Belum Selesai'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `audit_k3`
--

INSERT INTO `audit_k3` (`id_audit`, `tanggal_audit`, `nama_auditor`, `area_audit`, `elemen_diperiksa`, `kriteria`, `hasil`, `keterangan`, `potensi_bahaya`, `dampak`, `likelihood`, `severity`, `risk_level`, `tindakan_perbaikan`, `status_tindak_lanjut`) VALUES
(1, '2025-10-15', 'Budi Santoso', 'Ruang Produksi', 'APAR (Alat Pemadam Api Ringan)', 'APAR harus tersedia, terisi penuh, dan mudah dijangkau', 'Sesuai', 'Semua APAR masih dalam masa berlaku', 'Kebakaran', 'Cedera dan kerugian material', 2, 4, 4, 'Pemeriksaan rutin tiap bulan', 'Selesai'),
(2, '2025-10-15', 'Budi Santoso', 'Ruang Produksi', 'Jalur Evakuasi', 'Jalur evakuasi bebas hambatan dan diberi tanda', 'Tidak Sesuai', 'Ada beberapa barang menumpuk di jalur keluar', 'Terlambat evakuasi', 'Luka atau korban jiwa', 3, 5, 5, 'Bersihkan area, pasang tanda arah evakuasi', 'Dalam Proses'),
(3, '2025-10-16', 'Siti Rahma', 'Gudang Utama', 'Penataan Bahan Kimia', 'Bahan kimia disimpan sesuai label dan dipisah dari bahan makanan', 'Sesuai', 'Sudah sesuai prosedur penyimpanan', 'Tumpahan bahan kimia', 'Iritasi kulit, korosif', 2, 3, 3, 'Cek label dan wadah tiap minggu', 'Selesai'),
(4, '2025-10-17', 'Andi Saputra', 'Bengkel', 'Penggunaan APD', 'Semua pekerja harus memakai APD lengkap', 'Kurang Sesuai', 'Beberapa pekerja tidak memakai masker', 'Debu logam', 'Gangguan pernapasan', 4, 3, 5, 'Edukasi ulang pentingnya APD', 'Dalam Proses'),
(5, '2025-10-18', 'Siti Rahma', 'Ruang Kantor', 'Penerangan', 'Penerangan cukup dan tidak menyebabkan silau', 'Sesuai', 'Semua ruangan sudah menggunakan lampu LED', 'Kurangnya cahaya', 'Kelelahan mata', 1, 2, 2, 'Tidak ada tindakan tambahan', 'Selesai'),
(6, '2025-10-19', 'Budi Santoso', 'Area Parkir', 'Rambu Keselamatan', 'Rambu harus jelas dan mudah terlihat', 'Sesuai', 'Rambu terlihat baik', 'Tidak adanya rambu', 'Kesalahan evakuasi', 2, 3, 4, 'Cek rutin visibilitas rambu', 'Selesai'),
(7, '2025-10-20', 'Andi Saputra', 'Area Produksi', 'Ventilasi Ruangan', 'Ventilasi harus cukup untuk pembuangan asap', 'Tidak Sesuai', 'Udara terasa pengap, kipas rusak', 'Asap tertahan', 'Gangguan pernapasan', 4, 4, 2, 'Tambahkan exhaust fan baru', 'Belum Selesai'),
(8, '2025-11-04', 'Keysha Cantik', 'Lorong', 'Kepala', 'dgwue', 'Sesuai', 'sdyer', 'bahaya wir', 'matii', 2, 3, 1, 'benakno', 'Dalam Proses'),
(10, '2025-11-05', 'Hunka', 'Taman', 'Gazebo', 'Kokoh', 'Kurang Sesuai', 'mleyot dikit', 'sedikit mencemaskan', 'tibo anake uwong', 3, 4, 3, 'ganti kayu lek', 'Belum Selesai');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_k3`
--
ALTER TABLE `audit_k3`
  ADD PRIMARY KEY (`id_audit`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit_k3`
--
ALTER TABLE `audit_k3`
  MODIFY `id_audit` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
