-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Sep 19, 2025 at 09:57 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.16
SET
  SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";

START TRANSACTION;

SET
  time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;

/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;

/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;

/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mediatheque_review`
--
-- --------------------------------------------------------
--
-- Table structure for table `users`
--
CREATE TABLE
  `users` (
    `id` int UNSIGNED NOT NULL,
    `first_name` varchar(50) CHARACTER
    SET
      utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
      `last_name` varchar(50) CHARACTER
    SET
      utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
      `email` varchar(150) CHARACTER
    SET
      utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
      `password` varchar(255) CHARACTER
    SET
      utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
      `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
      `updated_at` timestamp NULL,
      `admin` tinyint (1) NOT NULL DEFAULT '0',
      `monthly_connections` int DEFAULT '0',
      `total_time_spent` int DEFAULT '0' COMMENT 'Temps total en secondes',
      `last_login` timestamp NULL DEFAULT NULL,
      `session_start` timestamp NULL DEFAULT NULL,
      `last_month_reset` date
  ) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_general_ci;

--
-- Dumping data for table `users`
--
INSERT INTO
  `users` (
    `id`,
    `first_name`,
    `last_name`,
    `email`,
    `password`,
    `created_at`,
    `updated_at`,
    `admin`,
    `monthly_connections`,
    `total_time_spent`,
    `last_login`,
    `session_start`,
    `last_month_reset`
  )
VALUES
  (
    1,
    'John',
    'Doe',
    'john@example.com',
    '$2y$10$/vD8hGtkBJsAae2TiSkbV.jg0bnNDAFv8xBewH14.OKvR0PpeVbq6',
    '2025-08-26 14:14:30',
    '2025-08-27 13:29:02',
    0,
    0,
    0,
    NULL,
    NULL,
    '2025-09-01'
  ),
  (
    2,
    'Jane',
    'Smith',
    'jane@example.com',
    '$2y$10$/vD8hGtkBJsAae2TiSkbV.jg0bnNDAFv8xBewH14.OKvR0PpeVbq6',
    '2025-08-26 14:14:30',
    '2025-08-27 13:29:26',
    0,
    0,
    0,
    NULL,
    NULL,
    '2025-09-01'
  ),
  (
    3,
    'Admin',
    'User',
    'admin@example.com',
    '$2y$10$/vD8hGtkBJsAae2TiSkbV.jg0bnNDAFv8xBewH14.OKvR0PpeVbq6',
    '2025-08-26 14:14:30',
    '2025-09-19 08:56:33',
    1,
    19,
    119543,
    '2025-09-19 08:17:45',
    '2025-09-19 08:56:33',
    '2025-09-01'
  ),
  (
    4,
    'Cosmin',
    'Bilga',
    'cosmin@exemple.com',
    '$2y$10$3nyjsQdDnG.2VJE./.p5au5zIKdfkg3uL3um35gR2AX5P5mhM8/Hi',
    '2025-08-27 10:17:29',
    '2025-09-15 12:24:31',
    0,
    4,
    905,
    '2025-09-15 12:22:47',
    '2025-09-15 12:24:23',
    '2025-09-01'
  ),
  (
    5,
    'Soumman',
    'Guirassy',
    'soumman@example.com',
    '$2y$10$8ipVmXiTmYWCUWXlYwRT0eASVtv7tvL.fAjPmfFMDWTIvAQCnboLy',
    '2025-08-27 12:58:32',
    '2025-09-15 12:27:28',
    0,
    0,
    0,
    NULL,
    NULL,
    '2025-09-01'
  ),
  (
    6,
    'Cristina',
    'Bilga',
    'cristina@exemple.com',
    '$2y$10$ecWtZIN72vp30eMq8anoROQRxisqEl2RmEA8erCX6CwDNUnCSZs.W',
    '2025-09-09 16:27:27',
    '2025-09-11 14:22:06',
    0,
    0,
    0,
    NULL,
    NULL,
    '2025-09-01'
  ),
  (
    10,
    'Test',
    'Test',
    'test@example.com',
    '$2y$10$QnkLXwRomOk6Rdo1GHcOWur2MHBuXq8/fTb0OultUya/vns7LvpZC',
    '2025-09-15 09:01:07',
    '2025-09-15 10:18:13',
    0,
    1,
    2047,
    '2025-09-15 09:44:06',
    '2025-09-15 10:17:55',
    '2025-09-01'
  );

--
-- Indexes for dumped tables
--
--
-- Indexes for table `users`
--
ALTER TABLE `users` ADD PRIMARY KEY (`id`),
ADD UNIQUE KEY `email` (`email`),
ADD UNIQUE KEY `email_2` (`email`),
ADD KEY `idx_users_email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--
--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users` MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
AUTO_INCREMENT = 11;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;

/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;

/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;