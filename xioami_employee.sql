-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 09, 2024 at 06:36 PM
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
-- Database: `xioami`
--

-- --------------------------------------------------------

--
-- Table structure for table `xioami_employee`
--

CREATE TABLE `xioami_employee` (
  `name` varchar(30) NOT NULL,
  `emp_id` varchar(30) NOT NULL,
  `experience` varchar(10) NOT NULL,
  `designation` varchar(30) NOT NULL,
  `phone_number` varchar(20) NOT NULL,
  `present_address` varchar(30) NOT NULL,
  `personal_address` varchar(30) NOT NULL,
  `nid_number` varchar(20) NOT NULL,
  `bankaccount_number` varchar(20) NOT NULL,
  `working_department` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `xioami_employee`
--

INSERT INTO `xioami_employee` (`name`, `emp_id`, `experience`, `designation`, `phone_number`, `present_address`, `personal_address`, `nid_number`, `bankaccount_number`, `working_department`) VALUES
('Tuli', '89076', '2', 'HR', '088777', 'Dhaka', 'Dhaka', '87666', '70000', 'Human resource'),
('Deaul ', '09876', '3', 'Risk analysist', '56789543', 'Dhaka', 'Dhaka', '56789', '1234566', 'Analysist'),
('Tisha ', '23456', 'none', 'Intern', '12345678', 'Dhaka', 'Dhaka', '234567', '1234566', 'desing');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
