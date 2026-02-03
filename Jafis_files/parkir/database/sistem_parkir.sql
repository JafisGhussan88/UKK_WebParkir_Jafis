-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 03 Feb 2026 pada 08.04
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sistem_parkir`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `area_parkir`
--

CREATE TABLE `area_parkir` (
  `id` int(11) NOT NULL,
  `nama_area` varchar(50) NOT NULL,
  `jenis_kendaraan` enum('Mobil','Motor','Semua') NOT NULL,
  `kapasitas` int(11) NOT NULL,
  `tersedia` int(11) NOT NULL,
  `status` enum('Aktif','Nonaktif') DEFAULT 'Aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `area_parkir`
--

INSERT INTO `area_parkir` (`id`, `nama_area`, `jenis_kendaraan`, `kapasitas`, `tersedia`, `status`, `created_at`) VALUES
(1, 'Area A - Mobil', 'Mobil', 20, 16, 'Aktif', '2026-02-02 06:01:30'),
(2, 'Area B - Motor', 'Motor', 50, 49, 'Aktif', '2026-02-02 06:01:30'),
(3, 'Area C - Campuran', 'Semua', 30, 30, 'Aktif', '2026-02-02 06:01:30'),
(4, 'Lantai 1', 'Semua', 15, 15, 'Aktif', '2026-02-03 01:20:44'),
(5, 'Lantai 2', 'Semua', 15, 15, 'Aktif', '2026-02-03 01:22:17');

-- --------------------------------------------------------

--
-- Struktur dari tabel `kendaraan`
--

CREATE TABLE `kendaraan` (
  `id` int(11) NOT NULL,
  `nomor_plat` varchar(20) NOT NULL,
  `jenis_kendaraan` enum('Mobil','Motor') NOT NULL,
  `tanggal_masuk` datetime NOT NULL,
  `tanggal_keluar` datetime DEFAULT NULL,
  `status` enum('Masuk','Keluar') DEFAULT 'Masuk',
  `slot_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `biaya` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `kendaraan`
--

INSERT INTO `kendaraan` (`id`, `nomor_plat`, `jenis_kendaraan`, `tanggal_masuk`, `tanggal_keluar`, `status`, `slot_id`, `user_id`, `biaya`) VALUES
(6, 'C 5509 LPK', 'Mobil', '2026-02-02 02:44:00', '2026-02-02 08:44:47', 'Keluar', NULL, NULL, 99999999.99),
(9, 'B 5678 DEF', 'Motor', '2026-02-02 02:45:00', '2026-02-03 09:03:16', 'Keluar', NULL, NULL, 0.00),
(13, 'A 1239 ABV', 'Motor', '2026-02-02 04:44:00', '2026-02-03 13:44:28', 'Keluar', NULL, NULL, 10000.00),
(18, 'A 8299 UVM', 'Mobil', '2026-02-03 03:59:00', '2026-02-03 09:59:30', 'Keluar', 2, NULL, 4000.00),
(19, 'A 2555 UVM', 'Motor', '2026-02-03 07:24:00', '2026-02-03 13:36:40', 'Keluar', 4, NULL, 20000.00),
(20, 'A 8284 UVW', 'Motor', '2026-02-03 07:55:00', '2026-02-03 13:55:58', 'Keluar', 3, NULL, 0.00),
(21, 'A 8284 UVM', 'Motor', '2026-02-03 07:56:00', NULL, 'Masuk', 3, NULL, NULL);

--
-- Trigger `kendaraan`
--
DELIMITER $$
CREATE TRIGGER `transaksi_keluar` AFTER UPDATE ON `kendaraan` FOR EACH ROW BEGIN
    IF NEW.status = 'Keluar' AND OLD.status = 'Masuk' AND NEW.biaya > 0 THEN
        INSERT INTO transaksi (kendaraan_id, jenis_transaksi, jumlah, metode_pembayaran, status, keterangan)
        VALUES (NEW.id, 'Keluar', NEW.biaya, 'Cash', 'Sukses', 
                CONCAT('Parkir ', OLD.jenis_kendaraan, ' - ', OLD.nomor_plat));
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Struktur dari tabel `slot_parkir`
--

CREATE TABLE `slot_parkir` (
  `id` int(11) NOT NULL,
  `area_id` int(11) NOT NULL,
  `nomor_slot` varchar(10) NOT NULL,
  `status` enum('Tersedia','Terisi','Perbaikan') DEFAULT 'Tersedia',
  `kendaraan_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `slot_parkir`
--

INSERT INTO `slot_parkir` (`id`, `area_id`, `nomor_slot`, `status`, `kendaraan_id`) VALUES
(1, 1, 'A-01', 'Terisi', NULL),
(2, 1, 'A-02', 'Perbaikan', NULL),
(3, 2, 'B-01', 'Terisi', 21),
(4, 2, 'B-02', 'Tersedia', NULL),
(5, 3, 'C-01', 'Tersedia', NULL),
(6, 3, 'C-02', 'Tersedia', NULL),
(7, 4, 'Lantai 1-0', 'Tersedia', NULL),
(8, 4, 'Lantai 1-0', 'Tersedia', NULL),
(9, 4, 'Lantai 1-0', 'Tersedia', NULL),
(10, 4, 'Lantai 1-0', 'Tersedia', NULL),
(11, 4, 'Lantai 1-0', 'Tersedia', NULL),
(12, 4, 'Lantai 1-0', 'Tersedia', NULL),
(13, 4, 'Lantai 1-0', 'Tersedia', NULL),
(14, 4, 'Lantai 1-0', 'Tersedia', NULL),
(15, 4, 'Lantai 1-0', 'Tersedia', NULL),
(16, 4, 'Lantai 1-1', 'Tersedia', NULL),
(17, 4, 'Lantai 1-1', 'Tersedia', NULL),
(18, 4, 'Lantai 1-1', 'Tersedia', NULL),
(19, 4, 'Lantai 1-1', 'Tersedia', NULL),
(20, 4, 'Lantai 1-1', 'Tersedia', NULL),
(21, 4, 'Lantai 1-1', 'Tersedia', NULL),
(22, 5, 'Lantai 1-0', 'Tersedia', NULL),
(23, 5, 'Lantai 1-0', 'Tersedia', NULL),
(24, 5, 'Lantai 1-0', 'Tersedia', NULL),
(25, 5, 'Lantai 1-0', 'Tersedia', NULL),
(26, 5, 'Lantai 1-0', 'Tersedia', NULL),
(27, 5, 'Lantai 1-0', 'Tersedia', NULL),
(28, 5, 'Lantai 1-0', 'Tersedia', NULL),
(29, 5, 'Lantai 1-0', 'Tersedia', NULL),
(30, 5, 'Lantai 1-0', 'Tersedia', NULL),
(31, 5, 'Lantai 1-1', 'Tersedia', NULL),
(32, 5, 'Lantai 1-1', 'Tersedia', NULL),
(33, 5, 'Lantai 1-1', 'Tersedia', NULL),
(34, 5, 'Lantai 1-1', 'Tersedia', NULL),
(35, 5, 'Lantai 1-1', 'Tersedia', NULL),
(36, 5, 'Lantai 1-1', 'Tersedia', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tarif_parkir`
--

CREATE TABLE `tarif_parkir` (
  `id` int(11) NOT NULL,
  `jenis_kendaraan` enum('Mobil','Motor') NOT NULL,
  `tarif_per_jam` decimal(10,2) NOT NULL,
  `tarif_per_hari` decimal(10,2) DEFAULT NULL,
  `status` enum('Aktif','Nonaktif') DEFAULT 'Aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tarif_parkir`
--

INSERT INTO `tarif_parkir` (`id`, `jenis_kendaraan`, `tarif_per_jam`, `tarif_per_hari`, `status`, `created_at`) VALUES
(1, 'Mobil', 5000.00, 50000.00, 'Aktif', '2026-02-03 00:43:31'),
(2, 'Motor', 3000.00, 25000.00, 'Aktif', '2026-02-03 00:43:31');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi`
--

CREATE TABLE `transaksi` (
  `id` int(11) NOT NULL,
  `kendaraan_id` int(11) NOT NULL,
  `jenis_transaksi` enum('Masuk','Keluar','Topup') DEFAULT 'Keluar',
  `jumlah` decimal(10,2) NOT NULL,
  `metode_pembayaran` enum('Cash','E-money','Transfer') DEFAULT 'Cash',
  `status` enum('Sukses','Pending','Gagal') DEFAULT 'Sukses',
  `keterangan` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `transaksi`
--

INSERT INTO `transaksi` (`id`, `kendaraan_id`, `jenis_transaksi`, `jumlah`, `metode_pembayaran`, `status`, `keterangan`, `created_at`) VALUES
(1, 13, 'Masuk', 22000.00, 'Cash', 'Sukses', 'Parkir', '2026-02-03 06:22:39'),
(2, 13, 'Keluar', 10000.00, 'Cash', 'Sukses', '', '2026-02-03 06:26:09'),
(3, 6, 'Topup', 17500.00, 'Transfer', 'Sukses', '', '2026-02-03 06:27:00');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `level` enum('Admin','Petugas','Owner') DEFAULT 'Petugas',
  `status` enum('Aktif','Nonaktif') DEFAULT 'Aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama_lengkap`, `level`, `status`, `created_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrator System', 'Admin', 'Aktif', '2026-02-03 03:16:43'),
(2, 'petugas1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Petugas 1', 'Petugas', 'Aktif', '2026-02-03 03:16:43'),
(3, 'owner', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Pemilik Parkir', 'Owner', 'Aktif', '2026-02-03 03:16:43');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `area_parkir`
--
ALTER TABLE `area_parkir`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `kendaraan`
--
ALTER TABLE `kendaraan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `slot_id` (`slot_id`);

--
-- Indeks untuk tabel `slot_parkir`
--
ALTER TABLE `slot_parkir`
  ADD PRIMARY KEY (`id`),
  ADD KEY `area_id` (`area_id`),
  ADD KEY `kendaraan_id` (`kendaraan_id`);

--
-- Indeks untuk tabel `tarif_parkir`
--
ALTER TABLE `tarif_parkir`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kendaraan_id` (`kendaraan_id`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `area_parkir`
--
ALTER TABLE `area_parkir`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `kendaraan`
--
ALTER TABLE `kendaraan`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT untuk tabel `slot_parkir`
--
ALTER TABLE `slot_parkir`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT untuk tabel `tarif_parkir`
--
ALTER TABLE `tarif_parkir`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `kendaraan`
--
ALTER TABLE `kendaraan`
  ADD CONSTRAINT `kendaraan_ibfk_1` FOREIGN KEY (`slot_id`) REFERENCES `slot_parkir` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `slot_parkir`
--
ALTER TABLE `slot_parkir`
  ADD CONSTRAINT `slot_parkir_ibfk_1` FOREIGN KEY (`area_id`) REFERENCES `area_parkir` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `slot_parkir_ibfk_2` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE SET NULL;

--
-- Ketidakleluasaan untuk tabel `transaksi`
--
ALTER TABLE `transaksi`
  ADD CONSTRAINT `transaksi_ibfk_1` FOREIGN KEY (`kendaraan_id`) REFERENCES `kendaraan` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
