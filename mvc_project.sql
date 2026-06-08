-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jun 08, 2026 at 08:40 AM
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
-- Database: `mvc_project`
--

-- --------------------------------------------------------

--
-- Table structure for table `branches`
--

DROP TABLE IF EXISTS `branches`;
CREATE TABLE IF NOT EXISTS `branches` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remark` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `branches`
--

INSERT INTO `branches` (`id`, `code`, `name`, `location`, `remark`, `created_at`, `updated_at`) VALUES
(1, 'BKK', 'Bangkok', '', '', '2026-05-26 06:30:23', '2026-05-26 15:10:37'),
(2, 'CNX', 'Chiang Mai', '', '', '2026-05-26 06:30:23', '2026-05-26 15:10:44'),
(3, 'HKT', 'Phuket', '', '', '2026-05-26 06:30:23', '2026-05-26 15:10:50'),
(4, 'KOR', 'Korat', '', '', '2026-05-26 06:30:23', '2026-05-26 15:11:01'),
(5, 'PTE', 'Pattaya', '', '', '2026-05-26 06:30:23', '2026-05-26 15:10:55');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

DROP TABLE IF EXISTS `comments`;
CREATE TABLE IF NOT EXISTS `comments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `post_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `post_id` (`post_id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

DROP TABLE IF EXISTS `posts`;
CREATE TABLE IF NOT EXISTS `posts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `printers`
--

DROP TABLE IF EXISTS `printers`;
CREATE TABLE IF NOT EXISTS `printers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `driver_info` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `monitor_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `snmp_community` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'public',
  `type` enum('HO','Branch') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Branch',
  `branch_code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `branch_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ip` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('Online','Offline','Printing','Idle','Error','Out of paper','Low toner','Paper jam','Maintenance') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Idle',
  `is_print_active` tinyint(1) DEFAULT '1',
  `toner_level` tinyint(3) UNSIGNED DEFAULT NULL,
  `current_paper_count` int(10) UNSIGNED DEFAULT NULL,
  `is_web_portal_ok` tinyint(1) NOT NULL DEFAULT '0',
  `last_ping_at` timestamp NULL DEFAULT NULL,
  `print_config` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`),
  KEY `idx_branch_code` (`branch_code`),
  KEY `idx_type` (`type`),
  KEY `idx_code` (`code`),
  KEY `idx_print_active` (`is_print_active`)
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `printers`
--

INSERT INTO `printers` (`id`, `code`, `name`, `model`, `driver_info`, `monitor_url`, `snmp_community`, `type`, `branch_code`, `branch_name`, `location`, `ip`, `status`, `is_print_active`, `toner_level`, `current_paper_count`, `is_web_portal_ok`, `last_ping_at`, `print_config`, `created_at`, `updated_at`) VALUES
(1, 'HO-PRN-01', 'HO Front Desk', NULL, NULL, NULL, 'public', 'HO', 'HO', 'Head Office', 'Head Office Reception', '192.168.10.21', 'Offline', 1, NULL, NULL, 0, '2026-06-06 12:07:25', NULL, '2026-05-26 06:30:23', '2026-06-06 12:07:25'),
(2, 'HO-PRN-02', 'HO Accounting', NULL, NULL, NULL, 'public', 'HO', 'HO', 'Head Office', 'Head Office Accounting', '192.168.10.22', 'Offline', 1, NULL, NULL, 0, '2026-06-06 12:07:26', NULL, '2026-05-26 06:30:23', '2026-06-06 12:07:26'),
(3, 'HO-PRN-03', 'HO Warehouse Label', NULL, NULL, NULL, 'public', 'HO', 'HO', 'Head Office', 'Head Office Warehouse', '192.168.10.23', 'Offline', 1, NULL, NULL, 0, '2026-06-06 12:07:26', NULL, '2026-05-26 06:30:23', '2026-06-06 12:07:26'),
(4, 'BR-PRN-01', 'Branch Counter', NULL, NULL, NULL, 'public', 'Branch', 'BKK', 'Bangkok', 'Bangkok Branch Counter', '192.168.20.34', 'Offline', 1, NULL, NULL, 0, '2026-06-05 01:46:20', NULL, '2026-05-26 06:30:23', '2026-06-05 01:46:20'),
(5, 'BR-PRN-02', 'Branch Back Office', '', '', '', 'public', 'Branch', 'BKK', 'Bangkok', 'Bangkok Branch Back Office', '192.168.20.32', 'Offline', 1, NULL, NULL, 0, '2026-06-05 01:46:21', NULL, '2026-05-26 06:30:23', '2026-06-05 01:46:21'),
(6, 'BR-PRN-03', 'Branch Label Printer', '', '', '', '', 'Branch', 'CNX', 'Chiang Mai', 'Chiang Mai Branch Stock Room', '172.20.10.4', 'Offline', 1, NULL, NULL, 0, '2026-06-06 11:59:49', NULL, '2026-05-26 06:30:23', '2026-06-06 11:59:49'),
(7, 'BR-PRN-04', 'Phuket Service Printer', NULL, NULL, NULL, 'public', 'Branch', 'HKT', 'Phuket', 'Phuket Branch Service Desk', '192.168.30.41', 'Offline', 1, NULL, NULL, 0, '2026-06-05 02:27:43', NULL, '2026-05-26 06:30:23', '2026-06-05 02:27:43'),
(8, 'BR-PRN-05', 'Korat Office Printer', '', '', '', 'public', 'Branch', 'KOR', 'Korat', 'Korat Branch Office', '157.10.72.9', 'Offline', 1, NULL, NULL, 0, '2026-06-05 01:46:23', NULL, '2026-05-26 06:30:23', '2026-06-05 01:46:23'),
(9, 'BR-PRN-06', 'Pattaya Counter Printer', NULL, NULL, NULL, 'public', 'Branch', 'PTE', 'Pattaya', 'Pattaya Branch Counter', '192.168.50.61', 'Offline', 1, NULL, NULL, 0, '2026-06-05 02:51:14', NULL, '2026-05-26 06:30:23', '2026-06-05 02:51:14'),
(10, 'BR-PRN-010', 'Phuket Service Printer', NULL, NULL, NULL, 'public', 'Branch', 'BKK', 'Bangkok', 'Phuket Branch Service Desk', '192.168.30.41', 'Offline', 1, NULL, NULL, 0, '2026-06-05 04:24:41', NULL, '2026-05-26 06:30:23', '2026-06-05 04:24:41'),
(11, 'TEST-WEB-01', 'Facebook URL Monitor Test', 'URL Test Target', '', 'https://www.thaihuot.com/', '', 'HO', 'HO', 'Head Office', 'Monitor Test', '157.10.72.3', 'Online', 1, NULL, NULL, 1, '2026-06-08 03:12:54', NULL, '2026-05-26 15:55:58', '2026-06-08 03:12:54');

-- --------------------------------------------------------

--
-- Table structure for table `printer_attachments`
--

DROP TABLE IF EXISTS `printer_attachments`;
CREATE TABLE IF NOT EXISTS `printer_attachments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `printer_id` int(11) NOT NULL,
  `attachment_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_path` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `original_filename` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `file_size` int(11) DEFAULT NULL,
  `file_type` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `upload_order` int(11) DEFAULT '0',
  `is_primary` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_printer_id` (`printer_id`),
  KEY `idx_is_primary` (`is_primary`),
  KEY `idx_printer_primary` (`printer_id`,`is_primary`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `printer_logs`
--

DROP TABLE IF EXISTS `printer_logs`;
CREATE TABLE IF NOT EXISTS `printer_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `printer_id` int(11) NOT NULL,
  `status` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ping_ms` int(10) UNSIGNED DEFAULT NULL,
  `paper_count_recorded` int(10) UNSIGNED DEFAULT NULL,
  `web_portal_status` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `error_message` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_printer_logs_printer` (`printer_id`),
  KEY `idx_printer_logs_status` (`status`),
  KEY `idx_printer_logs_created_at` (`created_at`)
) ENGINE=MyISAM AUTO_INCREMENT=415 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `printer_logs`
--

INSERT INTO `printer_logs` (`id`, `printer_id`, `status`, `ping_ms`, `paper_count_recorded`, `web_portal_status`, `error_message`, `created_at`) VALUES
(1, 4, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 15:46:58'),
(2, 10, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 15:47:00'),
(3, 5, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 15:47:01'),
(4, 6, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 15:47:03'),
(5, 7, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 15:47:04'),
(6, 8, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 15:47:06'),
(7, 9, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 15:47:07'),
(8, 1, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 15:47:09'),
(9, 2, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 15:47:10'),
(10, 3, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 15:47:12'),
(11, 4, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:00:15'),
(12, 10, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:00:16'),
(13, 5, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:00:18'),
(14, 6, 'Offline', NULL, NULL, 'Reachable', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:00:19'),
(15, 7, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:00:20'),
(16, 8, 'Offline', NULL, NULL, 'Reachable', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:00:21'),
(17, 9, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:00:23'),
(18, 1, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:00:24'),
(19, 2, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:00:26'),
(20, 3, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:00:27'),
(21, 11, 'Online', 101, 500, 'Reachable', '', '2026-05-26 16:00:27'),
(22, 4, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:01:31'),
(23, 10, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:01:33'),
(24, 5, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:01:34'),
(25, 6, 'Offline', NULL, NULL, 'Reachable', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:01:35'),
(26, 7, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:01:37'),
(27, 8, 'Offline', NULL, NULL, 'Reachable', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:01:37'),
(28, 9, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:01:39'),
(29, 1, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:01:40'),
(30, 2, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:01:42'),
(31, 3, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:01:44'),
(32, 11, 'Online', 133, 500, 'Reachable', '', '2026-05-26 16:01:44'),
(33, 4, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:02:28'),
(34, 10, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:02:30'),
(35, 5, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:02:31'),
(36, 6, 'Offline', NULL, NULL, 'Reachable', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:02:32'),
(37, 7, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:02:34'),
(38, 8, 'Offline', NULL, NULL, 'Reachable', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:02:34'),
(39, 9, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:02:36'),
(40, 1, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:02:38'),
(41, 2, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:02:39'),
(42, 3, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:02:41'),
(43, 11, 'Online', 77, 500, 'Reachable', '', '2026-05-26 16:02:41'),
(44, 4, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:02:55'),
(45, 10, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:02:56'),
(46, 5, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:02:58'),
(47, 6, 'Offline', NULL, NULL, 'Reachable', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:02:59'),
(48, 7, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:03:00'),
(49, 8, 'Offline', NULL, NULL, 'Reachable', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:03:01'),
(50, 9, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:03:03'),
(51, 1, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:03:04'),
(52, 2, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:03:06'),
(53, 3, 'Offline', NULL, NULL, 'Down', 'A connection attempt failed because the connected party did not properly respond after a period of time, or established connection failed because connected host has failed to respond.\r\n', '2026-05-26 16:03:07'),
(54, 11, 'Online', 77, 500, 'Reachable', '', '2026-05-26 16:03:07'),
(55, 4, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:10:00'),
(56, 10, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:10:02'),
(57, 5, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:10:05'),
(58, 6, 'Online', 1, NULL, 'Reachable', '', '2026-05-26 16:10:06'),
(59, 7, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:10:08'),
(60, 8, 'Online', 61, NULL, 'Reachable', '', '2026-05-26 16:10:09'),
(61, 9, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:10:12'),
(62, 1, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:10:14'),
(63, 2, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:10:17'),
(64, 3, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:10:19'),
(65, 11, 'Online', 64, 500, 'Reachable', '', '2026-05-26 16:10:20'),
(66, 4, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:10:24'),
(67, 10, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:10:26'),
(68, 5, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:10:29'),
(69, 6, 'Online', 1, NULL, 'Reachable', '', '2026-05-26 16:10:30'),
(70, 7, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:10:32'),
(71, 8, 'Online', 72, NULL, 'Reachable', '', '2026-05-26 16:10:33'),
(72, 9, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:10:36'),
(73, 1, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:10:38'),
(74, 2, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:10:41'),
(75, 3, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:10:43'),
(76, 11, 'Online', 79, 500, 'Reachable', '', '2026-05-26 16:10:44'),
(77, 4, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:10:49'),
(78, 10, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:10:51'),
(79, 5, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:10:54'),
(80, 6, 'Online', 1, NULL, 'Reachable', '', '2026-05-26 16:10:55'),
(81, 7, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:10:57'),
(82, 8, 'Online', 57, NULL, 'Reachable', '', '2026-05-26 16:10:58'),
(83, 9, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:11:00'),
(84, 1, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:11:03'),
(85, 2, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:11:05'),
(86, 3, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:11:08'),
(87, 11, 'Online', 80, 500, 'Reachable', '', '2026-05-26 16:11:09'),
(88, 4, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:11:12'),
(89, 10, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:11:15'),
(90, 5, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:11:17'),
(91, 6, 'Online', 1, NULL, 'Reachable', '', '2026-05-26 16:11:18'),
(92, 7, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:11:21'),
(93, 8, 'Offline', NULL, NULL, 'Reachable', 'Ping did not receive a reply.', '2026-05-26 16:11:22'),
(94, 9, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:11:25'),
(95, 1, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:11:27'),
(96, 2, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:11:30'),
(97, 3, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:11:32'),
(98, 11, 'Online', 23, 500, 'Reachable', '', '2026-05-26 16:11:33'),
(99, 4, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:11:37'),
(100, 10, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:11:39'),
(101, 5, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:11:42'),
(102, 6, 'Online', 1, NULL, 'Reachable', '', '2026-05-26 16:11:43'),
(103, 7, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:11:45'),
(104, 8, 'Offline', NULL, NULL, 'Reachable', 'Ping did not receive a reply.', '2026-05-26 16:11:47'),
(105, 9, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:11:49'),
(106, 1, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:11:52'),
(107, 2, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:11:54'),
(108, 3, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:11:57'),
(109, 11, 'Online', 62, 500, 'Reachable', '', '2026-05-26 16:11:58'),
(110, 4, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:12:01'),
(111, 10, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:12:04'),
(112, 5, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:12:06'),
(113, 6, 'Online', 1, NULL, 'Reachable', '', '2026-05-26 16:12:08'),
(114, 7, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:12:12'),
(115, 8, 'Offline', NULL, NULL, 'Reachable', 'Ping did not receive a reply.', '2026-05-26 16:12:15'),
(116, 9, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:12:17'),
(117, 1, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:12:19'),
(118, 2, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:12:22'),
(119, 3, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:12:24'),
(120, 11, 'Online', 71, 500, 'Reachable', '', '2026-05-26 16:12:25'),
(121, 4, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:13:01'),
(122, 10, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:13:04'),
(123, 5, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:13:06'),
(124, 6, 'Online', 1, NULL, 'Reachable', '', '2026-05-26 16:13:07'),
(125, 7, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:13:10'),
(126, 8, 'Offline', NULL, NULL, 'Reachable', 'Ping did not receive a reply.', '2026-05-26 16:13:11'),
(127, 9, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:13:14'),
(128, 1, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:13:16'),
(129, 2, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:13:19'),
(130, 3, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:13:21'),
(131, 11, 'Online', 69, 500, 'Reachable', '', '2026-05-26 16:13:22'),
(132, 4, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:14:01'),
(133, 10, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:14:04'),
(134, 5, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:14:06'),
(135, 6, 'Online', 1, NULL, 'Reachable', '', '2026-05-26 16:14:07'),
(136, 7, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:14:10'),
(137, 8, 'Offline', NULL, NULL, 'Reachable', 'Ping did not receive a reply.', '2026-05-26 16:14:11'),
(138, 9, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:14:14'),
(139, 1, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:14:17'),
(140, 2, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:14:20'),
(141, 3, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:14:22'),
(142, 11, 'Online', 63, 500, 'Reachable', '', '2026-05-26 16:14:23'),
(143, 4, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:15:01'),
(144, 10, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:15:03'),
(145, 5, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:15:05'),
(146, 6, 'Online', 1, NULL, 'Reachable', '', '2026-05-26 16:15:06'),
(147, 7, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:15:08'),
(148, 8, 'Offline', NULL, NULL, 'Reachable', 'Ping did not receive a reply.', '2026-05-26 16:15:09'),
(149, 9, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:15:11'),
(150, 1, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:15:13'),
(151, 2, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:15:15'),
(152, 3, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:15:17'),
(153, 11, 'Online', 43, 500, 'Reachable', '', '2026-05-26 16:15:18'),
(154, 4, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:16:01'),
(155, 10, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:16:03'),
(156, 5, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:16:05'),
(157, 6, 'Online', 1, NULL, 'Reachable', '', '2026-05-26 16:16:06'),
(158, 7, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:16:08'),
(159, 8, 'Offline', NULL, NULL, 'Reachable', 'Ping did not receive a reply.', '2026-05-26 16:16:09'),
(160, 9, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:16:11'),
(161, 1, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:16:13'),
(162, 2, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:16:15'),
(163, 3, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:16:17'),
(164, 11, 'Online', 26, 500, 'Reachable', '', '2026-05-26 16:16:18'),
(165, 4, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:17:01'),
(166, 10, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:17:03'),
(167, 5, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:17:05'),
(168, 6, 'Online', 1, NULL, 'Reachable', '', '2026-05-26 16:17:06'),
(169, 7, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:17:08'),
(170, 8, 'Offline', NULL, NULL, 'Reachable', 'Ping did not receive a reply.', '2026-05-26 16:17:09'),
(171, 9, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:17:11'),
(172, 1, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:17:13'),
(173, 2, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:17:15'),
(174, 3, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:17:17'),
(175, 11, 'Online', 43, 500, 'Reachable', '', '2026-05-26 16:17:18'),
(176, 4, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:18:00'),
(177, 10, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:18:02'),
(178, 5, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:18:04'),
(179, 6, 'Online', 1, NULL, 'Reachable', '', '2026-05-26 16:18:05'),
(180, 7, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:18:07'),
(181, 8, 'Offline', NULL, NULL, 'Reachable', 'Ping did not receive a reply.', '2026-05-26 16:18:08'),
(182, 9, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:18:10'),
(183, 1, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:18:12'),
(184, 2, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:18:14'),
(185, 3, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:18:16'),
(186, 11, 'Online', 65, 500, 'Reachable', '', '2026-05-26 16:18:17'),
(187, 4, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:20:53'),
(188, 10, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:20:55'),
(189, 5, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:20:57'),
(190, 6, 'Online', 1, NULL, 'Reachable', '', '2026-05-26 16:20:58'),
(191, 7, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:21:00'),
(192, 8, 'Offline', NULL, NULL, 'Reachable', 'Ping did not receive a reply.', '2026-05-26 16:21:01'),
(193, 9, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:21:03'),
(194, 1, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:21:05'),
(195, 2, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:21:07'),
(196, 3, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:21:09'),
(197, 11, 'Online', 76, 500, 'Reachable', '', '2026-05-26 16:21:10'),
(198, 4, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:25:54'),
(199, 10, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:25:56'),
(200, 5, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:25:58'),
(201, 6, 'Online', 1, NULL, 'Reachable', '', '2026-05-26 16:25:59'),
(202, 7, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:26:01'),
(203, 8, 'Offline', NULL, NULL, 'Reachable', 'Ping did not receive a reply.', '2026-05-26 16:26:02'),
(204, 9, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:26:04'),
(205, 1, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:26:06'),
(206, 2, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:26:08'),
(207, 3, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:26:10'),
(208, 11, 'Online', 55, 500, 'Reachable', '', '2026-05-26 16:26:11'),
(209, 4, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:26:22'),
(210, 10, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:26:24'),
(211, 5, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:26:26'),
(212, 6, 'Online', 1, NULL, 'Reachable', '', '2026-05-26 16:26:28'),
(213, 7, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:26:29'),
(214, 8, 'Offline', NULL, NULL, 'Reachable', 'Ping did not receive a reply.', '2026-05-26 16:26:30'),
(215, 9, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:26:32'),
(216, 1, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:26:34'),
(217, 2, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:26:36'),
(218, 3, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:26:38'),
(219, 11, 'Online', 17, 500, 'Reachable', '', '2026-05-26 16:26:39'),
(220, 4, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:27:22'),
(221, 10, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:27:24'),
(222, 5, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:27:26'),
(223, 6, 'Online', 1, NULL, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-05-26 16:27:27'),
(224, 7, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:27:29'),
(225, 8, 'Offline', NULL, NULL, 'Reachable', 'Ping did not receive a reply.', '2026-05-26 16:27:30'),
(226, 9, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:27:32'),
(227, 1, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:27:34'),
(228, 2, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:27:36'),
(229, 3, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:27:38'),
(230, 11, 'Online', 23, 500, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-05-26 16:27:39'),
(231, 4, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:28:22'),
(232, 10, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:28:24'),
(233, 5, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:28:26'),
(234, 6, 'Online', 1, NULL, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-05-26 16:28:27'),
(235, 7, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:28:29'),
(236, 8, 'Offline', NULL, NULL, 'Reachable', 'Ping did not receive a reply.', '2026-05-26 16:28:30'),
(237, 9, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:28:32'),
(238, 1, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:28:34'),
(239, 2, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:28:36'),
(240, 3, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:28:38'),
(241, 11, 'Online', 17, 500, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-05-26 16:28:39'),
(242, 4, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:29:22'),
(243, 10, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:29:24'),
(244, 5, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:29:26'),
(245, 6, 'Online', 1, NULL, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-05-26 16:29:27'),
(246, 7, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:29:29'),
(247, 8, 'Offline', NULL, NULL, 'Reachable', 'Ping did not receive a reply.', '2026-05-26 16:29:30'),
(248, 9, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:29:32'),
(249, 1, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:29:34'),
(250, 2, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:29:36'),
(251, 3, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:29:38'),
(252, 11, 'Online', 71, 500, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-05-26 16:29:39'),
(253, 4, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:30:22'),
(254, 10, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:30:24'),
(255, 5, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:30:26'),
(256, 6, 'Online', 1, NULL, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-05-26 16:30:27'),
(257, 7, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:30:29'),
(258, 8, 'Offline', NULL, NULL, 'Reachable', 'Ping did not receive a reply.', '2026-05-26 16:30:30'),
(259, 9, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:30:32'),
(260, 1, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:30:34'),
(261, 2, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:30:36'),
(262, 3, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:30:38'),
(263, 11, 'Online', 88, 500, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-05-26 16:30:39'),
(264, 4, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:31:22'),
(265, 10, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:31:24'),
(266, 5, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:31:26'),
(267, 6, 'Online', 1, NULL, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-05-26 16:31:27'),
(268, 7, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:31:29'),
(269, 8, 'Offline', NULL, NULL, 'Reachable', 'Ping did not receive a reply.', '2026-05-26 16:31:30'),
(270, 9, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:31:32'),
(271, 1, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:31:34'),
(272, 2, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:31:36'),
(273, 3, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:31:38'),
(274, 11, 'Online', 46, 500, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-05-26 16:31:39'),
(275, 4, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:32:22'),
(276, 10, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:32:24'),
(277, 5, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:32:26'),
(278, 6, 'Online', 1, NULL, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-05-26 16:32:27'),
(279, 7, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:32:29'),
(280, 8, 'Offline', NULL, NULL, 'Reachable', 'Ping did not receive a reply.', '2026-05-26 16:32:30'),
(281, 9, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:32:32'),
(282, 1, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:32:34'),
(283, 2, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:32:36'),
(284, 3, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:32:38'),
(285, 11, 'Online', 51, 500, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-05-26 16:32:39'),
(286, 4, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:33:21'),
(287, 10, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:33:23'),
(288, 5, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:33:25'),
(289, 6, 'Online', 1, NULL, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-05-26 16:33:26'),
(290, 7, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:33:28'),
(291, 8, 'Offline', NULL, NULL, 'Reachable', 'Ping did not receive a reply.', '2026-05-26 16:33:29'),
(292, 9, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:33:31'),
(293, 1, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:33:33'),
(294, 2, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:33:35'),
(295, 3, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:33:37'),
(296, 11, 'Online', 32, 500, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-05-26 16:33:38'),
(297, 4, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:33:43'),
(298, 10, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:33:45'),
(299, 5, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:33:47'),
(300, 6, 'Online', 1, NULL, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-05-26 16:33:48'),
(301, 7, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:33:50'),
(302, 8, 'Offline', NULL, NULL, 'Reachable', 'Ping did not receive a reply.', '2026-05-26 16:33:51'),
(303, 9, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:33:53'),
(304, 1, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:33:55'),
(305, 2, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:33:57'),
(306, 3, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:33:59'),
(307, 11, 'Online', 133, 500, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-05-26 16:34:00'),
(308, 4, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:34:04'),
(309, 10, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:34:06'),
(310, 5, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:34:08'),
(311, 6, 'Online', 1, NULL, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-05-26 16:34:09'),
(312, 7, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:34:11'),
(313, 8, 'Offline', NULL, NULL, 'Reachable', 'Ping did not receive a reply.', '2026-05-26 16:34:12'),
(314, 9, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:34:14'),
(315, 1, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:34:16'),
(316, 2, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:34:18'),
(317, 3, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:34:20'),
(318, 11, 'Online', 46, 500, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-05-26 16:34:21'),
(319, 4, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:34:41'),
(320, 10, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:34:43'),
(321, 5, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:34:45'),
(322, 6, 'Online', 1, NULL, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-05-26 16:34:46'),
(323, 7, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:34:48'),
(324, 8, 'Offline', NULL, NULL, 'Reachable', 'Ping did not receive a reply.', '2026-05-26 16:34:49'),
(325, 9, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:34:51'),
(326, 1, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:34:53'),
(327, 2, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:34:55'),
(328, 3, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:34:57'),
(329, 11, 'Online', 34, 500, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-05-26 16:34:58'),
(330, 11, 'Online', 20, 500, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-05-26 16:34:59'),
(331, 3, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:35:01'),
(332, 9, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:35:03'),
(333, 1, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:35:05'),
(334, 2, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:35:07'),
(335, 10, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:35:09'),
(336, 4, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:35:12'),
(337, 10, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:35:13'),
(338, 5, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:35:15'),
(339, 6, 'Online', 1, NULL, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-05-26 16:35:17'),
(340, 7, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:35:18'),
(341, 8, 'Offline', NULL, NULL, 'Reachable', 'Ping did not receive a reply.', '2026-05-26 16:35:19'),
(342, 9, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:35:21'),
(343, 1, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:35:23'),
(344, 2, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:35:26'),
(345, 3, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:35:28'),
(346, 11, 'Online', 22, 500, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-05-26 16:35:29'),
(347, 4, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:36:03'),
(348, 10, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:36:05'),
(349, 5, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:36:07'),
(350, 6, 'Online', 1, NULL, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-05-26 16:36:08'),
(351, 7, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:36:10'),
(352, 8, 'Offline', NULL, NULL, 'Reachable', 'Ping did not receive a reply.', '2026-05-26 16:36:11'),
(353, 9, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:36:13'),
(354, 1, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:36:15'),
(355, 2, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:36:17'),
(356, 3, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:36:19'),
(357, 11, 'Online', 40, 500, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-05-26 16:36:20'),
(358, 4, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:37:03'),
(359, 10, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:37:05'),
(360, 5, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:37:07'),
(361, 6, 'Online', 1, NULL, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-05-26 16:37:08'),
(362, 7, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:37:10'),
(363, 8, 'Offline', NULL, NULL, 'Reachable', 'Ping did not receive a reply.', '2026-05-26 16:37:11'),
(364, 9, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:37:13'),
(365, 1, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:37:15'),
(366, 2, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:37:17'),
(367, 3, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:37:19'),
(368, 11, 'Online', 22, 500, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-05-26 16:37:20'),
(369, 4, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:38:03'),
(370, 10, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:38:05'),
(371, 5, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:38:07'),
(372, 6, 'Online', 1, NULL, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-05-26 16:38:08'),
(373, 7, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:38:10'),
(374, 8, 'Offline', NULL, NULL, 'Reachable', 'Ping did not receive a reply.', '2026-05-26 16:38:11'),
(375, 9, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:38:13'),
(376, 1, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:38:15'),
(377, 2, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:38:17'),
(378, 3, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 16:38:19'),
(379, 11, 'Online', 43, 500, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-05-26 16:38:20'),
(380, 3, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-26 17:02:25'),
(381, 11, 'Online', 43, 500, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-05-26 17:02:30'),
(382, 6, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-27 02:23:45'),
(383, 11, 'Online', 4, 500, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-05-27 02:23:52'),
(384, 7, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-27 02:31:15'),
(385, 11, 'Online', 6, 500, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-05-27 02:31:18'),
(386, 11, 'Online', 5, 500, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-05-27 03:45:21'),
(387, 6, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-27 03:46:17'),
(388, 11, 'Online', 5, 500, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-05-28 02:06:24'),
(389, 11, 'Online', 65, 500, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-05-28 02:07:47'),
(390, 6, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-05-28 02:27:23'),
(391, 11, 'Online', 5, 500, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-05-28 04:18:22'),
(392, 11, 'Online', 5, 500, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-05-28 04:18:50'),
(393, 11, 'Online', 3, 500, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-05-28 04:18:53'),
(394, 11, 'Online', 6, 500, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-05-28 08:46:11'),
(395, 11, 'Offline', NULL, 500, 'Down', 'Ping did not receive a reply.', '2026-06-04 08:45:29'),
(396, 11, 'Offline', NULL, 500, 'Down', 'Ping did not receive a reply.', '2026-06-04 08:45:31'),
(397, 11, 'Online', 62, 500, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-06-05 01:40:29'),
(398, 4, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-06-05 01:40:38'),
(399, 10, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-06-05 01:40:42'),
(400, 11, 'Online', 49, 500, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-06-05 01:46:13'),
(401, 11, 'Online', 14, 500, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-06-05 01:46:16'),
(402, 2, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-06-05 01:48:29'),
(403, 11, 'Online', 59, 500, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-06-05 01:53:08'),
(404, 2, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-06-05 01:53:25'),
(405, 10, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-06-05 02:01:26'),
(406, 11, 'Online', 20, 500, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-06-05 02:01:27'),
(407, 7, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-06-05 02:27:43'),
(408, 11, 'Online', 5, 500, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-06-05 04:20:33'),
(409, 10, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-06-05 04:22:35'),
(410, 11, 'Online', 7, 500, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-06-05 04:22:38'),
(411, 10, 'Offline', NULL, NULL, 'Down', 'Ping did not receive a reply.', '2026-06-05 04:24:41'),
(412, 11, 'Online', 7, 500, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-06-05 04:36:50'),
(413, 11, 'Online', 4, 500, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-06-06 11:59:41'),
(414, 11, 'Online', 13, NULL, 'Reachable', 'SNMP extension is not enabled; using saved paper/toner values.', '2026-06-08 03:12:54');

-- --------------------------------------------------------

--
-- Table structure for table `print_jobs`
--

DROP TABLE IF EXISTS `print_jobs`;
CREATE TABLE IF NOT EXISTS `print_jobs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `printer_id` int(11) NOT NULL,
  `document_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pages_count` int(11) DEFAULT NULL,
  `status` enum('Pending','Processing','Completed','Failed') COLLATE utf8mb4_unicode_ci DEFAULT 'Pending',
  `created_by` int(11) DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `created_by` (`created_by`),
  KEY `idx_printer_id` (`printer_id`),
  KEY `idx_status` (`status`),
  KEY `idx_created_at` (`created_at`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `security_alerts`
--

DROP TABLE IF EXISTS `security_alerts`;
CREATE TABLE IF NOT EXISTS `security_alerts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `alert_type` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `details` text COLLATE utf8mb4_unicode_ci,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_security_alerts_type` (`alert_type`),
  KEY `idx_security_alerts_created_at` (`created_at`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('Super Admin','Administrator','Operator','User') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'User',
  `mfa_secret` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mfa_enabled` tinyint(1) NOT NULL DEFAULT '0',
  `department` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `mfa_secret`, `mfa_enabled`, `department`, `created_at`, `updated_at`) VALUES
(2, 'Bro Hour', 'nalyhuo@gmail.com', '$2y$12$/NteS6ZX.YpbQWOJEeyUO.MxIrMo4xvHNP9M/WpPrerfzo.Vgj.Be', 'Super Admin', 'H3MXC6JPFD37LVSGOC2E', 0, NULL, '2026-05-21 03:50:36', '2026-05-28 16:07:34');

-- --------------------------------------------------------

--
-- Table structure for table `user_activity_logs`
--

DROP TABLE IF EXISTS `user_activity_logs`;
CREATE TABLE IF NOT EXISTS `user_activity_logs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `details` text COLLATE utf8mb4_unicode_ci,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_user_activity_logs_user` (`user_id`),
  KEY `idx_user_activity_logs_created_at` (`created_at`)
) ENGINE=MyISAM AUTO_INCREMENT=77 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_activity_logs`
--

INSERT INTO `user_activity_logs` (`id`, `user_id`, `action`, `details`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 2, 'auth.logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-27 03:21:47'),
(2, 2, 'auth.login', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-27 03:22:32'),
(3, 2, 'auth.logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-27 03:46:40'),
(4, 2, 'auth.login', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-28 02:06:08'),
(5, 2, 'auth.login', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-28 02:20:15'),
(6, 2, 'auth.login', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-28 06:28:27'),
(7, 2, 'auth.login', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-28 08:20:45'),
(8, 2, 'auth.logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-28 09:49:07'),
(9, 2, 'auth.mfa_required', 'MFA required for Super Admin login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-28 09:49:23'),
(10, 2, 'auth.mfa_required', 'MFA required for Super Admin login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-28 10:02:54'),
(11, 2, 'auth.mfa_enabled', 'Enabled MFA for Super Admin', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-28 10:06:43'),
(12, 2, 'auth.login', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-28 10:06:43'),
(13, 2, 'auth.logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-28 10:06:56'),
(14, 2, 'auth.mfa_required', 'MFA required for Super Admin login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-28 10:07:11'),
(15, 2, 'auth.login', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-28 10:07:17'),
(16, 2, 'auth.logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-28 10:07:23'),
(17, 2, 'auth.mfa_required', 'MFA required for Super Admin login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-28 10:07:35'),
(18, 2, 'auth.login', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-28 10:07:48'),
(19, 2, 'auth.mfa_required', 'MFA required for Super Admin login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-28 16:05:22'),
(20, 2, 'auth.login', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-28 16:05:39'),
(21, 2, 'auth.logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-28 16:07:36'),
(22, 2, 'auth.mfa_required', 'MFA required for Super Admin login', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-28 16:07:47'),
(23, 2, 'auth.login', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-28 16:42:19'),
(24, 2, 'auth.logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-28 16:42:24'),
(25, 2, 'auth.login', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-03 08:13:13'),
(26, 2, 'auth.logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-03 08:14:55'),
(27, 2, 'auth.login', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-03 09:27:12'),
(28, 2, 'auth.login', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 07:28:01'),
(29, 2, 'printer.updated', 'Updated printer TEST-WEB-01', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 07:28:43'),
(30, 2, 'security.monitor_ping', 'User requested single monitor ping', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 08:45:29'),
(31, 2, 'security.monitor_ping', 'User requested single monitor ping', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 08:45:30'),
(32, 2, 'security.monitor_ping_selected', 'User requested selected monitor status refresh', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 08:45:36'),
(33, 2, 'printer.updated', 'Updated printer BR-PRN-03', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 08:46:38'),
(34, 2, 'printer.updated', 'Updated printer BR-PRN-03', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 08:47:00'),
(35, 2, 'security.monitor_ping_selected', 'User requested selected monitor status refresh', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 08:47:06'),
(36, 2, 'auth.login', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-04 09:14:14'),
(37, 2, 'auth.logout', 'User logged out', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 09:14:39'),
(38, 2, 'auth.login', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-04 09:21:55'),
(39, 2, 'auth.login', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 01:36:34'),
(40, 2, 'security.monitor_ping', 'User requested single monitor ping', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 01:40:28'),
(41, 2, 'security.monitor_ping', 'User requested single monitor ping', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 01:40:36'),
(42, 2, 'security.monitor_ping', 'User requested single monitor ping', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 01:40:40'),
(43, 2, 'auth.login', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-05 01:44:50'),
(44, 2, 'security.monitor_ping_selected', 'User requested selected monitor status refresh', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-05 01:44:59'),
(45, 2, 'auth.login', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-05 01:45:50'),
(46, 2, 'security.monitor_ping', 'User requested single monitor ping', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-05 01:46:12'),
(47, 2, 'security.monitor_ping', 'User requested single monitor ping', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-05 01:46:15'),
(48, 2, 'security.monitor_ping_selected', 'User requested selected monitor status refresh', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-05 01:46:20'),
(49, 2, 'security.monitor_ping', 'User requested single monitor ping', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-05 01:48:27'),
(50, 2, 'security.monitor_ping', 'User requested single monitor ping', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-05 01:53:07'),
(51, 2, 'security.monitor_ping', 'User requested single monitor ping', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-05 01:53:23'),
(52, 2, 'security.monitor_ping', 'User requested single monitor ping', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 02:01:24'),
(53, 2, 'security.monitor_ping', 'User requested single monitor ping', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 02:01:26'),
(54, 2, 'security.monitor_ping', 'User requested single monitor ping', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 02:27:41'),
(55, 2, 'security.monitor_ping_selected', 'User requested selected monitor status refresh', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 02:51:11'),
(56, 2, 'security.monitor_ping_selected', 'User requested selected monitor status refresh', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 02:51:13'),
(57, 2, 'security.monitor_ping_selected', 'User requested selected monitor status refresh', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 02:51:14'),
(58, 2, 'auth.login', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 04:11:59'),
(59, 2, 'security.monitor_ping', 'User requested single monitor ping', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 04:20:32'),
(60, 2, 'security.monitor_ping', 'User requested single monitor ping', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 04:22:33'),
(61, 2, 'security.monitor_ping', 'User requested single monitor ping', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 04:22:37'),
(62, 2, 'security.monitor_ping', 'User requested single monitor ping', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 04:24:39'),
(63, 2, 'security.monitor_ping', 'User requested single monitor ping', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 04:36:49'),
(64, 2, 'security.monitor_ping_selected', 'User requested selected monitor status refresh', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 04:42:51'),
(65, 2, 'auth.login', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 06:23:03'),
(66, 2, 'auth.login', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-05 08:39:18'),
(67, 2, 'auth.login', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-05 13:48:58'),
(68, 2, 'auth.login', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-06 11:59:28'),
(69, 2, 'security.monitor_ping', 'User requested single monitor ping', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-06 11:59:40'),
(70, 2, 'security.monitor_ping_selected', 'User requested selected monitor status refresh', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-06 11:59:48'),
(71, 2, 'printer.updated', 'Updated printer TEST-WEB-01', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-06 12:07:21'),
(72, 2, 'security.monitor_ping_selected', 'User requested selected monitor status refresh', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-06 12:07:25'),
(73, 2, 'auth.login', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36', '2026-06-06 13:27:29'),
(74, 2, 'auth.login', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36 Edg/149.0.0.0', '2026-06-08 02:30:20'),
(75, 2, 'auth.login', 'User logged in', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-08 02:30:43'),
(76, 2, 'security.monitor_ping', 'User requested single monitor ping', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-06-08 03:12:53');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
