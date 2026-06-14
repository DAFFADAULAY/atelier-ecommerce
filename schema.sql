-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 14, 2026 at 06:13 PM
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
-- Database: `atelier_gallery`
--

-- --------------------------------------------------------

--
-- Table structure for table `artworks`
--

CREATE TABLE `artworks` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `filename` varchar(300) NOT NULL,
  `medium` varchar(100) NOT NULL DEFAULT 'Digital Art',
  `year` year(4) NOT NULL DEFAULT 2025,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` enum('available','sold') NOT NULL DEFAULT 'available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `artworks`
--

INSERT INTO `artworks` (`id`, `user_id`, `title`, `description`, `filename`, `medium`, `year`, `created_at`, `price`, `status`) VALUES
(1, NULL, 'Winter Avenue', 'A captivating studio portrait that captures the essence of artistic expression through subtle lighting and composition.', 'https://picsum.photos/seed/artwork1/400/600.jpg', 'Digital Art', '2025', '2026-06-07 19:00:02', 0.00, 'sold'),
(2, NULL, 'Echoes of Steel', 'Contemporary sculpture showcasing modern artistic vision with elegant forms and textures.', 'https://picsum.photos/seed/artwork2/400/600.jpg', 'Sculpture', '2025', '2026-06-07 19:00:02', 0.00, 'available'),
(3, NULL, 'Mountain Silence', 'Architectural photography that explores the relationship between space, light, and structure.', 'https://picsum.photos/seed/artwork3/400/600.jpg', 'Photography', '2024', '2026-06-07 19:00:02', 0.00, 'available'),
(4, NULL, 'Soft Radiance', 'An abstract painting detail revealing the intricate textures and color harmonies of contemporary art.', 'https://picsum.photos/seed/artwork4/400/600.jpg', 'Painting', '2024', '2026-06-07 19:00:02', 0.00, 'available'),
(5, NULL, 'Calm Tides', 'Fine art still life composition demonstrating classical techniques with a modern sensibility.', 'https://picsum.photos/seed/artwork5/400/600.jpg', 'Digital Art', '2025', '2026-06-07 19:00:02', 0.00, 'available'),
(6, NULL, 'Elegy of a Cake', 'Black and white artwork exploring contrast, form, and the power of monochromatic expression.', 'https://picsum.photos/seed/artwork6/400/600.jpg', 'Photography', '2023', '2026-06-07 19:00:02', 0.00, 'available'),
(7, NULL, 'Serenity Lake', 'Digital art piece exploring the boundaries between technology and traditional aesthetics.', 'https://picsum.photos/seed/artwork7/400/600.jpg', 'Digital Art', '2025', '2026-06-07 19:00:02', 0.00, 'sold'),
(8, NULL, 'Skyframe', 'Mixed media artwork combining various techniques to create a unique visual experience.', 'https://picsum.photos/seed/artwork8/400/600.jpg', 'Mixed Media', '2024', '2026-06-07 19:00:02', 0.00, 'available'),
(9, NULL, 'Vertical Pulse', 'Experimental photography pushing the limits of conventional image making.', 'https://picsum.photos/seed/artwork9/400/600.jpg', 'Photography', '2025', '2026-06-07 19:00:02', 0.00, 'available'),
(10, NULL, 'Winter Avenue', 'A captivating studio portrait that captures the essence of artistic expression through subtle lighting and composition.', 'https://picsum.photos/seed/artwork1/400/600.jpg', 'Digital Art', '2025', '2026-06-07 19:03:33', 0.00, 'available'),
(11, NULL, 'Echoes of Steel', 'Contemporary sculpture showcasing modern artistic vision with elegant forms and textures.', 'https://picsum.photos/seed/artwork2/400/600.jpg', 'Sculpture', '2025', '2026-06-07 19:03:33', 0.00, 'available'),
(12, NULL, 'Mountain Silence', 'Architectural photography that explores the relationship between space, light, and structure.', 'https://picsum.photos/seed/artwork3/400/600.jpg', 'Photography', '2024', '2026-06-07 19:03:33', 0.00, 'available'),
(13, NULL, 'Soft Radiance', 'An abstract painting detail revealing the intricate textures and color harmonies of contemporary art.', 'https://picsum.photos/seed/artwork4/400/600.jpg', 'Painting', '2024', '2026-06-07 19:03:33', 0.00, 'available'),
(14, NULL, 'Calm Tides', 'Fine art still life composition demonstrating classical techniques with a modern sensibility.', 'https://picsum.photos/seed/artwork5/400/600.jpg', 'Digital Art', '2025', '2026-06-07 19:03:33', 0.00, 'available'),
(15, NULL, 'Elegy of a Cake', 'Black and white artwork exploring contrast, form, and the power of monochromatic expression.', 'https://picsum.photos/seed/artwork6/400/600.jpg', 'Photography', '2023', '2026-06-07 19:03:33', 0.00, 'available'),
(16, NULL, 'Serenity Lake', 'Digital art piece exploring the boundaries between technology and traditional aesthetics.', 'https://picsum.photos/seed/artwork7/400/600.jpg', 'Digital Art', '2025', '2026-06-07 19:03:33', 0.00, 'available'),
(17, NULL, 'Skyframe', 'Mixed media artwork combining various techniques to create a unique visual experience.', 'https://picsum.photos/seed/artwork8/400/600.jpg', 'Mixed Media', '2024', '2026-06-07 19:03:33', 0.00, 'available'),
(18, NULL, 'Vertical Pulse', 'Experimental photography pushing the limits of conventional image making.', 'https://picsum.photos/seed/artwork9/400/600.jpg', 'Photography', '2025', '2026-06-07 19:03:33', 0.00, 'available'),
(20, 2, 'gambar', 'gunung sinabung', 'art_6a263a9d572584.10395198.jpg', 'Digital Art', '2026', '2026-06-08 10:44:29', 0.00, 'available');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `user_email` varchar(200) DEFAULT NULL,
  `status` enum('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `message`, `created_at`) VALUES
(1, 3, 1, 'dwdasx', '2026-06-14 22:51:46');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `artwork_id` int(11) NOT NULL,
  `total_price` decimal(12,2) NOT NULL,
  `payment_proof` varchar(255) DEFAULT NULL,
  `status` enum('pending','paid','confirmed','completed') DEFAULT 'pending',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `artwork_id`, `total_price`, `payment_proof`, `status`, `created_at`) VALUES
(1, 3, 7, 0.00, '1781452604_atelier_ecommerce_architecture.png', 'completed', '2026-06-14 22:52:39'),
(2, 3, 1, 0.00, NULL, 'pending', '2026-06-14 22:56:35');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(200) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `role` enum('admin','user') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`, `role`) VALUES
(1, 'DAFFA INDRASYAH DAULAY', 'daffadaulay1999@gmail.com', '$2y$10$LGNiK77TeqDTW0Xq1SF8UuZQuIZATiZgkmIAQYjCLnnbS.aLedZnu', '2026-06-07 19:08:04', 'admin'),
(2, 'JOSEPH JOEL SINAGA', 'josephjoel51@gmail.com', '$2y$10$8kLMJz.4va7TZaVG8/7rfO2b323wW5LYo1aqSnMI50NdtttW/hbbi', '2026-06-08 10:41:37', 'admin'),
(3, 'alfimartondang', 'alfimtd51@gmail.com', '$2y$10$nei1.tIeFamON7wiUyYa6e4ZTE9dnryojcBshaHtXIh4s0rX01m3a', '2026-06-14 22:51:19', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `artworks`
--
ALTER TABLE `artworks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `receiver_id` (`receiver_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `artwork_id` (`artwork_id`);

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
-- AUTO_INCREMENT for table `artworks`
--
ALTER TABLE `artworks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `artworks`
--
ALTER TABLE `artworks`
  ADD CONSTRAINT `artworks_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`artwork_id`) REFERENCES `artworks` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
