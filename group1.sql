-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 27, 2026 at 02:04 PM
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
-- Database: `group1`
--

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `category` varchar(20) NOT NULL,
  `color` varchar(30) NOT NULL,
  `season` varchar(20) NOT NULL,
  `photo` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `user_id`, `name`, `category`, `color`, `season`, `photo`) VALUES
(1, 1, 'White T-Shirt', 'top', 'White', 'summer', 'fotolar/white_tshirt.png'),
(2, 1, 'Grey Sweater', 'top', 'Grey', 'winter', 'fotolar/grey_sweater.png'),
(3, 1, 'Satin Blouse', 'top', 'Beige', 'spring', 'fotolar/blouse.png.jpeg'),
(4, 1, 'Grey Cardigan', 'top', 'Grey', 'autumn', 'fotolar/cardigan.jpeg'),
(5, 1, 'Wide Leg Jeans', 'bottom', 'Blue', 'all', 'fotolar/jean.png'),
(6, 1, 'Flare Jeans', 'bottom', 'Navy', 'all', 'fotolar/flare_jean.jpeg'),
(7, 1, 'Grey Trousers', 'bottom', 'Grey', 'autumn', 'fotolar/grey_trousers.png'),
(8, 1, 'Cream Trousers', 'bottom', 'Beige', 'spring', 'fotolar/trousers.jpeg'),
(9, 1, 'Brown Pleated Skirt', 'bottom', 'Brown', 'autumn', 'fotolar/brown_skirt.jpeg'),
(10, 1, 'Cream Mini Skirt', 'bottom', 'Beige', 'summer', 'fotolar/cream_colored_skirt.jpeg'),
(11, 1, 'Black Mini Skirt', 'bottom', 'Black', 'all', 'fotolar/skirt.jpeg'),
(12, 1, 'Black Long Boots', 'shoes', 'Black', 'winter', 'fotolar/black_boots.jpeg'),
(13, 1, 'Black Ankle Boots', 'shoes', 'Black', 'autumn', 'fotolar/black_boots.png'),
(14, 1, 'Brown Cowboy Boots', 'shoes', 'Brown', 'autumn', 'fotolar/boots.jpeg'),
(15, 1, 'Brown Platform Boots', 'shoes', 'Brown', 'winter', 'fotolar/brown_platform_boots.png'),
(16, 1, 'Black High Heels', 'shoes', 'Black', 'all', 'fotolar/high_heels.jpeg'),
(17, 1, 'Black Long Coat', 'outerwear', 'Black', 'winter', 'fotolar/black_coat.png'),
(18, 1, 'Beige Short Coat', 'outerwear', 'Beige', 'winter', 'fotolar/short_coat.jpeg'),
(19, 1, 'Grey Poncho', 'outerwear', 'Grey', 'autumn', 'fotolar/pancho.jpeg'),
(20, 1, 'Black Tote Bag', 'accessory', 'Black', 'all', 'fotolar/big_bag.jpeg'),
(21, 1, 'Black Handbag', 'accessory', 'Black', 'all', 'fotolar/black_bag.png'),
(22, 1, 'Brown Shoulder Bag', 'accessory', 'Brown', 'all', 'fotolar/hand_bag.jpeg'),
(23, 1, 'Burgundy Handbag', 'accessory', 'Red', 'autumn', 'fotolar/red_handbag.jpeg'),
(24, 1, 'Black Mini Bag', 'accessory', 'Black', 'all', 'fotolar/small_bag.jpeg'),
(25, 1, 'Black Belt', 'accessory', 'Black', 'all', 'fotolar/black_belt.png'),
(26, 1, 'Brown Studded Belt', 'accessory', 'Brown', 'all', 'fotolar/brown_belt.png'),
(27, 1, 'Leopard Belt', 'accessory', 'Brown', 'all', 'fotolar/leopard_belt.png'),
(28, 1, 'Silver Belt', 'accessory', 'Grey', 'all', 'fotolar/silver_belt.png'),
(29, 1, 'Black Gloves', 'accessory', 'Black', 'winter', 'fotolar/black_gloves.jpeg'),
(30, 1, 'Burgundy Gloves', 'accessory', 'Red', 'winter', 'fotolar/burgundy_gloves.jpeg'),
(31, 1, 'Gold Bracelets', 'accessory', 'Other', 'all', 'fotolar/bracelet.png'),
(32, 1, 'Gold Earrings', 'accessory', 'Other', 'all', 'fotolar/earrings.png'),
(33, 1, 'Gold Necklace', 'accessory', 'Other', 'all', 'fotolar/necklace.png');

-- --------------------------------------------------------

--
-- Table structure for table `outfits`
--

CREATE TABLE `outfits` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `top_id` int(11) NOT NULL,
  `bottom_id` int(11) NOT NULL,
  `shoes_id` int(11) NOT NULL,
  `accessory_id` int(11) DEFAULT NULL,
  `worn_count` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `outfits`
--

INSERT INTO `outfits` (`id`, `user_id`, `name`, `top_id`, `bottom_id`, `shoes_id`, `accessory_id`, `worn_count`) VALUES
(2, 1, 'ecem', 1, 7, 13, NULL, 3),
(3, 1, 'dilay', 4, 5, 14, NULL, 1),
(4, 1, 'ipek', 3, 8, 16, NULL, 3),
(5, 1, 'abc', 1, 9, 12, 20, 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`) VALUES
(1, 'abc', 'abc');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `outfits`
--
ALTER TABLE `outfits`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `top_id` (`top_id`),
  ADD KEY `bottom_id` (`bottom_id`),
  ADD KEY `shoes_id` (`shoes_id`),
  ADD KEY `accessory_id` (`accessory_id`);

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
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `outfits`
--
ALTER TABLE `outfits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `items`
--
ALTER TABLE `items`
  ADD CONSTRAINT `items_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `outfits`
--
ALTER TABLE `outfits`
  ADD CONSTRAINT `outfits_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `outfits_ibfk_2` FOREIGN KEY (`top_id`) REFERENCES `items` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `outfits_ibfk_3` FOREIGN KEY (`bottom_id`) REFERENCES `items` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `outfits_ibfk_4` FOREIGN KEY (`shoes_id`) REFERENCES `items` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `outfits_ibfk_5` FOREIGN KEY (`accessory_id`) REFERENCES `items` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
