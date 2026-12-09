-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Nov 03, 2026 at 07:39 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ware`
--

-- --------------------------------------------------------

--
-- Table structure for table `locations`
--

CREATE TABLE `locations` (
  `id` int(11) NOT NULL,
  `code` varchar(100) NOT NULL,
  `type` varchar(50) NOT NULL,
  `capacity` int(11) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `locations`
--

INSERT INTO `locations` (`id`, `code`, `type`, `capacity`, `is_active`, `created_at`) VALUES
(1, 'Surat - Hub 1', 'High Rack', 500, 1, '2026-09-24 15:23:11'),
(2, 'Ahmedabad - Hub 4', 'Bulk Storage', 1200, 1, '2026-09-24 15:23:11'),
(3, 'Rajkot - Cold Storage', 'Cold Storage', 300, 1, '2026-09-24 15:23:11');

-- --------------------------------------------------------

--
-- Table structure for table `movements`
--

CREATE TABLE `movements` (
  `id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `movement_type` enum('Stock IN','Stock OUT','Transfer') NOT NULL,
  `quantity` int(11) NOT NULL,
  `location_code` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `movements`
--

INSERT INTO `movements` (`id`, `product_name`, `movement_type`, `quantity`, `location_code`, `created_at`) VALUES
(1, 'Fresh Produce Packets', 'Stock IN', 50, 'Rajkot - Cold Storage', '2026-09-24 15:23:11'),
(2, 'Industrial Pallet Racks', 'Stock OUT', 5, 'Ahmedabad - Hub 4', '2026-09-24 15:23:11'),
(3, 'Fresh Produce Packets', 'Transfer', 10, 'Surat - Hub 1', '2026-10-04 16:18:12'),
(4, 'Fresh Produce Packets', 'Stock IN', 50, 'Rajkot - Cold Storage', '2026-10-24 08:26:58'),
(5, 'Industrial Pallet Racks', 'Stock OUT', 5, 'Ahmedabad - Hub 4', '2026-10-24 08:26:58');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `sku` varchar(50) NOT NULL,
  `title` varchar(100) NOT NULL,
  `category` enum('Perishable Goods','Heavy Goods','Light Weight Goods') NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `sku`, `title`, `category`, `stock`, `created_at`) VALUES
(1, 'WMS-101', 'Industrial Pallet Racks', 'Light Weight Goods', 45, '2026-09-24 15:23:11'),
(2, 'WMS-102', 'Fresh Produce Packets', 'Perishable Goods', 120, '2026-09-24 15:23:11'),
(3, 'WMS-103', 'Heavy Duty Workbenches', 'Heavy Goods', 30, '2026-09-24 15:23:11');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','client') NOT NULL DEFAULT 'client',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$4.gRj9S3x1Ea9dO39y150.vOaC8vW.Vz03vE0.Z31j1.111111111', 'admin', '2026-09-24 15:23:11'),
(2, 'client', '$2y$10$4.gRj9S3x1Ea9dO39y150.vOaC8vW.Vz03vE0.Z31j1.222222222', 'client', '2026-09-24 15:23:11');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `locations`
--
ALTER TABLE `locations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `code` (`code`);

--
-- Indexes for table `movements`
--
ALTER TABLE `movements`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sku` (`sku`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `locations`
--
ALTER TABLE `locations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `movements`
--
ALTER TABLE `movements`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
