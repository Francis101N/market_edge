-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Jun 18, 2026 at 08:43 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.1.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `market-edge`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(10) NOT NULL,
  `email` varchar(100) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `email`, `username`, `password`, `date_created`) VALUES
(1, 'Info@markertedgee.com', 'markertedgee', '000000', '2026-02-11 11:12:38');

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` int(10) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` blob NOT NULL,
  `price` varchar(100) NOT NULL,
  `image` varchar(225) NOT NULL,
  `file_pdf` varchar(225) NOT NULL,
  `availability_status` varchar(100) NOT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `name`, `description`, `price`, `image`, `file_pdf`, `availability_status`, `date_created`) VALUES
(20, 'The Entrepreneur’s Guide to Building a Successful Business.', 0x5475726e20796f757220766973696f6e20696e746f2061207363616c61626c652c20686967682d706572666f726d616e63652061737365742e20536b697020746865206775657373776f726b20616e64206275696c64206f6e206120666f756e646174696f6e2074686174206c617374732e0d0a0d0a54686520646966666572656e6365206265747765656e2061207374727567676c696e67207374617274757020616e642061207468726976696e6720627573696e6573732069736ee2809974207468652069646561e280946974e28099732074686520657865637574696f6e206d61747269782e204d696c6c696f6e73206f66206272696c6c69616e7420636f6e6365707473206661696c20657665727920796561722073696d706c79206265636175736520666f756e64657273206275696c6420776974686f75742061207365637572652c2072657065617461626c65206672616d65776f726b2e2054686520456e7472657072656e657572e280997320477569646520746f204275696c64696e672061205375636365737366756c20427573696e6573732069732074686520646566696e697469766520626c75657072696e7420656e67696e656572656420746f206272696467652074686520676170206265747765656e20696e737069726174696f6e20616e64206d61726b657420646f6d696e616e63652e0d0a0d0a54686973206d61737465722d6c6576656c20677569646520737472697073206177617920746865207661677565207468656f727920616e642064656c697665727320616374696f6e61626c652c207265616c2d776f726c642073797374656d7320666f72206d6f6465726e20666f756e646572732c20534d45732c206167656e6379206f776e6572732c20616e6420636f72706f7261746520636f6e73756c74616e74732e205768657468657220796f7520617265206c61756e6368696e6720796f757220666972737420706572736f6e616c20746563682076656e74757265206f72207363616c696e6720616e2065737461626c6973686564206f7065726174696f6e2c20746869732061737365742070726f7669646573207468652073747261746567696320636c617269747920726571756972656420746f20636f6e74726f6c20796f75722067726f7774682c206f7074696d697a6520796f757220696e6672617374727563747572652c20616e6420636f6d6d616e6420796f7572206d61726b65742e, '20000', 'cover_6a0c235386d2f3.38436972.png', 'asset_6a0c2353875887.05205918.pdf', 'available', '2026-05-19 09:46:11');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(10) NOT NULL,
  `session_id` varchar(225) NOT NULL,
  `book_id` varchar(50) NOT NULL,
  `quantity` varchar(50) NOT NULL,
  `price` varchar(50) NOT NULL,
  `total` varchar(50) NOT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `session_id`, `book_id`, `quantity`, `price`, `total`, `date_created`) VALUES
(80, '6l0kobko5bf9cqldmee8t64raq', '20', '1', '20000', '20000', '2026-06-18 07:39:53');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `session_id` varchar(255) NOT NULL,
  `fullname` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(150) NOT NULL,
  `book_id` text NOT NULL,
  `quantity` text NOT NULL,
  `price` text NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `payment_reference` varchar(255) NOT NULL,
  `payment_status` varchar(50) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `systems`
--

CREATE TABLE `systems` (
  `id` int(10) NOT NULL,
  `title` varchar(200) NOT NULL,
  `description` text NOT NULL,
  `price` varchar(50) NOT NULL,
  `img` varchar(225) NOT NULL,
  `zip_file` varchar(255) DEFAULT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `systems`
--

INSERT INTO `systems` (`id`, `title`, `description`, `price`, `img`, `zip_file`, `date_created`) VALUES
(2, 'Dasher Dashboard', 'Dasher is a meticulously designed admin dashboard template with a clean codebase. It is a free template including a modular design for comprehensive data visualization for online businesses or any eCommerce platforms. The developer-friendly theme offers easy customization, allowing you to tweak your design goal at any time without hassle.', '55', 'system_6a09d431a4dbf3.61299906.webp', NULL, '2026-05-17 15:44:01'),
(3, 'Phoenix Dashboard', 'Phoenix is the most popular premium admin & web app template from ThemeWagon, known for its production-ready codebase, clean UI components, and strong framework support. It’s available in three versions: Bootstrap 5, React, and Tailwind CSS – built around the same core structure. Each version offers a comprehensive component library, built-in plugins, dedicated apps & modules, reusable layouts, different authentication pages, and more. Both Phoenix Bootstrap and React versions have been recognized on the Bootstrap marketplace and consistently ranked among the best-selling website templates there. Phoenix Tailwind, the latest addition, is built on Hummingbird – a complete Tailwind CSS component system by ThemeWagon. It inherits Tailwind’s utility-first approach and customization flexibility, ensuring a cleaner architecture.', '79', 'system_6a09d7bc545429.84570478.png', 'sys_core_6a3159efacdb12.42671718.zip', '2026-05-17 15:59:08');

-- --------------------------------------------------------

--
-- Table structure for table `system_payments`
--

CREATE TABLE `system_payments` (
  `id` int(11) NOT NULL,
  `transaction_id` varchar(100) NOT NULL,
  `system_id` int(11) NOT NULL,
  `payer_email` varchar(255) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `currency` varchar(10) DEFAULT 'USD',
  `payment_status` varchar(50) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `system_payments`
--

INSERT INTO `system_payments` (`id`, `transaction_id`, `system_id`, `payer_email`, `amount`, `currency`, `payment_status`, `created_at`) VALUES
(5, '06X17191RR702593Y', 3, 'sandbox-customer@marketedge.com', 79.00, 'USD', 'COMPLETED', '2026-06-17 08:44:06');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payment_reference` (`payment_reference`),
  ADD KEY `session_id` (`session_id`),
  ADD KEY `payment_reference_2` (`payment_reference`);

--
-- Indexes for table `systems`
--
ALTER TABLE `systems`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `system_payments`
--
ALTER TABLE `system_payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `transaction_id` (`transaction_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `systems`
--
ALTER TABLE `systems`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `system_payments`
--
ALTER TABLE `system_payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
