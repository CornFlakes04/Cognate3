-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 28, 2025 at 06:40 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `company_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(150) NOT NULL,
  `sku` varchar(64) NOT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `date_added` datetime NOT NULL DEFAULT current_timestamp(),
  `categories` set('Data','Bionic','Listen','Vision','Control','Sensors') DEFAULT NULL,
  `short_desc` text DEFAULT NULL,
  `short_description` text DEFAULT NULL,
  `specs` text DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `archived` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` enum('active','archived') NOT NULL DEFAULT 'active',
  `archived_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `sku`, `price`, `date_added`, `categories`, `short_desc`, `short_description`, `specs`, `image_url`, `image_path`, `archived`, `created_at`, `updated_at`, `status`, `archived_at`) VALUES
(7, 'IoT-Enabled Bionic Prosthetic Hand', 'IoTBPH', 999.00, '2025-10-16 00:00:00', 'Data,Bionic', 'Research-grade prosthetic/robotic hand with multi-channel sEMG and closed-loop haptics. Prototype gestures and control strategies rapidly; access low-level streams for custom ML, with ROS 2 drivers and logging tools for reproducible experiments.', 'Research-grade prosthetic/robotic hand with multi-channel sEMG and closed-loop haptics. Prototype gestures and control strategies rapidly; access low-level streams for custom ML, with ROS 2 drivers and logging tools for reproducible experiments.', '12 DOF, 8-ch sEMG, Haptics, ROS2', '/Cognate3/uploads/20251022_205029_6df56f7f.png', '/Cognate3/uploads/20251022_205029_6df56f7f.png', 1, '2025-10-16 12:50:36', '2025-10-28 05:30:30', 'active', NULL),
(23, 'qwe', '123', 123.00, '2025-10-28 00:00:00', 'Bionic,Control', 'qweqwe', 'qweqwe', 'qweqwe', '/Cognate3/uploads/20251028_053919_e1db88bf.png', '/Cognate3/uploads/20251028_053919_e1db88bf.png', 1, '2025-10-28 04:21:03', '2025-10-28 05:37:12', 'archived', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `role` enum('admin','editor','user') NOT NULL DEFAULT 'user',
  `status` enum('active','disabled') NOT NULL DEFAULT 'active',
  `password` varchar(255) NOT NULL,
  `last_login` datetime DEFAULT NULL,
  `archived` tinyint(1) NOT NULL DEFAULT 0,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `name`, `email`, `role`, `status`, `password`, `last_login`, `archived`, `updated_at`, `created_at`) VALUES
(12, 'admin', 'System Administrator', 'admin@nexora.local', 'admin', 'active', '$2a$12$NhZtlfIV7BqRhJiOCr9vEu2inA.Gov5Y9YP.ZliSnoxBTfVHpuWfa', '2025-10-28 13:37:06', 0, '2025-10-28 05:37:06', '2025-10-22 18:33:35'),
(18, 'qwe', 'qwe', 'qwe@email.com', 'editor', 'active', '$2y$10$1MDRlGNmQ8ZZVjc2QU.bTO.almCROF12E76vn36ikg25ydpIj5FxK', '2025-10-28 13:36:24', 1, '2025-10-28 05:36:34', '2025-10-28 04:52:55'),
(19, 'test', 'test', 'test@test.test', 'user', 'active', '$2y$10$8Y80kBfI/NlMdm/Y2xBg0.b7Hc5pmwhU3Bx9gW6AtlSwivjqDz3kW', '2025-10-28 13:35:59', 1, '2025-10-28 05:36:36', '2025-10-28 05:35:54');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD KEY `idx_name` (`name`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_username` (`username`),
  ADD UNIQUE KEY `uniq_email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
