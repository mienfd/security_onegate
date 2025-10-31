-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 08, 2025 at 01:08 PM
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
-- Database: `security_reporting`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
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
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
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
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_09_08_033250_create_reports_table', 1),
(5, '2025_09_09_030044_update_role_enum_in_users_table', 1),
(7, '2025_09_09_062300_add_status_to_reports_table', 2),
(8, '2025_10_03_083935_add_alasan_ditolak_to_reports_table', 2),
(9, '2025_10_03_085346_add_alasan_to_reports_table', 2),
(10, '2025_10_06_042455_update_status_enum_in_reports_table', 3),
(11, '2025_10_06_045648_fix_status_enum_in_reports_table', 4),
(12, '2025_10_07_083904_change_status_to_string_in_reports_table', 5),
(13, '2025_10_08_010910_update_status_values_in_reports_table', 6);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `jenis` enum('Surat Terima Jaga','Kejadian','Patroli','P2K3') NOT NULL,
  `tanggal` date NOT NULL,
  `lokasi` enum('Kuala Tanjung','Tanjung Gading') NOT NULL,
  `shift` enum('1','2','3') NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `lampiran` varchar(255) DEFAULT NULL,
  `created_by` bigint(20) UNSIGNED NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `alasan_ditolak` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`id`, `jenis`, `tanggal`, `lokasi`, `shift`, `judul`, `deskripsi`, `lampiran`, `created_by`, `status`, `alasan_ditolak`, `created_at`, `updated_at`) VALUES
(1, 'Surat Terima Jaga', '2025-09-27', 'Tanjung Gading', '2', 'Terima Jaga', '1234', 'lampiran/XSEyq1jvZfGpiVA7KrO6X69fM4ujQsLNGF4vLign.jpg', 3, 'pending', NULL, '2025-09-14 20:52:57', '2025-09-16 01:09:20'),
(2, 'Patroli', '2025-09-27', 'Tanjung Gading', '2', 'NANANA', 'NANANANA', NULL, 3, 'pending', NULL, '2025-09-14 23:10:02', '2025-09-16 01:09:24'),
(4, 'Patroli', '2025-09-20', 'Tanjung Gading', '3', 'abcd', 'lalalala', 'lampiran/0vZrmRPOaKzj0nHtW4Y8ejjgl1UieevuKS3n6zat.jpg', 3, 'pending', NULL, '2025-09-14 23:13:25', '2025-09-17 00:38:56'),
(5, 'Kejadian', '2025-09-25', 'Tanjung Gading', '3', 'LA LA LOST YOU', 'matcha latte', NULL, 3, 'pending', NULL, '2025-09-14 23:14:44', '2025-09-16 23:26:31'),
(6, 'Surat Terima Jaga', '2025-09-12', 'Kuala Tanjung', '2', 'apaya', 'yayaya', NULL, 3, 'pending', NULL, '2025-09-14 23:26:14', '2025-09-14 23:26:14'),
(7, 'Surat Terima Jaga', '2025-09-20', 'Tanjung Gading', '2', 'hahahaha', 'comptia security', 'lampiran/JZmlzZglz3C5Er41XoN68BHJ4RDvxiYByeQ2eBSX.jpg', 3, 'pending', NULL, '2025-09-17 18:40:28', '2025-09-17 18:40:28'),
(8, 'Patroli', '2025-09-12', 'Tanjung Gading', '2', 'patroli', 'patroli sekitar edinburgh', 'lampiran/BQGEyLbgxEn35r1ihP3JAlbTQf48fbHnBRfT6pUF.jpg', 3, 'pending', NULL, '2025-09-17 18:42:57', '2025-09-17 18:42:57'),
(10, 'P2K3', '2025-09-25', 'Tanjung Gading', '2', 'APAR', 'habis', NULL, 3, 'pending', NULL, '2025-09-17 19:42:47', '2025-09-29 20:53:56'),
(11, 'Kejadian', '2025-09-25', 'Tanjung Gading', '3', '12334', 'Jvke', NULL, 3, 'pending', NULL, '2025-09-17 19:43:12', '2025-09-28 21:34:29'),
(12, 'Surat Terima Jaga', '2025-09-27', 'Tanjung Gading', '2', 'Jaga', 'Jaga Eifell Tower', 'lampiran/pW29bXO872HCToZpYMyGiWKZlOlHvyv4UDdJo5bU.jpg', 3, 'pending', NULL, '2025-09-17 20:27:02', '2025-09-28 21:34:13'),
(16, 'Kejadian', '2025-09-11', 'Tanjung Gading', '2', '128y921', '9804', NULL, 3, 'pending', NULL, '2025-09-27 21:13:26', '2025-09-28 21:34:09'),
(19, 'Surat Terima Jaga', '2025-09-13', 'Tanjung Gading', '2', 'hai', 'apa', NULL, 4, 'pending', NULL, '2025-09-28 23:06:05', '2025-10-02 01:17:33'),
(20, 'Surat Terima Jaga', '2025-09-18', 'Tanjung Gading', '2', 'hai', 'hello world', NULL, 4, 'pending', NULL, '2025-09-28 23:17:37', '2025-09-28 23:17:37'),
(21, 'Surat Terima Jaga', '2025-09-06', 'Kuala Tanjung', '1', 'akakaka', 'hihiih', NULL, 5, 'verified', NULL, '2025-09-28 23:33:37', '2025-10-08 00:19:08'),
(22, 'Kejadian', '2025-09-03', 'Tanjung Gading', '3', '1', 'ssc', NULL, 4, 'verified', NULL, '2025-09-29 00:13:30', '2025-10-07 19:55:23'),
(26, 'P2K3', '2025-11-01', 'Kuala Tanjung', '2', 'papi', 'jangan seperti itu', 'lampiran/V6iFpIZHQ0PglpQOS8taJdDUJklAmG2nmSzq82vb.png', 6, 'ditolak', 'Lebih detail', '2025-10-02 00:53:45', '2025-10-07 17:57:22'),
(27, 'P2K3', '2025-10-22', 'Tanjung Gading', '2', '444', '555', NULL, 4, 'ditolak', 'tidak jelas', '2025-10-02 01:46:52', '2025-10-05 21:26:17'),
(32, 'Patroli', '2025-10-08', 'Kuala Tanjung', '2', 'Temuan tak terduga', 'hal hal janggal', NULL, 6, 'ditolak', 'apa ini', '2025-10-07 18:25:34', '2025-10-07 18:26:01'),
(33, 'P2K3', '2025-10-07', 'Tanjung Gading', '2', 'hmm', 'hahahahaha', 'lampiran/XWbzhBFxg0jmzL30UFpxFgx8FZmROSUVzlrEq9EV.jpg', 6, 'verified', NULL, '2025-10-07 18:43:21', '2025-10-07 18:43:39'),
(34, 'Surat Terima Jaga', '2025-10-09', 'Tanjung Gading', '2', 'apa apa', 'yayayaya', 'lampiran/g4k3JY6DewJpFW8ItsIAI2Jxg7jWP9gEHqQ68X4c.jpg', 6, 'ditolak', 'jangan jangan', '2025-10-07 18:45:27', '2025-10-07 18:45:57'),
(35, 'Kejadian', '2025-10-08', 'Tanjung Gading', '3', 'Kejadian di komplek', 'monyet terbang', 'lampiran/QokXbpkXBbfeg4YoyIDS0GMdivurrBU8zO5aB0Yo.pdf', 5, 'pending', NULL, '2025-10-07 20:35:10', '2025-10-07 20:35:10');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('AmEEK5DGponG1twWcOdnNnfwusduutHVSQqcIUPa', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoib2dxWEZUMWRRZEQ3c0piZ2dvcTNEUzVoT0Y5RGFzd0R5WXB3emN3dCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zdXBlcmFkbWluIjt9czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6NDt9', 1759921395),
('QjeEK7LhZErMSq87ohq7ABIY3DX6V5hAjCiK5IzS', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiV3pjdk10UTNEa3pXR1JYUXFHSDBOTEVEZ1J3SVQ5aEE5Y0c1YnpUZSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NTU6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zdXBlcmFkbWluL3JlcG9ydHM/c3RhdHVzPXBlbmRpbmciO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTo0O30=', 1759913461),
('snd0mUFsihKQ7KVzlJzJO23CzPE7ipwnfiYR32Jl', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiU3pDNXpoRnJxeHQwWENYQ3IyRUEya010YWFuYmdrZWxNV1dQTHZqRiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9zdXBlcmFkbWluL3JlcG9ydHMiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aTo0O30=', 1759911629);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('superadmin','admin','user') NOT NULL DEFAULT 'user',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'superadmin@sog.test', NULL, '$2y$12$7GHmYxVbJUfN/TxXYmykn.eEVt55lYdzfM5nCKJPJgBaw7AEBRAmK', 'superadmin', NULL, '2025-09-14 20:22:48', '2025-09-14 20:22:48'),
(2, 'Admin', 'admin@sog.test', NULL, '$2y$12$9/tnSp70LInuoxXC/zCkPuY97jIqRRwesU2UZgVJfJPXD3ONy405e', 'admin', NULL, '2025-09-14 20:22:48', '2025-09-14 20:22:48'),
(3, 'User', 'user@sog.test', NULL, '$2y$12$354oZwded9z.55knpIK92.Srvc0UuBQH32Zt/wI4UhD8TV/yIwxbS', 'user', NULL, '2025-09-14 20:22:49', '2025-09-14 20:22:49'),
(4, 'Superadmin', 'superadmin@sog.com', NULL, '$2y$12$D.3q68wKxDs1qHkFyOYUdueOZnlKAMElNZCOp9o462aTpise6Upam', 'superadmin', NULL, '2025-09-28 23:01:35', '2025-09-28 23:01:35'),
(5, 'Admin', 'admin@sog.com', NULL, '$2y$12$KxzAOtqo9odaLT9edYHmseAWaPEoUcvx5s1rxvFShcjZHyQuaU5Yy', 'admin', NULL, '2025-09-28 23:01:35', '2025-09-28 23:01:35'),
(6, 'user', 'user@sog.com', NULL, '$2y$12$pT5CWX2OHNp3cvOZ07Ospuqe16uWdEjLuwoNHVrsVXAZKcnz0LhrW', 'user', 'ZXSP4aeiYpXpuxVDRAt2AibIIyrwxP4k3wfokPUD2kzFCshxDW0xxFVoOOEh', '2025-09-28 23:01:35', '2025-09-28 23:01:35');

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
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reports_created_by_foreign` (`created_by`);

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
  ADD UNIQUE KEY `users_email_unique` (`email`);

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `reports_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
