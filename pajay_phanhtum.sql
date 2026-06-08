-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jun 08, 2026 at 08:39 AM
-- Server version: 5.7.40
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pajay_phanhtum`
--

-- --------------------------------------------------------

--
-- Table structure for table `api_tokens`
--

DROP TABLE IF EXISTS `api_tokens`;
CREATE TABLE IF NOT EXISTS `api_tokens` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token_hash` char(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `api_tokens_token_hash_unique` (`token_hash`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `api_tokens`
--

INSERT INTO `api_tokens` (`id`, `name`, `token_hash`, `last_used_at`, `created_at`) VALUES
(1, 'default-local-token', '0a483863f2f26b9e179594dfc0c97c07ae57c1d10ea8644e81156d2336b6e23d', '2026-06-03 09:19:36', '2026-06-03 09:19:01');

-- --------------------------------------------------------

--
-- Table structure for table `pajay_entries`
--

DROP TABLE IF EXISTS `pajay_entries`;
CREATE TABLE IF NOT EXISTS `pajay_entries` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `record_no` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pajay_riel` decimal(14,2) NOT NULL DEFAULT '0.00',
  `pajay_dollar` decimal(14,2) NOT NULL DEFAULT '0.00',
  `aba_riel` decimal(14,2) NOT NULL DEFAULT '0.00',
  `aba_dollar` decimal(14,2) NOT NULL DEFAULT '0.00',
  `staff_name` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date` date NOT NULL,
  `other` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pajay_entries_record_no_unique` (`record_no`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pajay_entries`
--

INSERT INTO `pajay_entries` (`id`, `record_no`, `name`, `pajay_riel`, `pajay_dollar`, `aba_riel`, `aba_dollar`, `staff_name`, `date`, `other`, `created_at`, `updated_at`) VALUES
(1, 'P001', 'Administrator', '0.00', '10.00', '0.00', '50.00', 'NA LYHUO', '2026-06-03', 'Main account', '2026-06-04 01:50:15', '2026-06-06 15:19:59'),
(2, 'P002', 'Pajay Staff', '0.00', '0.00', '0.00', '0.00', 'Pajay Staff', '2026-06-03', 'Wat Panhathum', '2026-06-04 01:50:15', NULL),
(4, 'P003', 'na lyhuo', '0.00', '0.00', '0.00', '0.00', 'NA LYHUO', '2026-06-03', '', '2026-06-03 16:25:17', '2026-06-03 16:29:30'),
(5, 'P004', 'na lyhuo', '0.00', '0.00', '0.00', '0.00', 'ធម្មបញ្ញា', '2026-06-03', '', '2026-06-03 16:43:05', NULL),
(6, 'P005', 'x', '0.00', '0.00', '0.00', '0.00', 'Pajay Staff', '2026-06-03', '', '2026-06-03 16:43:18', NULL),
(7, 'P006', '10', '1.00', '0.00', '0.00', '0.00', 'NA LYHUO', '2026-06-04', '1', '2026-06-04 01:50:32', NULL),
(8, 'P007', 'na lyhuo', '1000.00', '0.00', '0.00', '0.00', 'Pajay Staff', '2026-06-04', '11', '2026-06-04 06:20:20', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pajay_records`
--

DROP TABLE IF EXISTS `pajay_records`;
CREATE TABLE IF NOT EXISTS `pajay_records` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `location` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('online','warning','offline') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'online',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pajay_records`
--

INSERT INTO `pajay_records` (`id`, `name`, `location`, `category`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Morning Offering', 'Main Hall', 'Daily Pajay', 'online', '2026-06-03 09:19:01', NULL),
(2, 'Temple Maintenance', 'Wat Panhathum', 'Community Support', 'warning', '2026-06-03 09:19:01', NULL),
(3, 'Ceremony Fund', 'Ceremony Office', 'Event Pajay', 'offline', '2026-06-03 09:19:01', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `pajay_users`
--

DROP TABLE IF EXISTS `pajay_users`;
CREATE TABLE IF NOT EXISTS `pajay_users` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_no` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone_number` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `other` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pajay_users_user_no_unique` (`user_no`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pajay_users`
--

INSERT INTO `pajay_users` (`id`, `user_no`, `name`, `phone_number`, `other`, `created_at`, `updated_at`) VALUES
(1, 'U001', 'NA LYHUO', '010 000 000', 'Main account', '2026-06-03 09:40:14', '2026-06-03 16:27:47'),
(2, 'U002', 'Pajay Staff', '010 111 222', 'Wat Panhathum', '2026-06-03 09:40:14', NULL),
(3, 'U003', 'ធម្មបញ្ញា', '1', '', '2026-06-03 16:41:42', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `remember_tokens`
--

DROP TABLE IF EXISTS `remember_tokens`;
CREATE TABLE IF NOT EXISTS `remember_tokens` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int(10) UNSIGNED NOT NULL,
  `selector` char(24) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token_hash` char(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `remember_tokens_selector_unique` (`selector`),
  KEY `remember_tokens_user_id_index` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin@example.com', '$2y$10$5Pu4cAYo7Sufr7y/jtjdgOoL4cOZbaPz6zk2Fc3Okhwr6.grzgc1C', '2026-06-03 09:19:01', NULL);

--
-- Constraints for dumped tables
--

--
-- Constraints for table `remember_tokens`
--
ALTER TABLE `remember_tokens`
  ADD CONSTRAINT `remember_tokens_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
