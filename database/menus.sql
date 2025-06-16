-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 16, 2025 at 01:03 PM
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
(1, 'Dashboard', 'p', 1, '1', 'dashboard.php', 0, '2025-04-17 15:00:02', '', 'home', 1, 1, '2025-04-17 06:03:06', 0),
(2, 'Administration', 'p', 2, '1', '', 0, '2025-04-17 15:06:56', 'menu-toggle has-dropdown', 'command', 1, 6, '2025-04-18 00:43:13', 0),
(3, 'Roles', 's', 1, '1', 'roles.php', 2, '2025-04-17 15:09:55', '', '', 1, 1, '2025-04-17 04:09:55', 0),
(4, 'User Registration', 's', 2, '1', 'registration.php', 2, '2025-04-17 15:20:26', '', '', 1, 6, '2025-04-17 06:10:35', 0),
(5, 'Profile', 's', 3, '1', 'profile.php', 2, '2025-04-17 15:21:03', '', '', 1, 6, '2025-04-17 06:10:35', 0),
(6, 'Master Data ', 'p', 3, '1', '', 0, '2025-04-17 15:23:03', 'menu-toggle has-dropdown', 'grid', 1, 6, '2025-04-17 06:10:35', 0),
(7, 'Department', 's', 1, '1', 'department.php', 6, '2025-04-17 15:26:21', '', '', 1, 6, '2025-04-17 06:10:35', 0),
(8, 'Specialization', 's', 2, '1', 'Specialization.php', 6, '2025-04-17 15:27:17', '', '', 1, 6, '2025-04-17 06:10:35', 0),
(9, 'Doctors', 's', 3, '1', 'doctor.php', 6, '2025-04-17 15:27:56', '', '', 1, 6, '2025-04-17 06:10:35', 0),
(10, 'Taxes', 's', 4, '1', 'taxes.php', 6, '2025-04-17 15:29:13', '', '', 1, 6, '2025-04-17 06:10:35', 0),
(11, 'Service Management', 'p', 4, '1', '', 0, '2025-04-17 15:30:42', 'menu-toggle has-dropdown', 'plus-square', 1, 6, '2025-04-17 06:10:35', 0),
(12, 'Add Services', 's', 1, '1', 'services.php', 11, '2025-04-17 15:31:52', '', '', 1, 6, '2025-04-17 06:10:35', 0),
(13, 'Add Tests', 's', 2, '1', 'test.php', 11, '2025-04-17 15:32:43', '', '', 1, 6, '2025-04-17 06:10:35', 0),
(14, 'Test Groups', 's', 3, '1', 'testGroup.php', 11, '2025-04-17 15:33:33', '', '', 6, 6, '2025-04-17 23:54:42', 0),
(15, 'Medicines', 's', 4, '1', 'medicines.php', 11, '2025-04-17 15:34:20', '', '', 6, 6, '2025-04-17 04:34:20', 0),
(16, 'RX Groups', 's', 5, '1', 'rxgroup.php', 11, '2025-04-17 15:35:07', '', '', 6, 6, '2025-04-17 04:35:07', 0),
(17, 'Dosage  and Time ', 's', 6, '0', 'dosageandtime', 11, '2025-04-17 15:36:23', '', '', 6, 6, '2025-04-22 04:32:59', 0),
(18, 'Appointments and Billing', 'p', 5, '1', '', 0, '2025-04-17 15:38:37', 'menu-toggle has-dropdown', 'clipboard', 6, 6, '2025-04-17 04:56:08', 0),
(19, 'Appointments', 's', 1, '1', 'AppointmentOnline.php', 18, '2025-04-17 15:57:20', '', '', 6, 6, '2025-04-17 04:57:20', 0),
(20, 'Test BIlling', 's', 2, '1', 'bill.php', 18, '2025-04-17 15:58:47', '', '', 6, 6, '2025-04-17 05:05:00', 0),
(21, 'Doctor Portal', 'p', 6, '1', '', 0, '2025-04-17 16:10:09', 'menu-toggle has-dropdown', 'briefcase', 6, 6, '2025-04-17 05:19:35', 0),
(22, 'Doctors Time Slots', 's', 1, '1', 'doctorstimeslot.php', 21, '2025-04-17 16:12:16', '', '', 6, 6, '2025-04-17 05:12:16', 0),
(23, 'Prescription', 's', 2, '1', 'prescription.php', 21, '2025-04-17 16:13:01', '', '', 6, 6, '2025-04-17 05:13:01', 0),
(24, 'Visitor Doctors', 's', 3, '1', 'visitors_doctor.php', 21, '2025-04-17 16:14:11', '', '', 6, 6, '2025-04-17 05:14:11', 0),
(25, 'Visitor Doctors Display', 's', 4, '1', 'visitors_doctor_display.php', 21, '2025-04-17 16:15:09', '', '', 6, 6, '2025-04-17 05:15:09', 0),
(26, 'Reports and Analytics ', 'p', 7, '1', '', 0, '2025-04-17 16:21:06', 'menu-toggle has-dropdown', 'briefcase', 6, 6, '2025-04-17 05:21:06', 0),
(27, 'Feedback  Report', 's', 1, '0', 'feedbackrepport.php', 26, '2025-04-17 16:21:47', '', '', 6, 6, '2025-05-02 04:47:02', 0),
(28, 'Prescription Report', 's', 2, '1', 'prescriptionreports.php', 26, '2025-04-17 16:22:52', '', '', 6, 6, '2025-04-17 05:22:52', 0),
(29, 'Test Reports', 's', 3, '1', 'TestReport.php', 26, '2025-04-17 16:23:27', '', '', 6, 6, '2025-04-17 05:23:27', 0),
(30, 'All Patients', 's', 4, '1', 'AllPatients.php', 26, '2025-04-17 16:24:07', '', '', 6, 6, '2025-04-17 05:24:07', 0),
(31, 'Settings', 'p', 8, '1', '', 0, '2025-04-17 16:24:50', 'menu-toggle has-dropdown', 'briefcase', 6, 6, '2025-04-17 05:24:50', 0),
(32, 'Print Sizes', 's', 1, '1', 'billsizes.php', 31, '2025-04-17 16:25:24', '', '', 6, 6, '2025-04-17 05:25:24', 0),
(33, 'Menus', 's', 4, '1', 'menus.php', 2, '2025-04-25 12:30:10', '', '', 1, 1, '2025-04-25 07:00:10', 0),
(34, 'Organization', 's', 5, '1', 'organization.php', 2, '2025-04-25 12:31:32', '', '', 1, 1, '2025-04-25 07:01:32', 0),
(35, 'Appointment Reports', 's', 1, '1', 'appointmentreports.php', 26, '2025-05-02 10:16:45', '', '', 1, 1, '2025-05-02 04:46:45', 0),
(36, 'IP Test Reports', 's', 8, '1', 'inptestreports.php', 45, '2025-05-29 09:48:04', '', '', 1, 1, '2025-06-04 05:11:02', 0),
(37, 'Patient Registration', 's', 3, '1', 'inPatientRegistration.php', 44, '2025-05-29 09:50:20', '', '', 1, 1, '2025-06-03 09:56:09', 0),
(38, 'IP Vitals', 's', 1, '1', 'inpvitals.php', 45, '2025-05-29 09:51:20', '', '', 1, 1, '2025-06-04 05:07:56', 0),
(39, 'Patient Discharge', 's', 11, '1', 'inpdischarge.php', 45, '2025-05-29 09:52:16', '', '', 1, 1, '2025-06-04 05:19:01', 0),
(40, 'Patient Procedures', 's', 6, '1', 'inpprocedures.php', 45, '2025-06-02 10:40:00', '', '', 1, 1, '2025-06-04 05:09:33', 0),
(42, 'IP Master Data', 'p', 10, '1', 'ipmasterdata.php', 0, '2025-06-03 11:13:38', 'menu-toggle has-dropdown', '', 1, 1, '2025-06-03 05:43:38', 0),
(43, 'IP Service Management', 'p', 11, '1', 'ipservices.php', 0, '2025-06-03 11:16:55', 'menu-toggle has-dropdown', '', 1, 1, '2025-06-03 05:46:55', 0),
(44, 'IP Registration and Billing', 'p', 12, '1', 'ipregistration.php', 0, '2025-06-03 11:20:19', 'menu-toggle has-dropdown', '', 1, 1, '2025-06-03 05:50:19', 0),
(45, 'IP Doctor Portal', 'p', 13, '1', 'ipdoctorportal.php', 0, '2025-06-03 11:21:49', 'menu-toggle has-dropdown', '', 1, 1, '2025-06-03 05:51:49', 0),
(46, 'IP Reports', 'p', 14, '1', 'inpreports.php', 0, '2025-06-03 11:22:23', 'menu-toggle has-dropdown', '', 1, 1, '2025-06-03 05:52:23', 0),
(47, 'Add Medical Services', 's', 1, '1', 'medical_services.php', 43, '2025-06-03 11:46:06', '', '', 1, 1, '2025-06-03 06:17:07', 0),
(48, 'Add Procedures', 's', 4, '1', 'procedure.php', 43, '2025-06-03 11:46:55', '', '', 1, 1, '2025-06-16 07:01:49', 0),
(49, 'Assign Beds', 's', 2, '1', 'InpCreateBeds.php', 43, '2025-06-03 11:51:28', '', '', 1, 1, '2025-06-16 07:12:51', 0),
(50, 'Add Basic IP Data', 's', 2, '1', 'inp_basicIPMenus.php', 42, '2025-06-03 11:52:46', '', '', 1, 1, '2025-06-13 06:30:35', 0),
(51, 'Add Schemes', 's', 5, '1', 'schememanagement.php', 43, '2025-06-03 12:11:39', '', '', 1, 1, '2025-06-16 07:02:11', 0),
(52, 'Add Packages', 's', 3, '1', 'packages.php', 43, '2025-06-03 12:13:15', '', '', 1, 1, '2025-06-16 07:01:25', 0),
(53, 'IP Schemes', 's', 9, '1', 'inp_schemes.php', 45, '2025-06-03 16:47:01', '', '', 1, 1, '2025-06-04 05:18:34', 0),
(54, 'IP Final Prescription', 's', 10, '1', 'inp_prescription_entry.php', 45, '2025-06-03 16:47:51', '', '', 1, 1, '2025-06-04 05:11:31', 0),
(55, 'IP Prescription', 's', 4, '1', 'inp_medicineentry.php', 45, '2025-06-03 16:48:42', '', '', 1, 1, '2025-06-04 05:09:16', 0),
(56, 'IP Doctor Allocation', 's', 2, '1', 'inp_doctorallocation.php', 45, '2025-06-03 16:49:23', '', '', 1, 1, '2025-06-04 05:08:20', 0),
(57, 'IP Room Allocation', 's', 3, '1', 'inp_roomallocation.php', 45, '2025-06-03 16:53:57', '', '', 1, 1, '2025-06-04 05:08:57', 0),
(58, 'IP Investigations', 's', 5, '1', 'inp_investigation.php', 45, '2025-06-03 16:54:45', '', '', 1, 1, '2025-06-04 05:09:25', 0),
(59, 'IP Clinical Supervision', 's', 7, '1', 'inp_clinicalSupervision.php', 45, '2025-06-03 16:59:16', '', '', 1, 1, '2025-06-04 05:18:17', 0),
(60, 'Add Staff and Shifts', 's', 6, '1', 'inp_staffandshift_details.php', 43, '2025-06-03 17:02:15', '', '', 1, 1, '2025-06-16 07:02:17', 0),
(61, 'IP Doctors Note', 's', 8, '1', 'IPDoctorsNote.php', 45, '2025-06-03 17:03:57', '', '', 1, 1, '2025-06-04 05:18:30', 0),
(62, 'IP Billing Management', 's', 9, '1', 'IPBillingManagement.php', 44, '2025-06-03 17:04:37', '', '', 1, 1, '2025-06-03 11:34:37', 0),
(63, 'IP Doctor and Staff Logs', 's', 12, '1', 'inp_clinicalLogs.php', 45, '2025-06-03 16:47:51', '', '', 1, 1, '2025-06-04 05:19:06', 0),
(64, 'IP Investigations Reports', 's', 2, '1', 'inp_investigationreport.php', 46, '2025-06-05 13:13:34', '', '', 1, 1, '2025-06-05 09:19:48', 0),
(65, 'IP Final Prescription Reports', 's', 1, '1', 'inp_prescriptionreports.php', 46, '2025-06-05 13:15:35', '', '', 1, 1, '2025-06-05 07:45:35', 0),
(66, 'IP Billing Reports', 's', 3, '1', 'patientinvoice.php', 46, '2025-06-06 13:01:11', '', '', 1, 1, '2025-06-09 06:29:20', 0),
(67, 'IP Discharge Summary', 's', 4, '1', 'inp_discharge_summary.php', 46, '2025-06-06 17:11:34', '', '', 1, 1, '2025-06-06 11:41:34', 0),
(68, 'IP Dashboard', 'p', 9, '1', 'ipdashboard.php', 0, '2025-04-17 15:00:02', '', 'home', 1, 1, '2025-06-09 05:09:43', 0),
(69, 'Add Rooms', 's', 1, '1', 'addroomsandbeds.php', 43, '2025-06-12 11:26:18', '', '', 1, 1, '2025-06-16 07:00:58', 0),
(70, 'Add Room Management Data', 's', 1, '1', 'inp_roomManagementMenus.php', 42, '2025-06-13 12:02:32', '', '', 1, 1, '2025-06-13 06:32:32', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`menu_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `menus`
--
ALTER TABLE `menus`
  MODIFY `menu_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
