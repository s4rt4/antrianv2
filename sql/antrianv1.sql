-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Dumping database structure for antrianv1
CREATE DATABASE IF NOT EXISTS `antrianv1` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `antrianv1`;

-- Dumping structure for table antrianv1.admins
CREATE TABLE IF NOT EXISTS `admins` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table antrianv1.admins: ~1 rows (approximately)
INSERT INTO `admins` (`id`, `username`, `password_hash`, `created_at`) VALUES
	(2, 'sarta', '1234567890', '2025-09-03 11:41:37'),
	(3, 'admin', '$2y$10$YkPWFL.lCaLhOqD6GXgbrOoTcTFvd8m9gOpofausX7KEEUYnWcW/2', '2025-09-03 12:01:39');

-- Dumping structure for table antrianv1.settings
CREATE TABLE IF NOT EXISTS `settings` (
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table antrianv1.settings: ~1 rows (approximately)
INSERT INTO `settings` (`name`, `value`) VALUES
	('last_called', '0'),
	('max_tickets_per_day', '12');

-- Dumping structure for table antrianv1.tickets
CREATE TABLE IF NOT EXISTS `tickets` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `number` int NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `called` tinyint(1) NOT NULL DEFAULT '0',
  `called_at` datetime DEFAULT NULL,
  `date` date NOT NULL DEFAULT (curdate()),
  `meta` json DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `idx_date_number` (`date`,`number`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table antrianv1.tickets: ~0 rows (approximately)
INSERT INTO `tickets` (`id`, `number`, `created_at`, `called`, `called_at`, `date`, `meta`) VALUES
	(1, 1, '2025-09-03 22:48:32', 0, NULL, '2025-09-03', NULL),
	(2, 2, '2025-09-03 22:48:55', 0, NULL, '2025-09-03', NULL),
	(3, 3, '2025-09-03 22:50:16', 0, NULL, '2025-09-03', NULL),
	(4, 4, '2025-09-03 22:56:28', 0, NULL, '2025-09-03', NULL),
	(5, 5, '2025-09-03 22:57:25', 0, NULL, '2025-09-03', NULL),
	(6, 6, '2025-09-03 22:58:20', 0, NULL, '2025-09-03', NULL),
	(7, 7, '2025-09-03 23:12:01', 0, NULL, '2025-09-03', NULL),
	(8, 8, '2025-09-03 23:12:27', 0, NULL, '2025-09-03', NULL),
	(9, 9, '2025-09-03 23:12:36', 0, NULL, '2025-09-03', NULL);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
