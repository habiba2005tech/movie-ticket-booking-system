-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 14, 2026 at 08:43 AM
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
-- Database: `ticket_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `event_id` int(11) DEFAULT NULL,
  `seat_id` int(11) DEFAULT NULL,
  `booking_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `user_id`, `event_id`, `seat_id`, `booking_time`, `booking_date`) VALUES
(1, 1, 3, 101, '2025-12-20 18:01:50', '2026-03-03 17:45:38'),
(2, 1, 4, 139, '2025-12-23 13:49:38', '2026-03-03 17:45:38'),
(3, 1, 5, 190, '2025-12-25 18:37:10', '2026-03-03 17:45:38'),
(4, 3, 5, 180, '2025-12-25 18:38:40', '2026-03-03 17:45:38'),
(5, 1, 5, 172, '2026-03-03 16:22:26', '2026-03-03 17:45:38'),
(6, 2, 4, 144, '2026-09-14 05:17:02', '2026-09-14 05:17:02'),
(7, 1, 4, 121, '2026-09-14 06:31:06', '2026-09-14 06:31:06'),
(8, 1, 4, 122, '2026-09-14 06:31:06', '2026-09-14 06:31:06'),
(9, 1, 4, 123, '2026-09-14 06:31:06', '2026-09-14 06:31:06');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `category` varchar(50) DEFAULT 'General',
  `poster_image` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `event_date` date NOT NULL,
  `event_time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `title`, `description`, `category`, `poster_image`, `price`, `event_date`, `event_time`) VALUES
(3, 'Avengers', 'iron man', 'Action', '1766253582_gritter.png', 20.00, '2025-12-21', '15:03:00'),
(4, 'titanic', 'very beautiful', 'Drama', '1766497545_crunchypuri.png', 10.00, '2025-12-18', '23:49:00'),
(5, 'My dream', 'beautiful', 'Drama', '1766687741_ghora.png', 12.00, '2025-12-28', '04:39:00'),
(6, 'Harry potter', 'Harry Potter is a series of seven fantasy novels written by British author J. K. Rowling. The novels chronicle the lives of a young wizard, Harry Potter, and his friends', 'Drama', '1772560362_cdb7d797-7046-41c5-a190-5745f461d121.jfif', 20.00, '2026-03-23', '16:57:00');

-- --------------------------------------------------------

--
-- Table structure for table `seats`
--

CREATE TABLE `seats` (
  `id` int(11) NOT NULL,
  `event_id` int(11) DEFAULT NULL,
  `seat_number` varchar(10) DEFAULT NULL,
  `is_booked` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `seats`
--

INSERT INTO `seats` (`id`, `event_id`, `seat_number`, `is_booked`) VALUES
(81, 3, 'A1', 0),
(82, 3, 'A2', 0),
(83, 3, 'A3', 0),
(84, 3, 'A4', 0),
(85, 3, 'A5', 0),
(86, 3, 'A6', 0),
(87, 3, 'A7', 0),
(88, 3, 'A8', 0),
(89, 3, 'A9', 0),
(90, 3, 'A10', 0),
(91, 3, 'B1', 0),
(92, 3, 'B2', 0),
(93, 3, 'B3', 0),
(94, 3, 'B4', 0),
(95, 3, 'B5', 0),
(96, 3, 'B6', 0),
(97, 3, 'B7', 0),
(98, 3, 'B8', 0),
(99, 3, 'B9', 0),
(100, 3, 'B10', 0),
(101, 3, 'C1', 1),
(102, 3, 'C2', 0),
(103, 3, 'C3', 0),
(104, 3, 'C4', 0),
(105, 3, 'C5', 0),
(106, 3, 'C6', 0),
(107, 3, 'C7', 0),
(108, 3, 'C8', 0),
(109, 3, 'C9', 0),
(110, 3, 'C10', 0),
(111, 3, 'D1', 0),
(112, 3, 'D2', 0),
(113, 3, 'D3', 0),
(114, 3, 'D4', 0),
(115, 3, 'D5', 0),
(116, 3, 'D6', 0),
(117, 3, 'D7', 0),
(118, 3, 'D8', 0),
(119, 3, 'D9', 0),
(120, 3, 'D10', 0),
(121, 4, 'A1', 1),
(122, 4, 'A2', 1),
(123, 4, 'A3', 1),
(124, 4, 'A4', 0),
(125, 4, 'A5', 0),
(126, 4, 'A6', 0),
(127, 4, 'A7', 0),
(128, 4, 'A8', 0),
(129, 4, 'A9', 0),
(130, 4, 'A10', 0),
(131, 4, 'B1', 0),
(132, 4, 'B2', 0),
(133, 4, 'B3', 0),
(134, 4, 'B4', 0),
(135, 4, 'B5', 0),
(136, 4, 'B6', 0),
(137, 4, 'B7', 0),
(138, 4, 'B8', 0),
(139, 4, 'B9', 1),
(140, 4, 'B10', 0),
(141, 4, 'C1', 0),
(142, 4, 'C2', 0),
(143, 4, 'C3', 0),
(144, 4, 'C4', 1),
(145, 4, 'C5', 0),
(146, 4, 'C6', 0),
(147, 4, 'C7', 0),
(148, 4, 'C8', 0),
(149, 4, 'C9', 0),
(150, 4, 'C10', 0),
(151, 4, 'D1', 0),
(152, 4, 'D2', 0),
(153, 4, 'D3', 0),
(154, 4, 'D4', 0),
(155, 4, 'D5', 0),
(156, 4, 'D6', 0),
(157, 4, 'D7', 0),
(158, 4, 'D8', 0),
(159, 4, 'D9', 0),
(160, 4, 'D10', 0),
(161, 5, 'A1', 0),
(162, 5, 'A2', 0),
(163, 5, 'A3', 0),
(164, 5, 'A4', 0),
(165, 5, 'A5', 0),
(166, 5, 'A6', 0),
(167, 5, 'A7', 0),
(168, 5, 'A8', 0),
(169, 5, 'A9', 0),
(170, 5, 'A10', 0),
(171, 5, 'B1', 0),
(172, 5, 'B2', 1),
(173, 5, 'B3', 0),
(174, 5, 'B4', 0),
(175, 5, 'B5', 0),
(176, 5, 'B6', 0),
(177, 5, 'B7', 0),
(178, 5, 'B8', 0),
(179, 5, 'B9', 0),
(180, 5, 'B10', 1),
(181, 5, 'C1', 0),
(182, 5, 'C2', 0),
(183, 5, 'C3', 0),
(184, 5, 'C4', 0),
(185, 5, 'C5', 0),
(186, 5, 'C6', 0),
(187, 5, 'C7', 0),
(188, 5, 'C8', 0),
(189, 5, 'C9', 0),
(190, 5, 'C10', 1),
(191, 5, 'D1', 0),
(192, 5, 'D2', 0),
(193, 5, 'D3', 0),
(194, 5, 'D4', 0),
(195, 5, 'D5', 0),
(196, 5, 'D6', 0),
(197, 5, 'D7', 0),
(198, 5, 'D8', 0),
(199, 5, 'D9', 0),
(200, 5, 'D10', 0),
(201, 6, 'A1', 0),
(202, 6, 'A2', 0),
(203, 6, 'A3', 0),
(204, 6, 'A4', 0),
(205, 6, 'A5', 0),
(206, 6, 'A6', 0),
(207, 6, 'A7', 0),
(208, 6, 'A8', 0),
(209, 6, 'A9', 0),
(210, 6, 'A10', 0),
(211, 6, 'B1', 0),
(212, 6, 'B2', 0),
(213, 6, 'B3', 0),
(214, 6, 'B4', 0),
(215, 6, 'B5', 0),
(216, 6, 'B6', 0),
(217, 6, 'B7', 0),
(218, 6, 'B8', 0),
(219, 6, 'B9', 0),
(220, 6, 'B10', 0),
(221, 6, 'C1', 0),
(222, 6, 'C2', 0),
(223, 6, 'C3', 0),
(224, 6, 'C4', 0),
(225, 6, 'C5', 0),
(226, 6, 'C6', 0),
(227, 6, 'C7', 0),
(228, 6, 'C8', 0),
(229, 6, 'C9', 0),
(230, 6, 'C10', 0),
(231, 6, 'D1', 0),
(232, 6, 'D2', 0),
(233, 6, 'D3', 0),
(234, 6, 'D4', 0),
(235, 6, 'D5', 0),
(236, 6, 'D6', 0),
(237, 6, 'D7', 0),
(238, 6, 'D8', 0),
(239, 6, 'D9', 0),
(240, 6, 'D10', 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'habiba', 'ummehabibaastudy1@gmail.com', '$2y$10$UwR08vBKn5aJx/8t.5V2P.8rrvUwmXKgQKgVffBa./mpLasPHtCaK', 'admin', '2025-12-20 07:08:39'),
(2, 'nishat', 'nishat_lija@gmail.com', '$2y$10$nch53ZjnfQfozQ4J9yEeLe4hJrKnnS6UnzNQQCsL5h8/6eNnTxDja', 'user', '2025-12-25 16:51:22'),
(3, 'joba', 'joba@gmail.com', '$2y$10$.cjfIKU3WTB.BgUAq72Wf.9Llwyjv7s2AIhm7cYzxgsXDUEWhEqjm', 'user', '2025-12-25 18:38:08');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `seat_id` (`seat_id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `seats`
--
ALTER TABLE `seats`
  ADD PRIMARY KEY (`id`),
  ADD KEY `event_id` (`event_id`);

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
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `seats`
--
ALTER TABLE `seats`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=241;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `bookings_ibfk_2` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`),
  ADD CONSTRAINT `bookings_ibfk_3` FOREIGN KEY (`seat_id`) REFERENCES `seats` (`id`);

--
-- Constraints for table `seats`
--
ALTER TABLE `seats`
  ADD CONSTRAINT `seats_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
