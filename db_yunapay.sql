-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 19, 2026 at 04:22 AM
-- Server version: 8.0.30
-- PHP Version: 8.3.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_yunapay`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('yunapay-cache-ryan@yuna.com|127.0.0.1', 'i:2;', 1767746271),
('yunapay-cache-ryan@yuna.com|127.0.0.1:timer', 'i:1767746271;', 1767746271),
('yunapay-cache-tester2@yuna.com|127.0.0.1', 'i:1;', 1766492861),
('yunapay-cache-tester2@yuna.com|127.0.0.1:timer', 'i:1766492861;', 1766492861),
('yunapay-cache-testeryuna@gmail.com|127.0.0.1', 'i:1;', 1766491908),
('yunapay-cache-testeryuna@gmail.com|127.0.0.1:timer', 'i:1766491908;', 1766491908),
('yunapay-cache-yunaplay@yuna.com|127.0.0.1', 'i:1;', 1768311672),
('yunapay-cache-yunaplay@yuna.com|127.0.0.1:timer', 'i:1768311672;', 1768311672),
('yunapay-cache-yunatester@gmail.com|127.0.0.1', 'i:1;', 1766491921),
('yunapay-cache-yunatester@gmail.com|127.0.0.1:timer', 'i:1766491921;', 1766491921);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'Top Up Game', 'top-up', '2025-12-12 05:19:38', '2025-12-12 05:19:38'),
(2, 'Item & Skin', 'item', '2025-12-12 05:19:38', '2025-12-12 05:19:38');

-- --------------------------------------------------------

--
-- Table structure for table `conversations`
--

CREATE TABLE `conversations` (
  `id` bigint UNSIGNED NOT NULL,
  `user_one_id` bigint UNSIGNED NOT NULL,
  `user_two_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `conversations`
--

INSERT INTO `conversations` (`id`, `user_one_id`, `user_two_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2025-12-13 02:04:51', '2025-12-13 02:04:51'),
(2, 1, 3, '2025-12-17 06:46:00', '2025-12-17 06:46:00'),
(4, 1, 4, '2026-01-01 08:26:09', '2026-01-01 08:26:09'),
(5, 1, 13, '2026-01-06 18:21:28', '2026-01-06 18:21:28'),
(6, 3, 4, '2026-01-13 08:09:52', '2026-01-13 08:09:52');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `games`
--

CREATE TABLE `games` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `thumbnail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `currency_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Coin',
  `currency_icon` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `games`
--

INSERT INTO `games` (`id`, `name`, `slug`, `thumbnail`, `currency_name`, `currency_icon`, `created_at`, `updated_at`) VALUES
(1, 'Wuthering Wave', 'wuthering-wave', '/storage/games/hjYlB4JQoJUGG2WEpuEKIdEZwn4TvFBCfC8XVTdh.jpg', 'Lunite', '/storage/icons/pM1Ah2OgwPgzNAW6PrGoONcjWKz1J8g9farUQ3kF.png', '2025-12-12 05:23:49', '2025-12-12 05:23:49'),
(2, 'PUBG', 'pubg', '/storage/games/8wrS70cKpoLXU0sHJ0rWbVzgjSmN9S5DcREBgobF.jpg', 'UC', '/storage/icons/kQ5V3PXsMACdwxUZNolWoJMJxbgkvqb2cCbLXvci.png', '2026-01-06 18:16:07', '2026-01-06 18:16:07'),
(3, 'Genshin', 'genshin', '/storage/games/4AZaCvLLvIcDPuHr51OUTsedx9aeFXFX06pMd5km.jpg', 'Genesis Crystal', '/storage/icons/EXyF9jb4nTxRLdTwC4p2MIOmPaYiO9EDX8Ksqgjj.png', '2026-01-06 18:17:10', '2026-01-06 18:17:10'),
(4, 'Free Fire', 'free-fire', '/storage/games/zTClWHcuPtjGeMX8ScrBv4BfRf6JunFoMWph8dTe.png', 'Diamond', '/storage/icons/BPkUtD8uFqPDvt4XRhFYA6M1KE21LdgrI8naFLvE.png', '2026-01-06 18:17:38', '2026-01-06 18:17:38'),
(5, 'Valoran', 'valoran', '/storage/games/jSiWL1fSk3sBAkxR199b1sI8ufBWjXXNaf8mOUcX.jpg', 'VP', '/storage/icons/mvc1KeIOgxlUJAlni0TJyhwZKiBBWevvCuSYENvP.png', '2026-01-06 18:18:10', '2026-01-06 18:18:10'),
(6, 'Roblox', 'roblox', '/storage/games/ANEFeZM68imlrPr6SNTJ3fcfFV2sFsLbYDMh5Iuq.jpg', 'Robux', '/storage/icons/4wFuFkZ2dQwMX2F44wdIzE8LZE06mrlUcLSmrFfD.png', '2026-01-06 18:18:35', '2026-01-06 18:18:35'),
(7, 'Blockman Go', 'blockman-go', '/storage/games/3KRPVoaWqx1I2e6IrA98ZeqK9t94If44F1wxsnQr.jpg', 'Gcube', '/storage/icons/EaJ9YTWsMXlifgNSm8HZYotmkjGM5DvhBNRpdSck.png', '2026-01-06 18:20:09', '2026-01-06 18:20:09'),
(8, 'Uma Musume Pretty Derby', 'uma-musume-pretty-derby', '/storage/games/tlH75AoynZij9xXrFZJ9NfdKKHRz9J3CBak94SWe.png', 'Carats', '/storage/icons/zYwAxPtZ6gKUkUjKHIt8xq4REsaW9faDw0uJRP8Y.png', '2026-01-12 22:42:10', '2026-01-12 22:42:10');

-- --------------------------------------------------------

--
-- Table structure for table `images`
--

CREATE TABLE `images` (
  `id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inbox_messages`
--

CREATE TABLE `inbox_messages` (
  `id` bigint UNSIGNED NOT NULL,
  `sender_id` bigint UNSIGNED DEFAULT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `action_data` json DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `type` enum('system','warning','appeal','gift_coupon') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'system',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `inbox_messages`
--

INSERT INTO `inbox_messages` (`id`, `sender_id`, `user_id`, `subject`, `message`, `action_data`, `is_read`, `type`, `created_at`, `updated_at`) VALUES
(1, NULL, 1, '🎉 Toko Disetujui!', 'Selamat! Toko Anda telah disetujui Admin. Anda sekarang bisa mulai berjualan.', NULL, 1, 'system', '2025-12-12 05:21:07', '2025-12-12 05:21:27'),
(2, 1, 1, '📦 Pesanan Dikirim!', 'Pesanan \'100 lunite\' sudah dikirim. Cek akun game Anda & konfirmasi terima.', NULL, 1, 'system', '2025-12-12 05:32:15', '2025-12-12 05:32:23'),
(3, NULL, 1, '💰 Dana & XP Masuk', 'Selamat! Transaksi \'100 lunite\' selesai.\n💰 Saldo: +Rp 10,000,000\n⭐ XP: +10000 XP\n\n🎉 LEVEL UP! Toko Anda naik ke Level 14 (Honored One)!', NULL, 1, 'system', '2025-12-12 05:32:39', '2025-12-12 05:33:39'),
(4, NULL, 1, '🎉 HORE! NAIK LEVEL!', 'Terima kasih telah berbelanja!\n⭐ Kamu mendapatkan +10000 XP\n\n🎉 SELAMAT! Kamu naik ke Level 20 (Honored One)!', NULL, 1, 'system', '2025-12-12 05:32:39', '2025-12-12 05:33:39'),
(5, 1, 1, '📦 Pesanan Dikirim!', 'Pesanan \'100 lunite\' sudah dikirim. Cek akun game Anda & konfirmasi terima.', NULL, 1, 'system', '2025-12-13 01:45:28', '2025-12-13 01:45:39'),
(6, NULL, 1, '💰 Dana & XP Masuk', 'Selamat! Transaksi \'100 lunite\' selesai.\n💰 Saldo: +Rp 1,000,000\n⭐ XP: +1000 XP\n\n🎉 LEVEL UP! Toko Anda naik ke Level 21 (Honored One)!', NULL, 1, 'system', '2025-12-13 01:45:49', '2025-12-13 01:49:12'),
(7, NULL, 1, '⭐ XP Bertambah', 'Terima kasih telah berbelanja!\n⭐ Kamu mendapatkan +1000 XP', NULL, 1, 'system', '2025-12-13 01:45:49', '2025-12-13 01:49:12'),
(8, 1, 1, '⛔ PERINGATAN PELANGGARAN: Produk Dihapus', 'Produk Anda **\'100 lunite\'** telah dihapus oleh Admin.\n\n**Alasan:** penipu\n\nHarap patuhi aturan atau Toko Anda akan dibekukan.', NULL, 1, 'warning', '2025-12-14 22:43:13', '2025-12-14 22:43:26'),
(9, 1, 1, '📦 Pesanan Dikirim!', 'Pesanan \'100 Lunite\' sudah dikirim. Cek akun game Anda & konfirmasi terima.', NULL, 1, 'system', '2025-12-14 22:48:56', '2025-12-14 22:49:43'),
(12, 1, 1, '📦 Pesanan Dikirim!', 'Pesanan \'100 Lunite\' sudah dikirim. Cek akun game Anda & konfirmasi terima.', NULL, 1, 'system', '2025-12-14 22:57:52', '2025-12-14 23:12:59'),
(13, NULL, 1, '💰 Dana & XP Masuk', 'Selamat! Transaksi \'100 Lunite\' selesai.\n💰 Saldo: +Rp 1,000,000\n⭐ XP: +1000 XP', NULL, 1, 'system', '2025-12-14 23:34:06', '2025-12-14 23:35:14'),
(14, NULL, 1, '🎉 HORE! NAIK LEVEL!', 'Terima kasih telah berbelanja!\n⭐ Kamu mendapatkan +1000 XP\n\n🎉 SELAMAT! Kamu naik ke Level 23 (Honored One)!', NULL, 1, 'system', '2025-12-14 23:34:06', '2025-12-14 23:35:14'),
(15, NULL, 1, '⚠️ Toko Anda Dibekukan (Suspend)', 'Toko Anda dinonaktifkan selama: **3 Hari**.\n\nAlasan: tai\n\nSilakan hubungi admin jika ini kesalahan.', NULL, 1, 'warning', '2025-12-14 23:34:25', '2025-12-14 23:35:14'),
(16, 1, 1, '⚖️ PENGAJUAN BANDING: Admin Yuna Store', 'woi kenapa niiii\r\nssss', NULL, 1, 'appeal', '2025-12-14 23:35:45', '2025-12-14 23:35:54'),
(17, NULL, 1, '✅ Toko Anda Aktif Kembali', 'Halo! Status pembekuan toko Anda telah dicabut. Anda dapat berjualan kembali. Harap patuhi aturan komunitas.', NULL, 1, 'system', '2025-12-14 23:36:01', '2025-12-14 23:36:11'),
(18, 1, 1, '📦 Pesanan Dikirim!', 'Pesanan \'100 Lunite\' sudah dikirim. Cek akun game Anda & konfirmasi terima.', NULL, 1, 'system', '2025-12-15 00:16:38', '2025-12-15 00:19:47'),
(19, NULL, 1, '💰 Dana & XP Masuk', 'Selamat! Transaksi \'100 Lunite\' selesai.\n💰 Saldo: +Rp 1,000,000\n⭐ XP: +1000 XP', NULL, 1, 'system', '2025-12-15 00:17:38', '2025-12-15 00:19:47'),
(20, NULL, 1, '🎉 HORE! NAIK LEVEL!', 'Terima kasih telah berbelanja!\n⭐ Kamu mendapatkan +1000 XP\n\n🎉 SELAMAT! Kamu naik ke Level 24 (Honored One)!', NULL, 1, 'system', '2025-12-15 00:17:38', '2025-12-15 00:19:47'),
(21, 1, 1, '📦 Pesanan Dikirim!', 'Pesanan \'100 Lunite\' sudah dikirim. Cek akun game Anda & konfirmasi terima.', NULL, 1, 'system', '2025-12-15 00:18:53', '2025-12-15 00:19:47'),
(22, NULL, 1, '💰 Dana & XP Masuk', 'Selamat! Transaksi \'100 Lunite\' selesai.\n💰 Saldo: +Rp 1,000,000\n⭐ XP: +1000 XP', NULL, 1, 'system', '2025-12-15 00:19:38', '2025-12-15 00:19:47'),
(23, NULL, 1, '🎉 HORE! NAIK LEVEL!', 'Terima kasih telah berbelanja!\n⭐ Kamu mendapatkan +1000 XP\n\n🎉 SELAMAT! Kamu naik ke Level 25 (Honored One)!', NULL, 1, 'system', '2025-12-15 00:19:38', '2025-12-15 00:19:47'),
(24, NULL, 4, '🎉 Toko Disetujui!', 'Selamat! Toko Anda telah disetujui Admin. Anda sekarang bisa mulai berjualan.', NULL, 1, 'system', '2025-12-17 04:31:27', '2025-12-17 04:31:44'),
(25, NULL, 1, '⚠️ Toko Anda Dibekukan (Suspend)', 'Toko Anda dinonaktifkan selama: **3 Hari**.\n\nAlasan: pro\n\nSilakan hubungi admin jika ini kesalahan.', NULL, 1, 'warning', '2025-12-17 07:04:38', '2025-12-17 07:15:50'),
(26, 1, 1, '⚖️ PENGAJUAN BANDING: Yuna Store', 'adasdadsada', NULL, 1, 'appeal', '2025-12-17 07:15:41', '2025-12-17 07:15:50'),
(27, NULL, 1, '✅ Toko Anda Aktif Kembali', 'Halo! Status pembekuan toko Anda telah dicabut. Anda dapat berjualan kembali. Harap patuhi aturan komunitas.', NULL, 1, 'system', '2025-12-17 07:17:42', '2025-12-17 07:17:51'),
(28, 1, 3, '📦 Pesanan Dikirim!', 'Pesanan \'100 Lunite\' sudah dikirim. Cek akun game Anda & konfirmasi terima.', NULL, 1, 'system', '2025-12-17 07:57:31', '2025-12-17 07:57:53'),
(29, NULL, 1, '💰 Dana & XP Masuk', 'Selamat! Transaksi \'100 Lunite\' selesai.\n💰 Saldo: +Rp 1,000,000\n⭐ XP: +1000 XP', NULL, 1, 'system', '2025-12-17 07:57:43', '2025-12-17 08:04:01'),
(30, NULL, 3, '🎉 HORE! NAIK LEVEL!', 'Terima kasih telah berbelanja!\n⭐ Kamu mendapatkan +1000 XP\n\n🎉 SELAMAT! Kamu naik ke Level 5 (Trusted One)!', NULL, 1, 'system', '2025-12-17 07:57:43', '2025-12-17 07:57:53'),
(31, 1, 3, '❌ Pesanan Dibatalkan', 'Pesanan \'100 Lunite\' dibatalkan penjual. Dana dikembalikan ke Saldo DANA.', NULL, 1, 'warning', '2025-12-17 07:59:45', '2025-12-17 08:06:54'),
(32, 1, 3, '❌ Pesanan Dibatalkan', 'Pesanan \'100 Lunite\' dibatalkan penjual. Dana dikembalikan ke Saldo DANA.', NULL, 1, 'warning', '2025-12-17 08:18:50', '2025-12-17 08:19:07'),
(33, 1, 3, '📦 Pesanan Dikirim!', 'Pesanan \'100 Lunite\' sudah dikirim. Cek akun game Anda & konfirmasi terima.', NULL, 1, 'system', '2025-12-17 09:32:41', '2025-12-17 09:33:08'),
(34, NULL, 1, '💰 Dana & XP Masuk', 'Selamat! Transaksi \'100 Lunite\' selesai.\n💰 Saldo: +Rp 1,000,000\n⭐ XP: +1000 XP', NULL, 1, 'system', '2025-12-17 09:32:50', '2025-12-17 09:36:40'),
(35, NULL, 3, '🎉 HORE! NAIK LEVEL!', 'Terima kasih telah berbelanja!\n⭐ Kamu mendapatkan +1000 XP\n\n🎉 SELAMAT! Kamu naik ke Level 6 (Trusted One)!', NULL, 1, 'system', '2025-12-17 09:32:50', '2025-12-17 09:33:08'),
(36, 1, 1, '📦 Pesanan Dikirim!', 'Pesanan \'100 Lunite\' sudah dikirim. Cek akun game Anda & konfirmasi terima.', NULL, 1, 'system', '2025-12-19 20:50:26', '2025-12-19 20:57:50'),
(37, NULL, 1, '💰 Dana & XP Masuk', 'Selamat! Transaksi \'100 Lunite\' selesai.\n💰 Saldo (Net): +Rp 1,050,000\n⭐ XP: +1050 XP\n\n🎉 LEVEL UP! Toko Anda naik ke Level 26 (Honored One)!', NULL, 1, 'system', '2025-12-19 20:50:31', '2025-12-19 20:57:50'),
(38, NULL, 1, '⭐ XP Bertambah', 'Terima kasih telah berbelanja!\n⭐ Kamu mendapatkan +1050 XP', NULL, 1, 'system', '2025-12-19 20:50:31', '2025-12-19 20:57:50'),
(39, 1, 1, '📦 Pesanan Dikirim!', 'Pesanan \'100 Lunite\' sudah dikirim. Cek akun game Anda & konfirmasi terima.', NULL, 1, 'system', '2025-12-19 21:12:05', '2025-12-19 22:33:09'),
(40, NULL, 1, '💰 Dana & XP Masuk', 'Selamat! Transaksi \'100 Lunite\' selesai.\n💰 Saldo (Net): +Rp 980,000\n⭐ XP: +1000 XP\n\n🎉 LEVEL UP! Toko Anda naik ke Level 27 (Honored One)!', NULL, 1, 'system', '2025-12-19 21:12:11', '2025-12-19 22:33:09'),
(41, NULL, 1, '⭐ XP Bertambah', 'Terima kasih telah berbelanja!\n⭐ Kamu mendapatkan +1000 XP', NULL, 1, 'system', '2025-12-19 21:12:11', '2025-12-19 22:33:09'),
(42, 1, 1, '📦 Pesanan Dikirim!', 'Pesanan \'100 Lunite\' sudah dikirim. Cek akun game Anda & konfirmasi terima.', NULL, 1, 'system', '2025-12-19 21:25:07', '2025-12-19 22:33:09'),
(43, NULL, 1, '💰 Dana & XP Masuk', 'Selamat! Transaksi \'100 Lunite\' selesai.\n💰 Saldo (Net): +Rp 980,000\n⭐ XP: +1000 XP', NULL, 1, 'system', '2025-12-19 21:25:15', '2025-12-19 22:33:09'),
(44, NULL, 1, '🎉 HORE! NAIK LEVEL!', 'Terima kasih telah berbelanja!\n⭐ Kamu mendapatkan +1000 XP\n\n🎉 SELAMAT! Kamu naik ke Level 28 (Honored One)!', NULL, 1, 'system', '2025-12-19 21:25:15', '2025-12-19 22:33:09'),
(45, 1, 1, '❌ Pesanan Dibatalkan', 'Pesanan \'100 Lunite\' dibatalkan penjual. Dana dikembalikan ke Saldo DANA.', NULL, 1, 'warning', '2025-12-19 21:44:44', '2025-12-19 22:33:09'),
(46, 1, 1, '❌ Pesanan Dibatalkan', 'Pesanan \'100 Lunite\' dibatalkan penjual. Dana dikembalikan ke Saldo DANA.', NULL, 1, 'warning', '2025-12-19 21:45:27', '2025-12-19 22:33:09'),
(47, 1, 1, '📦 Pesanan Dikirim!', 'Pesanan \'100 Lunite\' sudah dikirim. Cek akun game Anda & konfirmasi terima.', NULL, 1, 'system', '2025-12-19 22:01:51', '2025-12-19 22:33:09'),
(48, NULL, 1, '💰 Dana & XP Masuk', 'Selamat! Transaksi \'100 Lunite\' selesai.\n💰 Saldo (Net): +Rp 980,000\n⭐ XP: +1000 XP', NULL, 1, 'system', '2025-12-19 22:02:01', '2025-12-19 22:33:09'),
(49, NULL, 1, '⭐ XP Bertambah', 'Terima kasih telah berbelanja!\n⭐ Kamu mendapatkan +1000 XP', NULL, 1, 'system', '2025-12-19 22:02:01', '2025-12-19 22:33:09'),
(50, 1, 1, '❌ Pesanan Dibatalkan', 'Pesanan \'100 Lunite\' dibatalkan penjual. Dana dikembalikan ke Saldo DANA.', NULL, 1, 'warning', '2025-12-19 22:48:32', '2025-12-19 23:35:41'),
(51, 1, 1, '❌ Pesanan Dibatalkan', 'Pesanan \'100 Lunite\' dibatalkan penjual. Dana dikembalikan ke Saldo DANA.', NULL, 1, 'warning', '2025-12-19 22:49:12', '2025-12-19 23:35:41'),
(52, 1, 1, '❌ Pesanan Dibatalkan', 'Pesanan \'100 Lunite\' dibatalkan penjual. Dana dikembalikan ke Saldo DANA.', NULL, 1, 'warning', '2025-12-19 22:49:50', '2025-12-19 23:35:41'),
(53, 1, 1, '⛔ PERINGATAN PELANGGARAN: Produk Dihapus', 'Produk Anda **\'100 Lunite\'** telah dihapus oleh Admin.\n\n**Alasan:** dd\n\nHarap patuhi aturan atau Toko Anda akan dibekukan.', NULL, 1, 'warning', '2025-12-19 23:35:37', '2025-12-19 23:35:41'),
(54, 1, 1, '❌ Pesanan Dibatalkan', 'Pesanan \'100 Lunite\' dibatalkan penjual. Dana dikembalikan ke Saldo DANA.', NULL, 1, 'warning', '2025-12-22 22:50:42', '2025-12-22 22:51:20'),
(55, 1, 1, '❌ Pesanan Dibatalkan', 'Pesanan \'100 Lunite\' dibatalkan penjual. Dana dikembalikan ke Saldo DANA.', NULL, 1, 'warning', '2025-12-22 23:25:24', '2025-12-23 00:54:23'),
(56, 1, 1, '❌ Pesanan Dibatalkan', 'Pesanan \'100 Lunite\' dibatalkan penjual. Dana dikembalikan ke Saldo DANA.', NULL, 1, 'warning', '2025-12-22 23:26:46', '2025-12-23 00:54:23'),
(57, 1, 1, '❌ Pesanan Dibatalkan', 'Pesanan \'100 Lunite\' dibatalkan penjual. Dana dikembalikan ke Saldo DANA.', NULL, 1, 'warning', '2025-12-22 23:34:10', '2025-12-23 00:54:23'),
(58, 1, 4, '📦 Pesanan Dikirim!', 'Pesanan \'100 Lunite\' sudah dikirim. Cek akun game Anda & konfirmasi terima.', NULL, 1, 'system', '2025-12-22 23:43:02', '2025-12-23 00:54:37'),
(59, NULL, 1, '💰 Dana & XP Masuk', 'Selamat! Transaksi \'100 Lunite\' selesai.\n💰 Saldo (Net): +Rp 9,925,000\n⭐ XP: +10000 XP\n\n🎉 LEVEL UP! Toko Anda naik ke Level 32 (Honored One)!', NULL, 1, 'system', '2025-12-22 23:43:20', '2025-12-23 00:54:23'),
(60, NULL, 4, '🎉 HORE! NAIK LEVEL!', 'Terima kasih telah berbelanja!\n⭐ Kamu mendapatkan +10000 XP\n\n🎉 SELAMAT! Kamu naik ke Level 14 (Silver)!', NULL, 1, 'system', '2025-12-22 23:43:20', '2025-12-23 00:54:37'),
(62, NULL, 3, '🎁 GIVEAWAY: Tahun Baru', 'Selamat Tahun baru! 2026 semoga semakin ceria\n\n[SYSTEM: KUPON LIMITED BERHASIL DIKLAIM]', NULL, 1, 'system', '2025-12-23 03:56:43', '2025-12-23 04:43:50'),
(63, NULL, 4, '🎁 GIVEAWAY: Tahun Baru', 'Selamat Tahun baru! 2026 semoga semakin ceria\n\n[SYSTEM: KUPON LIMITED BERHASIL DIKLAIM]', NULL, 1, 'system', '2025-12-23 03:56:43', '2025-12-23 03:57:02'),
(64, 1, 1, '❌ Pesanan Dibatalkan', 'Pesanan \'100 Lunite\' dibatalkan penjual. Dana dikembalikan ke Saldo DANA.', NULL, 1, 'warning', '2025-12-23 04:16:13', '2025-12-23 04:16:37'),
(65, NULL, 1, '🎁 GIVEAWAY: Spesial Khusus Orang Baru', 'Spesial semua user\n\n[SYSTEM: KUPON LIMITED BERHASIL DIKLAIM]', NULL, 1, 'system', '2025-12-23 04:18:38', '2025-12-23 04:18:52'),
(66, NULL, 3, '🎁 GIVEAWAY: Spesial Khusus Orang Baru', 'Spesial semua user\n\n[SYSTEM: KUPON LIMITED BERHASIL DIKLAIM]', NULL, 1, 'system', '2025-12-23 04:18:38', '2025-12-23 04:43:56'),
(67, NULL, 4, '🎁 GIVEAWAY: Spesial Khusus Orang Baru', 'Spesial semua user\n\n[SYSTEM: KUPON LIMITED BERHASIL DIKLAIM]', NULL, 1, 'system', '2025-12-23 04:18:38', '2025-12-23 04:28:55'),
(68, 1, 1, '❌ Pesanan Dibatalkan', 'Pesanan \'100 Lunite\' dibatalkan penjual. Dana dikembalikan ke Saldo DANA.', NULL, 1, 'warning', '2025-12-23 04:23:14', '2025-12-23 04:26:26'),
(69, 1, 1, '❌ Pesanan Dibatalkan', 'Pesanan \'100 Lunite\' dibatalkan penjual. Dana dikembalikan ke Saldo DANA.', NULL, 1, 'warning', '2025-12-23 04:24:24', '2025-12-23 04:26:26'),
(70, 1, 1, '❌ Pesanan Dibatalkan', 'Pesanan \'100 Lunite\' dibatalkan penjual. Dana dikembalikan ke Saldo DANA.', NULL, 1, 'warning', '2025-12-23 04:26:15', '2025-12-23 04:26:26'),
(76, NULL, 3, '🎁 GIVEAWAY: Tahun Baru 2026', 'Tahun Baru Diskon Kecil\n\n[SYSTEM: KUPON LIMITED BERHASIL DIKLAIM]', NULL, 1, 'system', '2025-12-23 04:51:59', '2025-12-23 06:00:11'),
(77, NULL, 4, '🎁 GIVEAWAY: Tahun Baru 2026', 'Tahun Baru Diskon Kecil\n\n[SYSTEM: KUPON LIMITED BERHASIL DIKLAIM]', NULL, 1, 'system', '2025-12-23 04:51:59', '2025-12-23 05:11:39'),
(78, 4, 1, '❌ Pesanan Dibatalkan', 'Pesanan \'1000 Lunite\' dibatalkan penjual. Dana dikembalikan ke Saldo DANA.', NULL, 1, 'warning', '2026-01-01 07:53:26', '2026-01-01 07:54:04'),
(79, 4, 1, '📦 Pesanan Dikirim!', 'Pesanan \'1000 Lunite\' sudah dikirim. Cek akun game Anda & konfirmasi terima.', NULL, 1, 'system', '2026-01-03 23:11:24', '2026-01-04 18:07:17'),
(80, NULL, 4, '💰 Dana & XP Masuk', 'Selamat! Transaksi \'1000 Lunite\' selesai.\n💰 Saldo (Net): +Rp 9,925\n⭐ XP: +10 XP', NULL, 1, 'system', '2026-01-03 23:11:45', '2026-01-13 05:16:06'),
(81, NULL, 1, '⭐ XP Bertambah', 'Terima kasih telah berbelanja!\n⭐ Kamu mendapatkan +10 XP', NULL, 1, 'system', '2026-01-03 23:11:45', '2026-01-04 18:07:17'),
(82, NULL, 1, '🎁 GIVEAWAY: Kupon New Year', 'New Year New Me\n\n[SYSTEM: KUPON LIMITED BERHASIL DIKLAIM]', NULL, 1, 'system', '2026-01-04 18:08:06', '2026-01-04 18:08:11'),
(83, NULL, 3, '🎁 GIVEAWAY: Kupon New Year', 'New Year New Me\n\n[SYSTEM: KUPON LIMITED BERHASIL DIKLAIM]', NULL, 1, 'system', '2026-01-04 18:08:06', '2026-01-06 17:37:51'),
(84, NULL, 4, '🎁 GIVEAWAY: Kupon New Year', 'New Year New Me\n\n[SYSTEM: KUPON LIMITED BERHASIL DIKLAIM]', NULL, 1, 'system', '2026-01-04 18:08:06', '2026-01-13 05:16:12'),
(95, NULL, 13, '🎉 Toko Disetujui!', 'Selamat! Toko Anda telah disetujui Admin. Anda sekarang bisa mulai berjualan.', NULL, 1, 'system', '2026-01-06 18:10:57', '2026-01-06 18:24:07'),
(96, 13, 1, '📦 Pesanan Dikirim!', 'Pesanan \'1000 UC\' sudah dikirim. Cek akun game Anda & konfirmasi terima.', NULL, 1, 'system', '2026-01-06 18:23:00', '2026-01-06 18:44:28'),
(97, NULL, 13, '💰 Dana & XP Masuk', 'Selamat! Transaksi \'1000 UC\' selesai.\n💰 Saldo (Net): +Rp 79,250\n⭐ XP: +80 XP', NULL, 1, 'system', '2026-01-06 18:23:34', '2026-01-06 18:24:07'),
(98, NULL, 1, '⭐ XP Bertambah', 'Terima kasih telah berbelanja!\n⭐ Kamu mendapatkan +80 XP', NULL, 1, 'system', '2026-01-06 18:23:34', '2026-01-06 18:44:28'),
(99, NULL, 1, '🎁 GIVEAWAY: New Year', 'New Year\n\n[SYSTEM: KUPON LIMITED BERHASIL DIKLAIM]', NULL, 1, 'system', '2026-01-06 18:30:21', '2026-01-07 17:31:40'),
(100, NULL, 3, '🎁 GIVEAWAY: New Year', 'New Year\n\n[SYSTEM: KUPON LIMITED BERHASIL DIKLAIM]', NULL, 1, 'system', '2026-01-06 18:30:21', '2026-01-06 18:30:31'),
(101, NULL, 4, '🎁 GIVEAWAY: New Year', 'New Year\n\n[SYSTEM: KUPON LIMITED BERHASIL DIKLAIM]', NULL, 1, 'system', '2026-01-06 18:30:21', '2026-01-13 05:16:08'),
(102, NULL, 12, '🎁 GIVEAWAY: New Year', 'New Year', '{\"name\": \"New Year\", \"type\": \"discount_percent\", \"value\": \"1\", \"duration_days\": \"7\", \"duration_type\": \"limited\"}', 0, 'gift_coupon', '2026-01-06 18:30:21', '2026-01-06 18:30:21'),
(103, NULL, 13, '🎁 GIVEAWAY: New Year', 'New Year\n\n[SYSTEM: KUPON LIMITED BERHASIL DIKLAIM]', NULL, 1, 'system', '2026-01-06 18:30:21', '2026-01-06 18:32:06'),
(104, NULL, 14, '🎁 GIVEAWAY: New Year', 'New Year\n\n[SYSTEM: KUPON LIMITED BERHASIL DIKLAIM]', NULL, 1, 'system', '2026-01-06 18:30:21', '2026-01-07 19:49:53'),
(105, NULL, 14, '❌ Pendaftaran Toko Ditolak', 'Maaf, pengajuan toko Anda ditolak.\n\nAlasan: **Kurang jelas**\n\nSilakan perbaiki data Anda dan lakukan pendaftaran ulang.', NULL, 1, 'warning', '2026-01-07 17:22:25', '2026-01-07 17:22:39'),
(106, 1, 3, '❌ Pesanan Dibatalkan', 'Pesanan \'100 Lunite\' dibatalkan penjual. Dana dikembalikan ke Saldo DANA.', NULL, 1, 'warning', '2026-01-07 18:30:17', '2026-01-07 18:30:41'),
(107, 1, 3, '❌ Pesanan Dibatalkan', 'Pesanan \'100 Lunite\' dibatalkan penjual. Dana dikembalikan ke Saldo DANA.', NULL, 1, 'warning', '2026-01-07 19:57:47', '2026-01-07 19:57:56'),
(108, 1, 3, '❌ Pesanan Dibatalkan', 'Pesanan \'100 Lunite\' dibatalkan penjual. Dana dikembalikan ke Saldo DANA.', NULL, 1, 'warning', '2026-01-08 18:45:12', '2026-01-08 18:45:52'),
(109, 1, 3, '📦 Pesanan Dikirim!', 'Pesanan \'100 Lunite\' sudah dikirim. Cek akun game Anda & konfirmasi terima.', NULL, 1, 'system', '2026-01-08 18:48:04', '2026-01-08 18:48:33'),
(110, NULL, 1, '💰 Dana & XP Masuk', 'Selamat! Transaksi \'100 Lunite\' selesai.\n💰 Saldo (Net): +Rp 992,500\n⭐ XP: +1000 XP\n\n🎉 LEVEL UP! Toko Anda naik ke Level 33 (Honored One)!', NULL, 1, 'system', '2026-01-08 18:48:26', '2026-01-08 18:48:52'),
(111, NULL, 3, '🎉 HORE! NAIK LEVEL!', 'Terima kasih telah berbelanja!\n⭐ Kamu mendapatkan +1000 XP\n\n🎉 SELAMAT! Kamu naik ke Level 8 (Trusted One)!', NULL, 1, 'system', '2026-01-08 18:48:26', '2026-01-08 18:48:33'),
(112, NULL, 1, '⚠️ Toko Anda Dibekukan (Suspend)', 'Toko Anda dinonaktifkan selama: **3 Hari**.\n\nAlasan: ga tau\n\nSilakan hubungi admin jika ini kesalahan.', NULL, 1, 'warning', '2026-01-12 23:04:41', '2026-01-12 23:04:51'),
(113, 1, 1, '⚖️ PENGAJUAN BANDING: Yuna Store', 'woi admin kalo murka mikir', NULL, 1, 'appeal', '2026-01-12 23:05:32', '2026-01-12 23:05:57'),
(114, NULL, 1, '✅ Toko Anda Aktif Kembali', 'Halo! Status pembekuan toko Anda telah dicabut. Anda dapat berjualan kembali. Harap patuhi aturan komunitas.', NULL, 1, 'system', '2026-01-12 23:05:47', '2026-01-12 23:05:57'),
(115, NULL, 1, '⚠️ Toko Anda Dibekukan (Suspend)', 'Toko Anda dinonaktifkan selama: **PERMANEN**.\n\nAlasan: ga tau\n\nSilakan hubungi admin jika ini kesalahan.', NULL, 1, 'warning', '2026-01-13 07:11:03', '2026-01-13 07:19:29'),
(116, NULL, 1, '✅ Toko Anda Aktif Kembali', 'Halo! Status pembekuan toko Anda telah dicabut. Anda dapat berjualan kembali. Harap patuhi aturan komunitas.', NULL, 1, 'system', '2026-01-13 07:11:32', '2026-01-13 07:19:29'),
(117, 1, 4, '📦 Pesanan Dikirim!', 'Pesanan \'100 Lunite\' sudah dikirim. Cek akun game Anda & konfirmasi terima.', NULL, 1, 'system', '2026-01-13 07:12:12', '2026-01-13 07:47:00'),
(118, NULL, 1, '💰 Dana & XP Masuk', 'Selamat! Transaksi \'100 Lunite\' selesai.\n💰 Saldo (Net): +Rp 992,500\n⭐ XP: +1000 XP', NULL, 1, 'system', '2026-01-13 07:12:25', '2026-01-13 07:19:29'),
(119, NULL, 4, '🎉 HORE! NAIK LEVEL!', 'Terima kasih telah berbelanja!\n⭐ Kamu mendapatkan +1000 XP\n\n🎉 SELAMAT! Kamu naik ke Level 15 (Silver)!', NULL, 1, 'system', '2026-01-13 07:12:25', '2026-01-13 07:47:00'),
(120, NULL, 1, '⚠️ Toko Anda Dibekukan (Suspend)', 'Toko Anda dinonaktifkan selama: **3 Hari**.\n\nAlasan: Hacker\n\nSilakan hubungi admin jika ini kesalahan.', NULL, 1, 'warning', '2026-01-13 07:13:21', '2026-01-13 07:19:29'),
(121, NULL, 1, '✅ Toko Anda Aktif Kembali', 'Halo! Status pembekuan toko Anda telah dicabut. Anda dapat berjualan kembali. Harap patuhi aturan komunitas.', NULL, 1, 'system', '2026-01-13 07:13:50', '2026-01-13 07:19:29'),
(122, NULL, 1, '⚠️ Toko Anda Dibekukan (Suspend)', 'Toko Anda dinonaktifkan selama: **3 Hari**.\n\nAlasan: ga tau\n\nSilakan hubungi admin jika ini kesalahan.', NULL, 1, 'warning', '2026-01-13 07:18:49', '2026-01-13 07:19:29'),
(123, 1, 4, '📦 Pesanan Dikirim!', 'Pesanan \'100 Lunite\' sudah dikirim. Cek akun game Anda & konfirmasi terima.', NULL, 1, 'system', '2026-01-13 07:19:42', '2026-01-13 07:47:00'),
(124, NULL, 1, '💰 Dana & XP Masuk', 'Selamat! Transaksi \'100 Lunite\' selesai.\n💰 Saldo (Net): +Rp 992,500\n⭐ XP: +1000 XP', NULL, 1, 'system', '2026-01-13 07:19:49', '2026-01-13 07:21:20'),
(125, NULL, 4, '🎉 HORE! NAIK LEVEL!', 'Terima kasih telah berbelanja!\n⭐ Kamu mendapatkan +1000 XP\n\n🎉 SELAMAT! Kamu naik ke Level 16 (Silver)!', NULL, 1, 'system', '2026-01-13 07:19:49', '2026-01-13 07:47:00'),
(126, NULL, 1, '✅ Toko Anda Aktif Kembali', 'Halo! Status pembekuan toko Anda telah dicabut. Anda dapat berjualan kembali. Harap patuhi aturan komunitas.', NULL, 1, 'system', '2026-01-13 07:21:09', '2026-01-13 07:21:20'),
(127, NULL, 1, '⚠️ Toko Anda Dibekukan (Suspend)', 'Toko Anda dinonaktifkan selama: **PERMANEN**.\n\nAlasan: Hacker\n\nSilakan hubungi admin jika ini kesalahan.', NULL, 1, 'warning', '2026-01-13 07:28:29', '2026-01-13 07:41:06'),
(128, NULL, 1, '✅ Toko Anda Aktif Kembali', 'Halo! Status pembekuan toko Anda telah dicabut. Anda dapat berjualan kembali. Harap patuhi aturan komunitas.', NULL, 1, 'system', '2026-01-13 07:28:48', '2026-01-13 07:41:06'),
(129, 1, 4, '📦 Pesanan Dikirim!', 'Pesanan \'1000 Carats\' sudah dikirim. Cek akun game Anda & konfirmasi terima.', NULL, 1, 'system', '2026-01-13 07:29:24', '2026-01-13 07:47:00'),
(130, NULL, 1, '💰 Dana & XP Masuk', 'Selamat! Transaksi \'1000 Carats\' selesai.\n💰 Saldo (Net): +Rp 992,500\n⭐ XP: +1000 XP\n\n🎉 LEVEL UP! Toko Anda naik ke Level 34 (Honored One)!', NULL, 1, 'system', '2026-01-13 07:29:30', '2026-01-13 07:41:06'),
(131, NULL, 4, '⭐ XP Bertambah', 'Terima kasih telah berbelanja!\n⭐ Kamu mendapatkan +1000 XP', NULL, 1, 'system', '2026-01-13 07:29:30', '2026-01-13 07:47:00'),
(132, NULL, 1, '⚠️ Toko Anda Dibekukan (Suspend)', 'Toko Anda dinonaktifkan selama: **PERMANEN**.\n\nAlasan: Hacker\n\nSilakan hubungi admin jika ini kesalahan.', NULL, 1, 'warning', '2026-01-13 07:30:08', '2026-01-13 07:41:06'),
(133, NULL, 1, '✅ Toko Anda Aktif Kembali', 'Halo! Status pembekuan toko Anda telah dicabut. Anda dapat berjualan kembali. Harap patuhi aturan komunitas.', NULL, 1, 'system', '2026-01-13 07:30:35', '2026-01-13 07:41:06'),
(134, 1, 4, '📦 Pesanan Dikirim!', 'Pesanan \'1000 Carats\' sudah dikirim. Cek akun game Anda & konfirmasi terima.', NULL, 1, 'system', '2026-01-13 07:34:18', '2026-01-13 07:47:00'),
(135, NULL, 1, '💰 Dana & XP Masuk', 'Selamat! Transaksi \'1000 Carats\' selesai.\n💰 Saldo (Net): +Rp 99,250\n⭐ XP: +100 XP', NULL, 1, 'system', '2026-01-13 07:34:27', '2026-01-13 07:41:06'),
(136, NULL, 4, '⭐ XP Bertambah', 'Terima kasih telah berbelanja!\n⭐ Kamu mendapatkan +100 XP', NULL, 1, 'system', '2026-01-13 07:34:27', '2026-01-13 07:47:00'),
(137, NULL, 1, '⚠️ Toko Anda Dibekukan (Suspend)', 'Toko Anda dinonaktifkan selama: **3 Hari**.\n\nAlasan: Hacker\n\nSilakan hubungi admin jika ini kesalahan.', NULL, 1, 'warning', '2026-01-13 07:35:54', '2026-01-13 07:41:06'),
(138, NULL, 1, '✅ Toko Anda Aktif Kembali', 'Halo! Status pembekuan toko Anda telah dicabut. Anda dapat berjualan kembali. Harap patuhi aturan komunitas.', NULL, 1, 'system', '2026-01-13 07:36:08', '2026-01-13 07:41:06'),
(139, 1, 4, '📦 Pesanan Dikirim!', 'Pesanan \'100 Lunite\' sudah dikirim. Cek akun game Anda & konfirmasi terima.', NULL, 1, 'system', '2026-01-13 07:42:21', '2026-01-13 07:47:00'),
(140, NULL, 1, '💰 Dana & XP Masuk', 'Selamat! Transaksi \'100 Lunite\' selesai.\n💰 Saldo (Net): +Rp 982,500\n⭐ XP: +990 XP', NULL, 1, 'system', '2026-01-13 07:42:29', '2026-01-13 08:04:24'),
(141, NULL, 4, '🎉 HORE! NAIK LEVEL!', 'Terima kasih telah berbelanja!\n⭐ Kamu mendapatkan +990 XP\n\n🎉 SELAMAT! Kamu naik ke Level 17 (Silver)!', NULL, 1, 'system', '2026-01-13 07:42:29', '2026-01-13 07:47:00'),
(142, NULL, 1, '⚠️ Toko Anda Dibekukan (Suspend)', 'Toko Anda dinonaktifkan selama: **3 Hari**.\n\nAlasan: Hacker\n\nSilakan hubungi admin jika ini kesalahan.', NULL, 1, 'warning', '2026-01-13 07:43:13', '2026-01-13 08:04:24'),
(143, 1, 4, '📦 Pesanan Dikirim!', 'Pesanan \'1000 Carats\' sudah dikirim. Cek akun game Anda & konfirmasi terima.', NULL, 1, 'system', '2026-01-13 07:57:04', '2026-01-13 08:04:27'),
(144, NULL, 1, '💰 Dana & XP Masuk', 'Selamat! Transaksi \'1000 Carats\' selesai.\n💰 Saldo (Net): +Rp 99,250\n⭐ XP: +100 XP', NULL, 1, 'system', '2026-01-13 07:57:12', '2026-01-13 08:04:24'),
(145, NULL, 4, '⭐ XP Bertambah', 'Terima kasih telah berbelanja!\n⭐ Kamu mendapatkan +100 XP', NULL, 1, 'system', '2026-01-13 07:57:12', '2026-01-13 08:04:27'),
(146, NULL, 1, '✅ Toko Anda Aktif Kembali', 'Halo! Status pembekuan toko Anda telah dicabut. Anda dapat berjualan kembali. Harap patuhi aturan komunitas.', NULL, 1, 'system', '2026-01-13 07:57:50', '2026-01-13 08:04:24'),
(147, NULL, 1, '⚠️ Toko Anda Dibekukan (Suspend)', 'Toko Anda dinonaktifkan selama: **3 Hari**.\n\nAlasan: Hacker\n\nSilakan hubungi admin jika ini kesalahan.', NULL, 1, 'warning', '2026-01-13 07:58:02', '2026-01-13 08:04:24'),
(148, NULL, 1, '✅ Toko Anda Aktif Kembali', 'Halo! Status pembekuan toko Anda telah dicabut. Anda dapat berjualan kembali. Harap patuhi aturan komunitas.', NULL, 1, 'system', '2026-01-13 07:58:41', '2026-01-13 08:04:24'),
(149, NULL, 1, '⚠️ Toko Anda Dibekukan (Suspend)', 'Toko Anda dinonaktifkan selama: **3 Hari**.\n\nAlasan: Hacker\n\nSilakan hubungi admin jika ini kesalahan.', NULL, 1, 'warning', '2026-01-13 08:05:31', '2026-01-13 08:07:09'),
(150, 1, 4, '📦 Pesanan Dikirim!', 'Pesanan \'1000 Carats\' sudah dikirim. Cek akun game Anda & konfirmasi terima.', NULL, 1, 'system', '2026-01-13 08:05:45', '2026-01-13 08:05:57'),
(151, NULL, 1, '💰 Dana & XP Masuk', 'Selamat! Transaksi \'1000 Carats\' selesai.\n💰 Saldo (Net): +Rp 992,500\n⭐ XP: +1000 XP', NULL, 1, 'system', '2026-01-13 08:06:02', '2026-01-13 08:07:09'),
(152, NULL, 4, '⭐ XP Bertambah', 'Terima kasih telah berbelanja!\n⭐ Kamu mendapatkan +1000 XP', NULL, 1, 'system', '2026-01-13 08:06:02', '2026-01-13 08:07:31'),
(153, NULL, 1, '✅ Toko Anda Aktif Kembali', 'Halo! Status pembekuan toko Anda telah dicabut. Anda dapat berjualan kembali. Harap patuhi aturan komunitas.', NULL, 1, 'system', '2026-01-13 08:06:19', '2026-01-13 08:07:09'),
(154, 1, 4, '❌ Pesanan Dibatalkan', 'Pesanan \'1000 Carats\' dibatalkan penjual. Dana dikembalikan ke Saldo DANA.', NULL, 1, 'warning', '2026-01-13 08:07:16', '2026-01-13 08:07:31'),
(155, 1, 4, '📦 Pesanan Dikirim!', 'Pesanan \'1000 Carats\' sudah dikirim. Cek akun game Anda & konfirmasi terima.', NULL, 1, 'system', '2026-01-14 03:31:58', '2026-01-14 03:33:21'),
(156, NULL, 1, '💰 Dana & XP Masuk', 'Selamat! Transaksi \'1000 Carats\' selesai.\n💰 Saldo (Net): +Rp 99,250\n⭐ XP: +100 XP', NULL, 1, 'system', '2026-01-14 03:32:03', '2026-01-14 03:33:50'),
(157, NULL, 4, '🎉 HORE! NAIK LEVEL!', 'Terima kasih telah berbelanja!\n⭐ Kamu mendapatkan +100 XP\n\n🎉 SELAMAT! Kamu naik ke Level 18 (Silver)!', NULL, 1, 'system', '2026-01-14 03:32:03', '2026-01-14 03:33:21'),
(158, NULL, 1, '⚠️ Toko Anda Dibekukan (Suspend)', 'Toko Anda dinonaktifkan selama: **3 Hari**.\n\nAlasan: Penipu\n\nSilakan hubungi admin jika ini kesalahan.', NULL, 1, 'warning', '2026-01-14 03:32:32', '2026-01-14 03:33:50'),
(159, NULL, 1, '✅ Toko Anda Aktif Kembali', 'Halo! Status pembekuan toko Anda telah dicabut. Anda dapat berjualan kembali. Harap patuhi aturan komunitas.', NULL, 1, 'system', '2026-01-14 03:33:45', '2026-01-14 03:33:50'),
(160, 1, 4, '📦 Pesanan Dikirim!', 'Pesanan \'100 Lunite\' sudah dikirim. Cek akun game Anda & konfirmasi terima.', NULL, 1, 'system', '2026-01-14 03:58:59', '2026-01-14 04:20:11'),
(161, NULL, 1, '💰 Dana & XP Masuk', 'Selamat! Transaksi \'100 Lunite\' selesai.\n💰 Saldo (Net): +Rp 992,500\n⭐ XP: +1000 XP', NULL, 1, 'system', '2026-01-14 03:59:21', '2026-01-14 04:25:28'),
(162, NULL, 4, '⭐ XP Bertambah', 'Terima kasih telah berbelanja!\n⭐ Kamu mendapatkan +1000 XP', NULL, 1, 'system', '2026-01-14 03:59:21', '2026-01-14 04:20:11'),
(163, 1, 4, '📦 Pesanan Dikirim!', 'Pesanan \'1000 Carats\' sudah dikirim. Cek akun game Anda & konfirmasi terima.', NULL, 1, 'system', '2026-01-14 04:17:40', '2026-01-14 04:20:11'),
(164, NULL, 1, '💰 Dana & XP Masuk', 'Selamat! Transaksi \'1000 Carats\' selesai.\n💰 Saldo (Net): +Rp 99,250\n⭐ XP: +100 XP\n\n🎉 LEVEL UP! Toko Anda naik ke Level 35 (Honored One)!', NULL, 1, 'system', '2026-01-14 04:17:50', '2026-01-14 04:25:28'),
(165, NULL, 4, '⭐ XP Bertambah', 'Terima kasih telah berbelanja!\n⭐ Kamu mendapatkan +100 XP', NULL, 1, 'system', '2026-01-14 04:17:50', '2026-01-14 04:20:11'),
(166, 1, 4, '📦 Pesanan Dikirim!', 'Pesanan \'100 Lunite\' sudah dikirim. Cek akun game Anda & konfirmasi terima.', NULL, 1, 'system', '2026-01-14 04:22:58', '2026-01-14 04:24:45'),
(167, NULL, 1, '💰 Dana & XP Masuk', 'Selamat! Transaksi \'100 Lunite\' selesai.\n💰 Saldo (Net): +Rp 992,500\n⭐ XP: +1000 XP', NULL, 1, 'system', '2026-01-14 04:23:05', '2026-01-14 04:25:28'),
(168, NULL, 4, '🎉 HORE! NAIK LEVEL!', 'Terima kasih telah berbelanja!\n⭐ Kamu mendapatkan +1000 XP\n\n🎉 SELAMAT! Kamu naik ke Level 19 (Silver)!', NULL, 1, 'system', '2026-01-14 04:23:05', '2026-01-14 04:24:45'),
(169, 1, 4, '📦 Pesanan Dikirim!', 'Pesanan \'100 Lunite\' sudah dikirim. Cek akun game Anda & konfirmasi terima.', NULL, 1, 'system', '2026-01-14 04:27:16', '2026-01-14 04:38:17'),
(170, NULL, 1, '💰 Dana & XP Masuk', 'Selamat! Transaksi \'100 Lunite\' selesai.\n💰 Saldo (Net): +Rp 992,500\n⭐ XP: +1000 XP', NULL, 1, 'system', '2026-01-14 04:27:34', '2026-01-14 04:38:28'),
(171, NULL, 4, '⭐ XP Bertambah', 'Terima kasih telah berbelanja!\n⭐ Kamu mendapatkan +1000 XP', NULL, 1, 'system', '2026-01-14 04:27:34', '2026-01-14 04:38:17'),
(172, 1, 4, '📦 Pesanan Dikirim!', 'Pesanan \'100 Lunite\' sudah dikirim. Cek akun game Anda & konfirmasi terima.', NULL, 1, 'system', '2026-01-14 04:32:01', '2026-01-14 04:38:17'),
(173, NULL, 1, '💰 Dana & XP Masuk', 'Selamat! Transaksi \'100 Lunite\' selesai.\n💰 Saldo (Net): +Rp 992,500\n⭐ XP: +1000 XP', NULL, 1, 'system', '2026-01-14 04:32:07', '2026-01-14 04:38:28'),
(174, NULL, 4, '🎉 HORE! NAIK LEVEL!', 'Terima kasih telah berbelanja!\n⭐ Kamu mendapatkan +1000 XP\n\n🎉 SELAMAT! Kamu naik ke Level 20 (Silver)!', NULL, 1, 'system', '2026-01-14 04:32:07', '2026-01-14 04:38:17'),
(175, 1, 4, '📦 Pesanan Dikirim!', 'Pesanan \'100 Lunite\' sudah dikirim. Cek akun game Anda & konfirmasi terima.', NULL, 1, 'system', '2026-01-14 04:36:22', '2026-01-14 04:38:17'),
(176, NULL, 1, '💰 Dana & XP Masuk', 'Selamat! Transaksi \'100 Lunite\' selesai.\n💰 Saldo (Net): +Rp 992,500\n⭐ XP: +1000 XP\n\n🎉 LEVEL UP! Toko Anda naik ke Level 36 (Honored One)!', NULL, 1, 'system', '2026-01-14 04:36:28', '2026-01-14 04:38:28'),
(177, NULL, 4, '⭐ XP Bertambah', 'Terima kasih telah berbelanja!\n⭐ Kamu mendapatkan +1000 XP', NULL, 1, 'system', '2026-01-14 04:36:28', '2026-01-14 04:38:17'),
(178, 1, 3, '📦 Pesanan Dikirim!', 'Pesanan \'100 Lunite\' sudah dikirim. Cek akun game Anda & konfirmasi terima.', NULL, 1, 'system', '2026-01-14 04:45:04', '2026-01-14 04:47:49'),
(179, NULL, 1, '💰 Dana & XP Masuk', 'Selamat! Transaksi \'100 Lunite\' selesai.\n💰 Saldo (Net): +Rp 692,500\n⭐ XP: +700 XP', NULL, 1, 'system', '2026-01-14 04:45:11', '2026-01-14 19:19:46'),
(180, NULL, 3, '🎉 HORE! NAIK LEVEL!', 'Terima kasih telah berbelanja!\n⭐ Kamu mendapatkan +700 XP\n\n🎉 SELAMAT! Kamu naik ke Level 9 (Trusted One)!', NULL, 1, 'system', '2026-01-14 04:45:11', '2026-01-14 04:47:49'),
(181, 1, 3, '📦 Pesanan Dikirim!', 'Pesanan \'100 Lunite\' sudah dikirim. Cek akun game Anda & konfirmasi terima.', NULL, 1, 'system', '2026-01-14 04:46:31', '2026-01-14 04:47:49'),
(182, NULL, 1, '💰 Dana & XP Masuk', 'Selamat! Transaksi \'100 Lunite\' selesai.\n💰 Saldo (Net): +Rp 692,500\n⭐ XP: +700 XP', NULL, 1, 'system', '2026-01-14 04:46:40', '2026-01-14 19:19:46'),
(183, NULL, 3, '⭐ XP Bertambah', 'Terima kasih telah berbelanja!\n⭐ Kamu mendapatkan +700 XP', NULL, 1, 'system', '2026-01-14 04:46:40', '2026-01-14 04:47:49'),
(184, 1, 3, '📦 Pesanan Dikirim!', 'Pesanan \'100 Lunite\' sudah dikirim. Cek akun game Anda & konfirmasi terima.', NULL, 0, 'system', '2026-01-14 04:58:16', '2026-01-14 04:58:16'),
(185, NULL, 1, '💰 Dana & XP Masuk', 'Selamat! Transaksi \'100 Lunite\' selesai.\n💰 Saldo (Net): +Rp 992,500\n⭐ XP: +1000 XP', NULL, 1, 'system', '2026-01-14 04:58:25', '2026-01-14 19:19:46'),
(186, NULL, 3, '🎉 HORE! NAIK LEVEL!', 'Terima kasih telah berbelanja!\n⭐ Kamu mendapatkan +1000 XP\n\n🎉 SELAMAT! Kamu naik ke Level 10 (Trusted One)!', NULL, 0, 'system', '2026-01-14 04:58:25', '2026-01-14 04:58:25'),
(187, NULL, 1, '⚠️ Toko Anda Dibekukan (Suspend)', 'Toko Anda dinonaktifkan selama: **3 Hari**.\n\nAlasan: Penipu\n\nSilakan hubungi admin jika ini kesalahan.', NULL, 1, 'warning', '2026-01-14 19:21:51', '2026-01-18 18:18:42'),
(189, 1, 4, '📦 Pesanan Dikirim!', 'Pesanan \'100 Lunite\' sudah dikirim. Cek akun game Anda & konfirmasi terima.', NULL, 0, 'system', '2026-01-14 19:27:08', '2026-01-14 19:27:08'),
(190, NULL, 1, '💰 Dana & XP Masuk', 'Selamat! Transaksi \'100 Lunite\' selesai.\n💰 Saldo (Net): +Rp 992,500\n⭐ XP: +1000 XP\n\n🎉 LEVEL UP! Toko Anda naik ke Level 37 (Honored One)!', NULL, 1, 'system', '2026-01-14 19:27:13', '2026-01-18 18:18:42'),
(191, NULL, 4, '🎉 HORE! NAIK LEVEL!', 'Terima kasih telah berbelanja!\n⭐ Kamu mendapatkan +1000 XP\n\n🎉 SELAMAT! Kamu naik ke Level 21 (Gold)!', NULL, 0, 'system', '2026-01-14 19:27:13', '2026-01-14 19:27:13'),
(192, NULL, 1, '✅ Toko Anda Aktif Kembali', 'Halo! Status pembekuan toko Anda telah dicabut. Anda dapat berjualan kembali. Harap patuhi aturan komunitas.', NULL, 1, 'system', '2026-01-18 18:24:07', '2026-01-18 18:24:30');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` bigint UNSIGNED NOT NULL,
  `conversation_id` bigint UNSIGNED NOT NULL,
  `sender_id` bigint UNSIGNED NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_system` tinyint(1) NOT NULL DEFAULT '0',
  `attachment` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `product_id` bigint UNSIGNED DEFAULT NULL,
  `transaction_id` bigint UNSIGNED DEFAULT NULL,
  `is_edited` tinyint(1) NOT NULL DEFAULT '0',
  `is_revoked` tinyint(1) NOT NULL DEFAULT '0',
  `deleted_for_users` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `conversation_id`, `sender_id`, `body`, `is_system`, `attachment`, `is_read`, `product_id`, `transaction_id`, `is_edited`, `is_revoked`, `deleted_for_users`, `created_at`, `updated_at`) VALUES
(1, 2, 3, '📦 *PESANAN BARU (SUDAH DIBAYAR)*\n\nHalo Kak, saya sudah melakukan pembayaran untuk:\nItem: **100 Lunite**\nQty: 1x\nTotal: Rp 1.000.000\nInvoice: #TRX-168021765983422\n\n🆔 Data Akun: ID: 32131 (4242)\n\nMohon segera diproses ya! Terima kasih 🚀', 1, NULL, 1, NULL, NULL, 0, 0, NULL, '2025-12-17 07:57:06', '2026-01-14 19:19:42'),
(2, 2, 3, '📦 *PESANAN BARU (SUDAH DIBAYAR)*\n\nHalo Kak, saya sudah melakukan pembayaran untuk:\nItem: **100 Lunite**\nQty: 1x\nTotal: Rp 1.000.000\nInvoice: #TRX-472471765983518\n\n🆔 Data Akun: ID: - (-)\n\nMohon segera diproses ya! Terima kasih 🚀', 1, NULL, 1, NULL, NULL, 0, 0, NULL, '2025-12-17 07:59:12', '2026-01-14 19:19:42'),
(3, 2, 3, '📦 *PESANAN BARU (SUDAH DIBAYAR)*\n\nHalo Kak, saya sudah melakukan pembayaran untuk:\nItem: **100 Lunite**\nQty: 1x\nTotal: Rp 1.000.000\nInvoice: #TRX-981261765984699\n\n🆔 Data Akun: ID: 1231 (21313)\n\nMohon segera diproses ya! Terima kasih 🚀', 1, NULL, 1, NULL, NULL, 0, 0, NULL, '2025-12-17 08:18:23', '2026-01-14 19:19:42'),
(4, 2, 3, '📦 *PESANAN BARU (SUDAH DIBAYAR)*\n\nHalo Kak, saya sudah melakukan pembayaran untuk:\nItem: **100 Lunite**\nQty: 1x\nTotal: Rp 1.000.000\nInvoice: #TRX-180531765985060\n\n🆔 Data Akun: ID: 121 (`2`12)\n\nMohon segera diproses ya! Terima kasih 🚀', 1, NULL, 1, NULL, NULL, 0, 0, NULL, '2025-12-17 08:24:23', '2026-01-14 19:19:42'),
(5, 2, 1, 'oi', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2025-12-17 08:55:42', '2026-01-08 18:52:14'),
(6, 2, 3, '🚫 Pesan ini telah dihapus.', 0, NULL, 1, NULL, NULL, 1, 1, NULL, '2025-12-17 08:55:55', '2026-01-14 19:19:42'),
(7, 2, 1, 'ireng', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2025-12-17 08:56:16', '2026-01-08 18:52:14'),
(8, 2, 3, 'oi', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2025-12-17 09:03:58', '2026-01-14 19:19:42'),
(9, 2, 1, 'apa', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2025-12-17 09:04:18', '2026-01-08 18:52:14'),
(10, 2, 3, 'besok', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2025-12-17 09:04:35', '2026-01-14 19:19:42'),
(11, 2, 3, 'knp', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2025-12-17 09:04:50', '2026-01-14 19:19:42'),
(12, 2, 1, 'ga tw', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2025-12-17 09:04:56', '2026-01-08 18:52:14'),
(13, 2, 1, 'jir', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2025-12-17 09:09:38', '2026-01-08 18:52:14'),
(14, 2, 3, 'knp', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2025-12-17 09:09:45', '2026-01-14 19:19:42'),
(15, 2, 1, 'worknya pas keluar masuk', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2025-12-17 09:09:56', '2026-01-08 18:52:14'),
(16, 2, 1, 'chatnya ke read', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2025-12-17 09:10:01', '2026-01-08 18:52:14'),
(17, 2, 3, 'oala', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2025-12-17 09:10:06', '2026-01-14 19:19:42'),
(18, 2, 3, 'kck', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2025-12-17 09:10:09', '2026-01-14 19:19:42'),
(19, 2, 1, 'cb skrng bs ga', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2025-12-17 09:15:06', '2026-01-08 18:52:14'),
(20, 2, 1, 'masih abu abu jir', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2025-12-17 09:15:19', '2026-01-08 18:52:14'),
(21, 2, 3, 'cek routenya', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2025-12-17 09:15:25', '2026-01-14 19:19:42'),
(22, 2, 3, 'cb', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2025-12-17 09:15:28', '2026-01-14 19:19:42'),
(23, 2, 3, 'jir bisa', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2025-12-17 09:17:31', '2026-01-14 19:19:42'),
(24, 2, 1, 'asli', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2025-12-17 09:17:36', '2026-01-08 18:52:14'),
(25, 2, 1, 'beneran kurang route🗿', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2025-12-17 09:18:02', '2026-01-08 18:52:14'),
(26, 2, 1, 'test gambar', 0, 'chat_attachments/YGnCCaNbvItzuhrxwao6rPNrsKoWhOAkza1BHQWX.png', 1, NULL, NULL, 0, 0, NULL, '2025-12-17 09:18:12', '2026-01-08 18:52:14'),
(27, 2, 3, 'gw sepuh bisa apah', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2025-12-17 09:18:34', '2026-01-14 19:19:42'),
(28, 2, 1, 'tai', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2025-12-17 09:22:25', '2026-01-08 18:52:14'),
(29, 2, 3, 'jir amd', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2025-12-17 09:23:57', '2026-01-14 19:19:42'),
(30, 2, 3, '📦 *PESANAN BARU (SUDAH DIBAYAR)*\n\nHalo Kak, saya sudah melakukan pembayaran untuk:\nItem: **100 Lunite**\nQty: 1x\nTotal: Rp 1.000.000\nInvoice: #TRX-366401765989094\n\n🆔 Data Akun: ID: 23424 (2424)\n\nMohon segera diproses ya! Terima kasih 🚀', 1, NULL, 1, NULL, NULL, 0, 0, NULL, '2025-12-17 09:31:39', '2026-01-14 19:19:42'),
(31, 2, 1, 'a', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2025-12-17 09:43:03', '2026-01-08 18:52:14'),
(35, 1, 1, 'Halo Admin, saya mau tanya status pesanan #TRX-160271766490026 (100 Lunite) yang statusnya Selesai. Mohon infonya?', 0, NULL, 0, NULL, NULL, 0, 0, NULL, '2026-01-01 04:28:47', '2026-01-01 04:28:47'),
(41, 1, 1, 'Halo Admin, saya mau tanya status pesanan #TRX-160271766490026 (100 Lunite) yang statusnya Selesai. Mohon infonya?', 0, NULL, 0, NULL, 49, 0, 0, NULL, '2026-01-01 05:02:58', '2026-01-01 05:02:58'),
(52, 4, 1, 'Halo, apakah produk 1000 Lunite ini ready?', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-01 08:26:14', '2026-01-14 19:19:54'),
(53, 4, 1, 'Halo, apakah produk 1000 Lunite ini ready?', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-03 22:13:16', '2026-01-14 19:19:54'),
(54, 4, 1, 'Halo, apakah produk 1000 Lunite ini ready?', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-03 22:13:34', '2026-01-14 19:19:54'),
(55, 4, 1, 'Halo, apakah produk 1000 Lunite ini ready?', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-03 22:19:39', '2026-01-14 19:19:54'),
(56, 4, 1, 'Halo, apakah produk 1000 Lunite ini ready?', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-03 22:27:09', '2026-01-14 19:19:54'),
(57, 4, 1, 'Halo, apakah produk 1000 Lunite ini ready?', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-03 22:36:30', '2026-01-14 19:19:54'),
(58, 4, 1, 'Halo, apakah produk 1000 Lunite ini ready?', 0, NULL, 1, 5, NULL, 0, 0, NULL, '2026-01-03 22:40:41', '2026-01-14 19:19:54'),
(59, 4, 4, 'Halo kak, produk 1000 Lunite ready ya. Silakan diorder.', 0, NULL, 1, 5, NULL, 0, 0, NULL, '2026-01-03 22:40:47', '2026-01-18 18:18:47'),
(60, 4, 1, 'Halo, apakah produk 1000 Lunite ini ready?', 0, NULL, 1, 5, NULL, 0, 0, NULL, '2026-01-03 23:08:54', '2026-01-14 19:19:54'),
(61, 4, 4, 'Halo kak, produk 1000 Lunite ready ya. Silakan diorder.', 0, NULL, 1, 5, NULL, 0, 0, NULL, '2026-01-03 23:09:02', '2026-01-18 18:18:47'),
(62, 4, 1, 'Halo, apakah produk 1000 Lunite ini ready?', 0, NULL, 1, 5, NULL, 0, 0, NULL, '2026-01-03 23:09:44', '2026-01-14 19:19:54'),
(63, 4, 4, 'Halo kak, produk 1000 Lunite ready ya. Silakan diorder.', 0, NULL, 1, 5, NULL, 0, 0, NULL, '2026-01-03 23:09:50', '2026-01-18 18:18:47'),
(64, 4, 1, '📦 *PESANAN BARU (SUDAH DIBAYAR)*\n\nHalo Kak, saya sudah melakukan pembayaran untuk:\nItem: **1000 Lunite**\nQty: 1x\nTotal Bayar: Rp 10.050\nInvoice: #TRX-908641767507014\n\n🆔 Data Akun: ID: 212445 (ASIA)\n\nMohon segera diproses ya! Terima kasih 🚀', 1, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-03 23:10:20', '2026-01-14 19:19:54'),
(65, 4, 1, 'Halo Admin, saya mau tanya status pesanan #TRX-908641767507014 (1000 Lunite) yang statusnya Sudah Dibayar. Mohon infonya?', 0, NULL, 1, NULL, 52, 0, 0, NULL, '2026-01-03 23:10:34', '2026-01-14 19:19:54'),
(66, 4, 4, 'Halo kak, pesanan #TRX-908641767507014 sedang kami proses ya. Mohon ditunggu.', 0, NULL, 1, NULL, 52, 0, 0, NULL, '2026-01-03 23:10:43', '2026-01-18 18:18:47'),
(67, 5, 1, '📦 *PESANAN BARU (SUDAH DIBAYAR)*\n\nHalo Kak, saya sudah melakukan pembayaran untuk:\nItem: **1000 UC**\nQty: 1x\nTotal Bayar: Rp 80.500\nInvoice: #TRX-647801767748869\n\n🆔 Data Akun: ID: 123133 (123131)\n\nMohon segera diproses ya! Terima kasih 🚀', 1, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-06 18:21:28', '2026-01-06 18:22:34'),
(68, 5, 1, 'Halo Admin, saya mau tanya status pesanan #TRX-647801767748869 (1000 UC) yang statusnya Sedang Dikemas. Mohon infonya?', 0, NULL, 1, NULL, 53, 0, 0, NULL, '2026-01-06 18:22:23', '2026-01-06 18:22:34'),
(69, 5, 13, 'Halo kak, pesanan #TRX-647801767748869 sudah kami kirim ya. Silakan dicek.', 0, NULL, 1, NULL, 53, 0, 0, NULL, '2026-01-06 18:22:38', '2026-01-14 04:38:36'),
(70, 2, 3, '📦 *PESANAN BARU (SUDAH DIBAYAR)*\n\nHalo Kak, saya sudah melakukan pembayaran untuk:\nItem: **100 Lunite**\nQty: 1x\nTotal Bayar: Rp 1.005.000\nInvoice: #TRX-324851767835793\n\n🆔 Data Akun: ID: 213 (13132)\n\nMohon segera diproses ya! Terima kasih 🚀', 1, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-07 18:29:56', '2026-01-14 19:19:42'),
(71, 5, 1, 'oke', 0, NULL, 0, NULL, 53, 0, 0, NULL, '2026-01-07 18:34:47', '2026-01-07 18:34:47'),
(72, 5, 1, 'oi', 0, NULL, 0, NULL, 53, 0, 0, NULL, '2026-01-07 18:40:24', '2026-01-07 18:40:24'),
(73, 2, 1, 'oke siap', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-07 18:40:50', '2026-01-08 18:52:14'),
(74, 2, 1, 'oi', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-07 19:24:55', '2026-01-08 18:52:14'),
(75, 2, 1, 'oi', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-07 19:30:02', '2026-01-08 18:52:14'),
(76, 2, 3, 'oi', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-07 19:31:19', '2026-01-14 19:19:42'),
(77, 2, 1, 'oi', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-07 19:31:57', '2026-01-08 18:52:14'),
(78, 2, 1, 'oi', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-07 19:32:46', '2026-01-08 18:52:14'),
(79, 2, 1, 'ini gimana cuyyyuyuyyyuyuyu', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-07 19:35:55', '2026-01-08 18:52:14'),
(80, 2, 1, 'haudhuhuhuh', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-07 19:36:19', '2026-01-08 18:52:14'),
(81, 2, 1, 'dadsad', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-07 19:36:43', '2026-01-08 18:52:14'),
(82, 2, 3, 'sdohfidsfhiufnsdjkgfiudsoijfdsjdghduskgdfgjosdgkwejrufj-asifgechfegyfuwygfwfsdigoigh', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-07 19:43:37', '2026-01-14 19:19:42'),
(83, 2, 3, 'jipkopsgujdkfh', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-07 19:44:08', '2026-01-14 19:19:42'),
(84, 2, 3, 'Urusai', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-07 19:45:29', '2026-01-14 19:19:42'),
(85, 2, 3, 'urusai', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-07 19:45:42', '2026-01-14 19:19:42'),
(86, 2, 3, 'ngeri banget anj', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-07 19:46:09', '2026-01-14 19:19:42'),
(87, 2, 3, 'test', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-07 19:46:22', '2026-01-14 19:19:42'),
(88, 2, 3, 'oi', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-07 19:48:02', '2026-01-14 19:19:42'),
(89, 2, 3, '📦 *PESANAN BARU (SUDAH DIBAYAR)*\n\nHalo Kak, saya sudah melakukan pembayaran untuk:\nItem: **100 Lunite**\nQty: 1x\nTotal Bayar: Rp 1.005.000\nInvoice: #TRX-929491767841038\n\n🆔 Data Akun: ID: 1233 (1231)\n\nMohon segera diproses ya! Terima kasih 🚀', 1, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-07 19:57:22', '2026-01-14 19:19:42'),
(90, 2, 3, 'oii', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-07 19:59:29', '2026-01-14 19:19:42'),
(91, 2, 3, 'oii', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-07 20:00:17', '2026-01-14 19:19:42'),
(92, 2, 3, 'oi', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-07 20:01:46', '2026-01-14 19:19:42'),
(93, 2, 3, 'oi', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-07 20:03:03', '2026-01-14 19:19:42'),
(94, 2, 1, 'apa', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-07 20:09:26', '2026-01-08 18:52:14'),
(95, 2, 1, 'apa', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-07 20:09:47', '2026-01-08 18:52:14'),
(96, 2, 3, 'p', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-07 20:11:27', '2026-01-14 19:19:42'),
(97, 2, 3, 'oi', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-08 18:40:35', '2026-01-14 19:19:42'),
(98, 2, 3, 'oi', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-08 18:43:19', '2026-01-14 19:19:42'),
(99, 2, 3, '📦 *PESANAN BARU (SUDAH DIBAYAR)*\n\nHalo Kak, saya sudah melakukan pembayaran untuk:\nItem: **100 Lunite**\nQty: 1x\nTotal Bayar: Rp 995.000\nInvoice: #TRX-274331767923050\n\n🆔 Data Akun: ID: 32131 (321321)\n\nMohon segera diproses ya! Terima kasih 🚀', 1, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-08 18:44:39', '2026-01-14 19:19:42'),
(100, 2, 3, '📦 *PESANAN BARU (SUDAH DIBAYAR)*\n\nHalo Kak, saya sudah melakukan pembayaran untuk:\nItem: **100 Lunite**\nQty: 1x\nTotal Bayar: Rp 1.005.000\nInvoice: #TRX-977371767923208\n\n🆔 Data Akun: ID: 2313 (132213)\n\nMohon segera diproses ya! Terima kasih 🚀', 1, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-08 18:46:59', '2026-01-14 19:19:42'),
(101, 2, 3, 'Halo Admin, saya mau tanya status pesanan #TRX-977371767923208 (100 Lunite) yang statusnya Sedang Dikemas. Mohon infonya?', 0, NULL, 1, NULL, 58, 0, 0, NULL, '2026-01-08 18:47:41', '2026-01-14 19:19:42'),
(102, 2, 1, 'Halo kak, pesanan #TRX-977371767923208 sudah kami kirim ya. Silakan dicek.', 0, NULL, 1, NULL, 58, 0, 0, NULL, '2026-01-08 18:47:51', '2026-01-08 18:52:14'),
(103, 1, 1, 'Terima kasih sudah hubungi tim khusus moderasi YunaPay! Ada keluhan apa terkait ID Laporan #1?', 0, NULL, 0, NULL, NULL, 0, 0, NULL, '2026-01-13 05:13:39', '2026-01-13 05:13:39'),
(104, 4, 1, 'Terima kasih sudah hubungi tim khusus moderasi YunaPay! Ada keluhan apa terkait ID Laporan #2?', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-13 05:17:06', '2026-01-14 19:19:54'),
(105, 4, 1, 'Terima kasih sudah hubungi tim khusus moderasi YunaPay! Ada keluhan apa terkait Yuna Admin?', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-13 05:24:07', '2026-01-14 19:19:54'),
(106, 5, 1, 'Terima kasih sudah hubungi tim khusus moderasi YunaPay! Ada keluhan apa terkait testeryuna?', 0, NULL, 0, NULL, NULL, 0, 0, NULL, '2026-01-13 07:09:36', '2026-01-13 07:09:36'),
(107, 4, 4, '📦 *PESANAN BARU (SUDAH DIBAYAR)*\n\nHalo Kak, saya sudah melakukan pembayaran untuk:\nItem: **100 Lunite**\nQty: 1x\nTotal Bayar: Rp 1.005.000\nInvoice: #TRX-968581768313515\n\n🆔 Data Akun: ID: 213 (1321)\n\nMohon segera diproses ya! Terima kasih 🚀', 1, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-13 07:11:59', '2026-01-18 18:18:47'),
(108, 4, 1, 'Terima kasih sudah hubungi tim khusus moderasi YunaPay! Ada keluhan apa terkait Yuna Admin?', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-13 07:18:38', '2026-01-14 19:19:54'),
(109, 4, 4, '📦 *PESANAN BARU (SUDAH DIBAYAR)*\n\nHalo Kak, saya sudah melakukan pembayaran untuk:\nItem: **100 Lunite**\nQty: 1x\nTotal Bayar: Rp 1.005.000\nInvoice: #TRX-779241768313951\n\n🆔 Data Akun: ID: 123 (123213)\n\nMohon segera diproses ya! Terima kasih 🚀', 1, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-13 07:19:15', '2026-01-18 18:18:47'),
(110, 4, 4, '📦 *PESANAN BARU (SUDAH DIBAYAR)*\n\nHalo Kak, saya sudah melakukan pembayaran untuk:\nItem: **1000 Carats**\nQty: 10x\nTotal Bayar: Rp 1.005.000\nInvoice: #TRX-720981768314549\n\n🆔 Data Akun: ID: 212445 (ASIA)\n\nMohon segera diproses ya! Terima kasih 🚀', 1, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-13 07:29:12', '2026-01-18 18:18:47'),
(111, 4, 4, '📦 *PESANAN BARU (SUDAH DIBAYAR)*\n\nHalo Kak, saya sudah melakukan pembayaran untuk:\nItem: **1000 Carats**\nQty: 1x\nTotal Bayar: Rp 100.500\nInvoice: #TRX-303281768314830\n\n🆔 Data Akun: ID: 212445 (ASIA)\n\nMohon segera diproses ya! Terima kasih 🚀', 1, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-13 07:33:54', '2026-01-18 18:18:47'),
(112, 4, 4, '📦 *PESANAN BARU (SUDAH DIBAYAR)*\n\nHalo Kak, saya sudah melakukan pembayaran untuk:\nItem: **100 Lunite**\nQty: 1x\nTotal Bayar: Rp 995.000\nInvoice: #TRX-675321768315315\n\n🆔 Data Akun: ID: 323 (232)\n\nMohon segera diproses ya! Terima kasih 🚀', 1, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-13 07:42:08', '2026-01-18 18:18:47'),
(113, 4, 4, '📦 *PESANAN BARU (SUDAH DIBAYAR)*\n\nHalo Kak, saya sudah melakukan pembayaran untuk:\nItem: **1000 Carats**\nQty: 1x\nTotal Bayar: Rp 100.000\nInvoice: #TRX-750031768316202\n\n🆔 Data Akun: ID: 123 (21313)\n\nMohon segera diproses ya! Terima kasih 🚀', 1, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-13 07:56:51', '2026-01-18 18:18:47'),
(114, 4, 4, '📦 *PESANAN BARU (SUDAH DIBAYAR)*\n\nHalo Kak, saya sudah melakukan pembayaran untuk:\nItem: **1000 Carats**\nQty: 10x\nTotal Bayar: Rp 1.005.000\nInvoice: #TRX-574891768316681\n\n🆔 Data Akun: ID: 1231 (313)\n\nMohon segera diproses ya! Terima kasih 🚀', 1, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-13 08:04:47', '2026-01-18 18:18:47'),
(115, 4, 4, '📦 *PESANAN BARU (SUDAH DIBAYAR)*\n\nHalo Kak, saya sudah melakukan pembayaran untuk:\nItem: **1000 Carats**\nQty: 10x\nTotal Bayar: Rp 1.005.000\nInvoice: #TRX-110901768316816\n\n🆔 Data Akun: ID: 2qwe (qweqe)\n\nMohon segera diproses ya! Terima kasih 🚀', 1, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-13 08:07:01', '2026-01-18 18:18:47'),
(116, 6, 3, 'Terima kasih sudah hubungi tim khusus moderasi YunaPay! Ada keluhan apa terkait Yuna Admin?', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-13 08:09:52', '2026-01-13 21:41:57'),
(117, 4, 1, 'Terima kasih sudah hubungi tim khusus moderasi YunaPay! Ada keluhan apa terkait Yuna Admin?', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-13 21:40:41', '2026-01-14 19:19:54'),
(118, 4, 4, 'ada scammer', 0, NULL, 1, NULL, 52, 0, 0, NULL, '2026-01-13 21:42:09', '2026-01-18 18:18:47'),
(119, 4, 4, 'woiii', 0, NULL, 1, NULL, 52, 0, 0, NULL, '2026-01-13 21:42:24', '2026-01-18 18:18:47'),
(120, 4, 4, '📦 *PESANAN BARU (SUDAH DIBAYAR)*\n\nHalo Kak, saya sudah melakukan pembayaran untuk:\nItem: **1000 Carats**\nQty: 1x\nTotal Bayar: Rp 100.500\nInvoice: #TRX-185141768386698\n\n🆔 Data Akun: ID: 3213 (2131)\n\nMohon segera diproses ya! Terima kasih 🚀', 1, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-14 03:31:43', '2026-01-18 18:18:47'),
(121, 4, 4, '📦 *PESANAN BARU (SUDAH DIBAYAR)*\n\nHalo Kak, saya sudah melakukan pembayaran untuk:\nItem: **100 Lunite**\nQty: 1x\nTotal Bayar: Rp 1.005.000\nInvoice: #TRX-183221768387555\n\n🆔 Data Akun: ID: 11 (313)\n\nMohon segera diproses ya! Terima kasih 🚀', 1, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-14 03:45:58', '2026-01-18 18:18:47'),
(122, 4, 4, '📦 *PESANAN BARU (SUDAH DIBAYAR)*\n\nHalo Kak, saya sudah melakukan pembayaran untuk:\nItem: **100 Lunite**\nQty: 1x\nTotal Bayar: Rp 1.005.000\nInvoice: #TRX-768911768387659\n\n🆔 Data Akun: ID: 3123 (123)\n\nMohon segera diproses ya! Terima kasih 🚀', 1, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-14 03:47:44', '2026-01-18 18:18:47'),
(123, 4, 4, '📦 *PESANAN BARU (SUDAH DIBAYAR)*\n\nHalo Kak, saya sudah melakukan pembayaran untuk:\nItem: **100 Lunite**\nQty: 1x\nTotal Bayar: Rp 1.005.000\nInvoice: #TRX-866671768387679\n\n🆔 Data Akun: ID: 31231 (313)\n\nMohon segera diproses ya! Terima kasih 🚀', 1, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-14 03:48:03', '2026-01-18 18:18:47'),
(124, 4, 4, '📦 *PESANAN BARU (SUDAH DIBAYAR)*\n\nHalo Kak, saya sudah melakukan pembayaran untuk:\nItem: **100 Lunite**\nQty: 1x\nTotal Bayar: Rp 1.005.000\nInvoice: #TRX-666631768388242\n\n🆔 Data Akun: ID: 123 (13123)\n\nMohon segera diproses ya! Terima kasih 🚀', 1, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-14 03:57:25', '2026-01-18 18:18:47'),
(125, 4, 4, '📦 *PESANAN BARU (SUDAH DIBAYAR)*\n\nHalo Kak, saya sudah melakukan pembayaran untuk:\nItem: **100 Lunite**\nQty: 1x\nTotal Bayar: Rp 1.005.000\nInvoice: #TRX-744981768388322\n\n🆔 Data Akun: ID: 123123 (12313)\n\nMohon segera diproses ya! Terima kasih 🚀', 1, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-14 03:58:48', '2026-01-18 18:18:47'),
(126, 4, 4, '📦 *PESANAN BARU (SUDAH DIBAYAR)*\n\nHalo Kak, saya sudah melakukan pembayaran untuk:\nItem: **100 Lunite**\nQty: 1x\nTotal Bayar: Rp 1.005.000\nInvoice: #TRX-355481768389352\n\n🆔 Data Akun: ID: 21321 (33231)\n\nMohon segera diproses ya! Terima kasih 🚀', 1, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-14 04:15:56', '2026-01-18 18:18:47'),
(127, 4, 4, '📦 *PESANAN BARU (SUDAH DIBAYAR)*\n\nHalo Kak, saya sudah melakukan pembayaran untuk:\nItem: **1000 Carats**\nQty: 1x\nTotal Bayar: Rp 100.500\nInvoice: #TRX-211661768389437\n\n🆔 Data Akun: ID: 321312 (313)\n\nMohon segera diproses ya! Terima kasih 🚀', 1, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-14 04:17:20', '2026-01-18 18:18:47'),
(128, 4, 1, 'Terima kasih sudah hubungi tim khusus moderasi YunaPay! Ada keluhan apa terkait Yuna Store?', 0, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-14 04:22:01', '2026-01-14 19:19:54'),
(129, 4, 4, '📦 *PESANAN BARU (SUDAH DIBAYAR)*\n\nHalo Kak, saya sudah melakukan pembayaran untuk:\nItem: **100 Lunite**\nQty: 1x\nTotal Bayar: Rp 1.005.000\nInvoice: #TRX-214111768389758\n\n🆔 Data Akun: ID: 3312 (3131)\n\nMohon segera diproses ya! Terima kasih 🚀', 1, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-14 04:22:42', '2026-01-18 18:18:47'),
(130, 4, 4, '📦 *PESANAN BARU (SUDAH DIBAYAR)*\n\nHalo Kak, saya sudah melakukan pembayaran untuk:\nItem: **100 Lunite**\nQty: 1x\nTotal Bayar: Rp 1.005.000\nInvoice: #TRX-894131768390009\n\n🆔 Data Akun: ID: 31313 (1313)\n\nMohon segera diproses ya! Terima kasih 🚀', 1, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-14 04:26:53', '2026-01-18 18:18:47'),
(131, 4, 4, '📦 *PESANAN BARU (SUDAH DIBAYAR)*\n\nHalo Kak, saya sudah melakukan pembayaran untuk:\nItem: **100 Lunite**\nQty: 1x\nTotal Bayar: Rp 1.005.000\nInvoice: #TRX-800771768390301\n\n🆔 Data Akun: ID: 3432343 (2424)\n\nMohon segera diproses ya! Terima kasih 🚀', 1, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-14 04:31:46', '2026-01-18 18:18:47'),
(132, 4, 4, '📦 *PESANAN BARU (SUDAH DIBAYAR)*\n\nHalo Kak, saya sudah melakukan pembayaran untuk:\nItem: **100 Lunite**\nQty: 1x\nTotal Bayar: Rp 1.005.000\nInvoice: #TRX-134761768390561\n\n🆔 Data Akun: ID: 1313 (1313)\n\nMohon segera diproses ya! Terima kasih 🚀', 1, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-14 04:36:04', '2026-01-18 18:18:47'),
(133, 2, 3, '📦 *PESANAN BARU (SUDAH DIBAYAR)*\n\nHalo Kak, saya sudah melakukan pembayaran untuk:\nItem: **100 Lunite**\nQty: 1x\nTotal Bayar: Rp 705.000\nInvoice: #TRX-787031768391082\n\n🆔 Data Akun: ID: 21313 (123213)\n\nMohon segera diproses ya! Terima kasih 🚀', 1, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-14 04:44:50', '2026-01-14 19:19:42'),
(134, 2, 3, '📦 *PESANAN BARU (SUDAH DIBAYAR)*\n\nHalo Kak, saya sudah melakukan pembayaran untuk:\nItem: **100 Lunite**\nQty: 1x\nTotal Bayar: Rp 705.000\nInvoice: #TRX-331811768391177\n\n🆔 Data Akun: ID: 2342 (43242)\n\nMohon segera diproses ya! Terima kasih 🚀', 1, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-14 04:46:22', '2026-01-14 19:19:42'),
(135, 2, 3, '📦 *PESANAN BARU (SUDAH DIBAYAR)*\n\nHalo Kak, saya sudah melakukan pembayaran untuk:\nItem: **100 Lunite**\nQty: 1x\nTotal Bayar: Rp 1.005.000\nInvoice: #TRX-407211768391319\n\n🆔 Data Akun: ID: 23r2r (2r2)\n\nMohon segera diproses ya! Terima kasih 🚀', 1, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-14 04:48:43', '2026-01-14 19:19:42'),
(136, 2, 3, '📦 *PESANAN BARU (SUDAH DIBAYAR)*\n\nHalo Kak, saya sudah melakukan pembayaran untuk:\nItem: **100 Lunite**\nQty: 1x\nTotal Bayar: Rp 1.005.000\nInvoice: #TRX-429281768391603\n\n🆔 Data Akun: ID: 123 (1313)\n\nMohon segera diproses ya! Terima kasih 🚀', 1, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-14 04:53:26', '2026-01-14 19:19:42'),
(137, 2, 3, '📦 *PESANAN BARU (SUDAH DIBAYAR)*\n\nHalo Kak, saya sudah melakukan pembayaran untuk:\nItem: **100 Lunite**\nQty: 1x\nTotal Bayar: Rp 1.005.000\nInvoice: #TRX-923601768391879\n\n🆔 Data Akun: ID: 2313 (2313)\n\nMohon segera diproses ya! Terima kasih 🚀', 1, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-14 04:58:02', '2026-01-14 19:19:42'),
(138, 4, 4, 'halo bang', 0, NULL, 1, NULL, 52, 0, 0, NULL, '2026-01-14 19:20:00', '2026-01-18 18:18:47'),
(139, 4, 4, '📦 *PESANAN BARU (SUDAH DIBAYAR)*\n\nHalo Kak, saya sudah melakukan pembayaran untuk:\nItem: **100 Lunite**\nQty: 1x\nTotal Bayar: Rp 1.005.000\nInvoice: #TRX-319091768443632\n\n🆔 Data Akun: ID: 12331231 (132123)\n\nMohon segera diproses ya! Terima kasih 🚀', 1, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-14 19:20:38', '2026-01-18 18:18:47'),
(140, 4, 4, '📦 *PESANAN BARU (SUDAH DIBAYAR)*\n\nHalo Kak, saya sudah melakukan pembayaran untuk:\nItem: **100 Lunite**\nQty: 1x\nTotal Bayar: Rp 1.005.000\nInvoice: #TRX-289191768444016\n\n🆔 Data Akun: ID: 3123 (13213)\n\nMohon segera diproses ya! Terima kasih 🚀', 1, NULL, 1, NULL, NULL, 0, 0, NULL, '2026-01-14 19:26:59', '2026-01-18 18:18:47');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_11_18_035612_create_categories_and_games_tables', 1),
(5, '2025_11_18_035644_create_shops_and_products_tables', 1),
(6, '2025_11_18_035719_create_transactions_table', 1),
(7, '2025_11_18_040000_create_images_table', 1),
(8, '2025_11_18_073904_add_is_active_to_shops_table', 1),
(9, '2025_11_18_081139_create_inbox_messages_table', 1),
(10, '2025_11_18_082505_add_sender_to_inbox_messages', 1),
(11, '2025_11_18_083734_add_banned_until_to_shops_table', 1),
(12, '2025_11_18_120620_add_soft_deletes_to_products_table', 1),
(13, '2025_11_18_154319_add_refunded_status_to_transactions', 1),
(14, '2025_11_19_055608_add_image_path_to_products_table', 1),
(15, '2025_11_19_113116_add_dana_balance_to_users_table', 1),
(16, '2025_11_19_141413_add_status_to_shops_table', 1),
(17, '2025_11_19_155932_add_rank_fields_to_users_table', 1),
(18, '2025_11_20_005416_create_conversations_table', 1),
(19, '2025_11_20_005419_create_messages_table', 1),
(20, '2025_11_21_040814_add_chat_features_to_messages_table', 1),
(21, '2025_11_21_060444_create_marketplace_features_tables', 1),
(22, '2025_11_22_062514_add_change_name_cooldowns', 1),
(23, '2025_11_22_084704_create_withdrawals_table', 1),
(24, '2025_11_22_095221_add_cancelled_by_to_transactions_table', 1),
(25, '2025_11_24_064837_add_is_anonymous_to_reviews_table', 1),
(26, '2025_11_24_131142_add_is_system_to_messages_table', 1),
(27, '2025_12_12_070717_create_music_tracks_table', 1),
(28, '2025_12_12_080000_add_images_product_fk', 1),
(29, '2024_05_21_123456_create_images_table', 2),
(30, '2025_12_17_052132_add_avatar_and_bio_to_users_table', 3),
(31, '2025_12_20_030319_create_site_settings_and_update_transactions', 4),
(32, '2025_12_20_034440_create_site_settings_table', 5),
(33, '2025_12_20_035819_add_tax_to_transactions_table', 6),
(34, '2025_12_23_031512_create_rank_rewards_and_coupons_tables', 7),
(35, '2025_12_23_032316_add_discount_details_to_transactions_table', 7),
(36, '2025_12_23_093019_add_action_data_to_inbox_messages_table', 8),
(37, '2026_01_01_115055_add_context_columns_to_messages_table', 9),
(39, '2026_01_13_113400_create_reports_table', 10),
(40, '2026_01_13_120406_update_reports_table_nullable_transaction', 11);

-- --------------------------------------------------------

--
-- Table structure for table `music_tracks`
--

CREATE TABLE `music_tracks` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `music_tracks`
--

INSERT INTO `music_tracks` (`id`, `title`, `file_path`, `is_default`, `sort_order`, `created_at`, `updated_at`) VALUES
(5, 'Irrasshaimase', 'music/x3mHjbxvRSQmEqjNi9aI9nP2e0yrAhe8UPCO02Hn.bin', 0, NULL, '2025-12-13 01:58:27', '2025-12-13 03:30:30'),
(6, 'DailyRoutine', 'music/ZhtEKvHWg0Giitaozhyq80hHlYqaDzlPAosX9c3q.bin', 0, NULL, '2025-12-13 01:59:19', '2025-12-13 03:30:30'),
(9, 'Guruguru Usagi', 'music/e6646RtbWVKtvDQe8SmyPqxIpaIcevJd5ElaNFBV.bin', 0, NULL, '2025-12-13 03:17:13', '2025-12-13 03:30:30'),
(10, 'Walkthrough', 'music/5tEIXw6JaatHxS5JADvEXY304u3gl7H74pxqj1VZ.bin', 0, NULL, '2025-12-13 03:21:51', '2025-12-13 03:30:30'),
(11, 'Future Bossa', 'music/U3GfIHdP6oRFl9Vr3heLHiiLPtnvGKZ55zM26Rdf.bin', 1, NULL, '2025-12-13 03:30:26', '2025-12-13 03:30:30');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint UNSIGNED NOT NULL,
  `shop_id` bigint UNSIGNED NOT NULL,
  `game_id` bigint UNSIGNED NOT NULL,
  `category_id` bigint UNSIGNED NOT NULL,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(12,2) NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `stock` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `shop_id`, `game_id`, `category_id`, `image_path`, `name`, `slug`, `price`, `description`, `stock`, `is_active`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 1, 1, NULL, '100 lunite', '100-lunite-vFY9e', 1000000.00, 'Proses Kilat 1-5 Menit.', 988, 1, '2025-12-12 05:24:07', '2025-12-14 22:43:13', '2025-12-14 22:43:13'),
(2, 1, 1, 1, NULL, '100 Lunite', '100-lunite-5OOi1', 1000000.00, 'Proses Kilat 1-5 Menit.', 958, 1, '2025-12-14 22:47:35', '2026-01-14 19:26:56', NULL),
(3, 1, 1, 1, NULL, '1000 Lunite', '1000-lunite-O8IX3', 100000.00, 'Asli Proses Kilat 1-5 Menit.', 999, 1, '2025-12-15 01:02:02', '2026-01-07 19:39:02', NULL),
(4, 1, 1, 2, 'product_images/NlSxIQ8ur09Dy1mPvTnhc6nXSXINV5dTzqXrkZca.jpg', 'Carlotta summer', 'carlotta-summer-0dIHj', 250000.00, 'Proses Kilat 1-5 Menit.', 999, 1, '2025-12-15 01:02:49', '2025-12-15 01:55:25', NULL),
(5, 2, 1, 1, NULL, '1000 Lunite', '1000-lunite-MafdR', 10000.00, 'Proses Kilat 1-5 Menit.', 998, 1, '2025-12-17 04:32:29', '2026-01-03 23:10:14', NULL),
(6, 1, 1, 1, NULL, '100 Lunite', '100-lunite-7VEnq', 1000.00, 'Proses Kilat 1-5 Menit.', 999, 1, '2025-12-19 23:34:53', '2025-12-19 23:35:37', '2025-12-19 23:35:37'),
(7, 1, 1, 1, NULL, '100 Lunite', '100-lunite-vFXge', 10000.00, 'Proses Kilat Amanah', 999, 1, '2025-12-19 23:38:40', '2025-12-19 23:46:42', NULL),
(8, 8, 1, 2, 'product_images/acIwTFMZUNjvQVKVHEjjplhSAzit7RlAE2gpnRZb.jpg', 'Skin Glider', '10000-lunite-4NUZ3', 11000.00, 'lProses Kilat 1-5 Menit.', 999, 1, '2026-01-06 18:11:58', '2026-01-06 18:14:48', NULL),
(9, 8, 2, 1, NULL, '1000 UC', '1000-uc-jF56A', 100000.00, 'Proses Kilat 1-5 Menit.', 998, 1, '2026-01-06 18:20:49', '2026-01-06 18:21:09', NULL),
(10, 1, 7, 1, NULL, '1000 Gcube', '1000-gcube-PHlX9', 10000.00, 'Proses Kilat 1-5 Menit.', 999, 1, '2026-01-06 18:44:22', '2026-01-06 18:44:22', NULL),
(11, 1, 8, 1, NULL, '1000 Carats', '1000-carats-rCfm9', 100000.00, 'Proses Kilat 1-5 Menit.', 975, 1, '2026-01-12 22:42:38', '2026-01-14 04:17:17', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `rank_reward_logs`
--

CREATE TABLE `rank_reward_logs` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `rank_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reward_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `claimed_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `rank_reward_logs`
--

INSERT INTO `rank_reward_logs` (`id`, `user_id`, `rank_name`, `reward_type`, `claimed_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'HonoredOne', 'first_time', '2025-12-22 21:56:08', '2025-12-22 21:56:08', '2025-12-22 21:56:08'),
(2, 4, 'Silver', 'first_time', '2025-12-22 23:44:21', '2025-12-22 23:44:21', '2025-12-22 23:44:21'),
(3, 1, 'Silver', 'first_time', '2025-12-23 01:32:56', '2025-12-23 01:32:56', '2025-12-23 01:32:56'),
(4, 1, 'Gold', 'first_time', '2025-12-23 01:33:14', '2025-12-23 01:33:14', '2025-12-23 01:33:14'),
(5, 1, 'Diamond', 'first_time', '2025-12-23 01:33:19', '2025-12-23 01:33:19', '2025-12-23 01:33:19'),
(6, 1, 'Master', 'first_time', '2025-12-23 01:33:23', '2025-12-23 01:33:23', '2025-12-23 01:33:23'),
(7, 1, 'Godlike', 'first_time', '2025-12-23 01:33:27', '2025-12-23 01:33:27', '2025-12-23 01:33:27'),
(8, 1, 'Bronze', 'first_time', '2025-12-23 04:57:08', '2025-12-23 04:57:08', '2025-12-23 04:57:08'),
(9, 4, 'Bronze', 'first_time', '2025-12-23 05:11:54', '2025-12-23 05:11:54', '2025-12-23 05:11:54'),
(12, 3, 'TrustedOne', 'first_time', '2025-12-23 05:59:38', '2025-12-23 05:59:38', '2025-12-23 05:59:38'),
(13, 3, 'Bronze', 'first_time', '2026-01-06 18:32:44', '2026-01-06 18:32:44', '2026-01-06 18:32:44'),
(14, 3, 'Silver', 'first_time', '2026-01-06 18:32:48', '2026-01-06 18:32:48', '2026-01-06 18:32:48'),
(15, 14, 'Bronze', 'first_time', '2026-01-07 18:28:24', '2026-01-07 18:28:24', '2026-01-07 18:28:24');

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `id` bigint UNSIGNED NOT NULL,
  `reporter_id` bigint UNSIGNED NOT NULL,
  `reported_user_id` bigint UNSIGNED DEFAULT NULL,
  `transaction_id` bigint UNSIGNED DEFAULT NULL,
  `reason` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `proof_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('open','investigating','resolved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `handled_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`id`, `reporter_id`, `reported_user_id`, `transaction_id`, `reason`, `description`, `proof_image`, `status`, `handled_by`, `created_at`, `updated_at`) VALUES
(25, 4, 1, 76, 'Barang tidak dikirim (Scam)', 'Laporan Transaksi', NULL, 'resolved', 3, '2026-01-14 04:27:58', '2026-01-14 04:28:20'),
(26, 4, 1, 77, 'Barang tidak dikirim (Scam)', 'Laporan Transaksi', NULL, 'resolved', 3, '2026-01-14 04:32:28', '2026-01-14 04:32:43'),
(27, 4, 1, 78, 'Barang tidak dikirim (Scam)', 'Laporan Transaksi', NULL, 'resolved', 1, '2026-01-14 04:36:33', '2026-01-14 04:36:56'),
(28, 3, 1, 80, 'Barang tidak dikirim (Scam)', 'Laporan Transaksi', NULL, 'resolved', 1, '2026-01-14 04:45:21', '2026-01-14 04:45:47'),
(29, 3, 1, 81, 'Barang tidak dikirim (Scam)', 'Laporan Transaksi', NULL, 'resolved', 1, '2026-01-14 04:46:56', '2026-01-14 04:47:28'),
(30, 3, 1, 82, 'Barang tidak dikirim (Scam)', 'Laporan Transaksi', 'report-proofs/uEbrPNtIzvjO9gxKsF3tZUxj72GchluIr5V3i0jB.png', 'resolved', 3, '2026-01-14 04:49:50', '2026-01-14 04:50:18'),
(31, 3, 1, 83, 'Penjual tidak merespon', 'Laporan Transaksi', NULL, 'resolved', 1, '2026-01-14 04:53:34', '2026-01-14 04:53:54'),
(32, 3, 1, 84, 'Barang tidak dikirim (Scam)', 'Laporan Transaksi', NULL, 'rejected', 3, '2026-01-14 04:58:33', '2026-01-14 04:58:50'),
(33, 3, 1, 84, 'Penjual tidak merespon', 'Laporan Transaksi', NULL, 'rejected', 3, '2026-01-14 05:05:11', '2026-01-14 05:05:59'),
(34, 3, 1, NULL, 'wwer', 'Laporan Profil Pengguna', 'report-proofs/8Nng5fuz2MalLGz76FAgjnjpCjisbEN5Rc824Wk1.png', 'rejected', 3, '2026-01-14 05:05:40', '2026-01-14 05:06:00'),
(35, 4, 1, 85, 'Barang tidak dikirim (Scam)', 'Laporan Transaksi', NULL, 'resolved', 1, '2026-01-14 19:21:19', '2026-01-14 19:25:02');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `transaction_id` bigint UNSIGNED NOT NULL,
  `rating` int NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci,
  `is_anonymous` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `product_id`, `transaction_id`, `rating`, `comment`, `is_anonymous`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 2, 5, 'Pengiriman Cepat ⚡, Seller Ramah 😊, Produk Sesuai 👍', 1, '2025-12-12 05:32:45', '2025-12-12 05:32:45'),
(2, 1, 1, 1, 2, NULL, 0, '2025-12-13 02:20:47', '2025-12-13 02:20:47'),
(3, 1, 2, 7, 5, 'Terpercaya 🛡️, Harga Murah 💸, Pengiriman Cepat ⚡', 1, '2025-12-17 03:06:09', '2025-12-17 03:06:09'),
(4, 1, 2, 6, 5, 'Pengiriman Cepat ⚡, Seller Ramah 😊', 0, '2025-12-17 03:08:43', '2025-12-17 03:08:43'),
(5, 1, 2, 5, 2, 'Pengiriman Cepat ⚡', 0, '2025-12-17 06:09:59', '2025-12-17 06:09:59'),
(6, 4, 2, 86, 5, 'Pengiriman Cepat ⚡, Seller Ramah 😊, Produk Sesuai 👍', 1, '2026-01-14 19:27:35', '2026-01-14 19:27:35');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('s5tnd5ratB98QOtng1DQL3usXTnCNmTI95qVKp3X', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiZ2NGa1RMUXA4akswWkJmV2lFOVlqRHJaa3RrQ0FlZUtiRUtxNkFVRyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi90YXgiO3M6NToicm91dGUiO3M6MTU6ImFkbWluLnRheC5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1768794251);

-- --------------------------------------------------------

--
-- Table structure for table `shops`
--

CREATE TABLE `shops` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name_last_changed_at` timestamp NULL DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_verified` tinyint(1) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `status` enum('active','pending','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `banned_until` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `shops`
--

INSERT INTO `shops` (`id`, `user_id`, `name`, `slug`, `name_last_changed_at`, `description`, `logo`, `is_verified`, `is_active`, `status`, `banned_until`, `created_at`, `updated_at`) VALUES
(1, 1, 'Yuna Store', 'yuna-store-102', '2025-12-17 00:46:17', 'Jualan', NULL, 0, 1, 'active', NULL, '2025-12-12 05:20:59', '2026-01-18 18:24:07'),
(2, 4, 'Tester Shop', 'tester-shop-962', NULL, NULL, NULL, 0, 1, 'active', NULL, '2025-12-17 04:31:14', '2025-12-17 04:31:27'),
(8, 13, 'Yusril Store', 'yusril-store-814', NULL, NULL, NULL, 0, 1, 'active', NULL, '2026-01-06 18:10:42', '2026-01-06 18:10:57');

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `id` bigint UNSIGNED NOT NULL,
  `buyer_tax_percent` decimal(5,2) NOT NULL DEFAULT '5.00',
  `seller_tax_percent` decimal(5,2) NOT NULL DEFAULT '2.00',
  `total_tax_collected` decimal(15,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `site_settings`
--

INSERT INTO `site_settings` (`id`, `buyer_tax_percent`, `seller_tax_percent`, `total_tax_collected`, `created_at`, `updated_at`) VALUES
(1, 0.50, 0.75, 438375.00, '2025-12-19 20:45:47', '2026-01-06 18:25:03');

-- --------------------------------------------------------

--
-- Table structure for table `site_settings_and_update_transactions`
--

CREATE TABLE `site_settings_and_update_transactions` (
  `id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` bigint UNSIGNED NOT NULL,
  `invoice_code` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `buyer_tax_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `seller_tax_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `quantity` int NOT NULL DEFAULT '1',
  `fee_admin` decimal(10,2) NOT NULL DEFAULT '0.00',
  `note_for_seller` text COLLATE utf8mb4_unicode_ci,
  `status` enum('pending','paid','processing','sent','done','cancelled','refunded') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `cancelled_by` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_coupon_id` bigint UNSIGNED DEFAULT NULL,
  `discount_amount` decimal(15,2) NOT NULL DEFAULT '0.00',
  `admin_fee` decimal(15,2) NOT NULL DEFAULT '0.00',
  `seller_income` decimal(15,2) NOT NULL DEFAULT '0.00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `invoice_code`, `user_id`, `product_id`, `amount`, `buyer_tax_amount`, `seller_tax_amount`, `quantity`, `fee_admin`, `note_for_seller`, `status`, `cancelled_by`, `created_at`, `updated_at`, `user_coupon_id`, `discount_amount`, `admin_fee`, `seller_income`) VALUES
(1, 'TRX-615191765542647', 1, 1, 1000000.00, 0.00, 0.00, 1, 0.00, 'ID: - (-)', 'done', NULL, '2025-12-12 05:30:47', '2025-12-13 01:45:49', NULL, 0.00, 0.00, 0.00),
(2, 'TRX-156171765542717', 1, 1, 10000000.00, 0.00, 0.00, 10, 0.00, 'ID: 123 (1313)', 'done', NULL, '2025-12-12 05:31:57', '2025-12-12 05:32:39', NULL, 0.00, 0.00, 0.00),
(3, 'TRX-614001765777699', 1, 2, 1000000.00, 0.00, 0.00, 1, 0.00, 'ID: 212445 (ASIA)', 'done', NULL, '2025-12-14 22:48:19', '2025-12-14 22:49:54', NULL, 0.00, 0.00, 0.00),
(4, 'TRX-152121765777898', 1, 2, 1000000.00, 0.00, 0.00, 1, 0.00, 'ID: 212445 (ASIA)', 'cancelled', 'buyer', '2025-12-14 22:51:38', '2025-12-14 22:51:54', NULL, 0.00, 0.00, 0.00),
(5, 'TRX-841191765778254', 1, 2, 1000000.00, 0.00, 0.00, 1, 0.00, 'ID: 212445 (ASIA)', 'done', NULL, '2025-12-14 22:57:34', '2025-12-14 23:34:06', NULL, 0.00, 0.00, 0.00),
(6, 'TRX-499741765782981', 1, 2, 1000000.00, 0.00, 0.00, 1, 0.00, 'ID: 1313 (13213)', 'done', NULL, '2025-12-15 00:16:21', '2025-12-15 00:17:38', NULL, 0.00, 0.00, 0.00),
(7, 'TRX-610811765783108', 1, 2, 1000000.00, 0.00, 0.00, 1, 0.00, 'ID: 212445 (ASIA)', 'done', NULL, '2025-12-15 00:18:28', '2025-12-15 00:19:38', NULL, 0.00, 0.00, 0.00),
(8, 'TRX-645271765788016', 1, 4, 250000.00, 0.00, 0.00, 1, 0.00, 'ID: - (-)', 'cancelled', 'buyer', '2025-12-15 01:40:16', '2025-12-15 01:55:25', NULL, 0.00, 0.00, 0.00),
(9, 'TRX-239891765788913', 1, 2, 1000000.00, 0.00, 0.00, 1, 0.00, 'ID: 212445 (ASIA)', 'cancelled', 'buyer', '2025-12-15 01:55:13', '2025-12-15 01:55:17', NULL, 0.00, 0.00, 0.00),
(10, 'TRX-672641765789621', 1, 3, 100000.00, 0.00, 0.00, 1, 0.00, 'ID: 212445 (ASIA)', 'cancelled', 'buyer', '2025-12-15 02:07:01', '2025-12-15 02:07:08', NULL, 0.00, 0.00, 0.00),
(11, 'TRX-776231765982980', 3, 2, 1000000.00, 0.00, 0.00, 1, 0.00, 'ID: 1212 (12313)', 'cancelled', 'buyer', '2025-12-17 07:49:40', '2025-12-17 07:56:27', NULL, 0.00, 0.00, 0.00),
(13, 'TRX-168021765983422', 3, 2, 1000000.00, 0.00, 0.00, 1, 0.00, 'ID: 32131 (4242)', 'done', NULL, '2025-12-17 07:57:02', '2025-12-17 07:57:43', NULL, 0.00, 0.00, 0.00),
(14, 'TRX-472471765983518', 3, 2, 1000000.00, 0.00, 0.00, 1, 0.00, 'ID: - (-)', 'cancelled', 'seller', '2025-12-17 07:58:38', '2025-12-17 07:59:45', NULL, 0.00, 0.00, 0.00),
(15, 'TRX-347081765984204', 3, 2, 1000000.00, 0.00, 0.00, 1, 0.00, 'ID: - (-)', 'cancelled', 'buyer', '2025-12-17 08:10:04', '2025-12-17 08:10:12', NULL, 0.00, 0.00, 0.00),
(16, 'TRX-981261765984699', 3, 2, 1000000.00, 0.00, 0.00, 1, 0.00, 'ID: 1231 (21313)', 'cancelled', 'seller', '2025-12-17 08:18:19', '2025-12-17 08:18:50', NULL, 0.00, 0.00, 0.00),
(17, 'TRX-180531765985060', 3, 2, 1000000.00, 0.00, 0.00, 1, 0.00, 'ID: 121 (`2`12) [Dibatalkan Pembeli]', 'cancelled', NULL, '2025-12-17 08:24:20', '2025-12-17 08:24:30', NULL, 0.00, 0.00, 0.00),
(18, 'TRX-366401765989094', 3, 2, 1000000.00, 0.00, 0.00, 1, 0.00, 'ID: 23424 (2424)', 'done', NULL, '2025-12-17 09:31:34', '2025-12-17 09:32:50', NULL, 0.00, 0.00, 0.00),
(19, 'TRX-876531766202493', 1, 2, 1050000.00, 0.00, 0.00, 1, 0.00, 'ID: 213123 (213213)', 'done', NULL, '2025-12-19 20:48:13', '2025-12-19 20:50:31', NULL, 0.00, 0.00, 0.00),
(20, 'TRX-325571766203080', 1, 2, 1050000.00, 0.00, 0.00, 1, 0.00, 'ID: 234 (24243)', 'cancelled', 'buyer', '2025-12-19 20:58:00', '2025-12-19 20:58:10', NULL, 0.00, 0.00, 0.00),
(21, 'TRX-343111766203238', 1, 2, 1050000.00, 0.00, 0.00, 1, 0.00, 'ID: 212445 (ASIA)', 'cancelled', 'buyer', '2025-12-19 21:00:38', '2025-12-19 21:10:10', NULL, 0.00, 0.00, 0.00),
(22, 'TRX-222131766203818', 1, 2, 1050000.00, 50000.00, 20000.00, 1, 0.00, 'ID: 212445 (ASIA)', 'done', NULL, '2025-12-19 21:10:18', '2025-12-19 21:12:11', NULL, 0.00, 0.00, 0.00),
(23, 'TRX-370411766204687', 1, 2, 1100000.00, 100000.00, 20000.00, 1, 0.00, 'ID: 1212 (3213)', 'done', NULL, '2025-12-19 21:24:47', '2025-12-19 21:25:15', NULL, 0.00, 0.00, 0.00),
(24, 'TRX-696481766205827', 1, 2, 1100000.00, 100000.00, 20000.00, 1, 0.00, 'ID: 123 (1313)', 'cancelled', 'buyer', '2025-12-19 21:43:48', '2025-12-19 21:43:56', NULL, 0.00, 0.00, 0.00),
(25, 'TRX-200761766205861', 1, 2, 1100000.00, 100000.00, 20000.00, 1, 0.00, 'ID: 3212 (132123)', 'cancelled', 'seller', '2025-12-19 21:44:21', '2025-12-19 21:44:44', NULL, 0.00, 0.00, 0.00),
(26, 'TRX-833821766205907', 1, 2, 1100000.00, 100000.00, 20000.00, 1, 0.00, 'ID: 1231 (3123)', 'cancelled', 'seller', '2025-12-19 21:45:07', '2025-12-19 21:45:27', NULL, 0.00, 0.00, 0.00),
(27, 'TRX-232131766206858', 1, 2, 1100000.00, 100000.00, 20000.00, 1, 0.00, 'ID: 23424 (24324)', 'done', NULL, '2025-12-19 22:00:58', '2025-12-19 22:02:01', NULL, 0.00, 0.00, 0.00),
(28, 'TRX-702061766209673', 1, 2, 1005000.00, 5000.00, 20000.00, 1, 0.00, 'ID: 212445 (ASIA)', 'cancelled', 'seller', '2025-12-19 22:47:53', '2025-12-19 22:48:32', NULL, 0.00, 0.00, 0.00),
(29, 'TRX-473981766209740', 1, 2, 1005000.00, 5000.00, 7500.00, 1, 0.00, 'ID: 212445 (ASIA)', 'cancelled', 'seller', '2025-12-19 22:49:00', '2025-12-19 22:49:12', NULL, 0.00, 0.00, 0.00),
(30, 'TRX-985111766209779', 1, 2, 1005000.00, 5000.00, 7500.00, 1, 0.00, 'ID: 212445 (ASIA)', 'cancelled', 'seller', '2025-12-19 22:49:39', '2025-12-19 22:49:50', NULL, 0.00, 0.00, 0.00),
(31, 'TRX-934831766465810', 1, 2, 1005000.00, 5000.00, 7500.00, 1, 0.00, 'ID: 123 (1313)', 'cancelled', 'buyer', '2025-12-22 21:56:50', '2025-12-22 21:57:15', NULL, 0.00, 0.00, 992500.00),
(32, 'TRX-541401766468252', 1, 2, 1005000.00, 5000.00, 7500.00, 1, 0.00, 'ID: 234 (323432)', 'cancelled', 'buyer', '2025-12-22 22:37:32', '2025-12-22 22:39:32', NULL, 0.00, 0.00, 992500.00),
(33, 'TRX-954271766468791', 1, 2, 1005000.00, 5000.00, 7500.00, 1, 0.00, 'ID: 123 (1321)', 'cancelled', 'seller', '2025-12-22 22:46:31', '2025-12-22 22:50:42', NULL, 0.00, 0.00, 992500.00),
(34, 'TRX-224131766469216', 1, 2, 0.00, 0.00, 7500.00, 1, 0.00, 'ID: 312 (3213)', 'cancelled', 'buyer', '2025-12-22 22:53:36', '2025-12-22 23:19:41', NULL, 0.00, 0.00, 992500.00),
(35, 'TRX-946801766470796', 1, 2, 1005000.00, 5000.00, 7500.00, 1, 0.00, 'ID: 123 (3132)', 'cancelled', 'buyer', '2025-12-22 23:19:56', '2025-12-22 23:23:56', NULL, 0.00, 0.00, 992500.00),
(36, 'TRX-113811766471050', 1, 2, 705000.00, 5000.00, 7500.00, 1, 0.00, 'ID: 76577 (324234)', 'cancelled', 'seller', '2025-12-22 23:24:10', '2025-12-22 23:25:24', 2, 300000.00, 0.00, 992500.00),
(37, 'TRX-201721766471176', 1, 2, 505000.00, 5000.00, 7500.00, 1, 0.00, 'ID: 2113 (13213)', 'cancelled', 'seller', '2025-12-22 23:26:16', '2025-12-22 23:26:46', 1, 500000.00, 0.00, 992500.00),
(38, 'TRX-643731766471608', 1, 2, 1000000.00, 0.00, 7500.00, 1, 0.00, 'ID: 21312 (321321)', 'cancelled', 'seller', '2025-12-22 23:33:28', '2025-12-22 23:34:10', 3, 0.00, 0.00, 992500.00),
(39, 'TRX-111681766472153', 4, 2, 10050000.00, 50000.00, 75000.00, 10, 0.00, 'ID: 2342 (4242)', 'done', NULL, '2025-12-22 23:42:33', '2025-12-22 23:43:20', NULL, 0.00, 0.00, 9925000.00),
(40, 'TRX-932231766472646', 4, 5, 9550.00, 50.00, 75.00, 1, 0.00, 'ID: 4234 (24) [Dibatalkan Pembeli]', 'cancelled', NULL, '2025-12-22 23:50:46', '2025-12-22 23:51:11', 4, 500.00, 0.00, 9925.00),
(41, 'TRX-667191766478915', 1, 2, 955000.00, 5000.00, 7500.00, 1, 0.00, 'ID: 13 (2131312) [Dibatalkan Pembeli]', 'cancelled', NULL, '2025-12-23 01:35:15', '2025-12-23 01:35:52', NULL, 50000.00, 0.00, 992500.00),
(42, 'TRX-167941766478992', 1, 2, 1000000.00, 0.00, 7500.00, 1, 0.00, 'ID: 234 (2424) [Dibatalkan Pembeli]', 'cancelled', NULL, '2025-12-23 01:36:32', '2025-12-23 01:37:08', NULL, 0.00, 0.00, 992500.00),
(43, 'TRX-594881766488500', 1, 2, 955000.00, 5000.00, 0.00, 1, 0.00, 'ID: 123 (123)', 'cancelled', 'seller', '2025-12-23 04:15:00', '2025-12-23 04:16:13', NULL, 50000.00, 0.00, 992500.00),
(44, 'TRX-564081766488843', 1, 2, 995000.00, 5000.00, 0.00, 1, 0.00, 'ID: 123 (132)', 'cancelled', 'seller', '2025-12-23 04:20:43', '2025-12-23 04:23:14', NULL, 10000.00, 0.00, 992500.00),
(45, 'TRX-823161766489024', 1, 2, 905000.00, 5000.00, 0.00, 1, 0.00, 'ID: 2131 (23213)', 'cancelled', 'seller', '2025-12-23 04:23:44', '2025-12-23 04:24:24', NULL, 100000.00, 0.00, 992500.00),
(46, 'TRX-225471766489142', 1, 2, 905000.00, 5000.00, 0.00, 1, 0.00, 'ID: 12331 (321312)', 'cancelled', 'seller', '2025-12-23 04:25:42', '2025-12-23 04:26:15', NULL, 100000.00, 0.00, 992500.00),
(47, 'TRX-503221766489622', 1, 2, 855000.00, 5000.00, 0.00, 1, 0.00, 'ID: 123 (12312)', 'cancelled', 'seller', '2025-12-23 04:33:42', '2025-12-23 04:39:39', NULL, 150000.00, 0.00, 992500.00),
(48, 'TRX-411971766490012', 1, 2, 1005000.00, 5000.00, 7500.00, 1, 0.00, 'ID: 13123 (12313)', 'cancelled', 'buyer', '2025-12-23 04:40:12', '2025-12-23 04:40:17', NULL, 0.00, 0.00, 992500.00),
(49, 'TRX-160271766490026', 1, 2, 1000000.00, 0.00, 0.00, 1, 0.00, 'ID: 212445 (ASIA) [Free Tax Voucher Applied]', 'done', NULL, '2025-12-23 04:40:26', '2025-12-23 04:41:52', 21, 0.00, 0.00, 992500.00),
(51, 'TRX-972551767279122', 1, 5, 10050.00, 50.00, 75.00, 1, 0.00, 'ID: 1213213 (312313)', 'cancelled', 'seller', '2026-01-01 07:52:02', '2026-01-01 07:53:26', NULL, 0.00, 0.00, 9925.00),
(52, 'TRX-908641767507014', 1, 5, 10050.00, 50.00, 75.00, 1, 0.00, 'ID: 212445 (ASIA)', 'done', NULL, '2026-01-03 23:10:14', '2026-01-03 23:11:45', NULL, 0.00, 0.00, 9925.00),
(53, 'TRX-647801767748869', 1, 9, 80500.00, 500.00, 750.00, 1, 0.00, 'ID: 123133 (123131)', 'done', NULL, '2026-01-06 18:21:09', '2026-01-06 18:23:34', 16, 20000.00, 0.00, 99250.00),
(54, 'TRX-807331767835762', 3, 2, 1005000.00, 5000.00, 7500.00, 1, 0.00, 'ID: 13 (312313)', 'cancelled', 'seller', '2026-01-07 18:29:22', '2026-01-07 18:30:24', NULL, 0.00, 0.00, 992500.00),
(55, 'TRX-324851767835793', 3, 2, 1005000.00, 5000.00, 7500.00, 1, 0.00, 'ID: 213 (13132)', 'cancelled', 'seller', '2026-01-07 18:29:53', '2026-01-07 18:30:17', NULL, 0.00, 0.00, 992500.00),
(56, 'TRX-929491767841038', 3, 2, 1005000.00, 5000.00, 7500.00, 1, 0.00, 'ID: 1233 (1231)', 'cancelled', 'seller', '2026-01-07 19:57:18', '2026-01-07 19:57:47', NULL, 0.00, 0.00, 992500.00),
(57, 'TRX-274331767923050', 3, 2, 995000.00, 5000.00, 0.00, 1, 0.00, 'ID: 32131 (321321)', 'cancelled', 'seller', '2026-01-08 18:44:10', '2026-01-08 18:45:12', NULL, 10000.00, 0.00, 992500.00),
(58, 'TRX-977371767923208', 3, 2, 1005000.00, 5000.00, 7500.00, 1, 0.00, 'ID: 2313 (132213)', 'done', NULL, '2026-01-08 18:46:48', '2026-01-08 18:48:26', NULL, 0.00, 0.00, 992500.00),
(59, 'TRX-968581768313515', 4, 2, 1005000.00, 5000.00, 7500.00, 1, 0.00, 'ID: 213 (1321)', 'done', NULL, '2026-01-13 07:11:55', '2026-01-13 07:12:25', NULL, 0.00, 0.00, 992500.00),
(60, 'TRX-779241768313951', 4, 2, 1005000.00, 5000.00, 7500.00, 1, 0.00, 'ID: 123 (123213)', 'done', NULL, '2026-01-13 07:19:11', '2026-01-13 07:19:49', NULL, 0.00, 0.00, 992500.00),
(61, 'TRX-720981768314549', 4, 11, 1005000.00, 5000.00, 7500.00, 10, 0.00, 'ID: 212445 (ASIA)', 'done', NULL, '2026-01-13 07:29:09', '2026-01-13 07:29:30', NULL, 0.00, 0.00, 992500.00),
(62, 'TRX-303281768314830', 4, 11, 100500.00, 500.00, 750.00, 1, 0.00, 'ID: 212445 (ASIA)', 'done', NULL, '2026-01-13 07:33:50', '2026-01-13 07:34:27', NULL, 0.00, 0.00, 99250.00),
(63, 'TRX-675321768315315', 4, 2, 995000.00, 5000.00, 7500.00, 1, 0.00, 'ID: 323 (232)', 'done', NULL, '2026-01-13 07:41:55', '2026-01-13 07:42:29', 69, 10000.00, 0.00, 992500.00),
(64, 'TRX-750031768316202', 4, 11, 100000.00, 0.00, 750.00, 1, 0.00, 'ID: 123 (21313)', 'done', NULL, '2026-01-13 07:56:43', '2026-01-13 07:57:12', 70, 0.00, 0.00, 99250.00),
(65, 'TRX-574891768316681', 4, 11, 1005000.00, 5000.00, 7500.00, 10, 0.00, 'ID: 1231 (313)', 'done', NULL, '2026-01-13 08:04:41', '2026-01-13 08:06:02', NULL, 0.00, 0.00, 992500.00),
(66, 'TRX-110901768316816', 4, 11, 1005000.00, 5000.00, 7500.00, 10, 0.00, 'ID: 2qwe (qweqe)', 'cancelled', 'seller', '2026-01-13 08:06:56', '2026-01-13 08:07:16', NULL, 0.00, 0.00, 992500.00),
(67, 'TRX-185141768386698', 4, 11, 100500.00, 500.00, 750.00, 1, 0.00, 'ID: 3213 (2131)', 'done', NULL, '2026-01-14 03:31:38', '2026-01-14 03:32:03', NULL, 0.00, 0.00, 99250.00),
(68, 'TRX-183221768387555', 4, 2, 1005000.00, 5000.00, 7500.00, 1, 0.00, 'ID: 11 (313) [Dibatalkan Pembeli]', 'cancelled', NULL, '2026-01-14 03:45:55', '2026-01-14 03:47:27', NULL, 0.00, 0.00, 992500.00),
(69, 'TRX-768911768387659', 4, 2, 1005000.00, 5000.00, 7500.00, 1, 0.00, 'ID: 3123 (123) [Dibatalkan Pembeli]', 'cancelled', NULL, '2026-01-14 03:47:39', '2026-01-14 03:47:51', NULL, 0.00, 0.00, 992500.00),
(70, 'TRX-866671768387679', 4, 2, 1005000.00, 5000.00, 7500.00, 1, 0.00, 'ID: 31231 (313) | REFUNDED BY ADMIN (SCAM CASE)', 'refunded', 'admin', '2026-01-14 03:47:59', '2026-01-14 03:56:49', NULL, 0.00, 0.00, 992500.00),
(71, 'TRX-666631768388242', 4, 2, 1005000.00, 5000.00, 7500.00, 1, 0.00, 'ID: 123 (13123) | REFUNDED BY ADMIN (SCAM CASE)', 'refunded', 'admin', '2026-01-14 03:57:22', '2026-01-14 03:58:08', NULL, 0.00, 0.00, 992500.00),
(72, 'TRX-744981768388322', 4, 2, 1005000.00, 5000.00, 7500.00, 1, 0.00, 'ID: 123123 (12313) | REFUNDED BY ADMIN (SCAM CASE)', 'refunded', 'admin', '2026-01-14 03:58:42', '2026-01-14 03:59:37', NULL, 0.00, 0.00, 992500.00),
(73, 'TRX-355481768389352', 4, 2, 1005000.00, 5000.00, 7500.00, 1, 0.00, 'ID: 21321 (33231) | DIBATALKAN ADMIN (SCAM/REFUND)', 'refunded', 'admin', '2026-01-14 04:15:52', '2026-01-14 04:16:51', NULL, 0.00, 0.00, 992500.00),
(74, 'TRX-211661768389437', 4, 11, 100500.00, 500.00, 750.00, 1, 0.00, 'ID: 321312 (313) | DIBATALKAN ADMIN (SCAM/REFUND)', 'refunded', 'admin', '2026-01-14 04:17:17', '2026-01-14 04:22:09', NULL, 0.00, 0.00, 99250.00),
(75, 'TRX-214111768389758', 4, 2, 1005000.00, 5000.00, 7500.00, 1, 0.00, 'ID: 3312 (3131) | DIBATALKAN ADMIN (SCAM/REFUND)', 'refunded', 'admin', '2026-01-14 04:22:38', '2026-01-14 04:23:32', NULL, 0.00, 0.00, 992500.00),
(76, 'TRX-894131768390009', 4, 2, 1005000.00, 5000.00, 7500.00, 1, 0.00, 'ID: 31313 (1313) | DIBATALKAN ADMIN (SCAM/REFUND)', 'refunded', 'admin', '2026-01-14 04:26:49', '2026-01-14 04:28:20', NULL, 0.00, 0.00, 992500.00),
(77, 'TRX-800771768390301', 4, 2, 1005000.00, 5000.00, 7500.00, 1, 0.00, 'ID: 3432343 (2424) | DIBATALKAN ADMIN (SCAM/REFUND)', 'refunded', 'admin', '2026-01-14 04:31:41', '2026-01-14 04:32:43', NULL, 0.00, 0.00, 992500.00),
(78, 'TRX-134761768390561', 4, 2, 1005000.00, 5000.00, 7500.00, 1, 0.00, 'ID: 1313 (1313) | REFUNDED BY ADMIN (TAX RETAINED)', 'refunded', 'admin', '2026-01-14 04:36:01', '2026-01-14 04:36:56', NULL, 0.00, 0.00, 992500.00),
(79, 'TRX-277531768391047', 4, 2, 1005000.00, 5000.00, 7500.00, 1, 0.00, 'ID: 313213 (21313)', 'cancelled', 'buyer', '2026-01-14 04:44:07', '2026-01-14 04:44:23', NULL, 0.00, 0.00, 992500.00),
(80, 'TRX-787031768391082', 3, 2, 705000.00, 5000.00, 7500.00, 1, 0.00, 'ID: 21313 (123213) | REFUNDED BY ADMIN (TAX RETAINED)', 'refunded', 'admin', '2026-01-14 04:44:42', '2026-01-14 04:45:47', 38, 300000.00, 0.00, 992500.00),
(81, 'TRX-331811768391177', 3, 2, 705000.00, 5000.00, 7500.00, 1, 0.00, 'ID: 2342 (43242) | REFUNDED BY ADMIN (TAX RETAINED)', 'refunded', 'admin', '2026-01-14 04:46:17', '2026-01-14 04:47:28', 36, 300000.00, 0.00, 992500.00),
(82, 'TRX-407211768391319', 3, 2, 1005000.00, 5000.00, 7500.00, 1, 0.00, 'ID: 23r2r (2r2) | REFUNDED BY ADMIN (TAX RETAINED)', 'refunded', 'admin', '2026-01-14 04:48:39', '2026-01-14 04:50:18', NULL, 0.00, 0.00, 992500.00),
(83, 'TRX-429281768391603', 3, 2, 1005000.00, 5000.00, 7500.00, 1, 0.00, 'ID: 123 (1313) | FULL REFUND BY ADMIN', 'refunded', 'admin', '2026-01-14 04:53:23', '2026-01-14 04:53:54', NULL, 0.00, 0.00, 992500.00),
(84, 'TRX-923601768391879', 3, 2, 1005000.00, 5000.00, 7500.00, 1, 0.00, 'ID: 2313 (2313)', 'done', NULL, '2026-01-14 04:57:59', '2026-01-14 04:58:25', NULL, 0.00, 0.00, 992500.00),
(85, 'TRX-319091768443632', 4, 2, 1005000.00, 5000.00, 7500.00, 1, 0.00, 'ID: 12331231 (132123) | FULL REFUND BY ADMIN', 'refunded', 'admin', '2026-01-14 19:20:32', '2026-01-14 19:25:02', NULL, 0.00, 0.00, 992500.00),
(86, 'TRX-289191768444016', 4, 2, 1005000.00, 5000.00, 7500.00, 1, 0.00, 'ID: 3123 (13213)', 'done', NULL, '2026-01-14 19:26:56', '2026-01-14 19:27:13', NULL, 0.00, 0.00, 992500.00);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','member','moderator') COLLATE utf8mb4_unicode_ci DEFAULT 'member',
  `balance` decimal(15,2) NOT NULL DEFAULT '0.00',
  `level` int NOT NULL DEFAULT '1',
  `xp` int NOT NULL DEFAULT '0',
  `dana_balance` decimal(15,2) NOT NULL DEFAULT '0.00',
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `username_last_changed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `last_daily_claim` timestamp NULL DEFAULT NULL,
  `profile_frame_gif` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `avatar`, `bio`, `email_verified_at`, `password`, `role`, `balance`, `level`, `xp`, `dana_balance`, `phone`, `username_last_changed_at`, `remember_token`, `created_at`, `updated_at`, `last_daily_claim`, `profile_frame_gif`) VALUES
(1, 'Yuna Admin', 'admin@yunapay.com', 'avatars/01mA8Yix9bwijVg7ltQ9Zt5Lbr909pGnhlvkUuuo.gif', 'Haloooooo', NULL, '$2y$12$wLOh4psvff2xCmeONBGRp.K75xDDbh.2zb1GmplLMhVO6pmS41mcu', 'admin', 36535250.00, 37, 380, 32751950.00, NULL, '2025-12-16 23:06:58', NULL, '2025-12-12 05:19:38', '2026-01-14 19:27:13', '2026-01-14 19:19:31', NULL),
(3, 'ArleonSlebew', 'arleon@yuna.com', 'avatars/DHczsje9DdrtPGRM1DV6mwvXVopaKD2yX5OSGT7m.gif', NULL, NULL, '$2y$12$xXQieW2ebBq6Vp5eEqp7he3yYN7hr/i2ZiUTnyMmF7FDikt7abFha', 'moderator', 0.00, 10, 900, 8095000.00, NULL, '2025-12-17 09:46:39', NULL, '2025-12-17 02:48:34', '2026-01-14 04:58:25', '2026-01-13 08:08:46', NULL),
(4, 'testeryuna', 'tester@yuna.com', 'avatars/c0gVoPgp8vq8tNe1kaTbaIK6bvwRIY2lRxpdW5Yf.gif', NULL, NULL, '$2y$12$szhiq.efnHUFOzWPBHq2WOKAvgAAgmPR2LF/IZNG7YT9yatkMr8Z2', 'member', 9925.00, 21, 400, 33624000.00, NULL, '2025-12-17 04:35:01', NULL, '2025-12-17 04:30:31', '2026-01-14 19:27:13', '2026-01-13 07:47:08', NULL),
(12, 'YunaTester2', 'tester2@gmail.com', NULL, NULL, NULL, '$2y$12$SntintDYy.gaBD5TH/7V3uGFgP9jcAcELslKCTLLJQUup.MNniDuG', 'member', 0.00, 1, 0, 0.00, NULL, NULL, NULL, '2026-01-06 18:09:14', '2026-01-06 18:09:14', NULL, NULL),
(13, 'Yusril', 'yusril@yuna.com', NULL, NULL, NULL, '$2y$12$tzh8VOu2SMdluparzyAEDupcyUez2z0kFq2kvW51QIEmygcvLP9ly', 'member', 69250.00, 1, 80, 10000.00, NULL, NULL, NULL, '2026-01-06 18:10:23', '2026-01-06 18:23:52', NULL, NULL),
(14, 'Yusril2', 'yusril2@yuna.com', NULL, NULL, NULL, '$2y$12$BS2DX21ghs01/MzCc0IhFu8EsSGsMaOEl4wCKIVrRNqkC5.Av6oD2', 'member', 0.00, 1, 0, 0.00, NULL, NULL, NULL, '2026-01-06 18:26:51', '2026-01-06 18:26:51', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_coupons`
--

CREATE TABLE `user_coupons` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` int NOT NULL,
  `duration_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `status` enum('active','used','expired') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_coupons`
--

INSERT INTO `user_coupons` (`id`, `user_id`, `name`, `type`, `value`, `duration_type`, `expires_at`, `status`, `created_at`, `updated_at`) VALUES
(4, 4, 'Silver Welcome', 'discount_percent', 5, 'limited', '2025-12-29 23:44:21', 'used', '2025-12-22 23:44:21', '2025-12-22 23:51:01'),
(5, 4, 'Silver Welcome', 'discount_percent', 5, 'limited', '2025-12-29 23:44:21', 'expired', '2025-12-22 23:44:21', '2026-01-01 07:07:12'),
(6, 4, 'Silver Daily', 'discount_percent', 5, 'limited', '2025-12-23 00:44:25', 'expired', '2025-12-22 23:44:25', '2025-12-23 00:54:40'),
(12, 1, 'Diamond Perm', 'discount_percent', 15, 'permanent', NULL, 'active', '2025-12-23 01:33:19', '2025-12-23 01:33:19'),
(13, 1, 'Diamond Perm', 'discount_percent', 15, 'permanent', NULL, 'active', '2025-12-23 01:33:19', '2025-12-23 04:39:39'),
(15, 1, 'Master Perm', 'discount_percent', 20, 'permanent', NULL, 'active', '2025-12-23 01:33:23', '2025-12-23 01:33:23'),
(17, 1, 'Master Tax Free', 'free_tax', 100, 'permanent', NULL, 'active', '2025-12-23 01:33:23', '2026-01-08 18:45:12'),
(18, 1, 'Godlike Perm', 'discount_percent', 25, 'permanent', NULL, 'active', '2025-12-23 01:33:27', '2025-12-23 01:33:27'),
(19, 1, 'Godlike Perm', 'discount_percent', 25, 'permanent', NULL, 'active', '2025-12-23 01:33:27', '2025-12-23 01:33:27'),
(20, 1, 'Godlike Perm', 'discount_percent', 25, 'permanent', NULL, 'active', '2025-12-23 01:33:27', '2025-12-23 01:33:27'),
(22, 4, 'Tahun Baru', 'discount_percent', 10, 'limited', '2025-12-30 03:57:02', 'expired', '2025-12-23 03:57:02', '2026-01-01 07:07:12'),
(25, 4, 'Spesial Khusus Orang Baru', 'discount_percent', 1, 'limited', '2025-12-30 04:28:55', 'expired', '2025-12-23 04:28:55', '2026-01-01 07:07:12'),
(26, 3, 'Tahun Baru', 'discount_percent', 10, 'limited', '2025-12-30 04:43:50', 'expired', '2025-12-23 04:43:50', '2026-01-06 17:37:51'),
(27, 3, 'Spesial Khusus Orang Baru', 'discount_percent', 1, 'limited', '2025-12-30 04:43:56', 'expired', '2025-12-23 04:43:56', '2026-01-06 17:37:51'),
(29, 4, 'Tahun Baru 2026', 'discount_percent', 1, 'limited', '2026-01-06 05:11:39', 'expired', '2025-12-23 05:11:39', '2026-01-13 05:16:09'),
(34, 3, 'Legendary Daily', 'discount_percent', 30, 'limited', '2025-12-23 10:59:10', 'expired', '2025-12-23 05:59:10', '2026-01-06 17:37:51'),
(35, 3, 'Legendary Free Tax', 'free_tax', 100, 'limited', '2025-12-23 10:59:10', 'expired', '2025-12-23 05:59:10', '2026-01-06 17:37:51'),
(36, 3, 'Trusted Perm', 'discount_percent', 30, 'permanent', NULL, 'active', '2025-12-23 05:59:38', '2026-01-14 04:47:28'),
(37, 3, 'Trusted Perm', 'discount_percent', 30, 'permanent', NULL, 'active', '2025-12-23 05:59:38', '2025-12-23 05:59:38'),
(38, 3, 'Trusted Perm', 'discount_percent', 30, 'permanent', NULL, 'active', '2025-12-23 05:59:38', '2026-01-14 04:45:47'),
(39, 3, 'Tahun Baru 2026', 'discount_percent', 1, 'limited', '2026-01-06 06:00:11', 'expired', '2025-12-23 06:00:11', '2026-01-06 17:37:51'),
(42, 4, 'Silver Daily', 'discount_percent', 5, 'limited', '2026-01-01 08:07:19', 'expired', '2026-01-01 07:07:19', '2026-01-03 22:12:36'),
(48, 3, 'Kupon New Year', 'free_tax', 100, 'limited', '2026-01-07 17:37:51', 'expired', '2026-01-06 17:37:51', '2026-01-07 18:55:37'),
(49, 3, 'New Year', 'discount_percent', 1, 'limited', '2026-01-13 18:30:31', 'expired', '2026-01-06 18:30:31', '2026-01-14 04:46:02'),
(50, 13, 'New Year', 'discount_percent', 1, 'limited', '2026-01-13 18:32:06', 'active', '2026-01-06 18:32:06', '2026-01-06 18:32:06'),
(51, 3, 'Legendary Daily', 'discount_percent', 30, 'limited', '2026-01-06 23:32:29', 'expired', '2026-01-06 18:32:29', '2026-01-07 18:55:37'),
(52, 3, 'Legendary Free Tax', 'free_tax', 100, 'limited', '2026-01-06 23:32:29', 'expired', '2026-01-06 18:32:29', '2026-01-07 18:55:37'),
(53, 3, 'Bronze Starter', 'discount_percent', 5, 'limited', '2026-01-13 18:32:44', 'expired', '2026-01-06 18:32:44', '2026-01-14 04:46:02'),
(54, 3, 'Bronze Starter', 'discount_percent', 5, 'limited', '2026-01-13 18:32:44', 'expired', '2026-01-06 18:32:44', '2026-01-14 04:46:02'),
(55, 3, 'Silver Welcome', 'discount_percent', 5, 'limited', '2026-01-13 18:32:48', 'expired', '2026-01-06 18:32:48', '2026-01-14 04:46:02'),
(56, 3, 'Silver Welcome', 'discount_percent', 5, 'limited', '2026-01-13 18:32:48', 'expired', '2026-01-06 18:32:48', '2026-01-14 04:46:02'),
(57, 1, 'New Year', 'discount_percent', 1, 'limited', '2026-01-14 17:31:40', 'expired', '2026-01-07 17:31:40', '2026-01-18 18:24:14'),
(58, 14, 'Bronze Starter', 'discount_percent', 5, 'limited', '2026-01-14 18:28:24', 'active', '2026-01-07 18:28:24', '2026-01-07 18:28:24'),
(59, 14, 'Bronze Starter', 'discount_percent', 5, 'limited', '2026-01-14 18:28:24', 'active', '2026-01-07 18:28:24', '2026-01-07 18:28:24'),
(60, 3, 'Legendary Daily', 'discount_percent', 30, 'limited', '2026-01-07 23:33:44', 'expired', '2026-01-07 18:33:44', '2026-01-08 18:45:59'),
(61, 3, 'Legendary Free Tax', 'free_tax', 100, 'limited', '2026-01-07 23:33:44', 'expired', '2026-01-07 18:33:44', '2026-01-08 18:45:59'),
(64, 14, 'New Year', 'discount_percent', 1, 'limited', '2026-01-14 19:49:53', 'active', '2026-01-07 19:49:53', '2026-01-07 19:49:53'),
(65, 1, 'Legendary Daily', 'discount_percent', 30, 'limited', '2026-01-08 23:45:30', 'expired', '2026-01-08 18:45:30', '2026-01-12 22:31:34'),
(66, 1, 'Legendary Free Tax', 'free_tax', 100, 'limited', '2026-01-08 23:45:30', 'expired', '2026-01-08 18:45:30', '2026-01-12 22:31:34'),
(67, 3, 'Legendary Daily', 'discount_percent', 30, 'limited', '2026-01-08 23:45:56', 'expired', '2026-01-08 18:45:56', '2026-01-14 04:46:02'),
(68, 3, 'Legendary Free Tax', 'free_tax', 100, 'limited', '2026-01-08 23:45:56', 'expired', '2026-01-08 18:45:56', '2026-01-14 04:46:02'),
(69, 4, 'New Year', 'discount_percent', 1, 'limited', '2026-01-20 05:16:08', 'used', '2026-01-13 05:16:08', '2026-01-13 07:42:08'),
(70, 4, 'Kupon New Year', 'free_tax', 100, 'limited', '2026-01-14 05:16:12', 'used', '2026-01-13 05:16:12', '2026-01-13 07:56:51'),
(71, 4, 'Silver Daily', 'discount_percent', 5, 'limited', '2026-01-13 08:47:08', 'expired', '2026-01-13 07:47:08', '2026-01-14 04:23:07'),
(72, 1, 'Legendary Daily', 'discount_percent', 30, 'limited', '2026-01-13 13:08:27', 'expired', '2026-01-13 08:08:27', '2026-01-13 22:07:39'),
(73, 1, 'Legendary Free Tax', 'free_tax', 100, 'limited', '2026-01-13 13:08:27', 'expired', '2026-01-13 08:08:27', '2026-01-13 22:07:39'),
(74, 3, 'Legendary Daily', 'discount_percent', 30, 'limited', '2026-01-13 13:08:46', 'expired', '2026-01-13 08:08:46', '2026-01-14 04:46:02'),
(75, 3, 'Legendary Free Tax', 'free_tax', 100, 'limited', '2026-01-13 13:08:46', 'expired', '2026-01-13 08:08:46', '2026-01-14 04:46:02'),
(76, 1, 'Legendary Daily', 'discount_percent', 30, 'limited', '2026-01-15 00:19:31', 'expired', '2026-01-14 19:19:31', '2026-01-18 18:24:14'),
(77, 1, 'Legendary Free Tax', 'free_tax', 100, 'limited', '2026-01-15 00:19:31', 'expired', '2026-01-14 19:19:31', '2026-01-18 18:24:14');

-- --------------------------------------------------------

--
-- Table structure for table `wishlists`
--

CREATE TABLE `wishlists` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `product_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `withdrawals`
--

CREATE TABLE `withdrawals` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `bank_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `account_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `account_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `admin_note` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `withdrawals`
--

INSERT INTO `withdrawals` (`id`, `user_id`, `amount`, `bank_name`, `account_number`, `account_name`, `status`, `admin_note`, `created_at`, `updated_at`) VALUES
(1, 1, 1000000.00, 'DANA_VIRTUAL', '-', 'Admin Yuna', 'approved', 'Pencairan Instan ke Saldo DANA', '2025-12-12 05:34:12', '2025-12-12 05:34:12'),
(2, 1, 1000000.00, 'DANA_VIRTUAL', '-', 'Yuna Admin', 'approved', 'Pencairan Instan ke Saldo DANA', '2026-01-04 18:10:06', '2026-01-04 18:10:06'),
(3, 1, 1000000.00, 'DANA_VIRTUAL', '-', 'Yuna Admin', 'approved', 'Pencairan Instan ke Saldo DANA', '2026-01-04 18:10:15', '2026-01-04 18:10:15'),
(4, 1, 1000000.00, 'DANA_VIRTUAL', '-', 'Yuna Admin', 'approved', 'Pencairan Instan ke Saldo DANA', '2026-01-06 17:35:25', '2026-01-06 17:35:25'),
(5, 13, 10000.00, 'DANA_VIRTUAL', '-', 'Yusril', 'approved', 'Pencairan Instan ke Saldo DANA', '2026-01-06 18:23:52', '2026-01-06 18:23:52');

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
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `carts_user_id_foreign` (`user_id`),
  ADD KEY `carts_product_id_foreign` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indexes for table `conversations`
--
ALTER TABLE `conversations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `conversations_user_one_id_user_two_id_unique` (`user_one_id`,`user_two_id`),
  ADD KEY `conversations_user_two_id_foreign` (`user_two_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `games`
--
ALTER TABLE `games`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `games_slug_unique` (`slug`);

--
-- Indexes for table `images`
--
ALTER TABLE `images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `images_product_id_foreign` (`product_id`);

--
-- Indexes for table `inbox_messages`
--
ALTER TABLE `inbox_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `inbox_messages_user_id_foreign` (`user_id`),
  ADD KEY `inbox_messages_sender_id_foreign` (`sender_id`);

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
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `messages_conversation_id_foreign` (`conversation_id`),
  ADD KEY `messages_sender_id_foreign` (`sender_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `music_tracks`
--
ALTER TABLE `music_tracks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `products_shop_id_foreign` (`shop_id`),
  ADD KEY `products_game_id_foreign` (`game_id`),
  ADD KEY `products_category_id_foreign` (`category_id`);

--
-- Indexes for table `rank_reward_logs`
--
ALTER TABLE `rank_reward_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `rank_reward_logs_user_id_foreign` (`user_id`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reports_reporter_id_foreign` (`reporter_id`),
  ADD KEY `reports_transaction_id_foreign` (`transaction_id`),
  ADD KEY `reports_handled_by_foreign` (`handled_by`),
  ADD KEY `reports_reported_user_id_foreign` (`reported_user_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reviews_user_id_foreign` (`user_id`),
  ADD KEY `reviews_product_id_foreign` (`product_id`),
  ADD KEY `reviews_transaction_id_foreign` (`transaction_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `shops`
--
ALTER TABLE `shops`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `shops_slug_unique` (`slug`),
  ADD KEY `shops_user_id_foreign` (`user_id`);

--
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `site_settings_and_update_transactions`
--
ALTER TABLE `site_settings_and_update_transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `transactions_invoice_code_unique` (`invoice_code`),
  ADD KEY `transactions_user_id_foreign` (`user_id`),
  ADD KEY `transactions_product_id_foreign` (`product_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `user_coupons`
--
ALTER TABLE `user_coupons`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_coupons_user_id_foreign` (`user_id`);

--
-- Indexes for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD PRIMARY KEY (`id`),
  ADD KEY `wishlists_user_id_foreign` (`user_id`),
  ADD KEY `wishlists_product_id_foreign` (`product_id`);

--
-- Indexes for table `withdrawals`
--
ALTER TABLE `withdrawals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `withdrawals_user_id_foreign` (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `conversations`
--
ALTER TABLE `conversations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `games`
--
ALTER TABLE `games`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `images`
--
ALTER TABLE `images`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inbox_messages`
--
ALTER TABLE `inbox_messages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=193;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=141;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `music_tracks`
--
ALTER TABLE `music_tracks`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `rank_reward_logs`
--
ALTER TABLE `rank_reward_logs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `shops`
--
ALTER TABLE `shops`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `site_settings_and_update_transactions`
--
ALTER TABLE `site_settings_and_update_transactions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=87;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `user_coupons`
--
ALTER TABLE `user_coupons`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=78;

--
-- AUTO_INCREMENT for table `wishlists`
--
ALTER TABLE `wishlists`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `withdrawals`
--
ALTER TABLE `withdrawals`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `conversations`
--
ALTER TABLE `conversations`
  ADD CONSTRAINT `conversations_user_one_id_foreign` FOREIGN KEY (`user_one_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `conversations_user_two_id_foreign` FOREIGN KEY (`user_two_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `images`
--
ALTER TABLE `images`
  ADD CONSTRAINT `images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `inbox_messages`
--
ALTER TABLE `inbox_messages`
  ADD CONSTRAINT `inbox_messages_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `inbox_messages_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_conversation_id_foreign` FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `products_game_id_foreign` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `products_shop_id_foreign` FOREIGN KEY (`shop_id`) REFERENCES `shops` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `rank_reward_logs`
--
ALTER TABLE `rank_reward_logs`
  ADD CONSTRAINT `rank_reward_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `reports_handled_by_foreign` FOREIGN KEY (`handled_by`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `reports_reported_user_id_foreign` FOREIGN KEY (`reported_user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reports_reporter_id_foreign` FOREIGN KEY (`reporter_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reports_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_transaction_id_foreign` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `shops`
--
ALTER TABLE `shops`
  ADD CONSTRAINT `shops_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `transactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_coupons`
--
ALTER TABLE `user_coupons`
  ADD CONSTRAINT `user_coupons_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD CONSTRAINT `wishlists_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wishlists_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `withdrawals`
--
ALTER TABLE `withdrawals`
  ADD CONSTRAINT `withdrawals_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
