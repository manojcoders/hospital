-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 07, 2025 at 12:49 PM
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
-- Database: `h360`
--

-- --------------------------------------------------------

--
-- Table structure for table `vitals`
--

CREATE TABLE `vitals` (
  `vital_id` int(11) NOT NULL,
  `BPsit` varchar(225) DEFAULT NULL,
  `BPstand` varchar(225) DEFAULT NULL,
  `weight` varchar(225) DEFAULT NULL,
  `height` varchar(225) DEFAULT NULL,
  `GRBS` varchar(225) DEFAULT NULL,
  `heartrate` varchar(225) DEFAULT NULL,
  `temperature` varchar(225) DEFAULT NULL,
  `resp` varchar(225) DEFAULT NULL,
  `sp02percent` varchar(225) DEFAULT NULL,
  `bloodgroup` varchar(225) DEFAULT NULL,
  `CPAP` varchar(225) DEFAULT NULL,
  `HFNC` varchar(225) DEFAULT NULL,
  `VO2` varchar(225) DEFAULT NULL,
  `BMIvalue` varchar(225) DEFAULT NULL,
  `Overviewofpatient` varchar(225) DEFAULT NULL,
  `appointment_id` varchar(225) DEFAULT NULL,
  `org_id` int(11) NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1',
  `created_by` int(11) NOT NULL,
  `modified_by` int(11) NOT NULL,
  `createdatetime` timestamp NULL DEFAULT NULL,
  `modifydatetime` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `vitals`
--
ALTER TABLE `vitals`
  ADD PRIMARY KEY (`vital_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `vitals`
--
ALTER TABLE `vitals`
  MODIFY `vital_id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
