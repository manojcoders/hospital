-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 07, 2025 at 02:07 PM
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
-- Table structure for table `prescripition`
--

CREATE TABLE `prescripition` (
  `prescription_id` int(11) NOT NULL,
  `patient_name` varchar(100) NOT NULL,
  `appoint_register_id` varchar(100) NOT NULL,
  `patient_uid` varchar(255) NOT NULL,
  `age` varchar(30) NOT NULL,
  `gender` enum('Male','Female','Others') NOT NULL,
  `rx_id` int(11) NOT NULL,
  `test_group_id` int(11) NOT NULL,
  `test_id` longtext NOT NULL,
  `medicine_id` longtext NOT NULL,
  `prescriptiondate` date DEFAULT NULL,
  `patient_vitals` varchar(255) DEFAULT NULL,
  `finalDiagnosis` longtext NOT NULL,
  `chiefcomplaint` longtext NOT NULL,
  `pasthistory` longtext NOT NULL,
  `personal_note` longtext NOT NULL,
  `reviewafter` varchar(250) NOT NULL,
  `images` longtext NOT NULL,
  `reviewafterdate` varchar(30) NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1',
  `prescription_status` enum('N','R') NOT NULL DEFAULT 'N',
  `create_date_time` datetime NOT NULL DEFAULT current_timestamp(),
  `create_by` int(11) NOT NULL,
  `modify_by` int(11) NOT NULL,
  `org_id` int(11) NOT NULL,
  `create_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `prescripition`
--
ALTER TABLE `prescripition`
  ADD PRIMARY KEY (`prescription_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `prescripition`
--
ALTER TABLE `prescripition`
  MODIFY `prescription_id` int(11) NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
