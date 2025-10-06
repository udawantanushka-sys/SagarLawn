-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 09, 2025 at 03:16 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sagarlawns`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `event_type` varchar(50) NOT NULL,
  `guest_count` varchar(20) NOT NULL,
  `decoration` varchar(50) DEFAULT NULL,
  `food` varchar(10) DEFAULT NULL,
  `checkin` date NOT NULL,
  `checkout` date NOT NULL,
  `createdat` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `name`, `email`, `phone`, `event_type`, `guest_count`, `decoration`, `food`, `checkin`, `checkout`, `createdat`, `status`) VALUES
(2, 'Anushka V. Udawant', 'anushka@gmail.com', '7896541213', 'wedding', '100', 'birthday', 'no', '2025-04-30', '2025-04-30', '2025-04-05 15:02:12', 'Confirmed'),
(3, 'Anushka', 'abc@gmail.com', '1234567890', 'reception', '100', 'traditional', 'yes', '2025-04-16', '2025-04-25', '2025-04-05 15:05:35', 'pending'),
(4, 'Prachi Udawant', 'prachi@gmail.com', '9632587410', 'engagement', '300', 'garden', 'yes', '2025-04-10', '2025-04-06', '2025-04-05 15:57:29', 'Confirmed'),
(6, 'Mrunal More', 'mrunal@gmai.com', '9874563210', 'socialgathering', '100', 'garden', 'yes', '2025-04-08', '2025-04-08', '2025-04-06 05:21:09', 'Confirmed'),
(10, 'Anushka', 'abc@gmail.com', '1234567890', 'reception', '100', 'traditional', 'no', '2025-05-02', '2025-04-22', '2025-04-06 05:34:11', 'pending'),
(11, 'Aditi More', 'aditi@gmail.com', '9876543210', 'birthdayparty', '100', 'customized', 'yes', '2025-04-07', '2025-04-08', '2025-04-06 16:32:42', 'pending'),
(12, 'Rutuja Peherkar', 'rutuja@gmail.com', '7410258963', 'wedding', '500', 'traditional', 'yes', '2025-04-30', '2025-05-01', '2025-04-06 16:56:49', 'pending'),
(13, 'Aditi More', 'aditi@gmail.com', '9876543210', 'reception', '1000', 'led', 'yes', '2025-04-23', '2025-04-24', '2025-04-06 17:25:46', 'pending'),
(14, 'dsdnj', 'jhj@gmail.com', '5665656626', 'wedding', '300', 'traditional', 'yes', '2025-04-23', '2025-04-28', '2025-04-07 06:24:33', 'pending'),
(15, 'Rohit Sharma', 'rohit@gmail.com', '9624785130', 'socialgathering', '300', 'garden', 'yes', '2025-04-15', '2025-04-15', '2025-04-07 13:37:26', 'pending'),
(16, 'Sagar Kulthe', 'sagar@gmail.com', '7412589630', 'engagement', '500', 'floral', 'yes', '2025-05-09', '2025-05-09', '2025-04-08 06:20:56', 'pending'),
(17, 'Anushka Udawant', 'anushka@gmail.com', '9404433150', 'birthdayparty', '100', 'garden', 'yes', '2025-05-04', '2025-05-04', '2025-04-08 06:26:57', 'pending'),
(18, 'Vijay Udawant', 'vijay@gmail.com', '9871236540', 'birthdayparty', '100', 'garden', 'yes', '2025-05-04', '2025-05-04', '2025-04-08 06:37:26', 'pending'),
(19, 'Anushka Udawant', 'anushka@gmail.com', '9874563210', 'socialgathering', '100', 'customized', 'yes', '2025-04-24', '2025-04-24', '2025-04-08 06:40:00', 'pending'),
(20, 'Anushka Udawant', 'anushka@gmail.com', '9874563210', 'socialgathering', '100', 'led', 'yes', '2025-04-24', '2025-04-24', '2025-04-08 06:45:13', 'pending'),
(21, 'Jayesh Rathod', 'jayesh@gmail.com', '8462157930', 'wedding', '100', 'floral', 'yes', '2025-04-11', '2025-04-11', '2025-04-08 07:33:59', 'pending'),
(22, 'Harshada Chaudhari', 'harshada@gmail.com', '8794563210', 'corporateevent', '300', 'customized', 'no', '2025-05-02', '2025-05-02', '2025-04-08 07:41:35', 'pending'),
(23, 'Omkar Patil', 'om@gmail.com', '7387086679', 'engagement', '100', 'led', 'yes', '2025-04-09', '2025-04-09', '2025-04-08 07:46:07', 'pending'),
(24, 'Arpita J.  Nikam ', 'an@gmail.com', '9699822362', 'birthdayparty', '100', 'floral', 'yes', '2025-04-30', '2025-04-30', '2025-04-08 09:19:10', 'Confirmed'),
(25, 'Rahul Vaidya', '226022coavu@gmail.com', '9403344150', 'birthdayparty', '100', 'garden', 'yes', '2025-05-04', '2025-05-04', '2025-04-08 09:47:57', 'Confirmed'),
(26, 'Anushka', 'anushka@gmail.com', '7896541213', 'birthdayparty', '200', 'traditional', 'yes', '2025-04-09', '2025-04-11', '2025-04-08 11:23:55', 'Confirmed'),
(28, 'Rohit Saraf', 'rohitS@gmail.com', '7896541213', 'reception', '500', 'led', 'yes', '2025-04-22', '2025-04-23', '2025-04-08 16:02:15', 'pending'),
(29, 'Ruturaj Pathak', 'ruturaj@gmail.com', '8795210364', 'wedding', '1000', 'traditional', 'yes', '2025-05-10', '2025-05-11', '2025-04-08 16:20:45', 'pending'),
(30, 'hfh', 'prachi@gmail.com', '1234567890', 'corporateevent', '100', 'garden', 'no', '2025-04-21', '2025-04-22', '2025-04-08 18:01:32', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `enquiry` varchar(50) NOT NULL,
  `message` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `phone`, `enquiry`, `message`) VALUES
(5, 'Anushka Udawant', '78965412130', 'Corporate Event', 'ce'),
(6, 'Anushka Udawant', '78965412130', 'Corporate Event', 'ce'),
(7, 'Anushka Udawant', '78965412130', 'Corporate Event', 'ce'),
(8, 'Anushka Udawant', '78965412130', 'Corporate Event', 'ce'),
(9, 'anushka', '1657984658', 'Corporate Event', 'Its Event.....'),
(10, 'prachi', '02155498658', 'Wedding', 'Its my Mama wedding !'),
(11, 'Rahul Sharma', '7894561230', 'Corporate Event', 'Seminar.....'),
(12, 'anjsdh', '5487984', 'Reception', 'vdjfhsidj');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `receipt_path` varchar(255) NOT NULL,
  `amount` decimal(10,2) DEFAULT 0.00,
  `paid_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `name`, `email`, `receipt_path`, `amount`, `paid_at`) VALUES
(1, 'Vijay Udawant', 'vijay@gmail.com', 'uploads/receipt_67f4c4366da6b5.34612603_WhatsApp Image 2025-04-07 at 7.08.08 PM.jpeg', 0.00, '2025-04-08 12:07:42'),
(3, 'Anushka Udawant', 'anushka@gmail.com', 'uploads/receipt_67f4c602853380.12454741_WhatsApp Image 2025-04-08 at 12.11.11 PM.jpeg', 1.00, '2025-04-08 12:15:22'),
(4, 'Jayesh Rathod', 'jayesh@gmail.com', 'uploads/receipt_67f4d1d18d6d72.50485329_WhatsApp Image 2025-04-08 at 12.11.11 PM.jpeg', 1.00, '2025-04-08 13:05:45'),
(5, 'Harshada Chaudhari', 'harshada@gmail.com', 'uploads/receipt_67f4d3536feb38.10030394_WhatsApp Image 2025-04-08 at 1.05.32 PM.jpeg', 1.00, '2025-04-08 13:12:11'),
(6, 'Arpita J.  Nikam ', 'an@gmail.com', 'uploads/receipt_67f4ea22044516.86340229_WhatsApp Image 2025-04-08 at 1.05.32 PM.jpeg', 1.00, '2025-04-08 14:49:30'),
(7, 'Rahul Vaidya', '226022coavu@gmail.com', 'uploads/receipt_67f4f0dd6c5bc9.47107375_WhatsApp Image 2025-04-08 at 12.11.11 PM.jpeg', 1.00, '2025-04-08 15:18:13'),
(8, 'Anushka Udawant', 'anushka@gmail.com', 'uploads/receipt_67f507620d9b99.89886784_WhatsApp Image 2025-04-08 at 1.05.32 PM.jpeg', 1.00, '2025-04-08 16:54:18'),
(9, 'Rohit Saraf', 'rohitS@gmail.com', 'uploads/receipt_67f54aa65abc12.58952539_WhatsApp Image 2025-04-08 at 12.11.11 PM.jpeg', 1000.00, '2025-04-08 21:41:18'),
(10, 'Ruturaj Pathak', 'ruturaj@gmail.com', 'uploads/receipt_67f54d1a5ac709.66493176_WhatsApp Image 2025-04-08 at 12.11.11 PM.jpeg', 1000.00, '2025-04-08 21:51:46'),
(11, 'Ruturaj Pathak', 'ruturaj@gmail.com', 'uploads/receipt_67f54e7d760507.89667061_WhatsApp Image 2025-04-08 at 12.11.11 PM.jpeg', 1000.00, '2025-04-08 21:57:41'),
(12, 'Anushka', 'prachi@gmail.com', 'uploads/receipt_67f5648b8d69e3.24404913_WhatsApp Image 2025-04-08 at 12.11.11 PM.jpeg', 1000.00, '2025-04-08 23:31:47');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `rating` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `name`, `message`, `rating`, `created_at`) VALUES
(1, 'Anushka Udawant', 'Best lawn in Chh. Sambhajinagar.........', 5, '2025-04-07 15:12:23'),
(2, 'Rohit Sharma', 'Best for Night Wedding lawn.....', 5, '2025-04-07 15:17:12'),
(3, 'Sagar Kulthe', 'More Rooms are needed.', 3, '2025-04-07 17:24:26'),
(4, 'Gauri Waghchaure', 'Its amazing lawn.', 5, '2025-04-08 05:54:15'),
(5, 'Anushka Udawant', 'hi', 4, '2025-04-08 11:22:25');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `created_at`) VALUES
(1, 'Anushka Udawant', 'anushka@gmail.com', '$2y$10$fLWNkDJ4zOcK1Ymv2oNtquk0zopzHqY3svf7wHZ/v07OGNfD547My', '2025-04-07 06:21:54'),
(2, 'Rutuja B. Peherkar', 'rutuja@gmail.com', '$2y$10$Ih3idtyz3679rVMpiikDvusTpSszf5WPqPQhXAngHfnd0rjCIS99q', '2025-04-07 06:35:04'),
(3, 'Arpita Nikam', 'arpita@gmail.com', '$2y$10$XA9wljLpR6gaQssGHf8i4e82KqGJLvaDFemNkYyFDMYYedVFfGS2e', '2025-04-07 06:36:27'),
(4, 'Harshada Chaudhari', 'harshada@gmail.com', '$2y$10$dmWC5S8Y3C7rUpgqNMxB0uvgDwxueEvDzUPwm49PTuYN.Alt5er0W', '2025-04-07 06:39:11'),
(6, 'Anushka Udawant', 'anu@gmail.com', '$2y$10$dJ9APd03t8mM3OWK2cavHusHIJlMquNe0PpPtltgi/poOKsXiVVUi', '2025-04-07 13:13:30'),
(7, 'anu', 'a@gmail.com', '$2y$10$fBfW0v1EQUOOrG4wEE7SYOcK3inKVjJFqP9g8QiPo0zwIGtfDyNXK', '2025-04-07 13:35:15'),
(8, 'Anushka', 'anushkau@gmail.com', '$2y$10$Db229p/jIRNFBnW4S99whu6uLdig6WObbfCWulIZNrZCRhCR.lPCK', '2025-04-08 16:37:42');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD UNIQUE KEY `id` (`id`),
  ADD UNIQUE KEY `unique_receipt` (`receipt_path`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
