-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 27 يناير 2025 الساعة 21:47
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pharmacy`
--

-- --------------------------------------------------------

--
-- بنية الجدول `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `product_name` varchar(100) NOT NULL,
  `product_price` decimal(10,2) NOT NULL,
  `product_quantity` int(11) NOT NULL,
  `username` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `orders`
--

INSERT INTO `orders` (`id`, `product_name`, `product_price`, `product_quantity`, `username`) VALUES
(1, 'Cough Syrup', 4.00, 2, 'ahmad'),
(2, 'Ibuprofen', 2.00, 3, 'ahmad'),
(9, 'Paracetamol', 1.50, 1, ''),
(15, 'Paracetamol', 1.50, 1, ''),
(19, 'Cough Syrup', 4.50, 30, 'Zain'),
(20, 'Cetirizine', 2.50, 2, 'tasneem'),
(21, 'Amoxicillin', 7.00, 2, ''),
(22, 'Paracetamol', 1.50, 4, 'Zain'),
(23, 'Cetirizine', 2.50, 4, 'Zaid'),
(24, 'Amoxicillin', 7.00, 3, 'Zaid'),
(26, 'Ibuprofen Gel', 5.50, 1, 'Aya');

-- --------------------------------------------------------

--
-- بنية الجدول `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `image`) VALUES
(30, 'Amoxicillin', 'Antibiotic for bacterial infections', 7.00, 'med1.jpg'),
(31, 'Cetirizine', 'Allergy and cold symptom relief', 2.50, 'med2.jpg'),
(32, 'Ibuprofen Gel', 'Anti-inflammatory topical gel', 5.50, 'med3.jpg'),
(33, 'Vitamin D Tablets', 'Supports bone health and immunity', 6.00, 'med4.jpg'),
(34, 'Cough Lozenges', 'Soothes throat and relieves cough', 4.00, 'med5.jpg'),
(35, 'Aspirin', 'Pain reliever and blood thinner', 3.00, 'med6.jpg'),
(36, 'Paracetamol', 'Pain reliever and fever reducer', 1.50, 'med7.jpg'),
(37, 'Antacid Tablets', 'Relieves heartburn and indigestion', 2.00, 'med8.jpg'),
(38, 'Cough Syrup', 'Relieves cough and cold symptoms', 4.50, 'med9.jpg'),
(39, 'Vitamin C Tablets', 'Boosts immunity and prevents scurvy', 5.00, 'med10.jpg'),
(40, 'Antihistamine Syrup', 'Relieves allergy symptoms', 3.50, 'med11.jpg'),
(41, 'Antibiotic Ointment', 'Treats minor cuts and infections', 8.00, 'med12.jpg');

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`) VALUES
(1, 'ahmad', 'ahmad@gmail.com', '$2y$10$rzI95SCbTLMvZ.pmnWLDnuQOzglAsLLwdRM4OHBhx79C2RNpfKYMm'),
(2, '', 'zaid@gmail.com', '$2y$10$D81ebmt6GDLk3NmyiGphiu/c08v1Vo14JnsPVFTTBQ/kkq7jdZh9K'),
(3, 'same@gmail.com', 'same@gmail.com', '$2y$10$IotL3SgyYYxBpOOn8FdNEObX0Qyxn8gfH35J3V57xt/f2f0dSMjMW'),
(4, 'Zain', 'zain@gmail.com', '$2y$10$/DzwPXc9322W3bKJIJENwu/GeSyuBlF4JbRDU5TkdKHRorEaJFHJy'),
(5, 'tasneem', 'tasneem@gmail.com', '$2y$10$jNRQcemcMOUrvrI8OB1K3uVzsFhPBHDzCbewoi9ydJ86u0tOMkrj.'),
(6, 'Zaid', 'zaidQ@gmail.com', '$2y$10$1S5LuSovz/j16zuXU7dKQ.X9e7CvgWq1/pYbNkk25cvZGwDodICTS'),
(7, 'Aya', 'aya@gmail.com', '$2y$10$CgX22noYzyxppacm9njS7.FLDE1x3af9ExXQGLtThqXszsDD5W/ES');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `username` (`username`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- قيود الجداول المُلقاة.
--

--
-- قيود الجداول `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`username`) REFERENCES `users` (`username`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
