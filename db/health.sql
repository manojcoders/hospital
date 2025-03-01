-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 07, 2023 at 02:38 PM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.0.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `health`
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
(44, 1, '1', 'CLOPILET - A', 'CLOPIDOGREL + ASPIRIN', '2.5MG', '0', 0, 'APIXABAN', '1', 2, 2, '2023-09-09 06:51:46');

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
(1, 'Dashboard', 'p', 1, '1', '', 0, '2023-02-18 10:35:24', 'menu-toggle has-dropdown', 'home', 1, 1, '2023-07-18 11:55:02', 0),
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
(47, 'Help & Support', 'p', 21, '1', 'help.php', 0, '2023-05-25 18:23:01', '', 'info', 1, 1, '2023-06-08 06:52:49', 0),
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
(74, 'Dashboard-1', 's', 1, '1', 'dashboard.php', 1, '2023-07-18 17:25:25', '', '', 1, 1, '2023-07-18 11:56:02', 0),
(75, 'Dashboard-2', 's', 2, '1', 'dashbord2.php', 1, '2023-07-18 17:26:57', '', '', 1, 1, '2023-07-18 11:56:57', 0),
(76, 'Test Reports', 's', 3, '0', 'TestReport.php', 68, '2023-08-03 11:14:21', '', '', 1, 1, '2023-08-03 07:32:32', 0),
(77, 'Test Reports', 's', 5, '1', 'TestReport.php', 68, '2023-08-03 15:15:24', '', '', 1, 1, '2023-08-03 09:45:24', 0),
(78, 'TEST', 'p', 1, '0', '', 0, '2023-10-05 17:56:14', '', '', 6, 6, '2023-10-05 12:28:36', 0);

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
(1, 'vulacantechs', '8541635504', 'vulcantechs@gmail.com', 'vulcantechs company', '5651hb5415685161', '51jhbhk515', 73.8899, 98.7778, 'maddilapalem', '', '1', '2023-10-07 17:55:29', 1, 1);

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
  `appoint_register_id` varchar(100) NOT NULL,
  `patient_uid` varchar(255) NOT NULL,
  `age` varchar(30) NOT NULL,
  `gender` enum('Male','Female','Others') NOT NULL,
  `rx_id` int(11) NOT NULL,
  `test_group_id` int(11) NOT NULL,
  `test_id` varchar(255) NOT NULL,
  `images` varchar(255) NOT NULL,
  `status` enum('1','0') NOT NULL DEFAULT '1',
  `create_date_time` datetime NOT NULL DEFAULT current_timestamp(),
  `create_by` int(11) NOT NULL,
  `modify_by` int(11) NOT NULL,
  `org_id` int(11) NOT NULL,
  `create_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
  `status` enum('1','0') NOT NULL DEFAULT '1',
  `created_by` int(11) NOT NULL,
  `create_date_time` datetime NOT NULL,
  `modified_by` int(11) NOT NULL,
  `modified_date_time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `org_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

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
(1, 'super admin', 0, '2023-09-06 12:39:14', '1', 0, '2023-09-06 07:12:11', 0),
(2, 'Dr Pandas', 0, '2023-09-06 12:46:01', '1', 0, '2023-09-06 07:19:46', 1),
(3, 'user', 0, '2023-10-04 11:57:11', '1', 0, '2023-10-04 06:27:11', 0),
(4, 'TESTER', 0, '2023-10-05 17:59:27', '1', 0, '2023-10-05 12:29:27', 5);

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
(1, 1, 1, 0, '2023-09-06 07:09:14', 0),
(2, 1, 74, 0, '2023-09-06 07:09:14', 0),
(3, 1, 75, 0, '2023-09-06 07:09:14', 0),
(4, 1, 71, 0, '2023-09-06 07:09:14', 0),
(5, 1, 42, 0, '2023-09-06 07:09:14', 0),
(6, 1, 50, 0, '2023-09-06 07:09:14', 0),
(7, 1, 3, 0, '2023-09-06 07:09:14', 0),
(8, 1, 4, 0, '2023-09-06 07:09:14', 0),
(9, 1, 54, 0, '2023-09-06 07:09:14', 0),
(10, 1, 52, 0, '2023-09-06 07:09:14', 0),
(11, 1, 2, 0, '2023-09-06 07:09:14', 0),
(12, 1, 39, 0, '2023-09-06 07:09:14', 0),
(13, 1, 56, 0, '2023-09-06 07:09:14', 0),
(14, 1, 45, 0, '2023-09-06 07:09:14', 0),
(15, 1, 53, 0, '2023-09-06 07:09:14', 0),
(16, 1, 67, 0, '2023-09-06 07:09:14', 0),
(17, 1, 48, 0, '2023-09-06 07:09:14', 0),
(18, 1, 63, 0, '2023-09-06 07:09:14', 0),
(19, 1, 59, 0, '2023-09-06 07:09:14', 0),
(20, 1, 44, 0, '2023-09-06 07:09:14', 0),
(21, 1, 49, 0, '2023-09-06 07:09:14', 0),
(22, 1, 66, 0, '2023-09-06 07:09:14', 0),
(23, 1, 55, 0, '2023-09-06 07:09:14', 0),
(24, 1, 65, 0, '2023-09-06 07:09:14', 0),
(25, 1, 69, 0, '2023-09-06 07:09:14', 0),
(26, 1, 58, 0, '2023-09-06 07:09:14', 0),
(27, 1, 46, 0, '2023-09-06 07:09:14', 0),
(28, 1, 72, 0, '2023-09-06 07:09:14', 0),
(29, 1, 73, 0, '2023-09-06 07:09:14', 0),
(30, 1, 68, 0, '2023-09-06 07:09:14', 0),
(31, 1, 61, 0, '2023-09-06 07:09:14', 0),
(32, 1, 77, 0, '2023-09-06 07:09:14', 0),
(33, 1, 70, 0, '2023-09-06 07:09:14', 0),
(34, 1, 47, 0, '2023-09-06 07:09:14', 0),
(35, 2, 1, 0, '2023-09-06 07:16:01', 0),
(36, 2, 74, 0, '2023-09-06 07:16:01', 0),
(37, 2, 50, 0, '2023-09-06 07:16:01', 0),
(38, 2, 54, 0, '2023-09-06 07:16:01', 0),
(39, 2, 52, 0, '2023-09-06 07:16:01', 0),
(40, 2, 2, 0, '2023-09-06 07:16:01', 0),
(41, 2, 39, 0, '2023-09-06 07:16:01', 0),
(42, 2, 56, 0, '2023-09-06 07:16:01', 0),
(43, 2, 45, 0, '2023-09-06 07:16:01', 0),
(44, 2, 53, 0, '2023-09-06 07:16:01', 0),
(45, 2, 67, 0, '2023-09-06 07:16:01', 0),
(46, 2, 48, 0, '2023-09-06 07:16:01', 0),
(47, 2, 63, 0, '2023-09-06 07:16:01', 0),
(48, 2, 59, 0, '2023-09-06 07:16:01', 0),
(49, 2, 44, 0, '2023-09-06 07:16:01', 0),
(50, 2, 49, 0, '2023-09-06 07:16:01', 0),
(51, 2, 66, 0, '2023-09-06 07:16:01', 0),
(52, 2, 55, 0, '2023-09-06 07:16:01', 0),
(53, 2, 65, 0, '2023-09-06 07:16:01', 0),
(54, 2, 69, 0, '2023-09-06 07:16:01', 0),
(55, 2, 58, 0, '2023-09-06 07:16:01', 0),
(56, 2, 46, 0, '2023-09-06 07:16:01', 0),
(57, 2, 72, 0, '2023-09-06 07:16:01', 0),
(58, 2, 73, 0, '2023-09-06 07:16:01', 0),
(59, 2, 68, 0, '2023-09-06 07:16:01', 0),
(60, 2, 70, 0, '2023-09-06 07:16:01', 0),
(61, 2, 47, 0, '2023-09-06 07:16:01', 0),
(84, 3, 1, 0, '2023-10-05 06:13:55', 0),
(85, 3, 75, 0, '2023-10-05 06:13:55', 0),
(86, 3, 2, 0, '2023-10-05 06:13:55', 0),
(87, 3, 39, 0, '2023-10-05 06:13:55', 0),
(88, 3, 56, 0, '2023-10-05 06:13:55', 0),
(89, 3, 45, 0, '2023-10-05 06:13:55', 0),
(90, 3, 53, 0, '2023-10-05 06:13:55', 0),
(91, 3, 67, 0, '2023-10-05 06:13:55', 0),
(92, 3, 48, 0, '2023-10-05 06:13:55', 0),
(93, 3, 63, 0, '2023-10-05 06:13:55', 0),
(94, 3, 59, 0, '2023-10-05 06:13:55', 0),
(95, 3, 44, 0, '2023-10-05 06:13:55', 0),
(96, 3, 49, 0, '2023-10-05 06:13:55', 0),
(97, 3, 66, 0, '2023-10-05 06:13:55', 0),
(98, 3, 55, 0, '2023-10-05 06:13:55', 0),
(99, 3, 65, 0, '2023-10-05 06:13:55', 0),
(100, 3, 69, 0, '2023-10-05 06:13:55', 0),
(101, 3, 58, 0, '2023-10-05 06:13:55', 0),
(102, 3, 46, 0, '2023-10-05 06:13:55', 0),
(103, 3, 68, 0, '2023-10-05 06:13:55', 0),
(104, 3, 70, 0, '2023-10-05 06:13:55', 0),
(105, 3, 47, 0, '2023-10-05 06:13:55', 0),
(176, 4, 1, 0, '2023-10-07 12:27:09', 0),
(177, 4, 74, 0, '2023-10-07 12:27:09', 0),
(178, 4, 71, 0, '2023-10-07 12:27:09', 0),
(179, 4, 42, 0, '2023-10-07 12:27:09', 0),
(180, 4, 50, 0, '2023-10-07 12:27:09', 0),
(181, 4, 3, 0, '2023-10-07 12:27:09', 0),
(182, 4, 4, 0, '2023-10-07 12:27:09', 0),
(183, 4, 54, 0, '2023-10-07 12:27:09', 0),
(184, 4, 52, 0, '2023-10-07 12:27:09', 0),
(185, 4, 2, 0, '2023-10-07 12:27:09', 0),
(186, 4, 39, 0, '2023-10-07 12:27:09', 0),
(187, 4, 56, 0, '2023-10-07 12:27:09', 0),
(188, 4, 45, 0, '2023-10-07 12:27:09', 0),
(189, 4, 53, 0, '2023-10-07 12:27:09', 0),
(190, 4, 67, 0, '2023-10-07 12:27:09', 0),
(191, 4, 48, 0, '2023-10-07 12:27:09', 0),
(192, 4, 63, 0, '2023-10-07 12:27:09', 0),
(193, 4, 59, 0, '2023-10-07 12:27:09', 0),
(194, 4, 44, 0, '2023-10-07 12:27:09', 0),
(195, 4, 49, 0, '2023-10-07 12:27:09', 0),
(196, 4, 66, 0, '2023-10-07 12:27:09', 0),
(197, 4, 55, 0, '2023-10-07 12:27:09', 0),
(198, 4, 65, 0, '2023-10-07 12:27:09', 0),
(199, 4, 69, 0, '2023-10-07 12:27:09', 0),
(200, 4, 58, 0, '2023-10-07 12:27:09', 0),
(201, 4, 46, 0, '2023-10-07 12:27:09', 0),
(202, 4, 72, 0, '2023-10-07 12:27:09', 0),
(203, 4, 73, 0, '2023-10-07 12:27:09', 0),
(204, 4, 68, 0, '2023-10-07 12:27:09', 0),
(205, 4, 61, 0, '2023-10-07 12:27:09', 0),
(206, 4, 77, 0, '2023-10-07 12:27:09', 0),
(207, 4, 70, 0, '2023-10-07 12:27:09', 0),
(208, 4, 47, 0, '2023-10-07 12:27:09', 0);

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
(1, 'superadmin', 'superadmin@gmail.com', '9985460049', '827ccb0eea8a706c4c34a16891f84e7b', '', 1, 0, 0, 0, '1', '2023-09-06 07:15:13'),
(2, 'Dr.Ashwin Kumar Panda', 'pandas@gmail.com', '8897355655', '827ccb0eea8a706c4c34a16891f84e7b', ' - 2023.09.07 - 05.22.56pm.jpg', 2, 3, 1, 1, '1', '2023-10-07 06:12:57'),
(3, 'userone', 'user1@gmail.com', '6854165315', '827ccb0eea8a706c4c34a16891f84e7b', '', 3, 2, 1, 1, '0', '2023-10-05 13:16:51'),
(4, 'usertwo', 'user2@gmail.com', '4651651316', '827ccb0eea8a706c4c34a16891f84e7b', '', 3, 3, 1, 1, '1', '2023-10-04 06:34:37'),
(5, 'userthree', 'user3@gmail.com', '6416516854', '827ccb0eea8a706c4c34a16891f84e7b', '', 3, 4, 1, 1, '0', '2023-10-05 13:16:41'),
(6, 'TestUser', 'testuser@gmail.com', '8585858585', '827ccb0eea8a706c4c34a16891f84e7b', '', 4, 1, 1, 1, '1', '2023-10-07 12:30:23'),
(7, 'Testuserreg', 'TEST@gmail.com', '1234567890', '827ccb0eea8a706c4c34a16891f84e7b', '', 4, 6, 6, 6, '0', '2023-10-05 13:13:24'),
(8, 'test', 'testing@gmail.com', '1234567891', '827ccb0eea8a706c4c34a16891f84e7b', '', 3, 5, 6, 1, '0', '2023-10-05 13:13:34'),
(9, 'test', 'test@gmail.com', '8541635136', '827ccb0eea8a706c4c34a16891f84e7b', '', 4, 1, 1, 1, '1', '2023-10-07 12:25:57'),
(10, 'testing', 'testing@gmail.com', '5484496611', '827ccb0eea8a706c4c34a16891f84e7b', '', 2, 1, 1, 1, '1', '2023-10-07 12:37:54');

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
(126, 'hs CRP', 800, '0', '1', 2, 2, '2023-09-14 12:58:06', 1),
(127, 'rbc', 120, '2', '1', 5, 5, '2023-10-04 12:34:03', 4),
(128, 'lipid', 12000, '4', '1', 5, 5, '2023-10-04 12:34:20', 4),
(129, 'ECG', 3500, '2', '1', 4, 4, '2023-10-04 12:41:12', 3),
(130, 'TestOne', 250, '3', '1', 4, 4, '2023-10-04 12:41:32', 3),
(131, 'TESTUO', 100, '0.5', '1', 3, 3, '2023-10-04 14:59:39', 2),
(132, 'regular checkup', 1000, '2', '1', 4, 4, '2023-10-05 14:04:02', 3),
(133, 'HbA1c', 750, '2', '1', 4, 4, '2023-10-05 14:25:34', 3),
(134, 'Eye Test', 200, '2', '1', 6, 6, '2023-10-05 17:52:02', 5),
(135, 'Eye Laser Test', 3500, '3', '1', 6, 6, '2023-10-05 17:52:20', 5),
(136, 'Eye Sight checkup', 500, '2', '1', 6, 6, '2023-10-05 17:52:44', 5),
(137, 'Xray', 1500, '1.5', '1', 6, 6, '2023-10-05 18:59:51', 6),
(138, 'MRI', 7500, '5', '1', 6, 6, '2023-10-05 19:00:14', 6),
(139, 'ear test', 1000, '2', '1', 6, 6, '2023-10-06 10:18:39', 6),
(140, 'Software All Test', 750, '2', '1', 6, 6, '2023-10-06 18:59:04', 6),
(141, 'entoy', 1000, '10', '0', 6, 6, '2023-10-07 15:09:01', 2),
(142, 'ENtol', 100, '10', '1', 6, 6, '2023-10-07 15:11:08', 2),
(143, 'TestTwo', 1000, '2', '1', 6, 6, '2023-10-07 15:11:53', 2);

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
-- Indexes for table `frequency`
--
ALTER TABLE `frequency`
  ADD PRIMARY KEY (`freq_id`);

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
  MODIFY `appoint_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `department`
--
ALTER TABLE `department`
  MODIFY `dept_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `doc_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `doctors_time_slot`
--
ALTER TABLE `doctors_time_slot`
  MODIFY `doctors_time_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `doctors_time_slot2`
--
ALTER TABLE `doctors_time_slot2`
  MODIFY `doctor_another_Time_Slot_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `dosage`
--
ALTER TABLE `dosage`
  MODIFY `dosage_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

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
  MODIFY `medicine_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `menus`
--
ALTER TABLE `menus`
  MODIFY `menu_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=79;

--
-- AUTO_INCREMENT for table `meta`
--
ALTER TABLE `meta`
  MODIFY `meta_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `multi_doctortimeslots`
--
ALTER TABLE `multi_doctortimeslots`
  MODIFY `multi_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `multi_doctortimeslots2`
--
ALTER TABLE `multi_doctortimeslots2`
  MODIFY `multi_time_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `organization`
--
ALTER TABLE `organization`
  MODIFY `org_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `payment_method`
--
ALTER TABLE `payment_method`
  MODIFY `payment_method_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `prescripition`
--
ALTER TABLE `prescripition`
  MODIFY `prescription_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `prescription_medicines`
--
ALTER TABLE `prescription_medicines`
  MODIFY `pm_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `prescription_test`
--
ALTER TABLE `prescription_test`
  MODIFY `pt_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `role_menus`
--
ALTER TABLE `role_menus`
  MODIFY `role_menus_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=209;

--
-- AUTO_INCREMENT for table `rx_groups`
--
ALTER TABLE `rx_groups`
  MODIFY `rx_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `rx_groups_names`
--
ALTER TABLE `rx_groups_names`
  MODIFY `rx_group_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `security`
--
ALTER TABLE `security`
  MODIFY `security_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `service_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `specialtis`
--
ALTER TABLE `specialtis`
  MODIFY `specialtis_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `taxes`
--
ALTER TABLE `taxes`
  MODIFY `tax_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tb_user`
--
ALTER TABLE `tb_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tests`
--
ALTER TABLE `tests`
  MODIFY `test_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=144;

--
-- AUTO_INCREMENT for table `test_group`
--
ALTER TABLE `test_group`
  MODIFY `test_group_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `times`
--
ALTER TABLE `times`
  MODIFY `time_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `units`
--
ALTER TABLE `units`
  MODIFY `unit_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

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
