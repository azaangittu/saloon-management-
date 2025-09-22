-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 30, 2025 at 07:23 AM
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
-- Database: `salon_database`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `role` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `role`, `email`, `password`) VALUES
(1, 'Ubaid Sheikh', 'admin', 'admin@gmail.com', 'admin123@');

-- --------------------------------------------------------

--
-- Table structure for table `appointment`
--

CREATE TABLE `appointment` (
  `id` int(11) NOT NULL,
  `email` varchar(50) NOT NULL,
  `service` varchar(50) NOT NULL,
  `artist` varchar(50) NOT NULL,
  `date` date NOT NULL,
  `time` bigint(20) NOT NULL,
  `phoneno` bigint(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `appointment`
--

INSERT INTO `appointment` (`id`, `email`, `service`, `artist`, `date`, `time`, `phoneno`) VALUES
(3, 'kabeer@gmail.com', 'Professional Makeup', 'ashhad', '1970-01-01', 12, 869580438),
(4, 'kabeer@gmail.com', 'Manicure Pedicure', 'zaryan', '0000-00-00', 1, 987654678),
(5, 'kabeer@gmail.com', 'Body Treatment', 'umais', '0000-00-00', 12, 987654678),
(6, 'kabeer@gmail.com', 'Body Treatment', 'umais', '0000-00-00', 1, 987654678),
(7, 'aliabbas@gmail.com', 'Professional Makeup', 'ashhad', '0000-00-00', 1, 9864),
(8, 'aliabbas@gmail.com', 'Body Treatment', 'umais', '0000-00-00', 12, 987654678),
(9, 'aliabbas@gmail.com', 'Professional Makeup', 'ashhad', '0000-00-00', 1, 987654678),
(10, 'mustafa@gmail.com', 'Manicure Pedicure', 'zaryan', '0000-00-00', 1, 31989579),
(11, 'kabeer@gmail.com', 'Haircut & Coloring', 'manhab', '1970-01-01', 12, 9864);

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `dateofbirth` date NOT NULL,
  `role` varchar(20) NOT NULL,
  `username` varchar(20) NOT NULL,
  `password` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`id`, `name`, `email`, `dateofbirth`, `role`, `username`, `password`) VALUES
(6, 'ali abbas', 'aliabbas@gmail.com', '2009-02-09', 'customer', 'aliabbas', '12345678'),
(10, 'kabeer', 'kabeer@gmail.com', '2007-09-04', 'customer', 'kabeer khan', 'kabeer123@'),
(11, 'mustafa', 'mustafa@gmail.com', '2025-07-31', 'customer', 'mustafa malik', 'mustafa123@');

-- --------------------------------------------------------

--
-- Table structure for table `stuff`
--

CREATE TABLE `stuff` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `dateofbirth` date NOT NULL,
  `role` varchar(50) NOT NULL,
  `category` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stuff`
--

INSERT INTO `stuff` (`id`, `name`, `email`, `dateofbirth`, `role`, `category`, `username`, `password`) VALUES
(4, 'zaryan', 'zaryansheikh@gmail.com', '2025-07-05', 'stuff', 'Manicure Pedicure', 'zaryan1', 'zaryan123@'),
(5, 'umais', 'umais@gmail.com', '2011-03-21', 'stuff', 'Body Treatment', 'umais1', 'umais123@'),
(6, 'ashhad', 'ashhad@gmail.com', '2007-01-01', 'stuff', 'Professional Makeup', 'ashhad1', 'ahhad123@'),
(7, 'manhab', 'manhab@gmail.com', '2025-07-26', 'stuff', 'Haircut & Coloring', 'manhabkhan', 'manhab123@');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `appointment`
--
ALTER TABLE `appointment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stuff`
--
ALTER TABLE `stuff`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `appointment`
--
ALTER TABLE `appointment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `stuff`
--
ALTER TABLE `stuff`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
