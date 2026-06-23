-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 17, 2025 at 03:33 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET FOREIGN_KEY_CHECKS = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `eco_trade`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `points` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 0,
  `avatar` varchar(255) DEFAULT 'default.png'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `points`, `is_active`) VALUES
(15, 'shan', '1111', 100, 0);

-- --------------------------------------------------------

--
-- Table structure for table `cashout_history`
--

CREATE TABLE `cashout_history` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `amount` int(11) NOT NULL,
  `points_required` int(11) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'approved',
  `requested_at` datetime DEFAULT NULL,
  `user_number` varchar(20) DEFAULT NULL,
  `requested_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cashout_history`
--

INSERT INTO `cashout_history` (`id`, `user_id`, `amount`, `points_required`, `status`, `requested_at`, `user_number`, `requested_name`) VALUES
(1, 11, 10, 100, 'approved', '2025-04-20 18:47:37', '32454', 'waje'),
(2, 11, 10, 100, 'approved', '2025-04-20 19:42:07', '123453', 'wasd'),
(3, 11, 10, 100, 'approved', '2025-04-20 20:20:47', '232343', 'wewd'),
(4, 12, 10, 100, 'approved', '2025-04-21 02:34:18', '1242354', 'carla'),
(5, 11, 10, 100, 'approved', '2025-04-21 03:03:05', '213', 'wwe'),
(6, 12, 10, 100, 'approved', '2025-04-21 02:35:09', '35425', 'carla'),
(7, 11, 10, 100, 'approved', '2025-04-20 20:28:30', '3453523', 'dssfddfs'),
(8, 11, 10, 100, 'approved', '2025-04-23 22:52:42', '3243245', 'timbs'),
(9, 11, 10, 100, 'approved', '2025-04-23 23:01:21', '3434', 'etwe'),
(10, 11, 10, 100, 'approved', '2025-04-23 23:02:58', '24342', 'llll'),
(11, 18, 10, 100, 'approved', '2025-07-04 23:23:12', '23', 'sdf'),
(12, 18, 10, 100, 'approved', '2025-05-06 17:16:14', '123', 'waje'),
(13, 18, 10, 100, 'approved', '2025-05-06 17:14:04', '32', 'sw'),
(14, 18, 10, 100, 'approved', '2025-05-02 21:20:16', '123', 'waje');

-- --------------------------------------------------------

--
-- Table structure for table `cashout_request`
--

CREATE TABLE `cashout_request` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `amount` int(11) NOT NULL,
  `points_required` int(11) NOT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `requested_at` datetime DEFAULT current_timestamp(),
  `user_number` varchar(20) DEFAULT NULL,
  `requested_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cashout_request`
--

INSERT INTO `cashout_request` (`id`, `user_id`, `amount`, `points_required`, `status`, `requested_at`, `user_number`, `requested_name`) VALUES
(11, 11, 10, 100, 'pending', '2025-04-23 23:06:40', '24', 'joy'),
(13, 19, 10, 100, 'pending', '2025-05-04 02:47:23', '3233', 'ewwr'),
(17, 19, 10, 100, 'pending', '2025-07-04 23:41:01', '123', 'asd');

-- --------------------------------------------------------

--
-- Table structure for table `missions`
--

CREATE TABLE `missions` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `goal_type` varchar(50) DEFAULT NULL,
  `goal_value` int(11) DEFAULT NULL,
  `reward_points` int(11) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `missions`
--

INSERT INTO `missions` (`id`, `name`, `description`, `goal_type`, `goal_value`, `reward_points`, `created_at`) VALUES
(1, 'Start', 'asdvfnjsuio gfe', 'bottle', 10, 20, '2025-07-04 03:32:31'),
(2, 'dfsa f', 'asfasf', 'bottle', 4, 6, '2025-07-04 03:44:03'),
(3, 'dfsf', 'asdfsdf', 'bottle', 99, 54, '2025-07-04 03:44:10'),
(4, 'sdgfsdg', 'dsfdsfds', 'bottle', 3675, 454, '2025-07-04 03:44:18'),
(5, 'dsfdsfsdfgwert', 'edsfsetwsgy', 'bottle', 233, 23, '2025-07-04 03:44:25');

-- --------------------------------------------------------

--
-- Table structure for table `mission_claims`
--

CREATE TABLE `mission_claims` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `mission_id` int(11) NOT NULL,
  `points` int(11) DEFAULT 0,
  `status` varchar(20) DEFAULT 'pending',
  `requested_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `redemption_requests`
--

CREATE TABLE `redemption_requests` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `supply_id` int(11) NOT NULL,
  `status` varchar(20) DEFAULT 'Pending',
  `requested_at` datetime DEFAULT current_timestamp(),
  `approved_at` datetime DEFAULT NULL,
  `admin_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` int(11) DEFAULT NULL,
  `comment` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;



-- --------------------------------------------------------

--
-- Table structure for table `school_supplies`
--

CREATE TABLE `school_supplies` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `school_supplies`
--

INSERT INTO `school_supplies` (`id`, `name`, `quantity`, `price`, `image`) VALUES
(17, 'Pencil', 6, 200.00, 'uploads/1751795216_WIN_20250616_20_21_16_Pro.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `super_admin`
--

CREATE TABLE `super_admin` (
  `id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` text NOT NULL,
  `points` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `super_admin`
--

INSERT INTO `super_admin` (`id`, `username`, `password`, `points`) VALUES
(1, 'superadmin', 'superadmin', 99900);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `account_id` varchar(20) NOT NULL,
  `points` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `birth_date` date NOT NULL DEFAULT '2000-01-01',
  `gender` varchar(10) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `number` varchar(150) NOT NULL,
  `affiliation` varchar(255) DEFAULT NULL,
  `total_bottles` int(11) DEFAULT 0,
  `avatar` varchar(255) DEFAULT 'default.png',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `account_id`, `points`, `full_name`, `birth_date`, `gender`, `username`, `email`, `password`, `number`, `affiliation`, `created_at`) VALUES
(41, '537560', 0, '', '2000-01-01', 'Male', 'admin', 'wawey012024@gmail.com', '11111111', '', NULL, '2025-07-05 11:36:22'),
(42, '701754', 0, '', '2000-01-01', 'Male', 'kjds', 'secretlang991@gmail.com', '11111111', '', NULL, '2025-07-05 12:03:00'),
(43, '143341', 0, '', '2000-01-01', 'Male', 'shan', 'wawey022024@gmail.com', '11111111', '', NULL, '2025-07-06 10:56:56');

-- --------------------------------------------------------

--
-- Table structure for table `users_profile`
--

CREATE TABLE `users_profile` (
  `id` int(11) NOT NULL,
  `account_id` varchar(100) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `birth_date` date DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `profile_picture` varchar(255) DEFAULT 'default.jpg',
  `password` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_missions`
--

CREATE TABLE `user_missions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `mission_id` int(11) DEFAULT NULL,
  `progress` int(11) DEFAULT 0,
  `is_completed` tinyint(1) DEFAULT 0,
  `completed_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_missions`
--

INSERT INTO `user_missions` (`id`, `user_id`, `mission_id`, `progress`, `is_completed`, `completed_at`) VALUES
(1, 21, 1, 9, 0, NULL),
(2, 22, 1, 0, 0, NULL),
(3, 23, 1, 0, 0, NULL),
(4, 24, 1, 0, 0, NULL),
(5, 25, 1, 0, 0, NULL),
(6, 26, 1, 0, 0, NULL),
(7, 27, 1, 0, 0, NULL),
(8, 28, 1, 0, 0, NULL),
(9, 29, 1, 0, 0, NULL),
(10, 30, 1, 0, 0, NULL),
(11, 31, 1, 0, 0, NULL),
(12, 32, 1, 0, 0, NULL),
(13, 33, 1, 0, 0, NULL),
(14, 34, 1, 0, 0, NULL),
(15, 35, 1, 0, 0, NULL),
(16, 36, 1, 0, 0, NULL),
(17, 37, 1, 0, 0, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `cashout_history`
--
ALTER TABLE `cashout_history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cashout_request`
--
ALTER TABLE `cashout_request`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `missions`
--
ALTER TABLE `missions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `school_supplies`
--
ALTER TABLE `school_supplies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `super_admin`
--
ALTER TABLE `super_admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users_profile`
--
ALTER TABLE `users_profile`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `account_id` (`account_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_missions`
--
ALTER TABLE `user_missions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `mission_id` (`mission_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `cashout_history`
--
ALTER TABLE `cashout_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `cashout_request`
--
ALTER TABLE `cashout_request`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `missions`
--
ALTER TABLE `missions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `school_supplies`
--
ALTER TABLE `school_supplies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `super_admin`
--
ALTER TABLE `super_admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `users_profile`
--
ALTER TABLE `users_profile`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `user_missions`
--
ALTER TABLE `user_missions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `user_missions`
--
ALTER TABLE `user_missions`
  ADD CONSTRAINT `user_missions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`id`),
  ADD CONSTRAINT `user_missions_ibfk_2` FOREIGN KEY (`mission_id`) REFERENCES `missions` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
