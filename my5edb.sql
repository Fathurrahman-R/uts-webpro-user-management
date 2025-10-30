-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 30, 2025 at 01:03 PM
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
-- Database: `my5edb`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` text NOT NULL,
  `price` double NOT NULL,
  `created` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `created`) VALUES
(3, 'Keyboard', '75% layout triple connection mechanical keyboard', 500000, '2025-09-18 08:06:34'),
(5, 'Mousee', 'Wireless Dongle Gaming Mouse', 300000, '2025-10-30 11:25:59'),
(6, 'Keyboard', 'keyboard wireless mekanikal 60% layout', 500000, '2025-09-22 02:12:05'),
(7, 'Monitor IPS', 'Monitor Usus 4K 400Hz IPS 100%sRGB', 4000000, '2025-09-22 04:47:18'),
(8, 'Meja', 'Meja belajar', 200000, '2025-10-30 11:28:12');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL,
  `fullname` varchar(50) NOT NULL,
  `role` varchar(20) NOT NULL,
  `status` enum('ACTIVE','INACTIVE') NOT NULL DEFAULT 'INACTIVE',
  `token` varchar(255) DEFAULT NULL,
  `exp_token` datetime DEFAULT NULL,
  `reg_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `modified` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `fullname`, `role`, `status`, `token`, `exp_token`, `reg_date`, `modified`) VALUES
(3, 'admin', '1a145a23d6e47aadfe2063f1f951e691', 'Fathur', 'admin', 'ACTIVE', '', NULL, '2025-10-02 07:45:58', '2025-10-05 16:30:44'),
(4, 'operator', '25d55ad283aa400af464c76d713c07ad', 'operator', 'operator', 'ACTIVE', '', NULL, '2025-10-05 16:49:59', '2025-10-05 16:50:33'),
(5, 'visitor', '25d55ad283aa400af464c76d713c07ad', 'visitor', 'visitor', 'ACTIVE', '', NULL, '2025-10-05 16:52:42', '2025-10-05 17:05:02'),
(6, 'fathur@example.com', '$2y$10$e/sTiwafGGRv9RyVwFrmee9IdsUsOsVdtCS6KD9wOIVshYvrwqZvK', 'Fathurrahman', 'admin', 'INACTIVE', '', NULL, '2025-10-30 07:56:35', '2025-10-30 07:56:35'),
(7, 'admin@example.com', '$2y$10$7E4aNrIzeec1FMQmK/F0H.ydmdVCfZTSUcEg9eqI/COD8jnOoUb1C', 'admin', 'admin', 'INACTIVE', '', NULL, '2025-10-30 08:01:21', '2025-10-30 08:01:21'),
(13, 'merucai894@gmail.com', '$2y$10$o6p4K79/4Bl6eYphSe3KhuWyU.tIBuBLtvyyxaSjTMHFQCRPAFatG', 'admin', 'admin', 'ACTIVE', NULL, NULL, '2025-10-30 09:46:29', '2025-10-30 11:57:44');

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
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
