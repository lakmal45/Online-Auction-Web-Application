-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 05, 2024 at 07:10 AM
-- Server version: 8.0.36
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bidzonedb`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `AdminID` int NOT NULL,
  `Username` varchar(50) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Address` varchar(255) DEFAULT NULL,
  `Password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`AdminID`, `Username`, `Email`, `Address`, `Password`) VALUES
(1, 'admin', 'admin@gmail.com', 'colombo', '12345');

-- --------------------------------------------------------

--
-- Table structure for table `cameras`
--

CREATE TABLE `cameras` (
  `CameraID` int NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Brand` varchar(50) NOT NULL,
  `ItemCondition` varchar(20) NOT NULL,
  `Color` varchar(30) DEFAULT NULL,
  `Description` text,
  `TimeRange` varchar(50) DEFAULT NULL,
  `StartPrice` decimal(10,2) NOT NULL,
  `BidPrice` decimal(10,2) DEFAULT NULL,
  `ImagePath` varchar(255) DEFAULT NULL,
  `SellerID` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `cameras`
--

INSERT INTO `cameras` (`CameraID`, `Name`, `Brand`, `ItemCondition`, `Color`, `Description`, `TimeRange`, `StartPrice`, `BidPrice`, `ImagePath`, `SellerID`) VALUES
(1, 'Canon EOS R6', 'Canon', 'New', 'Black', 'The Canon EOS R6 is a versatile full-frame mirrorless camera, offering high-speed shooting, impressive image quality, and 4K video recording.', '20', 2499.99, 0.00, 'img/c1.jpg', 1),
(2, 'Nikon D850', 'Nikon', 'Used', 'Black', 'Nikon D850 is a high-resolution DSLR with excellent dynamic range, perfect for professional photographers who need top-tier image quality.', '15', 1999.99, 0.00, 'img/c2.jpg', 4),
(3, 'Sony Alpha A7 III', 'Sony', 'New', 'Black', 'Sony Alpha A7 III is a well-rounded full-frame mirrorless camera, offering excellent autofocus, high ISO performance, and 4K video capabilities.', '18', 1998.00, 0.00, 'img/c3.jpg', 4),
(4, 'GoPro HERO9 Black', 'GoPro', 'Refurbished', 'Black', 'GoPro HERO9 Black offers stunning 5K video recording, 20MP photos, and HyperSmooth 3.0 stabilization for action and adventure enthusiasts.', '14', 399.99, 0.00, 'img/c4.jpg', 2),
(5, 'Fujifilm X-T4', 'Fujifilm', 'New', 'Silver', 'The Fujifilm X-T4 combines exceptional photo and video capabilities, making it a great choice for hybrid shooters who need versatility and quality.', '12', 1699.99, 0.00, 'img/c5.jpg', 5),
(6, 'Panasonic Lumix GH5', 'Panasonic', 'Used', 'Black', 'Panasonic Lumix GH5 is a popular choice among videographers, offering advanced video features, 4K recording, and great in-body stabilization.', '16', 1299.99, 0.00, 'img/c6.jpg', 6);

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(100) NOT NULL,
  `message` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id`, `name`, `email`, `subject`, `message`) VALUES
(6, 'vihal', 'vihal123@gmail.com', 'Membership', 'i want to membership this web page');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `laptops`
--

CREATE TABLE `laptops` (
  `LaptopID` int NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Brand` varchar(50) NOT NULL,
  `ItemCondition` varchar(20) NOT NULL,
  `Color` varchar(30) DEFAULT NULL,
  `Description` text,
  `TimeRange` varchar(50) DEFAULT NULL,
  `StartPrice` decimal(10,2) NOT NULL,
  `BidPrice` decimal(10,2) DEFAULT NULL,
  `ImagePath` varchar(255) DEFAULT NULL,
  `SellerID` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `laptops`
--

INSERT INTO `laptops` (`LaptopID`, `Name`, `Brand`, `ItemCondition`, `Color`, `Description`, `TimeRange`, `StartPrice`, `BidPrice`, `ImagePath`, `SellerID`) VALUES
(1, 'MacBook Pro 16', 'Apple', 'New', 'Space Gray', 'The MacBook Pro 16 delivers unmatched performance with M1 Pro chip, stunning display, and exceptional battery life, ideal for professionals and creatives.', '20', 2499.99, 0.00, 'img/l1.jpg', 4),
(2, 'XPS 13', 'Dell', 'Used', 'Silver', 'Dell XPS 13 features a compact design, powerful performance, and an edge-to-edge display, perfect for professionals and students needing a portable laptop.', '15', 899.99, 0.00, 'img/l2.jpg', 4),
(3, 'ThinkPad X1 Carbon', 'Lenovo', 'Refurbished', 'Black', 'The Lenovo ThinkPad X1 Carbon is a lightweight, durable laptop offering exceptional keyboard experience and strong performance, ideal for business and professional use.', '18', 1099.99, 0.00, 'img/l3.jpg', 1),
(5, 'Spectre x360', 'HP', 'New', 'Nightfall Black', 'HP Spectre x360 combines a sleek design, convertible functionality, and impressive performance, making it ideal for productivity and entertainment on the go.', '14', 1299.99, 0.00, 'img/l5.jpg', 5);

-- --------------------------------------------------------

--
-- Table structure for table `laptop_accessories`
--

CREATE TABLE `laptop_accessories` (
  `AccessoryID` int NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Brand` varchar(50) NOT NULL,
  `ItemCondition` varchar(20) NOT NULL,
  `Color` varchar(30) DEFAULT NULL,
  `Description` text,
  `TimeRange` varchar(50) DEFAULT NULL,
  `StartPrice` decimal(10,2) NOT NULL,
  `BidPrice` decimal(10,2) DEFAULT NULL,
  `ImagePath` varchar(255) DEFAULT NULL,
  `SellerID` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `laptop_accessories`
--

INSERT INTO `laptop_accessories` (`AccessoryID`, `Name`, `Brand`, `ItemCondition`, `Color`, `Description`, `TimeRange`, `StartPrice`, `BidPrice`, `ImagePath`, `SellerID`) VALUES
(1, 'Wireless Mouse M510', 'Logitech', 'New', 'Black', 'The Logitech M510 is a comfortable, full-size wireless mouse offering smooth navigation, precision, and long battery life, ideal for work and play.', '20', 29.99, 0.00, 'img/a1.jpg', 1),
(2, 'XPS Backpack', 'Dell', 'Used', 'Gray', 'Dell XPS Backpack is a sleek, stylish, and functional accessory designed to protect your laptop and accessories during daily commutes and travel.', '15', 49.99, 0.00, 'img/a2.jpg', 2),
(3, 'USB-C Hub', 'Anker', 'New', 'Silver', 'Anker USB-C Hub expands your laptop connectivity with extra ports, including HDMI, USB, and Ethernet, perfect for work, presentations, and multitasking.', '18', 39.99, 0.00, 'img/a3.jpg', 5),
(5, 'Surface Pen', 'Microsoft', 'New', 'Platinum', 'The Microsoft Surface Pen delivers precise writing, drawing, and annotation capabilities, perfect for creative professionals and students using Surface devices.', '12', 99.99, 0.00, 'img/a5.jpg', 4),
(6, 'Magic Keyboard', 'Apple', 'Used', 'White', 'Apple Magic Keyboard provides a comfortable typing experience, sleek design, and reliable performance, ideal for enhancing your MacBook or iPad setup.', '16', 119.99, 100.00, 'img/a6.jpg', 5);

-- --------------------------------------------------------

--
-- Table structure for table `phones`
--

CREATE TABLE `phones` (
  `PhoneID` int NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Brand` varchar(50) NOT NULL,
  `ItemCondition` varchar(20) NOT NULL,
  `Color` varchar(30) DEFAULT NULL,
  `Description` text,
  `TimeRange` varchar(50) DEFAULT NULL,
  `StartPrice` decimal(10,2) NOT NULL,
  `BidPrice` decimal(10,2) DEFAULT NULL,
  `ImagePath` varchar(255) DEFAULT NULL,
  `SellerID` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `phones`
--

INSERT INTO `phones` (`PhoneID`, `Name`, `Brand`, `ItemCondition`, `Color`, `Description`, `TimeRange`, `StartPrice`, `BidPrice`, `ImagePath`, `SellerID`) VALUES
(1, 'Galaxy S22', 'Samsung', 'New', 'Phantom white ba', 'The Samsung Galaxy S22 offers a stunning display, powerful performance, and advanced camera technology, perfect for everyday use and gaming.', '15', 799.99, 0.00, 'img/1.jpg', 1),
(2, 'iPhone 13 Pro', 'Apple', 'Used', 'Graphite', 'The iPhone 13 Pro features a sleek design, excellent performance, and a powerful camera system, ideal for photography and daily multitasking needs.', '10', 699.99, 117.00, 'img/2.jpg', 1),
(3, 'Pixel 7', 'Google', 'Refurbished', 'Stormy Black', 'Google Pixel 7 is known for its clean software experience, great camera quality, and fast performance, suitable for photography enthusiasts and tech lovers.', '20', 599.99, 122.00, 'img/3.jpg', 6),
(4, 'OnePlus 10T', 'OnePlus', 'New', 'Emerald Forest', 'The OnePlus 10T combines top-notch performance, smooth software, and rapid charging capabilities, perfect for gamers and users needing quick, reliable performance.', '12', 649.99, 0.00, 'img/4.jpg', 5),
(5, 'Moto G Power', 'Motorola', 'Used', 'Dark Blue', 'Motorola Moto G Power offers long battery life, a decent display, and reliable performance, suitable for budget-conscious users seeking a dependable daily driver.', '18', 199.99, 0.00, 'img/5.jpg', 4),
(6, 'Xperia 5 III', 'Sony', 'New', 'Green', 'Sony Xperia 5 III provides an exceptional display, versatile camera setup, and powerful performance, ideal for multimedia enthusiasts and everyday smartphone use.', '14', 899.99, 0.00, 'img/6.jpg', 4);

-- --------------------------------------------------------

--
-- Table structure for table `processor`
--

CREATE TABLE `processor` (
  `ProcessorID` int NOT NULL,
  `Username` varchar(50) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Address` varchar(255) DEFAULT NULL,
  `Password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `processor`
--

INSERT INTO `processor` (`ProcessorID`, `Username`, `Email`, `Address`, `Password`) VALUES
(1, 'nipuna', 'nipuna@gmail.com', 'gampaha', '12345');

-- --------------------------------------------------------

--
-- Table structure for table `purchases`
--

CREATE TABLE `purchases` (
  `PurchaseID` int NOT NULL,
  `ProductName` varchar(100) NOT NULL,
  `PurchasePrice` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `purchases`
--

INSERT INTO `purchases` (`PurchaseID`, `ProductName`, `PurchasePrice`) VALUES
(1, 'Magic Keyboard', 130.00),
(2, 'Canon EOS R6', 2499.99),
(3, 'MacBook Pro 16', 2499.99),
(4, 'Galaxy S22', 799.99);

-- --------------------------------------------------------

--
-- Table structure for table `sellers`
--

CREATE TABLE `sellers` (
  `SellerID` int NOT NULL,
  `Username` varchar(50) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Address` varchar(255) DEFAULT NULL,
  `Password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `sellers`
--

INSERT INTO `sellers` (`SellerID`, `Username`, `Email`, `Address`, `Password`) VALUES
(1, 'Nimal Perera', 'nimal@gmail.com', '123 Galle Road, Colombo 03, Sri Lanka', '12345'),
(2, 'Kumari Jayasinghe', 'kumari@gmail.com', '456 Kandy Road, Kandy, Sri Lanka', '12345'),
(3, 'Sunil Fernando', 'sunil@gmail.com', '789 Beach Road, Galle, Sri Lanka', '12345'),
(4, 'Chamara Silva', 'chamara@gmail.com', '101 Temple Road, Negombo, Sri Lanka', '12345'),
(5, 'Dilini Ratnayake', 'dilini@gmail.com', '202 Lake Drive, Nuwara Eliya, Sri Lanka', '12345'),
(6, 'Rohan Abeysekera', 'rohan@gmail.com', '303 High Street, Jaffna, Sri Lanka', '12345');

-- --------------------------------------------------------

--
-- Table structure for table `speakers`
--

CREATE TABLE `speakers` (
  `SpeakerID` int NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Brand` varchar(50) NOT NULL,
  `ItemCondition` varchar(20) NOT NULL,
  `Color` varchar(30) DEFAULT NULL,
  `Description` text,
  `TimeRange` varchar(50) DEFAULT NULL,
  `StartPrice` decimal(10,2) NOT NULL,
  `BidPrice` decimal(10,2) DEFAULT NULL,
  `ImagePath` varchar(255) DEFAULT NULL,
  `SellerID` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `speakers`
--

INSERT INTO `speakers` (`SpeakerID`, `Name`, `Brand`, `ItemCondition`, `Color`, `Description`, `TimeRange`, `StartPrice`, `BidPrice`, `ImagePath`, `SellerID`) VALUES
(2, 'Flip 6', 'JBL', 'Used', 'Red', 'JBL Flip 6 is a waterproof, compact speaker with powerful sound and deep bass, ideal for outdoor adventures and poolside entertainment.', '15', 99.99, 0.00, 'img/s2.jpg', 2),
(4, 'SRS-XB43', 'Sony', 'Refurbished', 'Black', 'Sony SRS-XB43 delivers powerful sound, extra bass, and party lights, making it ideal for lively gatherings and immersive music experiences.', '14', 199.99, 0.00, 'img/s4.jpg', 3),
(5, 'Soundcore Motion+', 'Anker', 'New', 'Blue', 'Anker Soundcore Motion+ features Hi-Res audio, extended bass, and a durable design, perfect for high-quality sound in any setting.', '12', 79.99, 0.00, 'img/s5.jpg', 6),
(6, 'Boom 3', 'Ultimate Ears', 'Used', 'Purple', 'Ultimate Ears Boom 3 is a waterproof, shockproof speaker with bold sound, deep bass, and a portable design, perfect for on-the-go music lovers.', '16', 149.99, 0.00, 'img/s6.jpg', 4),
(7, 'HomePod Mini', 'Apple', 'New', 'White', 'Apple HomePod Mini provides excellent sound quality, seamless integration with Apple devices, and a sleek design, making it perfect for smart home setups.', '18', 129.99, 0.00, 'img/s3.jpg', 2);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `address` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `address`, `password`) VALUES
(2, 'sahan', 'sahan@gmail.com', 'horana', '12345'),
(3, 'sachini', 'sachini@gmail.com', 'kosgoda', '12345'),
(4, 'shamila', 'shamila@gmail.com', 'Balapitiya', '12345'),
(5, 'ashan', 'ashan@gmail.com', 'mathugama', '12345');

-- --------------------------------------------------------

--
-- Table structure for table `watches`
--

CREATE TABLE `watches` (
  `WatchID` int NOT NULL,
  `Name` varchar(100) NOT NULL,
  `Brand` varchar(50) NOT NULL,
  `ItemCondition` varchar(20) NOT NULL,
  `Color` varchar(30) DEFAULT NULL,
  `Description` text,
  `TimeRange` varchar(50) DEFAULT NULL,
  `StartPrice` decimal(10,2) NOT NULL,
  `BidPrice` decimal(10,2) DEFAULT NULL,
  `ImagePath` varchar(255) DEFAULT NULL,
  `SellerID` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `watches`
--

INSERT INTO `watches` (`WatchID`, `Name`, `Brand`, `ItemCondition`, `Color`, `Description`, `TimeRange`, `StartPrice`, `BidPrice`, `ImagePath`, `SellerID`) VALUES
(1, 'Submariner', 'Rolex', 'New', 'Black', 'The Rolex Submariner is an iconic dive watch with unmatched craftsmanship, superior water resistance, and a sleek, timeless design for any occasion.', '20', 12999.99, 0.00, 'img/w1.jpg', 2),
(2, 'G-Shock GA2100', 'Casio', 'Used', 'Red', 'Casio G-Shock GA2100 is a durable and affordable watch, known for its rugged build, sporty design, and reliable performance in any environment.', '15', 149.99, 0.00, 'img/w2.jpg', 1),
(3, 'Omega Speedmaster', 'Omega', 'Refurbished', 'Silver', 'The Omega Speedmaster is a legendary chronograph watch, famous for its moon landing heritage, precision, and stylish appearance, perfect for collectors.', '18', 7999.99, 0.00, 'img/w3.jpg', 3),
(4, 'Apple Watch Series 8', 'Apple', 'New', 'Midnight', 'Apple Watch Series 8 offers advanced health tracking, customizable watch faces, and seamless integration with iPhone, making it perfect for modern lifestyles.', '14', 399.99, 0.00, 'img/w4.jpg', 6),
(5, 'Tag Heuer Carrera', 'Tag Heuer', 'Used', 'Blue', 'Tag Heuer Carrera combines elegant design with precision timekeeping, featuring a sophisticated look and durable build suitable for both casual and formal wear.', '12', 2999.99, 0.00, 'img/w5.jpg', 6),
(6, 'Tissot Seastar', 'Tissot', 'New', 'Green', 'Tissot Seastar is an excellent dive watch with a bold design, reliable performance, and exceptional build quality, perfect for adventurous and active users.', '16', 799.99, 0.00, 'img/w6.jpg', 4);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`AdminID`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- Indexes for table `cameras`
--
ALTER TABLE `cameras`
  ADD PRIMARY KEY (`CameraID`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `laptops`
--
ALTER TABLE `laptops`
  ADD PRIMARY KEY (`LaptopID`);

--
-- Indexes for table `laptop_accessories`
--
ALTER TABLE `laptop_accessories`
  ADD PRIMARY KEY (`AccessoryID`);

--
-- Indexes for table `phones`
--
ALTER TABLE `phones`
  ADD PRIMARY KEY (`PhoneID`);

--
-- Indexes for table `processor`
--
ALTER TABLE `processor`
  ADD PRIMARY KEY (`ProcessorID`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- Indexes for table `purchases`
--
ALTER TABLE `purchases`
  ADD PRIMARY KEY (`PurchaseID`);

--
-- Indexes for table `sellers`
--
ALTER TABLE `sellers`
  ADD PRIMARY KEY (`SellerID`),
  ADD UNIQUE KEY `Email` (`Email`);

--
-- Indexes for table `speakers`
--
ALTER TABLE `speakers`
  ADD PRIMARY KEY (`SpeakerID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_email` (`email`);

--
-- Indexes for table `watches`
--
ALTER TABLE `watches`
  ADD PRIMARY KEY (`WatchID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `AdminID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cameras`
--
ALTER TABLE `cameras`
  MODIFY `CameraID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `laptops`
--
ALTER TABLE `laptops`
  MODIFY `LaptopID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `laptop_accessories`
--
ALTER TABLE `laptop_accessories`
  MODIFY `AccessoryID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `phones`
--
ALTER TABLE `phones`
  MODIFY `PhoneID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `processor`
--
ALTER TABLE `processor`
  MODIFY `ProcessorID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `purchases`
--
ALTER TABLE `purchases`
  MODIFY `PurchaseID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `sellers`
--
ALTER TABLE `sellers`
  MODIFY `SellerID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `speakers`
--
ALTER TABLE `speakers`
  MODIFY `SpeakerID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `watches`
--
ALTER TABLE `watches`
  MODIFY `WatchID` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
