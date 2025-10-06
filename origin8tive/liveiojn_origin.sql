-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Sep 29, 2025 at 10:11 AM
-- Server version: 5.7.23-23
-- PHP Version: 8.1.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `liveiojn_origin`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) NOT NULL,
  `description` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `status` enum('available','upcoming') DEFAULT 'available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `image`, `description`, `created_at`, `status`) VALUES
(1, '	E-Clinical	 ', 0.00, ' e-.jpg', 'A complete e-clinical software solution for healthcare workflows.', '2025-08-20 12:11:53', 'available'),
(13, 'Distributor Medical Application', 0.00, 'medical_app.jpg', 'A powerful distributor-focused medical application coming soon.', '2025-08-25 07:47:50', 'upcoming'),
(14, 'CRM', 0.00, 'crm.jpg', 'An advanced customer relationship management solution, launching soon.', '2025-08-25 07:47:50', 'upcoming'),
(15, 'HR Solution', 0.00, 'hr_solution.jpg', 'Comprehensive HR solution for modern organizations, upcoming release.', '2025-08-25 07:47:50', 'upcoming'),
(16, 'Devops ChatBot', 0.00, 'devops_chatbot.jpg', 'AI-powered DevOps ChatBot to streamline operations, coming soon.', '2025-08-25 07:47:50', 'upcoming');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `title`, `description`, `image`) VALUES
(7, 'Custom software development', ' sdade', 'Custom software development.jpg\r\n'),
(8, 'Software Consulting', 'Expert consulting to guide software strategy, technology adoption, and IT transformation.', 'software_consulting.jpg'),
(9, 'Software Maintenance & Support', 'Ongoing support, updates, and troubleshooting to ensure smooth software operation.', 'software_support.jpg'),
(10, 'QA & Testing', 'Comprehensive testing services to ensure product quality, performance, and reliability.', 'qa_testing.jpg'),
(11, 'Cloud Services', 'Scalable and secure cloud solutions for storage, hosting, and digital transformation.', 'cloud_services.jpg'),
(12, 'DevSecOps', 'Integration of security practices into DevOps processes for safer and faster delivery.', 'devsecops.jpg'),
(13, 'UI/UX Design', 'Creative and user-friendly design solutions to enhance digital product experiences.', 'uiux.jpg'),
(14, 'Mobile & Web App Services', 'End-to-end development of mobile and web applications tailored for your audience.', 'mobile_web_apps.jpg'),
(15, 'IT Staffing', 'Providing skilled IT professionals to meet business requirements and project needs.', 'it_staffing.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(1, 'misbah', 'misbah@gmail.com', '$2y$10$.D9Jyhzrf8nNPWzOiZOdu.TtX3M/3G5qM3soqWsrcIm1HgK3i0mXy', '2025-08-13 12:25:39');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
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
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
