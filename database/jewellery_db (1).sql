-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Apr 21, 2026 at 02:36 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `jewellery_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `email`, `password`) VALUES
(1, 'admin@gmail.com', 'admin123');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `created_at`) VALUES
(1, 'jenil aatkotiya', 'jenilaatakotiya@gmail.com', 'retry', 'bjhgvhggvjhbjhguyj', '2026-04-03 05:45:19'),
(2, 'jayraj', 'jchabhad7@gmail.com', 'demo', 'test demo jsdd', '2026-04-14 06:39:31'),
(3, 'jayraj', 'jchabhad7@gmail.com', 'demo', 'test demo jsdd', '2026-04-14 06:39:40');

-- --------------------------------------------------------

--
-- Table structure for table `likes`
--

CREATE TABLE `likes` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `likes`
--

INSERT INTO `likes` (`id`, `user_id`, `product_id`, `created_at`) VALUES
(56, 21, 28, '2026-04-03 05:59:13'),
(57, 23, 26, '2026-04-03 16:24:42'),
(63, 20, 13, '2026-04-20 06:32:11'),
(64, 20, 33, '2026-04-20 06:58:20'),
(65, 20, 28, '2026-04-20 06:58:25');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `customer_name` varchar(100) DEFAULT NULL,
  `mobile` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `total_amount` decimal(10,2) DEFAULT NULL,
  `payment_type` varchar(20) DEFAULT NULL,
  `payment_details` varchar(255) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'Pending',
  `order_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `customer_name`, `mobile`, `address`, `total_amount`, `payment_type`, `payment_details`, `status`, `order_date`) VALUES
(15, 1, 'undefined', '8238474680', 'jay ho', 35000.00, 'COD', 'Cash on Delivery', 'Cancelled', '2026-03-04 10:12:44'),
(19, 1, 'undefined', '9773222157', 'edfdfd', 140000.00, 'COD', 'Cash on Delivery', 'Cancelled', '2026-03-04 10:22:22'),
(20, 1, 'undefined', '8238474680', 'wewe', 45000.00, 'COD', 'Cash on Delivery', 'Pending', '2026-03-04 10:39:56'),
(21, 1, '', '', '', 35000.00, 'COD', 'Cash on Delivery', 'Pending', '2026-03-04 10:42:36'),
(22, 1, '', '', '', 45000.00, 'COD', 'Cash on Delivery', 'Pending', '2026-03-04 10:44:25'),
(23, 1, '', '', '', 42000.00, 'COD', 'Cash on Delivery', 'Pending', '2026-03-04 10:51:23'),
(24, 1, 'jayu', '8238474680', 'vinod', 45000.00, 'COD', 'Cash on Delivery', 'Pending', '2026-03-04 10:56:08'),
(25, 1, 'JAYRAJ CHABHAD', '1232344449', 'wewe wee', 35000.00, 'COD', 'Cash on Delivery', 'Pending', '2026-03-05 07:57:34'),
(26, 1, 'JAYu', '9773222157', ' vghfc hgc hg. nnv', 45000.00, 'COD', 'Cash on Delivery', 'Cancelled', '2026-03-05 07:58:23'),
(27, 1, 'JAYRAJ CHABHAD', '8238474680', 'rajkot', 60000.00, 'COD', 'Cash on Delivery', 'Pending', '2026-03-07 10:59:55'),
(28, 1, '', '', '', 45000.00, 'COD', 'Cash on Delivery', 'Pending', '2026-03-07 11:00:10'),
(29, 1, 'jayu', '8238474680', 'rajkot gujrat  kjsnds ds dsdnsd s d', 45000.00, 'COD', 'Cash on Delivery', 'Pending', '2026-03-07 11:04:06'),
(30, 1, 'JAYRAJ CHABHAD', '8238474680', 'vinode nagar rajkot', 60000.00, 'COD', 'Cash on Delivery', 'Pending', '2026-03-10 17:17:19'),
(31, 1, 'JAYRAJ CHABHAD', '1234567890', 'rajkot lkjhgvfbnckvmgn vfgby', 35000.00, 'COD', 'Cash on Delivery', 'Cancelled', '2026-03-13 02:40:39'),
(32, 6, 'JAYRAJ CHABHAD', '8238474680', 'rajkotbgghfdhgdg', 25000.00, 'COD', 'Cash on Delivery', 'Pending', '2026-03-13 05:41:59'),
(33, 20, 'jayraj', '8238474680', 'vindo nagar rajkot', 70000.00, 'COD', 'Cash on Delivery', 'Cancelled', '2026-03-31 14:04:56'),
(34, 20, 'JAYRAJ CHABHAD', '8238474680', 'vinod nagar rajkot', 35000.00, 'COD', 'Cash on Delivery', 'Cancelled', '2026-03-31 14:13:15'),
(35, 23, 'jenil aatkotiya', '9687344576', 'zxcvbnmasdfghjklqwertyuiop', 450000.00, 'COD', 'Cash on Delivery', 'Delivered', '2026-04-03 16:23:39'),
(36, 20, 'jayraj', '8238474680', 'sd sn fs fs f fj ff, f', 24000.00, 'COD', 'Cash on Delivery', 'Delivered', '2026-04-07 15:39:39'),
(37, 20, 'jayraj', '8238474680', 'f sf sm fskjbf fs jkfb f', 105000.00, 'COD', 'Cash on Delivery', 'Delivered', '2026-04-08 04:58:11'),
(38, 20, 'jayraj', '8238474680', 'mnwrwr wmr w rwrm,w r', 35000.00, 'COD', 'Cash on Delivery', 'Pending', '2026-04-14 07:02:45'),
(39, 20, 'Mohit', '9773222157', 'a n bf emwn fewfef', 35000.00, 'ONLINE', 'Razorpay Payment ID: pay_SdLqLKLQVG3G0p', 'Paid', '2026-04-14 11:10:33'),
(40, 20, 'jayraj', '8238474680', 'rajkot gujarat ,ajd ds ', 35000.00, 'ONLINE', 'Razorpay Payment ID: pay_SdLuYqNFEY6FVW', 'Paid', '2026-04-14 11:14:30'),
(41, 20, 'jayraj', '8238474680', 's fs fsm fs fsfs mf smf', 50000.00, 'COD', 'Cash on Delivery', 'Pending', '2026-04-14 11:15:12'),
(42, 20, 'Mohit', '9099805065', 'n sf s fs fss. sgg', 38000.00, 'ONLINE', 'Razorpay Payment ID: pay_SdM6XLt3fNhrT4', 'Paid', '2026-04-14 11:25:50'),
(43, 20, 'Mohit', '9099805065', 's fs f ss f sf sf s f f', 45000.00, 'COD', 'Cash on Delivery', 'Pending', '2026-04-14 11:32:39'),
(44, 20, 'Mohit', '9773222157', 'm v dsv dsvdsv ds vsd', 25000.00, 'COD', 'Cash on Delivery', 'Cancelled', '2026-04-14 11:38:02'),
(45, 20, 'JAYRAJ CHABHAD', '8238474680', 's fs fs fs fs. f f. f', 25000.00, 'Online', 'pay_SdMOEziSFMiD6O', 'Cancelled', '2026-04-14 11:42:33'),
(46, 20, 'JAYRAJ CHABHAD', '8238474680', 'khotariya rajkot', 12000.00, 'Online', 'pay_SfeCSuOdpuW4P1', 'Delivered', '2026-04-20 06:25:55'),
(47, 20, 'JAYRAJ CHABHAD', '8238474680', 'vinod nagar rajkot', 35000.00, 'Online', 'pay_SfengtSkSlCij6', 'Delivered', '2026-04-20 07:01:29');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`order_id`, `product_id`, `quantity`, `price`) VALUES
(34, 29, 1, 35000.00),
(35, 33, 1, 450000.00),
(36, 13, 2, 12000.00),
(37, 29, 3, 35000.00),
(38, 29, 1, 35000.00),
(41, 23, 1, 50000.00),
(43, 28, 1, 45000.00),
(44, 1, 1, 25000.00),
(45, 1, 1, 25000.00),
(46, 13, 1, 12000.00),
(47, 25, 1, 35000.00);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `otp` varchar(6) NOT NULL,
  `expires_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`email`, `otp`, `expires_at`) VALUES
('deep@gmail.com', '773266', '2026-03-28 11:28:37'),
('jchabhad7@gmail.com', '877584', '2026-04-20 13:20:02');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `category` varchar(50) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `price`, `image`, `description`, `created_at`) VALUES
(1, 'Gold Ring', 'Ring', 25000.00, 'ring1.jpg', 'Elegant design with 22K gold.', '2026-02-15 09:35:26'),
(2, 'Gold Ring', 'Ring', 30000.00, 'ring2.jpg', 'Classic gold ring with intricate design.', '2026-02-15 09:35:26'),
(3, 'Gold Ring', 'Ring', 28500.00, 'ring3.jpg', 'Stylish modern ring with premium finish.', '2026-02-15 09:35:26'),
(4, 'Gold Ring', 'Ring', 35000.00, 'ring4.jpg', 'Traditional Indian gold ring design.', '2026-02-15 09:35:26'),
(5, 'Gold Ring', 'Ring', 25000.00, 'ring5.jpg', 'Elegant design with 22K gold.', '2026-02-15 09:35:26'),
(6, 'Gold Ring', 'Ring', 30000.00, 'ring6.jpg', 'Classic gold ring with intricate design.', '2026-02-15 09:35:26'),
(7, 'Gold Bangle', 'Bangle', 15000.00, 'bangle1.jpg', 'Elegant 22K gold bangle.', '2026-02-15 09:35:26'),
(8, 'Gold Bangle', 'Bangle', 18500.00, 'bangle2.jpg', 'Traditional design with intricate work.', '2026-02-15 09:35:26'),
(9, 'Gold Bangle', 'Bangle', 20000.00, 'bangle3.jpg', 'Modern style with premium finish.', '2026-02-15 09:35:26'),
(10, 'Gold Bangle', 'Bangle', 22500.00, 'bangle4.jpg', 'Classic Indian gold bangle.', '2026-02-15 09:35:26'),
(11, 'Gold Bangle', 'Bangle', 15000.00, 'bangle5.jpg', 'Elegant 22K gold bangle.', '2026-02-15 09:35:26'),
(12, 'Gold Bangle', 'Bangle', 18500.00, 'bangle6.jpg', 'Traditional design with intricate work.', '2026-02-15 09:35:26'),
(13, 'Gold Earring', 'Earrings', 12000.00, 'earring1.jpg', 'Elegant drop earrings with 22K gold.', '2026-02-15 09:35:26'),
(14, 'Gold Earring', 'Earrings', 14500.00, 'earring2.jpg', 'Traditional studs with intricate design.', '2026-02-15 09:35:26'),
(15, 'Gold Earring', 'Earrings', 13500.00, 'earring3.jpg', 'Modern design with premium finish.', '2026-02-15 09:35:26'),
(16, 'Gold Earring', 'Earrings', 16000.00, 'earring4.jpg', 'Stylish traditional Indian design.', '2026-02-15 09:35:26'),
(17, 'Gold Earring', 'Earrings', 12000.00, 'earring5.jpg', 'Elegant drop earrings with 22K gold.', '2026-02-15 09:35:26'),
(18, 'Gold Earring', 'Earrings', 14500.00, 'earring6.jpg', 'Traditional studs with intricate design.', '2026-02-15 09:35:26'),
(19, 'Gold Necklace', 'Necklaces', 50000.00, 'necklace1.jpg', 'Luxury necklace with classic design.', '2026-02-15 09:35:26'),
(20, 'Gold Necklace', 'Necklaces', 60000.00, 'necklace2.jpg', 'Modern design with premium finish.', '2026-02-15 09:35:26'),
(21, 'Gold Necklace', 'Necklaces', 55000.00, 'necklace3.jpg', 'Elegant traditional Indian style.', '2026-02-15 09:35:26'),
(22, 'Gold Necklace', 'Necklaces', 65000.00, 'necklace4.jpg', 'Stylish contemporary design.', '2026-02-15 09:35:26'),
(23, 'Gold Necklace', 'Necklaces', 50000.00, 'necklace5.jpg', 'Luxury necklace with classic design.', '2026-02-15 09:35:26'),
(24, 'Gold Necklace', 'Necklaces', 60000.00, 'necklace6.jpg', 'Modern design with premium finish.', '2026-02-15 09:35:26'),
(25, 'Gold Bracelet', 'Bracelet', 35000.00, 'bracelet1.jpg', 'Elegant gold bracelet with classic craftsmanship.', '2026-02-15 09:35:26'),
(26, 'Gold Bracelet', 'Bracelet', 42000.00, 'bracelet2.jpg', 'Modern gold bracelet with premium polish.', '2026-02-15 09:35:26'),
(27, 'Gold Bracelet', 'Bracelet', 38000.00, 'bracelet3.jpg', 'Traditional design bracelet with intricate details.', '2026-02-15 09:35:26'),
(28, 'Gold Bracelet', 'Bracelet', 45000.00, 'bracelet4.jpg', 'Stylish contemporary gold bracelet.', '2026-02-15 09:35:26'),
(29, 'Gold Bracelet', 'Bracelet', 35000.00, 'bracelet5.jpg', 'Elegant gold bracelet with classic craftsmanship.', '2026-02-15 09:35:26'),
(33, 'Gold Ring', 'Ring', 450000.00, '1775233132_69cfe86c501f6.jpg', 'Exquisite 18K yellow gold engagement ring featuring a stunning emerald-cut central diamond. The slender band is meticulously pavé-set with brilliant-round accent diamonds, extending halfway down the shank to maximize sparkle. A perfect blend of vintage sophistication and modern luxury.', '2026-04-03 16:18:52');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `rating` int(11) NOT NULL CHECK (`rating` between 1 and 5),
  `review` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `product_id`, `user_name`, `rating`, `review`, `created_at`) VALUES
(1, 29, 'jayu', 4, 'jsjejejejwbjwwb', '2026-03-07 10:50:33'),
(7, 28, 'jayu', 4, 'veryy good product', '2026-03-13 05:45:59'),
(9, 28, 'jayu', 4, 'a a da djakda da djhbdb d', '2026-03-28 03:38:14'),
(10, 2, 'jayu', 5, 'good cs s css', '2026-04-19 13:59:49'),
(13, 13, 'JAYRAJ AHIR', 4, 'good product', '2026-04-20 06:31:57'),
(14, 25, 'JAYRAJ AHIR', 4, 'good product', '2026-04-20 07:04:18');

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `id` int(1) NOT NULL CHECK (`id` = 1),
  `primary_color` varchar(10) DEFAULT '#D4AF37',
  `secondary_color` varchar(10) DEFAULT '#1A1A1A',
  `accent_color` varchar(10) DEFAULT '#FFFFFF'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `site_settings`
--

INSERT INTO `site_settings` (`id`, `primary_color`, `secondary_color`, `accent_color`) VALUES
(1, '#d4af37', '#000000', '#ec5555');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mobile` varchar(15) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `birthdate` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('inactive','active') NOT NULL DEFAULT 'inactive',
  `verification_token` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `mobile`, `password`, `gender`, `birthdate`, `created_at`, `status`, `verification_token`) VALUES
(20, 'JAYRAJ AHIR', 'jchabhad7@gmail.com', '8238474680', '$2y$10$ceNnrsPS2ih4k5rSRVJxbOu3Ti5H/6.iP0dm6ZiDO3xj3WZZfSMU2', 'Male', '2006-02-02', '2026-03-28 06:58:01', 'active', NULL),
(23, 'jenil', 'jenilaatkotiya46@gmail.com', '9687344576', '$2y$10$JWXwhwLE4y1ZqOn6FEYNY.FpnliTORNNv8pltb3CkuYU7dhQOwD/O', 'Male', '2006-10-29', '2026-04-03 15:41:55', 'active', NULL),
(24, 'JAYRAJ CHABHAD', 'jchabhad713@rku.ac.in', '9773222157', '$2y$10$s6gQC7LhTBCv.ePJoGuk6eAYAD8HEuQj0Ultdf.APVVxSW0uZgiIK', 'Male', '2006-02-02', '2026-04-20 06:02:32', 'active', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `likes`
--
ALTER TABLE `likes`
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
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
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
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `likes`
--
ALTER TABLE `likes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`);

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
