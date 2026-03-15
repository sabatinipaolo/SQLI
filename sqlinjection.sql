-- phpMyAdmin SQL Dump
-- version 5.2.1deb1+deb12u1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Mar 15, 2026 at 03:49 PM
-- Server version: 10.11.14-MariaDB-0+deb12u2
-- PHP Version: 8.2.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sqlinjection`
--
CREATE DATABASE IF NOT EXISTS `sqlinjection` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `sqlinjection`;

-- --------------------------------------------------------

--
-- Table structure for table `utenti`
--

CREATE TABLE `utenti` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `ruolo` enum('ADMIN','NORMAL') NOT NULL,
  `password` varchar(255) NOT NULL,
  `citta` varchar(10) DEFAULT NULL,
  `telefono` varchar(10) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `utenti`
--

INSERT INTO `utenti` (`id`, `username`, `ruolo`, `password`, `citta`, `telefono`) VALUES
(1, 'admin', 'ADMIN', 'admin1234', 'Milano', '5533318'),
(2, 'luigi', 'NORMAL', '1234', 'Napoli', '3781458'),
(3, 'giovanni', 'NORMAL', '1234', 'Napoli', '2307336'),
(4, 'anna', 'NORMAL', '1234', 'Roma', '192306'),
(5, 'francesca', 'NORMAL', '1234', 'Roma', '4039521'),
(6, 'giuseppe', 'NORMAL', '1234', 'Roma', '9620688'),
(7, 'elena', 'NORMAL', '1234', 'Roma', '5984878'),
(8, 'marco', 'NORMAL', '1234', 'Napoli', '1062328'),
(9, 'sofia', 'NORMAL', '1234', 'Napoli', '7357001'),
(10, 'alessandro', 'NORMAL', '1234', 'Roma', '3598024');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `utenti`
--
ALTER TABLE `utenti`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `utenti`
--
ALTER TABLE `utenti`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
