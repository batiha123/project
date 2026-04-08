-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Mar 10, 2026 at 08:05 PM
-- Server version: 8.4.7
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `runner_community`
--

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

DROP TABLE IF EXISTS `comments`;
CREATE TABLE IF NOT EXISTS `comments` (
  `id` int NOT NULL AUTO_INCREMENT,
  `post_id` int NOT NULL,
  `user_id` int NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `post_id` (`post_id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `post_id`, `user_id`, `content`, `created_at`) VALUES
(1, 11, 4, 'hello', '2026-01-26 07:44:31'),
(2, 11, 4, 'e', '2026-01-26 08:03:51'),
(3, 11, 4, 'heyy', '2026-01-26 08:03:55'),
(5, 11, 2, 'hey', '2026-01-27 05:15:28'),
(6, 11, 2, 'smooth', '2026-01-27 05:27:37'),
(7, 11, 5, 'saha batiha', '2026-01-27 17:17:35'),
(8, 18, 1, 'hey', '2026-01-28 05:55:24'),
(9, 18, 1, 'y', '2026-02-09 14:12:22');

-- --------------------------------------------------------

--
-- Table structure for table `likes`
--

DROP TABLE IF EXISTS `likes`;
CREATE TABLE IF NOT EXISTS `likes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `post_id` int NOT NULL,
  `user_id` int NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `post_id` (`post_id`,`user_id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `likes`
--

INSERT INTO `likes` (`id`, `post_id`, `user_id`) VALUES
(5, 10, 4),
(19, 11, 2),
(6, 9, 4),
(20, 10, 2),
(21, 11, 5),
(25, 18, 1),
(23, 17, 1);

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

DROP TABLE IF EXISTS `posts`;
CREATE TABLE IF NOT EXISTS `posts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `user_id`, `content`, `created_at`, `image`) VALUES
(1, 1, 'hey', '2026-01-26 04:03:37', NULL),
(2, 1, 'hey', '2026-01-26 04:03:44', NULL),
(3, 1, 'hey', '2026-01-26 04:03:47', NULL),
(4, 1, 'hey', '2026-01-26 04:03:54', NULL),
(5, 2, 'e', '2026-01-26 04:04:52', NULL),
(6, 2, 'e', '2026-01-26 04:04:54', NULL),
(7, 2, 'e', '2026-01-26 04:05:58', NULL),
(8, 2, 'e', '2026-01-26 04:06:00', NULL),
(9, 2, 'ezze', '2026-01-26 04:06:03', NULL),
(10, 2, 'this run is fire', '2026-01-26 04:17:29', 'uploads/1769401049_e6a17a45-4633-4c80-8c9d-54b2b84d060c (1).jpg'),
(11, 4, 'test', '2026-01-26 07:14:18', 'uploads/1769411658_597275697_4167101273503240_1371086908521114690_n.jpg'),
(13, 5, 'saha batiha', '2026-01-27 17:18:56', NULL),
(14, 5, 'saha batiha', '2026-01-27 17:19:08', NULL),
(15, 2, 'test', '2026-01-28 05:54:22', 'uploads/1769579662_default prfile.png'),
(16, 1, '', '2026-01-28 05:54:47', 'uploads/1769579687_597275697_4167101273503240_1371086908521114690_n.jpg'),
(17, 1, 'test', '2026-01-28 05:55:03', 'uploads/1769579703_colorful-illustration-marathon-runners-silhouette-against-city-sunset-background-sport-event-competition-health-lifestyle-389509083.jpg'),
(18, 1, 'test', '2026-01-28 05:55:11', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `runs`
--

DROP TABLE IF EXISTS `runs`;
CREATE TABLE IF NOT EXISTS `runs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `title` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `distance_km` decimal(5,2) DEFAULT NULL,
  `duration_minutes` int DEFAULT NULL,
  `route_data` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `runs`
--

INSERT INTO `runs` (`id`, `user_id`, `title`, `distance_km`, `duration_minutes`, `route_data`, `created_at`) VALUES
(1, 2, 'test', 4.56, NULL, '[{\"lat\":36.86154482429077,\"lng\":10.167460189281062},{\"lat\":36.85907259022448,\"lng\":10.191381231213175},{\"lat\":36.85589633880681,\"lng\":10.184001107065532},{\"lat\":36.85611953916427,\"lng\":10.176685344465659},{\"lat\":36.86121863132047,\"lng\":10.16724395344183}]', '2026-01-27 05:40:52'),
(2, 2, 'test', 4.56, NULL, '[{\"lat\":36.86154482429077,\"lng\":10.167460189281062},{\"lat\":36.85907259022448,\"lng\":10.191381231213175},{\"lat\":36.85589633880681,\"lng\":10.184001107065532},{\"lat\":36.85611953916427,\"lng\":10.176685344465659},{\"lat\":36.86121863132047,\"lng\":10.16724395344183}]', '2026-01-27 05:41:06'),
(3, 2, 'test', 4.56, NULL, '[{\"lat\":36.86154482429077,\"lng\":10.167460189281062},{\"lat\":36.85907259022448,\"lng\":10.191381231213175},{\"lat\":36.85589633880681,\"lng\":10.184001107065532},{\"lat\":36.85611953916427,\"lng\":10.176685344465659},{\"lat\":36.86121863132047,\"lng\":10.16724395344183}]', '2026-01-27 05:41:45'),
(4, 2, 'testtt', 6.24, NULL, '[[36.877629560564095,10.198488235473635],[36.86121863132047,10.19436836242676],[36.87495186720251,10.17514228820801],[36.87721761384961,10.198402404785158]]', '2026-01-27 05:53:57'),
(5, 2, 'testtt', 6.24, NULL, '[[36.877629560564095,10.198488235473635],[36.86121863132047,10.19436836242676],[36.87495186720251,10.17514228820801],[36.87721761384961,10.198402404785158]]', '2026-01-27 05:54:00'),
(6, 2, 'testtt', 6.24, NULL, '[[36.877629560564095,10.198488235473635],[36.86121863132047,10.19436836242676],[36.87495186720251,10.17514228820801],[36.87721761384961,10.198402404785158]]', '2026-01-27 05:58:56'),
(7, 2, 'ezaeza', 1.02, NULL, '[[36.86664355446269,10.205397605895998],[36.867501893084984,10.21681308746338]]', '2026-01-27 05:59:08'),
(8, 2, 'tesssss', 0.99, NULL, '[[36.87412794266634,10.207157135009767],[36.8744025851659,10.195999145507814]]', '2026-01-27 06:00:41'),
(9, 5, 'mialno jarya', 0.52, NULL, '[[45.46576677867942,9.182272873607833],[45.46622577200556,9.182283600532461],[45.466496651559154,9.18205833511514],[45.46663961524323,9.18140399271252],[45.46714374744602,9.181639985054467],[45.46774569043917,9.18241244787078],[45.467903699409774,9.182337359398339],[45.467903699409774,9.182004824734694],[45.468325054499175,9.18189755548837],[45.468528206720485,9.182133547830317],[45.468543255004036,9.182358813247596],[45.46840029614799,9.182659167137315],[45.468264861107826,9.182734255609756],[45.46797141740441,9.182541174789224],[45.467873602497136,9.18249826709067]]', '2026-01-27 17:18:35'),
(10, 1, 'test5', 27.96, NULL, '[[35.68670345564261,10.10270761906382],[35.714570922638934,10.110263136051636],[35.73184386021407,10.114040894545584],[35.74549240312279,10.120909546352706],[35.74521388481748,10.15113161430413],[35.719586032246816,10.179293086713358],[35.6802925606379,10.20436366580941],[35.677505054311894,10.201272772496194],[35.67778380932629,10.170363839364079],[35.674717450613656,10.153192209846248],[35.6741599181896,10.121596411533439],[35.677505054311894,10.106485377557727],[35.682801233075374,10.103051051654145]]', '2026-03-10 19:53:58');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `profile_pic` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'uploads/default_profile.png',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `created_at`, `profile_pic`) VALUES
(1, 'batiha', 'wassimmay1@gmail.com', '$2y$10$UnHEFPNsAmxAlhjpwbU82O2SDtx/n6ahV1jGcBFCMFWWH5Rzph6WK', '2026-01-26 03:26:13', 'uploads/default_profile.png'),
(2, 'batiha', 'test@email.com', '$2y$10$dseiBE28MzHdNSGiTBNvbexLMWhZRBwxEK.9kT6DRMBoKoD49EKLG', '2026-01-26 03:40:09', 'uploads/default_profile.png'),
(3, 'VongLana', 'kazi@gmail.com', '$2y$10$VtrXL1Kl5CCJFNqGfrw0ze9m9UhQ4vY.agiXDtqsSqLUL4i0Cb3Ge', '2026-01-26 03:45:05', 'uploads/default_profile.png'),
(4, 'nidhalcr7', 'berrimasouhail555@gmail.com', '$2y$10$1xUZjx5RRmR3MgB07PCf1OAAEGLOA6Bs9jynRsmBSm8QoUmJAavae', '2026-01-26 06:58:00', 'uploads/default_profile.png'),
(5, 'ben salah mahmoud', 'test2@gmail.com', '$2y$10$tHGQCHAm1uYE3.Ue1GzZIO5nXVtliotxxgX3fTAx9rmzEJZjW8x6u', '2026-01-27 17:17:18', 'uploads/default_profile.png');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
