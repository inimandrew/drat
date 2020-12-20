-- phpMyAdmin SQL Dump
-- version 4.6.6deb5
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: May 21, 2020 at 02:39 PM
-- Server version: 10.3.22-MariaDB-1:10.3.22+maria~bionic-log
-- PHP Version: 7.2.24-0ubuntu0.18.04.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `risk_assessment`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `firstname` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `lastname` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `firstname`, `lastname`, `email`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Andrew', 'Inim', 'grapheneee@gmail.com', '$2y$10$wJW5kM7FXijHvPJcTAv9beyrfNVfzPz3GoBrgFwSpWU4Ki6zjhYMm', 'Px1nLFW1QVhCoE3E68ufvf9A7Oeai3dzhWcKXEi27MvtdXbDS0Ys0vXuNu2L', '2020-05-16 09:32:41', '2020-05-16 09:32:41');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `default` enum('0','1') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `active` enum('0','1') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `default`, `active`, `created_at`, `updated_at`) VALUES
(1, 'HIV & AIDS', '1', '1', '2020-05-16 09:40:22', '2020-05-16 09:57:35');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `genders`
--

CREATE TABLE `genders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `genders`
--

INSERT INTO `genders` (`id`, `name`) VALUES
(1, 'Male'),
(2, 'Female'),
(3, 'Others');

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
(118, '2013_05_08_103047_create_genders_table', 1),
(119, '2014_10_12_000000_create_users_table', 1),
(120, '2019_07_16_000004_create_categories_table', 1),
(121, '2019_08_19_000000_create_failed_jobs_table', 1),
(122, '2020_05_08_100508_create_question_types_table', 1),
(123, '2020_05_08_100521_create_questions_table', 1),
(124, '2020_05_08_100534_create_options_table', 1),
(125, '2020_05_08_100545_create_results_table', 1),
(126, '2020_05_08_101310_create_option_messages_table', 1),
(127, '2020_05_12_091813_create_question_sequences_table', 1),
(128, '2020_05_15_235937_create_admins_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `options`
--

CREATE TABLE `options` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `question_id` bigint(20) UNSIGNED NOT NULL,
  `option` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `score` decimal(8,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `options`
--

INSERT INTO `options` (`id`, `question_id`, `option`, `score`) VALUES
(1, 1, 'Yes', '0.00'),
(2, 1, 'No', '0.00'),
(3, 2, 'Less than 3 months', '0.00'),
(4, 2, '3 - 6 months', '0.00'),
(5, 2, 'Above 6 months', '0.00'),
(6, 3, 'Negative', '0.00'),
(7, 3, 'Positive', '0.00'),
(8, 3, 'I don\'t Know', '0.00'),
(9, 3, 'I don\'t want to share', '0.00'),
(10, 4, 'Yes', '0.00'),
(11, 4, 'No', '0.00'),
(12, 5, 'Yes', '0.00'),
(13, 5, 'No', '0.00'),
(14, 6, 'With Condoms', '0.50'),
(15, 6, 'Without Condoms', '0.00'),
(16, 7, 'Yes', '1.00'),
(17, 7, 'No', '0.00'),
(18, 7, 'I don\'t Know', '0.50'),
(19, 8, 'Yes', '0.00'),
(20, 8, 'No', '0.00'),
(21, 9, 'Yes', '1.00'),
(22, 9, 'No', '0.00'),
(23, 10, 'Pain or discomfort during sex or urination', '0.50'),
(24, 10, 'Unusual discharge or bleeding from your private part', '0.40'),
(25, 10, 'Painful swelling or itching around your private part', '0.30'),
(26, 11, 'Persistent coughing for more than 2 weeks that has been unresponsive to medications', '0.25'),
(27, 11, 'Significant & Unexplained weight loss', '0.25'),
(28, 11, 'Unusual Night sweats', '0.25'),
(29, 11, 'Prolonged or unresolved skin rash', '0.25'),
(30, 12, 'Yes', '0.00'),
(31, 12, 'No', '0.00'),
(32, 13, 'Yes', '1.00'),
(33, 13, 'No', '0.00');

-- --------------------------------------------------------

--
-- Table structure for table `option_messages`
--

CREATE TABLE `option_messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `option_id` bigint(20) UNSIGNED NOT NULL,
  `message` mediumtext COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `option_messages`
--

INSERT INTO `option_messages` (`id`, `option_id`, `message`) VALUES
(1, 1, '<p style=\"text-align:center\"><strong><span style=\"font-size:18px\">You should put a big smile on your face. Great Job in Knowing your status</span></strong></p>'),
(2, 2, '<p style=\"text-align:center\"><span style=\"font-size:18px\"><strong><span style=\"font-family:Arial\"><span style=\"color:#000000\">It is important you know your HIV status. Knowing your status keeps you and your partners healthy and safe. It gives you control over your health.</span></span></strong></span></p>'),
(3, 3, '<p style=\"margin-left:48px\"><span style=\"font-size:16px\"><strong><span style=\"font-family:Arial\"><span style=\"color:#000000\">You should have an HIV test done every 3 - 6 months if you</span></span></strong></span></p>\r\n\r\n<ul>\r\n	<li style=\"list-style-type:disc\"><span style=\"font-size:16px\"><strong><span style=\"font-family:Arial\"><span style=\"color:#000000\">You are sexually active</span></span></strong></span></li>\r\n	<li style=\"list-style-type:disc\"><span style=\"font-size:16px\"><strong><span style=\"font-family:Arial\"><span style=\"color:#000000\">Have multiple sexual partners</span></span></strong></span></li>\r\n	<li style=\"list-style-type:disc\"><span style=\"font-size:16px\"><strong><span style=\"font-family:Arial\"><span style=\"color:#000000\">Engage in unprotected sex with partners who you are unaware of their status</span></span></strong></span></li>\r\n	<li style=\"list-style-type:disc\"><span style=\"font-size:16px\"><strong><span style=\"font-family:Arial\"><span style=\"color:#000000\">Inject drugs or share sharp objects</span></span></strong></span></li>\r\n	<li style=\"list-style-type:disc\"><span style=\"font-size:16px\"><strong><span style=\"font-family:Arial\"><span style=\"color:#000000\">Engage in high consumption of alcohol</span></span></strong></span></li>\r\n</ul>'),
(4, 4, '<p style=\"margin-left:48px\"><span style=\"font-size:18px\"><strong><span style=\"font-family:Arial\"><span style=\"color:#000000\">You should have an HIV test done every 3 - 6 months if you</span></span></strong></span></p>\r\n\r\n<ul>\r\n	<li style=\"list-style-type:disc\"><span style=\"font-size:18px\"><strong><span style=\"font-family:Arial\"><span style=\"color:#000000\">You are sexually active</span></span></strong></span></li>\r\n	<li style=\"list-style-type:disc\"><span style=\"font-size:18px\"><strong><span style=\"font-family:Arial\"><span style=\"color:#000000\">Have multiple sexual partners</span></span></strong></span></li>\r\n	<li style=\"list-style-type:disc\"><span style=\"font-size:18px\"><strong><span style=\"font-family:Arial\"><span style=\"color:#000000\">Engage in unprotected sex with partners who you are unaware of their status</span></span></strong></span></li>\r\n	<li style=\"list-style-type:disc\"><span style=\"font-size:18px\"><strong><span style=\"font-family:Arial\"><span style=\"color:#000000\">Inject drugs or share sharp objects</span></span></strong></span></li>\r\n	<li style=\"list-style-type:disc\"><span style=\"font-size:18px\"><strong><span style=\"font-family:Arial\"><span style=\"color:#000000\">Engage in high consumption of alcohol</span></span></strong></span></li>\r\n</ul>'),
(5, 5, '<p style=\"margin-left:48px\"><span style=\"font-size:18px\"><strong><span style=\"font-family:Arial\"><span style=\"color:#000000\">You should have an HIV test done every 3 - 6 months if you</span></span></strong></span></p>\r\n\r\n<ul>\r\n	<li style=\"list-style-type:disc\"><span style=\"font-size:18px\"><strong><span style=\"font-family:Arial\"><span style=\"color:#000000\">You are sexually active</span></span></strong></span></li>\r\n	<li style=\"list-style-type:disc\"><span style=\"font-size:18px\"><strong><span style=\"font-family:Arial\"><span style=\"color:#000000\">Have multiple sexual partners</span></span></strong></span></li>\r\n	<li style=\"list-style-type:disc\"><span style=\"font-size:18px\"><strong><span style=\"font-family:Arial\"><span style=\"color:#000000\">Engage in unprotected sex with partners who you are unaware of their status</span></span></strong></span></li>\r\n	<li style=\"list-style-type:disc\"><span style=\"font-size:18px\"><strong><span style=\"font-family:Arial\"><span style=\"color:#000000\">Inject drugs or share sharp objects</span></span></strong></span></li>\r\n	<li style=\"list-style-type:disc\"><span style=\"font-size:18px\"><strong><span style=\"font-family:Arial\"><span style=\"color:#000000\">Engage in high consumption of alcohol</span></span></strong></span></li>\r\n</ul>'),
(6, 6, '<p style=\"text-align:center\"><strong><span style=\"font-size:18px\"><span style=\"font-family:Arial\"><span style=\"color:#000000\">You made the right choice to know your HIV status. Keep engaging in healthy and safe lifestyle practices to maintain this status.</span></span></span></strong></p>'),
(7, 7, '<p style=\"text-align:center\"><strong><span style=\"font-size:18px\"><span style=\"font-family:Arial\"><span style=\"color:#000000\">You made the right choice to know your HIV status. <em>Knowledge is power. </em></span></span></span></strong></p>'),
(8, 8, '<p style=\"margin-left:48px; text-align:center\"><span style=\"font-size:18px\"><strong><span style=\"font-family:Arial\"><span style=\"color:#000000\">It is important you know your HIV status. Knowing your status keeps you and your partners healthy and safe. It guides your way of life and gives you control over your health.&rdquo;</span></span></strong></span></p>\r\n\r\n<p style=\"margin-left:48px; text-align:center\"><span style=\"font-size:18px\"><strong><span style=\"font-family:Arial\"><span style=\"color:#000000\">You can contact us on this contact below for expert advice and further guidance.</span></span></strong></span></p>\r\n\r\n<p style=\"margin-left:48px; text-align:center\"><span style=\"font-size:18px\"><strong><span style=\"font-family:Arial\"><span style=\"color:#000000\">XXXX-XXX-XXXX</span></span></strong></span></p>\r\n\r\n<p>&nbsp;</p>'),
(9, 9, '<p style=\"text-align:center\"><span style=\"font-size:18px\"><strong><span style=\"font-family:Arial\"><span style=\"color:#000000\">Information about your HIV status is very important. It will help the &ldquo;risk meter&rdquo; determine your risk score more accurately. Your details will remain anonymous.</span></span></strong></span></p>'),
(10, 10, '<p style=\"text-align:center\"><strong><span style=\"font-size:18px\"><span style=\"font-family:Arial\"><span style=\"color:#000000\">Adherence to your medication is the key to living a long and healthy life. You are doing great!</span></span></span></strong></p>'),
(11, 11, '<p style=\"margin-left:48px; text-align:center\"><span style=\"font-size:18px\"><strong><span style=\"font-family:Arial\"><span style=\"color:#000000\">Being on lifelong medications guarantees a long, productive, and healthy life. You have to commence taking medications.</span></span></strong></span></p>\r\n\r\n<p style=\"margin-left:48px; text-align:center\"><span style=\"font-size:18px\"><strong><span style=\"font-family:Arial\"><span style=\"color:#000000\">You can reach us through the contact number below for expert advice and more information.</span></span></strong></span></p>\r\n\r\n<p style=\"margin-left:48px; text-align:center\"><span style=\"font-size:18px\"><strong><span style=\"font-family:Arial\"><span style=\"color:#000000\">0700-000-0000</span></span></strong></span></p>\r\n\r\n<p>&nbsp;</p>'),
(12, 14, '<p style=\"text-align:center\"><strong><span style=\"font-size:18px\"><span style=\"font-family:Arial\"><span style=\"color:#000000\">Condoms, when used correctly, give you a 98% protection against HIV, unintended pregnancies, and other sexually-transmitted diseases. It&rsquo;s a safe choice to use condoms during sex especially when you are not sure of the status of your partner.</span></span></span></strong></p>'),
(13, 15, '<p style=\"margin-left:48px; text-align:center\"><span style=\"font-size:18px\"><strong><span style=\"font-family:Arial\"><span style=\"color:#000000\">It&rsquo;s a safe choice to use condoms during sex especially when you don&rsquo;t know the status of your sexual partner. Condoms, when used correctly, give you a 98% protection against HIV, unintended pregnancies, and other sexually transmitted diseases.</span></span></strong></span></p>\r\n\r\n<p style=\"margin-left:48px; text-align:center\"><span style=\"font-size:18px\"><strong><span style=\"font-family:Arial\"><span style=\"color:#000000\">&nbsp;Sex is amazing but being safe is wiser!</span></span></strong></span></p>\r\n\r\n<p>&nbsp;</p>'),
(14, 16, '<p><strong><span style=\"font-size:18px\"><span style=\"font-family:Arial\"><span style=\"color:#000000\">Condoms may break during sex if&nbsp;</span></span></span></strong></p>\r\n\r\n<ul>\r\n	<li style=\"list-style-type:disc\"><strong><span style=\"font-size:18px\"><span style=\"font-family:Arial\"><span style=\"color:#000000\">Not properly stored and exposed to heat e.g., storage in wallets are not advisable</span></span></span></strong></li>\r\n	<li style=\"list-style-type:disc\"><strong><span style=\"font-size:18px\"><span style=\"font-family:Arial\"><span style=\"color:#000000\">They don&rsquo;t fit or not correctly put on. Make sure you leave enough room at the tip of the condom when worn.</span></span></span></strong></li>\r\n	<li style=\"list-style-type:disc\"><strong><span style=\"font-size:18px\"><span style=\"font-family:Arial\"><span style=\"color:#000000\">There is too much friction and not enough lubrication. Water or silicone-based lubricants help reduce friction.</span></span></span></strong></li>\r\n	<li style=\"list-style-type:disc\"><strong><span style=\"font-size:18px\"><span style=\"font-family:Arial\"><span style=\"color:#000000\">They are expired. ALWAYS CHECK THE EXPIRATION DATE.</span></span></span></strong></li>\r\n</ul>\r\n\r\n<p><strong><span style=\"font-size:18px\"><span style=\"font-family:Arial\"><span style=\"color:#000000\">If you have experienced a condom break during sex don&rsquo;t panic.</span></span></span></strong></p>\r\n\r\n<p><strong><span style=\"font-size:18px\"><span style=\"font-family:Arial\"><span style=\"color:#000000\">Reach us through the contact number below for expert help and advice.</span></span></span></strong></p>\r\n\r\n<p style=\"text-align:center\"><span style=\"font-size:18px\"><span style=\"font-family:Arial\"><span style=\"color:#000000\"><strong>0700-000-0000</strong></span></span></span></p>\r\n\r\n<p>&nbsp;</p>'),
(15, 17, '<p><strong><span style=\"font-size:18px\">Condoms may break during sex if&nbsp;</span></strong></p>\r\n\r\n<ul>\r\n	<li><strong><span style=\"font-size:18px\">Not properly stored and exposed to heat e.g., storage in wallets are not advisable</span></strong></li>\r\n	<li><strong><span style=\"font-size:18px\">They don&rsquo;t fit or not correctly put on. Make sure you leave enough room at the tip of the condom when worn.</span></strong></li>\r\n	<li><strong><span style=\"font-size:18px\">There is too much friction and not enough lubrication. Water or silicone-based lubricants help reduce friction.</span></strong></li>\r\n	<li><strong><span style=\"font-size:18px\">They are expired. ALWAYS CHECK THE EXPIRATION DATE.</span></strong></li>\r\n</ul>\r\n\r\n<p><strong><span style=\"font-size:18px\">If you have experienced a condom break during sex don&rsquo;t panic.</span></strong></p>\r\n\r\n<p><strong><span style=\"font-size:18px\">Reach us through the contact number below for expert help and advice.</span></strong></p>\r\n\r\n<p><strong><span style=\"font-size:18px\">0700-000-0000</span></strong></p>'),
(16, 18, '<p><strong><span style=\"font-size:18px\">Condoms may break during sex if&nbsp;</span></strong></p>\r\n\r\n<ul>\r\n	<li><strong><span style=\"font-size:18px\">Not properly stored and exposed to heat e.g., storage in wallets are not advisable</span></strong></li>\r\n	<li><strong><span style=\"font-size:18px\">They don&rsquo;t fit or not correctly put on. Make sure you leave enough room at the tip of the condom when worn.</span></strong></li>\r\n	<li><strong><span style=\"font-size:18px\">There is too much friction and not enough lubrication. Water or silicone-based lubricants help reduce friction.</span></strong></li>\r\n	<li><strong><span style=\"font-size:18px\">They are expired. ALWAYS CHECK THE EXPIRATION DATE.</span></strong></li>\r\n</ul>\r\n\r\n<p><strong><span style=\"font-size:18px\">If you have experienced a condom break during sex don&rsquo;t panic.</span></strong></p>\r\n\r\n<p><strong><span style=\"font-size:18px\">Reach us through the contact number below for expert help and advice.</span></strong></p>\r\n\r\n<p><strong><span style=\"font-size:18px\">0700-000-0000</span></strong></p>'),
(17, 19, '<p style=\"margin-left:48px; text-align:center\"><strong><span style=\"font-size:18px\"><span style=\"font-family:Arial\"><span style=\"color:#000000\">You may have feelings of helplessness, shame, defectiveness, or self-blame. These are normal. You can get through this by opening up to someone you trust or reach us through the contact number below for expert help.</span></span></span></strong></p>\r\n\r\n<p style=\"margin-left:48px; text-align:center\"><strong><span style=\"font-size:18px\"><span style=\"font-family:Arial\"><span style=\"color:#000000\">0700-000-0000</span></span></span></strong></p>\r\n\r\n<p>&nbsp;</p>'),
(18, 30, '<p style=\"margin-left:48px; text-align:center\"><strong><span style=\"font-size:18px\"><span style=\"font-family:Arial\"><span style=\"color:#000000\">Needle sharing for pleasure puts you at an increased risk of contracting a number of diseases. The drugs injected also have side effects that could be deleterious to your health. They also impair your ability to make a sound judgment.</span></span></span></strong></p>\r\n\r\n<p style=\"margin-left:48px; text-align:center\"><strong><span style=\"font-size:18px\"><span style=\"font-family:Arial\"><span style=\"color:#000000\">If you are struggling with addiction, you can contact us through the contact number below for expert help and advice.</span></span></span></strong></p>\r\n\r\n<p style=\"text-align:center\"><strong><span style=\"font-size:18px\"><span style=\"font-family:Arial\"><span style=\"color:#000000\">0700-000-0000</span></span></span></strong></p>\r\n\r\n<p>&nbsp;</p>'),
(19, 21, '<p style=\"text-align:center\"><span style=\"font-size:18px\"><strong><span style=\"font-family:Arial\"><span style=\"color:#000000\">Protection is key especially when you don&rsquo;t know the HIV status of your partner.</span></span></strong></span></p>');

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `question_type_id` bigint(20) UNSIGNED NOT NULL,
  `question` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`id`, `category_id`, `question_type_id`, `question`) VALUES
(1, 1, 1, 'Do you know your HIV status?'),
(2, 1, 2, 'When was your most recent HIV test done?'),
(3, 1, 2, 'What was your result?'),
(4, 1, 1, 'Are you on Medications?'),
(5, 1, 1, 'Have you ever had sex?'),
(6, 1, 1, 'How do you enjoy it?'),
(7, 1, 2, 'Have you ever experienced a condom break during sex?'),
(8, 1, 1, 'Have you been forced to have sex against your will in the last 6 months?'),
(9, 1, 1, 'Have you recieved gifts (Money, materials, etc.) for sex?'),
(10, 1, 3, 'Have you experienced any of the following in the last 6 months?'),
(11, 1, 3, 'Have you had any of the following symptoms in the last 6 months?'),
(12, 1, 1, 'Have you injected drugs alone or shared needles with anyone?'),
(13, 1, 1, 'Have you had a blood transfusion in the past 6 months?');

-- --------------------------------------------------------

--
-- Table structure for table `question_sequences`
--

CREATE TABLE `question_sequences` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `previous_question_id` bigint(20) UNSIGNED NOT NULL,
  `option_id` bigint(20) UNSIGNED NOT NULL,
  `next_question_id` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `question_sequences`
--

INSERT INTO `question_sequences` (`id`, `previous_question_id`, `option_id`, `next_question_id`) VALUES
(1, 1, 1, 2),
(2, 1, 2, 5),
(3, 2, 3, 3),
(4, 2, 4, 3),
(5, 2, 5, 3),
(6, 3, 6, 5),
(7, 3, 7, 4),
(8, 3, 8, 5),
(9, 3, 9, 5),
(10, 4, 10, 5),
(11, 4, 11, 5),
(12, 5, 12, 6),
(13, 5, 13, 10),
(14, 6, 14, 7),
(15, 6, 15, 7),
(16, 7, 16, 8),
(17, 7, 17, 8),
(18, 7, 18, 8),
(19, 8, 19, 9),
(20, 8, 20, 9),
(21, 9, 21, 10),
(22, 9, 22, 10),
(23, 10, 23, 11),
(24, 10, 24, 11),
(25, 10, 25, 11),
(26, 11, 26, 12),
(27, 11, 27, 12),
(28, 11, 28, 12),
(29, 11, 29, 12),
(30, 12, 30, 13),
(31, 12, 31, 13);

-- --------------------------------------------------------

--
-- Table structure for table `question_types`
--

CREATE TABLE `question_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `question_types`
--

INSERT INTO `question_types` (`id`, `name`) VALUES
(1, 'Polar Question'),
(2, 'Multiple Choice Question'),
(3, 'Multiple Answer Question');

-- --------------------------------------------------------

--
-- Table structure for table `results`
--

CREATE TABLE `results` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `question_id` bigint(20) UNSIGNED NOT NULL,
  `option_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `results`
--

INSERT INTO `results` (`id`, `user_id`, `question_id`, `option_id`) VALUES
(1, 1, 1, 1),
(2, 1, 2, 3),
(3, 1, 3, 9),
(4, 1, 5, 13),
(5, 1, 10, 23),
(6, 1, 11, 26),
(7, 1, 12, 30),
(8, 1, 13, 32),
(9, 2, 1, 2),
(10, 2, 5, 13),
(11, 2, 10, 23),
(12, 2, 11, 26),
(13, 2, 12, 31),
(14, 2, 13, 33),
(15, 3, 1, 1),
(16, 3, 2, 4),
(17, 3, 3, 7),
(18, 3, 4, 10),
(19, 3, 5, 12),
(20, 3, 6, 15),
(21, 3, 7, 16),
(22, 3, 8, 19),
(23, 3, 9, 21),
(24, 3, 10, 23),
(25, 3, 11, 26),
(26, 3, 12, 30),
(27, 3, 13, 33),
(28, 3, 10, 24),
(29, 3, 10, 25),
(30, 3, 11, 29),
(31, 3, 11, 28),
(32, 3, 11, 27),
(33, 4, 1, 2),
(34, 4, 5, 13),
(35, 4, 10, 23),
(36, 4, 11, 26),
(37, 4, 12, 30),
(38, 4, 13, 33),
(39, 4, 10, 24),
(40, 4, 10, 25),
(41, 4, 11, 27),
(42, 4, 11, 28),
(43, 4, 11, 29),
(44, 5, 1, 1),
(45, 5, 2, 3),
(46, 5, 3, 6),
(47, 5, 5, 12),
(48, 5, 6, 14),
(49, 5, 7, 16),
(50, 5, 8, 19),
(51, 5, 9, 21),
(52, 5, 10, 23),
(53, 5, 11, 26),
(54, 5, 12, 30),
(55, 5, 13, 32),
(56, 5, 10, 24),
(57, 5, 10, 25),
(58, 5, 11, 27),
(59, 5, 11, 28),
(60, 5, 11, 29),
(61, 6, 1, 1),
(62, 6, 2, 3),
(63, 6, 3, 6),
(64, 6, 5, 12),
(65, 6, 6, 14),
(66, 6, 7, 16),
(67, 6, 8, 19),
(68, 6, 9, 21),
(69, 6, 10, 23),
(70, 6, 11, 26),
(71, 6, 12, 30),
(72, 6, 13, 32),
(73, 6, 10, 24),
(74, 6, 10, 25),
(75, 6, 11, 29),
(76, 6, 11, 28),
(77, 6, 11, 27),
(78, 7, 1, 1),
(79, 7, 2, 3),
(80, 7, 3, 6),
(81, 7, 5, 12),
(82, 7, 6, 15),
(83, 7, 7, 18),
(84, 7, 8, 19),
(85, 7, 9, 22),
(86, 7, 10, 23),
(87, 7, 11, 26),
(88, 7, 12, 30),
(89, 7, 13, 32),
(90, 7, 10, 24),
(91, 8, 1, 1),
(92, 8, 2, 3),
(93, 8, 3, 6),
(94, 8, 5, 12),
(95, 8, 6, 14),
(96, 8, 7, 16),
(97, 8, 8, 19),
(98, 8, 9, 21),
(99, 8, 10, 23),
(100, 8, 11, 26),
(101, 8, 12, 30),
(102, 8, 13, 32),
(103, 8, 10, 24),
(104, 8, 10, 25),
(105, 8, 11, 28),
(106, 9, 1, 1),
(107, 9, 2, 3),
(108, 9, 3, 7),
(109, 9, 4, 11),
(110, 9, 5, 12),
(111, 9, 6, 15),
(112, 9, 7, 18),
(113, 9, 8, 20),
(114, 9, 9, 21),
(115, 9, 10, 23),
(116, 9, 11, 26),
(117, 9, 12, 30),
(118, 9, 13, 32),
(119, 9, 10, 24),
(120, 9, 10, 25),
(121, 9, 11, 27),
(122, 10, 1, 1),
(123, 10, 2, 3),
(124, 10, 3, 9),
(125, 10, 5, 12),
(126, 10, 6, 14),
(127, 10, 7, 16),
(128, 10, 8, 19),
(129, 10, 9, 21),
(130, 10, 10, 23),
(131, 10, 11, 26),
(132, 10, 12, 30),
(133, 10, 13, 33),
(134, 10, 10, 24),
(135, 10, 10, 25),
(136, 10, 11, 29),
(137, 10, 11, 28),
(138, 10, 11, 27),
(139, 11, 1, 1),
(140, 11, 2, 5),
(141, 11, 3, 6),
(142, 11, 5, 12),
(143, 11, 6, 15),
(144, 11, 7, 16),
(145, 11, 8, 19),
(146, 11, 9, 21),
(147, 11, 10, 23),
(148, 11, 11, 26),
(149, 11, 12, 30),
(150, 11, 13, 32),
(151, 11, 10, 24),
(152, 11, 10, 25),
(153, 11, 11, 29),
(154, 11, 11, 28),
(155, 11, 11, 27),
(156, 12, 1, 1),
(157, 12, 2, 4),
(158, 12, 3, 9),
(159, 12, 5, 13),
(160, 12, 10, 23),
(161, 12, 11, 26),
(162, 12, 12, 30),
(163, 12, 13, 32),
(164, 12, 10, 24),
(165, 12, 10, 25),
(166, 12, 11, 28),
(167, 12, 11, 29),
(168, 12, 11, 27),
(169, 13, 1, 1),
(170, 13, 2, 3),
(171, 13, 3, 9),
(172, 13, 5, 12),
(173, 13, 6, 14),
(174, 13, 7, 16),
(175, 13, 8, 19),
(176, 13, 9, 21),
(177, 13, 10, 23),
(178, 13, 11, 26),
(179, 13, 12, 30),
(180, 13, 13, 32),
(181, 14, 1, 1),
(182, 14, 2, 3),
(183, 14, 3, 7),
(184, 14, 4, 10),
(185, 14, 5, 12),
(186, 14, 6, 14),
(187, 14, 7, 16),
(188, 14, 8, 19),
(189, 14, 9, 21),
(190, 14, 10, 23),
(191, 14, 11, 26),
(192, 14, 12, 30),
(193, 14, 13, 32),
(195, 15, 1, 2),
(196, 15, 5, 13),
(197, 15, 10, 23),
(198, 15, 11, 26),
(199, 15, 12, 30),
(200, 15, 13, 32),
(201, 15, 10, 24),
(202, 15, 10, 25),
(203, 15, 11, 27),
(204, 15, 11, 28),
(205, 15, 11, 29),
(206, 16, 1, 1),
(207, 16, 2, 4),
(208, 16, 3, 6),
(209, 16, 5, 12),
(210, 16, 6, 15),
(211, 16, 7, 16),
(212, 16, 8, 19),
(213, 16, 9, 21),
(214, 16, 10, 23),
(215, 16, 11, 26),
(216, 16, 12, 30),
(217, 16, 13, 32),
(218, 16, 10, 24),
(219, 16, 10, 25),
(220, 16, 11, 29),
(221, 16, 11, 28),
(222, 16, 11, 27),
(223, 17, 1, 2),
(224, 17, 5, 13),
(225, 17, 10, 23),
(226, 17, 11, 26),
(227, 17, 12, 31),
(228, 17, 13, 33),
(229, 18, 1, 2),
(230, 18, 5, 13),
(231, 18, 10, 23),
(232, 18, 11, 26),
(233, 18, 12, 31),
(234, 18, 13, 33),
(235, 19, 1, 2),
(236, 19, 12, 30),
(237, 20, 1, 1),
(238, 20, 2, 3),
(239, 20, 3, 8),
(240, 20, 6, 14),
(241, 20, 7, 18),
(242, 20, 8, 19),
(243, 20, 9, 21),
(244, 20, 12, 30),
(246, 22, 1, 2),
(247, 22, 5, 13),
(248, 22, 12, 31),
(249, 22, 13, 33),
(250, 23, 1, 1),
(251, 23, 2, 3),
(252, 23, 3, 7),
(253, 23, 4, 10),
(254, 23, 5, 12),
(255, 23, 6, 14),
(256, 23, 7, 16),
(257, 23, 8, 19),
(258, 23, 9, 21),
(259, 23, 12, 30),
(260, 23, 13, 32),
(261, 23, 10, 24),
(262, 23, 10, 23),
(263, 23, 10, 25),
(264, 23, 11, 29),
(265, 23, 11, 28),
(266, 23, 11, 27),
(267, 23, 11, 26),
(268, 24, 1, 1),
(269, 24, 2, 3),
(270, 24, 3, 6),
(271, 24, 5, 12),
(272, 24, 6, 14),
(273, 24, 7, 17),
(274, 24, 8, 19),
(275, 24, 9, 21),
(276, 24, 12, 30),
(277, 24, 13, 32),
(278, 24, 10, 23),
(279, 24, 10, 24),
(280, 24, 11, 28),
(281, 25, 1, 1),
(282, 25, 2, 3),
(283, 25, 3, 9),
(284, 25, 5, 12),
(285, 25, 6, 14),
(286, 25, 7, 16),
(287, 25, 8, 19),
(288, 25, 9, 21),
(289, 25, 12, 30),
(290, 25, 13, 33),
(291, 25, 10, 23),
(292, 25, 11, 26);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gender_id` bigint(20) UNSIGNED NOT NULL,
  `ip_address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `age` int(11) NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `gender_id`, `ip_address`, `age`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'AnonymousX3NQ6rotrH', 2, '127.0.0.1', 20, NULL, '2020-05-17 12:19:22', '2020-05-17 12:19:22'),
(2, 'AnonymoushlqvIDtnS1', 1, '127.0.0.1', 25, NULL, '2020-05-17 13:45:36', '2020-05-17 13:45:36'),
(3, 'AnonymousSweW8C3YZP', 1, '127.0.0.1', 20, NULL, '2020-05-17 13:48:21', '2020-05-17 13:48:21'),
(4, 'AnonymousrJUIpN3qTL', 1, '127.0.0.1', 30, NULL, '2020-05-17 19:20:48', '2020-05-17 19:20:48'),
(5, 'AnonymousQHlNCxZULy', 1, '127.0.0.1', 20, NULL, '2020-05-18 05:42:27', '2020-05-18 05:42:27'),
(6, 'AnonymousoTxAj4KyBH', 1, '127.0.0.1', 20, NULL, '2020-05-18 06:00:32', '2020-05-18 06:00:32'),
(7, 'Anonymousl9x7XAywCd', 1, '127.0.0.1', 20, NULL, '2020-05-18 06:02:24', '2020-05-18 06:02:24'),
(8, 'Anonymous9WQ2UgQpkA', 2, '127.0.0.1', 20, NULL, '2020-05-18 08:16:30', '2020-05-18 08:16:30'),
(9, 'AnonymousKLcbMZJ7d1', 1, '127.0.0.1', 30, NULL, '2020-05-18 09:21:30', '2020-05-18 09:21:30'),
(10, 'AnonymouspLXEd2szie', 2, '127.0.0.1', 20, NULL, '2020-05-18 09:57:09', '2020-05-18 09:57:09'),
(11, 'Anonymousk5VO2YSeM2', 1, '127.0.0.1', 30, NULL, '2020-05-18 10:30:11', '2020-05-18 10:30:11'),
(12, 'AnonymousJVGE6iEWiv', 1, '127.0.0.1', 30, NULL, '2020-05-18 10:46:30', '2020-05-18 10:46:30'),
(13, 'Anonymousb1uQibuSRI', 1, '127.0.0.1', 30, NULL, '2020-05-18 12:09:53', '2020-05-18 12:09:53'),
(14, 'AnonymousKUd6WE0IuJ', 1, '127.0.0.1', 20, NULL, '2020-05-18 13:20:34', '2020-05-18 13:20:34'),
(15, 'Anonymouso02NoUJRpp', 1, '127.0.0.1', 20, NULL, '2020-05-19 10:41:46', '2020-05-19 10:41:46'),
(16, 'Anonymous4Rgb6DLXg6', 2, '127.0.0.1', 30, NULL, '2020-05-19 13:58:48', '2020-05-19 13:58:48'),
(17, 'Anonymousg6vUPIm5mi', 1, '127.0.0.1', 30, NULL, '2020-05-19 14:00:46', '2020-05-19 14:00:46'),
(18, 'AnonymousuwvmgfnA5U', 1, '127.0.0.1', 20, NULL, '2020-05-19 14:28:04', '2020-05-19 14:28:04'),
(19, 'AnonymousJQXdGc8NyA', 1, '127.0.0.1', 20, NULL, '2020-05-19 14:30:12', '2020-05-19 14:30:12'),
(20, 'Anonymous3WZxEIa86x', 1, '127.0.0.1', 20, NULL, '2020-05-19 14:38:29', '2020-05-19 14:38:29'),
(22, 'Anonymousb7kZ5kIst7', 3, '127.0.0.1', 30, NULL, '2020-05-19 14:48:57', '2020-05-19 14:48:57'),
(23, 'AnonymoushP3NH7cBUe', 1, '127.0.0.1', 20, NULL, '2020-05-19 15:12:46', '2020-05-19 15:12:46'),
(24, 'AnonymousqdHmKkf3eI', 1, '127.0.0.1', 25, NULL, '2020-05-21 09:09:05', '2020-05-21 09:09:05'),
(25, 'AnonymousIoFCDHRm7Q', 1, '127.0.0.1', 20, NULL, '2020-05-21 11:56:42', '2020-05-21 11:56:42');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admins_email_unique` (`email`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_name_unique` (`name`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `genders`
--
ALTER TABLE `genders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `options`
--
ALTER TABLE `options`
  ADD PRIMARY KEY (`id`),
  ADD KEY `options_question_id_foreign` (`question_id`);

--
-- Indexes for table `option_messages`
--
ALTER TABLE `option_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `option_messages_option_id_foreign` (`option_id`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `questions_category_id_foreign` (`category_id`),
  ADD KEY `questions_question_type_id_foreign` (`question_type_id`);

--
-- Indexes for table `question_sequences`
--
ALTER TABLE `question_sequences`
  ADD PRIMARY KEY (`id`),
  ADD KEY `question_sequences_previous_question_id_foreign` (`previous_question_id`),
  ADD KEY `question_sequences_option_id_foreign` (`option_id`);

--
-- Indexes for table `question_types`
--
ALTER TABLE `question_types`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `results`
--
ALTER TABLE `results`
  ADD PRIMARY KEY (`id`),
  ADD KEY `results_user_id_foreign` (`user_id`),
  ADD KEY `results_question_id_foreign` (`question_id`),
  ADD KEY `results_option_id_foreign` (`option_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `users_gender_id_foreign` (`gender_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- AUTO_INCREMENT for table `genders`
--
ALTER TABLE `genders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=129;
--
-- AUTO_INCREMENT for table `options`
--
ALTER TABLE `options`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;
--
-- AUTO_INCREMENT for table `option_messages`
--
ALTER TABLE `option_messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
--
-- AUTO_INCREMENT for table `question_sequences`
--
ALTER TABLE `question_sequences`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;
--
-- AUTO_INCREMENT for table `question_types`
--
ALTER TABLE `question_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT for table `results`
--
ALTER TABLE `results`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=293;
--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;
--
-- Constraints for dumped tables
--

--
-- Constraints for table `options`
--
ALTER TABLE `options`
  ADD CONSTRAINT `options_question_id_foreign` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `option_messages`
--
ALTER TABLE `option_messages`
  ADD CONSTRAINT `option_messages_option_id_foreign` FOREIGN KEY (`option_id`) REFERENCES `options` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `questions`
--
ALTER TABLE `questions`
  ADD CONSTRAINT `questions_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `questions_question_type_id_foreign` FOREIGN KEY (`question_type_id`) REFERENCES `question_types` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `question_sequences`
--
ALTER TABLE `question_sequences`
  ADD CONSTRAINT `question_sequences_option_id_foreign` FOREIGN KEY (`option_id`) REFERENCES `options` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `question_sequences_previous_question_id_foreign` FOREIGN KEY (`previous_question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `results`
--
ALTER TABLE `results`
  ADD CONSTRAINT `results_option_id_foreign` FOREIGN KEY (`option_id`) REFERENCES `options` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `results_question_id_foreign` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `results_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_gender_id_foreign` FOREIGN KEY (`gender_id`) REFERENCES `genders` (`id`) ON DELETE CASCADE;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
