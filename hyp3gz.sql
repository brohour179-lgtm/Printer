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
-- Database: `hyp3gz`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

DROP TABLE IF EXISTS `activity_logs`;
CREATE TABLE IF NOT EXISTS `activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `action` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `entity_type` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `entity_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `metadata` json DEFAULT NULL,
  `created_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `activity_logs_user_id_index` (`user_id`),
  KEY `activity_logs_entity_index` (`entity_type`,`entity_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
CREATE TABLE IF NOT EXISTS `admins` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `updated_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_id` (`user_id`),
  UNIQUE KEY `username` (`username`),
  KEY `admins_user_id_index` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `user_id`, `username`, `created_at`, `updated_at`) VALUES
(1, 28, 'admin', '2026-06-04T15:43:43+00:00', '2026-06-08T01:42:08+00:00');

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

DROP TABLE IF EXISTS `brands`;
CREATE TABLE IF NOT EXISTS `brands` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(24) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `updated_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `name`, `slug`, `logo_url`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Nova', 'nova', NULL, 'active', '2026-06-02T06:52:43+00:00', '2026-06-08T01:42:08+00:00'),
(2, 'Urban Step', 'urban-step', NULL, 'active', '2026-06-02T06:52:43+00:00', '2026-06-05T09:25:22+00:00'),
(3, 'Soundly', 'soundly', NULL, 'active', '2026-06-02T06:52:43+00:00', '2026-06-05T09:25:22+00:00');

-- --------------------------------------------------------

--
-- Table structure for table `carts`
--

DROP TABLE IF EXISTS `carts`;
CREATE TABLE IF NOT EXISTS `carts` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `session_id` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(24) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `saved_at` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `updated_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `carts_user_id_index` (`user_id`),
  KEY `carts_session_id_index` (`session_id`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`id`, `user_id`, `session_id`, `status`, `saved_at`, `created_at`, `updated_at`) VALUES
(1, 15, NULL, 'ordered', NULL, '2026-06-02T07:03:04+00:00', '2026-06-02T07:34:35+00:00'),
(2, 15, NULL, 'ordered', NULL, '2026-06-02T07:34:35+00:00', '2026-06-02T07:52:48+00:00'),
(3, 15, NULL, 'active', NULL, '2026-06-02T07:52:48+00:00', '2026-06-02T16:43:05+00:00'),
(4, 17, NULL, 'ordered', NULL, '2026-06-02T08:41:27+00:00', '2026-06-02T09:05:04+00:00'),
(5, 17, NULL, 'active', NULL, '2026-06-02T09:05:04+00:00', '2026-06-02T09:05:51+00:00'),
(6, 16, NULL, 'active', NULL, '2026-06-02T09:32:36+00:00', '2026-06-02T09:32:48+00:00'),
(7, 18, NULL, 'ordered', NULL, '2026-06-02T16:46:12+00:00', '2026-06-02T16:46:39+00:00'),
(8, 18, NULL, 'ordered', NULL, '2026-06-02T16:46:39+00:00', '2026-06-02T16:49:03+00:00'),
(9, 18, NULL, 'ordered', NULL, '2026-06-02T16:49:03+00:00', '2026-06-02T17:02:20+00:00'),
(10, 18, NULL, 'active', NULL, '2026-06-02T17:02:21+00:00', '2026-06-08T01:36:09+00:00'),
(11, 21, NULL, 'ordered', NULL, '2026-06-03T04:09:57+00:00', '2026-06-03T04:18:30+00:00'),
(12, 21, NULL, 'ordered', NULL, '2026-06-03T04:18:30+00:00', '2026-06-03T04:40:30+00:00'),
(13, 21, NULL, 'active', NULL, '2026-06-03T04:40:30+00:00', '2026-06-03T07:57:38+00:00'),
(14, 22, NULL, 'ordered', NULL, '2026-06-03T06:31:23+00:00', '2026-06-03T06:31:55+00:00'),
(15, 22, NULL, 'active', NULL, '2026-06-03T06:31:56+00:00', '2026-06-03T06:31:56+00:00'),
(16, 23, NULL, 'active', NULL, '2026-06-03T06:38:35+00:00', '2026-06-03T06:40:15+00:00'),
(17, 24, NULL, 'ordered', NULL, '2026-06-03T07:58:30+00:00', '2026-06-03T08:07:20+00:00'),
(18, 24, NULL, 'active', NULL, '2026-06-03T08:07:21+00:00', '2026-06-03T08:07:21+00:00'),
(19, 27, NULL, 'active', NULL, '2026-06-04T15:27:30+00:00', '2026-06-04T15:27:30+00:00'),
(20, 28, NULL, 'active', NULL, '2026-06-04T15:46:39+00:00', '2026-06-04T15:46:39+00:00'),
(21, 30, NULL, 'active', NULL, '2026-06-05T09:36:37+00:00', '2026-06-05T09:36:37+00:00'),
(22, 31, NULL, 'active', NULL, '2026-06-05T09:47:58+00:00', '2026-06-05T09:47:58+00:00'),
(23, 32, NULL, 'active', NULL, '2026-06-05T09:48:28+00:00', '2026-06-05T09:48:28+00:00'),
(24, 33, NULL, 'active', NULL, '2026-06-05T09:48:44+00:00', '2026-06-05T09:48:44+00:00'),
(25, 34, NULL, 'active', NULL, '2026-06-05T10:12:06+00:00', '2026-06-05T10:12:15+00:00'),
(26, 35, NULL, 'ordered', NULL, '2026-06-05T15:16:36+00:00', '2026-06-05T15:18:14+00:00'),
(27, 35, NULL, 'active', NULL, '2026-06-05T15:18:14+00:00', '2026-06-05T15:18:14+00:00');

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

DROP TABLE IF EXISTS `cart_items`;
CREATE TABLE IF NOT EXISTS `cart_items` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `cart_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `product_variant_id` bigint(20) UNSIGNED DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT '1',
  `unit_price` decimal(12,2) NOT NULL DEFAULT '0.00',
  `created_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `updated_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cart_items_unique_item` (`cart_id`,`product_id`,`product_variant_id`),
  KEY `cart_items_cart_id_index` (`cart_id`)
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cart_items`
--

INSERT INTO `cart_items` (`id`, `cart_id`, `product_id`, `product_variant_id`, `quantity`, `unit_price`, `created_at`, `updated_at`) VALUES
(3, 1, 4, NULL, 2, '330.00', '2026-06-02T07:11:54+00:00', '2026-06-02T07:23:40+00:00'),
(4, 1, 99, NULL, 1, '75.00', '2026-06-02T07:21:48+00:00', '2026-06-02T07:21:48+00:00'),
(5, 1, 6, NULL, 2, '400.00', '2026-06-02T07:22:00+00:00', '2026-06-02T07:22:02+00:00'),
(6, 1, 101, NULL, 1, '210.00', '2026-06-02T07:23:37+00:00', '2026-06-02T07:23:37+00:00'),
(7, 2, 100, NULL, 1, '64.00', '2026-06-02T07:44:31+00:00', '2026-06-02T07:44:31+00:00'),
(8, 2, 99, NULL, 1, '75.00', '2026-06-02T07:44:34+00:00', '2026-06-02T07:44:34+00:00'),
(10, 4, 98, NULL, 1, '220.00', '2026-06-02T08:44:21+00:00', '2026-06-02T08:44:21+00:00'),
(11, 4, 4, NULL, 2, '330.00', '2026-06-02T08:47:43+00:00', '2026-06-02T08:47:45+00:00'),
(12, 4, 102, NULL, 1, '28.00', '2026-06-02T08:47:53+00:00', '2026-06-02T08:47:53+00:00'),
(16, 3, 97, NULL, 1, '128.00', '2026-06-02T16:43:05+00:00', '2026-06-02T16:43:05+00:00'),
(17, 7, 101, NULL, 1, '210.00', '2026-06-02T16:46:20+00:00', '2026-06-02T16:46:20+00:00'),
(18, 8, 3, NULL, 1, '333.00', '2026-06-02T16:47:49+00:00', '2026-06-02T16:47:49+00:00'),
(19, 9, 970, NULL, 1, '56.00', '2026-06-02T17:02:04+00:00', '2026-06-02T17:02:04+00:00'),
(20, 11, 965, NULL, 1, '36.00', '2026-06-03T04:11:42+00:00', '2026-06-03T04:11:42+00:00'),
(21, 12, 961, NULL, 1, '60.00', '2026-06-03T04:40:25+00:00', '2026-06-03T04:40:25+00:00'),
(22, 14, 971, NULL, 1, '60.00', '2026-06-03T06:31:51+00:00', '2026-06-03T06:31:51+00:00'),
(23, 16, 966, NULL, 1, '40.00', '2026-06-03T06:39:43+00:00', '2026-06-03T06:39:43+00:00'),
(24, 16, 970, NULL, 1, '56.00', '2026-06-03T06:40:15+00:00', '2026-06-03T06:40:15+00:00'),
(25, 13, 961, NULL, 1, '60.00', '2026-06-03T07:57:29+00:00', '2026-06-03T07:57:29+00:00'),
(26, 13, 971, NULL, 1, '60.00', '2026-06-03T07:57:38+00:00', '2026-06-03T07:57:38+00:00'),
(27, 17, 965, NULL, 1, '36.00', '2026-06-03T08:07:09+00:00', '2026-06-03T08:07:09+00:00'),
(30, 25, 1490, NULL, 1, '380.00', '2026-06-05T10:12:15+00:00', '2026-06-05T10:12:15+00:00'),
(31, 10, 1734, NULL, 1, '59.00', '2026-06-05T13:44:30+00:00', '2026-06-05T13:44:30+00:00'),
(32, 10, 1485, NULL, 2, '290.00', '2026-06-05T13:44:51+00:00', '2026-06-08T01:36:09+00:00'),
(33, 26, 1732, NULL, 2, '39.00', '2026-06-05T15:17:35+00:00', '2026-06-05T15:18:06+00:00'),
(34, 26, 1733, NULL, 1, '49.00', '2026-06-05T15:18:03+00:00', '2026-06-05T15:18:03+00:00');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `image_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(24) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `sort_order` int(11) NOT NULL DEFAULT '0',
  `created_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `updated_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `categories_parent_id_index` (`parent_id`),
  KEY `categories_status_index` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=75 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `parent_id`, `name`, `slug`, `description`, `image_url`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, NULL, 'Electronics', 'electronics', NULL, NULL, 'active', 0, '2026-06-02T06:52:43+00:00', '2026-06-05T09:25:22+00:00'),
(2, NULL, 'Fashion', 'fashion', NULL, NULL, 'active', 0, '2026-06-02T06:52:43+00:00', '2026-06-05T09:25:22+00:00'),
(3, NULL, 'Home Living', 'home-living', NULL, NULL, 'active', 0, '2026-06-02T06:52:43+00:00', '2026-06-05T09:25:22+00:00'),
(4, NULL, 'Beauty', 'beauty', NULL, NULL, 'active', 0, '2026-06-02T06:52:43+00:00', '2026-06-05T09:25:22+00:00'),
(73, NULL, 'New Fashion', 'best-deals', NULL, NULL, 'active', 0, '2026-06-05T09:27:38+00:00', '2026-06-08T01:42:08+00:00'),
(74, NULL, 'Popular Products', 'popular', NULL, NULL, 'active', 0, '2026-06-05T09:27:38+00:00', '2026-06-08T01:42:08+00:00');

-- --------------------------------------------------------

--
-- Table structure for table `coupons`
--

DROP TABLE IF EXISTS `coupons`;
CREATE TABLE IF NOT EXISTS `coupons` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `discount_type` varchar(24) COLLATE utf8mb4_unicode_ci NOT NULL,
  `discount_value` decimal(12,2) NOT NULL,
  `min_order_amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `usage_limit` int(11) DEFAULT NULL,
  `used_count` int(11) NOT NULL DEFAULT '0',
  `starts_at` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `expires_at` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(24) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `updated_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `email_otps`
--

DROP TABLE IF EXISTS `email_otps`;
CREATE TABLE IF NOT EXISTS `email_otps` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `purpose` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `otp_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expires_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `used_at` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `email_otps_email_purpose_index` (`email`,`purpose`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inventory_movements`
--

DROP TABLE IF EXISTS `inventory_movements`;
CREATE TABLE IF NOT EXISTS `inventory_movements` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `product_variant_id` bigint(20) UNSIGNED DEFAULT NULL,
  `movement_type` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` int(11) NOT NULL,
  `reference_type` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reference_id` bigint(20) UNSIGNED DEFAULT NULL,
  `notes` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `inventory_movements_product_id_index` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
CREATE TABLE IF NOT EXISTS `notifications` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `channel` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'database',
  `type` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci,
  `data` json DEFAULT NULL,
  `read_at` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_user_id_index` (`user_id`),
  KEY `notifications_type_index` (`type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
CREATE TABLE IF NOT EXISTS `orders` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `order_number` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `payment_status` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `payment_method` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cod',
  `coupon_id` bigint(20) UNSIGNED DEFAULT NULL,
  `customer_name` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_phone` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_email` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `shipping_address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `province` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subtotal` decimal(12,2) NOT NULL DEFAULT '0.00',
  `discount_amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `shipping_fee` decimal(12,2) NOT NULL DEFAULT '0.00',
  `total_amount` decimal(12,2) NOT NULL DEFAULT '0.00',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `updated_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_number` (`order_number`),
  KEY `orders_user_id_index` (`user_id`),
  KEY `orders_status_index` (`status`),
  KEY `orders_payment_status_index` (`payment_status`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `order_number`, `status`, `payment_status`, `payment_method`, `coupon_id`, `customer_name`, `customer_phone`, `customer_email`, `shipping_address`, `province`, `city`, `subtotal`, `discount_amount`, `shipping_fee`, `total_amount`, `notes`, `created_at`, `updated_at`) VALUES
(1, 15, 'ORD-20260602-493CF5', 'pending', 'pending', 'cod', NULL, 'NA LYHUO', '11111441', 'brohour179@gmail.com', 'd', 'ss', 'sss', '1845.00', '0.00', '0.00', '1845.00', NULL, '2026-06-02T07:34:35+00:00', '2026-06-02T07:34:35+00:00'),
(2, 15, 'ORD-20260602-CCBFCB', 'pending', 'pending', 'cod', NULL, 'NA LYHUO', '11111441', 'brohour179@gmail.com', 'd', 'ss', 'sss', '139.00', '0.00', '0.00', '139.00', NULL, '2026-06-02T07:52:48+00:00', '2026-06-02T07:52:48+00:00'),
(3, 17, 'ORD-20260602-5B7D3E', 'pending', 'pending', 'cod', NULL, 'khem sophary', '016296206', 'khemsophary6@gmail.com', 'Khmer', 'Khmer', 'Khmer', '908.00', '0.00', '0.00', '908.00', NULL, '2026-06-02T09:05:04+00:00', '2026-06-02T09:05:04+00:00'),
(4, 18, 'ORD-20260602-B248DA', 'pending', 'pending', 'cod', NULL, 'NA LYHUO', '016296206', 'Brohour179@gmail.com', 'd', 'ss', 'sss', '210.00', '0.00', '0.00', '210.00', NULL, '2026-06-02T16:46:39+00:00', '2026-06-02T16:46:39+00:00'),
(5, 18, 'ORD-20260602-34AE3B', 'pending', 'pending', 'cod', NULL, 'NA LYHUO', '016296206', 'Brohour179@gmail.com', 'd', 'ss', 'sss', '333.00', '0.00', '0.00', '333.00', NULL, '2026-06-02T16:49:03+00:00', '2026-06-02T16:49:03+00:00'),
(6, 18, 'ORD-20260602-CEFCE9', 'pending', 'pending', 'cod', NULL, 'NA LYHUO', '016296206', 'Brohour179@gmail.com', 'd', 'ss', 'sss', '56.00', '0.00', '3.50', '59.50', NULL, '2026-06-02T17:02:20+00:00', '2026-06-02T17:02:20+00:00'),
(7, 21, 'ORD-20260603-04E9E5', 'pending', 'pending', 'cod', NULL, 'test', '016296206', 'tes@gmail.com', '576, Phnom penh', 'Phnompenh', 'phom penh', '36.00', '0.00', '3.50', '39.50', NULL, '2026-06-03T04:18:30+00:00', '2026-06-03T04:18:30+00:00'),
(8, 21, 'ORD-20260603-CD7F8E', 'pending', 'pending', 'cod', NULL, 'test', '016296206', 'tes@gmail.com', '576, Phnom penh', 'Phnompenh', 'phom penh', '60.00', '0.00', '3.50', '63.50', NULL, '2026-06-03T04:40:30+00:00', '2026-06-03T04:40:30+00:00'),
(9, 22, 'ORD-20260603-D40767', 'pending', 'pending', 'cod', NULL, 'Huozin', '016296206', 'te@ahdns.com', 'Phnom penh', 'Phnompenh', 'Khmr', '60.00', '0.00', '3.50', '63.50', NULL, '2026-06-03T06:31:55+00:00', '2026-06-03T06:31:55+00:00'),
(10, 24, 'ORD-20260603-EC6033', 'processing', 'pending', 'cod', NULL, 'asas', '0162962065', 'nalyhuaaaao@gmail.com', '576, Phnom penh', 'ssd', 'phom penh', '36.00', '0.00', '3.50', '39.50', NULL, '2026-06-03T08:07:20+00:00', '2026-06-05T14:11:24+00:00'),
(11, 35, 'ORD-20260605-25AE89', 'processing', 'pending', 'cod', NULL, 'hong', '016296206', 'hong@gmail.com', 'huo', 'huo', 'huo', '127.00', '0.00', '0.00', '127.00', NULL, '2026-06-05T15:18:14+00:00', '2026-06-06T03:56:31+00:00');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
CREATE TABLE IF NOT EXISTS `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `product_variant_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_name` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sku` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(12,2) NOT NULL,
  `line_total` decimal(12,2) NOT NULL,
  `created_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_index` (`order_id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_variant_id`, `product_name`, `sku`, `quantity`, `unit_price`, `line_total`, `created_at`) VALUES
(1, 1, 101, NULL, 'Headphones', 'headphones', 1, '210.00', '210.00', '2026-06-02T07:34:35+00:00'),
(2, 1, 6, NULL, 'Jacket', 'jacket', 2, '400.00', '800.00', '2026-06-02T07:34:35+00:00'),
(3, 1, 99, NULL, 'Desk Lamp', 'desk-lamp', 1, '75.00', '75.00', '2026-06-02T07:34:35+00:00'),
(4, 1, 4, NULL, 'LG TV', 'lg-tv', 2, '330.00', '660.00', '2026-06-02T07:34:35+00:00'),
(5, 1, 5, NULL, 'Hoodie', 'hoodie', 2, '50.00', '100.00', '2026-06-02T07:34:35+00:00'),
(6, 2, 99, NULL, 'Desk Lamp', 'desk-lamp', 1, '75.00', '75.00', '2026-06-02T07:52:48+00:00'),
(7, 2, 100, NULL, 'Travel Case', 'travel-case', 1, '64.00', '64.00', '2026-06-02T07:52:48+00:00'),
(8, 3, 102, NULL, 'Fitness Bottle', 'fitness-bottle', 1, '28.00', '28.00', '2026-06-02T09:05:04+00:00'),
(9, 3, 4, NULL, 'LG TV', 'lg-tv', 2, '330.00', '660.00', '2026-06-02T09:05:04+00:00'),
(10, 3, 98, NULL, 'Smart Camera', 'smart-camera', 1, '220.00', '220.00', '2026-06-02T09:05:04+00:00'),
(11, 4, 101, NULL, 'Headphones', 'headphones', 1, '210.00', '210.00', '2026-06-02T16:46:39+00:00'),
(12, 5, 3, NULL, 'AirPods', 'airpods', 1, '333.00', '333.00', '2026-06-02T16:49:03+00:00'),
(13, 6, 970, NULL, 'Monogram Tee', 'monogram-tee', 1, '56.00', '56.00', '2026-06-02T17:02:20+00:00'),
(14, 7, 965, NULL, 'Oversized Logo Tee', 'oversized-logo-tee', 1, '36.00', '36.00', '2026-06-03T04:18:30+00:00'),
(15, 8, 961, NULL, 'Minimal Star Tee', 'minimal-star-tee', 1, '60.00', '60.00', '2026-06-03T04:40:30+00:00'),
(16, 9, 971, NULL, 'Loose Fit Shorts', 'loose-fit-shorts', 1, '60.00', '60.00', '2026-06-03T06:31:55+00:00'),
(17, 10, 965, NULL, 'Oversized Logo Tee', 'oversized-logo-tee', 1, '36.00', '36.00', '2026-06-03T08:07:20+00:00'),
(18, 11, 1733, NULL, 'Classic Elegance Shirts', 'classic-elegance-shirts', 1, '49.00', '49.00', '2026-06-05T15:18:14+00:00'),
(19, 11, 1732, NULL, 'Signature Shirt Collection', 'signature-shirt-collection', 2, '39.00', '78.00', '2026-06-05T15:18:14+00:00');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

DROP TABLE IF EXISTS `password_resets`;
CREATE TABLE IF NOT EXISTS `password_resets` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `token_hash` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expires_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `used_at` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `token_hash` (`token_hash`),
  KEY `password_resets_user_id_index` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`id`, `user_id`, `token_hash`, `expires_at`, `used_at`, `created_at`) VALUES
(1, 18, 'd7f11ab21e1008a010c290ff24ca374d705af0cfb3e25d83d04f63bdcb17d41a', '2026-06-05T14:43:47+00:00', '2026-06-05T13:43:55+00:00', '2026-06-05T13:43:47+00:00');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
CREATE TABLE IF NOT EXISTS `payments` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `payment_method` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `transaction_reference` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `status` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `verified_by` bigint(20) UNSIGNED DEFAULT NULL,
  `verified_at` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `updated_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `payments_order_id_index` (`order_id`),
  KEY `payments_status_index` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `order_id`, `payment_method`, `transaction_reference`, `amount`, `status`, `verified_by`, `verified_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'cod', NULL, '1845.00', 'pending', NULL, NULL, '2026-06-02T07:34:35+00:00', '2026-06-02T07:34:35+00:00'),
(2, 2, 'cod', NULL, '139.00', 'pending', NULL, NULL, '2026-06-02T07:52:48+00:00', '2026-06-02T07:52:48+00:00'),
(3, 3, 'cod', NULL, '908.00', 'pending', NULL, NULL, '2026-06-02T09:05:04+00:00', '2026-06-02T09:05:04+00:00'),
(4, 4, 'cod', NULL, '210.00', 'pending', NULL, NULL, '2026-06-02T16:46:39+00:00', '2026-06-02T16:46:39+00:00'),
(5, 5, 'cod', NULL, '333.00', 'pending', NULL, NULL, '2026-06-02T16:49:03+00:00', '2026-06-02T16:49:03+00:00'),
(6, 6, 'cod', NULL, '59.50', 'pending', NULL, NULL, '2026-06-02T17:02:20+00:00', '2026-06-02T17:02:20+00:00'),
(7, 7, 'cod', NULL, '39.50', 'pending', NULL, NULL, '2026-06-03T04:18:30+00:00', '2026-06-03T04:18:30+00:00'),
(8, 8, 'cod', NULL, '63.50', 'pending', NULL, NULL, '2026-06-03T04:40:30+00:00', '2026-06-03T04:40:30+00:00'),
(9, 9, 'cod', NULL, '63.50', 'pending', NULL, NULL, '2026-06-03T06:31:55+00:00', '2026-06-03T06:31:55+00:00'),
(10, 10, 'cod', NULL, '39.50', 'pending', NULL, NULL, '2026-06-03T08:07:20+00:00', '2026-06-05T14:11:24+00:00'),
(11, 11, 'cod', NULL, '127.00', 'pending', NULL, NULL, '2026-06-05T15:18:14+00:00', '2026-06-06T03:56:31+00:00');

-- --------------------------------------------------------

--
-- Table structure for table `payment_proofs`
--

DROP TABLE IF EXISTS `payment_proofs`;
CREATE TABLE IF NOT EXISTS `payment_proofs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `payment_id` bigint(20) UNSIGNED NOT NULL,
  `screenshot_path` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `transaction_reference` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `uploaded_by` bigint(20) UNSIGNED DEFAULT NULL,
  `status` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `admin_notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `updated_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `payment_proofs_payment_id_index` (`payment_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
CREATE TABLE IF NOT EXISTS `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `display_name` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `updated_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `display_name`, `created_at`, `updated_at`) VALUES
(1, 'admin.dashboard.view', 'View admin dashboard', '2026-06-02T06:52:43+00:00', '2026-06-08T01:42:08+00:00'),
(2, 'products.manage', 'Manage products', '2026-06-02T06:52:43+00:00', '2026-06-08T01:42:08+00:00'),
(3, 'orders.manage', 'Manage orders', '2026-06-02T06:52:43+00:00', '2026-06-08T01:42:08+00:00'),
(4, 'payments.verify', 'Verify payments', '2026-06-02T06:52:43+00:00', '2026-06-08T01:42:08+00:00'),
(5, 'reports.view', 'View reports', '2026-06-02T06:52:43+00:00', '2026-06-08T01:42:08+00:00'),
(6, 'customers.manage', 'Manage customers', '2026-06-02T06:52:43+00:00', '2026-06-08T01:42:08+00:00');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `brand_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(180) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sku` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `short_description` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `cover_image` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` decimal(12,2) NOT NULL DEFAULT '0.00',
  `sale_price` decimal(12,2) DEFAULT NULL,
  `stock_quantity` int(11) NOT NULL DEFAULT '0',
  `status` varchar(24) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `updated_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` decimal(3,1) NOT NULL DEFAULT '0.0',
  `review_count` int(11) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  UNIQUE KEY `sku` (`sku`),
  KEY `products_category_id_index` (`category_id`),
  KEY `products_brand_id_index` (`brand_id`),
  KEY `products_status_index` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=3551 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `brand_id`, `name`, `slug`, `sku`, `short_description`, `description`, `cover_image`, `price`, `sale_price`, `stock_quantity`, `status`, `is_featured`, `created_at`, `updated_at`, `rating`, `review_count`) VALUES
(3, 1, 1, 'AirPods', 'airpods', 'SKU-AUDIO-001', 'Featured storefront product.', NULL, 'https://images.unsplash.com/photo-1600294037681-c80b4cb5b434?auto=format&fit=crop&w=360&q=80', '333.00', NULL, 25, 'active', 1, '2026-06-02T06:52:43+00:00', '2026-06-06T05:02:32+00:00', '0.0', 0),
(4, 1, 1, 'LG TV', 'lg-tv', 'SKU-TV-001', 'Featured storefront product.', NULL, 'https://images.unsplash.com/photo-1593359677879-a4bb92f829d1?auto=format&fit=crop&w=360&q=80', '330.00', NULL, 8, 'active', 1, '2026-06-02T06:52:43+00:00', '2026-06-02T16:49:33+00:00', '0.0', 0),
(6, 1, 1, 'Jacket', 'jacket', 'SKU-JACKET-001', 'Featured storefront product.', NULL, 'https://images.unsplash.com/photo-1548126032-079a0fb0099d?auto=format&fit=crop&w=360&q=80', '400.00', NULL, 9, 'active', 1, '2026-06-02T06:52:43+00:00', '2026-06-02T16:49:33+00:00', '0.0', 0),
(97, 1, 1, 'Leather Bag', 'leather-bag', 'SKU-BAG-001', 'Featured storefront product.', NULL, 'https://images.unsplash.com/photo-1594223274512-ad4803739b7c?auto=format&fit=crop&w=360&q=80', '128.00', NULL, 17, 'active', 1, '2026-06-02T07:02:37+00:00', '2026-06-02T16:49:33+00:00', '0.0', 0),
(98, 1, 1, 'Smart Camera', 'smart-camera', 'SKU-CAMERA-001', 'Featured storefront product.', NULL, 'https://images.unsplash.com/photo-1510127034890-ba27508e9f1c?auto=format&fit=crop&w=360&q=80', '220.00', NULL, 11, 'active', 1, '2026-06-02T07:02:37+00:00', '2026-06-02T16:49:33+00:00', '0.0', 0),
(99, 1, 1, 'Desk Lamp', 'desk-lamp', 'SKU-LAMP-001', 'Featured storefront product.', NULL, 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?auto=format&fit=crop&w=360&q=80', '75.00', NULL, 21, 'active', 1, '2026-06-02T07:02:37+00:00', '2026-06-02T16:49:33+00:00', '0.0', 0),
(100, 1, 1, 'Travel Case', 'travel-case', 'SKU-CASE-001', 'Featured storefront product.', NULL, 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=360&q=80', '64.00', NULL, 28, 'active', 1, '2026-06-02T07:02:37+00:00', '2026-06-02T16:49:33+00:00', '0.0', 0),
(101, 1, 1, 'Headphones', 'headphones', 'SKU-HEADPHONE-001', 'Featured storefront product.', NULL, 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=360&q=80', '210.00', NULL, 14, 'active', 1, '2026-06-02T07:02:37+00:00', '2026-06-02T16:49:33+00:00', '0.0', 0),
(102, 1, 1, 'Fitness Bottle', 'fitness-bottle', 'SKU-BOTTLE-001', 'Featured storefront product.', NULL, 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?auto=format&fit=crop&w=360&q=80', '28.00', NULL, 40, 'active', 1, '2026-06-02T07:02:37+00:00', '2026-06-02T16:49:33+00:00', '0.0', 0),
(943, 1, 1, 'Star Oversized Tee', 'star-oversized-tee', 'SKU-STREET-001', 'Featured storefront product.', NULL, '/img/products/product-01.webp', '28.00', NULL, 18, 'active', 1, '2026-06-02T17:00:46+00:00', '2026-06-05T09:25:22+00:00', '0.0', 0),
(944, 1, 1, 'White Sleeve Graphic', 'white-sleeve-graphic', 'SKU-STREET-002', 'Featured storefront product.', NULL, '/img/products/product-02.webp', '32.00', NULL, 14, 'active', 1, '2026-06-02T17:00:46+00:00', '2026-06-05T09:25:22+00:00', '0.0', 0),
(945, 1, 1, 'Black Varsity Long Sleeve', 'black-varsity-long-sleeve', 'SKU-STREET-003', 'Featured storefront product.', NULL, '/img/products/product-03.webp', '36.00', NULL, 12, 'active', 1, '2026-06-02T17:00:46+00:00', '2026-06-05T09:25:22+00:00', '0.0', 0),
(946, 1, 1, '777 Stripe Shirt', '777-stripe-shirt', 'SKU-STREET-004', 'Featured storefront product.', NULL, '/img/products/product-04.webp', '40.00', NULL, 16, 'active', 1, '2026-06-02T17:00:46+00:00', '2026-06-05T09:25:22+00:00', '0.0', 0),
(947, 1, 1, 'Mono Star Hoodie', 'mono-star-hoodie', 'SKU-STREET-005', 'Featured storefront product.', NULL, '/img/products/product-05.webp', '44.00', NULL, 10, 'active', 1, '2026-06-02T17:00:46+00:00', '2026-06-05T09:25:22+00:00', '0.0', 0),
(948, 1, 1, 'Abstract Print Tee', 'abstract-print-tee', 'SKU-STREET-006', 'Featured storefront product.', NULL, '/img/products/product-06.webp', '48.00', NULL, 22, 'active', 1, '2026-06-02T17:00:46+00:00', '2026-06-05T09:25:22+00:00', '0.0', 0),
(949, 1, 1, 'Sleeve Script Long Tee', 'sleeve-script-long-tee', 'SKU-STREET-007', 'Featured storefront product.', NULL, '/img/products/product-07.webp', '52.00', NULL, 13, 'active', 1, '2026-06-02T17:00:46+00:00', '2026-06-05T09:25:22+00:00', '0.0', 0),
(950, 1, 1, 'Black Graphic Tee', 'black-graphic-tee', 'SKU-STREET-008', 'Featured storefront product.', NULL, '/img/products/product-08.webp', '56.00', NULL, 20, 'active', 1, '2026-06-02T17:00:46+00:00', '2026-06-05T09:25:22+00:00', '0.0', 0),
(951, 1, 1, 'Varsity Patch Top', 'varsity-patch-top', 'SKU-STREET-009', 'Featured storefront product.', NULL, '/img/products/product-09.webp', '60.00', NULL, 11, 'active', 1, '2026-06-02T17:00:46+00:00', '2026-06-05T09:25:22+00:00', '0.0', 0),
(952, 1, 1, 'Street Logo Tee', 'street-logo-tee', 'SKU-STREET-010', 'Featured storefront product.', NULL, '/img/products/product-10.webp', '64.00', NULL, 15, 'active', 1, '2026-06-02T17:00:46+00:00', '2026-06-05T09:25:22+00:00', '0.0', 0),
(953, 1, 1, 'White Oversized Tee', 'white-oversized-tee', 'SKU-STREET-011', 'Featured storefront product.', NULL, '/img/products/product-11.webp', '28.00', NULL, 18, 'active', 1, '2026-06-02T17:00:46+00:00', '2026-06-05T09:25:22+00:00', '0.0', 0),
(954, 1, 1, 'Black Star Long Sleeve', 'black-star-long-sleeve', 'SKU-STREET-012', 'Featured storefront product.', NULL, '/img/products/product-12.webp', '32.00', NULL, 14, 'active', 1, '2026-06-02T17:00:46+00:00', '2026-06-05T09:25:22+00:00', '0.0', 0),
(955, 1, 1, 'Monochrome Shorts', 'monochrome-shorts', 'SKU-STREET-013', 'Featured storefront product.', NULL, '/img/products/product-13.webp', '36.00', NULL, 16, 'active', 1, '2026-06-02T17:00:46+00:00', '2026-06-05T09:25:22+00:00', '0.0', 0),
(956, 1, 1, 'Zip Street Hoodie', 'zip-street-hoodie', 'SKU-STREET-014', 'Featured storefront product.', NULL, '/img/products/product-14.webp', '40.00', NULL, 9, 'active', 1, '2026-06-02T17:00:46+00:00', '2026-06-05T09:25:22+00:00', '0.0', 0),
(957, 1, 1, 'Layered Graphic Tee', 'layered-graphic-tee', 'SKU-STREET-015', 'Featured storefront product.', NULL, '/img/products/product-15.webp', '44.00', NULL, 21, 'active', 1, '2026-06-02T17:00:46+00:00', '2026-06-05T09:25:22+00:00', '0.0', 0),
(958, 1, 1, 'Rib Collar Tee', 'rib-collar-tee', 'SKU-STREET-016', 'Featured storefront product.', NULL, '/img/products/product-16.webp', '48.00', NULL, 19, 'active', 1, '2026-06-02T17:00:46+00:00', '2026-06-05T09:25:22+00:00', '0.0', 0),
(959, 1, 1, 'Contrast Sleeve Shirt', 'contrast-sleeve-shirt', 'SKU-STREET-017', 'Featured storefront product.', NULL, '/img/products/product-17.webp', '52.00', NULL, 13, 'active', 1, '2026-06-02T17:00:46+00:00', '2026-06-05T09:25:22+00:00', '0.0', 0),
(960, 1, 1, 'Washed Black Tee', 'washed-black-tee', 'SKU-STREET-018', 'Featured storefront product.', NULL, '/img/products/product-18.webp', '56.00', NULL, 18, 'active', 1, '2026-06-02T17:00:46+00:00', '2026-06-05T09:25:22+00:00', '0.0', 0),
(961, 1, 1, 'Minimal Star Tee', 'minimal-star-tee', 'SKU-STREET-019', 'Featured storefront product.', NULL, '/img/products/product-19.webp', '60.00', NULL, 16, 'active', 1, '2026-06-02T17:00:46+00:00', '2026-06-05T09:25:22+00:00', '0.0', 0),
(962, 1, 1, 'Heavy Cotton Hoodie', 'heavy-cotton-hoodie', 'SKU-STREET-020', 'Featured storefront product.', NULL, '/img/products/product-20.webp', '64.00', NULL, 10, 'active', 1, '2026-06-02T17:00:46+00:00', '2026-06-05T09:25:22+00:00', '0.0', 0),
(963, 1, 1, 'White Patch Long Sleeve', 'white-patch-long-sleeve', 'SKU-STREET-021', 'Featured storefront product.', NULL, '/img/products/product-21.webp', '28.00', NULL, 17, 'active', 1, '2026-06-02T17:00:46+00:00', '2026-06-05T09:25:22+00:00', '0.0', 0),
(964, 1, 1, 'Black Athletic Shorts', 'black-athletic-shorts', 'SKU-STREET-022', 'Featured storefront product.', NULL, '/img/products/product-22.webp', '32.00', NULL, 25, 'active', 1, '2026-06-02T17:00:46+00:00', '2026-06-05T09:25:22+00:00', '0.0', 0),
(965, 1, 1, 'Oversized Logo Tee', 'oversized-logo-tee', 'SKU-STREET-023', 'Featured storefront product.', NULL, '/img/products/product-23.webp', '36.00', NULL, 15, 'active', 1, '2026-06-02T17:00:46+00:00', '2026-06-05T09:25:22+00:00', '0.0', 0),
(966, 1, 1, 'Graphic Pullover', 'graphic-pullover', 'SKU-STREET-024', 'Featured storefront product.', NULL, '/img/products/product-24.webp', '40.00', NULL, 12, 'active', 1, '2026-06-02T17:00:46+00:00', '2026-06-05T09:25:22+00:00', '0.0', 0),
(967, 1, 1, 'Black Crop Tee', 'black-crop-tee', 'SKU-STREET-025', 'Featured storefront product.', NULL, '/img/products/product-25.webp', '44.00', NULL, 18, 'active', 1, '2026-06-02T17:00:46+00:00', '2026-06-05T09:25:22+00:00', '0.0', 0),
(968, 1, 1, 'White Raglan Shirt', 'white-raglan-shirt', 'SKU-STREET-026', 'Featured storefront product.', NULL, '/img/products/product-26.webp', '48.00', NULL, 13, 'active', 1, '2026-06-02T17:00:46+00:00', '2026-06-05T09:25:22+00:00', '0.0', 0),
(969, 1, 1, 'Star Sleeve Hoodie', 'star-sleeve-hoodie', 'SKU-STREET-027', 'Featured storefront product.', NULL, '/img/products/product-27.webp', '52.00', NULL, 10, 'active', 1, '2026-06-02T17:00:46+00:00', '2026-06-05T09:25:22+00:00', '0.0', 0),
(970, 1, 1, 'Monogram Tee', 'monogram-tee', 'SKU-STREET-028', 'Featured storefront product.', NULL, '/img/products/product-28.webp', '56.00', NULL, 16, 'active', 1, '2026-06-02T17:00:46+00:00', '2026-06-05T09:25:22+00:00', '0.0', 0),
(971, 1, 1, 'Loose Fit Shorts', 'loose-fit-shorts', 'SKU-STREET-029', 'Featured storefront product.', NULL, '/img/products/product-29.webp', '60.00', NULL, 22, 'active', 1, '2026-06-02T17:00:46+00:00', '2026-06-05T09:25:22+00:00', '0.0', 0),
(972, 1, 1, 'Daily Street Set', 'daily-street-set', 'SKU-STREET-030', 'Featured storefront product.', NULL, '/img/products/product-30.webp', '64.00', NULL, 8, 'active', 1, '2026-06-02T17:00:46+00:00', '2026-06-05T09:25:22+00:00', '0.0', 0),
(1483, 73, 1, 'El Cairo', 'el-cairo', 'TRAV-CAI-001', 'Egypt', NULL, '/img/destinations/cairo.webp', '260.00', NULL, 100, 'active', 1, '2026-06-05T09:28:17+00:00', '2026-06-05T09:37:51+00:00', '4.3', 124),
(1484, 73, 1, 'London', 'london', 'TRAV-LON-002', 'England', NULL, '/img/destinations/london.webp', '330.00', NULL, 100, 'active', 1, '2026-06-05T09:28:17+00:00', '2026-06-05T09:37:51+00:00', '4.6', 312),
(1485, 73, 1, 'Paris', 'paris', 'TRAV-PAR-003', 'France', NULL, '/img/destinations/paris.webp', '290.00', NULL, 100, 'active', 1, '2026-06-05T09:28:17+00:00', '2026-06-05T09:37:51+00:00', '4.5', 520),
(1486, 73, 1, 'Rome', 'rome', 'TRAV-ROM-004', 'Italy', NULL, '/img/destinations/rome.webp', '280.00', NULL, 100, 'active', 1, '2026-06-05T09:28:17+00:00', '2026-06-05T09:37:51+00:00', '4.4', 189),
(1487, 74, 1, 'Cancun', 'cancun', 'TRAV-CAN-005', 'Mexico', NULL, '/img/destinations/cancun.webp', '400.00', NULL, 100, 'active', 1, '2026-06-05T09:28:17+00:00', '2026-06-05T09:37:51+00:00', '4.8', 848),
(1488, 74, 1, 'Santorini', 'santorini', 'TRAV-SAN-006', 'Greece', NULL, '/img/destinations/santorini.webp', '450.00', NULL, 100, 'active', 1, '2026-06-05T09:28:17+00:00', '2026-06-05T09:37:51+00:00', '4.7', 663),
(1489, 74, 1, 'Tokyo', 'tokyo', 'TRAV-TOK-007', 'Japan', NULL, '/img/destinations/tokyo.webp', '500.00', NULL, 100, 'active', 1, '2026-06-05T09:28:17+00:00', '2026-06-05T09:37:51+00:00', '4.9', 912),
(1490, 74, 1, 'Bali', 'bali', 'TRAV-BAL-008', 'Indonesia', NULL, '/img/destinations/bali.webp', '380.00', NULL, 100, 'active', 1, '2026-06-05T09:28:17+00:00', '2026-06-05T09:37:51+00:00', '4.6', 745),
(1731, 73, 1, 'Classic Blue T-Shirt', 'classic-blue-t-shirt', 'FASH-TEE-001', 'T-Shirts', NULL, '/img/products/product-01.webp', '69.80', NULL, 100, 'active', 1, '2026-06-05T09:47:11+00:00', '2026-06-08T01:42:08+00:00', '4.7', 130),
(1732, 73, 1, 'Signature Shirt Collection', 'signature-shirt-collection', 'FASH-SHR-002', 'T-Shirts', NULL, '/img/products/product-02.webp', '39.00', NULL, 100, 'active', 1, '2026-06-05T09:47:11+00:00', '2026-06-08T01:42:08+00:00', '4.8', 130),
(1733, 73, 1, 'Classic Elegance Shirts', 'classic-elegance-shirts', 'FASH-SHR-003', 'T-Shirts', NULL, '/img/products/product-03.webp', '49.00', NULL, 100, 'active', 1, '2026-06-05T09:47:11+00:00', '2026-06-08T01:42:08+00:00', '4.8', 130),
(1734, 73, 1, 'Urban Check Shirt', 'urban-check-shirt', 'FASH-SHR-004', 'T-Shirts', NULL, '/img/products/product-04.webp', '59.00', NULL, 100, 'active', 1, '2026-06-05T09:47:11+00:00', '2026-06-08T01:42:08+00:00', '4.6', 118),
(1735, 74, 1, 'Elite Footwear Line', 'elite-footwear-line', 'FASH-SHO-005', 'Sneakers', NULL, '/img/products/product-05.webp', '39.00', NULL, 100, 'active', 1, '2026-06-05T09:47:11+00:00', '2026-06-08T01:42:08+00:00', '4.8', 130),
(1736, 74, 1, 'Stride in Style', 'stride-in-style', 'FASH-SHO-006', 'Sneakers', NULL, '/img/products/product-06.webp', '49.00', NULL, 100, 'active', 1, '2026-06-05T09:47:11+00:00', '2026-06-08T01:42:08+00:00', '4.8', 130),
(1737, 74, 1, 'Blue Oxford Shirt', 'blue-oxford-shirt', 'FASH-SHR-007', 'T-Shirts', NULL, '/img/products/product-07.webp', '45.00', NULL, 100, 'active', 1, '2026-06-05T09:47:11+00:00', '2026-06-08T01:42:08+00:00', '4.9', 156),
(3524, 74, 1, 'Soft Crop Top', 'soft-crop-top', 'FASH-CRP-008', 'Crop Tops', NULL, '/img/products/product-08.webp', '32.00', NULL, 100, 'active', 1, '2026-06-05T17:49:01+00:00', '2026-06-08T01:42:08+00:00', '4.6', 98),
(3533, 1, 1, 'Soft Crop Top', 'dd', 'dd', '111', NULL, '/img/products/product-08.webp', '111.00', '10.00', 1, 'active', 0, '2026-06-05T17:49:19+00:00', '2026-06-05T17:49:19+00:00', '0.0', 0),
(3550, NULL, NULL, 'qqqq', 'naaa', 'naaa', 'ssas', NULL, '/img/products/uploads/product-20260608014042-faf8b6f4397c.png', '10.00', '1.00', 0, 'active', 1, '2026-06-05T17:50:44+00:00', '2026-06-08T01:40:46+00:00', '0.0', 0);

-- --------------------------------------------------------

--
-- Table structure for table `product_images`
--

DROP TABLE IF EXISTS `product_images`;
CREATE TABLE IF NOT EXISTS `product_images` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `image_url` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alt_text` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT '0',
  `created_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `product_images_product_id_index` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product_variants`
--

DROP TABLE IF EXISTS `product_variants`;
CREATE TABLE IF NOT EXISTS `product_variants` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `sku` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `variant_name` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `color` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `size` varchar(80) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price_delta` decimal(12,2) NOT NULL DEFAULT '0.00',
  `stock_quantity` int(11) NOT NULL DEFAULT '0',
  `status` varchar(24) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `updated_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sku` (`sku`),
  KEY `product_variants_product_id_index` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
CREATE TABLE IF NOT EXISTS `reviews` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL,
  `title` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `body` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(24) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `updated_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `reviews_user_product_order_unique` (`user_id`,`product_id`,`order_id`),
  KEY `reviews_product_id_index` (`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
CREATE TABLE IF NOT EXISTS `roles` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `display_name` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `updated_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `display_name`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'Admin', '2026-06-02T06:52:43+00:00', '2026-06-08T01:42:08+00:00'),
(2, 'customer', 'Customer', '2026-06-02T06:52:43+00:00', '2026-06-08T01:42:08+00:00');

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--

DROP TABLE IF EXISTS `role_permissions`;
CREATE TABLE IF NOT EXISTS `role_permissions` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`role_id`,`permission_id`),
  KEY `role_permissions_permission_id_index` (`permission_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_permissions`
--

INSERT INTO `role_permissions` (`role_id`, `permission_id`, `created_at`) VALUES
(1, 1, '2026-06-02T06:52:43+00:00'),
(1, 2, '2026-06-02T06:52:43+00:00'),
(1, 3, '2026-06-02T06:52:43+00:00'),
(1, 4, '2026-06-02T06:52:43+00:00'),
(1, 5, '2026-06-02T06:52:43+00:00'),
(1, 6, '2026-06-02T06:52:43+00:00');

-- --------------------------------------------------------

--
-- Table structure for table `shipping_addresses`
--

DROP TABLE IF EXISTS `shipping_addresses`;
CREATE TABLE IF NOT EXISTS `shipping_addresses` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address_line` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL,
  `province` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `postal_code` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `updated_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `shipping_addresses_user_id_index` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `shipping_addresses`
--

INSERT INTO `shipping_addresses` (`id`, `user_id`, `full_name`, `phone`, `email`, `address_line`, `province`, `city`, `postal_code`, `is_default`, `created_at`, `updated_at`) VALUES
(1, 18, 'NA LYHUO', '016296206', 'Brohour179@gmail.com', 'd', 'ss', 'sss', NULL, 1, '2026-06-02T16:45:48+00:00', '2026-06-02T17:02:20+00:00'),
(2, 21, 'test', '016296206', 'tes@gmail.com', '576, Phnom penh', 'Phnompenh', 'phom penh', NULL, 1, '2026-06-03T04:09:57+00:00', '2026-06-03T04:40:30+00:00'),
(3, 22, 'Huozin', '016296206', 'te@ahdns.com', 'Phnom penh', 'Phnompenh', 'Khmr', NULL, 1, '2026-06-03T06:31:23+00:00', '2026-06-03T06:31:55+00:00'),
(4, 23, 'Chhen Seyha', '+85593557483', 'seyha23k199@gmail.com', 'HR99+8QC Phnom Penh', 'N, Borey Choukva2, 63 Street 32, Phnom Penh', 'Phnom Penh', NULL, 1, '2026-06-03T06:38:34+00:00', '2026-06-03T06:38:34+00:00'),
(5, 24, 'asas', '0162962065', 'nalyhuaaaao@gmail.com', '576, Phnom penh', 'ssd', 'phom penh', NULL, 1, '2026-06-03T07:58:29+00:00', '2026-06-03T08:07:20+00:00'),
(6, 27, 'NA LYHUO', '077219956', '225@gmail.com', 's, s', 'sss', 's', NULL, 1, '2026-06-04T15:27:30+00:00', '2026-06-04T15:27:30+00:00'),
(7, 30, 'qw', '01236598', 'aaa@gmail.com', 'ss', 'ss', 'sss', NULL, 1, '2026-06-05T09:36:37+00:00', '2026-06-05T09:36:37+00:00'),
(8, 31, 'Mahmoud', '5551234567', 'codex-ui-78d5792cc4@example.com', 'Test Street', 'Test Province', 'Test City', NULL, 1, '2026-06-05T09:47:58+00:00', '2026-06-05T09:47:58+00:00'),
(9, 32, 'Mahmoud', '5551234567', 'codex-ui-ea7247b3b3@example.com', 'Test Street', 'Test Province', 'Test City', NULL, 1, '2026-06-05T09:48:28+00:00', '2026-06-05T09:48:28+00:00'),
(10, 33, 'Mahmoud', '5551234567', 'codex-ui-2fd7e348b7@example.com', 'Test Street', 'Test Province', 'Test City', NULL, 1, '2026-06-05T09:48:44+00:00', '2026-06-05T09:48:44+00:00'),
(11, 34, 'sasas', '010100', 'nalyhuos@gmail.com', '576, Phnom penh', '000', 'phom penh', NULL, 1, '2026-06-05T10:12:06+00:00', '2026-06-05T10:12:06+00:00'),
(12, 35, 'hong', '016296206', 'hong@gmail.com', 'huo', 'huo', 'huo', NULL, 1, '2026-06-05T15:16:36+00:00', '2026-06-05T15:18:14+00:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `username` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(190) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `totp_secret` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `totp_enabled` tinyint(1) NOT NULL DEFAULT '0',
  `remember_token_hash` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `updated_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `google_id` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(190) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar_url` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `totp_secret`, `totp_enabled`, `remember_token_hash`, `created_at`, `updated_at`, `google_id`, `name`, `avatar_url`) VALUES
(16, 'nalyhuo', 'nalyhuo@gmail.com', '$2y$10$KIWUyzi.bOkyB5DvMWzUmevXWagLk1K4dv7MpPkmU1jHRn5cROEEa', '7VNNFNMIJDPCQUGW2TYPRW5DIN4P7NWH', 1, NULL, '2026-06-02T06:13:48+00:00', '2026-06-02T09:33:17+00:00', '106511078090404848853', 'Na lyhuo', 'https://lh3.googleusercontent.com/a/ACg8ocIdXO9iaZuldcKnGVrNrpXozBJzJbpgz_YIBP47wofOTKrCfw=s96-c'),
(17, 'khemsophary6', 'khemsophary6@gmail.com', '$2y$10$GmcBHRBnbw7/vTk2Nxz3JurEQtE5l8BvjaGw1CWLNPhf34IEArQN2', 'FG4I3U7MT6KJPCXEJQMGZ6VSKNEFOARE', 1, NULL, '2026-06-02T08:37:15+00:00', '2026-06-02T09:04:18+00:00', '101246850064212154154', 'khem sophary', 'https://lh3.googleusercontent.com/a/ACg8ocLKFf0gJmd3BIJHJEowlZTO9AbVQrQCggDdgrOtHynkR5EeGQ=s96-c'),
(18, 'huo', 'Brohour179@gmail.com', '$2y$10$9HnA3KBIZEZFnOkKC.Oea.u0u4.0N1Nm.oEVcxp9hfCBEuqLCcgyO', '7J7GEGWYBRM55GUOIHMZLFU4LN2QP7VW', 1, NULL, '2026-06-02T16:45:48+00:00', '2026-06-05T13:43:55+00:00', NULL, 'NA LYHUO', NULL),
(21, 'test', 'tes@gmail.com', '$2y$10$D1NbdKKFlVdUDXCCMPPAJeuBWajOQ/OP8v2k/cjDXgdt8IhFRt1CW', 'KTAV2PCZ7QTDXGNG6EDB7SQ2P3WA3YFR', 0, NULL, '2026-06-03T04:09:57+00:00', '2026-06-03T07:57:40+00:00', NULL, 'test', NULL),
(22, 'Huoa', 'te@ahdns.com', '$2y$10$8nh2BHWl0lJrxScsUiIN5uso34ZzOwcf/2LlDxsLwu9nVRpbphn.G', '656FGTIFNDL5QUQK276ELFULYZ26HKBY', 0, NULL, '2026-06-03T06:31:23+00:00', '2026-06-03T06:31:23+00:00', NULL, 'Huozin', NULL),
(23, 'hyp3gz', 'seyha23k199@gmail.com', '$2y$10$oO66LsuYrhbr.tqkRunI8Ow/rOM1tAfVSrtmwIPlznnKxtLsRHL/S', '3VGA52PGQLCQETTVUSCOEBH4LEYFYZIU', 0, NULL, '2026-06-03T06:38:34+00:00', '2026-06-03T06:38:34+00:00', NULL, 'Chhen Seyha', NULL),
(24, 'asas', 'nalyhuaaaao@gmail.com', '$2y$10$5y12iJBG91I0/eejCTH6me/ImYa2ob7EEiW7z0Z3JGlpTYXCz4KvG', '4KJFPENCTSI3ZV7VP5PEKJPV7MHLAEWY', 0, NULL, '2026-06-03T07:58:29+00:00', '2026-06-03T08:06:44+00:00', NULL, 'asas', NULL),
(27, 'ddd', '225@gmail.com', '$2y$10$5Yq5GLzI8Fx45izMnrmmZehatumYDbbWCGB6htnTL4ugnzOuy./RC', 'LJS3FJMDMTBMRGU4YUAKJNYIQFRLTLDP', 0, NULL, '2026-06-04T15:27:30+00:00', '2026-06-04T15:39:05+00:00', NULL, 'NA LYHUO', NULL),
(28, 'admin', 'admin@example.com', '$2y$10$biWCx8Cweo5EuL5K2JDQLulfpY1dxOCGf8ItgLSDADcmynZ2XqN0S', 'RN5TEPMDBDP324GTA7XKT2WQEYRQLNXB', 0, NULL, '2026-06-04T15:43:43+00:00', '2026-06-08T01:42:08+00:00', NULL, 'Admin', NULL),
(30, 'Nalyhuosss', 'aaa@gmail.com', '$2y$10$yqHcsbKUSXuVjkz317eqh.Yen7GDszkP1wy02XrDdOLK0TOhxA3tG', 'LYYQLDFM6PQGWQMGGYQFNVEQQQ26DM6S', 0, NULL, '2026-06-05T09:36:37+00:00', '2026-06-05T09:36:37+00:00', NULL, 'qw', NULL),
(31, 'mahmoud78d5792cc4', 'codex-ui-78d5792cc4@example.com', '$2y$10$eMzS491Xs3saIpbjYQQ17.VCLVGtwuBsoJvqy.ulRTnXXeRZv2Ox6', 'KUXZATTNOFKJMWSOUEVAHCMZ5OJ6QOCN', 0, NULL, '2026-06-05T09:47:58+00:00', '2026-06-05T09:47:58+00:00', NULL, 'Mahmoud', NULL),
(32, 'mahmoudea7247b3b3', 'codex-ui-ea7247b3b3@example.com', '$2y$10$wFs3fg6D4VsWdGqRJqJELOa8MbEqkJB4p8Y8MHY6J4R1xLgt2zWVe', 'HYRSMXVZRH3VWE2BVMZ33YINIIU2VY6W', 0, NULL, '2026-06-05T09:48:28+00:00', '2026-06-05T09:48:28+00:00', NULL, 'Mahmoud', NULL),
(33, 'mahmoud2fd7e348b7', 'codex-ui-2fd7e348b7@example.com', '$2y$10$ctxb.UHVbViXUnohGdviDefrCRIYYYWGeEc44wotDokccZHvfbVvK', '3IVRLIOX6GFTBQ3JC6EI4UXVVW7C5CB3', 0, NULL, '2026-06-05T09:48:43+00:00', '2026-06-05T09:48:43+00:00', NULL, 'Mahmoud', NULL),
(34, 'asasas', 'nalyhuos@gmail.com', '$2y$10$PUqQvBRbWqvcK.uyPjI72uVzBqHeNTlQG40CprEg3ebBkj.7a9vOC', 'YPITGF5EZRM4CMZSU5EWQWEPVJHTMKKK', 0, NULL, '2026-06-05T10:12:06+00:00', '2026-06-05T10:12:06+00:00', NULL, 'sasas', NULL),
(35, 'hong', 'hong@gmail.com', '$2y$10$diCm4/PbNMS76I/BiVGD1uVR/8j69vlBMTbND1EwiLEXTK6oGrpZe', 'UQIYODBUYNBM4G6XUJWAF4IIYJB4C56Z', 0, NULL, '2026-06-05T15:16:36+00:00', '2026-06-05T17:17:36+00:00', NULL, 'hong', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `user_roles`
--

DROP TABLE IF EXISTS `user_roles`;
CREATE TABLE IF NOT EXISTS `user_roles` (
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`user_id`,`role_id`),
  KEY `user_roles_role_id_index` (`role_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `user_roles`
--

INSERT INTO `user_roles` (`user_id`, `role_id`, `created_at`) VALUES
(16, 1, '2026-06-04T15:40:55+00:00'),
(28, 1, '2026-06-04T15:43:43+00:00'),
(30, 2, '2026-06-05T09:36:37+00:00'),
(31, 2, '2026-06-05T09:47:58+00:00'),
(32, 2, '2026-06-05T09:48:28+00:00'),
(33, 2, '2026-06-05T09:48:44+00:00'),
(34, 2, '2026-06-05T10:12:06+00:00'),
(35, 2, '2026-06-05T15:16:36+00:00');

-- --------------------------------------------------------

--
-- Table structure for table `wishlists`
--

DROP TABLE IF EXISTS `wishlists`;
CREATE TABLE IF NOT EXISTS `wishlists` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `wishlists_user_product_unique` (`user_id`,`product_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products` ADD FULLTEXT KEY `products_search_fulltext` (`name`,`short_description`,`description`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
