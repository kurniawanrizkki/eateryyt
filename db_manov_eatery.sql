-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Nov 04, 2025 at 04:27 AM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_manov_eatery`
--

-- --------------------------------------------------------

--
-- Table structure for table `donations`
--

CREATE TABLE `donations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `judul` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama_konsumsi` enum('Nasi + Ayam/Ikan/Tempe (Lauk lainnya)','Mie goreng,gorengan','','') COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi_konsumsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah_konsumsi` int(11) NOT NULL,
  `gambar_konsumsi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `terverifikasi_waktu` datetime DEFAULT NULL,
  `lokasi` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `donations`
--

INSERT INTO `donations` (`id`, `user_id`, `judul`, `nama_konsumsi`, `deskripsi_konsumsi`, `jumlah_konsumsi`, `gambar_konsumsi`, `status`, `terverifikasi_waktu`, `lokasi`, `created_at`, `updated_at`) VALUES
(22, 2, 'Mas Haidar Berbagi Makanan', 'Nasi + Ayam/Ikan/Tempe (Lauk lainnya)', 'Nasi dengan ayam dan bihun', 49, 'gambar_konsumsi_9ee600fa70aea70ab3b6d4a3bfb0b1d9.jpg', 'Terverifikasi', '2025-10-26 11:55:33', 'GEDUNG A19 GKB UM', '2025-10-26 04:55:14', '2025-10-26 04:59:04'),
(27, 2, 'Haidar berbagi 2', 'Nasi + Ayam/Ikan/Tempe (Lauk lainnya)', 'sd', 54, 'gambar_konsumsi_a3839efe3f22beea857e706bae1c286c.jpg', 'Terverifikasi', '2025-10-28 19:18:57', 'Jalan cakrawala depan gracak', '2025-10-28 12:18:12', '2025-10-28 12:19:37'),
(28, 2, 'Majelis Firdaus Berbagi', 'Nasi + Ayam/Ikan/Tempe (Lauk lainnya)', 'Komponen utama terlihat sebagai berikut:\r\n\r\nNasi Putih: Berada di tengah, dibungkus rapat dengan kertas atau plastik putih, berbentuk bulat.\r\n\r\nLauk Utama (Daging): Di sisi kiri bawah, terlihat sepotong lauk daging berwarna cokelat gelap, kemungkinan adalah daging rendang atau lauk sejenis yang dimasak dengan bumbu kental. Disajikan di atas selembar daun selada hijau.\r\n\r\nTelur: Di sisi kanan tengah, terdapat satu butir telur yang dimasak balado atau sejenisnya dengan bumbu berwarna oranye kemerahan yang pekat.\r\n\r\nKomponen pelengkap dan sayuran:\r\n\r\nSambal: Di sisi kiri tengah, terdapat sedikit sambal berwarna merah cerah.\r\n\r\nBihun Goreng/Kering Kentang: Di kiri atas, ada tumpukan lauk irisan halus dan kering berwarna cokelat muda, kemungkinan adalah bihun goreng atau kering kentang/tempe yang renyah.\r\n\r\nAcar: Di kanan atas, ada porsi acar yang terdiri dari irisan timun dan wortel dengan kuah kuning.\r\n\r\nSayur Tumis: Di kanan bawah, terdapat tumisan sayuran yang berisi potongan wortel dan buncis dengan sedikit irisan cabai merah.', 49, 'gambar_konsumsi_5cf3f8bee099eeb585f2b9479d387b35.webp', 'Terverifikasi', '2025-10-28 19:57:24', 'Masjid UM', '2025-10-28 12:56:39', '2025-10-28 12:58:09');

-- --------------------------------------------------------

--
-- Table structure for table `donation_reasons`
--

CREATE TABLE `donation_reasons` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `donation_id` bigint(20) UNSIGNED NOT NULL,
  `reason` enum('hanya ingin berbagi/personal','sponsor/iklan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `reason_description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sponsor_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sponsor_description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `donation_reasons`
--

INSERT INTO `donation_reasons` (`id`, `donation_id`, `reason`, `reason_description`, `sponsor_name`, `sponsor_description`, `created_at`, `updated_at`) VALUES
(5, 22, 'hanya ingin berbagi/personal', 'mau berbagi saja', NULL, NULL, '2025-10-26 04:55:14', '2025-10-26 04:55:14'),
(6, 23, 'hanya ingin berbagi/personal', 'kelebihan duit mau bagi bagi', NULL, NULL, '2025-10-26 05:51:39', '2025-10-26 05:51:39'),
(7, 24, 'hanya ingin berbagi/personal', 'sdadasd', NULL, NULL, '2025-10-28 11:31:35', '2025-10-28 11:31:35'),
(8, 25, 'hanya ingin berbagi/personal', 'sdadasd', NULL, NULL, '2025-10-28 11:31:35', '2025-10-28 11:31:35'),
(9, 26, 'hanya ingin berbagi/personal', 'sdadasd', NULL, NULL, '2025-10-28 11:31:37', '2025-10-28 11:31:37'),
(10, 27, 'hanya ingin berbagi/personal', 'sd', NULL, NULL, '2025-10-28 12:18:12', '2025-10-28 12:18:12'),
(11, 28, 'hanya ingin berbagi/personal', 'Ingin sharing makanan untuk mahasiswa', NULL, NULL, '2025-10-28 12:56:39', '2025-10-28 12:56:39');

-- --------------------------------------------------------

--
-- Table structure for table `donation_times`
--

CREATE TABLE `donation_times` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `donation_id` bigint(20) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `from_time` time NOT NULL,
  `to_time` time NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `donation_times`
--

INSERT INTO `donation_times` (`id`, `donation_id`, `date`, `from_time`, `to_time`, `created_at`, `updated_at`) VALUES
(3, 22, '2025-10-28', '06:00:00', '07:50:00', '2025-10-26 04:55:14', '2025-10-26 04:55:14'),
(4, 23, '2025-10-29', '21:50:00', '23:50:00', '2025-10-26 05:51:39', '2025-10-26 05:51:39'),
(5, 24, '2025-10-15', '03:31:00', '05:31:00', '2025-10-28 11:31:35', '2025-10-28 11:31:35'),
(6, 25, '2025-10-15', '03:31:00', '05:31:00', '2025-10-28 11:31:36', '2025-10-28 11:31:36'),
(7, 26, '2025-10-15', '03:31:00', '05:31:00', '2025-10-28 11:31:37', '2025-10-28 11:31:37'),
(8, 27, '2025-10-30', '15:22:00', '14:22:00', '2025-10-28 12:18:12', '2025-10-28 12:18:12'),
(9, 28, '2025-10-31', '08:00:00', '09:00:00', '2025-10-28 12:56:40', '2025-10-28 12:56:40');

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
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `meals`
--

CREATE TABLE `meals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `donation_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `available_date` date NOT NULL,
  `from_time` time NOT NULL,
  `to_time` time NOT NULL,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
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
(1, '2014_10_12_100000_create_password_resets_table', 1),
(2, '2019_08_19_000000_create_failed_jobs_table', 1),
(3, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(4, '2024_06_16_215710_create_users_table', 1),
(5, '2024_06_16_220612_create_donations_table', 1),
(6, '2024_06_16_220643_create_donations_times_table', 1),
(7, '2024_06_16_220718_create_donations_reasons_table', 1),
(8, '2024_06_16_220835_create_meals_table', 1),
(9, '2024_06_16_222437_create_tickets_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tickets`
--

CREATE TABLE `tickets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `donation_id` bigint(20) UNSIGNED NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `claimed` tinyint(1) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tickets`
--

INSERT INTO `tickets` (`id`, `donation_id`, `token`, `claimed`, `created_at`, `updated_at`) VALUES
(51, 22, 'a72ea8ce7b8dec2c2a0039cf68990e39', 1, '2025-10-26 04:55:58', '2025-10-26 04:59:04'),
(52, 22, '1305242254344ccc3ad9aa854cb08302', 0, '2025-10-26 04:55:58', '2025-10-26 04:55:58'),
(53, 22, '1242140e9a8fc445fb46c414fcd9e481', 0, '2025-10-26 04:55:58', '2025-10-26 04:55:58'),
(54, 22, '8956020ca0aa6bcaced87dd8cca69580', 0, '2025-10-26 04:55:58', '2025-10-26 04:55:58'),
(55, 22, '485281ae27e891ed37baae83ad63f983', 0, '2025-10-26 04:55:58', '2025-10-26 04:55:58'),
(56, 22, 'd6a0cff519b80d7c965a85b18d46eed1', 0, '2025-10-26 04:55:58', '2025-10-26 04:55:58'),
(57, 22, '5f0ad9fc828766bb15a15c5a5bf69c07', 0, '2025-10-26 04:55:58', '2025-10-26 04:55:58'),
(58, 22, 'a1e82c7257aaba4692935f7538bbb2a0', 0, '2025-10-26 04:55:58', '2025-10-26 04:55:58'),
(59, 22, 'd39df72c8c96293956f5d7a2d13fb231', 0, '2025-10-26 04:55:58', '2025-10-26 04:55:58'),
(60, 22, '8646d656a5c6eeef76f2ec117e9734ba', 0, '2025-10-26 04:55:58', '2025-10-26 04:55:58'),
(61, 22, '1687823e639454b5ed9e2c6f2b79fe45', 0, '2025-10-26 04:55:58', '2025-10-26 04:55:58'),
(62, 22, 'f2730092a81c2cf70be1dd632e352d32', 0, '2025-10-26 04:55:58', '2025-10-26 04:55:58'),
(63, 22, '29e3f7a80490b3d36193ef32945908b4', 0, '2025-10-26 04:55:58', '2025-10-26 04:55:58'),
(64, 22, 'd8bee898b853c042dc8f71ce32e62f88', 0, '2025-10-26 04:55:59', '2025-10-26 04:55:59'),
(65, 22, '00f06ccca50dcf6111d43b2201952f5b', 0, '2025-10-26 04:55:59', '2025-10-26 04:55:59'),
(66, 22, '985b9d318692491b0e1c49d9a3b0d174', 0, '2025-10-26 04:55:59', '2025-10-26 04:55:59'),
(67, 22, '430dd917f61a58086e00efe8f4a2f374', 0, '2025-10-26 04:55:59', '2025-10-26 04:55:59'),
(68, 22, '8df08ea97804f2766c91992c7040b079', 0, '2025-10-26 04:55:59', '2025-10-26 04:55:59'),
(69, 22, '402c40a66589f68ac007247e44f370d5', 0, '2025-10-26 04:55:59', '2025-10-26 04:55:59'),
(70, 22, 'bac8dbb00a93171a0abb248f6877257c', 0, '2025-10-26 04:55:59', '2025-10-26 04:55:59'),
(71, 22, '70e32a6fb43d2a56aa2ec3aaedc11a86', 0, '2025-10-26 04:55:59', '2025-10-26 04:55:59'),
(72, 22, '8339a847cf0d43842ee50f42acbc6262', 0, '2025-10-26 04:55:59', '2025-10-26 04:55:59'),
(73, 22, '07e7647f01045af57e73435d465f45dc', 0, '2025-10-26 04:55:59', '2025-10-26 04:55:59'),
(74, 22, '5df6519d45bd59223c4d88e642c8238e', 0, '2025-10-26 04:55:59', '2025-10-26 04:55:59'),
(75, 22, '413efe8bca45cb1cefefc051586540fb', 0, '2025-10-26 04:55:59', '2025-10-26 04:55:59'),
(76, 22, '703804746acde58ede4c0722b4fd1411', 0, '2025-10-26 04:55:59', '2025-10-26 04:55:59'),
(77, 22, '9265a3eccd54dec32ab15bc13fe81b6c', 0, '2025-10-26 04:55:59', '2025-10-26 04:55:59'),
(78, 22, '7d55dcec8ee1d110e234800a31a63624', 0, '2025-10-26 04:56:00', '2025-10-26 04:56:00'),
(79, 22, '9554aca3efc9924d4d59b4f9460aaebf', 0, '2025-10-26 04:56:00', '2025-10-26 04:56:00'),
(80, 22, '626c7ded0393889385d1c3bbece22832', 0, '2025-10-26 04:56:00', '2025-10-26 04:56:00'),
(81, 22, 'f07b86f6ace2227a33e9abe4a796e463', 0, '2025-10-26 04:56:00', '2025-10-26 04:56:00'),
(82, 22, '0751e95f883018dab6d3db9c481dcb47', 0, '2025-10-26 04:56:00', '2025-10-26 04:56:00'),
(83, 22, 'a736a36fc459bdd2ca9eb9572e9eefa9', 0, '2025-10-26 04:56:00', '2025-10-26 04:56:00'),
(84, 22, '5837294becfcd7b3c5fa24c2917587ff', 0, '2025-10-26 04:56:00', '2025-10-26 04:56:00'),
(85, 22, 'b2488a1422c72f1c700a81d19ea967d7', 0, '2025-10-26 04:56:00', '2025-10-26 04:56:00'),
(86, 22, 'c3a7a3a886cc9ea0e995a45532fc79f4', 0, '2025-10-26 04:56:00', '2025-10-26 04:56:00'),
(87, 22, 'd688c41751c1c6c3bb1717bbdd0a8d35', 0, '2025-10-26 04:56:00', '2025-10-26 04:56:00'),
(88, 22, 'b299bd88f540f70b9707880206b7cab5', 0, '2025-10-26 04:56:00', '2025-10-26 04:56:00'),
(89, 22, 'e864db17488a244311bbf2608fd35cf1', 0, '2025-10-26 04:56:00', '2025-10-26 04:56:00'),
(90, 22, '5f2f87aa342075e03f473d61ff7b9fa7', 0, '2025-10-26 04:56:00', '2025-10-26 04:56:00'),
(91, 22, '25993b7fe06df6dd3d9c31a7bb3a97ab', 0, '2025-10-26 04:56:00', '2025-10-26 04:56:00'),
(92, 22, 'eb7687e982e9f2ddaa98fd4195b43f10', 0, '2025-10-26 04:56:00', '2025-10-26 04:56:00'),
(93, 22, '25e884a720e75b4b30c92751ad373d07', 0, '2025-10-26 04:56:00', '2025-10-26 04:56:00'),
(94, 22, '6b0189c04714606178c9b6765970db10', 0, '2025-10-26 04:56:01', '2025-10-26 04:56:01'),
(95, 22, 'e8f91f7ab49a396e4262a63d68c1c9c9', 0, '2025-10-26 04:56:01', '2025-10-26 04:56:01'),
(96, 22, 'aac8d87313f1a200d5e6a1aa3011378c', 0, '2025-10-26 04:56:01', '2025-10-26 04:56:01'),
(97, 22, '44b189206b8de552d0e115ab83233957', 0, '2025-10-26 04:56:01', '2025-10-26 04:56:01'),
(98, 22, 'fd1639ca7806a49db068c7cf5e108d97', 0, '2025-10-26 04:56:01', '2025-10-26 04:56:01'),
(99, 22, '52cfc1f4c00a3d95d8c00631a3a26e37', 0, '2025-10-26 04:56:01', '2025-10-26 04:56:01'),
(100, 22, '50bf33caabd05ad8c2a902dbebd871df', 0, '2025-10-26 04:56:01', '2025-10-26 04:56:01'),
(101, 23, '307edbbb7fafc612f94a41bc747eaf65', 1, '2025-10-26 05:56:11', '2025-10-26 05:57:24'),
(102, 23, '3e1b89e235f7fb816f55bdda31646214', 0, '2025-10-26 05:56:11', '2025-10-26 05:56:11'),
(103, 23, 'e27522d7148a0e5a568cf42116db5d1a', 0, '2025-10-26 05:56:11', '2025-10-26 05:56:11'),
(104, 23, 'a91f4ecd84480a4a7639671a0bc38b6b', 0, '2025-10-26 05:56:11', '2025-10-26 05:56:11'),
(105, 23, '5a6cb74e793ff39ad7013c3ccbaafe7c', 0, '2025-10-26 05:56:11', '2025-10-26 05:56:11'),
(106, 23, '8f987785ab8f54c195b8df43347f1668', 0, '2025-10-26 05:56:11', '2025-10-26 05:56:11'),
(107, 23, 'db5bb00222a36ffe2d466001fad27768', 0, '2025-10-26 05:56:11', '2025-10-26 05:56:11'),
(108, 23, '94bb59d7c85024b6108fcaa71c0132af', 0, '2025-10-26 05:56:11', '2025-10-26 05:56:11'),
(109, 23, '2ecdc942a0aa4b45034d7e4fde26a8ba', 0, '2025-10-26 05:56:12', '2025-10-26 05:56:12'),
(110, 23, '0e8ca99c73c07f23f2e840862e0d445d', 0, '2025-10-26 05:56:12', '2025-10-26 05:56:12'),
(111, 23, '4bf219fcf3787f52d2247ac0e868d95b', 0, '2025-10-26 05:56:12', '2025-10-26 05:56:12'),
(112, 23, '2b5be931b21344cc828c78ea22f6b59d', 0, '2025-10-26 05:56:12', '2025-10-26 05:56:12'),
(113, 23, '83afb847d82e40ed4e036077c88dcd26', 0, '2025-10-26 05:56:12', '2025-10-26 05:56:12'),
(114, 23, '36af2f9bd87e85d5439d6d0187aac6f0', 0, '2025-10-26 05:56:12', '2025-10-26 05:56:12'),
(115, 23, 'b9e4d4f6fb9a70e12a833826a58c9710', 0, '2025-10-26 05:56:12', '2025-10-26 05:56:12'),
(116, 23, 'bed7d1328c86bc9a25c8b0a801ebcdcd', 0, '2025-10-26 05:56:12', '2025-10-26 05:56:12'),
(117, 23, 'f8f7435a670c99c4bded8a1be913d3fb', 0, '2025-10-26 05:56:12', '2025-10-26 05:56:12'),
(118, 23, '380b2f0bd9b5d4d64d07fa7f0090a213', 0, '2025-10-26 05:56:12', '2025-10-26 05:56:12'),
(119, 23, '2614e576fc08efa9ecbee2474b1023a9', 0, '2025-10-26 05:56:12', '2025-10-26 05:56:12'),
(120, 23, '68c2563f63b5ee534f444ab7f07c7bbe', 0, '2025-10-26 05:56:12', '2025-10-26 05:56:12'),
(121, 23, 'fcc4c502bbf4eb266b3306fc4e084a91', 0, '2025-10-26 05:56:12', '2025-10-26 05:56:12'),
(122, 23, 'c7ba628d6805b55596051300aff266bd', 0, '2025-10-26 05:56:13', '2025-10-26 05:56:13'),
(123, 23, '59677f126564f44ef32f0d1d3f4bc318', 0, '2025-10-26 05:56:13', '2025-10-26 05:56:13'),
(124, 23, '59edc4ac0b0387cca7cb70707cb6b5e4', 0, '2025-10-26 05:56:13', '2025-10-26 05:56:13'),
(125, 23, '948fe7d33adbdc33609ed351c07e2231', 0, '2025-10-26 05:56:13', '2025-10-26 05:56:13'),
(126, 23, '28debd8eb19ac48accf313ef60449f62', 0, '2025-10-26 05:56:13', '2025-10-26 05:56:13'),
(127, 23, 'd1c3cca5e8354aa39dad1a9a1e6260ce', 0, '2025-10-26 05:56:13', '2025-10-26 05:56:13'),
(128, 23, '8ee07b0a86b721803d15e125befbbbef', 0, '2025-10-26 05:56:13', '2025-10-26 05:56:13'),
(129, 23, '5942fd6497888a6f50369afcdaacbd41', 0, '2025-10-26 05:56:13', '2025-10-26 05:56:13'),
(130, 23, 'a5c6308d1351cfd26ba8273d50494b56', 0, '2025-10-26 05:56:13', '2025-10-26 05:56:13'),
(131, 23, 'd15d17d895295375edb0a5d9708d6aaf', 0, '2025-10-26 05:56:13', '2025-10-26 05:56:13'),
(132, 23, '1159d19da416391acdccfd73ebb1945a', 0, '2025-10-26 05:56:13', '2025-10-26 05:56:13'),
(133, 23, '966bcde5a1ed36685507eaf88c2cfb9e', 0, '2025-10-26 05:56:13', '2025-10-26 05:56:13'),
(134, 23, '4899f11e3b986779861a960beb1336b2', 0, '2025-10-26 05:56:13', '2025-10-26 05:56:13'),
(135, 23, 'ac3dc0e3e86c208122e3648d4ce3b8df', 0, '2025-10-26 05:56:13', '2025-10-26 05:56:13'),
(136, 23, 'cc481496a46873182bedcdd5d831791b', 0, '2025-10-26 05:56:14', '2025-10-26 05:56:14'),
(137, 23, '04f2ce7944eba556002da4773be796f8', 0, '2025-10-26 05:56:14', '2025-10-26 05:56:14'),
(138, 23, 'b6824ff877deda56ac505bdb067c0544', 0, '2025-10-26 05:56:14', '2025-10-26 05:56:14'),
(139, 23, 'a46e93827483501538a5d4051e629fd1', 0, '2025-10-26 05:56:14', '2025-10-26 05:56:14'),
(140, 23, 'd5006daae70f3eec222504b1b394a098', 0, '2025-10-26 05:56:14', '2025-10-26 05:56:14'),
(141, 23, '082ebd04f6790eefa394d31b8ba4b265', 0, '2025-10-26 05:56:14', '2025-10-26 05:56:14'),
(142, 23, 'b425f1138bd6ccfd35f46ca6d041a3ed', 0, '2025-10-26 05:56:14', '2025-10-26 05:56:14'),
(143, 23, 'f048414aa5d4ce6d3e1cae96b88b4cc2', 0, '2025-10-26 05:56:14', '2025-10-26 05:56:14'),
(144, 23, '1ee3c69bbdf876ff232f579b77249d7b', 0, '2025-10-26 05:56:14', '2025-10-26 05:56:14'),
(145, 23, 'c95276dae470fb651024f279ec7fc0b4', 0, '2025-10-26 05:56:14', '2025-10-26 05:56:14'),
(146, 23, 'bcee49ae7fd86033469dd27dc83445c7', 0, '2025-10-26 05:56:14', '2025-10-26 05:56:14'),
(147, 23, '95b0fcc24f6726cbba82cf273e094f58', 0, '2025-10-26 05:56:14', '2025-10-26 05:56:14'),
(148, 23, '347f4506f73582d1e2a951f707b4334d', 0, '2025-10-26 05:56:14', '2025-10-26 05:56:14'),
(149, 23, 'd3823b63933b5eb97e884867d852b15a', 0, '2025-10-26 05:56:14', '2025-10-26 05:56:14'),
(150, 23, '6e23a28ee73ab920869231228f0e2d20', 0, '2025-10-26 05:56:14', '2025-10-26 05:56:14'),
(151, 23, 'c3f3341ec04d616de1aba298753d3f28', 0, '2025-10-26 05:56:15', '2025-10-26 05:56:15'),
(152, 23, 'e576b7cc548f49e6e73762868a20b3b7', 0, '2025-10-26 05:56:15', '2025-10-26 05:56:15'),
(153, 23, 'cd814d49e6906e37a99ed070e2f5fa67', 0, '2025-10-26 05:56:15', '2025-10-26 05:56:15'),
(154, 23, '511a2db54aaac1ae1c4b4a86088f883c', 0, '2025-10-26 05:56:15', '2025-10-26 05:56:15'),
(155, 23, '0c18a9eadf6875f6e8076249032b5b42', 0, '2025-10-26 05:56:15', '2025-10-26 05:56:15'),
(156, 23, 'c8c4cbffb546cf17e2040088f83762c5', 0, '2025-10-26 05:56:15', '2025-10-26 05:56:15'),
(157, 23, '1b437a406f9fe2948b65f83b863d4ea2', 0, '2025-10-26 05:56:15', '2025-10-26 05:56:15'),
(158, 23, '23a3e9feb21d3b6c1988752b3b5b4051', 0, '2025-10-26 05:56:15', '2025-10-26 05:56:15'),
(159, 23, 'cd0467e8a5256d99057555492161f0b2', 0, '2025-10-26 05:56:15', '2025-10-26 05:56:15'),
(160, 23, '29c59b1bc500591f96dd8b88bebb766b', 0, '2025-10-26 05:56:15', '2025-10-26 05:56:15'),
(161, 23, '06bd60f1adce422a7d2ce3df8a6fa74a', 0, '2025-10-26 05:56:15', '2025-10-26 05:56:15'),
(162, 23, '6aa89ea697b2ded5975ba1dc214bd790', 0, '2025-10-26 05:56:15', '2025-10-26 05:56:15'),
(163, 23, '10499f616af89099df0f8ad8c0c258b3', 0, '2025-10-26 05:56:15', '2025-10-26 05:56:15'),
(164, 23, 'c300f463b86a73b2ad45977db64c79f1', 0, '2025-10-26 05:56:15', '2025-10-26 05:56:15'),
(165, 23, '7ebe001ba21bca8fee4f1edb651bbbbb', 0, '2025-10-26 05:56:15', '2025-10-26 05:56:15'),
(166, 23, 'ecb5672d83b73378ea1f16761d627f66', 0, '2025-10-26 05:56:15', '2025-10-26 05:56:15'),
(167, 23, '2c1c3d37c77af71abc129d1d08111b60', 0, '2025-10-26 05:56:16', '2025-10-26 05:56:16'),
(168, 23, '4f40dfe4b0f1750949bbe4751e297bcd', 0, '2025-10-26 05:56:16', '2025-10-26 05:56:16'),
(169, 23, 'f114d42c9c3f51b6ffeec47b2f6df3bb', 0, '2025-10-26 05:56:16', '2025-10-26 05:56:16'),
(170, 23, '2c1f07b0ccf97f4b0874414192793a0b', 0, '2025-10-26 05:56:16', '2025-10-26 05:56:16'),
(171, 23, 'de5d4a44a9649ced467e4f848d8afd15', 0, '2025-10-26 05:56:16', '2025-10-26 05:56:16'),
(172, 23, '8afdb35274ea3ec7698078e970b4e117', 0, '2025-10-26 05:56:16', '2025-10-26 05:56:16'),
(173, 23, 'd4bb93750b1d7ad4325400e8e3214e5d', 0, '2025-10-26 05:56:16', '2025-10-26 05:56:16'),
(174, 23, 'a731d49bdbf1029eb2d37e7b12ee8c33', 0, '2025-10-26 05:56:16', '2025-10-26 05:56:16'),
(175, 23, 'ad67736b7747fe93b8ccc6e649873b6f', 0, '2025-10-26 05:56:16', '2025-10-26 05:56:16'),
(176, 23, '037a81608b9f1ce0a1535a17d232a626', 0, '2025-10-26 05:56:16', '2025-10-26 05:56:16'),
(177, 23, '6f6dcdc5533a2ddd247fbc2627480898', 0, '2025-10-26 05:56:16', '2025-10-26 05:56:16'),
(178, 23, '34fe17ba426baf7bc6de0ce8ca7e8441', 0, '2025-10-26 05:56:16', '2025-10-26 05:56:16'),
(179, 23, 'a0fa293ee462a8578b2af41a29cd654a', 0, '2025-10-26 05:56:16', '2025-10-26 05:56:16'),
(180, 23, '91b3bdfd808c25043c77a64f4a159f5a', 0, '2025-10-26 05:56:16', '2025-10-26 05:56:16'),
(181, 23, 'a6a8cc9552004bf459ac0bc132f8655b', 0, '2025-10-26 05:56:17', '2025-10-26 05:56:17'),
(182, 23, '9f0fac735dc19918b13aeb128e381c5b', 0, '2025-10-26 05:56:17', '2025-10-26 05:56:17'),
(183, 23, 'fbca32ec51140460652254296be20572', 0, '2025-10-26 05:56:17', '2025-10-26 05:56:17'),
(184, 23, 'f573c55efa701ddac1f8a5397ca40e78', 0, '2025-10-26 05:56:17', '2025-10-26 05:56:17'),
(185, 23, '2a9e7568afe1ef35d8d04d7dacbb3684', 0, '2025-10-26 05:56:17', '2025-10-26 05:56:17'),
(186, 23, 'f1a5e9a3089096ae084a882b6e20aa14', 0, '2025-10-26 05:56:17', '2025-10-26 05:56:17'),
(187, 23, '4478fdff66544b52f5cbd5f4bbe5043c', 0, '2025-10-26 05:56:17', '2025-10-26 05:56:17'),
(188, 23, '50fc8c4937dc94b1948c07e04e0cd243', 0, '2025-10-26 05:56:17', '2025-10-26 05:56:17'),
(189, 23, 'ff8fe74a4a0518c502d4ec4f2bac5d61', 0, '2025-10-26 05:56:17', '2025-10-26 05:56:17'),
(190, 23, 'c0d4850fec68a2ce8d0b1d132de7dd41', 0, '2025-10-26 05:56:17', '2025-10-26 05:56:17'),
(191, 23, '220f08e7a8cdf591ee501206b2bf2724', 0, '2025-10-26 05:56:17', '2025-10-26 05:56:17'),
(192, 23, '83891a6c103f0a2da7bed1ad0f1a96db', 0, '2025-10-26 05:56:17', '2025-10-26 05:56:17'),
(193, 23, 'db640f9095a711f5b994ee7e51fa0a42', 0, '2025-10-26 05:56:17', '2025-10-26 05:56:17'),
(194, 23, '67bffcbf4bd98b01dfe87f6dfb022a41', 0, '2025-10-26 05:56:17', '2025-10-26 05:56:17'),
(195, 23, '868247fff57a7a012f1c8224fd2b4198', 0, '2025-10-26 05:56:17', '2025-10-26 05:56:17'),
(196, 23, '0fd1ac3c5a2804feed95ce8ba9513a82', 0, '2025-10-26 05:56:17', '2025-10-26 05:56:17'),
(197, 23, 'a2e320527ebc7c6add589bb5fda04c6f', 0, '2025-10-26 05:56:18', '2025-10-26 05:56:18'),
(198, 23, '8247736dc779ec054663231d953a09ca', 0, '2025-10-26 05:56:18', '2025-10-26 05:56:18'),
(199, 23, '161245a4998c947a68854b06a017e06c', 0, '2025-10-26 05:56:18', '2025-10-26 05:56:18'),
(200, 23, '29d6aa342ea598854c2d6da6ae54d890', 0, '2025-10-26 05:56:18', '2025-10-26 05:56:18'),
(201, 27, '8fd5f3cf208d489f2b638be962a79199', 1, '2025-10-28 12:19:15', '2025-10-28 12:19:37'),
(202, 27, 'b4257f533214bd61e06c72c854f6aa3e', 0, '2025-10-28 12:19:15', '2025-10-28 12:19:15'),
(203, 27, '73b661992e95754904d50f05274e67c1', 0, '2025-10-28 12:19:15', '2025-10-28 12:19:15'),
(204, 27, '7586bba5ad3fe5d955aaaecc763bbfcf', 0, '2025-10-28 12:19:16', '2025-10-28 12:19:16'),
(205, 27, '83a57d2863898fef87200620b666f17f', 0, '2025-10-28 12:19:16', '2025-10-28 12:19:16'),
(206, 27, 'f142bd81f2bcc0ab453821a46978efa5', 0, '2025-10-28 12:19:16', '2025-10-28 12:19:16'),
(207, 27, '8d20a2d1b853ac2685a24efec7804af4', 0, '2025-10-28 12:19:16', '2025-10-28 12:19:16'),
(208, 27, 'daf86e709f1b07b977867371d7370059', 0, '2025-10-28 12:19:16', '2025-10-28 12:19:16'),
(209, 27, 'a043d441d9e0eb5c5d512cd2aa66d49e', 0, '2025-10-28 12:19:16', '2025-10-28 12:19:16'),
(210, 27, '06b42a31adcac0d989fa2a938dfa5c97', 0, '2025-10-28 12:19:16', '2025-10-28 12:19:16'),
(211, 27, 'f7659ba5b25f443f27dfd9490345c407', 0, '2025-10-28 12:19:16', '2025-10-28 12:19:16'),
(212, 27, 'a9d8c7e540c2f703a9026ca07084e104', 0, '2025-10-28 12:19:16', '2025-10-28 12:19:16'),
(213, 27, '824be2c1830c8abc6990abc5285dd617', 0, '2025-10-28 12:19:16', '2025-10-28 12:19:16'),
(214, 27, '301fb843eba761834f00b0178c39a90a', 0, '2025-10-28 12:19:16', '2025-10-28 12:19:16'),
(215, 27, 'db866ed3278b81741caf7de7dbf78723', 0, '2025-10-28 12:19:16', '2025-10-28 12:19:16'),
(216, 27, '887c5bd75a5f42e1f641925bbd2c0f3d', 0, '2025-10-28 12:19:16', '2025-10-28 12:19:16'),
(217, 27, '26a020280612886894590c01314f9c27', 0, '2025-10-28 12:19:17', '2025-10-28 12:19:17'),
(218, 27, '408e170a905c8cbfe384ad2ef35695f4', 0, '2025-10-28 12:19:17', '2025-10-28 12:19:17'),
(219, 27, '9a8a0a2ef859ccbb421a6ce9733a01b6', 0, '2025-10-28 12:19:17', '2025-10-28 12:19:17'),
(220, 27, '08ad2439acee4a53a2a1d00734eec494', 0, '2025-10-28 12:19:17', '2025-10-28 12:19:17'),
(221, 27, 'a78202afc5ad35c807af58e522644b9f', 0, '2025-10-28 12:19:18', '2025-10-28 12:19:18'),
(222, 27, '9ee404b4eb9745066375e9c2848c234b', 0, '2025-10-28 12:19:18', '2025-10-28 12:19:18'),
(223, 27, '5e80d8ab250022554ed8a1330e4cc2a0', 0, '2025-10-28 12:19:18', '2025-10-28 12:19:18'),
(224, 27, 'a4f09568716c5264a385be0b4503e269', 0, '2025-10-28 12:19:18', '2025-10-28 12:19:18'),
(225, 27, '71864579aabacb3ed0529fb216bb6857', 0, '2025-10-28 12:19:18', '2025-10-28 12:19:18'),
(226, 27, '0eaeb9f5ddc780c837c1c4ed3edce9bc', 0, '2025-10-28 12:19:18', '2025-10-28 12:19:18'),
(227, 27, '9d62e8f24d7e6a78f5cad9e2ab3c73ca', 0, '2025-10-28 12:19:18', '2025-10-28 12:19:18'),
(228, 27, '3d40919ac7d51395601872b0d9e07e69', 0, '2025-10-28 12:19:18', '2025-10-28 12:19:18'),
(229, 27, '7e37754039c52b7fab7555e5a534ac9e', 0, '2025-10-28 12:19:18', '2025-10-28 12:19:18'),
(230, 27, '84b5089c9101dc1149b08aae8fe1dd22', 0, '2025-10-28 12:19:18', '2025-10-28 12:19:18'),
(231, 27, 'a751c0157a215130f6d236d25cec0f71', 0, '2025-10-28 12:19:18', '2025-10-28 12:19:18'),
(232, 27, '035fa8973efc714b7a5989b362959d16', 0, '2025-10-28 12:19:18', '2025-10-28 12:19:18'),
(233, 27, '9b5d2dfe51cabb552f21837a986017f9', 0, '2025-10-28 12:19:18', '2025-10-28 12:19:18'),
(234, 27, '857ff55f2c05c26a376b1dc9734cda4f', 0, '2025-10-28 12:19:18', '2025-10-28 12:19:18'),
(235, 27, 'e95de8adc7cb1125e3c8c7050b4655f0', 0, '2025-10-28 12:19:19', '2025-10-28 12:19:19'),
(236, 27, 'a8b60946cfcbe5801ffefff67d3f8969', 0, '2025-10-28 12:19:19', '2025-10-28 12:19:19'),
(237, 27, '0397921f8759a8e578b927a894b49e0c', 0, '2025-10-28 12:19:19', '2025-10-28 12:19:19'),
(238, 27, '01fc3c09ef65af19db2eaea73990941b', 0, '2025-10-28 12:19:19', '2025-10-28 12:19:19'),
(239, 27, 'c8a7cf779eea6ea3cbcff939063ad689', 0, '2025-10-28 12:19:19', '2025-10-28 12:19:19'),
(240, 27, '672d81fc921e86ecff63b1e4ac3a26fe', 0, '2025-10-28 12:19:19', '2025-10-28 12:19:19'),
(241, 27, 'e67955c5db7fd95e8ef437b6220d29ae', 0, '2025-10-28 12:19:19', '2025-10-28 12:19:19'),
(242, 27, '03245c59f8042bada0db93ffb909fdc8', 0, '2025-10-28 12:19:19', '2025-10-28 12:19:19'),
(243, 27, 'b001ccae112c0c518bbf6a7c40ba90ea', 0, '2025-10-28 12:19:19', '2025-10-28 12:19:19'),
(244, 27, 'f3366ff4942174d0b625400f0b3f1b38', 0, '2025-10-28 12:19:19', '2025-10-28 12:19:19'),
(245, 27, '581ce5adca9313a729d128e2c5b251b1', 0, '2025-10-28 12:19:19', '2025-10-28 12:19:19'),
(246, 27, '183d02c1802731b53bb83b50661da314', 0, '2025-10-28 12:19:19', '2025-10-28 12:19:19'),
(247, 27, '163237cdff4485dded4b27a5ac55524d', 0, '2025-10-28 12:19:19', '2025-10-28 12:19:19'),
(248, 27, '6f89e489c235c96aee376b23c19f058a', 0, '2025-10-28 12:19:19', '2025-10-28 12:19:19'),
(249, 27, 'fea834992ce78ca0525c883867101724', 0, '2025-10-28 12:19:19', '2025-10-28 12:19:19'),
(250, 27, 'eba49d72c9f84188409f1ad51d39675b', 0, '2025-10-28 12:19:19', '2025-10-28 12:19:19'),
(251, 27, 'eb25d1a16ec30ba625d155900fb6053c', 0, '2025-10-28 12:19:19', '2025-10-28 12:19:19'),
(252, 27, '4e0a5a9feb95274dadd66006c011db51', 0, '2025-10-28 12:19:19', '2025-10-28 12:19:19'),
(253, 27, '742d00448369cdfc9482447ebe74ef88', 0, '2025-10-28 12:19:19', '2025-10-28 12:19:19'),
(254, 27, '2d5cabaf574ab1922e55566bf4fd9676', 0, '2025-10-28 12:19:20', '2025-10-28 12:19:20'),
(255, 27, '8819211fa32a8694943204e249df2266', 0, '2025-10-28 12:19:20', '2025-10-28 12:19:20'),
(256, 28, '712fc5f79d91a7af25733c303e2ea9a4', 1, '2025-10-28 12:57:43', '2025-10-28 12:58:09'),
(257, 28, '683e1bfad35a7a4a3d2422a3df9dde74', 0, '2025-10-28 12:57:43', '2025-10-28 12:57:43'),
(258, 28, '42370d3dd0ec51a2595294561aa83dc1', 0, '2025-10-28 12:57:43', '2025-10-28 12:57:43'),
(259, 28, '9815a45b00ea8e1c08e460eb9540cb84', 0, '2025-10-28 12:57:43', '2025-10-28 12:57:43'),
(260, 28, '820bd884e4e75644a5f9dd5a00f52ec2', 0, '2025-10-28 12:57:43', '2025-10-28 12:57:43'),
(261, 28, '1b9c521d3def24579d454a61fc71e694', 0, '2025-10-28 12:57:43', '2025-10-28 12:57:43'),
(262, 28, '8299669185377d49c2b255bfeebae3e0', 0, '2025-10-28 12:57:43', '2025-10-28 12:57:43'),
(263, 28, '25e485eae15dd09eb12ac36ba84f9ad4', 0, '2025-10-28 12:57:43', '2025-10-28 12:57:43'),
(264, 28, '46377798eebbc6d159f0cadf025d155a', 0, '2025-10-28 12:57:43', '2025-10-28 12:57:43'),
(265, 28, '1f7f289ed9f951115565b107c08b8af7', 0, '2025-10-28 12:57:43', '2025-10-28 12:57:43'),
(266, 28, 'fecd4aef6d6891b6841539c4e28cb676', 0, '2025-10-28 12:57:43', '2025-10-28 12:57:43'),
(267, 28, '74bbd70150f92a2b9d269f2cd12c3f1d', 0, '2025-10-28 12:57:44', '2025-10-28 12:57:44'),
(268, 28, '1a77aea3dace33ba6a71afb888d3222e', 0, '2025-10-28 12:57:44', '2025-10-28 12:57:44'),
(269, 28, '7e67141ab02e0bfd2ddb02b3f61084ba', 0, '2025-10-28 12:57:44', '2025-10-28 12:57:44'),
(270, 28, 'dd951d939a4c9679fe8c7e22b6e45a36', 0, '2025-10-28 12:57:44', '2025-10-28 12:57:44'),
(271, 28, '2b5233b15a52cb43b6f32a1a90874cdf', 0, '2025-10-28 12:57:44', '2025-10-28 12:57:44'),
(272, 28, '6cf937e9377967e8835a8017185d19f1', 0, '2025-10-28 12:57:44', '2025-10-28 12:57:44'),
(273, 28, '61427e30ef81717148c26c538bb0ab38', 0, '2025-10-28 12:57:44', '2025-10-28 12:57:44'),
(274, 28, '1c5950188c23a5ba15e8638b9cadf63e', 0, '2025-10-28 12:57:44', '2025-10-28 12:57:44'),
(275, 28, 'd424e4f4a7ac0602bad04b4e7f4e4bb0', 0, '2025-10-28 12:57:44', '2025-10-28 12:57:44'),
(276, 28, '938ce337c09388c3ba4aa682a92fe0de', 0, '2025-10-28 12:57:44', '2025-10-28 12:57:44'),
(277, 28, '86d7dc3c550f8639fac4f7fdacb3430a', 0, '2025-10-28 12:57:45', '2025-10-28 12:57:45'),
(278, 28, '726029cf456a2923607401e703267528', 0, '2025-10-28 12:57:45', '2025-10-28 12:57:45'),
(279, 28, 'f1a9b289a59d4b6649944061e2b72292', 0, '2025-10-28 12:57:45', '2025-10-28 12:57:45'),
(280, 28, '8c0e4db102658e367e44c65e479800f5', 0, '2025-10-28 12:57:45', '2025-10-28 12:57:45'),
(281, 28, '8360e627fd79adab3cd2ed0664c21839', 0, '2025-10-28 12:57:45', '2025-10-28 12:57:45'),
(282, 28, '2a9984505331e246441187807cfdd794', 0, '2025-10-28 12:57:45', '2025-10-28 12:57:45'),
(283, 28, '8cc3f152d5fb1310661ca93cab12dc07', 0, '2025-10-28 12:57:45', '2025-10-28 12:57:45'),
(284, 28, 'dfc67f1c05a31d433a64924ea4932577', 0, '2025-10-28 12:57:45', '2025-10-28 12:57:45'),
(285, 28, 'ad83860e1944e845fa6cf5f864b596bc', 0, '2025-10-28 12:57:45', '2025-10-28 12:57:45'),
(286, 28, '58bfc84df43d5bfcabcd4f866575b4b6', 0, '2025-10-28 12:57:45', '2025-10-28 12:57:45'),
(287, 28, '7f70ef11c1eeb13758184dee468ed057', 0, '2025-10-28 12:57:45', '2025-10-28 12:57:45'),
(288, 28, '44e3f5aaba8c0e9f9087ef7f73c630c4', 0, '2025-10-28 12:57:45', '2025-10-28 12:57:45'),
(289, 28, 'd17c5f0063d8690601aea72d9a64fd85', 0, '2025-10-28 12:57:45', '2025-10-28 12:57:45'),
(290, 28, '0f7f4684ccfc75d4fbc2bc1d200945eb', 0, '2025-10-28 12:57:45', '2025-10-28 12:57:45'),
(291, 28, '691a37038d9c115f05e9062c2b74dff1', 0, '2025-10-28 12:57:45', '2025-10-28 12:57:45'),
(292, 28, 'c6bd2f9e60ada732a4545b32c57507e4', 0, '2025-10-28 12:57:46', '2025-10-28 12:57:46'),
(293, 28, '0c2a9635b7ac5b184224d9d6e132ba4e', 0, '2025-10-28 12:57:46', '2025-10-28 12:57:46'),
(294, 28, '2e61c19d6d749b1502e64c2633f013c9', 0, '2025-10-28 12:57:46', '2025-10-28 12:57:46'),
(295, 28, '6bea696deda0b32e8ef9027a9f7968c5', 0, '2025-10-28 12:57:46', '2025-10-28 12:57:46'),
(296, 28, '5601f175ea7f44c0ce1de93eeee6027c', 0, '2025-10-28 12:57:46', '2025-10-28 12:57:46'),
(297, 28, '184e45116cd21dd0eba0de4e1ef265d0', 0, '2025-10-28 12:57:46', '2025-10-28 12:57:46'),
(298, 28, '7ed8ef4d8d4867ef932cb0b9848c3b0f', 0, '2025-10-28 12:57:46', '2025-10-28 12:57:46'),
(299, 28, 'bfddf1d9ac8ac2020851a7e2cf66324d', 0, '2025-10-28 12:57:46', '2025-10-28 12:57:46'),
(300, 28, 'cb097330db7a304f00cf405e4fdc8451', 0, '2025-10-28 12:57:46', '2025-10-28 12:57:46'),
(301, 28, '6a3b802131b1287e70fada151709d42b', 0, '2025-10-28 12:57:46', '2025-10-28 12:57:46'),
(302, 28, 'e346b0d685c628524f29aa5facfa467f', 0, '2025-10-28 12:57:46', '2025-10-28 12:57:46'),
(303, 28, 'ee91ff73305fd556d470af6c98c57285', 0, '2025-10-28 12:57:46', '2025-10-28 12:57:46'),
(304, 28, 'c5bb0c2ae63d2875e64b7ebeaa39e598', 0, '2025-10-28 12:57:46', '2025-10-28 12:57:46'),
(305, 28, 'cce068897a79cb7081820b41ef42b2c8', 0, '2025-10-28 12:57:46', '2025-10-28 12:57:46');

-- --------------------------------------------------------

--
-- Table structure for table `ticket_users`
--

CREATE TABLE `ticket_users` (
  `id` int(11) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `claimed_food` tinyint(1) NOT NULL DEFAULT 0,
  `donation_id` bigint(20) UNSIGNED NOT NULL,
  `token` varchar(50) NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `ticket_users`
--

INSERT INTO `ticket_users` (`id`, `user_id`, `claimed_food`, `donation_id`, `token`, `updated_at`, `created_at`) VALUES
(1, 1, 1, 22, 'a72ea8ce7b8dec2c2a0039cf68990e39', '2025-10-26 05:14:54', '2025-10-26 04:59:04'),
(2, 1, 1, 23, '307edbbb7fafc612f94a41bc747eaf65', '2025-10-26 05:58:41', '2025-10-26 05:57:24'),
(3, 1, 1, 27, '8fd5f3cf208d489f2b638be962a79199', '2025-10-28 12:21:22', '2025-10-28 12:19:37'),
(4, 1, 0, 28, '712fc5f79d91a7af25733c303e2ea9a4', '2025-10-28 12:58:09', '2025-10-28 12:58:09');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nomor_telp` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_type` enum('Mahasiswa','Donatur','Admin') COLLATE utf8mb4_unicode_ci NOT NULL,
  `nim_nip` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto_ktp_ktm` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `swafoto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_ukt` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto_slip_gaji_orangtua` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `email`, `password`, `name`, `nomor_telp`, `user_type`, `nim_nip`, `foto_ktp_ktm`, `swafoto`, `total_ukt`, `foto_slip_gaji_orangtua`, `created_at`, `updated_at`) VALUES
(1, 'kurniawan.rizki.2305356@students.um.ac.id', '$2y$10$/En3vsYdNkyyY2tDZ42Ke..yXsxgUlq7ku6FxeTVxGzAkHHjSmOpa', 'KURNIAWAN RIZKI TRINANTA SEMBIRING', '085845820300', 'Mahasiswa', '230535607266', 'ktp_ktm_fab90019eae188e3411a69aa9c025e20.jpg', 'swafoto_fab90019eae188e3411a69aa9c025e20.jpg', '600000', 'foto_slip_gaji_orangtua_fab90019eae188e3411a69aa9c025e20.jpg', '2024-06-17 08:15:04', '2025-10-25 21:44:48'),
(2, 'hardest@gmail.com', '$2y$10$/WdzFjvo5CeqFMWNOmstzeQJXfZ.WfPGzaA7227MGB0q1mZtrZe/m', 'Mochammad Haidar Ridho', '085912319', 'Donatur', NULL, 'ktp_ktm_1e42f75b6a1cbe18cadb197a587aece2.jpg', 'swafoto_1e42f75b6a1cbe18cadb197a587aece2.jpg', '0', '', '2024-06-17 08:16:41', '2025-10-28 11:08:36'),
(3, 'nabil@gmail.com', '$2y$10$SNOrmTXLUOTqEYw4UBlCzOVoFzYf53NYrNX/6SwYPkUHefPYbmDdu', 'NABIL PRAMODANA NUGRAHA', '081293918', 'Admin', NULL, NULL, NULL, '0', '', '2024-06-17 08:17:52', '2025-10-25 21:53:35');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `donations`
--
ALTER TABLE `donations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `donations_user_id_foreign` (`user_id`);

--
-- Indexes for table `donation_reasons`
--
ALTER TABLE `donation_reasons`
  ADD PRIMARY KEY (`id`),
  ADD KEY `donation_reasons_donation_id_foreign` (`donation_id`);

--
-- Indexes for table `donation_times`
--
ALTER TABLE `donation_times`
  ADD PRIMARY KEY (`id`),
  ADD KEY `donation_times_donation_id_foreign` (`donation_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `meals`
--
ALTER TABLE `meals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `meals_donation_id_foreign` (`donation_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `tickets`
--
ALTER TABLE `tickets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tickets_token_unique` (`token`),
  ADD KEY `tickets_donation_id_foreign` (`donation_id`);

--
-- Indexes for table `ticket_users`
--
ALTER TABLE `ticket_users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `donation_id` (`donation_id`);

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
-- AUTO_INCREMENT for table `donations`
--
ALTER TABLE `donations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `donation_reasons`
--
ALTER TABLE `donation_reasons`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `donation_times`
--
ALTER TABLE `donation_times`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `meals`
--
ALTER TABLE `meals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tickets`
--
ALTER TABLE `tickets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=306;

--
-- AUTO_INCREMENT for table `ticket_users`
--
ALTER TABLE `ticket_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `donations`
--
ALTER TABLE `donations`
  ADD CONSTRAINT `donations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `donation_reasons`
--
ALTER TABLE `donation_reasons`
  ADD CONSTRAINT `donation_reasons_donation_id_foreign` FOREIGN KEY (`donation_id`) REFERENCES `donations` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `donation_times`
--
ALTER TABLE `donation_times`
  ADD CONSTRAINT `donation_times_donation_id_foreign` FOREIGN KEY (`donation_id`) REFERENCES `donations` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `meals`
--
ALTER TABLE `meals`
  ADD CONSTRAINT `meals_donation_id_foreign` FOREIGN KEY (`donation_id`) REFERENCES `donations` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `tickets`
--
ALTER TABLE `tickets`
  ADD CONSTRAINT `tickets_donation_id_foreign` FOREIGN KEY (`donation_id`) REFERENCES `donations` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ticket_users`
--
ALTER TABLE `ticket_users`
  ADD CONSTRAINT `ticket_users_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `ticket_users_ibfk_2` FOREIGN KEY (`donation_id`) REFERENCES `donations` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
