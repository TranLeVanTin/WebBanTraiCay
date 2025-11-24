-- phpMyAdmin SQL Dump
-- version 4.8.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 23/11/2025
-- Server version: 10.1.34-MariaDB
-- PHP Version: 7.2.7

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ecommerce`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

-- Tạo bảng đơn giản (nếu cần)
CREATE TABLE IF NOT EXISTS products (
    id INT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL
);

-- Xóa dữ liệu cũ
DELETE FROM products;

-- Chèn dữ liệu sản phẩm mới (chỉ 3 cột cơ bản)
INSERT INTO products (id, name, price) VALUES
(1, 'Táo Mỹ Envy', 45000.00),
(2, 'Nho Đỏ Úc', 120000.00),
(3, 'Cam Úc Cao Cấp', 65000.00),
(4, 'Dâu Tây Hàn Quốc', 180000.00),
(5, 'Rau Xà Lách Organic', 25000.00),
(6, 'Cà Chua Bi Đà Lạt', 30000.00),
(7, 'Cà Rốt Đà Lạt', 18000.00),
(8, 'Bông Cải Xanh', 35000.00),
(9, 'Xoài Cát Hòa Lộc', 55000.00),
(10, 'Thanh Long Ruột Đỏ', 32000.00),
(11, 'Bưởi Da Xanh', 42000.00),
(12, 'Dưa Hấu Không Hạt', 22000.00),
(13, 'Combo Trái Cây Nhập', 250000.00),
(14, 'Combo Rau Organic', 120000.00),
(15, 'Combo Gia Đình 5kg', 380000.00),
(16, 'Combo Premium Gift', 500000.00);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `email_id` varchar(255) NOT NULL,
  `first_name` varchar(20) NOT NULL,
  `last_name` varchar(20) DEFAULT NULL,
  `phone` int(10) NOT NULL,
  `registration_time` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (
    `id`, 
    `email_id`, 
    `first_name`, 
    `last_name`, 
    `phone`, 
    `registration_time`, 
    `password`
) VALUES
(101, 'nguyenvana01@gmail.com',   'Nguyễn', 'Văn A',   '0905123456', '2024-11-10 09:21:33', 'e10adc3949ba59abbe56e057f20f883e'),
(102, 'tranthib02@gmail.com',     'Trần',   'Thị B',   '0934123456', '2024-12-02 14:11:52', 'e10adc3949ba59abbe56e057f20f883e'),
(103, 'lehuuc03@gmail.com',       'Lê',     'Hữu C',   '0918123456', '2025-01-15 08:45:10', 'e10adc3949ba59abbe56e057f20f883e'),
(104, 'phamthanhd04@gmail.com',   'Phạm',   'Thanh D', '0987123456', '2025-02-03 19:27:44', 'e10adc3949ba59abbe56e057f20f883e'),
(105, 'dangminhe05@gmail.com',    'Đặng',   'Minh E',  '0976123456', '2025-03-21 11:05:20', 'e10adc3949ba59abbe56e057f20f883e');
-- --------------------------------------------------------

--
-- Table structure for table `users_products`
--

CREATE TABLE `users_products` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `item_id` int(11) DEFAULT NULL,
  `status` enum('Added To Cart','Confirmed') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users_products`
--

INSERT INTO `users_products` (`id`, `user_id`, `item_id`, `status`) VALUES
(11, 67, 6, 'Confirmed'),
(17, 67, 1, 'Confirmed'),
(18, 67, 5, 'Confirmed'),
(19, 67, 6, 'Confirmed'),
(20, 67, 1, 'Confirmed'),
(23, 67, 1, 'Confirmed'),
(24, 67, 2, 'Confirmed'),
(25, 67, 9, 'Confirmed');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users_products`
--
ALTER TABLE `users_products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`item_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=68;

--
-- AUTO_INCREMENT for table `users_products`
--
ALTER TABLE `users_products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `users_products`
--
ALTER TABLE `users_products`
  ADD CONSTRAINT `users_products_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `users_products_ibfk_2` FOREIGN KEY (`item_id`) REFERENCES `products` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
