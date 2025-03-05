-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 03, 2024 at 03:16 AM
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
-- Database: `meditrackdatabase`
--

-- --------------------------------------------------------

--
-- Table structure for table `company_partener`
--

CREATE TABLE `company_partener` (
  `CID` int(11) NOT NULL,
  `Name` varchar(200) NOT NULL,
  `UserName` varchar(200) NOT NULL,
  `Password` varchar(200) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Phone` varchar(15) NOT NULL,
  `Address` varchar(400) NOT NULL,
  `IsActive` tinyint(4) NOT NULL,
  `Picture` varchar(2000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `company_partener`
--

INSERT INTO `company_partener` (`CID`, `Name`, `UserName`, `Password`, `Email`, `Phone`, `Address`, `IsActive`, `Picture`) VALUES
(0, '[value-2]', '[value-3]', '[value-4]', '[value-5]', '[value-6]', '[value-7]', 0, '[value-9]'),
(1, 'Diar Develpoments', 'DiarDevelopments', 'Diar@12345', 'diar@gmail.com', '01024955975', '15 naser city, cairo', 1, ''),
(2, 'SILVER SKY TRAVEL', 'SilverSkyTravel', 'silver@12345', 'silversky@gmail.com', '01147414433', 'giza', 1, ''),
(3, 'ELRAHAFTOURS', 'Elrahaftours', 'elrahaf@12345', 'elrahaf@gmail.com', '012577789645', '20 new cairo', 1, ''),
(4, 'ELBORG', 'Elborg', 'elborg@12345', 'elborg@gmail.com', '01024578175', '20 shobra', 1, '');

-- --------------------------------------------------------

--
-- Table structure for table `diagnosis`
--

CREATE TABLE `diagnosis` (
  `PID` int(100) NOT NULL,
  `MPID` int(100) NOT NULL,
  `DID` int(100) NOT NULL,
  `Title` varchar(200) NOT NULL,
  `DateTime` datetime NOT NULL,
  `Description` varchar(300) NOT NULL,
  `Type` varchar(200) NOT NULL,
  `Medical` varchar(200) NOT NULL,
  `Photopath` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `doctor`
--

CREATE TABLE `doctor` (
  `DID` int(100) NOT NULL,
  `Name` varchar(150) NOT NULL,
  `Picture` varchar(2000) DEFAULT NULL,
  `Phone` varchar(150) NOT NULL,
  `Specialist` varchar(100) NOT NULL,
  `StartShiftTime` int(10) NOT NULL,
  `EndShiftTime` int(10) NOT NULL,
  `MPID` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lap_diagnosis`
--

CREATE TABLE `lap_diagnosis` (
  `PID` int(100) NOT NULL,
  `MPID` int(100) NOT NULL,
  `Title` varchar(200) NOT NULL,
  `DateTime` datetime NOT NULL,
  `Description` varchar(300) NOT NULL,
  `Type` varchar(150) NOT NULL,
  `PhotoPath` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `medical`
--

CREATE TABLE `medical` (
  `MID` int(100) NOT NULL,
  `Name` varchar(150) NOT NULL,
  `DateTime` datetime NOT NULL,
  `MPID` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `medical_partener`
--

CREATE TABLE `medical_partener` (
  `MPID` int(11) NOT NULL,
  `Type` varchar(100) NOT NULL,
  `Name` varchar(150) NOT NULL,
  `UserName` varchar(100) NOT NULL,
  `Password` varchar(100) NOT NULL,
  `picture` varchar(2000) NOT NULL,
  `Email` varchar(150) NOT NULL,
  `Phone` varchar(100) NOT NULL,
  `Address` varchar(200) NOT NULL,
  `IsActive` tinyint(4) NOT NULL,
  `About` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medical_partener`
--

INSERT INTO `medical_partener` (`MPID`, `Type`, `Name`, `UserName`, `Password`, `picture`, `Email`, `Phone`, `Address`, `IsActive`, `About`) VALUES
(1, 'H', 'El Mogawlen El Arab', 'ElmogawlenElarab', 'elmogaelen@12345', '', 'elmogaelen@gmail.com', '01524786482', '20 abo elsoud', 1, 'Andalusia Maadi Hospital is a first-class private hospital located in the heart of Cairo. The hospital provides world-class medical care in uugu hio hiia state-of-the-art facility. Services provided at Andalusia Maadi Hospital include general surgery, orthopedics...'),
(2, 'H', 'Elganzory', 'Elganzory', 'Elganzory@12345', '', 'Elganzory@gmail.com', '01033578452', '22 ahmed fahmy, cairo', 1, 'Dar Al Fouad Hospital is a general hospital in Giza, Egypt. Founded in 1957 by Dr. Muhammad Abu Al-Futouh. The hospital has 350 beds ,  wdqfqf fq wrqrqrorthopedics,eeqweq…. mefkeqlpqowmf wudh qo 23874q idf iedsb sbs top topd medical staff, whicd medical staff, whic d medical staff, whic'),
(3, 'P', 'ElEzaby', 'ElEzaby', 'ElEzaby@12345', '', 'ElEzaby@gmail.com', '01047598452', '40 asmaa fahmy, cairo', 1, 'The objectives of Alpha Laboratories are to provide high-quality medical service to participate in improving the public health of society by providing advanced laboratory medical services using modern technologies to help in early detection of diseases to prevent their occurrence and to deal with chronic diseases, taking into account the speed of providing these services in time. What is required, especially in cases...'),
(4, 'P', 'Seif', 'Seif', 'Seif@12345', '', 'Seif@gmail.com', '01124756452', '33 talat harb, cairo', 1, 'We take pride in our constant commitment to excellence, and always strive to achieve accurate and reliable results. Equipped with the latest technology and a team of experienced professionals to maintain the highest quality standards, we ensure that our services will meet and exceed your expectations.'),
(5, 'L', 'ELMOKTABER', 'Elmoktaber', 'Elmoktaber@12345', '', 'Elmoktaber@gmail.com', '0117425452', '1 masged elmostafa, cairo', 1, 'Providing excellent health care services to the public, hospitals, and health insurance companies thr\r\n\r\nWelcome to Misr Pharmacies Our Mission and Vision: 1. Mission Our mission is to take care of our valued customers in an atmosphere of professionalism and respect by providing them with expert advice, high quality services and an unforgettable experience '),
(6, 'L', 'Maamal', 'Maamal', 'Maamal@12345', '', 'Maamal@gmail.com', '0117445452', '18 masged elmostafa, cairo', 1, 'One of the nation’s leading retail pharmacies; providing all you need of health and beauty products.Providing excellent health care services to the public, hospitals, and health insurance companies thr\r\n\r\nWelcome to Misr Pharmacies Our Mission and Vision: 1. Mission Our mission is to take care of our valued customers in an atmosphere of professionalism and respect by providing them with expert advice, high quality services and an unforgettable experience');

-- --------------------------------------------------------

--
-- Table structure for table `patient`
--

CREATE TABLE `patient` (
  `PID` int(100) NOT NULL,
  `NationalID` int(14) NOT NULL,
  `Name` varchar(200) NOT NULL,
  `Phone` varchar(100) NOT NULL,
  `Email` varchar(150) NOT NULL,
  `Password` varchar(100) NOT NULL,
  `BrithDate` datetime NOT NULL,
  `Address` varchar(150) NOT NULL,
  `Tall` int(10) NOT NULL,
  `Weight` int(10) NOT NULL,
  `AboutMe` varchar(300) NOT NULL,
  `BloodType` varchar(10) NOT NULL,
  `Picture` varchar(2000) NOT NULL,
  `Gender` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patient`
--

INSERT INTO `patient` (`PID`, `NationalID`, `Name`, `Phone`, `Email`, `Password`, `BrithDate`, `Address`, `Tall`, `Weight`, `AboutMe`, `BloodType`, `Picture`, `Gender`) VALUES
(1, 2147483647, 'fatma mostafa', '01033302469', 'famo0801@gmail.com', 'fatma@12345', '0000-00-00 00:00:00', '15 abu elsoud ali', 152, 55, 'jhdths jheyujd yustyghe uherm oijfr poiu', 'A+', '', 'Female'),
(2, 2147483647, 'Adham Hasan', '010478514568', 'Adham@gmail.com', 'Adham@12345', '0000-00-00 00:00:00', 'giza', 165, 70, 'jhdths jhehgdhj opkwjum iuyebgdhenij kuyjtsvewbgdu', 'AB', '', 'Male');

-- --------------------------------------------------------

--
-- Table structure for table `patient_insurance`
--

CREATE TABLE `patient_insurance` (
  `PID` int(11) NOT NULL,
  `CID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `company_partener`
--
ALTER TABLE `company_partener`
  ADD PRIMARY KEY (`CID`);

--
-- Indexes for table `diagnosis`
--
ALTER TABLE `diagnosis`
  ADD PRIMARY KEY (`PID`,`DateTime`),
  ADD KEY `MPID` (`MPID`),
  ADD KEY `DID` (`DID`);

--
-- Indexes for table `doctor`
--
ALTER TABLE `doctor`
  ADD PRIMARY KEY (`DID`),
  ADD KEY `MPID` (`MPID`);

--
-- Indexes for table `lap_diagnosis`
--
ALTER TABLE `lap_diagnosis`
  ADD PRIMARY KEY (`PID`,`DateTime`),
  ADD KEY `MPID` (`MPID`);

--
-- Indexes for table `medical`
--
ALTER TABLE `medical`
  ADD PRIMARY KEY (`MID`),
  ADD KEY `MPID` (`MPID`);

--
-- Indexes for table `medical_partener`
--
ALTER TABLE `medical_partener`
  ADD PRIMARY KEY (`MPID`);

--
-- Indexes for table `patient`
--
ALTER TABLE `patient`
  ADD PRIMARY KEY (`PID`);

--
-- Indexes for table `patient_insurance`
--
ALTER TABLE `patient_insurance`
  ADD PRIMARY KEY (`PID`,`CID`),
  ADD KEY `CID` (`CID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `doctor`
--
ALTER TABLE `doctor`
  MODIFY `DID` int(100) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `medical`
--
ALTER TABLE `medical`
  MODIFY `MID` int(100) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `patient`
--
ALTER TABLE `patient`
  MODIFY `PID` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `diagnosis`
--
ALTER TABLE `diagnosis`
  ADD CONSTRAINT `diagnosis_ibfk_1` FOREIGN KEY (`PID`) REFERENCES `patient` (`PID`),
  ADD CONSTRAINT `diagnosis_ibfk_2` FOREIGN KEY (`MPID`) REFERENCES `medical_partener` (`MPID`),
  ADD CONSTRAINT `diagnosis_ibfk_3` FOREIGN KEY (`DID`) REFERENCES `doctor` (`DID`);

--
-- Constraints for table `doctor`
--
ALTER TABLE `doctor`
  ADD CONSTRAINT `doctor_ibfk_1` FOREIGN KEY (`MPID`) REFERENCES `medical_partener` (`MPID`);

--
-- Constraints for table `lap_diagnosis`
--
ALTER TABLE `lap_diagnosis`
  ADD CONSTRAINT `lap_diagnosis_ibfk_1` FOREIGN KEY (`PID`) REFERENCES `patient` (`PID`),
  ADD CONSTRAINT `lap_diagnosis_ibfk_2` FOREIGN KEY (`MPID`) REFERENCES `medical_partener` (`MPID`);

--
-- Constraints for table `medical`
--
ALTER TABLE `medical`
  ADD CONSTRAINT `medical_ibfk_1` FOREIGN KEY (`MPID`) REFERENCES `medical_partener` (`MPID`);

--
-- Constraints for table `patient_insurance`
--
ALTER TABLE `patient_insurance`
  ADD CONSTRAINT `patient_insurance_ibfk_1` FOREIGN KEY (`CID`) REFERENCES `company_partener` (`CID`),
  ADD CONSTRAINT `patient_insurance_ibfk_2` FOREIGN KEY (`PID`) REFERENCES `patient` (`PID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
