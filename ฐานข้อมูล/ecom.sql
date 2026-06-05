-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 23, 2025 at 03:55 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ecom`
--

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `id` int(11) NOT NULL,
  `category_name` varchar(400) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`id`, `category_name`) VALUES
(13, 'สุนัข'),
(14, 'แมว'),
(15, 'ไก่'),
(16, 'ปลา'),
(17, 'นก');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `fullname` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `phoneNumber` varchar(20) DEFAULT NULL,
  `slip` varchar(255) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `order_custom_no` varchar(255) NOT NULL,
  `payment` varchar(255) NOT NULL,
  `status` varchar(255) DEFAULT NULL,
  `transport` varchar(255) DEFAULT 'กำลังรอผู้ขาย',
  `orderNumber` varchar(255) DEFAULT 'กำลังรอผู้ขาย',
  `total` varchar(255) NOT NULL,
  `quantt` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `fullname`, `address`, `phoneNumber`, `slip`, `user_id`, `order_custom_no`, `payment`, `status`, `transport`, `orderNumber`, `total`, `quantt`, `created_at`) VALUES
(37, 'ณัฐวุฒิ มีดา', 'รับของที่ร้าน', '0612747113', NULL, 23, 'SMK69A56959', 'เก็บปลายทาง', 'รอตรวจสอบ', 'กำลังรอผู้ขาย', 'กำลังรอผู้ขาย', '275', '1', '2025-04-10 02:10:53'),
(38, 'ณัฐวุฒิ มีดา', 'รับของที่ร้าน', '0612747113', NULL, 29, 'SMK72DC89E6', 'เก็บปลายทาง', 'รับของที่ร้าน', 'กำลังรอผู้ขาย', 'กำลังรอผู้ขาย', '1280', '5', '2025-04-10 07:34:40');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_image` varchar(255) NOT NULL,
  `product_name` varchar(255) DEFAULT NULL,
  `product_price` decimal(10,2) DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_image`, `product_name`, `product_price`, `quantity`) VALUES
(39, 37, 35, 'uploadimg/ดาวน์โหลด (1).jfif', 'ME-O', 275.00, 1),
(40, 38, 35, 'uploadimg/ดาวน์โหลด (1).jfif', 'ME-O', 275.00, 4),
(41, 38, 37, 'uploadimg/C1.jpg', 'เจ้าพายุ', 180.00, 1);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `stock` varchar(255) DEFAULT NULL,
  `category` varchar(255) DEFAULT NULL,
  `stock_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `image`, `price`, `created_at`, `stock`, `category`, `stock_date`) VALUES
(35, 'ME-O', 'อาหารแมว', 'uploadimg/ดาวน์โหลด (1).jfif', 275.00, '2025-04-10 02:03:03', '2', 'แมว', '2025-04-14'),
(37, 'เจ้าพายุ', 'อาหารสำหรับไก่ที่มีประโยชน์เพิ่มพละกำลังไก่ได้ เป็นอย่างมาก', 'uploadimg/C1.jpg', 180.00, '2025-04-10 02:16:06', '3', 'ไก่', '2025-04-11'),
(38, 'NNP', 'อาหารไก่ไข่เพื่อทำให้ไก่ได้รับโปรตีนมากขึ้น', 'uploadimg/C2.jpg', 190.00, '2025-04-10 02:18:46', '29', 'ไก่', '2025-04-11'),
(41, 'ด็อกเกอร์', 'อาหารเหมาะสำหรับสุนัข', 'uploadimg/A4.png', 145.00, '2025-04-10 03:23:21', '10', 'สุนัข', '2025-04-10');

-- --------------------------------------------------------

--
-- Table structure for table `total_all`
--

CREATE TABLE `total_all` (
  `id` int(11) NOT NULL,
  `total` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `total_all`
--

INSERT INTO `total_all` (`id`, `total`) VALUES
(26, '275'),
(27, '1280');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `firstname` varchar(255) NOT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `firstname`, `role`, `email`, `password`) VALUES
(18, 'admin', 'admin', 'admin@gmail.com', '$2y$10$hSQ7xNwkNc9fYvZIndCOCuV1qXfQTqAE5kScEF0qv3/xEZjv614T2'),
(29, 'Nattwut', 'user', 'aorkar.090@gmail.com', '$2y$10$93KUX62MEfkwnvLTDwW7peB0iufxe3wK6f1ih5hdpnsRENIUQVexG');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `total_all`
--
ALTER TABLE `total_all`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `total_all`
--
ALTER TABLE `total_all`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
