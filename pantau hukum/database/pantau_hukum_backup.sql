-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 20, 2026 at 09:30 AM
-- Server version: 10.11.19-MariaDB
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pantau_hukum`
--

-- --------------------------------------------------------

--
-- Table structure for table `antrean`
--

CREATE TABLE `antrean` (
  `id_antrean` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_layanan` int(11) NOT NULL,
  `tanggal_antrean` date NOT NULL,
  `nomor_antrean` int(11) NOT NULL,
  `status_antrean` enum('menunggu','dipanggil','selesai','batal','menunggu_konfirmasi','jadwal_ditetapkan','menunggu_pelayanan','sedang_dilayani','selesai_dilayani','dibatalkan') NOT NULL DEFAULT 'menunggu_konfirmasi',
  `tanggal_pelayanan` date DEFAULT NULL,
  `jam_pelayanan` time DEFAULT NULL,
  `ruangan` varchar(100) DEFAULT NULL,
  `catatan_pelayanan` text DEFAULT NULL,
  `waktu_selesai` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `antrean`
--

INSERT INTO `antrean` (`id_antrean`, `id_user`, `id_layanan`, `tanggal_antrean`, `nomor_antrean`, `status_antrean`, `created_at`) VALUES
(1, 6, 4, '2026-12-17', 1, 'dipanggil', '2026-12-17 10:23:11');

-- --------------------------------------------------------

--
-- Table structure for table `jadwal_sidang`
--

CREATE TABLE `jadwal_sidang` (
  `id_jadwal` int(11) NOT NULL,
  `id_perkara` int(11) NOT NULL,
  `tanggal_sidang` date NOT NULL,
  `waktu_sidang` time NOT NULL,
  `zona_waktu` enum('WIB','WITA','WIT') NOT NULL DEFAULT 'WIB',
  `lokasi` varchar(150) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permohonan_sidang`
--

CREATE TABLE `permohonan_sidang` (
  `id_permohonan` int(11) NOT NULL,
  `id_perkara` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `id_jadwal` int(11) DEFAULT NULL,
  `keterangan` text DEFAULT NULL,
  `status` enum('menunggu_jadwal','terkonfirmasi') NOT NULL DEFAULT 'menunggu_jadwal',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `layanan`
--

CREATE TABLE `layanan` (
  `id_layanan` int(11) NOT NULL,
  `nama_layanan` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `status` enum('aktif','nonaktif') NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `layanan`
--

INSERT INTO `layanan` (`id_layanan`, `nama_layanan`, `deskripsi`, `status`, `created_at`) VALUES
(2, 'Konsultasi Hukum', 'Memberikan layanan konsultasi kepada masyarakat mengenai permasalahan hukum, prosedur hukum, serta informasi mengenai hak dan kewajiban sesuai dengan ketentuan peraturan perundang-undangan.', 'aktif', '2026-12-17 10:09:51'),
(3, 'Pendaftaran Perkara', 'Melayani proses pendaftaran perkara bagi masyarakat yang ingin mengajukan perkara ke pengadilan, termasuk pemberian informasi mengenai persyaratan dokumen dan tahapan pendaftaran perkara.', 'aktif', '2026-12-17 10:10:05'),
(4, 'Informasi Perkara', 'Memberikan informasi kepada pengguna mengenai perkembangan dan status perkara yang telah terdaftar, sehingga pengguna dapat memantau proses penanganan perkara secara berkala.', 'aktif', '2026-12-17 10:10:18'),
(5, 'Konsultasi Administrasi', 'Memberikan bantuan informasi terkait persyaratan administrasi, kelengkapan dokumen, tata cara pengurusan berkas, serta prosedur pelayanan yang tersedia di pengadilan.', 'aktif', '2026-12-17 10:10:33');

-- --------------------------------------------------------

--
-- Table structure for table `notifikasi`
--

CREATE TABLE `notifikasi` (
  `id_notifikasi` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `pesan` text NOT NULL,
  `kanal` enum('push','email','sms') NOT NULL DEFAULT 'push',
  `status` enum('belum_dibaca','dibaca') NOT NULL DEFAULT 'belum_dibaca',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `perkara`
--

CREATE TABLE `perkara` (
  `id_perkara` int(11) NOT NULL,
  `id_user` int(11) NOT NULL,
  `nomor_perkara` varchar(100) NOT NULL,
  `nama_perkara` varchar(150) NOT NULL,
  `jenis_perkara` varchar(100) DEFAULT NULL,
  `status_perkara` varchar(100) NOT NULL DEFAULT 'Pengajuan Perkara',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `perkara`
--

INSERT INTO `perkara` (`id_perkara`, `id_user`, `nomor_perkara`, `nama_perkara`, `jenis_perkara`, `status_perkara`, `created_at`) VALUES
(1, 1, '001/PDT/2026', 'TES', 'TES', 'Selesai', '2026-12-17 09:06:08'),
(2, 6, '002/PDT/2026', 'tes2', 'tes2', 'Selesai', '2026-12-17 09:07:15');

-- --------------------------------------------------------

--
-- Table structure for table `riwayat_status_perkara`
--

CREATE TABLE `riwayat_status_perkara` (
  `id_riwayat` int(11) NOT NULL,
  `id_perkara` int(11) NOT NULL,
  `id_admin` int(11) NOT NULL,
  `status_sebelumnya` varchar(100) DEFAULT NULL,
  `status_baru` varchar(100) NOT NULL,
  `keterangan` text DEFAULT NULL,
  `waktu_perubahan` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id_user` int(11) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `nomor_telepon` varchar(20) DEFAULT NULL,
  `foto_profil` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','pengguna') NOT NULL DEFAULT 'pengguna',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id_user`, `nama_lengkap`, `email`, `nomor_telepon`, `foto_profil`, `password`, `role`, `created_at`) VALUES
(1, 'user', 'user1@pantauhukum.com', '081234567890', 'uploads/profile/06d9b5c65d85db66bca453c7657a9a2e.jpg', '$2y$12$9yvSn8wEOJasoB6fFYZwkuuUJN3WSToXof6uWRQEkH/tYCFqKUtwy', 'pengguna', '2026-12-14 11:29:59'),
(2, 'Administrator PANTAU-HUKUM 1', 'admin1@pantauhukum.com', '081234567890', 'uploads/profile/f271686903b8405368c83dd709b333c0.jpg', '$2y$12$PPq9lGrjY0ZJQCqeE9GtCuTNZnUao2oLLVwWFliB2keqqJ0SP3J1.', 'admin', '2026-12-14 11:50:11'),
(6, 'user', 'user2@pantauhukum.com', '081234567890', NULL, '$2y$12$0zImM3ZLaviCG/JDQ0kcx.FLkyU3flT7BFAdN9ODV7h1wQjGdQ5oe', 'pengguna', '2026-12-16 06:53:15'),
(7, 'user3', 'user3@pantauhukum.com', '081234567890', NULL, '$2y$12$6vynl7zDui0E4XlJ2SjOe.IRadXnTdmde38pzanS4Bgf6O9e06WIC', 'pengguna', '2026-12-17 08:14:12');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `antrean`
--
ALTER TABLE `antrean`
  ADD PRIMARY KEY (`id_antrean`),
  ADD UNIQUE KEY `id_layanan` (`id_layanan`,`tanggal_antrean`,`nomor_antrean`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `jadwal_sidang`
--
ALTER TABLE `jadwal_sidang`
  ADD PRIMARY KEY (`id_jadwal`),
  ADD KEY `id_perkara` (`id_perkara`);

--
-- Indexes for table `permohonan_sidang`
--
ALTER TABLE `permohonan_sidang`
  ADD PRIMARY KEY (`id_permohonan`),
  ADD KEY `id_perkara` (`id_perkara`),
  ADD KEY `id_user` (`id_user`),
  ADD KEY `id_jadwal` (`id_jadwal`);

--
-- Indexes for table `layanan`
--
ALTER TABLE `layanan`
  ADD PRIMARY KEY (`id_layanan`);

--
-- Indexes for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD PRIMARY KEY (`id_notifikasi`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `perkara`
--
ALTER TABLE `perkara`
  ADD PRIMARY KEY (`id_perkara`),
  ADD UNIQUE KEY `nomor_perkara` (`nomor_perkara`),
  ADD KEY `id_user` (`id_user`);

--
-- Indexes for table `riwayat_status_perkara`
--
ALTER TABLE `riwayat_status_perkara`
  ADD PRIMARY KEY (`id_riwayat`),
  ADD KEY `id_perkara` (`id_perkara`),
  ADD KEY `id_admin` (`id_admin`);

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
-- AUTO_INCREMENT for table `antrean`
--
ALTER TABLE `antrean`
  MODIFY `id_antrean` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `jadwal_sidang`
--
ALTER TABLE `jadwal_sidang`
  MODIFY `id_jadwal` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `permohonan_sidang`
--
ALTER TABLE `permohonan_sidang`
  MODIFY `id_permohonan` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `layanan`
--
ALTER TABLE `layanan`
  MODIFY `id_layanan` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `notifikasi`
--
ALTER TABLE `notifikasi`
  MODIFY `id_notifikasi` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `perkara`
--
ALTER TABLE `perkara`
  MODIFY `id_perkara` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `riwayat_status_perkara`
--
ALTER TABLE `riwayat_status_perkara`
  MODIFY `id_riwayat` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id_user` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `antrean`
--
ALTER TABLE `antrean`
  ADD CONSTRAINT `antrean_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`),
  ADD CONSTRAINT `antrean_ibfk_2` FOREIGN KEY (`id_layanan`) REFERENCES `layanan` (`id_layanan`);

--
-- Constraints for table `jadwal_sidang`
--
ALTER TABLE `jadwal_sidang`
  ADD CONSTRAINT `jadwal_sidang_ibfk_1` FOREIGN KEY (`id_perkara`) REFERENCES `perkara` (`id_perkara`);

--
-- Constraints for table `permohonan_sidang`
--
ALTER TABLE `permohonan_sidang`
  ADD CONSTRAINT `permohonan_sidang_ibfk_1` FOREIGN KEY (`id_perkara`) REFERENCES `perkara` (`id_perkara`),
  ADD CONSTRAINT `permohonan_sidang_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`),
  ADD CONSTRAINT `permohonan_sidang_ibfk_3` FOREIGN KEY (`id_jadwal`) REFERENCES `jadwal_sidang` (`id_jadwal`);

--
-- Constraints for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD CONSTRAINT `notifikasi_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);

--
-- Constraints for table `perkara`
--
ALTER TABLE `perkara`
  ADD CONSTRAINT `perkara_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`);

--
-- Constraints for table `riwayat_status_perkara`
--
ALTER TABLE `riwayat_status_perkara`
  ADD CONSTRAINT `riwayat_status_perkara_ibfk_1` FOREIGN KEY (`id_perkara`) REFERENCES `perkara` (`id_perkara`),
  ADD CONSTRAINT `riwayat_status_perkara_ibfk_2` FOREIGN KEY (`id_admin`) REFERENCES `users` (`id_user`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
