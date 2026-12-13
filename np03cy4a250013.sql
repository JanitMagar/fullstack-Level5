-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 13, 2026 at 05:13 AM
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
-- Database: `np03cy4a250013`
--

-- --------------------------------------------------------

--
-- Table structure for table `Announcement`
--

CREATE TABLE `Announcement` (
  `AnnouncementID` int(11) NOT NULL,
  `Title` varchar(100) NOT NULL,
  `Message` text DEFAULT NULL,
  `PublishedAt` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Announcement`
--

INSERT INTO `Announcement` (`AnnouncementID`, `Title`, `Message`, `PublishedAt`) VALUES
(1, 'Study Tip', 'Study for 25 minutes, then rest for 5.', '2026-12-12 09:49:27');

-- --------------------------------------------------------

--
-- Table structure for table `Course`
--

CREATE TABLE `Course` (
  `CourseID` int(11) NOT NULL,
  `CourseName` varchar(100) NOT NULL,
  `Description` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Course`
--

INSERT INTO `Course` (`CourseID`, `CourseName`, `Description`) VALUES
(1, 'HTML', 'Learn HTML basics and build web pages'),
(2, 'CSS', 'Learn CSS styling, Flexbox and Grid'),
(3, 'Python', 'Learn Python programming and automation');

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
('C1', 'Sunita', 'Rai', 'Kathmandu'),
('C2', 'Rajan', 'Thapa', 'Pokhara');

-- --------------------------------------------------------

--
-- Table structure for table `CustomerPhone`
--

CREATE TABLE `CustomerPhone` (
  `Phone` varchar(15) NOT NULL,
  `CustomerID` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `CustomerPhone`
--

INSERT INTO `CustomerPhone` (`Phone`, `CustomerID`) VALUES
('9841000001', 'C1'),
('9862000002', 'C2');

-- --------------------------------------------------------

--
-- Table structure for table `LearningResource`
--

CREATE TABLE `LearningResource` (
  `ResourceID` int(11) NOT NULL,
  `Title` varchar(100) NOT NULL,
  `ResourceType` varchar(50) DEFAULT NULL,
  `URL` varchar(255) DEFAULT NULL,
  `ModuleID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `LearningResource`
--

INSERT INTO `LearningResource` (`ResourceID`, `Title`, `ResourceType`, `URL`, `ModuleID`) VALUES
(1, 'Video Lesson', 'Video', NULL, NULL),
(2, 'Audio Lesson', 'Audio', NULL, NULL),
(3, 'HTML Cheat Sheet', 'PDF', 'https://web.stanford.edu/group/csp/cs21/htmlcheatsheet.pdf', 1),
(4, 'CSS Cheat Sheet', 'PDF', 'https://web.stanford.edu/group/csp/cs21/csscheatsheet.pdf', 3),
(5, 'Python Cheat Sheet', 'PDF', 'https://realpython.com/cheatsheets/python/', 4);

-- --------------------------------------------------------

--
-- Table structure for table `Module`
--

CREATE TABLE `Module` (
  `ModuleID` int(11) NOT NULL,
  `ModuleName` varchar(100) NOT NULL,
  `Description` varchar(255) DEFAULT NULL,
  `CourseID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Module`
--

INSERT INTO `Module` (`ModuleID`, `ModuleName`, `Description`, `CourseID`) VALUES
(1, 'HTML Basics', 'Introduction to HTML', 1),
(2, 'HTML Forms', 'Learn HTML forms', 1),
(3, 'CSS Basics', 'Introduction to CSS styling', 2),
(4, 'Python Basics', 'Introduction to Python', 3);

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
(101, 'C1', 'P1'),
(102, 'C1', 'P2'),
(103, 'C2', 'P1');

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
('P1', 'Wireless Mouse', 850.00),
('P2', 'USB-C Cable', 350.00);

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
(9, 'Sticky Notes', 100.00, NULL),
(10, 'A4 Printer Paper', 650.00, NULL),
(11, 'Backpack', 2500.00, NULL),
(12, 'Coffee Mug', 300.00, NULL),
(13, 'Wireless Earbuds', 3200.00, NULL),
(14, 'Highlighter Set', 220.00, NULL),
(15, 'Phone Stand', 400.00, NULL),
(16, 'Jacket', 1200.00, NULL);

-- --------------------------------------------------------

--
-- Stand-in structure for view `SLRC_Course_Resources`
-- (See below for the actual view)
--
CREATE TABLE `SLRC_Course_Resources` (
`CourseName` varchar(100)
,`Title` varchar(100)
,`ResourceType` varchar(50)
);

-- --------------------------------------------------------

--
-- Table structure for table `Tutorial`
--

CREATE TABLE `Tutorial` (
  `TutorialID` int(11) NOT NULL,
  `TutorialTitle` varchar(100) NOT NULL,
  `TutorialURL` varchar(255) DEFAULT NULL,
  `CourseID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Tutorial`
--

INSERT INTO `Tutorial` (`TutorialID`, `TutorialTitle`, `TutorialURL`, `CourseID`) VALUES
(1, 'HTML5 Tutorial', NULL, 1),
(2, 'Web Development Tutorial', NULL, NULL),
(3, 'Python Tutorial', NULL, 3);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Announcement`
--
ALTER TABLE `Announcement`
  ADD PRIMARY KEY (`AnnouncementID`);

--
-- Indexes for table `Course`
--
ALTER TABLE `Course`
  ADD PRIMARY KEY (`CourseID`);

--
-- Indexes for table `Customer`
--
ALTER TABLE `Customer`
  ADD PRIMARY KEY (`CustomerID`);

--
-- Indexes for table `CustomerPhone`
--
ALTER TABLE `CustomerPhone`
  ADD PRIMARY KEY (`Phone`),
  ADD KEY `CustomerID` (`CustomerID`);

--
-- Indexes for table `LearningResource`
--
ALTER TABLE `LearningResource`
  ADD PRIMARY KEY (`ResourceID`),
  ADD KEY `ModuleID` (`ModuleID`);

--
-- Indexes for table `Module`
--
ALTER TABLE `Module`
  ADD PRIMARY KEY (`ModuleID`),
  ADD KEY `CourseID` (`CourseID`);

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
-- Indexes for table `Tutorial`
--
ALTER TABLE `Tutorial`
  ADD PRIMARY KEY (`TutorialID`),
  ADD KEY `CourseID` (`CourseID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Announcement`
--
ALTER TABLE `Announcement`
  MODIFY `AnnouncementID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `Course`
--
ALTER TABLE `Course`
  MODIFY `CourseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `LearningResource`
--
ALTER TABLE `LearningResource`
  MODIFY `ResourceID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `Module`
--
ALTER TABLE `Module`
  MODIFY `ModuleID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `Products`
--
ALTER TABLE `Products`
  MODIFY `ProductID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `Tutorial`
--
ALTER TABLE `Tutorial`
  MODIFY `TutorialID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

-- --------------------------------------------------------

--
-- Structure for view `SLRC_Course_Resources`
--
DROP TABLE IF EXISTS `SLRC_Course_Resources`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cy4a250013`@`localhost` SQL SECURITY DEFINER VIEW `SLRC_Course_Resources`  AS SELECT `c`.`CourseName` AS `CourseName`, `r`.`Title` AS `Title`, `r`.`ResourceType` AS `ResourceType` FROM ((`Course` `c` join `Module` `m` on(`c`.`CourseID` = `m`.`CourseID`)) join `LearningResource` `r` on(`m`.`ModuleID` = `r`.`ModuleID`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `CustomerPhone`
--
ALTER TABLE `CustomerPhone`
  ADD CONSTRAINT `CustomerPhone_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `Customer` (`CustomerID`);

--
-- Constraints for table `LearningResource`
--
ALTER TABLE `LearningResource`
  ADD CONSTRAINT `LearningResource_ibfk_1` FOREIGN KEY (`ModuleID`) REFERENCES `Module` (`ModuleID`);

--
-- Constraints for table `Module`
--
ALTER TABLE `Module`
  ADD CONSTRAINT `Module_ibfk_1` FOREIGN KEY (`CourseID`) REFERENCES `Course` (`CourseID`);

--
-- Constraints for table `Orders`
--
ALTER TABLE `Orders`
  ADD CONSTRAINT `Orders_ibfk_1` FOREIGN KEY (`CustomerID`) REFERENCES `Customer` (`CustomerID`),
  ADD CONSTRAINT `Orders_ibfk_2` FOREIGN KEY (`ProductID`) REFERENCES `Product` (`ProductID`);

--
-- Constraints for table `Tutorial`
--
ALTER TABLE `Tutorial`
  ADD CONSTRAINT `Tutorial_ibfk_1` FOREIGN KEY (`CourseID`) REFERENCES `Course` (`CourseID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
