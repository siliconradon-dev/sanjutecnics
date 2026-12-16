-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Oct 05, 2025 at 04:09 PM
-- Server version: 10.4.25-MariaDB
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ps_pooja_bhanda`
--

-- --------------------------------------------------------

--
-- Table structure for table `agents`
--

CREATE TABLE `agents` (
  `id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8_bin NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `agents`
--

INSERT INTO `agents` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'A1', '2025-04-05 13:50:41', '2025-04-05 13:50:41');

-- --------------------------------------------------------

--
-- Table structure for table `branches`
--

CREATE TABLE `branches` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `branches`
--

INSERT INTO `branches` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'colombo', '2025-10-05 08:52:51', '2025-10-05 08:55:12');

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8_bin NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'B1', '2025-04-05 13:47:20', '2025-04-05 13:47:20');

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `district_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name_en` varchar(45) COLLATE utf8_bin NOT NULL,
  `name_si` varchar(45) COLLATE utf8_bin NOT NULL,
  `name_ta` varchar(45) COLLATE utf8_bin NOT NULL,
  `sub_name_en` varchar(45) COLLATE utf8_bin NOT NULL,
  `sub-name_si` varchar(45) COLLATE utf8_bin NOT NULL,
  `sub_name_ta` varchar(45) COLLATE utf8_bin NOT NULL,
  `post_code` varchar(45) COLLATE utf8_bin NOT NULL,
  `latitude` decimal(8,2) NOT NULL,
  `longitude` decimal(8,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`id`, `district_id`, `name_en`, `name_si`, `name_ta`, `sub_name_en`, `sub-name_si`, `sub_name_ta`, `post_code`, `latitude`, `longitude`, `created_at`, `updated_at`) VALUES
(1, 1, 'default', 'default', 'default', 'default', 'default', 'default', '23', '221.00', '22.00', '2024-11-09 09:32:36', '2024-11-09 09:32:36');

-- --------------------------------------------------------

--
-- Table structure for table `colors`
--

CREATE TABLE `colors` (
  `id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8_bin NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `colors`
--

INSERT INTO `colors` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Red', '2025-03-04 07:53:03', '2025-03-06 03:11:05'),
(2, 'Blue', '2025-03-04 08:16:45', '2025-03-06 03:11:14'),
(4, 'Green', '2025-03-05 07:02:26', '2025-03-06 03:11:29'),
(5, 'Pink', '2025-03-05 12:03:15', '2025-03-06 03:11:42'),
(6, 'Gray', '2025-03-05 12:03:36', '2025-03-06 03:11:48'),
(11, 'Black', '2025-03-06 03:15:00', '2025-03-06 03:15:00'),
(12, 'Yellow', '2025-03-06 03:15:10', '2025-03-06 03:15:10'),
(13, 'Silver', '2025-03-06 03:15:20', '2025-03-06 03:15:20'),
(14, 'Gold', '2025-03-06 03:15:26', '2025-03-06 03:15:26'),
(15, 'Rose Gold', '2025-03-06 03:15:35', '2025-03-06 03:15:35'),
(16, 'Midnight Green', '2025-03-06 03:15:53', '2025-03-06 03:15:53'),
(17, 'Space Gray', '2025-03-06 03:16:11', '2025-03-06 03:16:11'),
(18, 'Pacific Blue', '2025-03-06 03:16:27', '2025-03-06 03:16:27'),
(19, 'Phantom Black', '2025-03-06 03:16:45', '2025-03-06 03:16:45'),
(20, 'Mystic Bronze', '2025-03-06 03:17:01', '2025-03-06 03:17:01'),
(21, 'Titanium', '2025-03-06 03:17:14', '2025-03-06 03:17:14'),
(22, 'Graphite', '2025-03-06 03:17:31', '2025-03-06 03:17:31'),
(23, 'Ocean Blue', '2025-03-06 03:17:40', '2025-03-06 03:17:40'),
(24, 'Lavender', '2025-03-06 03:17:56', '2025-03-06 03:17:56'),
(25, 'Mint Green', '2025-03-06 03:18:06', '2025-03-06 03:18:06'),
(26, 'Coral', '2025-03-06 03:18:17', '2025-03-06 03:18:17'),
(27, 'Bronze', '2025-03-06 03:18:38', '2025-03-06 03:18:38');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customer_name` varchar(255) COLLATE utf8_bin NOT NULL,
  `contact_number` varchar(45) COLLATE utf8_bin NOT NULL,
  `cities_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `email` varchar(255) COLLATE utf8_bin DEFAULT NULL,
  `address_line_1` varchar(255) COLLATE utf8_bin DEFAULT NULL,
  `address_line_2` varchar(255) COLLATE utf8_bin DEFAULT NULL,
  `due_amount` decimal(10,2) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `city_name` varchar(255) COLLATE utf8_bin DEFAULT NULL,
  `customer_id` varchar(100) COLLATE utf8_bin DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `customer_name`, `contact_number`, `cities_id`, `status_id`, `created_at`, `updated_at`, `email`, `address_line_1`, `address_line_2`, `due_amount`, `user_id`, `city_name`, `customer_id`) VALUES
(1, 'Customer', '0786835563', 1, 1, '2025-03-15 21:21:56', '2025-03-21 22:25:18', 'Customer@gmail.com', 'Elpitiya', NULL, '1500.00', 1, 'Elpitiya', '1');

-- --------------------------------------------------------

--
-- Table structure for table `dealers`
--

CREATE TABLE `dealers` (
  `id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8_bin NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `dealers`
--

INSERT INTO `dealers` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'De1', '2025-04-05 13:50:30', '2025-04-05 13:50:30');

-- --------------------------------------------------------

--
-- Table structure for table `distributors`
--

CREATE TABLE `distributors` (
  `id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8_bin NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `distributors`
--

INSERT INTO `distributors` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'D1', '2025-04-05 13:50:20', '2025-04-05 13:50:20');

-- --------------------------------------------------------

--
-- Table structure for table `districts`
--

CREATE TABLE `districts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `province_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name_en` varchar(45) COLLATE utf8_bin NOT NULL,
  `name_si` varchar(45) COLLATE utf8_bin NOT NULL,
  `name_ta` varchar(45) COLLATE utf8_bin NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `districts`
--

INSERT INTO `districts` (`id`, `province_id`, `name_en`, `name_si`, `name_ta`, `created_at`, `updated_at`) VALUES
(1, 1, 'default', 'default', 'default', '2024-11-09 09:32:36', '2024-11-09 09:32:36');

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `expense_title` varchar(225) COLLATE utf8_bin NOT NULL,
  `details` longtext COLLATE utf8_bin NOT NULL,
  `expense_date` date NOT NULL,
  `amount` decimal(8,2) NOT NULL,
  `expense_categories_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `expense_categories`
--

CREATE TABLE `expense_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(45) COLLATE utf8_bin NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8_bin NOT NULL,
  `connection` text COLLATE utf8_bin NOT NULL,
  `queue` text COLLATE utf8_bin NOT NULL,
  `payload` longtext COLLATE utf8_bin NOT NULL,
  `exception` longtext COLLATE utf8_bin NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `fruits`
--

CREATE TABLE `fruits` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(8,2) NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `min_quantity` int(11) NOT NULL DEFAULT 0,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `fruits`
--

INSERT INTO `fruits` (`id`, `name`, `price`, `description`, `quantity`, `min_quantity`, `category`, `image`, `created_at`, `updated_at`) VALUES
(2, 'apple', '100.00', 'rr3rs', 17, 4, 'tropical', 'upload/fruits/1759599192_download.jpeg', '2025-10-04 12:34:45', '2025-10-04 17:35:24'),
(3, 'orange', '120.00', 'ervevv', 5, 2, 'tropical', 'upload/fruits/1759599314_download (1).jpeg', '2025-10-04 17:06:03', '2025-10-04 17:35:31');

-- --------------------------------------------------------

--
-- Table structure for table `fruit_baskets`
--

CREATE TABLE `fruit_baskets` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `qty` int(11) NOT NULL DEFAULT 1,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_fruit_cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `fruit_baskets`
--

INSERT INTO `fruit_baskets` (`id`, `name`, `price`, `qty`, `category`, `description`, `total_fruit_cost`, `created_at`, `updated_at`) VALUES
(1, 'basket test', '11.00', 4, 'berries', 'aghfhv', '225.00', '2025-10-04 13:33:12', '2025-10-04 13:33:12'),
(2, 'wqdw', '5.00', 9, 'citrus', 'qwdqd', '120.00', '2025-10-04 13:43:30', '2025-10-04 13:43:30'),
(3, 'sample basket', '1200.00', 5, 'tropical', 'test desc', '270.00', '2025-10-04 17:39:06', '2025-10-04 17:39:06'),
(4, 'sample basket 2', '2500.00', 11, 'tropical', 'wkshkjh', '440.00', '2025-10-04 17:56:08', '2025-10-04 17:56:08');

-- --------------------------------------------------------

--
-- Table structure for table `fruit_basket_fruit`
--

CREATE TABLE `fruit_basket_fruit` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `fruit_basket_id` bigint(20) UNSIGNED NOT NULL,
  `fruit_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `fruit_basket_fruit`
--

INSERT INTO `fruit_basket_fruit` (`id`, `fruit_basket_id`, `fruit_id`, `quantity`, `created_at`, `updated_at`) VALUES
(1, 2, 2, 2, '2025-10-04 13:43:30', '2025-10-04 13:43:30'),
(2, 3, 2, 2, '2025-10-04 17:39:06', '2025-10-04 17:39:06'),
(3, 3, 3, 1, '2025-10-04 17:39:06', '2025-10-04 17:39:06'),
(4, 4, 3, 2, '2025-10-04 17:56:08', '2025-10-04 17:56:08'),
(5, 4, 2, 2, '2025-10-04 17:56:08', '2025-10-04 17:56:08');

-- --------------------------------------------------------

--
-- Table structure for table `hold_orders`
--

CREATE TABLE `hold_orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `customers_id` bigint(20) UNSIGNED DEFAULT NULL,
  `users_id` bigint(20) UNSIGNED DEFAULT NULL,
  `hold_reference` varchar(255) COLLATE utf8_bin NOT NULL,
  `hold_status` enum('ACTIVE','DEACTIVE') COLLATE utf8_bin NOT NULL DEFAULT 'ACTIVE',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `hold_order_items`
--

CREATE TABLE `hold_order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `users_id` bigint(20) UNSIGNED DEFAULT NULL,
  `items_id` bigint(20) UNSIGNED DEFAULT NULL,
  `hold_orders_id` bigint(20) UNSIGNED DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `discount_type` enum('FIXED','PERCENTAGE') COLLATE utf8_bin NOT NULL DEFAULT 'FIXED',
  `discount` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `inhouseitemstock`
--

CREATE TABLE `inhouseitemstock` (
  `id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8_bin NOT NULL,
  `qty` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `item_code` varchar(225) COLLATE utf8_bin NOT NULL,
  `item_name` varchar(225) COLLATE utf8_bin NOT NULL,
  `suppliers_id` bigint(20) UNSIGNED DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `minimum_qty` int(11) DEFAULT NULL,
  `purchase_price` decimal(12,2) NOT NULL,
  `retail_price` decimal(12,2) NOT NULL,
  `wholesale_price` decimal(12,2) NOT NULL,
  `start_qty` int(11) DEFAULT NULL,
  `image_path` varchar(225) COLLATE utf8_bin DEFAULT NULL,
  `status_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `description` text COLLATE utf8_bin DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `item_code`, `item_name`, `suppliers_id`, `quantity`, `minimum_qty`, `purchase_price`, `retail_price`, `wholesale_price`, `start_qty`, `image_path`, `status_id`, `created_at`, `updated_at`, `description`) VALUES
(1, '18426', '1 1/2\" GOLD PLATED LOTUS WITH BASE & ACRYLIC BOX', 2, 123, 1, '12500.00', '15000.00', '15000.00', 3, '202507171213426qjrui5yocfdytjm1zh9.jpeg', 1, '2025-07-17 18:36:05', '2025-10-05 13:34:48', '1 1/2\" GOLD PLATED LOTUS WITH BASE & ACRYLIC BOX (24K GOLD PLATED)'),
(2, '72010', '1\" 24K GOLD PLATED PLAIN RUWANWELISEYA MODEL PAGODA', 2, 0, 1, '7000.00', '9500.00', '9500.00', 3, '20250717121423ikdfkylngmchu2oj0zgl.jpeg', 1, '2025-07-17 18:41:03', '2025-08-19 11:29:14', '1\" 24K GOLD PLATED PLAIN RUWANWELISEYA MODEL PAGODA'),
(3, '95970', '1\" 24K GOLD PLATED LINE RUWANWELISEYA MODEL PAGODA WITH BASE & ACRYLIC BOX', 2, 1, 1, '7000.00', '9500.00', '9500.00', 2, '20250717015043vdkxixcwa0wcfnemsbmf.jpeg', 1, '2025-07-17 20:50:43', '2025-08-19 10:56:16', '1\" 24K GOLD PLATED LINE RUWANWELISEYA MODEL PAGODA WITH BASE & ACRYLIC BOX'),
(4, '09841', '1\" 24K GOLD PLATED BUDDHA STATUE', 2, 4, 1, '12500.00', '20000.00', '20000.00', 5, '20250717015657bojzv3rgidbjcqbftlx6.jpeg', 1, '2025-07-17 20:56:57', '2025-08-19 12:35:12', '1\" 24K GOLD PLATED BUDDHA STATUE'),
(5, '37168', '1 1/2\" 24K GOLD PLATED GANGARAMA MODEL PAGODA', 2, 37, 1, '18000.00', '25000.00', '25000.00', 1, '20250717020222yb2sodo19ijxvxf351gn.jpeg', 1, '2025-07-17 21:02:22', '2025-10-05 13:43:44', '1 1/2\" 24K GOLD PLATED GANGARAMA MODEL PAGODA'),
(6, '77503', '1 1/2\" 24K PLAIN RUWANWELISEYA MODEL PAGODA', 2, 0, 1, '18000.00', '25000.00', '25000.00', 5, '20250717020453uoeberkeeimpxubyxa7p.jpeg', 1, '2025-07-17 21:04:53', '2025-08-19 12:35:12', '1 1/2\" 24K PLAIN RUWANWELISEYA MODEL PAGODA'),
(7, '41772', '1 1/2\" 24K GOLD PLATED CARVING RUWANWELISEYA MODEL PAGODA WITH BASE & ACRYLIC BOX', 2, 0, 1, '20000.00', '25000.00', '25000.00', 2, '20250717021042siube1fze7w02bsthqnc.jpeg', 1, '2025-07-17 21:10:42', '2025-08-19 12:30:35', '1 1/2\" 24K GOLD PLATED CARVING RUWANWELISEYA MODEL PAGODA WITH BASE & ACRYLIC BOX'),
(8, '40918', '2 3/4\" 24K GOLD PLATED CARVING STONE RUWANWELISEYA MODEL PAGODA WITH BASE & ACRYLIC BOX', 2, 0, 1, '30000.00', '45000.00', '45000.00', 1, '20250717042643feeioutmk25duunmqunh.jpeg', 1, '2025-07-17 23:26:43', '2025-08-19 12:12:29', '2 3/4\" 24K GOLD PLATED CARVING STONE RUWANWELISEYA MODEL PAGODA WITH BASE & ACRYLIC BOX'),
(9, '06496', '2\" 24K GOLD PLATED PUNKALASA WITH BASE & ACRALIC BOX', 2, 1, 1, '18000.00', '30000.00', '30000.00', 2, '20250717045815jmmicwofsrbkh4jf77nf.jpeg', 1, '2025-07-17 23:58:15', '2025-08-19 12:05:08', '2\" 24K GOLD PLATED PUNKALASA WITH BASE & ACRALIC BOX'),
(10, '97849', '8\" 24K GOLD PLATED CARVING RUWANWELISEYA PAGODA WITH BASE & ACRYLIC BOX', 2, 1, 1, '200000.00', '250000.00', '250000.00', 1, '202507170512076rmaq5pe2a5pj0wg6e1d.jpeg', 1, '2025-07-18 00:12:07', '2025-07-18 00:12:07', '8\" 24K GOLD PLATED CARVING RUWANWELISEYA PAGODA WITH BASE & ACRYLIC BOX'),
(11, '63957', '1 1/2\" 24K GOLD PLATED MANJUSAWA WITH LOTUS BASE WITH BASE & ACRYLIC BOX', 2, 0, 1, '20000.00', '25000.00', '25000.00', 1, '20250717065038g0ufbsv3vwwyd8wot1ek.jpeg', 1, '2025-07-18 01:50:38', '2025-08-19 08:47:10', '1 1/2\" 24K GOLD PLATED MANJUSAWA WITH LOTUS BASE WITH BASE & ACRYLIC BOX'),
(12, '20599', '9\" 24K GOLD PLATED PATHTHIRIPPUWA MODEL WITH BASE & ACRYLIC BOX', 2, 0, 1, '290000.00', '325000.00', '325000.00', 1, '202507170729411xgk0ki6qozct1gitb7a.jpeg', 1, '2025-07-18 02:29:41', '2025-08-19 08:47:10', '9\" 24K GOLD PLATED PATHTHIRIPPUWA MODEL WITH BASE & ACRYLIC BOX'),
(13, '12968', '5\" 24K GOLD PLATED (GOLD DUST) BUDDHA STATUE WITH BASE & ACRYLIC BOX', 2, 0, 1, '110000.00', '135000.00', '135000.00', 1, '20250717073637etegqu2wei97pozwlr2r.jpeg', 1, '2025-07-18 02:36:37', '2025-08-19 08:47:10', '5\" 24K GOLD PLATED (GOLD DUST) BUDDHA STATUE WITH BASE & ACRYLIC BOX'),
(14, '41093', '5 1/2\" 24K GOLD PLATED DHANTHADATHU MODEL  WITH BASE & ACRYLIC BOX', 2, 1, 1, '70000.00', '90000.00', '90000.00', 1, '20250718125404zuflk5lr3uijban3qre7.jpeg', 1, '2025-07-18 19:54:04', '2025-07-18 19:54:04', '5 1/2\" 24K GOLD PLATED DHANTHADATHU MODEL  WITH BASE & ACRYLIC BOX'),
(15, '91736', '6\" 24K GOLD PLATED KIRIWEHERA  PAGODA MODEL WITH BASE & ACRYLIC BOX', 2, 1, 1, '120000.00', '150000.00', '150000.00', 1, '20250718125703yyjjxm14po9goxxosnqg.jpeg', 1, '2025-07-18 19:57:03', '2025-07-18 19:57:03', '6\" 24K GOLD PLATED KIRIWEHERA  PAGODA MODEL WITH BASE & ACRYLIC BOX'),
(16, '91652', '7\" 24K GOLD PLATED CARVING PAGODA  WITH BASE & ACRYLIC BOX', 2, 1, 1, '100000.00', '120000.00', '120000.00', 1, '20250718010102rr79kjukdoocechcsw2a.jpeg', 1, '2025-07-18 20:01:02', '2025-07-18 20:01:02', '7\" 24K GOLD PLATED CARVING PAGODA  WITH BASE & ACRYLIC BOX'),
(17, '00024', '4\" 24K GOLD PLATED ELEPHANT WITH KARADUWA (WITH DARK BLUE SAPPHIRE STONE)', 2, 1, 1, '150000.00', '170000.00', '170000.00', 1, '20250718011047cpbjd5zy8irxwaenuhbz.jpeg', 1, '2025-07-18 20:10:47', '2025-07-18 20:10:47', '4\" 24K GOLD PLATED ELEPHANT WITH KARADUWA (WITH DARK BLUE SAPPHIRE STONE)'),
(18, '13355', '5 1/2\" 24K GOLD PLATED PUNKALASA WITH BASE & ACRYLIC BOX', 2, 1, 1, '115000.00', '135000.00', '135000.00', 1, '20250718011440fx96exhivmaidjjgxmrs.jpeg', 1, '2025-07-18 20:14:40', '2025-07-18 20:14:40', '5 1/2\" 24K GOLD PLATED PUNKALASA WITH BASE & ACRYLIC BOX'),
(19, '93341', '4\" 24K GOLD PLATED CARVING PAGODA WITH BASE & ACRYLIC BOX', 2, 1, 1, '38000.00', '52000.00', '52000.00', 1, '20250718012216rvm4xwvppemer7ovaxbc.jpeg', 1, '2025-07-18 20:22:16', '2025-07-18 20:22:16', '4\" 24K GOLD PLATED CARVING PAGODA WITH BASE & ACRYLIC BOX'),
(20, '92997', '24K GOLD PLATED 3\" PATHTHARAYA WITH THREE ELEPHANT STAND WITH BASE & ACRYLIC BOX', 2, 1, 1, '115000.00', '135000.00', '135000.00', 1, '20250718013742dpc5bablzimdbiwfw7jf.jpeg', 1, '2025-07-18 20:37:42', '2025-07-18 20:37:42', '24K GOLD PLATED 3\" PATHTHARAYA WITH THREE ELEPHANT STAND WITH BASE & ACRYLIC BOX'),
(21, '25600', '24K GOLD PLATED 6\" COW CART WITH BASE & ACRYLIC BOX', 2, 1, 1, '150000.00', '175000.00', '175000.00', 1, '202507180145130tlh2qu5wulmncegpyav.jpeg', 1, '2025-07-18 20:45:13', '2025-07-18 20:45:13', '24K GOLD PLATED 6\" COW CART WITH BASE & ACRYLIC BOX'),
(22, '52979', '4\" 24K GOLD PLATED SHWEDAGON PAGODA MODEL WITH BASE & ACRYLIC BOX', 2, 1, 1, '50000.00', '65000.00', '65000.00', 1, '2025071801493778zlucl2h5cyz6mtnpae.jpeg', 1, '2025-07-18 20:49:37', '2025-07-18 20:49:37', '4\" 24K GOLD PLATED SHWEDAGON PAGODA MODEL WITH BASE & ACRYLIC BOX'),
(23, '35098', '3\" 24K GOLD PLATED MANEL WATHTHA BUDDHA STATUE WITH BASE & ACRYLIC BOX', 2, 1, 1, '40000.00', '65000.00', '65000.00', 1, '20250718015142k2xjqbwap7pw4ovgnxrn.jpeg', 1, '2025-07-18 20:51:42', '2025-07-18 20:51:42', '3\" 24K GOLD PLATED MANEL WATHTHA BUDDHA STATUE WITH BASE & ACRYLIC BOX'),
(24, '68639', '3\" 24K GOLD PLATED DETAIL SRI PATHULA MODEL WITH BASE & ACRYLIC BOX', 2, 1, 1, '25000.00', '37500.00', '37500.00', 1, '20250718015314c3wfxzwzongzuju60yg3.jpeg', 1, '2025-07-18 20:53:14', '2025-07-18 20:53:14', '3\" 24K GOLD PLATED DETAIL SRI PATHULA MODEL WITH BASE & ACRYLIC BOX'),
(25, '09607', '2\" 24K GOLD PLATED NEW DHANTHADATHUN WAHANSE WITH BASE & ACRYLIC BOX', 2, 1, 1, '20000.00', '35000.00', '35000.00', 1, '20250718015645qow1nq6vimjwmmroogzb.jpeg', 1, '2025-07-18 20:56:45', '2025-07-18 20:56:45', '2\" 24K GOLD PLATED NEW DHANTHADATHUN WAHANSE WITH BASE & ACRYLIC BOX'),
(26, '58046', '4\" 24K GOLD PLATED GANESH STATUE WITH BASE & ACRYLIC BOX', 2, 1, 1, '75000.00', '95000.00', '95000.00', 1, '20250718020057fluww9a8ezb6oxo2yeqp.jpeg', 1, '2025-07-18 21:00:57', '2025-07-18 21:00:57', '4\" 24K GOLD PLATED GANESH STATUE WITH BASE & ACRYLIC BOX'),
(27, '72278', '3\" 24K GOLD PLATED CARVING PAGODA MODEL WITH BASE & ACRYLIC BOX', 2, 2, 2, '25000.00', '35000.00', '35000.00', 2, '20250718020316pyhfpnwhvz3acgpe9as0.jpeg', 1, '2025-07-18 21:03:16', '2025-07-18 21:03:16', '3\" 24K GOLD PLATED CARVING PAGODA MODEL WITH BASE & ACRYLIC BOX'),
(28, '37253', '3\" 24K GOLD PLATED SURFACE CARVING PAGODA WITH BASE &ACRYLIC BOX', 2, 1, 1, '35000.00', '50000.00', '50000.00', 1, '20250718020547tasihdpblb1g7sdtybgd.jpeg', 1, '2025-07-18 21:05:47', '2025-07-18 21:05:47', '3\" 24K GOLD PLATED SURFACE CARVING PAGODA WITH BASE &ACRYLIC BOX'),
(29, '81052', '5 1/2\"  24K GOLD PLATED CARVING PAGODA  WITH BASE & ACRYLIC BOX', 2, 1, 1, '55000.00', '75000.00', '75000.00', 1, '20250718020938isps4aptos0fjbturdnt.jpeg', 1, '2025-07-18 21:09:38', '2025-07-18 21:09:38', '5 1/2\"  24K GOLD PLATED CARVING PAGODA  WITH BASE & ACRYLIC BOX'),
(30, '61251', '24K GOLD PLATED DECORATED SEA SHELL WITH BASE & ACRYLIC BOX', 2, 1, 1, '20000.00', '30000.00', '30000.00', 1, '202507180215209zi19hplqorei4re9lc0.jpeg', 1, '2025-07-18 21:15:20', '2025-07-18 21:15:20', '24K GOLD PLATED DECORATED SEA SHELL WITH BASE & ACRYLIC BOX'),
(31, '02088', '24K GOLD PLATED 10\" TRUNK UP DECORATED ELEPHANT WITH BASE & ACRYLIC BOX', 2, 1, 1, '250000.00', '325000.00', '325000.00', 1, '20250718025750km9byaijc9lp8qcbgdzm.jpeg', 1, '2025-07-18 21:21:12', '2025-07-18 21:57:50', '24K GOLD PLATED 10\" TRUNK UP DECORATED ELEPHANT WITH BASE & ACRYLIC BOX'),
(32, '33230', 'IR01 GOLD PLATED RING', 2, 1, 1, '4500.00', '6000.00', '6000.00', 1, '20250718022231xaaluj9muus4sqwbrkrf.jpeg', 1, '2025-07-18 21:22:31', '2025-07-18 21:22:31', 'IR01 GOLD PLATED RING'),
(33, '00644', 'IR03 GOLD PLATED RING', 2, 1, 1, '4500.00', '6000.00', '6000.00', 1, '20250718022725w0ygx32ymwo7ytdpqo6p.jpeg', 1, '2025-07-18 21:27:25', '2025-07-18 21:27:25', 'IR03 GOLD PLATED RING'),
(34, '59588', 'IR05 GOLD PLATED RING', 2, 1, 1, '4500.00', '6000.00', '6000.00', 1, '20250718023042oyzigmfhvizmuu9ymc3p.jpeg', 1, '2025-07-18 21:30:42', '2025-07-18 21:30:42', 'IR05 GOLD PLATED RING'),
(35, '23415', 'IR04 GOLD PLATED RING', 2, 1, 1, '4500.00', '6000.00', '6000.00', 1, '202507180234369cm9w3eezwo6aqppxraz.jpeg', 1, '2025-07-18 21:34:36', '2025-07-18 21:34:36', 'IR04 GOLD PLATED RING'),
(36, '62883', 'IR06 GOLD PLATED RING', 2, 1, 1, '4500.00', '6000.00', '6000.00', 1, '20250718023643eby5pblraqpfjnjeqt67.jpeg', 1, '2025-07-18 21:36:43', '2025-07-18 21:36:43', 'IR06 GOLD PLATED RING'),
(37, '36360', 'IR07 GOLD PLATED RING', 2, 1, 1, '4500.00', '6000.00', '6000.00', 1, '20250718023748knwwf2lheagkj5gxh3ai.jpeg', 1, '2025-07-18 21:37:48', '2025-07-18 21:37:48', 'IR07 GOLD PLATED RING'),
(38, '91154', 'IR08 GOLD PLATED RING', 2, 1, 1, '4500.00', '6000.00', '6000.00', 1, '20250718023932slvvb3dhgnsllos39kbs.jpeg', 1, '2025-07-18 21:39:32', '2025-07-18 21:39:32', 'IR08 GOLD PLATED RING'),
(39, '30457', 'IR09 GOLD PLATED RING', 2, 1, 1, '4500.00', '6000.00', '6000.00', 1, '20250718024038mtp7gscvq5wpt6mtkmmt.jpeg', 1, '2025-07-18 21:40:38', '2025-07-18 21:40:38', 'IR09 GOLD PLATED RING'),
(40, '93737', 'IR10 GOLD PLATED RING', 2, 1, 1, '4500.00', '6000.00', '6000.00', 1, '20250718024208bwoa0drdbxcwfore8dxk.jpeg', 1, '2025-07-18 21:42:08', '2025-07-18 21:42:08', 'IR10 GOLD PLATED RING'),
(41, '43828', 'IR11 GOLD PLATED RING', 2, 1, 1, '4500.00', '6000.00', '6000.00', 1, '20250718024345ulk5tofxunnlxeju58k3.jpeg', 1, '2025-07-18 21:43:45', '2025-07-18 21:43:45', 'IR11 GOLD PLATED RING'),
(42, '32712', 'IR12 GOLD PLATED RING', 2, 1, 1, '4500.00', '6000.00', '6000.00', 1, '202507180244545arhtenp2ded4vm5bhet.jpeg', 1, '2025-07-18 21:44:54', '2025-07-18 21:44:54', 'IR12 GOLD PLATED RING'),
(43, '57136', 'IR13 GOLD PLATED RING', 2, 1, 1, '4500.00', '6000.00', '6000.00', 1, '20250718024721ecz5zupnbr8t8l0yl2jd.jpeg', 1, '2025-07-18 21:47:21', '2025-07-18 21:47:21', 'IR13 GOLD PLATED RING'),
(44, '89169', 'IR14 GOLD PLATED RING', 2, 1, 1, '5000.00', '7000.00', '7000.00', 1, '20250718025024e5ntjzqwcitbti5mfk4k.jpeg', 1, '2025-07-18 21:50:24', '2025-07-18 21:50:24', 'IR14 GOLD PLATED RING'),
(45, '66837', 'IR15 GOLD PLATED RING', 2, 1, 1, '5000.00', '7000.00', '7000.00', 1, '20250718025122jofpz8agx6zi9pg5xmdi.jpeg', 1, '2025-07-18 21:51:22', '2025-07-18 21:51:22', 'IR15 GOLD PLATED RING'),
(46, '62837', '2 FEET CARVING PAGODA WITH LOTUS BASE 24K REAL GOLD PLATED WITH BASE & ACRYLIC BOX', 2, 1, 1, '3500.00', '4500.00', '4500.00', 20, '20250718052058smfedh1mreoou4kc47qt.jpeg', 1, '2025-07-18 23:44:07', '2025-07-19 00:20:58', '2 FEET CARVING PAGODA WITH LOTUS BASE 24K REAL GOLD PLATED WITH BASE & ACRYLIC BOX'),
(47, '23824', '4\" CARVING ELEPHANT 24K GOLD PLATED WITH BASE & ACRYLIC BOX', 2, 1, 1, '25000.00', '40000.00', '40000.00', 1, '20250718050746d5rcqprlplxxitmnoerq.jpeg', 1, '2025-07-18 23:55:07', '2025-07-19 00:07:46', '4\" CARVING ELEPHANT 24K GOLD PLATED WITH BASE & ACRYLIC BOX'),
(48, '19067', '3\" ELEPHANT WITH KARANDUWA 24K GOLD PLATED WITH BASE & ACRYLIC BOX', 2, 1, 1, '65000.00', '80000.00', '80000.00', 1, '20250718051451dubvvnti6bctmghtlxmy.jpeg', 1, '2025-07-18 23:57:08', '2025-07-19 00:14:51', '3\" ELEPHANT WITH KARANDUWA 24K GOLD PLATED WITH BASE & ACRYLIC BOX'),
(49, '54946', '3\" ELEPHANT WITH KARANDUWA PERAHARA (ANGULIMALA DESIGN) WITH BASE & ACRYLIC BOX', 2, 1, 1, '65000.00', '80000.00', '80000.00', 1, '20250718051219u6vatb3fcboew4h62wk0.jpeg', 1, '2025-07-19 00:00:03', '2025-07-19 00:12:19', '3\" ELEPHANT WITH KARANDUWA PERAHARA (ANGULIMALA DESIGN) WITH BASE & ACRYLIC BOX'),
(50, '74792', '3\" PERAHERA ELEPHANT WITH KARADUWA & CHAMARA WITH BASE & ACRYLIC BOX', 2, 1, 1, '75000.00', '90000.00', '90000.00', 1, '20250718051346sljqox0dzu4ivkfrjffr.jpeg', 1, '2025-07-19 00:05:47', '2025-07-19 00:13:46', '3\" PERAHERA ELEPHANT WITH KARADUWA & CHAMARA WITH BASE & ACRYLIC BOX'),
(51, '85774', 'Test', 2, 1, 1, '6464.00', '4566.00', '4566.00', 1, '20250718052023bvielozrfubstqagribm.jpeg', 1, '2025-07-19 00:20:23', '2025-07-19 00:20:23', 'Test');

-- --------------------------------------------------------

--
-- Table structure for table `item_categories`
--

CREATE TABLE `item_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `categories` varchar(255) COLLATE utf8_bin NOT NULL,
  `description` varchar(500) COLLATE utf8_bin NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `item_categories`
--

INSERT INTO `item_categories` (`id`, `categories`, `description`, `created_at`, `updated_at`) VALUES
(1, '24K GOLD PLATED KARANDU', '24K GOLD PLATED KARANDU', '2025-07-16 00:25:01', '2025-07-16 00:25:01'),
(2, '24K GOLD PLATED KARANDU', '24K GOLD PLATED KARANDU', '2025-07-16 00:25:02', '2025-07-16 00:25:02'),
(3, '925 SILVER PLAIN RING', 'MATERIAL SILVER, NO STONES', '2025-07-16 00:26:55', '2025-07-16 00:26:55'),
(4, '925 SILVER STONE RINGS', '925 SILVER , STONE RINGS', '2025-07-16 00:27:57', '2025-07-16 00:27:57'),
(5, '925 SILVER STONE RINGS', '925 SILVER , STONE RINGS', '2025-07-16 00:27:57', '2025-07-16 00:27:57'),
(6, '925 SILVER CHAIN', '925 SILVER CHAIN', '2025-07-16 00:28:17', '2025-07-16 00:28:17');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8_bin NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_11_000000_create_statuses_table', 1),
(2, '2014_10_11_000001_create_roles_table', 1),
(3, '2014_10_12_000000_create_users_table', 1),
(4, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(5, '2014_10_12_200000_add_two_factor_columns_to_users_table', 1),
(6, '2019_08_19_000000_create_failed_jobs_table', 1),
(7, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(8, '2024_11_25_132922_create_sessions_table', 1),
(9, '2024_11_25_165000_create_suppliers_table', 1),
(10, '2024_11_25_165647_create_items_table', 1),
(11, '2024_11_25_170214_create_stock_updates_table', 1),
(12, '2024_11_25_170325_create_expense_categories_table', 1),
(13, '2024_11_25_170516_create_permissions_table', 1),
(14, '2024_11_25_170605_create_roles_has_permissions_table', 1),
(15, '2024_11_25_170644_create_expenses_table', 1),
(16, '2024_11_25_170716_create_provinces_table', 1),
(17, '2024_11_25_170802_create_districts_table', 1),
(18, '2024_11_25_170823_create_cities_table', 1),
(19, '2024_11_25_170842_create_customers_table', 1),
(20, '2024_11_25_170905_create_settings_table', 1),
(22, '2024_11_27_181716_create_sales_table', 2),
(23, '2024_11_28_181801_create_sales_items_table', 2),
(24, '2024_11_28_181823_create_hold_orders_table', 2),
(25, '2024_11_28_181830_create_hold_order_items_table', 2),
(26, '2024_11_29_151838_create_item_categories_table', 2),
(29, '2024_12_09_174448_create_payments_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `mobile_imeis`
--

CREATE TABLE `mobile_imeis` (
  `id` int(11) NOT NULL,
  `mobile_item_id` int(11) DEFAULT NULL,
  `imei_number` varchar(15) COLLATE utf8_bin DEFAULT NULL,
  `purchase_status_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `mobile_items`
--

CREATE TABLE `mobile_items` (
  `id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8_bin NOT NULL,
  `brand_id` int(11) DEFAULT NULL,
  `model_id` int(11) DEFAULT NULL,
  `description` text COLLATE utf8_bin DEFAULT NULL,
  `color_id` int(11) DEFAULT NULL,
  `storage_id` int(11) DEFAULT NULL,
  `ram_id` int(11) DEFAULT NULL,
  `weight` varchar(255) COLLATE utf8_bin DEFAULT NULL,
  `size` varchar(255) COLLATE utf8_bin DEFAULT NULL,
  `distributor_id` int(11) DEFAULT NULL,
  `distributor_price` decimal(10,2) DEFAULT NULL,
  `dealer_id` int(11) DEFAULT NULL,
  `dealer_price` decimal(10,2) DEFAULT NULL,
  `agent_id` int(11) DEFAULT NULL,
  `agent_price` decimal(10,2) DEFAULT NULL,
  `tax` decimal(10,2) DEFAULT NULL,
  `mrp_price` decimal(10,2) DEFAULT NULL,
  `purchase_price` decimal(10,2) DEFAULT NULL,
  `image_path` varchar(255) COLLATE utf8_bin DEFAULT NULL,
  `status_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `mobile_orders`
--

CREATE TABLE `mobile_orders` (
  `id` int(10) UNSIGNED NOT NULL,
  `invoice_number` varchar(255) COLLATE utf8_bin NOT NULL,
  `mobile_imei_id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8_bin NOT NULL,
  `email` varchar(255) COLLATE utf8_bin NOT NULL,
  `number` varchar(20) COLLATE utf8_bin NOT NULL,
  `address` text COLLATE utf8_bin NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `modells`
--

CREATE TABLE `modells` (
  `id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8_bin NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `modells`
--

INSERT INTO `modells` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'M1', '2025-04-05 13:47:29', '2025-04-05 13:47:29');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8_bin NOT NULL,
  `token` varchar(255) COLLATE utf8_bin NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sales_id` bigint(20) UNSIGNED DEFAULT NULL,
  `users_id` bigint(20) UNSIGNED DEFAULT NULL,
  `sub_total` decimal(14,2) DEFAULT NULL,
  `grand_total` decimal(14,2) DEFAULT NULL,
  `paid_amount` decimal(14,2) DEFAULT NULL,
  `received_amount` decimal(14,2) DEFAULT NULL,
  `change_return_amount` decimal(14,2) DEFAULT NULL,
  `due_amount` decimal(14,2) DEFAULT NULL,
  `discount_type` enum('FIXED','PERCENTAGE') COLLATE utf8_bin DEFAULT 'FIXED',
  `cheque_no` varchar(255) COLLATE utf8_bin DEFAULT NULL,
  `cheque_date` date DEFAULT NULL,
  `discount` decimal(14,2) DEFAULT NULL,
  `payment_type` enum('CASH','CARD','CHEQUE','CREDIT') COLLATE utf8_bin DEFAULT 'CASH',
  `payment_status` enum('PAID','DUE','HOLD') COLLATE utf8_bin DEFAULT 'PAID',
  `sales_note` longtext COLLATE utf8_bin DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `pay_due_amount` decimal(14,2) DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `sales_id`, `users_id`, `sub_total`, `grand_total`, `paid_amount`, `received_amount`, `change_return_amount`, `due_amount`, `discount_type`, `cheque_no`, `cheque_date`, `discount`, `payment_type`, `payment_status`, `sales_note`, `created_at`, `updated_at`, `pay_due_amount`) VALUES
(1, 1, 7, '9500.00', '9500.00', '9500.00', NULL, NULL, '0.00', 'FIXED', NULL, NULL, '0.00', 'CASH', 'PAID', NULL, '2025-07-17 18:42:13', '2025-07-17 18:42:13', '0.00'),
(2, 2, 1, '485000.00', '485000.00', '485000.00', NULL, NULL, '10.00', 'FIXED', NULL, NULL, '20.00', 'CASH', 'PAID', NULL, '2025-08-19 08:47:10', '2025-08-19 08:47:10', '0.00'),
(3, 3, 1, '19000.00', '17575.00', '17575.00', NULL, NULL, '0.00', 'FIXED', NULL, NULL, '1425.00', 'CASH', 'PAID', NULL, '2025-08-19 10:56:16', '2025-08-19 10:56:16', '0.00'),
(4, 4, 1, '64500.00', '51100.00', '50000.00', '55000.00', '5000.00', '1100.00', 'FIXED', NULL, NULL, '13400.00', 'CASH', 'DUE', NULL, '2025-08-19 11:29:14', '2025-08-19 11:29:14', '0.00'),
(5, 5, 1, '80000.00', '69000.00', '68000.00', '70000.00', NULL, '1000.00', 'FIXED', NULL, NULL, '11000.00', 'CASH', 'DUE', NULL, '2025-08-19 12:05:08', '2025-08-19 12:05:08', '0.00'),
(6, 6, 1, '45000.00', '40500.00', '40000.00', '50000.00', NULL, '500.00', 'FIXED', NULL, NULL, '4500.00', 'CASH', 'DUE', NULL, '2025-08-19 12:12:29', '2025-08-19 12:12:29', '0.00'),
(7, 7, 1, '75000.00', '62500.00', '60000.00', '70000.00', '10000.00', '2500.00', 'FIXED', NULL, NULL, '12500.00', 'CASH', 'DUE', NULL, '2025-08-19 12:30:35', '2025-08-19 12:30:35', '0.00'),
(8, 8, 1, '70000.00', '58000.00', '56000.00', '60000.00', '4000.00', '2000.00', 'FIXED', NULL, NULL, '12000.00', 'CASH', 'DUE', NULL, '2025-08-19 12:35:12', '2025-08-19 12:35:12', '0.00');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `permissions_name` varchar(45) COLLATE utf8_bin NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `permissions_name`, `created_at`, `updated_at`) VALUES
(1, 'aaaaa1111', '2024-12-16 08:08:26', '2024-12-16 08:08:40'),
(10, 'dashboards', '2024-12-16 02:22:36', '2024-12-17 02:30:08'),
(17, 'Access_Dashbord', '2024-12-16 04:14:57', '2024-12-16 04:14:57'),
(18, 'Access_Billing', '2024-12-16 04:15:08', '2024-12-16 04:15:08'),
(19, 'Access_Items', '2024-12-16 04:15:20', '2024-12-16 04:15:20'),
(20, 'Access_Stock', '2024-12-16 04:15:31', '2024-12-16 04:15:31'),
(21, 'Access_Sales', '2024-12-16 04:15:42', '2024-12-16 04:15:42'),
(22, 'Access_Users', '2024-12-16 04:15:56', '2024-12-16 04:15:56'),
(23, 'Access_Customers', '2024-12-16 04:16:12', '2024-12-16 04:16:12'),
(24, 'Access_Suppliers', '2024-12-16 04:16:25', '2024-12-16 04:16:25'),
(25, 'Access_Expenses', '2024-12-16 04:16:42', '2024-12-16 04:16:42'),
(26, 'Access_Reports', '2024-12-16 04:16:55', '2024-12-16 04:16:55'),
(27, 'Access_Settings', '2024-12-16 04:17:07', '2024-12-16 04:17:07'),
(28, 'Add new Item', '2024-12-16 22:02:19', '2024-12-16 22:02:19'),
(29, 'Add New User', '2024-12-17 00:55:52', '2024-12-17 00:55:52'),
(30, 'Add New Role', '2024-12-17 00:55:59', '2024-12-17 00:55:59'),
(31, 'Add New Permission', '2024-12-17 00:56:16', '2024-12-17 00:56:16'),
(32, 'User List View', '2024-12-17 00:56:31', '2024-12-17 00:56:31'),
(33, 'Role List View', '2024-12-17 00:56:43', '2024-12-17 00:56:43'),
(34, 'Permission List View', '2024-12-17 00:56:56', '2024-12-17 00:56:56'),
(35, 'User Status Control', '2024-12-17 00:57:31', '2024-12-17 00:57:31'),
(36, 'User Update', '2024-12-17 00:57:38', '2024-12-17 00:57:38'),
(37, 'Role Update', '2024-12-17 00:58:10', '2024-12-17 00:58:10'),
(38, 'Permission Update', '2024-12-17 00:58:20', '2024-12-17 00:58:20'),
(39, 'Add New Customers', '2024-12-17 02:41:41', '2024-12-17 02:41:41'),
(40, 'View Customer List', '2024-12-17 02:41:55', '2024-12-16 18:30:00'),
(41, 'Import Customers', '2024-12-16 21:12:10', '2024-12-16 21:12:10'),
(42, 'Update Customers', '2024-12-16 21:12:19', '2024-12-16 21:12:19'),
(43, 'Delete Customers', '2024-12-16 21:12:31', '2024-12-16 21:12:31'),
(44, 'Add New Supplier', '2024-12-16 21:38:38', '2024-12-16 21:38:38'),
(45, 'View Supplier List', '2024-12-16 21:38:55', '2024-12-16 21:38:55'),
(46, 'Import Suppliers', '2024-12-16 21:39:14', '2024-12-16 21:39:14'),
(47, 'Update Suppliers', '2024-12-16 21:39:24', '2024-12-16 21:39:24'),
(48, 'Delete Suppliers', '2024-12-16 21:39:36', '2024-12-16 21:39:36'),
(49, 'Add New Items', '2024-12-16 22:31:08', '2024-12-16 22:31:08'),
(50, 'Add New Category', '2024-12-16 22:31:23', '2024-12-16 22:31:23'),
(51, 'View Item List', '2024-12-16 22:31:37', '2024-12-16 22:31:37'),
(52, 'View Item Category List', '2024-12-16 22:32:25', '2024-12-16 22:32:25'),
(53, 'Update Item Category List', '2024-12-16 22:32:44', '2024-12-16 22:32:44'),
(54, 'Delete Item Category', '2024-12-16 22:37:50', '2024-12-16 22:37:50'),
(55, 'Delete Items', '2024-12-16 22:38:05', '2024-12-16 22:38:05'),
(56, 'Update Items', '2024-12-16 22:41:56', '2024-12-16 22:41:56'),
(57, 'Add Stock', '2024-12-17 02:45:46', '2024-12-17 02:45:46'),
(58, 'Import Item', '2024-12-22 21:02:16', '2024-12-22 21:02:16'),
(59, 'Suppliers Status Control', '2024-12-22 21:06:31', '2024-12-22 21:06:31'),
(60, 'Billing', '2024-12-23 17:34:52', '2024-12-23 17:34:52'),
(61, 'Add Sales Returns', '2024-12-23 17:35:05', '2024-12-23 17:35:05'),
(62, 'Sales Items List', '2024-12-23 17:35:23', '2024-12-23 17:35:23'),
(63, 'Sales Return List', '2024-12-23 17:35:37', '2024-12-23 17:35:37'),
(64, 'Process Return', '2024-12-23 17:36:22', '2024-12-23 17:36:22'),
(65, 'View Return List', '2024-12-26 17:50:49', '2024-12-26 17:50:49'),
(66, 'Pay Due Amount', '2025-01-03 18:28:15', '2025-01-03 18:28:15'),
(67, 'View Payment Details', '2025-01-03 18:28:28', '2025-01-03 18:28:28'),
(68, 'Site Setting', '2025-01-03 18:28:37', '2025-01-03 18:28:37'),
(69, 'Change Password', '2025-01-03 18:28:47', '2025-01-03 18:28:47'),
(70, 'Add New Expense', '2025-01-05 00:27:57', '2025-01-05 00:27:57'),
(71, 'Add New Expense Category', '2025-01-05 00:28:12', '2025-01-05 00:28:12'),
(72, 'Expenses List', '2025-01-05 00:28:25', '2025-01-05 00:28:25'),
(73, 'Expenses Category List', '2025-01-05 00:28:38', '2025-01-05 00:28:38'),
(74, 'Edit Expenses', '2025-01-05 01:24:16', '2025-01-05 01:24:16'),
(75, 'Delete Expenses', '2025-01-05 01:24:24', '2025-01-05 01:24:24'),
(76, 'Edit Expenses Category', '2025-01-05 01:24:44', '2025-01-05 01:24:44'),
(77, 'Delete Expenses Category', '2025-01-05 01:24:54', '2025-01-05 01:24:54'),
(78, 'Access Due Amount', '2025-01-05 16:10:56', '2025-01-05 16:10:56'),
(79, 'view sales report', '2025-01-12 02:15:29', '2025-01-12 02:15:29'),
(80, 'view item report', '2025-01-12 02:16:27', '2025-01-12 02:16:27'),
(81, 'view expenses report', '2025-01-12 02:16:38', '2025-01-12 02:16:38'),
(82, 'Change Site Setting', '2025-01-20 02:13:32', '2025-01-20 02:13:32'),
(83, 'Generate Stock Report', '2025-01-20 02:14:08', '2025-01-20 02:14:08'),
(84, 'InHouse_admin', '2025-02-28 08:27:28', '2025-02-28 08:27:28'),
(85, 'Add Mobile Items', '2025-03-06 11:28:06', '2025-03-06 11:28:06'),
(86, 'View Mobile Items', '2025-03-06 11:28:20', '2025-03-06 11:28:20'),
(87, 'Update Mobile Items', '2025-03-06 11:28:28', '2025-03-06 11:28:28'),
(88, 'Add Mobile IMEI', '2025-03-06 11:28:38', '2025-03-06 11:28:38'),
(89, 'Control Mobile Item Status', '2025-03-06 11:28:57', '2025-03-06 11:28:57'),
(90, 'Access Mobile Billing', '2025-03-06 11:29:09', '2025-03-06 11:29:09'),
(91, 'Access Mobile Section', '2025-03-06 11:30:25', '2025-03-06 11:30:25'),
(92, 'Fruit Management', NULL, NULL),
(93, 'Pooja Bhanda Management', NULL, NULL),
(94, 'Branch Management', NULL, NULL),
(95, 'Production', NULL, NULL),
(96, 'Create Fruit', NULL, NULL),
(97, 'Create Basket', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8_bin NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8_bin NOT NULL,
  `token` varchar(64) COLLATE utf8_bin NOT NULL,
  `abilities` text COLLATE utf8_bin DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `pooja_products`
--

CREATE TABLE `pooja_products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `cost` int(11) DEFAULT NULL,
  `category` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `min_quantity` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `pooja_products`
--

INSERT INTO `pooja_products` (`id`, `name`, `price`, `cost`, `category`, `description`, `quantity`, `min_quantity`, `image`, `created_at`, `updated_at`) VALUES
(5, 'sample product', '2500.00', 2111, 'flower', 'cwewcwc', 32, 6, 'upload/products/1759653295_2.png', '2025-10-05 08:33:45', '2025-10-05 13:44:54');

-- --------------------------------------------------------

--
-- Table structure for table `production_items`
--

CREATE TABLE `production_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `weight` decimal(10,2) NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `production_items`
--

INSERT INTO `production_items` (`id`, `name`, `weight`, `image`, `created_at`, `updated_at`) VALUES
(4, 'sample product', '0.24', 'upload/production/1759665301_5.png', '2025-10-05 11:55:01', '2025-10-05 11:55:01');

-- --------------------------------------------------------

--
-- Table structure for table `provinces`
--

CREATE TABLE `provinces` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name_en` varchar(45) COLLATE utf8_bin NOT NULL,
  `name_si` varchar(45) COLLATE utf8_bin NOT NULL,
  `name_ta` varchar(45) COLLATE utf8_bin NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `provinces`
--

INSERT INTO `provinces` (`id`, `name_en`, `name_si`, `name_ta`, `created_at`, `updated_at`) VALUES
(1, 'default', 'default', 'default', '2024-11-09 09:32:36', '2024-11-09 09:32:36');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_status`
--

CREATE TABLE `purchase_status` (
  `id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8_bin NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `purchase_status`
--

INSERT INTO `purchase_status` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Unsold', '2025-03-05 02:46:53', '2025-03-05 02:46:53'),
(2, 'Sold', '2025-03-05 02:47:13', '2025-03-05 02:47:13');

-- --------------------------------------------------------

--
-- Table structure for table `rams`
--

CREATE TABLE `rams` (
  `id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8_bin NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_name` varchar(255) COLLATE utf8_bin NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `role_name`, `created_at`, `updated_at`) VALUES
(1, 'admin', '2024-12-16 08:08:56', '2024-12-16 08:08:56'),
(2, 'manager', '2024-12-21 12:51:52', '2024-12-21 12:51:52'),
(3, 'Super Admin', '2025-01-10 10:44:11', '2025-01-10 10:44:11');

-- --------------------------------------------------------

--
-- Table structure for table `roles_has_permissions`
--

CREATE TABLE `roles_has_permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `roles_id` bigint(20) UNSIGNED DEFAULT NULL,
  `permissions_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `roles_has_permissions`
--

INSERT INTO `roles_has_permissions` (`id`, `roles_id`, `permissions_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, NULL, NULL),
(2, 1, 10, NULL, NULL),
(3, 1, 17, NULL, NULL),
(4, 1, 18, NULL, NULL),
(5, 1, 19, NULL, NULL),
(6, 1, 20, NULL, NULL),
(7, 1, 21, NULL, NULL),
(8, 1, 22, NULL, NULL),
(9, 1, 23, NULL, NULL),
(10, 1, 24, NULL, NULL),
(11, 1, 25, NULL, NULL),
(12, 1, 26, NULL, NULL),
(13, 1, 27, NULL, NULL),
(14, 1, 28, NULL, NULL),
(15, 1, 29, NULL, NULL),
(16, 1, 30, NULL, NULL),
(17, 1, 31, NULL, NULL),
(18, 1, 32, NULL, NULL),
(19, 1, 33, NULL, NULL),
(20, 1, 34, NULL, NULL),
(21, 1, 35, NULL, NULL),
(22, 1, 36, NULL, NULL),
(23, 1, 37, NULL, NULL),
(24, 1, 38, NULL, NULL),
(25, 1, 39, NULL, NULL),
(26, 1, 40, NULL, NULL),
(27, 2, 1, NULL, NULL),
(28, 2, 10, NULL, NULL),
(29, 2, 17, NULL, NULL),
(30, 2, 18, NULL, NULL),
(31, 2, 19, NULL, NULL),
(32, 2, 20, NULL, NULL),
(33, 2, 21, NULL, NULL),
(34, 2, 22, NULL, NULL),
(35, 2, 23, NULL, NULL),
(36, 2, 24, NULL, NULL),
(37, 2, 25, NULL, NULL),
(38, 2, 26, NULL, NULL),
(39, 2, 27, NULL, NULL),
(40, 2, 28, NULL, NULL),
(41, 2, 29, NULL, NULL),
(42, 2, 30, NULL, NULL),
(43, 2, 31, NULL, NULL),
(44, 2, 32, NULL, NULL),
(45, 2, 33, NULL, NULL),
(46, 2, 34, NULL, NULL),
(47, 2, 35, NULL, NULL),
(48, 2, 36, NULL, NULL),
(49, 2, 37, NULL, NULL),
(50, 2, 38, NULL, NULL),
(51, 2, 39, NULL, NULL),
(52, 2, 40, NULL, NULL),
(53, 1, 41, NULL, NULL),
(54, 1, 42, NULL, NULL),
(55, 1, 43, NULL, NULL),
(56, 1, 44, NULL, NULL),
(57, 1, 45, NULL, NULL),
(58, 1, 46, NULL, NULL),
(59, 1, 47, NULL, NULL),
(60, 1, 48, NULL, NULL),
(61, 1, 49, NULL, NULL),
(62, 1, 50, NULL, NULL),
(63, 1, 51, NULL, NULL),
(64, 1, 52, NULL, NULL),
(65, 1, 53, NULL, NULL),
(66, 1, 54, NULL, NULL),
(67, 1, 55, NULL, NULL),
(68, 1, 56, NULL, NULL),
(69, 1, 57, NULL, NULL),
(70, 1, 58, NULL, NULL),
(71, 1, 59, NULL, NULL),
(72, 1, 60, NULL, NULL),
(73, 1, 61, NULL, NULL),
(74, 1, 62, NULL, NULL),
(75, 1, 63, NULL, NULL),
(76, 1, 64, NULL, NULL),
(77, 1, 65, NULL, NULL),
(78, 1, 66, NULL, NULL),
(79, 1, 67, NULL, NULL),
(80, 1, 68, NULL, NULL),
(81, 1, 69, NULL, NULL),
(82, 1, 70, NULL, NULL),
(83, 1, 71, NULL, NULL),
(84, 1, 72, NULL, NULL),
(85, 1, 73, NULL, NULL),
(86, 1, 74, NULL, NULL),
(87, 1, 75, NULL, NULL),
(88, 1, 76, NULL, NULL),
(89, 1, 77, NULL, NULL),
(90, 1, 78, NULL, NULL),
(91, 3, 1, NULL, NULL),
(92, 3, 10, NULL, NULL),
(93, 3, 20, NULL, NULL),
(94, 3, 21, NULL, NULL),
(95, 1, 79, NULL, NULL),
(96, 1, 80, NULL, NULL),
(97, 1, 81, NULL, NULL),
(98, 1, 82, NULL, NULL),
(99, 1, 83, NULL, NULL),
(100, 1, 84, NULL, NULL),
(101, 1, 91, NULL, NULL),
(102, 1, 85, NULL, NULL),
(104, 1, 90, NULL, NULL),
(105, 1, 86, NULL, NULL),
(106, 1, 87, NULL, NULL),
(107, 1, 88, NULL, NULL),
(108, 1, 89, NULL, NULL),
(109, 1, 92, NULL, NULL),
(110, 1, 93, NULL, NULL),
(111, 1, 94, NULL, NULL),
(112, 1, 95, NULL, NULL),
(113, 1, 96, NULL, NULL),
(114, 1, 97, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sales_code` varchar(255) COLLATE utf8_bin NOT NULL,
  `customers_id` bigint(20) UNSIGNED DEFAULT NULL,
  `users_id` bigint(20) UNSIGNED DEFAULT NULL,
  `warranty_period` varchar(255) COLLATE utf8_bin DEFAULT NULL,
  `warranty_card_no` varchar(255) COLLATE utf8_bin DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `sales_code`, `customers_id`, `users_id`, `warranty_period`, `warranty_card_no`, `created_at`, `updated_at`) VALUES
(1, 'SALE-6878943D5DC7C', 1, 7, NULL, NULL, '2025-07-17 18:42:13', '2025-07-17 18:42:13'),
(2, 'SALE-68A43A0ECE070', 1, 1, NULL, NULL, '2025-08-19 08:47:10', '2025-08-19 08:47:10'),
(3, 'SALE-68A45850E2426', 1, 1, NULL, NULL, '2025-08-19 10:56:16', '2025-08-19 10:56:16'),
(4, 'SALE-68A4600A33E9F', 1, 1, NULL, NULL, '2025-08-19 11:29:14', '2025-08-19 11:29:14'),
(5, 'SALE-68A4687451A09', 1, 1, NULL, NULL, '2025-08-19 12:05:08', '2025-08-19 12:05:08'),
(6, 'SALE-68A46A2D27225', 1, 1, NULL, NULL, '2025-08-19 12:12:29', '2025-08-19 12:12:29'),
(7, 'SALE-68A46E6B65307', 1, 1, NULL, NULL, '2025-08-19 12:30:35', '2025-08-19 12:30:35'),
(8, 'SALE-68A46F80DF915', 1, 1, NULL, NULL, '2025-08-19 12:35:12', '2025-08-19 12:35:12');

-- --------------------------------------------------------

--
-- Table structure for table `sales_due_payments`
--

CREATE TABLE `sales_due_payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `amount_paid` decimal(12,2) NOT NULL,
  `payment_type` varchar(255) COLLATE utf8_bin NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `sale_id` varchar(20) COLLATE utf8_bin NOT NULL,
  `cheque_number` varchar(20) COLLATE utf8_bin DEFAULT NULL,
  `cheque_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `sales_items`
--

CREATE TABLE `sales_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `items_id` bigint(20) UNSIGNED DEFAULT NULL,
  `sales_id` bigint(20) UNSIGNED DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `discount_type` enum('FIXED','PERCENTAGE') COLLATE utf8_bin DEFAULT 'FIXED',
  `discount` decimal(10,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `return_quantity` int(11) DEFAULT NULL,
  `status` varchar(50) COLLATE utf8_bin DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `sales_items`
--

INSERT INTO `sales_items` (`id`, `items_id`, `sales_id`, `quantity`, `discount_type`, `discount`, `created_at`, `updated_at`, `return_quantity`, `status`) VALUES
(1, 2, 1, 1, 'FIXED', '0.00', '2025-07-17 18:42:13', '2025-07-17 18:42:13', NULL, NULL),
(2, 12, 2, 1, 'FIXED', '0.00', '2025-08-19 08:47:10', '2025-08-19 08:47:10', NULL, NULL),
(3, 11, 2, 1, 'FIXED', '0.00', '2025-08-19 08:47:10', '2025-08-19 08:47:10', NULL, NULL),
(4, 13, 2, 1, 'FIXED', '0.00', '2025-08-19 08:47:10', '2025-08-19 08:47:10', NULL, NULL),
(5, 3, 3, 1, 'FIXED', '950.00', '2025-08-19 10:56:16', '2025-08-19 10:56:16', NULL, NULL),
(6, 2, 3, 1, 'FIXED', '475.00', '2025-08-19 10:56:16', '2025-08-19 10:56:16', NULL, NULL),
(7, 5, 4, 1, 'FIXED', '2500.00', '2025-08-19 11:29:14', '2025-08-19 11:29:14', NULL, NULL),
(8, 2, 4, 1, 'FIXED', '1900.00', '2025-08-19 11:29:14', '2025-08-19 11:29:14', NULL, NULL),
(9, 1, 4, 2, 'FIXED', '4500.00', '2025-08-19 11:29:14', '2025-08-19 11:29:14', NULL, NULL),
(10, 7, 5, 1, 'FIXED', '2500.00', '2025-08-19 12:05:08', '2025-08-19 12:05:08', NULL, NULL),
(11, 9, 5, 1, 'FIXED', '6000.00', '2025-08-19 12:05:08', '2025-08-19 12:05:08', NULL, NULL),
(12, 6, 5, 1, 'FIXED', '2500.00', '2025-08-19 12:05:08', '2025-08-19 12:05:08', NULL, NULL),
(13, 8, 6, 1, 'FIXED', '4500.00', '2025-08-19 12:12:29', '2025-08-19 12:12:29', NULL, NULL),
(14, 6, 7, 2, 'FIXED', '5000.00', '2025-08-19 12:30:35', '2025-08-19 12:30:35', NULL, NULL),
(15, 7, 7, 1, 'FIXED', '2500.00', '2025-08-19 12:30:35', '2025-08-19 12:30:35', NULL, NULL),
(16, 6, 8, 2, 'FIXED', '5000.00', '2025-08-19 12:35:12', '2025-08-19 12:35:12', NULL, NULL),
(17, 4, 8, 1, 'FIXED', '2000.00', '2025-08-19 12:35:12', '2025-08-19 12:35:12', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `sales_return_items`
--

CREATE TABLE `sales_return_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `item_id` bigint(20) UNSIGNED NOT NULL,
  `sales_id` bigint(20) UNSIGNED NOT NULL,
  `return_quantity` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `status` varchar(50) COLLATE utf8_bin DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8_bin NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8_bin DEFAULT NULL,
  `user_agent` text COLLATE utf8_bin DEFAULT NULL,
  `payload` longtext COLLATE utf8_bin NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('4AXN6EKkKuy5NqH0U5WxDz1nF0xDJ6fL4muwsWzQ', 1, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiWXZEcGNXdnRCVmlMT2RFQ0VBVlJnSWw4eXc4NnBoQm5YR0hObDliUCI7czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjk6Il9wcmV2aW91cyI7YToxOntzOjM6InVybCI7czo1MDoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2V4cGVuc2VzL2V4cGVuc2VDYXRlZ29yeUxpc3QiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1759673331);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `key` varchar(45) COLLATE utf8_bin NOT NULL,
  `value` varchar(255) COLLATE utf8_bin NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `key`, `value`, `created_at`, `updated_at`) VALUES
(1, 'Login Page Image', 'Company Logo/1759509162_logo.png', '2025-01-19 23:54:24', '2025-10-03 16:32:42'),
(2, 'Login Page Background Color', '#1b5c00', '2025-01-19 23:54:45', '2025-10-03 16:35:08'),
(3, 'Login Page Header Text Color', '#ffffff', '2025-01-19 23:55:13', '2025-10-03 16:35:39'),
(4, 'Login Button Color', '#2e3333', '2025-01-19 23:56:00', '2025-03-23 18:18:20'),
(5, 'Login Button Text Color', '#ffffff', '2025-01-19 23:57:06', '2025-03-04 05:25:06'),
(6, 'Company Name', 'PS Pooja Bhanda', '2025-01-19 23:59:00', '2025-03-04 05:21:39'),
(7, 'Header Color', '#1b5c00', '2025-01-19 23:59:18', '2025-10-03 16:37:04'),
(8, 'Footer Color', '#1b5c00', '2025-01-19 23:59:49', '2025-10-03 16:37:18'),
(9, 'Company Address', 'Aluthnuwara Devala Access Rd', '2025-01-20 00:00:34', '2025-10-03 16:37:46'),
(10, 'Company Contact No', '0123456789', '2025-01-20 00:00:54', '2025-10-03 16:37:59'),
(11, 'Company Mobile No', '0123456789', '2025-01-20 00:00:54', '2025-10-03 16:38:09'),
(12, 'Company Web site URL', 'pspoojabhanda.com', '2025-01-20 00:02:40', '2025-10-03 16:38:29'),
(13, 'Header Icon', 'Company Logo/1759509519_logo.png', NULL, '2025-10-03 16:38:39'),
(14, 'Header Icon And Font Color', '#1b5c00', NULL, '2025-10-03 16:39:10'),
(15, 'Header Title Color', '#ffffff', NULL, '2025-01-22 05:23:29'),
(16, 'Footer Text Color', '#ffffff', NULL, '2025-01-22 05:23:38');

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `id` int(11) NOT NULL,
  `site_name` varchar(255) COLLATE utf8_bin NOT NULL,
  `sidebar_one_name` varchar(255) COLLATE utf8_bin NOT NULL,
  `sidebar_two_name` varchar(255) COLLATE utf8_bin NOT NULL,
  `contact_number` varchar(20) COLLATE utf8_bin NOT NULL,
  `company_logo` varchar(255) COLLATE utf8_bin DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `site_settings`
--

INSERT INTO `site_settings` (`id`, `site_name`, `sidebar_one_name`, `sidebar_two_name`, `contact_number`, `company_logo`, `created_at`, `updated_at`) VALUES
(2, 'PS Pooja Bhanda', 'PS Pooja Bhanda', 'PS Pooja Bhanda', '0123456789', 'Company Logo/1759509094_logo.png', '2024-12-30 04:17:19', '2025-10-03 16:31:34');

-- --------------------------------------------------------

--
-- Table structure for table `statuses`
--

CREATE TABLE `statuses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `status_name` varchar(255) COLLATE utf8_bin NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `statuses`
--

INSERT INTO `statuses` (`id`, `status_name`, `created_at`, `updated_at`) VALUES
(1, 'Active', '2024-11-09 09:32:36', '2024-11-09 09:32:36'),
(2, 'Inactive', '2024-11-09 09:32:36', '2024-11-09 09:32:36');

-- --------------------------------------------------------

--
-- Table structure for table `stock_updates`
--

CREATE TABLE `stock_updates` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `items_id` bigint(20) UNSIGNED DEFAULT NULL,
  `stock` int(11) NOT NULL,
  `status` int(11) NOT NULL,
  `note` longtext COLLATE utf8_bin NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `stock_updates`
--

INSERT INTO `stock_updates` (`id`, `user_id`, `items_id`, `stock`, `status`, `note`, `created_at`, `updated_at`) VALUES
(1, 1, 5, 12, 1, 'test', '2025-10-05 13:34:48', '2025-10-05 13:34:48'),
(2, 1, 5, 12, 1, 'test 2', '2025-10-05 13:43:31', '2025-10-05 13:43:31'),
(3, 1, 5, 25, 1, 'test 3', '2025-10-05 13:43:44', '2025-10-05 13:43:44'),
(4, 1, 5, 20, 1, 'ddwd', '2025-10-05 13:44:54', '2025-10-05 13:44:54');

-- --------------------------------------------------------

--
-- Table structure for table `storages`
--

CREATE TABLE `storages` (
  `id` int(11) NOT NULL,
  `name` varchar(255) COLLATE utf8_bin NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `supplier_name` varchar(45) COLLATE utf8_bin NOT NULL,
  `contact_number` varchar(45) COLLATE utf8_bin NOT NULL,
  `email` varchar(45) COLLATE utf8_bin DEFAULT NULL,
  `address` varchar(45) COLLATE utf8_bin DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `city_id` bigint(20) DEFAULT NULL,
  `city_name` varchar(255) COLLATE utf8_bin DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `supplier_name`, `contact_number`, `email`, `address`, `user_id`, `status_id`, `created_at`, `updated_at`, `city_id`, `city_name`) VALUES
(1, 'Supplier1', '0786835535', 'Supplier1@gmail.com', NULL, 1, 1, '2025-03-15 21:23:10', '2025-03-23 17:11:30', 1, NULL),
(2, 'Supplier2', '0704688588', 'supplier2@gmail.com', '123, Temple Rd', 7, 1, '2025-07-16 00:23:48', '2025-10-05 13:56:03', 1, 'Colombo');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8_bin NOT NULL,
  `email` varchar(255) COLLATE utf8_bin NOT NULL,
  `number` varchar(255) COLLATE utf8_bin NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8_bin NOT NULL,
  `two_factor_secret` text COLLATE utf8_bin DEFAULT NULL,
  `two_factor_recovery_codes` text COLLATE utf8_bin DEFAULT NULL,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8_bin DEFAULT NULL,
  `roles_id` bigint(20) UNSIGNED DEFAULT NULL,
  `status_id` bigint(20) UNSIGNED DEFAULT NULL,
  `gender` varchar(10) COLLATE utf8_bin DEFAULT NULL,
  `profile_photo_path` varchar(2048) COLLATE utf8_bin DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `number`, `email_verified_at`, `password`, `two_factor_secret`, `two_factor_recovery_codes`, `two_factor_confirmed_at`, `remember_token`, `roles_id`, `status_id`, `gender`, `profile_photo_path`, `created_at`, `updated_at`) VALUES
(1, 'ddddd', 'admin@gmail.com', '0761234567', '2024-11-28 15:41:41', '$2y$12$P4IwpbZqpGRd4OtIPBwLNuDg9z0/lvuLkkUZfOYkgaNqdcqV1yCzG', NULL, NULL, NULL, 'prFF1MoFtC1W4XRPdTwrVQmnoiWqfv1W82TgQGKwhu9bbtE4wXGxesRotE6o', 1, 1, 'male', NULL, NULL, '2024-12-30 10:47:57'),
(5, 'Nimal', 'nimal@gmail.com', '0764534234', NULL, '$2y$12$hMV6iC87vD162.pFpcR3p.AGSxfjUYpsWNfAk32JmDTbLcocACcJy', NULL, NULL, NULL, 'viOQOz2t38UgaEEfuvOtNwh7cYJJZrGmgZtbSfkAvxX9KcrfTENLAbT5Sbq9', 3, 1, 'male', NULL, '2025-01-10 10:46:20', '2025-01-25 12:33:09'),
(7, 'psp', 'psp@gmail.com', '0123456789', NULL, '$2y$12$P4IwpbZqpGRd4OtIPBwLNuDg9z0/lvuLkkUZfOYkgaNqdcqV1yCzG', NULL, NULL, NULL, 'oYrt2UiK3Eg7EuShZ9PXK30I9ra3RrwOcwo5ePDCOYSKXKaBg8AMHSu9Uzcy', 1, 1, 'male', NULL, '2025-03-27 04:11:05', '2025-03-27 04:11:05');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `agents`
--
ALTER TABLE `agents`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `branches`
--
ALTER TABLE `branches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cities_district_id_foreign` (`district_id`);

--
-- Indexes for table `colors`
--
ALTER TABLE `colors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customers_cities_id_foreign` (`cities_id`),
  ADD KEY `customers_status_id_foreign` (`status_id`),
  ADD KEY `customers_user_id_foreign` (`user_id`);

--
-- Indexes for table `dealers`
--
ALTER TABLE `dealers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `distributors`
--
ALTER TABLE `distributors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `districts`
--
ALTER TABLE `districts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `districts_province_id_foreign` (`province_id`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `expenses_expense_categories_id_foreign` (`expense_categories_id`),
  ADD KEY `expenses_user_id_foreign` (`user_id`);

--
-- Indexes for table `expense_categories`
--
ALTER TABLE `expense_categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `expense_categories_user_id_foreign` (`user_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `fruits`
--
ALTER TABLE `fruits`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fruit_baskets`
--
ALTER TABLE `fruit_baskets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `fruit_basket_fruit`
--
ALTER TABLE `fruit_basket_fruit`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fruit_basket_id` (`fruit_basket_id`),
  ADD KEY `fruit_id` (`fruit_id`);

--
-- Indexes for table `hold_orders`
--
ALTER TABLE `hold_orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hold_orders_customers_id_foreign` (`customers_id`),
  ADD KEY `hold_orders_users_id_foreign` (`users_id`);

--
-- Indexes for table `hold_order_items`
--
ALTER TABLE `hold_order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hold_order_items_users_id_foreign` (`users_id`),
  ADD KEY `hold_order_items_items_id_foreign` (`items_id`),
  ADD KEY `hold_order_items_hold_orders_id_foreign` (`hold_orders_id`);

--
-- Indexes for table `inhouseitemstock`
--
ALTER TABLE `inhouseitemstock`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `items_suppliers_id_foreign` (`suppliers_id`),
  ADD KEY `items_status_id_foreign` (`status_id`);

--
-- Indexes for table `item_categories`
--
ALTER TABLE `item_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mobile_imeis`
--
ALTER TABLE `mobile_imeis`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `imei_number` (`imei_number`),
  ADD KEY `mobile_item_id` (`mobile_item_id`),
  ADD KEY `purchase_status_id_fk` (`purchase_status_id`);

--
-- Indexes for table `mobile_items`
--
ALTER TABLE `mobile_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `brand_id` (`brand_id`),
  ADD KEY `color_id` (`color_id`),
  ADD KEY `distributor_id` (`distributor_id`),
  ADD KEY `dealer_id` (`dealer_id`),
  ADD KEY `agent_id` (`agent_id`),
  ADD KEY `status_fk` (`status_id`),
  ADD KEY `mobile_item_ibfk_5` (`ram_id`),
  ADD KEY `mobile_item_ibfk_4` (`storage_id`),
  ADD KEY `mobile_item_ibfk_2` (`model_id`);

--
-- Indexes for table `mobile_orders`
--
ALTER TABLE `mobile_orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `invoice_number` (`invoice_number`),
  ADD KEY `mobile_ime_fk_order` (`mobile_imei_id`);

--
-- Indexes for table `modells`
--
ALTER TABLE `modells`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `payments_sales_id_foreign` (`sales_id`),
  ADD KEY `payments_users_id_foreign` (`users_id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `pooja_products`
--
ALTER TABLE `pooja_products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `production_items`
--
ALTER TABLE `production_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `provinces`
--
ALTER TABLE `provinces`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `purchase_status`
--
ALTER TABLE `purchase_status`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rams`
--
ALTER TABLE `rams`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles_has_permissions`
--
ALTER TABLE `roles_has_permissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `roles_has_permissions_roles_id_foreign` (`roles_id`),
  ADD KEY `roles_has_permissions_permissions_id_foreign` (`permissions_id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sales_customers_id_foreign` (`customers_id`),
  ADD KEY `sales_users_id_foreign` (`users_id`);

--
-- Indexes for table `sales_due_payments`
--
ALTER TABLE `sales_due_payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales_items`
--
ALTER TABLE `sales_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sales_items_items_id_foreign` (`items_id`),
  ADD KEY `sales_items_sales_id_foreign` (`sales_id`);

--
-- Indexes for table `sales_return_items`
--
ALTER TABLE `sales_return_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sales_return_items_item_id_foreign` (`item_id`),
  ADD KEY `sales_return_items_sales_id_foreign` (`sales_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`),
  ADD KEY `sessions_user_id_index` (`user_id`) USING BTREE;

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `statuses`
--
ALTER TABLE `statuses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stock_updates`
--
ALTER TABLE `stock_updates`
  ADD PRIMARY KEY (`id`),
  ADD KEY `stock_updates_user_id_foreign` (`user_id`),
  ADD KEY `stock_updates_items_id_foreign` (`items_id`);

--
-- Indexes for table `storages`
--
ALTER TABLE `storages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `suppliers_user_id_foreign` (`user_id`),
  ADD KEY `suppliers_status_id_foreign` (`status_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_number_unique` (`number`),
  ADD KEY `users_roles_id_foreign` (`roles_id`),
  ADD KEY `users_status_id_foreign` (`status_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `agents`
--
ALTER TABLE `agents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `branches`
--
ALTER TABLE `branches`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `colors`
--
ALTER TABLE `colors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `dealers`
--
ALTER TABLE `dealers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `distributors`
--
ALTER TABLE `distributors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `districts`
--
ALTER TABLE `districts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `expense_categories`
--
ALTER TABLE `expense_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `fruits`
--
ALTER TABLE `fruits`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `fruit_baskets`
--
ALTER TABLE `fruit_baskets`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `fruit_basket_fruit`
--
ALTER TABLE `fruit_basket_fruit`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `hold_orders`
--
ALTER TABLE `hold_orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hold_order_items`
--
ALTER TABLE `hold_order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inhouseitemstock`
--
ALTER TABLE `inhouseitemstock`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `item_categories`
--
ALTER TABLE `item_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `mobile_imeis`
--
ALTER TABLE `mobile_imeis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mobile_items`
--
ALTER TABLE `mobile_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `mobile_orders`
--
ALTER TABLE `mobile_orders`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `modells`
--
ALTER TABLE `modells`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=98;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pooja_products`
--
ALTER TABLE `pooja_products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `production_items`
--
ALTER TABLE `production_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `provinces`
--
ALTER TABLE `provinces`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `purchase_status`
--
ALTER TABLE `purchase_status`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `rams`
--
ALTER TABLE `rams`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `roles_has_permissions`
--
ALTER TABLE `roles_has_permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=115;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `sales_due_payments`
--
ALTER TABLE `sales_due_payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `sales_items`
--
ALTER TABLE `sales_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `sales_return_items`
--
ALTER TABLE `sales_return_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `statuses`
--
ALTER TABLE `statuses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `stock_updates`
--
ALTER TABLE `stock_updates`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `storages`
--
ALTER TABLE `storages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cities`
--
ALTER TABLE `cities`
  ADD CONSTRAINT `cities_district_id_foreign` FOREIGN KEY (`district_id`) REFERENCES `districts` (`id`);

--
-- Constraints for table `customers`
--
ALTER TABLE `customers`
  ADD CONSTRAINT `customers_cities_id_foreign` FOREIGN KEY (`cities_id`) REFERENCES `cities` (`id`),
  ADD CONSTRAINT `customers_status_id_foreign` FOREIGN KEY (`status_id`) REFERENCES `statuses` (`id`),
  ADD CONSTRAINT `customers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `districts`
--
ALTER TABLE `districts`
  ADD CONSTRAINT `districts_province_id_foreign` FOREIGN KEY (`province_id`) REFERENCES `provinces` (`id`);

--
-- Constraints for table `expenses`
--
ALTER TABLE `expenses`
  ADD CONSTRAINT `expenses_expense_categories_id_foreign` FOREIGN KEY (`expense_categories_id`) REFERENCES `expense_categories` (`id`),
  ADD CONSTRAINT `expenses_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `expense_categories`
--
ALTER TABLE `expense_categories`
  ADD CONSTRAINT `expense_categories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `fruit_basket_fruit`
--
ALTER TABLE `fruit_basket_fruit`
  ADD CONSTRAINT `fruit_basket_fruit_ibfk_1` FOREIGN KEY (`fruit_basket_id`) REFERENCES `fruit_baskets` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fruit_basket_fruit_ibfk_2` FOREIGN KEY (`fruit_id`) REFERENCES `fruits` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `hold_orders`
--
ALTER TABLE `hold_orders`
  ADD CONSTRAINT `hold_orders_customers_id_foreign` FOREIGN KEY (`customers_id`) REFERENCES `customers` (`id`),
  ADD CONSTRAINT `hold_orders_users_id_foreign` FOREIGN KEY (`users_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `hold_order_items`
--
ALTER TABLE `hold_order_items`
  ADD CONSTRAINT `hold_order_items_hold_orders_id_foreign` FOREIGN KEY (`hold_orders_id`) REFERENCES `hold_orders` (`id`),
  ADD CONSTRAINT `hold_order_items_items_id_foreign` FOREIGN KEY (`items_id`) REFERENCES `items` (`id`),
  ADD CONSTRAINT `hold_order_items_users_id_foreign` FOREIGN KEY (`users_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `items`
--
ALTER TABLE `items`
  ADD CONSTRAINT `items_status_id_foreign` FOREIGN KEY (`status_id`) REFERENCES `statuses` (`id`),
  ADD CONSTRAINT `items_suppliers_id_foreign` FOREIGN KEY (`suppliers_id`) REFERENCES `suppliers` (`id`);

--
-- Constraints for table `mobile_imeis`
--
ALTER TABLE `mobile_imeis`
  ADD CONSTRAINT `mobile_imei_ibfk_1_gh` FOREIGN KEY (`mobile_item_id`) REFERENCES `mobile_items` (`id`),
  ADD CONSTRAINT `purchase_status_id_fk-HJ` FOREIGN KEY (`purchase_status_id`) REFERENCES `purchase_status` (`id`);

--
-- Constraints for table `mobile_items`
--
ALTER TABLE `mobile_items`
  ADD CONSTRAINT `mobile_item_ibfk_1s` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`),
  ADD CONSTRAINT `mobile_item_ibfk_2s` FOREIGN KEY (`model_id`) REFERENCES `modells` (`id`),
  ADD CONSTRAINT `mobile_item_ibfk_3s` FOREIGN KEY (`color_id`) REFERENCES `colors` (`id`),
  ADD CONSTRAINT `mobile_item_ibfk_4s` FOREIGN KEY (`storage_id`) REFERENCES `storages` (`id`),
  ADD CONSTRAINT `mobile_item_ibfk_5s` FOREIGN KEY (`ram_id`) REFERENCES `rams` (`id`),
  ADD CONSTRAINT `mobile_item_ibfk_6s` FOREIGN KEY (`distributor_id`) REFERENCES `distributors` (`id`),
  ADD CONSTRAINT `mobile_item_ibfk_7s` FOREIGN KEY (`dealer_id`) REFERENCES `dealers` (`id`),
  ADD CONSTRAINT `mobile_item_ibfk_8s` FOREIGN KEY (`agent_id`) REFERENCES `agents` (`id`),
  ADD CONSTRAINT `satushgjh` FOREIGN KEY (`status_id`) REFERENCES `statuses` (`id`);

--
-- Constraints for table `mobile_orders`
--
ALTER TABLE `mobile_orders`
  ADD CONSTRAINT `mobile_ime_fk_order` FOREIGN KEY (`mobile_imei_id`) REFERENCES `mobile_imeis` (`id`);

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_sales_id_foreign` FOREIGN KEY (`sales_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_users_id_foreign` FOREIGN KEY (`users_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `roles_has_permissions`
--
ALTER TABLE `roles_has_permissions`
  ADD CONSTRAINT `roles_has_permissions_permissions_id_foreign` FOREIGN KEY (`permissions_id`) REFERENCES `permissions` (`id`),
  ADD CONSTRAINT `roles_has_permissions_roles_id_foreign` FOREIGN KEY (`roles_id`) REFERENCES `roles` (`id`);

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `sales_customers_id_foreign` FOREIGN KEY (`customers_id`) REFERENCES `customers` (`id`),
  ADD CONSTRAINT `sales_users_id_foreign` FOREIGN KEY (`users_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `sales_items`
--
ALTER TABLE `sales_items`
  ADD CONSTRAINT `sales_items_items_id_foreign` FOREIGN KEY (`items_id`) REFERENCES `items` (`id`),
  ADD CONSTRAINT `sales_items_sales_id_foreign` FOREIGN KEY (`sales_id`) REFERENCES `sales` (`id`);

--
-- Constraints for table `sales_return_items`
--
ALTER TABLE `sales_return_items`
  ADD CONSTRAINT `sales_return_items_item_id_foreign` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`),
  ADD CONSTRAINT `sales_return_items_sales_id_foreign` FOREIGN KEY (`sales_id`) REFERENCES `sales` (`id`);

--
-- Constraints for table `stock_updates`
--
ALTER TABLE `stock_updates`
  ADD CONSTRAINT `stock_updates_pooja_id_foreign` FOREIGN KEY (`items_id`) REFERENCES `pooja_products` (`id`),
  ADD CONSTRAINT `stock_updates_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD CONSTRAINT `suppliers_status_id_foreign` FOREIGN KEY (`status_id`) REFERENCES `statuses` (`id`),
  ADD CONSTRAINT `suppliers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_roles_id_foreign` FOREIGN KEY (`roles_id`) REFERENCES `roles` (`id`),
  ADD CONSTRAINT `users_status_id_foreign` FOREIGN KEY (`status_id`) REFERENCES `statuses` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
