-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 12, 2026 at 11:23 PM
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
-- Database: `lab_automation_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `product_id` varchar(10) DEFAULT NULL,
  `product_code` varchar(20) DEFAULT NULL,
  `product_name` varchar(200) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `revision` varchar(10) DEFAULT NULL,
  `manufacturing_number` varchar(20) DEFAULT NULL,
  `manufactured_date` date DEFAULT NULL,
  `specifications` longtext DEFAULT NULL,
  `current_status` varchar(50) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `product_id`, `product_code`, `product_name`, `category_id`, `revision`, `manufacturing_number`, `manufactured_date`, `specifications`, `current_status`, `created_at`) VALUES
(30, 'LABP100001', 'LABP', 'Digital Lab Power Supply', 15, 'R1', '00001', '2026-03-12', '30V Adjustable Power Supply', 'Active', '2026-03-13 02:51:11'),
(31, 'LABP300002', 'LABP', 'Precision Multimeter', 15, 'R3', '00002', '2026-03-12', '6.5 Digit Accuracy', 'Inactive', '2026-03-13 02:54:11'),
(32, 'LABP200003', 'LABP', 'Oscilloscope 100MHz', 15, 'R2', '00003', '2026-03-12', 'Dual Channel Digital Scope', 'Active', '2026-03-13 02:54:47'),
(33, 'LABP100004', 'LABP', 'Signal Generator', 15, 'R1', '00004', '2026-03-12', 'Frequency Range 1Hz-10MHz', 'Active', '2026-03-13 02:55:19'),
(34, 'LABP100005', 'LABP', 'PCB Testing Board', 15, 'R1', '00005', '2026-03-12', 'Multi Layer PCB Test Kit', 'In Production', '2026-03-13 02:56:09'),
(35, 'LABP100006', 'LABP', 'Microcontroller Kit', 15, 'R1', '00006', '2026-03-12', 'Arduino Compatible Board', 'Active', '2026-03-13 02:56:39'),
(36, 'LABP100007', 'LABP', 'IoT Development Kit', 19, 'R1', '00007', '2008-03-12', 'WiFi + Bluetooth Module', 'Inactive', '2026-03-13 02:57:16'),
(37, 'LABP300008', 'LABP', 'Robotics Controller', 16, 'R3', '00008', '2026-06-12', '12 Motor Control Channels', 'In Production', '2026-03-13 02:57:58'),
(38, 'LABP200009', 'LABP', 'Smart Sensor Module', 21, 'R2', '00009', '2006-02-01', 'Temperature + Humidity', 'Active', '2026-03-13 02:58:51'),
(39, 'LABP100010', 'LABP', 'AI Vision Camera', 19, 'R1', '00010', '2023-03-12', '1080p Object Detection', 'Inactive', '2026-03-13 03:00:17'),
(40, 'LABP300011', 'LABP', 'Industrial Relay Board', 18, 'R3', '00011', '2000-03-12', '8 Channel Relay Module', 'Active', '2026-03-13 03:00:51'),
(41, 'LABP200012', 'LABP', 'Motor Driver Module', 18, 'R2', '00012', '2001-03-12', '10A Dual Motor Driver', 'Active', '2026-03-13 03:01:23'),
(42, 'LABP300013', 'LABP', 'Smart Home Controller', 19, 'R3', '00013', '2003-03-12', 'Mobile App Integration', 'Inactive', '2026-03-13 03:01:58'),
(43, 'LABP200014', 'LABP', 'Wireless Sensor Node', 21, 'R2', '00014', '2006-02-02', 'Long Range LoRa Module', 'Inactive', '2026-03-13 03:02:36'),
(44, 'LABP300015', 'LABP', 'GPS Tracking Module', 28, 'R3', '00015', '2023-03-12', 'Real Time Tracking', 'Active', '2026-03-13 03:03:19'),
(45, 'LABP200016', 'LABP', 'Bluetooth Audio Board', 15, 'R2', '00016', '2022-03-12', 'High Fidelity Audio Output', 'In Production', '2026-03-13 03:04:06'),
(46, 'LABP200017', 'LABP', 'Digital Thermostat', 18, 'R2', '00017', '2015-03-02', 'Auto Temperature Control', 'Active', '2026-03-13 03:06:40'),
(47, 'LABP300018', 'LABP', 'Solar Charge Controller', 21, 'R3', '00018', '2013-03-12', 'MPPT Charging System', 'In Production', '2026-03-13 03:07:13'),
(48, 'LABP200019', 'LABP', 'Battery Management System', 21, 'R2', '00019', '2016-03-12', 'Li-ion Protection Circuit', 'Active', '2026-03-13 03:07:37'),
(49, 'LABP200020', 'LABP', 'Smart Display Module', 2, 'R2', '00020', '2014-03-12', '7 inch Touch LCD', 'Active', '2026-03-13 03:08:03');

-- --------------------------------------------------------

--
-- Table structure for table `product_categories`
--

CREATE TABLE `product_categories` (
  `id` int(11) NOT NULL,
  `category_name` varchar(55) NOT NULL,
  `description` varchar(55) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_categories`
--

INSERT INTO `product_categories` (`id`, `category_name`, `description`, `created_at`) VALUES
(2, 'Electronic', 'Bulb', '2026-02-25 22:00:50'),
(15, 'Electrical', 'Switch', '2026-03-04 08:47:47'),
(16, 'Lighting', 'Bulbs and lighting equipment', '2026-03-09 19:38:01'),
(17, 'Electrical', 'Electrical devices', '2026-03-09 19:38:01'),
(18, 'Electronics', 'Electronic components', '2026-03-09 19:38:01'),
(19, 'Home Appliances', 'Home usage machines', '2026-03-09 19:38:01'),
(20, 'Industrial Machines', 'Factory machines', '2026-03-09 19:38:01'),
(21, 'Testing Instruments', 'Testing equipment', '2026-03-09 19:38:01'),
(22, 'Medical Devices', 'Hospital machines', '2026-03-09 19:38:01'),
(23, 'Power Tools', 'Electric tools', '2026-03-09 19:38:01'),
(24, 'Automotive Parts', 'Vehicle electronics', '2026-03-09 19:38:01'),
(25, 'Security Systems', 'Security equipment', '2026-03-09 19:38:01'),
(26, 'Networking Devices', 'Internet devices', '2026-03-09 19:38:01'),
(27, 'Kitchen Appliances', 'Kitchen machines', '2026-03-09 19:38:01'),
(28, 'Cooling Systems', 'Cooling equipment', '2026-03-09 19:38:01'),
(29, 'Heating Systems', 'Heating equipment', '2026-03-09 19:38:01'),
(30, 'Office Electronics', 'Office devices', '2026-03-09 19:38:01');

-- --------------------------------------------------------

--
-- Table structure for table `test_departments`
--

CREATE TABLE `test_departments` (
  `dept_id` int(11) NOT NULL,
  `test_type_id` int(11) NOT NULL,
  `dept_name` varchar(150) NOT NULL,
  `location` varchar(100) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `test_departments`
--

INSERT INTO `test_departments` (`dept_id`, `test_type_id`, `dept_name`, `location`, `created_at`) VALUES
(6, 9, 'Electical', 'Karachi', '2026-03-04 14:00:51'),
(7, 9, 'Electronic', 'Karachi', '2026-03-04 14:02:12'),
(8, 1, 'Electrical Testing Lab', 'Karachi', '2026-03-10 00:38:24'),
(9, 2, 'Thermal Testing Lab', 'Lahore', '2026-03-10 00:38:24'),
(10, 3, 'Durability Lab', 'Islamabad', '2026-03-10 00:38:24'),
(11, 4, 'Safety Inspection Lab', 'Karachi', '2026-03-10 00:38:24'),
(12, 5, 'Load Testing Center', 'Lahore', '2026-03-10 00:38:24'),
(13, 6, 'Noise Analysis Lab', 'Islamabad', '2026-03-10 00:38:24'),
(14, 7, 'Power Consumption Lab', 'Karachi', '2026-03-10 00:38:24'),
(15, 8, 'Water Resistance Lab', 'Lahore', '2026-03-10 00:38:24'),
(16, 9, 'Shock Testing Lab', 'Islamabad', '2026-03-10 00:38:24'),
(17, 10, 'Pressure Testing Lab', 'Karachi', '2026-03-10 00:38:24'),
(18, 11, 'Lighting Test Lab', 'Lahore', '2026-03-10 00:38:24'),
(19, 12, 'Cooling System Lab', 'Islamabad', '2026-03-10 00:38:24'),
(20, 13, 'Heating System Lab', 'Karachi', '2026-03-10 00:38:24'),
(21, 14, 'Battery Performance Lab', 'Lahore', '2026-03-10 00:38:24'),
(22, 15, 'Signal Testing Lab', 'Islamabad', '2026-03-10 00:38:24');

-- --------------------------------------------------------

--
-- Table structure for table `test_results`
--

CREATE TABLE `test_results` (
  `id` int(11) NOT NULL,
  `tester_id` int(11) NOT NULL,
  `test_id` char(12) DEFAULT NULL,
  `product_id` char(10) DEFAULT NULL,
  `test_type_id` int(11) DEFAULT NULL,
  `dept_id` int(11) DEFAULT NULL,
  `test_sequence` varchar(3) DEFAULT NULL,
  `test_date` date DEFAULT NULL,
  `criteria_used` longtext DEFAULT NULL,
  `observed_output` longtext DEFAULT NULL,
  `expected_output` longtext DEFAULT NULL,
  `result` varchar(50) DEFAULT 'pending',
  `remarks` longtext DEFAULT NULL,
  `next_action` varchar(50) DEFAULT 'send_to_CPRI',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `test_results`
--

INSERT INTO `test_results` (`id`, `tester_id`, `test_id`, `product_id`, `test_type_id`, `dept_id`, `test_sequence`, `test_date`, `criteria_used`, `observed_output`, `expected_output`, `result`, `remarks`, `next_action`, `created_at`) VALUES
(33, 0, 'T-LABP200020', 'LABP200020', 12, 12, '2nd', '2026-03-12', NULL, NULL, NULL, 'pending', NULL, 'send_to_CPRI', '2026-03-13 03:11:56'),
(34, 0, 'T-LABP200019', 'LABP200019', 16, 8, '3rd', '2026-03-12', NULL, NULL, NULL, 'pending', NULL, 'send_to_CPRI', '2026-03-13 03:12:13'),
(35, 0, 'T-LABP300018', 'LABP300018', 16, 13, '2nd', '2000-03-12', NULL, NULL, NULL, 'pending', NULL, 'send_to_CPRI', '2026-03-13 03:12:33'),
(36, 0, 'T-LABP200017', 'LABP200017', 20, 22, '1st', '2015-03-12', NULL, NULL, NULL, 'pending', NULL, 'send_to_CPRI', '2026-03-13 03:12:59'),
(37, 0, 'T-LABP200016', 'LABP200016', 24, 16, '2nd', '2008-03-12', NULL, NULL, NULL, 'pending', NULL, 'send_to_CPRI', '2026-03-13 03:13:20'),
(38, 0, 'T-LABP300015', 'LABP300015', 17, 9, '2nd', '2015-03-12', NULL, NULL, NULL, 'pending', NULL, 'send_to_CPRI', '2026-03-13 03:13:38'),
(39, 0, 'T-LABP200014', 'LABP200014', 19, 6, '1st', '2014-03-02', NULL, NULL, NULL, 'pending', NULL, 'send_to_CPRI', '2026-03-13 03:14:03'),
(40, 0, 'T-LABP300013', 'LABP300013', 13, 10, '3rd', '2014-05-01', NULL, NULL, NULL, 'pending', NULL, 'send_to_CPRI', '2026-03-13 03:14:31'),
(41, 0, 'T-LABP300011', 'LABP300011', 12, 13, '1st', '2018-12-16', NULL, NULL, NULL, 'pending', NULL, 'send_to_CPRI', '2026-03-13 03:15:10'),
(42, 0, 'T-LABP100007', 'LABP100007', 19, 14, '2nd', '2017-01-03', NULL, NULL, NULL, 'pending', NULL, 'send_to_CPRI', '2026-03-13 03:15:57');

-- --------------------------------------------------------

--
-- Table structure for table `test_types`
--

CREATE TABLE `test_types` (
  `test_type_id` int(11) NOT NULL,
  `test_type_name` varchar(150) NOT NULL,
  `test_code` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `applicable_to` text NOT NULL,
  `expected_output` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `test_types`
--

INSERT INTO `test_types` (`test_type_id`, `test_type_name`, `test_code`, `description`, `applicable_to`, `expected_output`, `created_at`) VALUES
(11, 'Heat Test', 'HT1002', 'Check heat resistance', 'Electronic Devices', 'No Overheating', '2026-03-09 19:38:13'),
(12, 'Durability Test', 'DT1003', 'Check life span', 'All Products', 'Long Life', '2026-03-09 19:38:13'),
(13, 'Safety Test', 'ST1004', 'Check safety standards', 'Home Appliances', 'Safe Operation', '2026-03-09 19:38:13'),
(14, 'Load Test', 'LT1005', 'Check load capacity', 'Machines', 'Stable Operation', '2026-03-09 19:38:13'),
(15, 'Noise Test', 'NT1006', 'Check noise level', 'Motors', 'Low Noise', '2026-03-09 19:38:13'),
(16, 'Power Test', 'PT1007', 'Check power consumption', 'Electrical Devices', 'Low Consumption', '2026-03-09 19:38:13'),
(17, 'Water Test', 'WT1008', 'Check water resistance', 'Outdoor Devices', 'No Damage', '2026-03-09 19:38:13'),
(18, 'Shock Test', 'SHT1009', 'Check shock resistance', 'Electronics', 'No Failure', '2026-03-09 19:38:13'),
(19, 'Pressure Test', 'PR1010', 'Check pressure tolerance', 'Machines', 'Stable Pressure', '2026-03-09 19:38:13'),
(20, 'Light Test', 'LT1011', 'Check lighting efficiency', 'Bulbs', 'Bright Output', '2026-03-09 19:38:13'),
(21, 'Cooling Test', 'CT1012', 'Check cooling system', 'Cooling Devices', 'Proper Cooling', '2026-03-09 19:38:13'),
(22, 'Heating Test', 'HT1013', 'Check heating system', 'Heaters', 'Stable Heat', '2026-03-09 19:38:13'),
(23, 'Battery Test', 'BT1014', 'Check battery performance', 'Battery Devices', 'Long Backup', '2026-03-09 19:38:13'),
(24, 'Signal Test', 'SG1015', 'Check signal strength', 'Networking Devices', 'Strong Signal', '2026-03-09 19:38:13');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` varchar(100) DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `email`, `password`, `phone`, `role`, `department`, `created_at`) VALUES
(2, 'Jawad Rao', 'jawad23@gmail.com', '1234', '03255745546', 'Admin', 'maths', '2026-02-25 18:17:40'),
(3, 'Ahmed Hassan', 'ahmedhassan@gmail.com', '12345', '03100113842', 'Admin', 'computer', '2026-02-25 18:18:46'),
(4, 'Ayan Shah', 'ayanshah@gmail.com', '1234', '031548711', 'Tester', 'Electic', '2026-03-04 13:44:01'),
(5, 'Salique', 'salique@gmail.com', '1122', '03023680154', 'CPRI', 'Computer', NULL),
(6, 'Mohsin Khan', 'mohsinkhan@gmail.com', '12345', '014571111', 'Manufacturer', 'Products', '2026-03-07 15:11:25'),
(7, 'Ali Raza', 'ali1@gmail.com', '12345', '03000000001', 'Tester', 'Electrical', '2026-03-10 00:37:48'),
(8, 'Ahmed Khan', 'ahmed2@gmail.com', '12345', '03000000002', 'Manufacturer', 'Production', '2026-03-10 00:37:48'),
(9, 'Sara Malik', 'sara3@gmail.com', '12345', '03000000003', 'CPRI', 'Inspection', '2026-03-10 00:37:48'),
(10, 'Usman Tariq', 'usman4@gmail.com', '12345', '03000000004', 'Tester', 'Electronics', '2026-03-10 00:37:48'),
(11, 'Bilal Ahmed', 'bilal5@gmail.com', '12345', '03000000005', 'Manufacturer', 'Products', '2026-03-10 00:37:48'),
(12, 'Fatima Noor', 'fatima6@gmail.com', '12345', '03000000006', 'Tester', 'Quality', '2026-03-10 00:37:48'),
(13, 'Hassan Raza', 'hassan7@gmail.com', '12345', '03000000007', 'Tester', 'Electrical', '2026-03-10 00:37:48'),
(14, 'Zain Malik', 'zain8@gmail.com', '12345', '03000000008', 'CPRI', 'Inspection', '2026-03-10 00:37:48');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_categories`
--
ALTER TABLE `product_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `test_departments`
--
ALTER TABLE `test_departments`
  ADD PRIMARY KEY (`dept_id`),
  ADD KEY `test_type_id` (`test_type_id`);

--
-- Indexes for table `test_results`
--
ALTER TABLE `test_results`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `test_types`
--
ALTER TABLE `test_types`
  ADD PRIMARY KEY (`test_type_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `product_categories`
--
ALTER TABLE `product_categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `test_departments`
--
ALTER TABLE `test_departments`
  MODIFY `dept_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `test_results`
--
ALTER TABLE `test_results`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `test_types`
--
ALTER TABLE `test_types`
  MODIFY `test_type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
