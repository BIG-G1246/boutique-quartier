-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 18, 2026 at 09:31 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `boutique`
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
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nom` varchar(255) NOT NULL,
  `telephone` varchar(255) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`id`, `nom`, `telephone`, `photo`, `created_at`, `updated_at`) VALUES
(1, 'Mama Odette', '060000001', NULL, '2026-12-13 02:23:20', '2026-12-13 02:23:20'),
(2, 'Papa Jean', '060000002', NULL, '2026-12-13 02:23:20', '2026-12-13 02:23:20'),
(3, 'Tante Rose', '060000003', NULL, '2026-12-13 02:23:20', '2026-12-13 02:23:20'),
(4, 'Grand Frère Eddy', '068236598', NULL, '2026-12-13 02:23:20', '2026-12-14 08:46:12'),
(5, 'Junior Malonga', '064236985', NULL, '2026-12-13 13:49:16', '2026-12-13 13:49:16'),
(6, 'Patric', '064522369', NULL, '2026-12-13 13:54:30', '2026-12-13 13:54:30'),
(7, 'Marie NGOMA', '064582369', NULL, '2026-12-14 06:07:55', '2026-12-14 06:07:55');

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
-- Table structure for table `fournisseurs`
--

CREATE TABLE `fournisseurs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nom` varchar(255) NOT NULL,
  `contact` varchar(255) DEFAULT NULL,
  `telephone` varchar(255) NOT NULL,
  `adresse` varchar(255) DEFAULT NULL,
  `heure_ouverture` time DEFAULT NULL,
  `heure_fermeture` time DEFAULT NULL,
  `jours` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`jours`)),
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `fournisseurs`
--

INSERT INTO `fournisseurs` (`id`, `nom`, `contact`, `telephone`, `adresse`, `heure_ouverture`, `heure_fermeture`, `jours`, `notes`, `created_at`, `updated_at`) VALUES
(1, 'Grossiste Les Palmiers', 'Mr Brice', '060100001', 'Marché Total, Brazzaville', '07:30:00', '17:30:00', '[\"lun\",\"mar\",\"mer\",\"jeu\",\"ven\",\"sam\"]', 'Livraison sous 48 h. Paiement à la livraison.', '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(2, 'Alimentation du Centre', 'Mme Joëlle', '060100002', 'Poto-Poto, Brazzaville', '08:00:00', '18:00:00', '[\"lun\",\"mar\",\"mer\",\"jeu\",\"ven\"]', 'Livraison sous 48 h. Paiement à la livraison.', '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(3, 'Dépôt Bacongo', 'Mr Fabrice', '060100003', 'Bacongo, Brazzaville', '08:00:00', '16:00:00', '[\"lun\",\"mar\",\"mer\",\"jeu\",\"ven\",\"sam\"]', 'Livraison sous 48 h. Paiement à la livraison.', '2026-12-18 03:52:34', '2026-12-18 03:52:34');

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
-- Table structure for table `ligne_ventes`
--

CREATE TABLE `ligne_ventes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `vente_id` bigint(20) UNSIGNED NOT NULL,
  `produit_id` bigint(20) UNSIGNED NOT NULL,
  `quantite` int(10) UNSIGNED NOT NULL,
  `prix_unitaire` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ligne_ventes`
--

INSERT INTO `ligne_ventes` (`id`, `vente_id`, `produit_id`, `quantite`, `prix_unitaire`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 2, 500, '2026-12-13 13:41:20', '2026-12-13 13:41:20'),
(2, 2, 3, 1, 500, '2026-12-13 13:44:23', '2026-12-13 13:44:23'),
(3, 3, 7, 1, 900, '2026-12-13 13:55:58', '2026-12-13 13:55:58'),
(4, 4, 6, 1, 1800, '2026-12-14 06:08:05', '2026-12-14 06:08:05'),
(5, 5, 1, 3, 500, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(6, 5, 3, 3, 500, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(7, 5, 14, 1, 100, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(8, 6, 9, 3, 300, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(9, 6, 14, 1, 100, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(10, 6, 8, 3, 700, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(11, 6, 5, 4, 1200, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(12, 7, 5, 3, 1200, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(13, 7, 12, 4, 400, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(14, 7, 8, 4, 700, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(15, 7, 16, 4, 500, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(16, 8, 9, 4, 300, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(17, 8, 8, 4, 700, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(18, 9, 5, 1, 1200, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(19, 9, 13, 4, 500, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(20, 9, 14, 3, 100, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(21, 10, 8, 3, 700, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(22, 11, 10, 4, 1500, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(23, 11, 6, 2, 1800, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(24, 11, 5, 3, 1200, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(25, 11, 2, 1, 1000, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(26, 12, 1, 4, 500, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(27, 12, 3, 3, 500, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(28, 13, 3, 1, 500, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(29, 13, 8, 3, 700, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(30, 13, 12, 2, 400, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(31, 14, 4, 3, 1000, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(32, 14, 10, 1, 1500, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(33, 14, 14, 3, 100, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(34, 14, 1, 4, 500, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(35, 15, 6, 1, 1800, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(36, 15, 1, 3, 500, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(37, 16, 9, 1, 300, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(38, 17, 14, 2, 100, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(39, 17, 3, 1, 500, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(40, 18, 1, 2, 500, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(41, 18, 8, 2, 700, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(42, 19, 10, 4, 1500, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(43, 19, 5, 3, 1200, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(44, 20, 2, 4, 1000, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(45, 20, 8, 3, 700, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(46, 20, 4, 3, 1000, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(47, 21, 14, 3, 100, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(48, 21, 4, 1, 1000, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(49, 21, 9, 1, 300, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(50, 22, 2, 2, 1000, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(51, 23, 6, 1, 1800, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(52, 23, 1, 2, 500, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(53, 24, 13, 1, 500, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(54, 25, 9, 1, 300, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(55, 25, 2, 4, 1000, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(56, 25, 5, 2, 1200, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(57, 26, 3, 4, 500, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(58, 27, 5, 2, 1200, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(59, 28, 10, 2, 1500, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(60, 29, 5, 3, 1200, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(61, 29, 17, 1, 75, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(62, 30, 6, 1, 1800, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(63, 30, 10, 4, 1500, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(64, 30, 4, 3, 1000, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(65, 31, 6, 2, 1800, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(66, 31, 3, 3, 500, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(67, 31, 13, 1, 500, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(68, 31, 9, 1, 300, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(69, 32, 3, 4, 500, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(70, 32, 17, 3, 75, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(71, 33, 1, 2, 500, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(72, 33, 16, 1, 500, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(73, 33, 12, 1, 400, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(74, 33, 2, 1, 1000, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(75, 34, 3, 4, 500, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(76, 34, 17, 4, 75, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(77, 35, 16, 4, 500, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(78, 35, 9, 3, 300, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(79, 36, 2, 2, 1000, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(80, 36, 8, 4, 700, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(81, 36, 4, 3, 1000, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(82, 36, 3, 1, 500, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(83, 37, 5, 2, 1200, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(84, 38, 12, 4, 400, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(85, 38, 4, 2, 1000, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(86, 39, 4, 3, 1000, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(87, 39, 2, 4, 1000, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(88, 39, 12, 4, 400, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(89, 40, 6, 3, 1800, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(90, 40, 16, 2, 500, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(91, 41, 17, 3, 75, '2026-12-18 03:52:34', '2026-12-18 03:52:34'),
(92, 42, 14, 4, 100, '2026-12-18 03:52:35', '2026-12-18 03:52:35'),
(93, 42, 8, 1, 700, '2026-12-18 03:52:35', '2026-12-18 03:52:35'),
(94, 42, 13, 3, 500, '2026-12-18 03:52:35', '2026-12-18 03:52:35'),
(95, 42, 16, 3, 500, '2026-12-18 03:52:35', '2026-12-18 03:52:35'),
(96, 43, 1, 1, 500, '2026-12-18 03:52:35', '2026-12-18 03:52:35'),
(97, 43, 17, 2, 75, '2026-12-18 03:52:35', '2026-12-18 03:52:35'),
(98, 43, 14, 3, 100, '2026-12-18 03:52:35', '2026-12-18 03:52:35'),
(99, 43, 13, 2, 500, '2026-12-18 03:52:35', '2026-12-18 03:52:35'),
(100, 44, 12, 4, 400, '2026-12-18 03:52:35', '2026-12-18 03:52:35'),
(101, 44, 9, 2, 300, '2026-12-18 03:52:35', '2026-12-18 03:52:35'),
(102, 44, 17, 2, 75, '2026-12-18 03:52:35', '2026-12-18 03:52:35'),
(103, 45, 14, 2, 100, '2026-12-18 03:52:35', '2026-12-18 03:52:35'),
(104, 46, 14, 1, 100, '2026-12-18 03:52:35', '2026-12-18 03:52:35'),
(105, 46, 4, 4, 1000, '2026-12-18 03:52:35', '2026-12-18 03:52:35'),
(106, 47, 1, 3, 500, '2026-12-18 03:52:35', '2026-12-18 03:52:35'),
(107, 47, 6, 2, 1800, '2026-12-18 03:52:35', '2026-12-18 03:52:35'),
(108, 48, 17, 2, 75, '2026-12-18 03:52:35', '2026-12-18 03:52:35'),
(109, 48, 14, 4, 100, '2026-12-18 03:52:35', '2026-12-18 03:52:35'),
(110, 49, 4, 2, 1000, '2026-12-18 03:52:35', '2026-12-18 03:52:35');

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
(4, '2026_12_13_003701_create_produits_table', 1),
(5, '2026_12_13_003718_create_clients_table', 1),
(6, '2026_12_13_003733_create_ventes_table', 1),
(7, '2026_12_13_003754_create_ligne_ventes_table', 1),
(8, '2026_12_13_003811_create_paiements_table', 1),
(9, '2026_12_14_091550_add_photo_to_clients_table', 2),
(10, '2026_12_15_112205_create_fournisseurs_table', 3),
(11, '2026_12_15_112250_add_fournisseur_id_to_produits_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `paiements`
--

CREATE TABLE `paiements` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `montant` int(10) UNSIGNED NOT NULL,
  `mode_paiement` varchar(255) NOT NULL,
  `date_paiement` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `paiements`
--

INSERT INTO `paiements` (`id`, `client_id`, `user_id`, `montant`, `mode_paiement`, `date_paiement`, `created_at`, `updated_at`) VALUES
(1, 1, 2, 500, 'mtn_momo', '2026-12-13 14:46:46', '2026-12-13 13:46:46', '2026-12-13 13:46:46'),
(2, 1, 1, 7000, 'mtn_momo', '2026-12-17 04:52:35', '2026-12-18 03:52:35', '2026-12-18 03:52:35'),
(3, 3, 2, 2000, 'mtn_momo', '2026-12-16 04:52:35', '2026-12-18 03:52:35', '2026-12-18 03:52:35'),
(4, 4, 1, 3500, 'especes', '2026-12-13 04:52:35', '2026-12-18 03:52:35', '2026-12-18 03:52:35'),
(5, 5, 1, 7000, 'mtn_momo', '2026-12-15 04:52:35', '2026-12-18 03:52:35', '2026-12-18 03:52:35');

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
-- Table structure for table `produits`
--

CREATE TABLE `produits` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nom` varchar(255) NOT NULL,
  `categorie` varchar(255) NOT NULL,
  `prix_vente` int(10) UNSIGNED NOT NULL,
  `stock` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `seuil_alerte` int(10) UNSIGNED NOT NULL DEFAULT 5,
  `photo` varchar(255) DEFAULT NULL,
  `fournisseur_id` bigint(20) UNSIGNED DEFAULT NULL,
  `actif` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `produits`
--

INSERT INTO `produits` (`id`, `nom`, `categorie`, `prix_vente`, `stock`, `seuil_alerte`, `photo`, `fournisseur_id`, `actif`, `created_at`, `updated_at`) VALUES
(1, 'Eau minérale 1,5 L', 'boissons', 500, 14, 10, 'AkqYgcjBUIivW13k.jpg', 1, 1, '2026-12-13 02:23:20', '2026-12-18 03:52:35'),
(2, 'Jus de fruits 1 L', 'boissons', 1000, 7, 8, 'xUrV9sW8IWTlpFwM.jpg', 1, 1, '2026-12-13 02:23:20', '2026-12-18 03:52:34'),
(3, 'Boisson gazeuse 50 cl', 'boissons', 500, 35, 12, 'lzkwLWcGp5clwepy.jpg', 1, 1, '2026-12-13 02:23:20', '2026-12-18 03:52:34'),
(4, 'Riz 1 kg', 'alimentaire', 1000, 26, 10, 'zgusioGiTMDLCviR.jpg', 2, 1, '2026-12-13 02:23:20', '2026-12-18 03:52:35'),
(5, 'Sucre 1 kg', 'alimentaire', 1200, 7, 8, 'nMbDokSTel4PLpzP.jpg', 2, 1, '2026-12-13 02:23:20', '2026-12-18 03:52:34'),
(6, 'Huile 1 L', 'alimentaire', 1800, 7, 6, 'QVz6ET2TaQ7p0tKD.jpg', 2, 1, '2026-12-13 02:23:20', '2026-12-18 03:52:35'),
(7, 'Farine 1 kg', 'alimentaire', 900, 2, 8, '9iqf5eRhqEvKkDiZ.jpg', 2, 1, '2026-12-13 02:23:20', '2026-12-18 03:52:34'),
(8, 'Pâtes 500 g', 'alimentaire', 700, 8, 8, '1adP7xIlKAtqS5WF.jpg', 2, 1, '2026-12-13 02:23:20', '2026-12-18 03:52:35'),
(9, 'Savon de ménage', 'hygiene', 300, 29, 10, 'o1Ei1Btw9vPieJMf.jpg', 3, 1, '2026-12-13 02:23:20', '2026-12-18 03:52:35'),
(10, 'Lessive 500 g', 'hygiene', 1500, 3, 5, 'yTIF5yq0edFqxooo.jpg', 3, 1, '2026-12-13 02:23:20', '2026-12-18 03:52:34'),
(11, 'Dentifrice', 'hygiene', 1200, 4, 6, 'YCAElrstIXqju1dr.jpg', 3, 1, '2026-12-13 02:23:20', '2026-12-18 03:52:34'),
(12, 'Papier toilette', 'hygiene', 400, 11, 8, 'YB5rTXtJpTS0A7rE.jpg', 3, 1, '2026-12-13 02:23:20', '2026-12-18 03:52:35'),
(13, 'Piles AA (paire)', 'petits_articles', 500, 11, 6, '4GA2J4oQAChzmdy4.jpg', 3, 1, '2026-12-13 02:23:20', '2026-12-18 03:52:35'),
(14, 'Allumettes', 'petits_articles', 100, 53, 20, 'XiTAK7ypJfErKTWG.jpg', 3, 1, '2026-12-13 02:23:20', '2026-12-18 03:52:35'),
(15, 'Bougies (lot de 4)', 'petits_articles', 600, 2, 5, '7YhBDtGaYlfvCdkF.jpg', 3, 1, '2026-12-13 02:23:20', '2026-12-18 03:52:34'),
(16, 'Cahier 100 pages', 'petits_articles', 500, 14, 8, 'EVXXuv4Jg4iuG0xf.jpg', 3, 1, '2026-12-13 02:23:20', '2026-12-18 03:52:35'),
(17, 'Pain', 'alimentaire', 75, 83, 10, '8UbsQQQqVSLgioNG.jpg', 2, 1, '2026-12-13 12:14:56', '2026-12-18 03:52:35'),
(18, 'Pain', 'alimentaire', 75, 100, 10, NULL, 2, 0, '2026-12-13 12:19:29', '2026-12-18 03:52:34'),
(19, 'Sardines 125g', 'alimentaire', 400, 20, 5, 'x9CYsbqpX8sWyE1q.jpg', 2, 1, '2026-12-18 04:11:55', '2026-12-18 04:11:55'),
(20, 'Biscuits', 'alimentaire', 100, 10, 5, 'k2YG043zUnffMVmq.jpg', 2, 1, '2026-12-18 05:48:04', '2026-12-18 06:12:47');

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
  `role` varchar(255) NOT NULL DEFAULT 'vendeur',
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Gérant', 'gerant@boutique.cg', NULL, '$2y$12$CW.IezkABeZV8/8qNKlsNevMhUJRrvSdLxOPBQA5dQRjHnuQATDhG', 'gerant', NULL, '2026-12-13 02:23:19', '2026-12-13 02:23:19'),
(2, 'Vendeur', 'vendeur@boutique.cg', NULL, '$2y$12$aigRXsnzjSHb0xXkY5TDBO81AFn717xIkjeZnIQQOIF9u.Ru7T8.C', 'vendeur', NULL, '2026-12-13 02:23:19', '2026-12-13 02:23:19');

-- --------------------------------------------------------

--
-- Table structure for table `ventes`
--

CREATE TABLE `ventes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `client_id` bigint(20) UNSIGNED DEFAULT NULL,
  `date_vente` datetime NOT NULL,
  `total` int(10) UNSIGNED NOT NULL,
  `type_paiement` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ventes`
--

INSERT INTO `ventes` (`id`, `user_id`, `client_id`, `date_vente`, `total`, `type_paiement`, `created_at`, `updated_at`) VALUES
(1, 2, 4, '2026-12-13 14:41:20', 1000, 'comptant', '2026-12-13 13:41:20', '2026-12-13 13:41:20'),
(2, 2, 1, '2026-12-13 14:44:22', 500, 'credit', '2026-12-13 13:44:22', '2026-12-13 13:44:22'),
(3, 1, 6, '2026-12-13 14:55:58', 900, 'comptant', '2026-12-13 13:55:58', '2026-12-13 13:55:58'),
(4, 1, 7, '2026-12-14 07:08:05', 1800, 'comptant', '2026-12-14 06:08:05', '2026-12-14 06:08:05'),
(5, 2, 6, '2026-11-22 10:40:00', 3100, 'credit', '2026-11-22 09:40:00', '2026-11-22 09:40:00'),
(6, 2, NULL, '2026-11-24 13:41:00', 7900, 'comptant', '2026-11-24 12:41:00', '2026-11-24 12:41:00'),
(7, 2, 2, '2026-12-04 09:45:00', 10000, 'comptant', '2026-12-04 08:45:00', '2026-12-04 08:45:00'),
(8, 2, 5, '2026-11-22 18:15:00', 4000, 'comptant', '2026-11-22 17:15:00', '2026-11-22 17:15:00'),
(9, 2, NULL, '2026-12-15 08:15:00', 3500, 'comptant', '2026-12-15 07:15:00', '2026-12-15 07:15:00'),
(10, 2, NULL, '2026-11-22 08:56:00', 2100, 'comptant', '2026-11-22 07:56:00', '2026-11-22 07:56:00'),
(11, 1, NULL, '2026-11-27 19:22:00', 14200, 'comptant', '2026-11-27 18:22:00', '2026-11-27 18:22:00'),
(12, 1, NULL, '2026-12-06 12:50:00', 3500, 'comptant', '2026-12-06 11:50:00', '2026-12-06 11:50:00'),
(13, 1, 5, '2026-12-16 15:26:00', 3400, 'credit', '2026-12-16 14:26:00', '2026-12-16 14:26:00'),
(14, 1, NULL, '2026-12-12 10:29:00', 6800, 'comptant', '2026-12-12 09:29:00', '2026-12-12 09:29:00'),
(15, 1, 7, '2026-11-26 19:19:00', 3300, 'credit', '2026-11-26 18:19:00', '2026-11-26 18:19:00'),
(16, 2, NULL, '2026-12-05 08:40:00', 300, 'comptant', '2026-12-05 07:40:00', '2026-12-05 07:40:00'),
(17, 2, 5, '2026-12-03 19:42:00', 700, 'comptant', '2026-12-03 18:42:00', '2026-12-03 18:42:00'),
(18, 2, NULL, '2026-12-01 09:23:00', 2400, 'comptant', '2026-12-01 08:23:00', '2026-12-01 08:23:00'),
(19, 2, NULL, '2026-11-22 18:52:00', 9600, 'comptant', '2026-11-22 17:52:00', '2026-11-22 17:52:00'),
(20, 2, NULL, '2026-11-21 13:03:00', 9100, 'comptant', '2026-11-21 12:03:00', '2026-11-21 12:03:00'),
(21, 2, NULL, '2026-11-25 08:40:00', 1600, 'comptant', '2026-11-25 07:40:00', '2026-11-25 07:40:00'),
(22, 2, NULL, '2026-12-02 15:44:00', 2000, 'comptant', '2026-12-02 14:44:00', '2026-12-02 14:44:00'),
(23, 2, NULL, '2026-12-15 18:27:00', 2800, 'comptant', '2026-12-15 17:27:00', '2026-12-15 17:27:00'),
(24, 2, NULL, '2026-11-20 13:27:00', 500, 'comptant', '2026-11-20 12:27:00', '2026-11-20 12:27:00'),
(25, 1, NULL, '2026-11-24 10:07:00', 6700, 'comptant', '2026-11-24 09:07:00', '2026-11-24 09:07:00'),
(26, 2, 1, '2026-11-22 18:38:00', 2000, 'credit', '2026-11-22 17:38:00', '2026-11-22 17:38:00'),
(27, 2, 4, '2026-12-11 11:37:00', 2400, 'comptant', '2026-12-11 10:37:00', '2026-12-11 10:37:00'),
(28, 2, 1, '2026-11-30 19:22:00', 3000, 'credit', '2026-11-30 18:22:00', '2026-11-30 18:22:00'),
(29, 1, NULL, '2026-12-01 10:34:00', 3675, 'comptant', '2026-12-01 09:34:00', '2026-12-01 09:34:00'),
(30, 2, NULL, '2026-12-03 19:47:00', 10800, 'comptant', '2026-12-03 18:47:00', '2026-12-03 18:47:00'),
(31, 1, 7, '2026-11-19 13:15:00', 5900, 'comptant', '2026-11-19 12:15:00', '2026-11-19 12:15:00'),
(32, 1, 1, '2026-11-28 17:38:00', 2225, 'credit', '2026-11-28 16:38:00', '2026-11-28 16:38:00'),
(33, 2, 2, '2026-12-10 11:36:00', 2900, 'comptant', '2026-12-10 10:36:00', '2026-12-10 10:36:00'),
(34, 2, 5, '2026-12-10 17:24:00', 2300, 'comptant', '2026-12-10 16:24:00', '2026-12-10 16:24:00'),
(35, 2, 6, '2026-12-06 13:45:00', 2900, 'credit', '2026-12-06 12:45:00', '2026-12-06 12:45:00'),
(36, 2, 5, '2026-12-07 18:57:00', 8300, 'credit', '2026-12-07 17:57:00', '2026-12-07 17:57:00'),
(37, 1, 3, '2026-12-07 10:57:00', 2400, 'credit', '2026-12-07 09:57:00', '2026-12-07 09:57:00'),
(38, 2, NULL, '2026-12-03 11:49:00', 3600, 'comptant', '2026-12-03 10:49:00', '2026-12-03 10:49:00'),
(39, 2, 3, '2026-12-12 19:35:00', 8600, 'comptant', '2026-12-12 18:35:00', '2026-12-12 18:35:00'),
(40, 2, 1, '2026-12-07 16:45:00', 6400, 'credit', '2026-12-07 15:45:00', '2026-12-07 15:45:00'),
(41, 2, NULL, '2026-12-08 17:22:00', 225, 'comptant', '2026-12-08 16:22:00', '2026-12-08 16:22:00'),
(42, 1, NULL, '2026-12-11 12:09:00', 4100, 'comptant', '2026-12-11 11:09:00', '2026-12-11 11:09:00'),
(43, 2, 7, '2026-12-06 12:45:00', 1950, 'credit', '2026-12-06 11:45:00', '2026-12-06 11:45:00'),
(44, 1, 4, '2026-12-18 04:52:35', 2350, 'credit', '2026-12-18 03:52:35', '2026-12-18 03:52:35'),
(45, 2, NULL, '2026-11-19 14:50:00', 200, 'comptant', '2026-11-19 13:50:00', '2026-11-19 13:50:00'),
(46, 2, 4, '2026-12-03 12:11:00', 4100, 'credit', '2026-12-03 11:11:00', '2026-12-03 11:11:00'),
(47, 2, 3, '2026-12-12 09:59:00', 5100, 'credit', '2026-12-12 08:59:00', '2026-12-12 08:59:00'),
(48, 2, 6, '2026-12-15 09:08:00', 550, 'credit', '2026-12-15 08:08:00', '2026-12-15 08:08:00'),
(49, 1, 1, '2026-12-13 17:12:00', 2000, 'comptant', '2026-12-13 16:12:00', '2026-12-13 16:12:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `fournisseurs`
--
ALTER TABLE `fournisseurs`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `ligne_ventes`
--
ALTER TABLE `ligne_ventes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ligne_ventes_vente_id_foreign` (`vente_id`),
  ADD KEY `ligne_ventes_produit_id_foreign` (`produit_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `paiements`
--
ALTER TABLE `paiements`
  ADD PRIMARY KEY (`id`),
  ADD KEY `paiements_client_id_foreign` (`client_id`),
  ADD KEY `paiements_user_id_foreign` (`user_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `produits`
--
ALTER TABLE `produits`
  ADD PRIMARY KEY (`id`),
  ADD KEY `produits_fournisseur_id_foreign` (`fournisseur_id`);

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
-- Indexes for table `ventes`
--
ALTER TABLE `ventes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ventes_user_id_foreign` (`user_id`),
  ADD KEY `ventes_client_id_foreign` (`client_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `fournisseurs`
--
ALTER TABLE `fournisseurs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ligne_ventes`
--
ALTER TABLE `ligne_ventes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=111;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `paiements`
--
ALTER TABLE `paiements`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `produits`
--
ALTER TABLE `produits`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `ventes`
--
ALTER TABLE `ventes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `ligne_ventes`
--
ALTER TABLE `ligne_ventes`
  ADD CONSTRAINT `ligne_ventes_produit_id_foreign` FOREIGN KEY (`produit_id`) REFERENCES `produits` (`id`),
  ADD CONSTRAINT `ligne_ventes_vente_id_foreign` FOREIGN KEY (`vente_id`) REFERENCES `ventes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `paiements`
--
ALTER TABLE `paiements`
  ADD CONSTRAINT `paiements_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`),
  ADD CONSTRAINT `paiements_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `produits`
--
ALTER TABLE `produits`
  ADD CONSTRAINT `produits_fournisseur_id_foreign` FOREIGN KEY (`fournisseur_id`) REFERENCES `fournisseurs` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `ventes`
--
ALTER TABLE `ventes`
  ADD CONSTRAINT `ventes_client_id_foreign` FOREIGN KEY (`client_id`) REFERENCES `clients` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `ventes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
