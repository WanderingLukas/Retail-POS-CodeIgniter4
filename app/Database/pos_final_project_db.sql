-- SANITIZED DEMONSTRATION DATA ONLY. Do not import over the live production database.
-- Demo accounts have a separate password; change it immediately after import.
-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: sql102.infinityfree.com
-- Generation Time: Nov 27, 2026 at 12:16 AM
-- Server version: 11.4.14-MariaDB
-- PHP Version: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `if0_43083987_pos_final_project_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `full_name`, `email`, `phone`, `created_at`, `is_active`) VALUES
(1, 'Alex Rivera', 'alex.rivera@example.com', '09000000001', '2026-11-07 19:14:00', 1),
(2, 'Jamie Santos', 'jamie.santos@example.com', '09000000002', '2026-11-07 19:14:00', 1),
(3, 'Taylor Cruz', 'taylor.cruz@example.com', '09000000003', '2026-11-07 19:14:00', 1),
(4, 'Morgan Reyes', 'morgan.reyes@example.com', '09000000004', '2026-11-07 19:14:00', 1),
(5, 'Casey Lim', 'casey.lim@example.com', '09000000005', '2026-11-07 19:14:00', 1),
(14, 'Archived Demo One', 'archived1@example.com', '09000000006', '2026-11-26 16:38:05', 0),
(15, 'Archived Demo Two', 'archived2@example.com', '09000000007', '2026-11-26 16:38:14', 0),
(16, 'Archived Demo Three', 'archived3@example.com', '09000000008', '2026-11-26 16:38:20', 0);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock_quantity` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `category` varchar(50) NOT NULL DEFAULT 'Others'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `stock_quantity`, `image`, `created_at`, `is_active`, `category`) VALUES
(1, 'Coca-Cola 500ml', '50.00', 35, '1795673712_cad8514341eac5a25b74.jpg', '2026-11-26 06:15:12', 1, 'Beverages'),
(2, 'Sprite 500ml', '45.00', 40, '1795673732_7df927ff964cbc4c8977.jpg', '2026-11-26 06:15:32', 1, 'Beverages'),
(3, 'C2 Green Tea 500ml', '35.00', 35, '1795673755_efa64ba6ba644b8274bc.jpg', '2026-11-26 06:15:55', 1, 'Beverages'),
(4, 'Wilkins Bottled Water 500ml', '25.00', 40, '1795673862_ca6d4ddeebf2e98124e2.jpg', '2026-11-26 06:17:42', 1, 'Beverages'),
(5, 'Del Monte Pineapple Juice 240ml', '35.00', 30, '1795673918_ba641155924f32c1b766.jpg', '2026-11-26 06:18:38', 1, 'Beverages'),
(6, 'Hotdog Sandwich', '70.00', 25, '1795673946_c1ee1fdcc416aa157a72.jpg', '2026-11-26 06:19:06', 1, 'Food & Snacks'),
(7, 'Cheeseburger', '89.00', 10, '1795673970_23fa9eb13041d3602151.jpg', '2026-11-26 06:19:30', 1, 'Food & Snacks'),
(8, 'Piattos Cheese 85g', '45.00', 40, '1795674027_6e894157f65e45238320.jpg', '2026-11-26 06:20:27', 1, 'Food & Snacks'),
(9, 'Lucky Me Pancit Canton', '20.00', 50, '1795674053_1bcf250f3359297847d5.jpg', '2026-11-26 06:20:53', 1, 'Food & Snacks'),
(10, 'Oreo Cookies 133g', '55.00', 40, '1795674078_61bbc6eb2bc9869cd6bb.jpg', '2026-11-26 06:21:18', 1, 'Food & Snacks'),
(11, 'Safeguard Soap 130g', '55.00', 40, '1795674102_9423c2a027691390fbe1.jpg', '2026-11-26 06:21:42', 1, 'Personal Care'),
(12, 'Colgate Toothpaste 150g', '95.00', 30, '1795674175_1c022a588e5b12fd1b27.jpg', '2026-11-26 06:22:55', 1, 'Personal Care'),
(13, 'Sunsilk Shampoo 180ml', '120.00', 15, '1795674224_bcc128847bd8b06ef687.jpg', '2026-11-26 06:23:44', 1, 'Personal Care'),
(14, 'Rexona Deodorant 50ml', '110.00', 20, '1795675502_af3bbaa8b25aeca079d2.jpg', '2026-11-26 06:45:02', 1, 'Personal Care'),
(15, 'Johnson\'s Baby Powder 100g', '85.00', 30, '1795675524_81c0e00768e00f7b02b3.jpg', '2026-11-26 06:45:24', 1, 'Personal Care'),
(16, 'Joy Dishwashing Liquid 250ml', '65.00', 30, '1795675539_12b0fbe930936d058edb.jpg', '2026-11-26 06:45:39', 1, 'Household'),
(17, 'Surf Detergent Powder 500g', '75.00', 45, '1795675554_660c1811f2cd1b62f1e7.jpg', '2026-11-26 06:45:54', 1, 'Household'),
(18, 'Zonrox Bleach 500ml', '55.00', 25, '1795675608_79488c1522f00e053b86.jpg', '2026-11-26 06:46:48', 1, 'Household'),
(19, 'Downy Fabric Conditioner 360ml', '95.00', 35, '1795675637_81c37e935166395283a7.jpg', '2026-11-26 06:47:17', 1, 'Household'),
(20, 'Scotch-Brite Sponge', '45.00', 50, '1795675657_a6670f042fcef3754995.jpg', '2026-11-26 06:47:37', 1, 'Household'),
(21, 'Ballpen', '15.00', 100, '1795675671_c303279646b811845ebb.jpg', '2026-11-26 06:47:51', 1, 'Others'),
(22, 'Notebook 80 Leaves', '35.00', 55, '1795675685_e1bd904a9721e89b3f9b.jpg', '2026-11-26 06:48:05', 1, 'Others'),
(23, 'AA Batteries (2-Pack)', '85.00', 30, '1795675703_6568a8537a1917f4c2cc.jpg', '2026-11-26 06:48:23', 1, 'Others'),
(24, 'Disposable Face Mask (10-Pack)', '40.00', 50, '1795675718_0491526952ebf069c238.jpg', '2026-11-26 06:48:38', 1, 'Others'),
(25, 'Umbrella', '150.00', 25, '1795675738_a07d7c649f64b911fe0f.jpg', '2026-11-26 06:48:58', 1, 'Others'),
(26, 'Archived Sample Product A', '25.00', 0, NULL, '2026-11-26 06:49:56', 0, 'Others'),
(27, 'Archived Sample Product B', '25.00', 0, NULL, '2026-11-26 06:50:46', 0, 'Others'),
(28, 'Archived Sample Product C', '25.00', 0, NULL, '2026-11-26 06:51:30', 0, 'Others'),
(29, 'Archived Sample Product D', '25.00', 0, NULL, '2026-11-26 06:53:30', 0, 'Others'),
(30, 'Archived Sample Product E', '25.00', 0, NULL, '2026-11-26 06:56:47', 0, 'Others');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `customer_id` int(11) DEFAULT NULL,
  `sold_by` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `product_id`, `customer_id`, `sold_by`, `quantity`, `total_price`, `created_at`) VALUES
(5, 1, 1, 1, 10, '500.00', '2026-11-26 12:13:20'),
(6, 4, 2, 14, 20, '500.00', '2026-11-26 12:14:02'),
(7, 12, 3, 15, 5, '475.00', '2026-11-26 12:14:54'),
(8, 22, 4, 3, 5, '175.00', '2026-11-26 12:15:25'),
(9, 7, 5, 4, 10, '890.00', '2026-11-26 12:15:55'),
(10, 1, 5, 1, 5, '250.00', '2026-11-26 14:03:35'),
(11, 23, 3, 1, 10, '850.00', '2026-11-26 14:05:07'),
(12, 13, NULL, 14, 10, '1200.00', '2026-11-27 05:10:48');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `created_at` datetime NOT NULL,
  `role` varchar(30) NOT NULL DEFAULT 'Cashier',
  `avatar` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `is_primary_admin` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `full_name`, `created_at`, `role`, `avatar`, `is_active`, `is_primary_admin`) VALUES
(1, 'demo_admin', '$2y$12$DKSUx/uPZcGxM9HhIVw9SOZedfgbPP0uBrddeaK59HlLFLqUQp7ES', 'Demo Administrator', '2026-11-07 19:14:06', 'Admin', NULL, 1, 1),
(2, 'demo_cashier1', '$2y$12$DKSUx/uPZcGxM9HhIVw9SOZedfgbPP0uBrddeaK59HlLFLqUQp7ES', 'Demo Cashier One', '2026-11-07 19:14:06', 'Cashier', NULL, 1, 0),
(3, 'demo_cashier2', '$2y$12$DKSUx/uPZcGxM9HhIVw9SOZedfgbPP0uBrddeaK59HlLFLqUQp7ES', 'Demo Cashier Two', '2026-11-07 19:14:06', 'Cashier', NULL, 1, 0),
(4, 'demo_manager', '$2y$12$DKSUx/uPZcGxM9HhIVw9SOZedfgbPP0uBrddeaK59HlLFLqUQp7ES', 'Demo Manager', '2026-11-07 19:14:06', 'Manager', NULL, 1, 0),
(5, 'demo_cashier3', '$2y$12$DKSUx/uPZcGxM9HhIVw9SOZedfgbPP0uBrddeaK59HlLFLqUQp7ES', 'Demo Cashier Three', '2026-11-07 19:14:06', 'Cashier', NULL, 1, 0),
(14, 'demo_admin2', '$2y$12$DKSUx/uPZcGxM9HhIVw9SOZedfgbPP0uBrddeaK59HlLFLqUQp7ES', 'Demo Administrator Two', '2026-11-26 16:38:32', 'Admin', NULL, 1, 0),
(15, 'demo_admin3', '$2y$12$DKSUx/uPZcGxM9HhIVw9SOZedfgbPP0uBrddeaK59HlLFLqUQp7ES', 'Demo Administrator Three', '2026-11-26 16:38:36', 'Admin', NULL, 1, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`),
  ADD KEY `customer_id` (`customer_id`),
  ADD KEY `sold_by` (`sold_by`);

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
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `sales_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`),
  ADD CONSTRAINT `sales_ibfk_2` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`),
  ADD CONSTRAINT `sales_ibfk_3` FOREIGN KEY (`sold_by`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
