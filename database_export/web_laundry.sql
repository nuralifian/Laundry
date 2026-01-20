-- phpMyAdmin SQL Dump
-- version 5.1.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 20, 2026 at 04:01 AM
-- Server version: 5.7.33
-- PHP Version: 8.3.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `web_laundry`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_12_18_105227_create_paket_layanans_table', 1),
(5, '2025_12_18_105227_create_pelanggans_table', 1),
(6, '2025_12_18_105227_create_pesanans_table', 1),
(7, '2025_12_18_105228_create_pembayarans_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `paket_layanans`
--

CREATE TABLE `paket_layanans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_paket` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `harga` decimal(10,2) NOT NULL,
  `jenis` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `paket_layanans`
--

INSERT INTO `paket_layanans` (`id`, `nama_paket`, `deskripsi`, `harga`, `jenis`, `created_at`, `updated_at`) VALUES
(1, 'Paket Cuci Komplit Reguler', 'Cuci, Kering, dan setrika standar. Bersih, Rapi, Siap pakai', '17000.00', 'Cuci Komplit', '2026-01-08 02:48:09', '2026-01-12 03:59:42'),
(2, 'Paket Cuci Komplit Express', 'cuci lengkap dengan prosess lebih cepat untuk kebutuhan mendesak', '15000.00', 'Cuci Komplit', '2026-01-08 02:48:45', '2026-01-08 03:02:53'),
(3, 'Paket Cuci Komplit Premium', 'menggunakan deterjen khusus dan perawatan ekstra agar pakaian lebih awet', '25000.00', 'Cuci Komplit', '2026-01-08 02:49:30', '2026-01-09 07:00:08'),
(4, 'Paket Dry Clean Reguler', 'pembersih tanpa air untuk pakaian berbahan sensitif', '10000.00', 'Dry Clean', '2026-01-08 03:06:22', '2026-01-08 03:06:22'),
(5, 'Paket Dry Clean PremiuM', 'perawatan khusus untuk pakaian mahal seperti jas dan gaun.', '15000.00', 'Dry Clean', '2026-01-08 03:08:53', '2026-01-18 13:17:25'),
(6, 'Dry Clean Express', 'Dry clean dengan waktu pengerjaan lebih singkat.', '22000.00', 'Dry Clean', '2026-01-08 03:10:18', '2026-01-09 06:31:40'),
(7, 'Cuci Kemeja Satuan', 'Pencucian satuan  khusus kemeja agar lebih rapi dan bersih', '5000.00', 'Cuci Satuan', '2026-01-08 03:11:34', '2026-01-08 03:11:34'),
(8, 'Cuci Jaket Satuan', 'Perawatan jaket tanpa merusak bahan dan bentuk.', '5000.00', 'Cuci Satuan', '2026-01-08 03:12:12', '2026-01-08 03:12:12'),
(9, 'Celana Satuan', NULL, '6000.00', 'Cuci Satuan', '2026-01-19 04:05:44', '2026-01-19 04:05:44');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pelanggans`
--

CREATE TABLE `pelanggans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telepon` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tgl_daftar` date DEFAULT NULL,
  `status_member` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pelanggans`
--

INSERT INTO `pelanggans` (`id`, `nama`, `alamat`, `telepon`, `email`, `tgl_daftar`, `status_member`, `created_at`, `updated_at`) VALUES
(1, 'Elga', 'Pagerluyung gedeg, kab.mojokerto', '083832305680', NULL, '2026-01-08', 0, '2026-01-08 03:15:58', '2026-01-08 03:15:58'),
(2, 'Wan', 'pulorejo', '0897654764', NULL, '2026-01-09', 0, '2026-01-09 03:11:21', '2026-01-09 03:11:21'),
(3, 'Alipp', 'samben', '0876954234', NULL, '2026-01-09', 0, '2026-01-09 03:15:47', '2026-01-09 03:15:47'),
(4, 'chenn', 'jombang', '0897656743', NULL, '2026-01-12', 0, '2026-01-12 01:19:36', '2026-01-12 01:19:36'),
(5, 'aldi', 'kranggan', '08976534223', NULL, '2026-01-12', 0, '2026-01-12 04:23:51', '2026-01-12 04:23:51'),
(6, 'fika', 'prajurit kulon', '08465394823111', NULL, '2026-01-12', 0, '2026-01-12 04:32:56', '2026-01-12 04:32:56'),
(7, 'hamud', 'pulo', '1480192812094', NULL, '2026-01-12', 0, '2026-01-12 04:39:01', '2026-01-12 04:39:01'),
(8, 'rafaiz', 'pulorejo', '08924567789', NULL, '2026-01-18', 0, '2026-01-18 13:21:02', '2026-01-18 13:21:02'),
(9, 'iyak', 'bekucuk', '0892341823', NULL, '2026-01-19', 0, '2026-01-19 03:58:57', '2026-01-19 03:58:57'),
(10, 'nuy', 'cakarayam', '09876785432', NULL, '2026-01-19', 0, '2026-01-19 06:17:08', '2026-01-19 06:17:08'),
(11, 'ohman', 'jetis', '0876965432', NULL, '2026-01-19', 0, '2026-01-19 06:39:16', '2026-01-19 06:39:16'),
(12, 'humit', 'sumobito', '098786544', NULL, '2026-01-19', 0, '2026-01-19 06:42:14', '2026-01-19 06:42:14');

-- --------------------------------------------------------

--
-- Table structure for table `pembayarans`
--

CREATE TABLE `pembayarans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pesanan_id` bigint(20) UNSIGNED NOT NULL,
  `tgl_bayar` datetime DEFAULT NULL,
  `metode_bayar` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jumlah_bayar` decimal(10,2) NOT NULL DEFAULT '0.00',
  `keterangan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pembayarans`
--

INSERT INTO `pembayarans` (`id`, `pesanan_id`, `tgl_bayar`, `metode_bayar`, `jumlah_bayar`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 1, '2026-01-12 08:17:01', 'cash', '30000.00', NULL, '2026-01-08 03:16:22', '2026-01-12 01:17:01'),
(2, 2, '2026-01-12 08:15:14', 'qris', '20000.00', NULL, '2026-01-09 03:12:33', '2026-01-12 01:15:14'),
(3, 3, '2026-01-12 08:16:36', 'cash', '50000.00', 'tunai', '2026-01-09 03:18:03', '2026-01-12 01:16:36'),
(4, 4, '2026-01-12 08:20:25', 'cash', '20000.00', NULL, '2026-01-12 01:20:25', '2026-01-12 01:20:25'),
(5, 5, '2026-01-12 11:25:23', 'cash', '200000.00', NULL, '2026-01-12 04:24:39', '2026-01-12 04:25:23'),
(6, 6, '2026-01-12 11:34:03', 'qris', '50000.00', 'ed', '2026-01-12 04:34:03', '2026-01-12 04:34:03'),
(7, 7, '2026-01-12 11:40:42', 'cash', '230000.00', NULL, '2026-01-12 04:39:52', '2026-01-12 04:40:42'),
(8, 9, '2026-01-19 10:59:35', 'cash', '60000.00', NULL, '2026-01-19 03:59:35', '2026-01-19 03:59:35'),
(9, 8, '2026-01-19 11:01:36', 'cash', '40000.00', NULL, '2026-01-19 04:01:36', '2026-01-19 04:01:36'),
(10, 10, '2026-01-19 13:22:01', 'cash', '130000.00', NULL, '2026-01-19 06:22:01', '2026-01-19 06:22:01'),
(11, 11, '2026-01-19 13:54:07', 'cash', '60000.00', NULL, '2026-01-19 06:39:52', '2026-01-19 06:54:07'),
(12, 12, '2026-01-19 13:48:59', 'cash', '50000.00', NULL, '2026-01-19 06:48:59', '2026-01-19 06:48:59');

-- --------------------------------------------------------

--
-- Table structure for table `pesanans`
--

CREATE TABLE `pesanans` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pelanggan_id` bigint(20) UNSIGNED NOT NULL,
  `paket_layanan_id` bigint(20) UNSIGNED NOT NULL,
  `tgl_masuk` datetime NOT NULL,
  `tgl_selesai` datetime DEFAULT NULL,
  `total_berat` decimal(5,2) DEFAULT NULL,
  `jumlah_item` int(11) DEFAULT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'baru',
  `total_bayar` decimal(10,2) NOT NULL DEFAULT '0.00',
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pesanans`
--

INSERT INTO `pesanans` (`id`, `pelanggan_id`, `paket_layanan_id`, `tgl_masuk`, `tgl_selesai`, `total_berat`, `jumlah_item`, `status`, `total_bayar`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 1, 2, '2026-01-08 10:15:00', '2026-01-10 10:15:00', '2.00', NULL, 'diambil', '30000.00', 'harus bersih', '2026-01-08 03:15:58', '2026-01-12 01:18:03'),
(2, 2, 3, '2026-01-09 10:10:00', '2026-01-10 11:00:00', '1.00', NULL, 'diambil', '15000.00', 'baju luntur dipisah', '2026-01-09 03:11:21', '2026-01-09 03:13:50'),
(3, 3, 6, '2026-01-09 10:15:00', '2026-01-12 10:15:00', '2.00', NULL, 'diambil', '40000.00', NULL, '2026-01-09 03:15:47', '2026-01-09 06:29:24'),
(4, 4, 7, '2026-01-12 08:19:00', '2026-01-13 08:19:00', NULL, 3, 'diambil', '15000.00', NULL, '2026-01-12 01:19:36', '2026-01-18 13:19:00'),
(5, 5, 2, '2026-01-12 11:23:00', '2026-01-13 11:23:00', '10.00', NULL, 'diambil', '150000.00', NULL, '2026-01-12 04:23:51', '2026-01-18 13:21:20'),
(6, 6, 5, '2026-01-01 11:32:00', '2026-01-28 13:34:00', '3.00', NULL, 'diambil', '45000.00', 'baju putih pisah', '2026-01-12 04:32:56', '2026-01-19 04:01:03'),
(7, 7, 5, '2026-01-12 11:38:00', '2026-01-13 11:38:00', '15.00', NULL, 'proses', '225000.00', 'cepat', '2026-01-12 04:39:01', '2026-01-19 06:09:27'),
(8, 8, 8, '2026-01-18 20:20:00', '2026-01-19 20:20:00', NULL, 6, 'diambil', '30000.00', NULL, '2026-01-18 13:21:02', '2026-01-19 04:01:47'),
(9, 9, 7, '2026-01-19 10:58:00', '2026-01-20 10:58:00', NULL, 10, 'diambil', '50000.00', NULL, '2026-01-19 03:58:57', '2026-01-19 04:03:05'),
(10, 10, 3, '2026-01-19 13:16:00', '2026-01-20 13:16:00', '5.00', NULL, 'baru', '125000.00', NULL, '2026-01-19 06:17:08', '2026-01-19 06:17:08'),
(11, 11, 6, '2026-01-19 13:39:00', '2026-01-20 13:39:00', '2.00', NULL, 'proses', '44000.00', NULL, '2026-01-19 06:39:16', '2026-01-19 06:41:23'),
(12, 12, 2, '2026-01-19 13:42:00', '2026-01-21 13:42:00', '3.00', NULL, 'baru', '45000.00', NULL, '2026-01-19 06:42:14', '2026-01-19 06:42:14');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('LYrZGi4qKOilcug8O63hvsI3xWh99x2mAPMdPtDH', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36 Edg/144.0.0.0', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiVlJTUmU0d0F1U1BiT1loRnAyZ0IwT2M0OUxYZE95OW15ejBvOVZEYiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6OToiZGFzaGJvYXJkIjt9czozOiJ1cmwiO2E6MDp7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1768880341);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama_lengkap` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'admin',
  `can_login` tinyint(1) NOT NULL DEFAULT '1',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `last_login_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nama_lengkap`, `email`, `username`, `email_verified_at`, `password`, `role`, `can_login`, `is_active`, `last_login_at`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin Laundry', 'admin@laundry.test', 'admin', '2026-01-08 01:00:13', '$2y$12$UH3rOrTGEU1CwCGpxjqwKe7ZFjByu08AhY2Tkb66mYRIhXCz7VvXW', 'admin', 1, 1, NULL, NULL, '2026-01-08 00:54:54', '2026-01-08 01:00:13'),
(2, 'Chenn', 'Chenn@gmail.com', 'Chennan', NULL, NULL, 'karyawan', 0, 1, NULL, NULL, '2026-01-08 00:54:54', '2026-01-08 03:44:53'),
(3, 'Wanlip', 'wanlip@gmail.com', 'Wanlip', NULL, NULL, 'karyawan', 0, 1, NULL, NULL, '2026-01-08 00:54:54', '2026-01-08 03:46:03'),
(4, 'davin', 'Dvin@gmail.com', 'davinGeng', NULL, NULL, 'karyawan', 0, 1, NULL, NULL, '2026-01-12 04:01:20', '2026-01-12 04:01:41');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `paket_layanans`
--
ALTER TABLE `paket_layanans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `pelanggans`
--
ALTER TABLE `pelanggans`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pembayarans`
--
ALTER TABLE `pembayarans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pembayarans_pesanan_id_foreign` (`pesanan_id`);

--
-- Indexes for table `pesanans`
--
ALTER TABLE `pesanans`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pesanans_pelanggan_id_foreign` (`pelanggan_id`),
  ADD KEY `pesanans_paket_layanan_id_foreign` (`paket_layanan_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_username_unique` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `paket_layanans`
--
ALTER TABLE `paket_layanans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `pelanggans`
--
ALTER TABLE `pelanggans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `pembayarans`
--
ALTER TABLE `pembayarans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `pesanans`
--
ALTER TABLE `pesanans`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pembayarans`
--
ALTER TABLE `pembayarans`
  ADD CONSTRAINT `pembayarans_pesanan_id_foreign` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanans` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pesanans`
--
ALTER TABLE `pesanans`
  ADD CONSTRAINT `pesanans_paket_layanan_id_foreign` FOREIGN KEY (`paket_layanan_id`) REFERENCES `paket_layanans` (`id`),
  ADD CONSTRAINT `pesanans_pelanggan_id_foreign` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggans` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
