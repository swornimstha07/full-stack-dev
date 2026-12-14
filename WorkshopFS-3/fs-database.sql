-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 14, 2026 at 04:37 AM
-- Server version: 11.8.6-MariaDB-5ubuntu0.1 from Ubuntu
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `np03cs4a250190`
--

-- --------------------------------------------------------

--
-- Table structure for table `Course`
--

CREATE TABLE `Course` (
  `CourseID` int(11) NOT NULL,
  `Title` varchar(100) NOT NULL,
  `Description` varchar(255) DEFAULT NULL,
  `Image` varchar(255) DEFAULT NULL,
  `Weeks` int(11) NOT NULL,
  `ModuleName` varchar(100) DEFAULT NULL,
  `LevelID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Course`
--

INSERT INTO `Course` (`CourseID`, `Title`, `Description`, `Image`, `Weeks`, `ModuleName`, `LevelID`) VALUES
(1, 'Web Development', 'Learn HTML and CSS.', 'https://i.pinimg.com/736x/d7/ac/e2/d7ace2e298d87898f9459a1c62637408.jpg', 6, 'HTML Basics', 1),
(2, 'Java', 'Learn classes and objects.', 'https://i.pinimg.com/1200x/e8/48/c0/e848c0a3366e0f1df2eda1bd4162c566.jpg', 8, 'Classes and Objects', 2),
(3, 'Maths', 'Practice logic and algebra.', 'https://i.pinimg.com/1200x/93/b8/03/93b8035a8e331c707943c171865cbb12.jpg', 5, 'Algebra', 1);

-- --------------------------------------------------------

--
-- Table structure for table `CourseLevel`
--

CREATE TABLE `CourseLevel` (
  `LevelID` int(11) NOT NULL,
  `LevelDifficulty` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `CourseLevel`
--

INSERT INTO `CourseLevel` (`LevelID`, `LevelDifficulty`) VALUES
(1, 'Beginner'),
(2, 'Intermediate');

-- --------------------------------------------------------

--
-- Stand-in structure for view `course_resources`
-- (See below for the actual view)
--
CREATE TABLE `course_resources` (
`CourseName` varchar(100)
,`ResourceTitle` varchar(100)
);

-- --------------------------------------------------------

--
-- Table structure for table `Customer`
--

CREATE TABLE `Customer` (
  `CustomerID` varchar(10) NOT NULL,
  `FirstName` varchar(50) NOT NULL,
  `LastName` varchar(50) NOT NULL,
  `CustomerCity` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Customer`
--

INSERT INTO `Customer` (`CustomerID`, `FirstName`, `LastName`, `CustomerCity`) VALUES
('101', 'Sunita', 'Rai', 'Kathmandu'),
('102', 'Rajan', 'Thapa', 'Pokhara'),
('103', 'Anisha', 'Gurung', 'Bhaktapur');

-- --------------------------------------------------------

--
-- Table structure for table `CustomerPhone`
--

CREATE TABLE `CustomerPhone` (
  `CustomerPhone` varchar(100) NOT NULL,
  `CustomerID` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `CustomerPhone`
--

INSERT INTO `CustomerPhone` (`CustomerPhone`, `CustomerID`) VALUES
('9841000001', '101'),
('9841000009', '101'),
('9862000002', '102');

-- --------------------------------------------------------

--
-- Stand-in structure for view `KathmanduOrders`
-- (See below for the actual view)
--
CREATE TABLE `KathmanduOrders` (
`FirstName` varchar(50)
,`LastName` varchar(50)
,`CustomerCity` varchar(50)
,`OrderID` int(11)
,`ProductName` varchar(100)
,`Price` decimal(10,2)
);

-- --------------------------------------------------------

--
-- Table structure for table `Orders`
--

CREATE TABLE `Orders` (
  `OrderID` int(11) NOT NULL,
  `CustomerID` varchar(10) NOT NULL,
  `ProductID` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Orders`
--

INSERT INTO `Orders` (`OrderID`, `CustomerID`, `ProductID`) VALUES
(1, '101', '1'),
(2, '101', '2'),
(3, '102', '1');

-- --------------------------------------------------------

--
-- Table structure for table `Product`
--

CREATE TABLE `Product` (
  `ProductID` varchar(10) NOT NULL,
  `ProductName` varchar(100) NOT NULL,
  `Price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Product`
--

INSERT INTO `Product` (`ProductID`, `ProductName`, `Price`) VALUES
('1', 'Wireless Mouse', 850.00),
('2', 'USB-C Cable', 350.00);

-- --------------------------------------------------------

--
-- Table structure for table `Products`
--

CREATE TABLE `Products` (
  `ProductID` int(11) NOT NULL,
  `ProductName` varchar(100) NOT NULL,
  `Price` decimal(10,2) NOT NULL,
  `ProductImage` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Products`
--

INSERT INTO `Products` (`ProductID`, `ProductName`, `Price`, `ProductImage`) VALUES
(1, 'Wireless Mouse', 850.00, NULL),
(2, 'USB-C Cable', 350.00, NULL),
(3, 'Notebook', 120.00, NULL),
(4, 'Water Bottle', 450.00, NULL),
(5, 'Desk Lamp', 1200.00, NULL),
(6, 'Mechanical Keyboard', 4500.00, NULL),
(7, 'Laptop Stand', 1800.00, NULL),
(8, 'Ballpoint Pens (Pack of 10)', 150.00, NULL),
(9, 'Sticky Notes', 90.00, NULL),
(10, 'A4 Printer Paper', 650.00, NULL),
(11, 'Backpack', 2500.00, NULL),
(12, 'Coffee Mug', 300.00, NULL),
(13, 'Wireless Earbuds', 3200.00, NULL),
(14, 'Highlighter Set', 220.00, NULL),
(15, 'Phone Stand', 400.00, NULL),
(19, 'Monitor', 20000.00, NULL),
(21, 'Mouse Pad', 2000.00, NULL),
(23, 'Web Cam', 1000.00, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `Resource`
--

CREATE TABLE `Resource` (
  `ResourceID` int(11) NOT NULL,
  `Title` varchar(100) NOT NULL,
  `Link` varchar(255) DEFAULT NULL,
  `CourseID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Resource`
--

INSERT INTO `Resource` (`ResourceID`, `Title`, `Link`, `CourseID`) VALUES
(1, 'HTML Reference', 'https://www.w3schools.com/html/', 1),
(2, 'CSS Layout Guide', 'https://www.w3schools.com/css/', 1),
(3, 'Flexbox Froggy', 'https://www.w3schools.com/css/css3_flexbox.asp', 1),
(4, 'Java Cheat Sheet', 'https://www.w3schools.com/java/', 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Course`
--
ALTER TABLE `Course`
  ADD PRIMARY KEY (`CourseID`),
  ADD KEY `LevelID` (`LevelID`);

--
-- Indexes for table `CourseLevel`
--
ALTER TABLE `CourseLevel`
  ADD PRIMARY KEY (`LevelID`);

--
-- Indexes for table `Customer`
--
ALTER TABLE `Customer`
  ADD PRIMARY KEY (`CustomerID`);

--
-- Indexes for table `CustomerPhone`
--
ALTER TABLE `CustomerPhone`
  ADD PRIMARY KEY (`CustomerPhone`),
  ADD KEY `CustomerID` (`CustomerID`);

--
-- Indexes for table `Orders`
--
ALTER TABLE `Orders`
  ADD PRIMARY KEY (`OrderID`),
  ADD KEY `CustomerID` (`CustomerID`),
  ADD KEY `ProductID` (`ProductID`);

--
-- Indexes for table `Product`
--
ALTER TABLE `Product`
  ADD PRIMARY KEY (`ProductID`);

--
-- Indexes for table `Products`
--
ALTER TABLE `Products`
  ADD PRIMARY KEY (`ProductID`);

--
-- Indexes for table `Resource`
--
ALTER TABLE `Resource`
  ADD PRIMARY KEY (`ResourceID`),
  ADD KEY `CourseID` (`CourseID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Course`
--
ALTER TABLE `Course`
  MODIFY `CourseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `CourseLevel`
--
ALTER TABLE `CourseLevel`
  MODIFY `LevelID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `Products`
--
ALTER TABLE `Products`
  MODIFY `ProductID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `Resource`
--
ALTER TABLE `Resource`
  MODIFY `ResourceID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

-- --------------------------------------------------------

--
-- Structure for view `course_resources`
--
DROP TABLE IF EXISTS `course_resources`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250190`@`localhost` SQL SECURITY DEFINER VIEW `course_resources`  AS SELECT `Course`.`Title` AS `CourseName`, `Resource`.`Title` AS `ResourceTitle` FROM (`Course` join `Resource` on(`Course`.`CourseID` = `Resource`.`CourseID`)) ;

-- --------------------------------------------------------

--
-- Structure for view `KathmanduOrders`
--
DROP TABLE IF EXISTS `KathmanduOrders`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250190`@`localhost` SQL SECURITY DEFINER VIEW `KathmanduOrders`  AS SELECT `Customer`.`FirstName` AS `FirstName`, `Customer`.`LastName` AS `LastName`, `Customer`.`CustomerCity` AS `CustomerCity`, `Orders`.`OrderID` AS `OrderID`, `Product`.`ProductName` AS `ProductName`, `Product`.`Price` AS `Price` FROM ((`Customer` join `Orders` on(`Customer`.`CustomerID` = `Orders`.`CustomerID`)) join `Product` on(`Orders`.`ProductID` = `Product`.`ProductID`)) WHERE `Customer`.`CustomerCity` = 'Kathmandu' ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Course`
--
ALTER TABLE `Course`
  ADD CONSTRAINT `Course_ibfk_1` FOREIGN KEY (`LevelID`) REFERENCES `CourseLevel` (`LevelID`);

--
-- Constraints for table `CustomerPhone`
--
ALTER TABLE `CustomerPhone`
  ADD CONSTRAINT `CustomerPhone_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `Customer` (`CustomerID`);

--
-- Constraints for table `Orders`
--
ALTER TABLE `Orders`
  ADD CONSTRAINT `Orders_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `Customer` (`CustomerID`),
  ADD CONSTRAINT `Orders_ibfk_2` FOREIGN KEY (`ProductID`) REFERENCES `Product` (`ProductID`);

--
-- Constraints for table `Resource`
--
ALTER TABLE `Resource`
  ADD CONSTRAINT `Resource_ibfk_1` FOREIGN KEY (`CourseID`) REFERENCES `Course` (`CourseID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
