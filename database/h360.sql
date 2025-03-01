-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 01, 2025 at 06:55 AM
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
-- Table structure for table `appointment_existing`
--

CREATE TABLE `appointment_existing` (
  `atmt_id` int(11) NOT NULL,
  `appoint_id` int(11) NOT NULL,
  `bill_id` varchar(30) NOT NULL,
  `appoint_register_id` varchar(100) NOT NULL,
  `appoint_unicode` varchar(100) NOT NULL,
  `patient_name` varchar(255) NOT NULL,
  `gender` enum('Male','Female','Others') NOT NULL,
  `systolic` varchar(30) NOT NULL,
  `diastolic` varchar(30) NOT NULL,
  `temperature` varchar(100) NOT NULL,
  `glucose_level` varchar(100) NOT NULL,
  `age` int(11) NOT NULL,
  `mobile_number` varchar(15) NOT NULL,
  `patient_email` varchar(50) NOT NULL,
  `appoint_date` date NOT NULL,
  `doctor_name` int(15) NOT NULL,
  `start_time` varchar(30) NOT NULL,
  `end_time` varchar(30) NOT NULL,
  `appoint_status` enum('1','0') NOT NULL DEFAULT '1',
  `visitor_status` enum('1','2','0') NOT NULL DEFAULT '1',
  `org_id` int(11) NOT NULL,
  `created_by` int(11) NOT NULL,
  `modified_by` int(11) NOT NULL,
  `create_date_time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `amount_method` varchar(15) NOT NULL,
  `amount` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `appointment_online`
--

CREATE TABLE `appointment_online` (
  `appoint_id` int(11) NOT NULL,
  `bill_id` varchar(30) NOT NULL,
  `appoint_register_id` varchar(100) NOT NULL,
  `appoint_unicode` varchar(255) NOT NULL,
  `patient_name` varchar(255) NOT NULL,
  `gender` enum('Male','Female','Others') NOT NULL,
  `systolic` varchar(30) NOT NULL,
  `diastolic` varchar(30) NOT NULL,
  `temperature` varchar(100) NOT NULL,
  `glucose_level` varchar(100) NOT NULL,
  `age` int(11) NOT NULL,
  `mobile_number` varchar(15) NOT NULL,
  `patient_email` varchar(50) NOT NULL,
  `appoint_date` date NOT NULL,
  `doctor_name` int(30) NOT NULL,
  `start_time` varchar(30) NOT NULL,
  `end_time` varchar(30) NOT NULL,
  `doctor_fee` int(11) NOT NULL,
  `appoint_status` enum('1','0') NOT NULL DEFAULT '1',
  `visitor_status` enum('0','1','2') NOT NULL DEFAULT '1',
  `org_id` int(11) NOT NULL,
  `created_by` int(11) NOT NULL,
  `modified_by` int(11) NOT NULL,
  `create_date_time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `amount_method` varchar(15) NOT NULL,
  `amount` varchar(15) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointment_online`
--

INSERT INTO `appointment_online` (`appoint_id`, `bill_id`, `appoint_register_id`, `appoint_unicode`, `patient_name`, `gender`, `systolic`, `diastolic`, `temperature`, `glucose_level`, `age`, `mobile_number`, `patient_email`, `appoint_date`, `doctor_name`, `start_time`, `end_time`, `doctor_fee`, `appoint_status`, `visitor_status`, `org_id`, `created_by`, `modified_by`, `create_date_time`, `amount_method`, `amount`) VALUES
(1, 'BID000001', 'A202502150001', 'PAT0001', 'Durga Lakshmi', 'Male', '100', '100', '100', '100', 22, '1234567890', 'd@gmail.com', '2025-02-15', 1, '11:00', '11:15', 0, '1', '1', 1, 2, 2, '2025-02-15 05:30:20', 'Cash', '500'),
(2, 'BID000002', 'A202502220001', 'PAT0002', 'Durga Lakshmi', 'Female', '120', '60', '97', '12', 22, '7032760271', 'durga@gmail.com', '2025-02-22', 1, '11:15', '11:30', 0, '1', '1', 1, 2, 2, '2025-02-22 04:55:23', 'Cash', '500');

-- --------------------------------------------------------

--
-- Table structure for table `bill_pages`
--

CREATE TABLE `bill_pages` (
  `pagetype_id` int(11) NOT NULL,
  `bills` varchar(30) NOT NULL,
  `status` enum('0','1') NOT NULL DEFAULT '1',
  `crate_date_time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bill_pages`
--

INSERT INTO `bill_pages` (`pagetype_id`, `bills`, `status`, `crate_date_time`) VALUES
(1, 'Consultation Fee', '1', '2023-10-25 11:41:15'),
(2, 'Prescription', '1', '2023-10-25 11:41:15'),
(3, 'Test Bill', '1', '2023-10-25 11:41:15');

-- --------------------------------------------------------

--
-- Table structure for table `bill_sizes`
--

CREATE TABLE `bill_sizes` (
  `bill_size_id` int(11) NOT NULL,
  `sizes` varchar(225) NOT NULL,
  `note` varchar(225) NOT NULL,
  `org_id` int(11) NOT NULL,
  `create_date_time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` enum('0','1') NOT NULL DEFAULT '1',
  `modify_by` int(11) NOT NULL,
  `created_by` int(11) NOT NULL,
  `pagetype` int(11) NOT NULL,
  `top` varchar(30) NOT NULL,
  `bottom` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `department`
--

CREATE TABLE `department` (
  `dept_id` int(11) NOT NULL,
  `departmentName` varchar(225) NOT NULL,
  `description` varchar(225) NOT NULL,
  `departmentStatus` varchar(30) NOT NULL DEFAULT 'In',
  `type` varchar(30) NOT NULL,
  `create_date_time` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_by` int(11) NOT NULL,
  `modified_by` int(11) NOT NULL,
  `org_id` int(11) NOT NULL,
  `status` enum('0','1') NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `department`
--

INSERT INTO `department` (`dept_id`, `departmentName`, `description`, `departmentStatus`, `type`, `create_date_time`, `created_by`, `modified_by`, `org_id`, `status`) VALUES
(1, 'Cardiology', 'Interventional Cardiologist ', 'In', 'Outside Patient', '2023-11-10 20:32:55', 2, 2, 1, '1');

-- --------------------------------------------------------

--
-- Table structure for table `doctors`
--

CREATE TABLE `doctors` (
  `doc_id` int(11) NOT NULL,
  `doc_registration_number` varchar(255) NOT NULL,
  `doctor_name` varchar(225) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `phone_number` varchar(15) NOT NULL,
  `email` varchar(100) NOT NULL,
  `doctor_specialization` varchar(225) NOT NULL,
  `departments` varchar(255) NOT NULL,
  `doctor_services` varchar(225) NOT NULL,
  `doctor_fee` int(11) NOT NULL,
  `org_id` int(11) NOT NULL,
  `status` enum('0','1') NOT NULL DEFAULT '1',
  `created_by` int(11) NOT NULL,
  `modified_by` int(11) NOT NULL,
  `c_d_t` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors`
--

INSERT INTO `doctors` (`doc_id`, `doc_registration_number`, `doctor_name`, `gender`, `phone_number`, `email`, `doctor_specialization`, `departments`, `doctor_services`, `doctor_fee`, `org_id`, `status`, `created_by`, `modified_by`, `c_d_t`) VALUES
(1, 'D202311110001', 'Ashwin Kumar Panda ', 'Male', '8897355655', 'ashwin.blossom@gmail.com', '14', '1', '12', 500, 1, '1', 2, 2, '2023-11-11 03:35:29');

-- --------------------------------------------------------

--
-- Table structure for table `doctors_time_slot`
--

CREATE TABLE `doctors_time_slot` (
  `doctors_time_id` int(11) NOT NULL,
  `doctorName_registrationNumber` varchar(255) NOT NULL,
  `available_date` date NOT NULL,
  `doctortime_type` varchar(255) NOT NULL,
  `selectedDays` varchar(30) NOT NULL,
  `modify_by` varchar(255) NOT NULL,
  `created_by` varchar(255) NOT NULL,
  `org_id` int(11) NOT NULL,
  `c_d_t` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` enum('0','1') NOT NULL DEFAULT '1',
  `multi_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors_time_slot`
--

INSERT INTO `doctors_time_slot` (`doctors_time_id`, `doctorName_registrationNumber`, `available_date`, `doctortime_type`, `selectedDays`, `modify_by`, `created_by`, `org_id`, `c_d_t`, `status`, `multi_id`) VALUES
(1, '1', '2023-11-11', 'Daily', '', '2', '2', 1, '2025-01-11 10:20:40', '0', 0),
(2, '1', '2023-11-21', 'Daily', '', '2', '2', 1, '2025-01-11 10:21:35', '0', 0),
(3, '1', '2025-01-11', 'Range', '6', '2', '2', 1, '2025-01-11 22:47:18', '1', 1),
(4, '1', '2025-01-13', 'Range', '1', '2', '2', 1, '2025-01-11 10:22:08', '0', 1),
(5, '1', '2025-01-14', 'Range', '2', '2', '2', 1, '2025-01-11 22:47:18', '1', 1),
(6, '1', '2025-01-15', 'Range', '3', '2', '2', 1, '2025-01-11 22:47:18', '1', 1),
(7, '1', '2025-01-17', 'Range', '5', '2', '2', 1, '2025-01-11 22:47:18', '1', 1),
(8, '1', '2025-01-18', 'Range', '6', '2', '2', 1, '2025-01-11 22:47:18', '1', 1),
(9, '1', '2025-01-20', 'Range', '1', '2', '2', 1, '2025-01-11 22:47:18', '1', 1),
(10, '1', '2025-01-21', 'Range', '2', '2', '2', 1, '2025-01-11 22:47:18', '1', 1),
(11, '1', '2025-01-22', 'Range', '3', '2', '2', 1, '2025-01-11 22:47:18', '1', 1),
(12, '1', '2025-01-24', 'Range', '5', '2', '2', 1, '2025-01-11 22:47:18', '1', 1),
(13, '1', '2025-01-25', 'Range', '6', '2', '2', 1, '2025-01-11 22:47:18', '1', 1),
(14, '1', '2025-01-27', 'Range', '1', '2', '2', 1, '2025-01-11 22:47:18', '1', 1),
(15, '1', '2025-01-28', 'Range', '2', '2', '2', 1, '2025-01-11 22:47:18', '1', 1),
(16, '1', '2025-01-29', 'Range', '3', '2', '2', 1, '2025-01-11 22:47:18', '1', 1),
(17, '1', '2025-01-31', 'Range', '5', '2', '2', 1, '2025-01-11 22:47:18', '1', 1),
(18, '1', '2025-02-01', 'Daily', '', '2', '2', 1, '2025-02-01 06:26:42', '1', 0),
(19, '1', '2025-02-15', 'Daily', '', '2', '2', 1, '2025-02-15 05:29:29', '1', 0),
(20, '1', '2025-02-22', 'Daily', '', '2', '2', 1, '2025-02-22 04:54:05', '1', 0);

-- --------------------------------------------------------

--
-- Table structure for table `doctors_time_slot2`
--

CREATE TABLE `doctors_time_slot2` (
  `doctor_another_Time_Slot_id` int(11) NOT NULL,
  `doctors_time_id` int(11) NOT NULL,
  `starting_Time` varchar(100) NOT NULL,
  `ending_Time` varchar(100) NOT NULL,
  `created_by` int(11) NOT NULL,
  `modify_by` int(11) NOT NULL,
  `status` enum('1','0','') NOT NULL DEFAULT '1',
  `create_date_time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `org_id` int(11) NOT NULL,
  `multi_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `doctors_time_slot2`
--

INSERT INTO `doctors_time_slot2` (`doctor_another_Time_Slot_id`, `doctors_time_id`, `starting_Time`, `ending_Time`, `created_by`, `modify_by`, `status`, `create_date_time`, `org_id`, `multi_id`) VALUES
(1, 1, '17:00', '17:20', 2, 2, '0', '2025-01-11 10:20:40', 1, 0),
(2, 2, '20:35', '20:50', 2, 2, '0', '2025-01-11 10:21:35', 1, 0),
(3, 3, '18:30', '21:00', 2, 2, '1', '2025-01-11 10:17:18', 1, 1),
(4, 4, '18:30', '21:00', 2, 2, '0', '2025-01-11 10:22:08', 1, 1),
(5, 5, '18:30', '21:00', 2, 2, '1', '2025-01-11 10:17:18', 1, 1),
(6, 6, '18:30', '21:00', 2, 2, '1', '2025-01-11 10:17:18', 1, 1),
(7, 7, '18:30', '21:00', 2, 2, '1', '2025-01-11 10:17:18', 1, 1),
(8, 8, '18:30', '21:00', 2, 2, '1', '2025-01-11 10:17:18', 1, 1),
(9, 9, '18:30', '21:00', 2, 2, '1', '2025-01-11 10:17:18', 1, 1),
(10, 10, '18:30', '21:00', 2, 2, '1', '2025-01-11 10:17:18', 1, 1),
(11, 11, '18:30', '21:00', 2, 2, '1', '2025-01-11 10:17:18', 1, 1),
(12, 12, '18:30', '21:00', 2, 2, '1', '2025-01-11 10:17:18', 1, 1),
(13, 13, '18:30', '21:00', 2, 2, '1', '2025-01-11 10:17:18', 1, 1),
(14, 14, '18:30', '21:00', 2, 2, '1', '2025-01-11 10:17:18', 1, 1),
(15, 15, '18:30', '21:00', 2, 2, '1', '2025-01-11 10:17:18', 1, 1),
(16, 16, '18:30', '21:00', 2, 2, '1', '2025-01-11 10:17:18', 1, 1),
(17, 17, '18:30', '21:00', 2, 2, '1', '2025-01-11 10:17:18', 1, 1),
(18, 18, '18:00', '20:00', 2, 2, '1', '2025-02-01 06:26:42', 1, 0),
(19, 19, '11:00', '23:00', 2, 2, '1', '2025-02-15 05:29:29', 1, 0),
(20, 20, '10:30', '13:00', 2, 2, '1', '2025-02-22 04:54:05', 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `dosage`
--

CREATE TABLE `dosage` (
  `dosage_id` int(11) NOT NULL,
  `dosages` varchar(50) NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1',
  `create_by` int(11) NOT NULL,
  `modify_by` int(11) NOT NULL,
  `create_date_time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `org_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dosage`
--

INSERT INTO `dosage` (`dosage_id`, `dosages`, `status`, `create_by`, `modify_by`, `create_date_time`, `org_id`) VALUES
(1, '1-0-0', '1', 0, 0, '2023-09-09 05:13:02', 0),
(2, '0-1-0', '1', 0, 0, '2023-09-09 05:13:13', 0),
(3, '0-0-1', '1', 0, 0, '2023-09-09 05:13:21', 0),
(4, '1-1-0', '1', 0, 0, '2023-09-09 05:13:28', 0),
(5, '1-0-1', '1', 0, 0, '2023-09-09 05:13:34', 0),
(6, '0-1-1', '1', 0, 0, '2023-09-09 05:13:43', 0),
(7, '1-1-1', '1', 0, 0, '2023-09-09 05:14:09', 0);

-- --------------------------------------------------------

--
-- Table structure for table `dosageandtime`
--

CREATE TABLE `dosageandtime` (
  `doseandtime_id` int(11) NOT NULL,
  `dose_id` varchar(50) NOT NULL,
  `intake_time_id` varchar(50) NOT NULL,
  `dose_schedule` varchar(255) NOT NULL,
  `org_id` int(11) NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1',
  `created_date_time` datetime DEFAULT current_timestamp(),
  `created_by` varchar(50) NOT NULL,
  `modified_date_time` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `modified_by` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dosageandtime`
--

INSERT INTO `dosageandtime` (`doseandtime_id`, `dose_id`, `intake_time_id`, `dose_schedule`, `org_id`, `status`, `created_date_time`, `created_by`, `modified_date_time`, `modified_by`) VALUES
(1, '6', '15', '1 - 1 - 0 | Before Breakfast - Before Lunch | 6:00 AM;7:00 AM - 12:30 PM', 1, '1', '2025-02-03 10:58:46', '2', '2025-02-03 11:18:33', '2'),
(2, '6', '17', '1 - 1 - 0 | After Breakfast - Before Lunch | 9:00 AM - 12:30 PM', 1, '1', '2025-02-03 11:17:42', '2', '2025-02-03 11:17:42', '2'),
(3, '4', '10', '1 - 0 - 0 | After Breakfast | 9:00 AM', 1, '0', '2025-02-03 11:27:32', '2', '2025-02-03 11:42:09', '2'),
(4, '3', '7', '0 - 1 - 1 | After Lunch - Before Dinner | 2:00 PM - 7:00 PM', 1, '1', '2025-02-03 11:31:04', '2', '2025-02-08 09:53:26', '2'),
(5, '5', '12', '1 - 0 - 1 | Before Breakfast - After Dinner | 6:00 AM;7:00 AM - 9:00 PM', 1, '1', '2025-02-08 09:53:09', '2', '2025-02-08 09:53:09', '2'),
(6, '1', '1', '0 - 0 - 1 | Before Dinner | 7:00 PM', 1, '1', '2025-02-08 10:37:27', '2', '2025-02-08 10:37:27', '2'),
(7, '1', '2', '0 - 0 - 1 | After Dinner | 9:00 PM', 1, '1', '2025-02-08 10:37:37', '2', '2025-02-08 10:37:37', '2'),
(8, '2', '3', '0 - 1 - 0 | Before Lunch | 12:30 PM', 1, '1', '2025-02-08 10:38:46', '2', '2025-02-08 10:38:46', '2'),
(9, '2', '4', '0 - 1 - 0 | After Lunch | 2:00 PM', 1, '1', '2025-02-08 10:38:54', '2', '2025-02-08 10:38:54', '2'),
(10, '4', '9', '1 - 0 - 0 | Before Breakfast | 6:00 AM;7:00 AM', 1, '1', '2025-02-08 10:39:05', '2', '2025-02-08 10:39:05', '2'),
(11, '5', '11', '1 - 0 - 1 | Before Breakfast - Before Dinner | 6:00 AM;7:00 AM - 7:00 PM', 1, '1', '2025-02-08 10:54:09', '2', '2025-02-08 10:54:09', '2'),
(12, '5', '13', '1 - 0 - 1 | After Breakfast - Before Dinner | 9:00 AM - 7:00 PM', 1, '1', '2025-02-08 10:54:51', '2', '2025-02-08 10:54:51', '2'),
(13, '5', '14', '1 - 0 - 1 | After Breakfast - After Dinner | 9:00 AM - 9:00 PM', 1, '1', '2025-02-08 10:55:07', '2', '2025-02-08 10:55:07', '2'),
(14, '4', '10', '1 - 0 - 0 | After Breakfast | 9:00 AM', 1, '1', '2025-02-08 11:00:12', '2', '2025-02-08 11:00:12', '2'),
(15, '6', '16', '1 - 1 - 0 | Before Breakfast - After Lunch | 6:00 AM;7:00 AM - 2:00 PM', 1, '1', '2025-02-08 11:06:38', '2', '2025-02-08 11:06:38', '2'),
(16, '6', '18', '1 - 1 - 0 | After Breakfast - After Lunch | 9:00 AM - 2:00 PM', 1, '1', '2025-02-08 11:07:08', '2', '2025-02-08 11:07:08', '2'),
(17, '3', '5', '0 - 1 - 1 | Before Lunch - Before Dinner | 12:30 PM - 7:00 PM', 1, '1', '2025-02-08 11:07:21', '2', '2025-02-08 11:07:21', '2'),
(18, '3', '6', '0 - 1 - 1 | Before Lunch - After Dinner | 12:30 PM - 9:00 PM', 1, '1', '2025-02-08 11:07:30', '2', '2025-02-08 11:07:30', '2'),
(19, '3', '8', '0 - 1 - 1 | After Lunch - After Dinner | 2:00 PM - 9:00 PM', 1, '1', '2025-02-08 11:07:51', '2', '2025-02-08 11:07:51', '2'),
(20, '7', '19', '1 - 1 - 1 | Before Breakfast - Before Lunch - Before Dinner | 6:00 AM;7:00 AM - 12:30 PM - 7:00 PM', 1, '1', '2025-02-08 11:08:42', '2', '2025-02-08 11:08:42', '2'),
(21, '7', '20', '1 - 1 - 1 | Before Breakfast - Before Lunch - After Dinner | 6:00 AM;7:00 AM - 12:30 PM - 9:00 PM', 1, '1', '2025-02-08 11:08:51', '2', '2025-02-08 11:08:51', '2'),
(22, '7', '21', '1 - 1 - 1 | Before Breakfast - After Lunch - Before Dinner | 6:00 AM;7:00 AM - 2:00 PM - 7:00 PM', 1, '1', '2025-02-08 11:09:00', '2', '2025-02-08 11:09:00', '2'),
(23, '7', '22', '1 - 1 - 1 | Before Breakfast - After Lunch - After Dinner | 6:00 AM;7:00 AM - 2:00 PM - 9:00 PM', 1, '1', '2025-02-08 11:09:13', '2', '2025-02-08 11:09:13', '2'),
(24, '7', '23', '1 - 1 - 1 | After Breakfast - Before Lunch - Before Dinner | 9:00 AM - 12:30 PM - 7:00 PM', 1, '1', '2025-02-08 11:09:22', '2', '2025-02-08 11:09:22', '2'),
(25, '7', '24', '1 - 1 - 1 | After Breakfast - Before Lunch - After Dinner | 9:00 AM - 12:30 PM - 9:00 PM', 1, '1', '2025-02-08 11:09:31', '2', '2025-02-08 11:09:31', '2'),
(26, '7', '25', '1 - 1 - 1 | After Breakfast - After Lunch - Before Dinner | 9:00 AM - 2:00 PM - 7:00 PM', 1, '1', '2025-02-08 11:09:40', '2', '2025-02-08 11:09:40', '2'),
(27, '7', '26', '1 - 1 - 1 | After Breakfast - After Lunch - After Dinner | 9:00 AM - 2:00 PM - 9:00 PM', 1, '1', '2025-02-08 11:09:48', '2', '2025-02-08 11:09:48', '2');

-- --------------------------------------------------------

--
-- Table structure for table `dose`
--

CREATE TABLE `dose` (
  `dose_id` int(11) NOT NULL,
  `morning` tinyint(4) NOT NULL,
  `afternoon` tinyint(4) NOT NULL,
  `evening` tinyint(4) NOT NULL,
  `Status` enum('1','0') DEFAULT '1',
  `created_date_time` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dose`
--

INSERT INTO `dose` (`dose_id`, `morning`, `afternoon`, `evening`, `Status`, `created_date_time`) VALUES
(1, 0, 0, 1, '1', NULL),
(2, 0, 1, 0, '1', NULL),
(3, 0, 1, 1, '1', NULL),
(4, 1, 0, 0, '1', NULL),
(5, 1, 0, 1, '1', NULL),
(6, 1, 1, 0, '1', NULL),
(7, 1, 1, 1, '1', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `frequency`
--

CREATE TABLE `frequency` (
  `freq_id` int(11) NOT NULL,
  `freq_name` varchar(100) NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1',
  `create_by` int(11) NOT NULL,
  `create_date_time` datetime NOT NULL,
  `org_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `frequency`
--

INSERT INTO `frequency` (`freq_id`, `freq_name`, `status`, `create_by`, `create_date_time`, `org_id`) VALUES
(1, 'Once Daily', '1', 0, '2023-09-09 07:15:16', 0),
(2, 'Twice Daily', '1', 0, '2023-09-09 07:15:16', 0),
(3, 'Thrice Daily', '1', 0, '2023-09-09 07:15:16', 0);

-- --------------------------------------------------------

--
-- Table structure for table `intake_time`
--

CREATE TABLE `intake_time` (
  `intake_time_id` int(11) NOT NULL,
  `dose_id` int(11) NOT NULL,
  `morning` varchar(20) NOT NULL DEFAULT '',
  `morning_time` varchar(50) NOT NULL DEFAULT '',
  `afternoon` varchar(20) NOT NULL DEFAULT '',
  `afternoon_time` varchar(50) NOT NULL DEFAULT '',
  `evening` varchar(20) NOT NULL DEFAULT '',
  `evening_time` varchar(50) NOT NULL DEFAULT '',
  `status` enum('1','0') NOT NULL DEFAULT '1',
  `created_date_time` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `intake_time`
--

INSERT INTO `intake_time` (`intake_time_id`, `dose_id`, `morning`, `morning_time`, `afternoon`, `afternoon_time`, `evening`, `evening_time`, `status`, `created_date_time`) VALUES
(1, 1, '', '', '', '', 'Before Dinner', '7:00 PM', '1', '2025-02-01 16:41:05'),
(2, 1, '', '', '', '', 'After Dinner', '9:00 PM', '1', '2025-02-01 16:41:05'),
(3, 2, '', '', 'Before Lunch', '12:30 PM', '', '', '1', '2025-02-01 16:41:05'),
(4, 2, '', '', 'After Lunch', '2:00 PM', '', '', '1', '2025-02-01 16:41:05'),
(5, 3, '', '', 'Before Lunch', '12:30 PM', 'Before Dinner', '7:00 PM', '1', '2025-02-01 16:41:05'),
(6, 3, '', '', 'Before Lunch', '12:30 PM', 'After Dinner', '9:00 PM', '1', '2025-02-01 16:41:05'),
(7, 3, '', '', 'After Lunch', '2:00 PM', 'Before Dinner', '7:00 PM', '1', '2025-02-01 16:41:05'),
(8, 3, '', '', 'After Lunch', '2:00 PM', 'After Dinner', '9:00 PM', '1', '2025-02-01 16:41:05'),
(9, 4, 'Before Breakfast', '6:00 AM;7:00 AM', '', '', '', '', '1', '2025-02-01 16:41:05'),
(10, 4, 'After Breakfast', '9:00 AM', '', '', '', '', '1', '2025-02-01 16:41:05'),
(11, 5, 'Before Breakfast', '6:00 AM;7:00 AM', '', '', 'Before Dinner', '7:00 PM', '1', '2025-02-01 16:41:05'),
(12, 5, 'Before Breakfast', '6:00 AM;7:00 AM', '', '', 'After Dinner', '9:00 PM', '1', '2025-02-01 16:41:05'),
(13, 5, 'After Breakfast', '9:00 AM', '', '', 'Before Dinner', '7:00 PM', '1', '2025-02-01 16:41:05'),
(14, 5, 'After Breakfast', '9:00 AM', '', '', 'After Dinner', '9:00 PM', '1', '2025-02-01 16:41:05'),
(15, 6, 'Before Breakfast', '6:00 AM;7:00 AM', 'Before Lunch', '12:30 PM', '', '', '1', '2025-02-01 16:41:05'),
(16, 6, 'Before Breakfast', '6:00 AM;7:00 AM', 'After Lunch', '2:00 PM', '', '', '1', '2025-02-01 16:41:05'),
(17, 6, 'After Breakfast', '9:00 AM', 'Before Lunch', '12:30 PM', '', '', '1', '2025-02-01 16:41:05'),
(18, 6, 'After Breakfast', '9:00 AM', 'After Lunch', '2:00 PM', '', '', '1', '2025-02-01 16:41:05'),
(19, 7, 'Before Breakfast', '6:00 AM;7:00 AM', 'Before Lunch', '12:30 PM', 'Before Dinner', '7:00 PM', '1', '2025-02-01 16:41:05'),
(20, 7, 'Before Breakfast', '6:00 AM;7:00 AM', 'Before Lunch', '12:30 PM', 'After Dinner', '9:00 PM', '1', '2025-02-01 16:41:05'),
(21, 7, 'Before Breakfast', '6:00 AM;7:00 AM', 'After Lunch', '2:00 PM', 'Before Dinner', '7:00 PM', '1', '2025-02-01 16:41:05'),
(22, 7, 'Before Breakfast', '6:00 AM;7:00 AM', 'After Lunch', '2:00 PM', 'After Dinner', '9:00 PM', '1', '2025-02-01 16:41:05'),
(23, 7, 'After Breakfast', '9:00 AM', 'Before Lunch', '12:30 PM', 'Before Dinner', '7:00 PM', '1', '2025-02-01 16:41:05'),
(24, 7, 'After Breakfast', '9:00 AM', 'Before Lunch', '12:30 PM', 'After Dinner', '9:00 PM', '1', '2025-02-01 16:41:05'),
(25, 7, 'After Breakfast', '9:00 AM', 'After Lunch', '2:00 PM', 'Before Dinner', '7:00 PM', '1', '2025-02-01 16:41:05'),
(26, 7, 'After Breakfast', '9:00 AM', 'After Lunch', '2:00 PM', 'After Dinner', '9:00 PM', '1', '2025-02-01 16:41:05');

-- --------------------------------------------------------

--
-- Table structure for table `in_take_period`
--

CREATE TABLE `in_take_period` (
  `intake_id` int(11) NOT NULL,
  `intake_name` varchar(100) NOT NULL,
  `status` enum('0','1') NOT NULL DEFAULT '1',
  `created_by` int(11) NOT NULL,
  `create_date_time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `org_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `in_take_period`
--

INSERT INTO `in_take_period` (`intake_id`, `intake_name`, `status`, `created_by`, `create_date_time`, `org_id`) VALUES
(1, 'After Breakfast', '1', 1, '2023-09-09 05:19:15', 1),
(2, 'After Lunch', '1', 1, '2023-09-09 05:19:52', 1),
(3, 'After Dinner', '1', 1, '2023-09-09 05:20:01', 1),
(4, 'Before Breakfast', '1', 1, '2023-09-09 05:20:24', 1),
(5, 'Before Lunch', '1', 1, '2023-09-09 05:20:33', 1),
(6, 'Before Dinner', '1', 1, '2023-09-09 05:20:43', 1);

-- --------------------------------------------------------

--
-- Table structure for table `madicine_type`
--

CREATE TABLE `madicine_type` (
  `type_id` int(11) NOT NULL,
  `type_name` varchar(255) NOT NULL,
  `c_d_t` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` enum('0','1') NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `madicine_type`
--

INSERT INTO `madicine_type` (`type_id`, `type_name`, `c_d_t`, `status`) VALUES
(1, 'Tab', '2023-09-02 10:08:42', '1'),
(2, 'Drug', '2023-09-02 10:08:53', '1'),
(3, 'Syp', '2023-09-02 10:09:30', '1'),
(4, 'Cap', '2023-09-02 10:09:30', '1'),
(5, 'Inj', '2023-09-02 10:09:30', '1');

-- --------------------------------------------------------

--
-- Table structure for table `medicines`
--

CREATE TABLE `medicines` (
  `medicine_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL,
  `medicine_type` varchar(225) NOT NULL,
  `medicine_name` varchar(225) NOT NULL,
  `scientific_name` varchar(225) NOT NULL,
  `dosage` varchar(11) NOT NULL,
  `gst` varchar(225) NOT NULL,
  `price` int(11) NOT NULL,
  `notes` varchar(225) NOT NULL,
  `status` enum('0','1') NOT NULL DEFAULT '1',
  `created_by` int(11) NOT NULL,
  `modifeid_by` int(11) NOT NULL,
  `c_d_t` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medicines`
--

INSERT INTO `medicines` (`medicine_id`, `org_id`, `medicine_type`, `medicine_name`, `scientific_name`, `dosage`, `gst`, `price`, `notes`, `status`, `created_by`, `modifeid_by`, `c_d_t`) VALUES
(1, 1, '1', 'APIGAT', 'APIXABAN', '0', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:50:20'),
(2, 1, '3', 'ASCORIL +', 'TERBUTALINE + BROMHEXINE', '0', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:50:13'),
(3, 1, '1', 'AUGMENTIN', 'AMOXICILLIN + CLAVULANATE', '0', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:49:55'),
(4, 1, '4', 'BARIVIT', 'MULTIVITAMIN', '0', '0', 0, 'APIXAN', '1', 2, 2, '2023-09-09 06:49:54'),
(5, 1, '1', 'DAPANORM TRIO', 'DAPAGLIFLOZIN + SITAGLIPTIN + METFORMIN', '0', '0', 0, 'APIABA', '1', 2, 2, '2023-09-09 06:49:51'),
(6, 1, '1', 'DAPARYL', 'DAPAGLIFLOZIN', '0', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:49:50'),
(7, 1, '1', 'DILNIP', 'CILINDIPINE', '0', '0', 0, 'APIXABANAPIXABANAPXABAN', '1', 2, 2, '2023-09-09 06:49:48'),
(8, 1, '1', 'ECOSPRIN', 'ASPIRIN', '0', '0', 0, 'APIABAN', '1', 2, 2, '2023-09-09 06:49:46'),
(9, 1, '1', 'ECOSPRIN AV', 'ASPIRIN + ATORVASTATIN', '0', '0', 0, 'APXABAN', '1', 2, 2, '2023-09-09 06:49:43'),
(10, 1, '1', 'EMBETA TM', 'METAPROLOL + TELMISARTAN', '0', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:49:41'),
(11, 1, '1', 'GABACOX - M', 'GABAPENTIN + METHYLCOBALAMIN', '0', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:49:40'),
(12, 1, '1', 'GLOBIRED', 'FERROUS ASCORBATE + FOLIC ACID', '0', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:49:39'),
(13, 1, '1', 'IVABRATCO', 'IVABRADINE', '0', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:46:50'),
(14, 1, '1', 'JBTOR', 'TORSEMIDE', '0', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:46:53'),
(15, 1, '1', 'JBTOR PLUS LS', 'TORSEMIDE + ALDACTONE', '0', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:46:55'),
(16, 1, '1', 'JBTOR PLUS', 'TORSEMIDE + ALDACTONE', '0', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:46:59'),
(17, 1, '1', 'KATZVIT', 'MULTIVITAMIN', '0', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:47:03'),
(18, 1, '1', 'LEVOFLOX', 'LEVOFLOXACIN', '0', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:47:05'),
(19, 1, '1', 'LIPITAS', 'ROSUVASTATIN', '0', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:47:08'),
(20, 1, '4', 'METHYLCOX', 'METHYLCOBALAMIN', '0', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:47:11'),
(21, 1, '1', 'METPURE XL', 'METAPROLOL', '0', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:47:14'),
(22, 1, '1', 'MONIT GTN', 'NITROGLYCERIN', '0', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:47:17'),
(23, 1, '1', 'MONTAIR LC', 'MONTELUKAST + LEVOCETRIZINE', '0', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:47:21'),
(24, 1, '1', 'PROLOMET AM', 'METAPROLOL + AMLODIPINE', '0', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:47:23'),
(25, 1, '1', 'PROLOMET AM', 'METAPROLOL + AMLODIPINE', '0', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:47:26'),
(26, 1, '1', 'PROLOMET - T', 'METAPROLOL + TELMISARTAN', '0', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:47:29'),
(27, 1, '1', 'ROSLAREN - AC', 'ROSUVASTATIN + CLOPIDOGREL + ASPIRIN', '0', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:47:33'),
(28, 1, '1', 'ROSLAREN - F', 'ROSUVASTATIN + FENOFIBRATE', '0', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:47:37'),
(29, 1, '1', 'ROSULIFE - CV', 'ROSUVASTATIN + CLOPIDOGREL', '0', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:47:40'),
(30, 1, '1', 'SACUVAL', 'SACUBITRIL + VALSARTAN', '0', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:47:43'),
(31, 1, '1', 'SUNNY CAL D3', 'CHOLECALCIFEROL', '0', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:47:46'),
(32, 1, '1', 'TELMA', 'TELMISARTAN', '0', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:47:49'),
(33, 1, '1', 'TELMA - H', 'TELMISARTAN', '0', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:47:51'),
(34, 1, '1', 'TELMA - ACT', 'TELMISARTAN + AMLODIPINE + CHLORTHALIDONE', '0', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:47:55'),
(35, 1, '1', 'TICAVIC', 'TICAGRELOR', '0', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:47:58'),
(36, 1, '1', 'VILDARAY - M', 'VILDAGLIPTIN + METFORMIN', '0', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:48:00'),
(37, 1, '1', 'ZORYL - M1', 'GLIMIPERIDE + METFORMIN', '0', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:48:03'),
(38, 1, '1', 'TAB. ZORYL - MV1', 'GLIMIPERIDE + METFORMIN + VOGLIBOSE', '0', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:48:06'),
(39, 1, '1', 'ZORYL - M2', 'GLIMIPERIDE + METFORMIN', '0', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:48:09'),
(40, 1, '1', 'ZORYL - MV2', 'GLIMIPERIDE + METFORMIN + VOGLIBOSE', '0', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:48:12'),
(41, 1, '1', 'TELZOX AM', 'TELMISARTAN + AMLODIPINE', '0', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:48:14'),
(42, 1, '1', 'AMLONG 5', 'AMLODIPINE', '0', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:48:18'),
(43, 1, '1', 'BYLENTA', 'TELMISARTAN', '0', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:48:24'),
(44, 1, '1', 'CLOPILET - A', 'CLOPIDOGREL + ASPIRIN', '2.5MG', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:51:46'),
(47, 1, '1', 'ABOTT', 'THYROXINE', '150MG', '', 0, 'FOR THYROID ', '1', 1, 1, '2023-10-09 11:08:40'),
(48, 1, '1', 'ABOTT', 'ACETOMINE', '5MG', '', 0, '', '0', 1, 1, '2023-10-09 11:09:07'),
(49, 2, '1', 'Dolo650', 'Antibiotic', '2.5MG', '', 0, '', '1', 2, 2, '2023-10-16 13:03:11'),
(50, 1, '1', 'Dolo650', 'Antibiotic', '5MG', '', 0, '', '0', 2, 2, '2023-10-17 13:20:46'),
(51, 1, '1', '111', '66', '2.5MG', '', 0, '', '0', 2, 2, '2023-10-17 13:20:39'),
(52, 1, '2', '111', '67', '5MG', '', 0, '', '0', 2, 2, '2023-10-17 13:20:32'),
(53, 1, '1', 'ZORYL - M2', 'GLIMIPERIDE', '2.5MG', '', 0, '', '0', 2, 2, '2023-10-18 06:22:31'),
(54, 1, '2', 'CLOPILET - A', 'CLOPIDOGREL', '2.5MG', '', 0, '', '0', 2, 2, '2023-10-18 06:22:39'),
(55, 1, '1', 'ZORYL - M2', 'GLIMIPERIDE', '5MG', '', 0, '', '0', 2, 2, '2023-10-18 06:24:02'),
(56, 1, '1', 'ZORYL - M2', 'CLOPIDOGREL', '625MG', '', 0, '', '0', 2, 2, '2023-10-18 09:35:39'),
(57, 1, '1', 'Dolo650', 'Paracetamol', '10MG', '', 0, '', '0', 2, 2, '2023-10-18 09:35:35'),
(58, 1, '1', 'agythro mycin', 'Sor throat', '5MG', '', 0, '', '0', 2, 2, '2023-10-18 09:35:31'),
(59, 1, '2', 'CLOPILET - A', 'GLIMIPERIDE', '2.5MG', '', 0, '', '0', 2, 2, '2023-10-18 09:54:08'),
(60, 1, '2', 'CLOPILET - A', 'TELMISARTA', '5MG', '', 0, '', '0', 2, 2, '2023-10-18 09:54:03'),
(61, 2, '1', 'ABOTT', 'THYROXINE', '150MG', '', 0, '', '1', 1, 1, '2023-10-18 11:17:11'),
(62, 2, '2', 'DR REDDY', 'DICLOCIT', '10MG', '', 0, '', '1', 1, 1, '2023-10-18 11:17:11'),
(63, 1, '1', 'CLOPILET - A', 'CLOPIDOGR', '2.5MG', '', 0, '', '1', 2, 2, '2023-10-19 09:09:01'),
(64, 1, '1', 'CLOPILET - A', 'CLOPIDOGREL', '2.5MG', '', 0, '', '1', 1, 1, '2023-10-20 06:22:28'),
(65, 1, '1', 'CLOPILET - A', 'CLOPIDOGREL', '2.5MG', '', 0, '', '1', 1, 1, '2023-10-20 06:23:21'),
(66, 1, '1', 'CLOPILET - A', 'CLOPIDOGREL + ASPIRIN', '2.5MG', '', 0, '', '1', 1, 1, '2023-10-20 06:24:11'),
(67, 1, '1', 'CLOPILET - A', 'CLOPIDOGREL + ASPIRIN', '2.5MG', '', 0, '', '1', 1, 1, '2023-10-20 06:24:11'),
(68, 4, '1', 'CLOPILET - A', 'CLOPIDOGREL + ASPIRIN', '2.5MG', '', 0, '', '1', 6, 6, '2023-10-20 10:30:52'),
(69, 4, '1', 'CLOPILET - B', 'CLOPIDOGREL', '2.5MG', '', 0, '', '1', 6, 6, '2023-10-20 10:31:56');

-- --------------------------------------------------------

--
-- Table structure for table `menus`
--

CREATE TABLE `menus` (
  `menu_id` int(11) NOT NULL,
  `menu_name` varchar(50) NOT NULL,
  `menu_type` enum('p','s') NOT NULL,
  `menu_order` int(11) NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1',
  `menu_web_url` varchar(100) DEFAULT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `create_date_time` datetime NOT NULL,
  `web_class_name` varchar(50) DEFAULT NULL,
  `web_icon` varchar(100) NOT NULL,
  `created_by` int(11) NOT NULL,
  `modified_by` int(11) NOT NULL,
  `modified_date_time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `org_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `menus`
--

INSERT INTO `menus` (`menu_id`, `menu_name`, `menu_type`, `menu_order`, `status`, `menu_web_url`, `parent_id`, `create_date_time`, `web_class_name`, `web_icon`, `created_by`, `modified_by`, `modified_date_time`, `org_id`) VALUES
(1, 'Dashboard', 'p', 1, '1', 'dashboard.php', 0, '2023-02-18 10:35:24', '', 'home', 1, 1, '2023-10-28 09:50:53', 0),
(2, 'Master', 'p', 4, '1', '', 0, '2023-02-18 10:35:31', 'menu-toggle has-dropdown', 'grid', 1, 1, '2023-07-18 06:54:19', 0),
(3, 'Change Password', 's', 1, '1', 'change_passowrd.php', 50, '2023-02-18 10:35:31', '', '', 1, 1, '2023-06-26 03:50:56', 0),
(4, 'Menus', 's', 2, '1', 'menus.php', 50, '2023-02-18 10:35:31', '', '', 1, 1, '2023-06-26 03:50:46', 0),
(5, 'Roles', 's', 3, '0', 'roles.php', 2, '2023-02-18 10:35:31', NULL, '', 1, 0, '2023-05-22 06:44:40', 0),
(6, 'TestMenu', 'p', 3, '0', 'test1.php', 0, '2023-02-18 07:59:18', '', '', 1, 1, '2023-05-22 06:44:34', 0),
(7, 'TestMenu', 's', 4, '0', 'teesting.php', 2, '2023-02-18 15:59:41', '', '', 0, 0, '2023-05-22 06:44:28', 0),
(8, 'Patients', 'p', 6, '0', '', 0, '2023-04-26 18:54:18', 'menu-toggle has-dropdown', 'users', 1, 1, '2023-05-22 06:44:21', 0),
(9, 'Projects', 'p', 3, '0', '', 0, '2023-04-27 15:47:38', '', '', 1, 1, '2023-05-22 06:44:15', 0),
(10, 'Services', 'p', 13, '0', 'services.php', 0, '2023-04-27 16:20:27', 'menu-toggle has-dropdown', '', 2, 1, '2023-05-22 06:44:08', 0),
(11, 'Anesthesiology', 's', 1, '0', 'anesthesiology.php', 10, '2023-04-27 18:40:06', '', '', 1, 1, '2023-04-28 05:28:04', 0),
(12, 'Cardiology', 's', 5, '0', 'cardiology.php', 10, '2023-04-27 18:40:36', '', '', 1, 1, '2023-05-01 10:21:07', 0),
(13, 'Dermatology', 's', 3, '0', 'dermatology.php', 10, '2023-04-27 18:40:55', '', '', 1, 1, '2023-05-01 10:20:37', 0),
(14, 'Gynecology', 's', 4, '0', 'gynecology.php', 10, '2023-04-27 18:41:40', '', '', 1, 1, '2023-05-01 10:20:48', 0),
(15, 'Consultation', 's', 1, '0', 'consultation.php', 10, '2023-04-28 10:58:29', '', '', 1, 1, '2023-05-22 06:44:00', 0),
(16, 'Medicine', 's', 2, '0', 'medicine.php', 10, '2023-04-28 12:11:39', '', '', 1, 1, '2023-05-22 06:43:51', 0),
(17, 'Laboratory', 'p', 16, '0', '', 0, '2023-05-01 15:52:10', 'menu-toggle has-dropdown', '', 1, 1, '2023-05-22 06:43:42', 0),
(18, 'Add Tests', 's', 1, '0', 'Laboratory.php', 17, '2023-05-01 15:52:51', '', '', 1, 1, '2023-05-22 06:43:35', 0),
(19, 'O P Department', 'p', 2, '0', 'opd.php', 0, '2023-05-01 16:47:00', '', '', 1, 1, '2023-05-22 06:43:26', 0),
(20, 'Doctors', 'p', 4, '0', '', 0, '2023-05-01 16:47:42', 'menu-toggle has-dropdown', '', 1, 1, '2023-05-22 06:43:19', 0),
(21, 'Invoice', 'p', 17, '0', '', 0, '2023-05-01 16:51:40', 'menu-toggle has-dropdown', '', 1, 1, '2023-05-22 06:43:12', 0),
(22, 'Create Invoice', 's', 1, '0', 'invoice.php', 21, '2023-05-01 16:52:24', '', '', 1, 1, '2023-05-22 06:43:05', 0),
(23, 'Choose A Report', 'p', 2, '0', 'chooseReport.php', 0, '2023-05-08 16:28:40', '', '', 1, 1, '2023-06-26 03:53:35', 0),
(24, 'Prescription_emr', 'p', 7, '0', 'prescription_emr.php', 0, '2023-05-09 12:00:11', '', '', 1, 1, '2023-05-09 06:46:38', 0),
(25, 'Appointment', 'p', 7, '0', '', 0, '2023-05-09 12:06:10', 'menu-toggle has-dropdown', '', 1, 1, '2023-05-22 06:42:53', 0),
(26, 'Booking Appointments', 's', 1, '0', 'Appointment_booking.php', 25, '2023-05-09 12:07:08', '', '', 1, 1, '2023-05-22 06:42:46', 0),
(27, 'Approved Appointments', 's', 2, '0', 'ApprovadStastus.php', 25, '2023-05-09 12:08:03', '', '', 1, 1, '2023-05-22 06:42:38', 0),
(28, 'Add Doctor', 's', 1, '0', 'doctor.php', 20, '2023-05-09 12:09:39', '', '', 1, 1, '2023-05-22 06:42:30', 0),
(29, 'Doctors Calendar', 's', 2, '0', 'calendarview.php', 20, '2023-05-09 12:10:57', '', '', 1, 1, '2023-05-22 06:42:24', 0),
(30, 'Prescription', 's', 3, '0', 'prescription_emr.php', 20, '2023-05-09 12:11:44', '', '', 1, 1, '2023-05-22 06:42:16', 0),
(31, 'Prescription Report', 's', 5, '0', 'prescription_report.php', 20, '2023-05-09 12:12:14', '', '', 1, 1, '2023-05-22 06:42:08', 0),
(32, 'Prescription W / A', 's', 4, '0', 'prescription.php', 20, '2023-05-09 12:13:06', '', '', 1, 1, '2023-05-22 06:42:01', 0),
(33, 'Add Patient', 's', 1, '0', 'patients.php', 8, '2023-05-09 12:16:08', '', '', 1, 1, '2023-05-22 06:41:53', 0),
(34, 'Physician', 'p', 5, '0', 'physician.php', 0, '2023-05-09 12:21:12', '', '', 1, 1, '2023-05-22 06:41:45', 0),
(35, 'organisation report', 'p', 19, '0', 'org_reports.php', 0, '2023-05-09 12:33:33', '', '', 1, 1, '2023-05-22 06:41:37', 0),
(36, 'Custom Report', 'p', 18, '0', 'custom.php', 0, '2023-05-09 12:54:07', '', '', 1, 1, '2023-05-22 06:41:28', 0),
(37, 'Profile', 's', 2, '0', 'profile.php', 20, '2023-05-11 16:00:45', '', '', 1, 1, '2023-05-11 10:51:44', 0),
(38, 'profile', 'p', 1, '0', 'profile.php', 0, '2023-05-11 18:12:19', '', '', 1, 1, '2023-05-15 08:46:22', 0),
(39, 'Department', 's', 2, '1', 'department.php', 2, '2023-05-13 12:30:33', 'menu-toggle has-dropdown', '', 1, 1, '2023-06-26 04:28:07', 0),
(40, 'Pending Appointments', 's', 3, '0', 'Pendingappointment.php', 25, '2023-05-18 15:02:04', '', '', 1, 1, '2023-05-22 06:41:16', 0),
(41, 'Old Appointments', 's', 4, '0', 'Appointmentcompeleted.php', 25, '2023-05-18 15:05:30', '', '', 1, 1, '2023-05-22 06:41:10', 0),
(42, 'Organization', 's', 1, '1', 'organization.php', 71, '2023-05-22 12:06:18', 'menu-toggle has-dropdown', '', 1, 1, '2023-07-11 09:58:33', 0),
(43, 'mohan', 's', 1, '0', '', 0, '2023-05-24 12:04:19', 'menu-toggle has-dropdown', '', 1, 1, '2023-05-31 11:37:27', 0),
(44, 'Medicines', 's', 4, '1', 'medicines.php', 67, '2023-05-25 18:12:16', '', '', 1, 1, '2023-07-11 06:57:48', 0),
(45, 'Doctors', 's', 4, '1', 'doctor.php', 2, '2023-05-25 18:19:32', '', '', 1, 1, '2023-07-11 07:28:51', 0),
(46, 'Prescription', 's', 2, '1', 'prescription.php', 69, '2023-05-25 18:22:22', '', '', 1, 1, '2023-07-11 06:59:05', 0),
(47, 'Help & Support', 'p', 21, '0', 'help.php', 0, '2023-05-25 18:23:01', '', 'info', 1, 1, '2023-10-28 14:10:30', 0),
(48, 'Add Services', 's', 1, '1', 'services.php', 67, '2023-05-25 18:23:51', '', '', 1, 1, '2023-07-11 07:30:09', 0),
(49, 'RX Groups', 's', 5, '1', 'rxgroup.php', 67, '2023-05-25 18:26:17', '', '', 1, 1, '2023-07-11 07:29:57', 0),
(50, 'Access Control', 'p', 3, '1', '', 0, '2023-05-26 09:47:50', 'menu-toggle has-dropdown', 'command', 1, 2, '2023-07-21 12:15:09', 0),
(51, 'Roles', 's', 1, '0', 'role.php', 50, '2023-05-26 09:49:36', '', '', 1, 1, '2023-05-26 05:26:56', 0),
(52, 'Users Registration', 's', 4, '1', 'registration.php', 50, '2023-05-26 09:50:36', '', '', 1, 1, '2023-06-26 03:50:00', 0),
(53, 'Taxes', 's', 5, '1', 'taxes.php', 2, '2023-05-26 09:59:10', '', '', 1, 1, '2023-07-11 07:28:18', 0),
(54, 'Roles', 's', 3, '1', 'roles.php', 50, '2023-05-26 10:58:58', '', '', 1, 1, '2023-06-26 03:49:52', 0),
(55, 'Appointment', 's', 1, '1', 'AppointmentOnline.php', 66, '2023-05-30 13:04:55', '', '', 1, 1, '2023-07-11 06:56:25', 0),
(56, 'Specialization', 's', 3, '1', 'Specialization.php', 2, '2023-05-30 15:57:28', '', '', 1, 1, '2023-06-26 04:28:30', 0),
(57, 'Time Slots', 'p', 3, '0', 'timeSlot.php', 0, '2023-06-02 14:56:19', '', '', 1, 1, '2023-06-26 03:51:16', 0),
(58, 'Doctors Time Slots', 's', 1, '1', 'doctorstimeslot.php', 69, '2023-06-02 16:31:26', '', '', 1, 1, '2023-07-11 06:58:50', 0),
(59, 'Test Groups', 's', 3, '1', 'testGroup.php', 67, '2023-06-08 09:40:53', '', '', 1, 1, '2023-07-11 07:29:37', 0),
(60, 'Basic Tests', 's', 1, '0', 'testGroup.php', 0, '2023-06-08 10:24:44', '', '', 1, 1, '2023-06-08 11:31:17', 0),
(61, 'Choose A Report', 's', 2, '1', 'chooseReport.php', 68, '2023-06-26 09:24:31', '', '', 1, 1, '2023-07-11 06:54:03', 0),
(62, 'Laboratory', 'p', 2, '0', 'patients.php', 0, '2023-06-26 09:24:45', '', '', 1, 1, '2023-06-26 03:55:32', 0),
(63, 'Add Tests', 's', 2, '1', 'test.php', 67, '2023-06-26 10:00:04', '', '', 1, 1, '2023-07-11 07:29:20', 0),
(64, 'Patient Reports', 's', 1, '0', 'PatientReport.php', 68, '2023-07-03 18:23:26', '', '', 1, 1, '2023-07-19 09:06:15', 0),
(65, 'Test Billing', 's', 2, '1', 'bill.php', 66, '2023-07-11 11:38:49', '', '', 1, 1, '2023-07-11 06:56:10', 0),
(66, 'Billing', 'p', 6, '1', '', 0, '2023-07-11 12:21:52', 'menu-toggle has-dropdown', 'clipboard', 1, 1, '2023-07-11 14:17:10', 0),
(67, 'Services', 'p', 5, '1', '', 0, '2023-07-11 12:22:15', 'menu-toggle has-dropdown', 'plus-square', 1, 1, '2023-07-11 14:15:41', 0),
(68, 'Reports', 'p', 8, '1', '', 0, '2023-07-11 12:22:34', 'menu-toggle has-dropdown', '', 1, 1, '2023-07-11 14:23:40', 0),
(69, 'Doctor Menu', 'p', 7, '1', '', 0, '2023-07-11 12:23:04', 'menu-toggle has-dropdown', '', 1, 1, '2023-07-11 09:57:52', 0),
(70, 'All Patients', 's', 6, '1', 'AllPatients.php', 68, '2023-07-11 15:08:53', '', '', 1, 1, '2023-07-15 08:34:25', 0),
(71, 'Administrator', 'p', 2, '1', '', 0, '2023-07-11 15:22:57', 'menu-toggle has-dropdown', 'monitor', 1, 1, '2023-07-12 11:06:58', 0),
(72, 'Visitors Doctor', 's', 3, '1', 'visitors_doctor.php', 69, '2023-07-11 15:30:53', '', '', 1, 1, '2023-07-11 10:00:53', 0),
(73, 'Visitors Doctor Display', 's', 4, '1', 'visitors_doctor_display.php', 69, '2023-07-11 15:31:49', '', '', 1, 1, '2023-07-11 10:01:49', 0),
(74, 'Dashboard-1', 's', 1, '0', 'dashboard.php', 1, '2023-07-18 17:25:25', '', '', 1, 1, '2023-10-28 09:50:09', 0),
(75, 'Dashboard-2', 's', 2, '0', 'dashbord2.php', 1, '2023-07-18 17:26:57', '', '', 1, 1, '2023-10-28 09:38:39', 0),
(76, 'Test Reports', 's', 3, '0', 'TestReport.php', 68, '2023-08-03 11:14:21', '', '', 1, 1, '2023-08-03 07:32:32', 0),
(77, 'Test Reports', 's', 5, '1', 'TestReport.php', 68, '2023-08-03 15:15:24', '', '', 1, 1, '2023-08-03 09:45:24', 0),
(78, 'TEST', 'p', 1, '0', '', 0, '2023-10-05 17:56:14', '', '', 6, 6, '2023-10-05 12:28:36', 0),
(79, 'Feedback Report', 's', 3, '1', 'feedbackrepport.php', 68, '2023-10-14 14:39:36', 'menu-toggle has-dropdown', '', 1, 1, '2023-10-14 09:22:50', 0),
(80, 'Settings', 'p', 8, '1', '', 0, '2023-10-26 18:53:49', 'menu-toggle has-dropdown', '', 1, 1, '2023-10-26 13:23:49', 0),
(81, 'Print Sizes', 's', 1, '1', 'billsizes.php', 80, '2023-10-26 18:55:54', '', '', 1, 1, '2023-10-26 13:25:54', 0),
(82, 'Dosage and Time', 's', 6, '1', 'dosageandtime.php', 67, '2025-02-01 10:20:37', NULL, '', 0, 0, '2025-02-01 09:24:43', 0);

-- --------------------------------------------------------

--
-- Table structure for table `meta`
--

CREATE TABLE `meta` (
  `meta_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `property` varchar(100) DEFAULT NULL,
  `content` longtext NOT NULL,
  `menu_id` int(11) DEFAULT NULL,
  `tag_id` int(11) NOT NULL,
  `course_id` int(11) DEFAULT NULL,
  `status` enum('1','0') NOT NULL,
  `create_date_time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `org_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `meta`
--

INSERT INTO `meta` (`meta_id`, `name`, `property`, `content`, `menu_id`, `tag_id`, `course_id`, `status`, `create_date_time`, `org_id`) VALUES
(1, NULL, NULL, 'Home', 1, 1, NULL, '1', '2022-09-05 15:05:35', 0),
(2, 'description', NULL, 'Test Desc', 1, 2, NULL, '1', '2022-09-05 15:06:19', 0),
(3, 'keywords', NULL, 'Home', 1, 6, NULL, '1', '2022-09-05 15:06:19', 0),
(4, 'author', NULL, 'Polman', 1, 7, NULL, '1', '2022-09-05 15:06:19', 0);

-- --------------------------------------------------------

--
-- Table structure for table `multi_doctortimeslots`
--

CREATE TABLE `multi_doctortimeslots` (
  `multi_id` int(11) NOT NULL,
  `doctorName_registrationNumber` int(11) NOT NULL,
  `from_date` date NOT NULL,
  `to_date` date NOT NULL,
  `selectedDays` varchar(255) NOT NULL,
  `created_by` int(11) NOT NULL,
  `modify_by` int(11) NOT NULL,
  `status` enum('0','1') NOT NULL DEFAULT '1',
  `create_date_time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `org_id` int(11) NOT NULL,
  `doctors_time_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `multi_doctortimeslots`
--

INSERT INTO `multi_doctortimeslots` (`multi_id`, `doctorName_registrationNumber`, `from_date`, `to_date`, `selectedDays`, `created_by`, `modify_by`, `status`, `create_date_time`, `org_id`, `doctors_time_id`) VALUES
(1, 1, '2025-01-11', '2025-01-31', '1,2,3,5,6', 2, 2, '0', '2025-01-11 10:20:40', 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `multi_doctortimeslots2`
--

CREATE TABLE `multi_doctortimeslots2` (
  `multi_time_id` int(11) NOT NULL,
  `multi_id` int(11) NOT NULL,
  `start_time` varchar(255) NOT NULL,
  `end_time` varchar(255) NOT NULL,
  `created_by` int(11) NOT NULL,
  `modify_by` int(11) NOT NULL,
  `status` enum('0','1') NOT NULL DEFAULT '1',
  `create_date_time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `org_id` int(11) NOT NULL,
  `doctors_time_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `multi_doctortimeslots2`
--

INSERT INTO `multi_doctortimeslots2` (`multi_time_id`, `multi_id`, `start_time`, `end_time`, `created_by`, `modify_by`, `status`, `create_date_time`, `org_id`, `doctors_time_id`) VALUES
(1, 1, '18:30', '21:00', 2, 2, '1', '2025-01-11 22:47:18', 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `organization`
--

CREATE TABLE `organization` (
  `org_id` int(11) NOT NULL,
  `organization_name` varchar(255) NOT NULL,
  `contact` varchar(15) NOT NULL,
  `email` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `gstNumber` varchar(20) NOT NULL,
  `tanNumber` varchar(13) NOT NULL,
  `longitude` double NOT NULL,
  `latitude` double NOT NULL,
  `address` varchar(255) NOT NULL,
  `logo` varchar(255) NOT NULL,
  `status` enum('1','0','2') NOT NULL DEFAULT '1',
  `created_date_time` datetime NOT NULL,
  `created_by` int(11) NOT NULL,
  `modified_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `organization`
--

INSERT INTO `organization` (`org_id`, `organization_name`, `contact`, `email`, `description`, `gstNumber`, `tanNumber`, `longitude`, `latitude`, `address`, `logo`, `status`, `created_date_time`, `created_by`, `modified_by`) VALUES
(1, 'Dr Pandas Heart Care', '8897355655', 'pandas@gmail.com', 'A single stop for complete heart care under a specialist, who has a skillset of cardiologist and a soul of physician. All your queries, problems and issues are dealt with utmost care, giving you the time you deserve.', '0', '0', 83.3041052, 17.7324576, 'Chambers 1 & 5, Sr Krishna Multispecialty Clinic, opposite Task Force Office, near A S Raja Circle, Sector 10, MVP Colony, Visakhapatnam, Andhra Pradesh 530017', '', '1', '2023-10-16 19:13:52', 1, 1),
(2, 'SV HEALTH CARE', '6302669660', 'sv@gmail.com', 'A dedicated service provider to the poor and needy who are in need of medical  help', 'SV12345678874563', 'SV12345677', 48.3, 47.3, 'GOPALAPATNAM\nVISAKHAPATNAM', '', '1', '2023-10-18 14:25:59', 1, 1),
(3, 'Dr Jayas EXULT Aesthetic Clinic', '7095678678', 'drjayaderma@gmail.com', 'Exult Clinics were established in 2015, by Dr. M Srinivas Rao MS, M Ch -Plastic & Cosmetic Surgery, and Dr. Jayalakshmi MBBS DDVL- Dermatologist. In addition to M Ch, Dr. Srinivas has attained Diploma in AAAM (American Academy of Aesthetic Medicine) Cours', '37AAHCD4602R1Z8', 'VPND02136B', 83.3176291400227, 17.7239855337674, 'Dr Jaya’s Exult Aesthetic Clinic\n10-2-B2 Siri Puram Opp Dutt Island building lane besides Eleven Restaurant, ', '', '1', '2023-10-20 12:42:48', 1, 1),
(4, 'userTest', '9553440369', 'hemanth13146@gmail.com', 'VulcanTechs develops and deploys B2B solutions to various customers/clients. We have a wide ranging clientele covering Schools, Hospitals, Pathology laboratories, Colleges, SMEs, Industries etc. We specialise in delivering customised solutions with quick ', '123456789123456w', 'JZCPK4491j', 17.73512, 83.3227729, 'simhachalam', '', '1', '2023-10-20 14:48:47', 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `pagessize`
--

CREATE TABLE `pagessize` (
  `size_id` int(11) NOT NULL,
  `size_name` varchar(225) NOT NULL,
  `w_size` varchar(225) NOT NULL,
  `h_size` varchar(225) NOT NULL,
  `status` enum('0','1') NOT NULL DEFAULT '1',
  `create_date_time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pagessize`
--

INSERT INTO `pagessize` (`size_id`, `size_name`, `w_size`, `h_size`, `status`, `create_date_time`) VALUES
(2, 'Letter', '215.9mm', '279.4mm', '1', '2023-10-21 11:28:25'),
(3, 'Tabloid', '279.4mm', '431.8mm', '1', '2023-10-21 11:29:04'),
(4, 'Legal', '216mm', '356mm', '1', '2023-10-21 11:27:57'),
(5, 'Statement', '139.7mm', '215.9mm', '1', '2023-10-21 11:30:34'),
(6, 'Executive', '6in', '9in', '1', '2023-10-21 11:30:54'),
(7, 'A0', '841mm', '1189mm', '1', '2023-10-21 11:25:46'),
(8, 'A1', '594mm', '841mm', '1', '2023-10-21 11:27:17'),
(9, 'A2', '420mm', '594mm', '1', '2023-10-21 11:27:29'),
(10, 'A3', '297mm', '420mm', '1', '2023-10-21 11:27:43'),
(11, 'A4', '210mm', '297mm', '1', '2023-10-21 11:25:28'),
(12, 'A5', '148mm', '210mm', '1', '2023-10-21 11:29:21'),
(13, 'B4(JIS)', '257mm', '364mm', '1', '2023-10-21 11:31:33'),
(14, 'B5(JIS)', '182mm', '257mm', '1', '2023-10-21 11:31:53');

-- --------------------------------------------------------

--
-- Table structure for table `payment_method`
--

CREATE TABLE `payment_method` (
  `payment_method_id` int(11) NOT NULL,
  `payment_method` varchar(30) NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1',
  `created_date_time` datetime NOT NULL,
  `org_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payment_method`
--

INSERT INTO `payment_method` (`payment_method_id`, `payment_method`, `status`, `created_date_time`, `org_id`) VALUES
(1, 'Cash', '1', '2023-09-06 14:35:00', 1),
(2, 'Card', '1', '2023-09-06 14:35:00', 1),
(3, 'UPI', '1', '2023-09-06 14:35:00', 1),
(4, 'Net Banking', '1', '2023-09-06 14:35:00', 1);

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
  `test_id` varchar(255) NOT NULL,
  `images` varchar(255) NOT NULL,
  `Additional_Note` varchar(255) DEFAULT NULL,
  `patient_vitals` varchar(255) DEFAULT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1',
  `create_date_time` datetime NOT NULL DEFAULT current_timestamp(),
  `create_by` int(11) NOT NULL,
  `modify_by` int(11) NOT NULL,
  `org_id` int(11) NOT NULL,
  `create_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prescripition`
--

INSERT INTO `prescripition` (`prescription_id`, `patient_name`, `appoint_register_id`, `patient_uid`, `age`, `gender`, `rx_id`, `test_group_id`, `test_id`, `images`, `Additional_Note`, `patient_vitals`, `status`, `create_date_time`, `create_by`, `modify_by`, `org_id`, `create_date`) VALUES
(1, 'Durga Lakshmi', 'A202502150001', 'PAT0001', '22', 'Male', 4, 10, '63,66,68,53,67', '', '', '', '1', '2025-02-15 18:02:20', 2, 2, 1, '2025-02-15 12:32:20'),
(2, 'Durga Lakshmi', 'A202502220001', 'PAT0002', '22', 'Female', 4, 10, '63,66,68,53,67', '', '', '', '1', '2025-02-22 10:26:18', 2, 2, 1, '2025-02-22 04:56:18'),
(3, 'Durga Lakshmi', 'A202502220001', 'PAT0002', '22', 'Female', 4, 10, '63,66,68,53,67', '', '', '', '1', '2025-02-22 10:34:12', 2, 2, 1, '2025-02-22 05:04:12'),
(4, 'Durga Lakshmi', 'A202502220001', 'PAT0002', '22', 'Female', 4, 10, '63,66,68,53,67', '', '', '', '1', '2025-02-22 10:35:23', 2, 2, 1, '2025-02-22 05:05:23'),
(5, 'Durga Lakshmi', 'A202502220001', 'PAT0002', '22', 'Female', 4, 10, '63,66,68,53,67', '', '', '', '1', '2025-02-22 10:39:03', 2, 2, 1, '2025-02-22 05:09:03'),
(6, 'Durga Lakshmi', 'A202502220001', 'PAT0002', '22', 'Female', 4, 10, '63,66,68,53,67', '', '', '', '1', '2025-02-22 10:43:38', 2, 2, 1, '2025-02-22 05:13:38'),
(7, 'Durga Lakshmi', 'A202502220001', 'PAT0002', '22', 'Female', 4, 10, '63,66,68,53,67', '', '', '', '1', '2025-02-22 10:48:43', 2, 2, 1, '2025-02-22 05:18:43'),
(8, 'Durga Lakshmi', 'A202502220001', 'PAT0002', '22', 'Female', 4, 10, '63,66,68,53,67', '', '', '', '1', '2025-02-22 10:50:16', 2, 2, 1, '2025-02-22 05:20:16'),
(9, 'Durga Lakshmi', 'A202502220001', 'PAT0002', '22', 'Female', 4, 10, '63,66,68,53,67', '', '', '', '1', '2025-02-22 10:59:49', 2, 2, 1, '2025-02-22 05:29:49'),
(10, 'Durga Lakshmi', 'A202502220001', 'PAT0002', '22', 'Female', 4, 10, '63,66,68,53,67', '', '', '', '1', '2025-02-22 11:00:41', 2, 2, 1, '2025-02-22 05:30:41'),
(11, 'Durga Lakshmi', 'A202502220001', 'PAT0002', '22', 'Female', 4, 10, '63,66,68,53,67', '', '', '', '1', '2025-02-22 11:01:25', 2, 2, 1, '2025-02-22 05:31:25'),
(12, 'Durga Lakshmi', 'A202502220001', 'PAT0002', '22', 'Female', 4, 10, '63,66,68,53,67', '', '', '', '1', '2025-02-22 11:01:40', 2, 2, 1, '2025-02-22 05:31:40'),
(13, 'Durga Lakshmi', 'A202502220001', 'PAT0002', '22', 'Female', 4, 10, '63,66,68,53,67', '', '', '', '1', '2025-02-22 11:04:13', 2, 2, 1, '2025-02-22 05:34:13'),
(14, 'Durga Lakshmi', 'A202502220001', 'PAT0002', '22', 'Female', 4, 10, '63,66,68,53,67', '', '', '', '1', '2025-02-22 11:05:48', 2, 2, 1, '2025-02-22 05:35:48'),
(15, 'Durga Lakshmi', 'A202502220001', 'PAT0002', '22', 'Female', 4, 10, '63,66,68,53,67', '', '', '', '1', '2025-02-22 11:07:17', 2, 2, 1, '2025-02-22 05:37:17'),
(16, 'Durga Lakshmi', 'A202502220001', 'PAT0002', '22', 'Female', 4, 10, '63,66,68,53,67', '', NULL, NULL, '1', '2025-02-22 11:22:30', 2, 2, 1, '2025-02-22 05:52:30'),
(17, 'Durga Lakshmi', 'A202502220001', 'PAT0002', '22', 'Female', 4, 10, 'Testing', '', 'Bp:100', '63,66,68,53,67', '1', '2025-02-22 11:38:45', 2, 2, 1, '2025-02-22 06:08:45'),
(18, 'Durga Lakshmi', 'A202502220001', 'PAT0002', '22', 'Female', 4, 10, '63,66,68,53,67', '', 'Testing', 'Bp:60', '1', '2025-02-22 11:50:28', 2, 2, 1, '2025-02-22 06:20:28');

-- --------------------------------------------------------

--
-- Table structure for table `prescription_medicines`
--

CREATE TABLE `prescription_medicines` (
  `pm_id` int(11) NOT NULL,
  `prescription_id` int(11) NOT NULL,
  `medicine_id` int(11) NOT NULL,
  `type_id` int(11) NOT NULL,
  `unit_id` int(11) NOT NULL,
  `dosage_id` int(11) NOT NULL,
  `intake_id` varchar(100) NOT NULL,
  `time_id` int(11) NOT NULL,
  `frequency_ids` varchar(100) NOT NULL,
  `test_id` int(11) NOT NULL,
  `duration` longtext NOT NULL,
  `quantity` varchar(100) NOT NULL,
  `note` varchar(255) NOT NULL,
  `Additional_Note` varchar(250) NOT NULL,
  `patient_vitals` varchar(250) NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1',
  `created_by` int(11) NOT NULL,
  `create_date_time` datetime NOT NULL,
  `modified_by` int(11) NOT NULL,
  `modified_date_time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `org_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `prescription_medicines`
--

INSERT INTO `prescription_medicines` (`pm_id`, `prescription_id`, `medicine_id`, `type_id`, `unit_id`, `dosage_id`, `intake_id`, `time_id`, `frequency_ids`, `test_id`, `duration`, `quantity`, `note`, `Additional_Note`, `patient_vitals`, `status`, `created_by`, `create_date_time`, `modified_by`, `modified_date_time`, `org_id`) VALUES
(1, 1, 2, 2, 2, 2, '', 0, '2', 0, '8', '20', 'Notes', 'Addinational Notes', 'BP', '1', 2, '2025-02-15 18:02:20', 2, '0000-00-00 00:00:00', 1),
(2, 2, 2, 2, 2, 2, '', 0, '2', 0, '8', '20', 'test', 'testing', 'Bp: 20', '1', 2, '2025-02-22 10:26:18', 2, '0000-00-00 00:00:00', 1),
(3, 3, 2, 2, 2, 2, '', 0, '2', 0, '8', '20', 'test', '', '', '1', 2, '2025-02-22 10:34:12', 2, '0000-00-00 00:00:00', 1),
(4, 4, 2, 2, 2, 2, '', 0, '2', 0, '8', '20', 'test', '', '', '1', 2, '2025-02-22 10:35:23', 2, '0000-00-00 00:00:00', 1),
(5, 5, 2, 2, 2, 2, '', 0, '2', 0, '8', '20', 'test', 'testing', 'Bp:120', '1', 2, '2025-02-22 10:39:03', 2, '0000-00-00 00:00:00', 1),
(6, 6, 2, 2, 2, 2, '', 0, '2', 0, '8', '20', 'test', 'testing', 'Bp:120', '1', 2, '2025-02-22 10:43:38', 2, '0000-00-00 00:00:00', 1),
(7, 7, 2, 2, 2, 2, '', 0, '2', 0, '8', '20', 'test', 'testing', 'Bp:120', '1', 2, '2025-02-22 10:48:43', 2, '0000-00-00 00:00:00', 1),
(8, 8, 2, 2, 2, 2, '', 0, '2', 0, '8', '20', 'Test', 'Testing', 'BP:120', '1', 2, '2025-02-22 10:50:16', 2, '0000-00-00 00:00:00', 1),
(9, 9, 2, 2, 2, 2, '', 0, '2', 0, '8', '20', 'Testttt', 'Testing', 'Sugar :0', '1', 2, '2025-02-22 10:59:49', 2, '0000-00-00 00:00:00', 1),
(10, 10, 2, 2, 2, 2, '', 0, '2', 0, '8', '20', 'Testttt', 'Testing', 'Sugar :0', '1', 2, '2025-02-22 11:00:41', 2, '0000-00-00 00:00:00', 1),
(11, 11, 2, 2, 2, 2, '', 0, '2', 0, '8', '20', 'c', 'sc', 'D', '1', 2, '2025-02-22 11:01:25', 2, '0000-00-00 00:00:00', 1),
(12, 12, 2, 2, 2, 2, '', 0, '2', 0, '8', '20', 'c', 'sc', 'D', '1', 2, '2025-02-22 11:01:40', 2, '0000-00-00 00:00:00', 1),
(13, 13, 2, 2, 2, 2, '', 0, '2', 0, '8', '20', 'gh', 'yjhb', 'd', '1', 2, '2025-02-22 11:04:13', 2, '0000-00-00 00:00:00', 1),
(14, 14, 2, 2, 2, 2, '', 0, '2', 0, '8', '20', 'huj', 'uhknj', 'fht', '1', 2, '2025-02-22 11:05:48', 2, '0000-00-00 00:00:00', 1),
(15, 15, 2, 2, 2, 2, '', 0, '2', 0, '8', '20', 'huj', 'uhknj', 'fht', '1', 2, '2025-02-22 11:07:17', 2, '0000-00-00 00:00:00', 1),
(16, 1, 1, 1, 1, 1, '', 0, 'test', 0, '7 days', '10', 'Sample Note', 'Extra info', 'Vitals data', '1', 1, '2025-02-22 11:17:48', 1, '2025-02-22 05:47:48', 1),
(17, 1, 1, 1, 1, 1, '', 0, 'test', 0, '7 days', '10', 'Sample Note', 'Extra info', 'Vitals data', '1', 1, '2025-02-22 11:19:41', 1, '2025-02-22 05:49:41', 1),
(18, 1, 1, 1, 1, 1, '', 0, 'test', 0, '7 days', '10', 'Sample Note', 'Extra info', 'Vitals data', '1', 1, '2025-02-22 11:21:16', 1, '2025-02-22 05:51:16', 1),
(19, 16, 2, 2, 2, 2, '', 0, '2', 0, '8', '20', 'd', 'dg', 'Sugar', '1', 2, '2025-02-22 11:22:30', 2, '0000-00-00 00:00:00', 1),
(20, 16, 2, 2, 2, 2, '', 0, '2', 0, '8', '20', 'd', 'dg', 'Sugar', '1', 2, '2025-02-22 11:22:30', 2, '2025-02-22 05:52:30', 1),
(21, 17, 2, 2, 2, 2, '', 0, '2', 0, '8', '20', 'test', 'Testing', 'Bp:100', '1', 2, '2025-02-22 11:38:45', 2, '0000-00-00 00:00:00', 1),
(22, 18, 2, 2, 2, 2, '', 0, '2', 0, '8', '20', 'Test', 'Testing', 'Bp:60', '1', 2, '2025-02-22 11:50:28', 2, '0000-00-00 00:00:00', 1);

-- --------------------------------------------------------

--
-- Table structure for table `prescription_test`
--

CREATE TABLE `prescription_test` (
  `pt_id` int(11) NOT NULL,
  `prescription_id` int(11) NOT NULL,
  `test_id` int(11) NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1',
  `created_by` int(11) NOT NULL,
  `created_date_time` datetime NOT NULL,
  `modified_by` int(11) NOT NULL,
  `modified_date_time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `org_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `role_id` int(11) NOT NULL,
  `role_name` varchar(100) NOT NULL,
  `created_by` int(11) NOT NULL,
  `created_date_time` datetime NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1',
  `modified_by` int(11) NOT NULL,
  `modified_date_time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `org_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`role_id`, `role_name`, `created_by`, `created_date_time`, `status`, `modified_by`, `modified_date_time`, `org_id`) VALUES
(1, 'Super Admin', 1, '2023-09-06 12:39:14', '1', 1, '2023-10-16 13:31:11', 0),
(2, 'Admin', 1, '2023-09-06 12:46:01', '1', 0, '2023-10-16 13:31:03', 1),
(3, 'USER', 1, '2023-10-18 14:29:58', '0', 1, '2023-10-28 13:48:16', 0),
(4, 'Usertest', 1, '2023-10-20 14:49:58', '0', 1, '2023-10-28 13:48:12', 0),
(5, 'user1', 6, '2023-10-20 15:29:00', '0', 6, '2023-10-28 13:48:08', 4),
(6, 'user', 2, '2023-10-28 19:54:36', '1', 2, '2023-10-28 14:24:36', 1);

-- --------------------------------------------------------

--
-- Table structure for table `role_menus`
--

CREATE TABLE `role_menus` (
  `role_menus_id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL,
  `created_by` int(11) NOT NULL,
  `created_date_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `org_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `role_menus`
--

INSERT INTO `role_menus` (`role_menus_id`, `role_id`, `menu_id`, `created_by`, `created_date_time`, `org_id`) VALUES
(342, 1, 1, 1, '2023-10-26 13:26:18', 0),
(343, 1, 74, 1, '2023-10-26 13:26:18', 0),
(344, 1, 75, 1, '2023-10-26 13:26:18', 0),
(345, 1, 71, 1, '2023-10-26 13:26:18', 0),
(346, 1, 42, 1, '2023-10-26 13:26:18', 0),
(347, 1, 50, 1, '2023-10-26 13:26:18', 0),
(348, 1, 3, 1, '2023-10-26 13:26:18', 0),
(349, 1, 4, 1, '2023-10-26 13:26:18', 0),
(350, 1, 54, 1, '2023-10-26 13:26:18', 0),
(351, 1, 52, 1, '2023-10-26 13:26:18', 0),
(352, 1, 2, 1, '2023-10-26 13:26:18', 0),
(353, 1, 39, 1, '2023-10-26 13:26:18', 0),
(354, 1, 56, 1, '2023-10-26 13:26:18', 0),
(355, 1, 45, 1, '2023-10-26 13:26:18', 0),
(356, 1, 53, 1, '2023-10-26 13:26:18', 0),
(357, 1, 67, 1, '2023-10-26 13:26:18', 0),
(358, 1, 48, 1, '2023-10-26 13:26:18', 0),
(359, 1, 63, 1, '2023-10-26 13:26:18', 0),
(360, 1, 59, 1, '2023-10-26 13:26:18', 0),
(361, 1, 44, 1, '2023-10-26 13:26:18', 0),
(362, 1, 49, 1, '2023-10-26 13:26:18', 0),
(363, 1, 66, 1, '2023-10-26 13:26:18', 0),
(364, 1, 55, 1, '2023-10-26 13:26:18', 0),
(365, 1, 65, 1, '2023-10-26 13:26:18', 0),
(366, 1, 69, 1, '2023-10-26 13:26:18', 0),
(367, 1, 58, 1, '2023-10-26 13:26:18', 0),
(368, 1, 46, 1, '2023-10-26 13:26:18', 0),
(369, 1, 72, 1, '2023-10-26 13:26:18', 0),
(370, 1, 73, 1, '2023-10-26 13:26:18', 0),
(371, 1, 68, 1, '2023-10-26 13:26:18', 0),
(372, 1, 61, 1, '2023-10-26 13:26:18', 0),
(373, 1, 79, 1, '2023-10-26 13:26:18', 0),
(374, 1, 77, 1, '2023-10-26 13:26:18', 0),
(375, 1, 70, 1, '2023-10-26 13:26:18', 0),
(376, 1, 80, 1, '2023-10-26 13:26:18', 0),
(377, 1, 81, 1, '2023-10-26 13:26:18', 0),
(378, 1, 47, 1, '2023-10-26 13:26:18', 0),
(379, 2, 1, 1, '2023-10-26 13:27:10', 0),
(380, 2, 74, 1, '2023-10-26 13:27:10', 0),
(381, 2, 50, 1, '2023-10-26 13:27:10', 0),
(382, 2, 54, 1, '2023-10-26 13:27:10', 0),
(383, 2, 52, 1, '2023-10-26 13:27:10', 0),
(384, 2, 2, 1, '2023-10-26 13:27:10', 0),
(385, 2, 39, 1, '2023-10-26 13:27:10', 0),
(386, 2, 56, 1, '2023-10-26 13:27:10', 0),
(387, 2, 45, 1, '2023-10-26 13:27:10', 0),
(388, 2, 53, 1, '2023-10-26 13:27:10', 0),
(389, 2, 67, 1, '2023-10-26 13:27:10', 0),
(390, 2, 48, 1, '2023-10-26 13:27:10', 0),
(391, 2, 63, 1, '2023-10-26 13:27:10', 0),
(392, 2, 59, 1, '2023-10-26 13:27:10', 0),
(393, 2, 44, 1, '2023-10-26 13:27:10', 0),
(394, 2, 49, 1, '2023-10-26 13:27:10', 0),
(395, 2, 66, 1, '2023-10-26 13:27:10', 0),
(396, 2, 55, 1, '2023-10-26 13:27:10', 0),
(397, 2, 65, 1, '2023-10-26 13:27:10', 0),
(398, 2, 69, 1, '2023-10-26 13:27:10', 0),
(399, 2, 58, 1, '2023-10-26 13:27:10', 0),
(400, 2, 46, 1, '2023-10-26 13:27:10', 0),
(401, 2, 72, 1, '2023-10-26 13:27:10', 0),
(402, 2, 73, 1, '2023-10-26 13:27:10', 0),
(403, 2, 68, 1, '2023-10-26 13:27:10', 0),
(404, 2, 79, 1, '2023-10-26 13:27:10', 0),
(405, 2, 77, 1, '2023-10-26 13:27:10', 0),
(406, 2, 70, 1, '2023-10-26 13:27:10', 0),
(407, 2, 80, 1, '2023-10-26 13:27:10', 0),
(408, 2, 81, 1, '2023-10-26 13:27:10', 0),
(409, 2, 47, 1, '2023-10-26 13:27:10', 0),
(410, 6, 1, 2, '2023-10-28 14:24:36', 1),
(411, 6, 66, 2, '2023-10-28 14:24:36', 1),
(412, 6, 55, 2, '2023-10-28 14:24:36', 1),
(413, 6, 65, 2, '2023-10-28 14:24:36', 1),
(414, 1, 82, 0, '2025-02-01 09:26:10', 0),
(415, 2, 82, 0, '2025-02-01 09:26:10', 0);

-- --------------------------------------------------------

--
-- Table structure for table `rx_groups`
--

CREATE TABLE `rx_groups` (
  `rx_id` int(11) NOT NULL,
  `rx_group_id` int(11) NOT NULL,
  `rx_group_name` varchar(100) NOT NULL,
  `medicine_name` varchar(225) NOT NULL,
  `medicine_type` varchar(225) NOT NULL,
  `dosage` longtext NOT NULL,
  `unit` varchar(100) NOT NULL,
  `timing` varchar(100) NOT NULL,
  `in_time_period` varchar(100) NOT NULL,
  `frequency` varchar(50) NOT NULL,
  `duration` varchar(50) NOT NULL,
  `quantity` varchar(100) NOT NULL,
  `notes` longtext NOT NULL,
  `status` enum('0','1') NOT NULL DEFAULT '1',
  `created_by` int(11) NOT NULL,
  `modify_by` int(11) NOT NULL,
  `org_id` int(11) NOT NULL,
  `create_date_time` datetime NOT NULL,
  `modify_date_time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rx_groups`
--

INSERT INTO `rx_groups` (`rx_id`, `rx_group_id`, `rx_group_name`, `medicine_name`, `medicine_type`, `dosage`, `unit`, `timing`, `in_time_period`, `frequency`, `duration`, `quantity`, `notes`, `status`, `created_by`, `modify_by`, `org_id`, `create_date_time`, `modify_date_time`) VALUES
(2, 4, 'test3', '2', '2', '2', '2', '', '', '2', '8', '20', 'kkjfhghenw', '1', 2, 2, 1, '2025-02-08 12:33:38', '2025-02-08 07:03:38');

-- --------------------------------------------------------

--
-- Table structure for table `rx_groups_names`
--

CREATE TABLE `rx_groups_names` (
  `rx_group_id` int(11) NOT NULL,
  `rx_group_name` varchar(50) NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1',
  `create_by` int(11) NOT NULL,
  `modify_by` int(11) NOT NULL,
  `create_date_time` datetime NOT NULL,
  `org_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rx_groups_names`
--

INSERT INTO `rx_groups_names` (`rx_group_id`, `rx_group_name`, `status`, `create_by`, `modify_by`, `create_date_time`, `org_id`) VALUES
(1, 'test', '1', 2, 2, '2025-02-08 11:58:57', 1),
(2, 'test1', '1', 2, 2, '2025-02-08 12:00:34', 1),
(3, 'test2', '1', 2, 2, '2025-02-08 12:11:40', 1),
(4, 'test3', '1', 2, 2, '2025-02-08 12:22:04', 1);

-- --------------------------------------------------------

--
-- Table structure for table `security`
--

CREATE TABLE `security` (
  `security_id` int(11) NOT NULL,
  `admin_name` varchar(30) NOT NULL,
  `email` varchar(30) NOT NULL,
  `contact` varchar(15) NOT NULL,
  `security_password` varchar(100) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `role_id` int(11) NOT NULL,
  `org_id` int(11) NOT NULL,
  `created_by` int(11) NOT NULL,
  `modified_by` int(11) NOT NULL,
  `status` enum('0','1') NOT NULL DEFAULT '1',
  `create_date_time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `security`
--

INSERT INTO `security` (`security_id`, `admin_name`, `email`, `contact`, `security_password`, `image_url`, `role_id`, `org_id`, `created_by`, `modified_by`, `status`, `create_date_time`) VALUES
(1, 'superadmin', 'superadmin@gmail.com', '9985460049', '827ccb0eea8a706c4c34a16891f84e7b', '', 1, 1, 0, 0, '1', '2025-02-22 06:37:07'),
(2, 'Dr.Ashwin Kumar Panda', 'pandas@gmail.com', '8897355655', '827ccb0eea8a706c4c34a16891f84e7b', ' - 2023.09.07 - 05.22.56pm.jpg', 2, 1, 1, 1, '1', '2023-10-20 04:49:35'),
(3, 'Dr Jayas', 'drjayaderma@gmail.com', '7095678678', '827ccb0eea8a706c4c34a16891f84e7b', ' - 2023.10.20 - 12.45.53pm.png', 2, 3, 1, 1, '1', '2023-11-03 16:28:09'),
(4, 'Usha Mylapalli', 'ushasravani9121@gmail.com', '7569974256', '1136800ee86f59bf852cf15a32eae2c5', '', 6, 1, 2, 2, '1', '2023-11-03 16:28:14');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `service_id` int(11) NOT NULL,
  `service_name` varchar(255) NOT NULL,
  `price` int(255) NOT NULL,
  `service_GST` varchar(255) NOT NULL,
  `org_id` int(11) NOT NULL,
  `status` enum('0','1','','') NOT NULL DEFAULT '1',
  `created_by` int(11) NOT NULL,
  `modified_by` int(11) NOT NULL,
  `c_d_t` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`service_id`, `service_name`, `price`, `service_GST`, `org_id`, `status`, `created_by`, `modified_by`, `c_d_t`) VALUES
(1, 'anesthesia', 500, '12', 1, '0', 2, 2, '2023-10-21 06:27:38'),
(2, 'radiology', 500, '12%', 1, '0', 2, 2, '2023-10-18 09:34:24'),
(3, 'radiolog', 500, '12%', 1, '0', 2, 2, '2023-10-18 06:16:28'),
(4, 'radiolog', 500, '55', 1, '0', 2, 2, '2023-10-18 09:34:43'),
(5, 'AMBULANCE', 500, '2', 2, '1', 1, 1, '2023-10-18 10:10:25'),
(6, 'Consultation', 500, '0', 2, '1', 1, 1, '2023-10-18 10:11:11'),
(7, 'anesthesia', 500, '12', 1, '0', 1, 1, '2023-10-28 13:55:20'),
(8, 'radiology', 500, '12', 4, '1', 6, 6, '2023-10-20 11:08:22'),
(9, 'ECG', 250, '0', 1, '1', 2, 2, '2023-11-11 03:17:07'),
(10, '2D ECHO', 1500, '0', 1, '1', 2, 2, '2023-11-11 03:16:53'),
(11, 'TMT', 1500, '0', 1, '1', 2, 2, '2023-11-11 03:17:30'),
(12, 'Consultation', 500, '0', 1, '1', 2, 2, '2023-11-11 03:17:50');

-- --------------------------------------------------------

--
-- Table structure for table `specialtis`
--

CREATE TABLE `specialtis` (
  `specialtis_id` int(11) NOT NULL,
  `specialtisname` varchar(255) NOT NULL,
  `status` enum('0','1','','') NOT NULL DEFAULT '1',
  `created_by` int(11) NOT NULL,
  `modified_by` int(11) NOT NULL,
  `org_id` int(11) NOT NULL,
  `create_date_time` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `specialtis`
--

INSERT INTO `specialtis` (`specialtis_id`, `specialtisname`, `status`, `created_by`, `modified_by`, `org_id`, `create_date_time`) VALUES
(1, 'osteopaths', '0', 2, 2, 1, '2023-10-17 07:29:06'),
(2, 'General surgeons', '0', 2, 2, 1, '2023-10-17 07:29:28'),
(3, 'Ophthalmology', '0', 2, 2, 1, '2023-10-17 13:10:33'),
(4, 'qdd', '0', 2, 2, 1, '2023-10-17 13:22:43'),
(5, 'CARDIOLOGIST', '1', 1, 1, 2, '2023-10-18 09:02:39'),
(6, 'GYNAECOLOGIST', '1', 1, 1, 2, '2023-10-18 09:02:46'),
(7, 'ENT SPECIALIST', '1', 1, 1, 2, '2023-10-18 09:02:56'),
(8, 'PATHOLOGIST', '1', 1, 1, 2, '2023-10-18 10:24:22'),
(9, 'osteopaths', '0', 1, 1, 1, '2023-10-20 06:00:26'),
(10, 'osteopaths', '0', 1, 1, 1, '2023-10-20 06:01:13'),
(11, 'osteopaths', '0', 1, 1, 1, '2023-10-20 07:32:15'),
(12, 'osteopaths', '1', 6, 1, 4, '2023-10-20 09:47:53'),
(13, 'osteopaths', '1', 1, 1, 4, '2023-10-20 14:00:14'),
(14, 'Cardiology', '1', 2, 2, 1, '2023-10-28 14:27:49');

-- --------------------------------------------------------

--
-- Table structure for table `support`
--

CREATE TABLE `support` (
  `support_id` int(11) NOT NULL,
  `feedback` varchar(255) NOT NULL,
  `status` enum('0','1') NOT NULL DEFAULT '1',
  `created_by` int(11) NOT NULL,
  `modified_by` int(11) NOT NULL,
  `create_date_time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `org_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `support`
--

INSERT INTO `support` (`support_id`, `feedback`, `status`, `created_by`, `modified_by`, `create_date_time`, `org_id`) VALUES
(1, '', '0', 2, 2, '2023-10-18 10:05:35', 1),
(2, '', '0', 2, 2, '2023-10-18 10:05:39', 1),
(3, '', '0', 2, 2, '2023-10-21 05:24:53', 1),
(4, '', '0', 2, 2, '2023-10-21 05:25:00', 1),
(5, '', '1', 2, 2, '2023-10-18 10:48:46', 1),
(6, '', '1', 2, 2, '2023-10-18 10:48:49', 1),
(7, '', '1', 2, 2, '2023-10-18 10:48:53', 1),
(8, 'kpk', '1', 2, 2, '2023-10-18 12:28:49', 1),
(9, '', '1', 2, 2, '2023-10-19 05:03:49', 1),
(10, '', '1', 2, 2, '2023-10-19 05:24:46', 1),
(11, '', '1', 1, 1, '2023-10-20 09:14:10', 0);

-- --------------------------------------------------------

--
-- Table structure for table `taxes`
--

CREATE TABLE `taxes` (
  `tax_id` int(11) NOT NULL,
  `cgstNumber` varchar(255) NOT NULL,
  `sgstNumber` varchar(255) NOT NULL,
  `percentage` varchar(25) NOT NULL,
  `org_id` int(11) NOT NULL,
  `status` enum('0','1') NOT NULL DEFAULT '1',
  `create_date_time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `created_by` int(11) NOT NULL,
  `modify_by` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `taxes`
--

INSERT INTO `taxes` (`tax_id`, `cgstNumber`, `sgstNumber`, `percentage`, `org_id`, `status`, `create_date_time`, `created_by`, `modify_by`) VALUES
(1, '10', '9.9', '19.90%', 1, '0', '2023-10-28 13:59:57', 2, 2),
(2, '10', '9.9', '19.90%', 1, '0', '2023-10-17 13:28:13', 2, 2),
(3, '10', '9.9', '19.90%', 1, '0', '2023-10-28 13:59:52', 2, 2),
(4, '5', '5', '10.00%', 2, '1', '2023-10-18 22:57:19', 1, 1),
(5, '7.8', '9.8', '17.60%', 2, '1', '2023-10-18 22:59:53', 1, 1),
(6, '7.8', '9.8', '17.60%', 2, '1', '2023-10-20 06:08:54', 1, 1),
(7, '54.1', '21.7', '75.80%', 4, '1', '2023-10-21 18:59:12', 6, 6);

-- --------------------------------------------------------

--
-- Table structure for table `tb_user`
--

CREATE TABLE `tb_user` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `image` varchar(60) NOT NULL,
  `deportment` varchar(255) NOT NULL,
  `specialization` varchar(255) NOT NULL,
  `clinicCenter` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `website` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(13) NOT NULL,
  `joined` varchar(30) NOT NULL,
  `clinicAddress` varchar(255) NOT NULL,
  `status` enum('0','1') NOT NULL DEFAULT '1',
  `org_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tb_user`
--

INSERT INTO `tb_user` (`id`, `name`, `image`, `deportment`, `specialization`, `clinicCenter`, `description`, `website`, `email`, `phone`, `joined`, `clinicAddress`, `status`, `org_id`) VALUES
(1, 'Dr.Kalavalapalli Mohan Sai', 'Dr.Kalavalapalli Mohan Sai - 2023.08.24 - 01.28.10pm.jpg', 'Cardiologist', 'heart surgeon', 'Hemanth Clinic Center', 'Cardiologists diagnose, assess and treat patients with defects and diseases of the heart and the blood vessels, which are known as the cardiovascular system.', 'www.hemanthclinic.com', 'www.mohansai143@gmail.com', '7981031675', '13-05-2023', 'D.No: 6-118/1, Priya Gardens, Simhachalam, Visakhapatnam-530028', '1', 0);

-- --------------------------------------------------------

--
-- Table structure for table `tests`
--

CREATE TABLE `tests` (
  `test_id` int(11) NOT NULL,
  `test_name` varchar(50) NOT NULL,
  `test_price` int(11) NOT NULL,
  `test_gst` varchar(255) NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1',
  `created_by` int(11) NOT NULL,
  `modified_by` int(11) NOT NULL,
  `create_date_time` datetime NOT NULL,
  `org_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tests`
--

INSERT INTO `tests` (`test_id`, `test_name`, `test_price`, `test_gst`, `status`, `created_by`, `modified_by`, `create_date_time`, `org_id`) VALUES
(1, 'Blood Group & Rh Type', 110, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(2, 'Blood Urea Nitrogen Serum', 140, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(3, 'Complete Blood Counts', 350, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(4, 'C-Reactive Protein Serum', 400, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(5, 'Creatinine Serum', 200, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(6, 'D-Dimer', 1500, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(7, 'Electrolytes Serum', 400, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(8, 'ESR 1 Hour', 120, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(9, 'Glucose Post Prandial - 2hrs Plasma', 80, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(10, 'Glucose-Fasting Plasma', 80, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(11, 'Glucose-Random Plasma', 80, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(12, 'Complete Haemogram', 600, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(13, 'HbA1c', 400, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(14, 'Hemoglobin', 120, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(15, 'High Sensitivity CRP', 800, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(16, 'Homocystiene Serum', 1500, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(17, 'Serum Iron Studies', 520, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(18, 'Lipid profile', 500, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(19, 'Liver Function Test', 680, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(20, 'Thyroid profile', 500, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(21, 'TSH (Ultrasensitive) Serum', 370, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(22, 'Urea Serum', 120, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(23, 'Uric Acid Serum', 200, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(24, 'Urine Routine Examination', 150, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(25, 'Vitamin B12 Serum', 1350, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(26, 'VITAMIN D 1 25- DIHYDROXY#', 4000, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(27, 'Vitamin D total - 25 hydroxy (Serum)', 1500, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(28, 'Ferritin Serum', 900, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(29, 'Thyroid profile - II (Free T3 and T4)', 650, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(30, 'ECG', 400, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(31, '2D ECHO', 1500, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(32, 'TREADMILL TEST', 1500, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(33, 'Activated Partial Thrombo- plastin Time', 600, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(34, 'Calcium Serum', 225, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(35, 'Culture Aerobic Blood', 1100, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(36, 'Culture Aerobic PUS', 1000, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(37, 'Culture Aerobic', 1000, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(38, 'Culture Aerobic Sputum', 1000, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(39, 'Culture Aerobic Throat swab', 1200, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(40, 'Culture Aerobic Urine', 750, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(41, 'Dengue IgG Serum', 900, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(42, 'Dengue IgM Serum', 900, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(43, 'Dengue NS1Ag Serum', 1100, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(44, 'Ferritin Serum', 900, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(45, 'Free T3 Serum', 400, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(46, 'Free T4 Serum', 400, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(47, 'Lipase Serum', 600, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(48, 'Malarial parasites by QBC', 200, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(49, 'Prostate Specific Antigen Serum', 1100, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(50, 'Rheumatoid Factor Serum', 600, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(51, 'Smear for Malarial parasites', 250, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(52, 'WIDAL Serum', 300, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(53, 'Anti Cardiolipin IgG Serum', 800, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(54, 'Anti Cardiolipin IgM Serum', 800, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(55, 'Anti Phospholipid IgG#', 840, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(56, 'Anti Phospholipid IgM#', 840, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(57, 'CARDIOLIPIN ANTIBODIES PANEL IgG IgA & IgM#', 4000, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(58, 'Fibrinogen level', 1100, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(59, 'PROTEIN C FUNCTIONAL #', 5000, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(60, 'PROTEIN S FUNCTIONAL #', 4000, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(61, 'LUPUS ANTICOAGULANT#', 1000, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(62, 'FACTOR V LEIDEN MUTATION', 3000, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(63, '24 hrs Urine Protein', 300, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(64, 'Adenosine Deaminase', 700, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(65, 'Amylase Serum', 530, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(66, 'Amylase Fluid', 530, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(67, 'ANA PROFILE (Auto antibody profile)', 4500, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(68, 'Angiotensin Converting Enzyme Serum#', 1100, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(69, 'Anti DS DNA by IFA', 1200, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(70, 'Anti HAV IgM Serum', 1190, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(71, 'Anti HBc IgM Serum', 1100, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(72, 'Anti HBc Total Serum', 1080, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(73, 'Anti HBe Serum', 1100, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(74, 'Anti HBs Serum', 1170, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(75, 'Anti HCV Serum', 1200, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(76, 'Anti Nuclear Antibody by ELISA Serum', 700, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(77, 'Anti Nuclear Antibody by IFA', 1000, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(78, 'ANTI THYROID ANTIBODIES PANEL', 2400, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(79, 'Anti-CCP Serum', 2000, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(80, 'ASO Titre Serum', 600, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(81, 'c-ANCA(PR3) Serum', 1250, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(82, 'CYTOLOGY (PAP SMEAR) (LBC)', 1200, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(83, 'Direct Coombs Test', 475, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(84, 'ELECTROLYTES RANDOM URINE', 500, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(85, 'Folic Acid Serum', 1500, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(86, 'GAD 65 Antibody', 6500, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(87, 'HBeAg', 1200, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(88, 'HCV Genotyping#', 6500, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(89, 'HISTOPATHOLOGY BIOPSY LARGE COMPLEX', 6500, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(90, 'HISTOPATHOLOGY BIOPSY MEDIUM SPECIMEN', 800, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(91, 'HISTOPATHOLOGY BIOPSY SMALL SPECIMEN', 800, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(92, 'HIV -1&2 WESTERN BLOT Serum', 3500, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(93, 'HIV PROVIRAL DNA QUALITATIVE#', 7000, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(94, 'HIV-1 RNA Detection by Real Time PCR', 7000, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(95, 'HLA - B27 Flowcytometry', 2500, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(96, 'HLA - B27 Flowcytometry', 2500, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(97, 'Immunoglobulin E Serum', 950, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(98, 'Indirect Coombs Test', 600, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(99, 'Insulin Fasting Serum', 900, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(100, 'Insulin-Random Serum', 1000, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(101, 'Leptospira IgG Serum#', 1400, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(102, 'Leptospira IgM Serum', 1400, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(103, 'Osmolality Serum#', 690, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(104, 'Osmolality Urine#', 690, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(105, 'p-ANCA(MPO) Serum', 1500, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(106, 'PSA PROFILE', 1500, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(107, 'Thyroglobulin Antibody Serum', 1300, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(108, 'Thyroglobulin Serum', 1650, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(109, 'Thyroid Peroxidase Antibody Serum', 1250, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(110, 'HEPATITIS B SURFACE ANTIGEN (HBsAg) QUANTITATIVE#', 1400, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(111, 'HEPATITIS B VIRUS (HBV) DNA QUANTITATIVE TEST- REA', 6000, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(112, 'HEPATITIS C VIRUS (HCV) RNA QUANTIFICATION', 8000, '0', '1', 2, 2, '0000-00-00 00:00:00', 1),
(113, 'Complete Blood Picture', 350, '0', '1', 2, 2, '2023-09-14 11:42:13', 1),
(114, 'Kidney Function Test', 600, '0', '1', 2, 2, '2023-09-14 12:28:50', 1),
(115, 'Iron Studies', 700, '0', '1', 2, 2, '2023-09-14 12:29:06', 1),
(116, 'Calcium', 100, '0', '1', 2, 2, '2023-09-14 12:49:44', 1),
(117, 'Phosphorus', 100, '0', '1', 2, 2, '2023-09-14 12:50:01', 1),
(118, 'Vitamin D', 1000, '0', '1', 2, 2, '2023-09-14 12:50:19', 1),
(119, 'CUE', 100, '0', '1', 2, 2, '2023-09-14 12:50:34', 1),
(120, 'ESR', 100, '0', '1', 2, 2, '2023-09-14 12:50:46', 1),
(121, 'Uric Acid', 200, '0', '1', 2, 2, '2023-09-14 12:51:01', 1),
(122, 'RBS', 80, '0', '1', 2, 2, '2023-09-14 12:51:12', 1),
(123, 'Folic Acid', 450, '0', '1', 2, 2, '2023-09-14 12:51:30', 1),
(124, 'Vitamin B12', 450, '0', '1', 2, 2, '2023-09-14 12:52:28', 1),
(125, 'eGFR', 50, '0', '1', 2, 2, '2023-09-14 12:52:45', 1),
(126, 'hs CRP', 800, '0', '0', 2, 1, '2023-09-14 12:58:06', 1),
(127, 'widal', 650, '12', '1', 2, 2, '2023-10-16 18:34:16', 2),
(128, 'hs CRP', 100, '1%', '0', 2, 2, '2023-10-18 11:47:21', 1),
(129, 'CBC', 350, '3', '1', 1, 1, '2023-10-18 16:02:10', 2),
(130, 'THYROID PROFILE', 900, '5', '1', 1, 1, '2023-10-18 16:02:30', 2),
(131, 'ECG', 150, '5', '1', 1, 1, '2023-10-18 16:02:42', 2),
(132, 'SERUM CREATINE', 300, '3', '0', 1, 1, '2023-10-18 16:03:20', 2),
(133, 'SV HEALTH CARE', 50, '3', '0', 1, 1, '2023-10-20 11:44:58', 1),
(134, 'SV HEALTH CARE', 50, '3', '0', 1, 1, '2023-10-20 11:45:34', 1),
(135, 'Test 4', 300, '1', '1', 6, 6, '2023-10-20 15:56:10', 4);

-- --------------------------------------------------------

--
-- Table structure for table `test_group`
--

CREATE TABLE `test_group` (
  `test_group_id` int(11) NOT NULL,
  `test_group_name` varchar(255) NOT NULL,
  `test_id` varchar(255) NOT NULL,
  `test_group_price` int(11) NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1',
  `created_by` int(11) NOT NULL,
  `modified_by` int(11) NOT NULL,
  `create_date_time` datetime NOT NULL,
  `org_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `test_group`
--

INSERT INTO `test_group` (`test_group_id`, `test_group_name`, `test_id`, `test_group_price`, `status`, `created_by`, `modified_by`, `create_date_time`, `org_id`) VALUES
(1, 'osteopaths', '31', 100, '0', 2, 2, '2023-10-18 15:28:30', 1),
(2, 'CARDIO', '131,32,129', 1500, '1', 1, 1, '2023-10-18 16:06:26', 2),
(3, 'THYROID', '130,109', 1500, '1', 1, 1, '2023-10-18 16:07:17', 2),
(4, 'TOTAL BODY', '63,31,33,64,66,67,65,68,53,54,69,70,72,71,73,74,75,76,77,55,56,78,79,80,1,2,81,4,116,34,57,129,3,113,5,12,119,37,35,36,38,39,40,82,6,41,42,43,83,131,52,62,8,44,58,123,85,45,46,86,9,10,28,30,125,84,7,120,11,13,87,88,14,110,111,112,15,89,90,91,92', 15000, '1', 1, 1, '2023-10-18 16:24:36', 2),
(5, 'TestGroup', '63', 100, '0', 1, 1, '2023-10-20 09:39:32', 1),
(6, 'TOTAL BODY', '31', 100, '0', 1, 1, '2023-10-20 11:49:21', 1),
(7, 'osteopaths', '31', 100, '0', 1, 1, '2023-10-20 11:49:50', 1),
(8, 'osteopaths', '135', 100, '1', 6, 6, '2023-10-20 15:58:35', 4),
(9, 'Test group 4', '135', 500, '1', 1, 1, '2023-11-04 18:26:54', 4),
(10, 'Test1ing', '63,66,68,53,67', 2000, '1', 2, 2, '2025-02-15 11:23:36', 1);

-- --------------------------------------------------------

--
-- Table structure for table `times`
--

CREATE TABLE `times` (
  `time_id` int(11) NOT NULL,
  `time` varchar(255) NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1',
  `create_by` int(11) NOT NULL,
  `create_date_time` datetime NOT NULL,
  `org_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `times`
--

INSERT INTO `times` (`time_id`, `time`, `status`, `create_by`, `create_date_time`, `org_id`) VALUES
(1, '9AM-0-9PM', '1', 1, '2023-06-27 05:56:58', 1),
(2, '9AM-2PM-0', '1', 1, '2023-06-27 05:56:58', 1),
(3, '0-0-9PM', '1', 1, '2023-06-27 05:56:58', 1),
(4, '0-2PM-0', '1', 1, '2023-06-27 05:56:58', 1),
(5, '0-3PM-0', '1', 1, '2023-06-27 05:56:58', 1),
(6, '9AM-0-0', '1', 1, '2023-06-27 05:56:58', 1),
(7, '9AM-4PM-0', '1', 1, '2023-06-27 05:56:58', 1);

-- --------------------------------------------------------

--
-- Table structure for table `units`
--

CREATE TABLE `units` (
  `unit_id` int(11) NOT NULL,
  `unit_name` varchar(100) NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1',
  `create_by` int(11) NOT NULL,
  `create_date_time` datetime NOT NULL,
  `org_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `units`
--

INSERT INTO `units` (`unit_id`, `unit_name`, `status`, `create_by`, `create_date_time`, `org_id`) VALUES
(1, '2.5MG', '1', 1, '2023-06-27 05:53:10', 1),
(2, '5MG', '1', 1, '2023-06-27 05:53:10', 1),
(3, '625MG', '1', 1, '2023-06-27 05:53:10', 1),
(4, '10MG', '1', 1, '2023-06-27 05:53:10', 1),
(5, '150MG', '1', 1, '2023-06-27 05:54:11', 1),
(6, '75MG', '1', 1, '2023-06-27 05:54:11', 1),
(7, '75/20MG', '1', 1, '2023-06-27 05:54:11', 1),
(8, '40/25MG', '1', 1, '2023-06-27 05:54:11', 1),
(9, '40/50MG', '1', 1, '2023-09-09 06:51:46', 1),
(10, '10/25MG', '1', 1, '2023-09-09 06:51:46', 1),
(11, '10/50MG', '1', 1, '2023-09-09 06:51:46', 1),
(12, '500MG', '1', 1, '2023-09-09 06:51:46', 1),
(13, '25MG', '1', 1, '2023-09-09 06:51:46', 1),
(14, '50MG', '1', 1, '2023-09-09 06:51:46', 1),
(15, '2.6MG', '1', 1, '2023-09-09 06:51:46', 1),
(16, '25/5MG', '1', 1, '2023-09-09 06:51:46', 1),
(17, '50/5MG', '1', 1, '2023-09-09 06:51:46', 1),
(18, '25/40MG', '1', 1, '2023-09-09 06:51:46', 1),
(19, '50/40MG', '1', 1, '2023-09-09 06:51:46', 1),
(20, '20MG', '1', 1, '2023-09-09 06:51:46', 1),
(21, '75/20MG', '1', 1, '2023-09-09 06:51:46', 1),
(22, '40MG', '1', 1, '2023-09-09 06:51:46', 1),
(23, '90MG', '1', 1, '2023-09-09 06:51:46', 1),
(24, '40/5MG', '1', 1, '2023-09-09 06:51:46', 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(255) NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1',
  `created_date_time` datetime NOT NULL,
  `org_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `view_patient_duration`
--

CREATE TABLE `view_patient_duration` (
  `pd_id` int(11) NOT NULL,
  `patient_duration` varchar(30) NOT NULL,
  `pd_status` enum('1','0') NOT NULL DEFAULT '1',
  `create_by` int(11) NOT NULL,
  `modify_by` int(11) NOT NULL,
  `org_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `view_patient_duration`
--

INSERT INTO `view_patient_duration` (`pd_id`, `patient_duration`, `pd_status`, `create_by`, `modify_by`, `org_id`) VALUES
(1, '15 minutes', '1', 1, 1, 1),
(2, '20 minutes', '1', 1, 1, 1),
(3, '25 minutes', '1', 1, 1, 1),
(4, '30 minutes', '1', 1, 1, 1),
(5, '40 minutes', '1', 1, 1, 1),
(6, '45 minutes', '1', 1, 1, 1),
(7, '50 minutes', '1', 1, 1, 1),
(8, '60 minutes', '1', 1, 1, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointment_existing`
--
ALTER TABLE `appointment_existing`
  ADD PRIMARY KEY (`atmt_id`);

--
-- Indexes for table `appointment_online`
--
ALTER TABLE `appointment_online`
  ADD PRIMARY KEY (`appoint_id`);

--
-- Indexes for table `bill_pages`
--
ALTER TABLE `bill_pages`
  ADD PRIMARY KEY (`pagetype_id`);

--
-- Indexes for table `bill_sizes`
--
ALTER TABLE `bill_sizes`
  ADD PRIMARY KEY (`bill_size_id`);

--
-- Indexes for table `department`
--
ALTER TABLE `department`
  ADD PRIMARY KEY (`dept_id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`doc_id`);

--
-- Indexes for table `doctors_time_slot`
--
ALTER TABLE `doctors_time_slot`
  ADD PRIMARY KEY (`doctors_time_id`);

--
-- Indexes for table `doctors_time_slot2`
--
ALTER TABLE `doctors_time_slot2`
  ADD PRIMARY KEY (`doctor_another_Time_Slot_id`);

--
-- Indexes for table `dosage`
--
ALTER TABLE `dosage`
  ADD PRIMARY KEY (`dosage_id`);

--
-- Indexes for table `dosageandtime`
--
ALTER TABLE `dosageandtime`
  ADD PRIMARY KEY (`doseandtime_id`);

--
-- Indexes for table `dose`
--
ALTER TABLE `dose`
  ADD PRIMARY KEY (`dose_id`);

--
-- Indexes for table `frequency`
--
ALTER TABLE `frequency`
  ADD PRIMARY KEY (`freq_id`);

--
-- Indexes for table `intake_time`
--
ALTER TABLE `intake_time`
  ADD PRIMARY KEY (`intake_time_id`);

--
-- Indexes for table `in_take_period`
--
ALTER TABLE `in_take_period`
  ADD PRIMARY KEY (`intake_id`);

--
-- Indexes for table `madicine_type`
--
ALTER TABLE `madicine_type`
  ADD PRIMARY KEY (`type_id`);

--
-- Indexes for table `medicines`
--
ALTER TABLE `medicines`
  ADD PRIMARY KEY (`medicine_id`);

--
-- Indexes for table `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`menu_id`);

--
-- Indexes for table `meta`
--
ALTER TABLE `meta`
  ADD PRIMARY KEY (`meta_id`);

--
-- Indexes for table `multi_doctortimeslots`
--
ALTER TABLE `multi_doctortimeslots`
  ADD PRIMARY KEY (`multi_id`);

--
-- Indexes for table `multi_doctortimeslots2`
--
ALTER TABLE `multi_doctortimeslots2`
  ADD PRIMARY KEY (`multi_time_id`);

--
-- Indexes for table `organization`
--
ALTER TABLE `organization`
  ADD PRIMARY KEY (`org_id`);

--
-- Indexes for table `pagessize`
--
ALTER TABLE `pagessize`
  ADD PRIMARY KEY (`size_id`);

--
-- Indexes for table `payment_method`
--
ALTER TABLE `payment_method`
  ADD PRIMARY KEY (`payment_method_id`);

--
-- Indexes for table `prescripition`
--
ALTER TABLE `prescripition`
  ADD PRIMARY KEY (`prescription_id`);

--
-- Indexes for table `prescription_medicines`
--
ALTER TABLE `prescription_medicines`
  ADD PRIMARY KEY (`pm_id`);

--
-- Indexes for table `prescription_test`
--
ALTER TABLE `prescription_test`
  ADD PRIMARY KEY (`pt_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`role_id`);

--
-- Indexes for table `role_menus`
--
ALTER TABLE `role_menus`
  ADD PRIMARY KEY (`role_menus_id`);

--
-- Indexes for table `rx_groups`
--
ALTER TABLE `rx_groups`
  ADD PRIMARY KEY (`rx_id`);

--
-- Indexes for table `rx_groups_names`
--
ALTER TABLE `rx_groups_names`
  ADD PRIMARY KEY (`rx_group_id`);

--
-- Indexes for table `security`
--
ALTER TABLE `security`
  ADD PRIMARY KEY (`security_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`service_id`);

--
-- Indexes for table `specialtis`
--
ALTER TABLE `specialtis`
  ADD PRIMARY KEY (`specialtis_id`);

--
-- Indexes for table `support`
--
ALTER TABLE `support`
  ADD PRIMARY KEY (`support_id`);

--
-- Indexes for table `taxes`
--
ALTER TABLE `taxes`
  ADD PRIMARY KEY (`tax_id`);

--
-- Indexes for table `tb_user`
--
ALTER TABLE `tb_user`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tests`
--
ALTER TABLE `tests`
  ADD PRIMARY KEY (`test_id`);

--
-- Indexes for table `test_group`
--
ALTER TABLE `test_group`
  ADD PRIMARY KEY (`test_group_id`);

--
-- Indexes for table `times`
--
ALTER TABLE `times`
  ADD PRIMARY KEY (`time_id`);

--
-- Indexes for table `units`
--
ALTER TABLE `units`
  ADD PRIMARY KEY (`unit_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- Indexes for table `view_patient_duration`
--
ALTER TABLE `view_patient_duration`
  ADD PRIMARY KEY (`pd_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointment_existing`
--
ALTER TABLE `appointment_existing`
  MODIFY `atmt_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `appointment_online`
--
ALTER TABLE `appointment_online`
  MODIFY `appoint_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `bill_pages`
--
ALTER TABLE `bill_pages`
  MODIFY `pagetype_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `bill_sizes`
--
ALTER TABLE `bill_sizes`
  MODIFY `bill_size_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `department`
--
ALTER TABLE `department`
  MODIFY `dept_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `doc_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `doctors_time_slot`
--
ALTER TABLE `doctors_time_slot`
  MODIFY `doctors_time_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `doctors_time_slot2`
--
ALTER TABLE `doctors_time_slot2`
  MODIFY `doctor_another_Time_Slot_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `dosage`
--
ALTER TABLE `dosage`
  MODIFY `dosage_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `dosageandtime`
--
ALTER TABLE `dosageandtime`
  MODIFY `doseandtime_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `frequency`
--
ALTER TABLE `frequency`
  MODIFY `freq_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `in_take_period`
--
ALTER TABLE `in_take_period`
  MODIFY `intake_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `madicine_type`
--
ALTER TABLE `madicine_type`
  MODIFY `type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `medicines`
--
ALTER TABLE `medicines`
  MODIFY `medicine_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `menus`
--
ALTER TABLE `menus`
  MODIFY `menu_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=83;

--
-- AUTO_INCREMENT for table `meta`
--
ALTER TABLE `meta`
  MODIFY `meta_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `multi_doctortimeslots`
--
ALTER TABLE `multi_doctortimeslots`
  MODIFY `multi_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `multi_doctortimeslots2`
--
ALTER TABLE `multi_doctortimeslots2`
  MODIFY `multi_time_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `organization`
--
ALTER TABLE `organization`
  MODIFY `org_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `pagessize`
--
ALTER TABLE `pagessize`
  MODIFY `size_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `payment_method`
--
ALTER TABLE `payment_method`
  MODIFY `payment_method_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `prescripition`
--
ALTER TABLE `prescripition`
  MODIFY `prescription_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `prescription_medicines`
--
ALTER TABLE `prescription_medicines`
  MODIFY `pm_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `prescription_test`
--
ALTER TABLE `prescription_test`
  MODIFY `pt_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `role_menus`
--
ALTER TABLE `role_menus`
  MODIFY `role_menus_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=416;

--
-- AUTO_INCREMENT for table `rx_groups`
--
ALTER TABLE `rx_groups`
  MODIFY `rx_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `rx_groups_names`
--
ALTER TABLE `rx_groups_names`
  MODIFY `rx_group_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `security`
--
ALTER TABLE `security`
  MODIFY `security_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `service_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `specialtis`
--
ALTER TABLE `specialtis`
  MODIFY `specialtis_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `support`
--
ALTER TABLE `support`
  MODIFY `support_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `taxes`
--
ALTER TABLE `taxes`
  MODIFY `tax_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tests`
--
ALTER TABLE `tests`
  MODIFY `test_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=136;

--
-- AUTO_INCREMENT for table `test_group`
--
ALTER TABLE `test_group`
  MODIFY `test_group_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `times`
--
ALTER TABLE `times`
  MODIFY `time_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `units`
--
ALTER TABLE `units`
  MODIFY `unit_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `view_patient_duration`
--
ALTER TABLE `view_patient_duration`
  MODIFY `pd_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
