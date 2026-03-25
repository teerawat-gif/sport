-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 26, 2026 at 02:48 AM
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
-- Database: `db_sport`
--

-- --------------------------------------------------------

--
-- Table structure for table `borrow`
--

CREATE TABLE `borrow` (
  `borrowing` datetime NOT NULL DEFAULT current_timestamp(),
  `deadline` timestamp NOT NULL DEFAULT current_timestamp(),
  `night` timestamp NOT NULL DEFAULT current_timestamp(),
  `studentid` varchar(20) NOT NULL,
  `deviceid` int(6) NOT NULL,
  `officerid` varchar(7) NOT NULL,
  `photo` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `borrow`
--

INSERT INTO `borrow` (`borrowing`, `deadline`, `night`, `studentid`, `deviceid`, `officerid`, `photo`) VALUES
('2026-02-05 12:52:54', '2026-02-06 05:52:54', '2026-02-05 05:57:51', 'std26894', 2002, 'th12345', 'return_20260205_125751_6377.png'),
('2026-02-05 13:01:30', '2026-02-06 06:01:30', '2026-02-23 06:21:36', 'std11111', 2002, 'th12345', 'return_20260223_132136_3222.png'),
('2026-02-10 16:08:24', '2026-02-11 09:08:24', '2026-02-10 09:10:10', 'std27010', 2001, 'th26897', 'return_20260210_161010_4659.png');

-- --------------------------------------------------------

--
-- Table structure for table `equipment`
--

CREATE TABLE `equipment` (
  `deviceid` int(6) NOT NULL,
  `name` varchar(100) NOT NULL,
  `number` int(6) NOT NULL,
  `img` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `equipment`
--

INSERT INTO `equipment` (`deviceid`, `name`, `number`, `img`) VALUES
(2001, 'ฟุตซอล', 8, '1770714749_fu.png'),
(2002, 'แฮนด์บอล', 14, '1770224955_return_20260204_215903_1447.png'),
(2005, 'แชร์บอล', 5, '1770714039_1770224955_return_20260204_215903_1447.png');

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `officerid` varchar(20) NOT NULL,
  `prefix` varchar(10) NOT NULL,
  `name` varchar(50) NOT NULL,
  `lastname` varchar(50) NOT NULL,
  `username` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`officerid`, `prefix`, `name`, `lastname`, `username`, `password`) VALUES
('th26895', 'นาย', 'a', 'b', 'admin48', 'ba3253876aed6bc22d4a6ff53d8406c6ad864195ed144ab5c87621b6c233b548baeae6956df346ec8c17f5ea10f35ee3cbc514797ed7ddd3145464e2a0bab413'),
('th630021', 'นางสาว', 'ปรมา', 'มุณีส้อย', 'th630021', 'ba3253876aed6bc22d4a6ff53d8406c6ad864195ed144ab5c87621b6c233b548baeae6956df346ec8c17f5ea10f35ee3cbc514797ed7ddd3145464e2a0bab413');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `studentid` varchar(8) NOT NULL,
  `prefix` varchar(10) NOT NULL,
  `name` varchar(50) NOT NULL,
  `lastname` varchar(50) NOT NULL,
  `floor` varchar(50) NOT NULL,
  `branch` varchar(100) NOT NULL,
  `phone` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`studentid`, `prefix`, `name`, `lastname`, `floor`, `branch`, `phone`) VALUES
('std11111', 'นาย', 'a', 'b', 'ปวส.2/7', 'ท่องเที่ยว', '0101111111'),
('std26893', 'นาย', 'พัสสน', 'สุขเอียด', 'ปวส.2/7', 'เทคโนโลยีสารสนเทศ', '0123456789'),
('std26894', 'นาย', 'วีรวัฒน์', 'บุรีศรี', 'ปวส.2/7', 'เทคโนโลยีสารสนเทศ', '0789456123'),
('std26895', 'นาย', 'ธีรวัฒน์', 'จันทวาส', 'ปวส.2/7', 'เทคโนโลยีสารสนเทศ', '0147852369'),
('std27010', 'นาย', 'ชนนทร์', 'นวนท้วม', 'ปวช.2/1', 'คอมพิวเตอร์กราฟิก', '0942780062');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `equipment`
--
ALTER TABLE `equipment`
  ADD PRIMARY KEY (`deviceid`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`officerid`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`studentid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `equipment`
--
ALTER TABLE `equipment`
  MODIFY `deviceid` int(6) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26919;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
