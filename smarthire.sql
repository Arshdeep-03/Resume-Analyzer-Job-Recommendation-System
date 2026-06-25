-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3313
-- Generation Time: Apr 18, 2026 at 07:44 AM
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
-- Database: `smarthire`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `fullname`, `email`, `password`) VALUES
(2, 'ARSHDEEP KAUR', 'arshdeep@gmail.com', '$2y$10$Cpy2J4PPKlQGqq998mgknO1HkMWV5aifnIqQ9iq3k0zhW7keP62Tq'),
(3, 'ARSHJOT SINGH', 'arshjot@gmail.com', '$2y$10$aJsP/3IZJrCjHfq4ckRXXeW0A4hmRjLUmazLpy4LMHY0iZGC76LKK');

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `job_id` int(11) NOT NULL,
  `resume_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `address` varchar(100) DEFAULT NULL,
  `qualification` varchar(150) DEFAULT NULL,
  `college` varchar(150) DEFAULT NULL,
  `passing_year` int(11) DEFAULT NULL,
  `marks` varchar(20) DEFAULT NULL,
  `skills` text DEFAULT NULL,
  `skill_level` varchar(50) DEFAULT NULL,
  `project_title` varchar(150) DEFAULT NULL,
  `tech_used` text DEFAULT NULL,
  `certifications` text DEFAULT NULL,
  `languages` varchar(150) DEFAULT NULL,
  `linkedin` varchar(255) DEFAULT NULL,
  `cover_letter` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `company` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `required_skills` text NOT NULL,
  `qualification` varchar(100) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `experience` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `jobs`
--

INSERT INTO `jobs` (`id`, `title`, `company`, `description`, `required_skills`, `qualification`, `location`, `created_at`, `experience`) VALUES
(1, 'Frontend Developer', 'TechSolutions Pvt Ltd', 'Responsible for developing responsive web pages and UI components.', 'html,css,javascript', 'BCA - Bachelor of Computer Applications, MSc - MSc Computer Science', 'Amritsar, Punjab', '2026-03-28 10:53:02', 'Fresher, 0-3 years'),
(2, 'Backend Developer', 'CodeCraft Technologies', 'Develop and maintain server-side applications, APIs, and databases.', 'php,mysql,javascript', 'MSc - MSc Computer Science, BCA - Bachelor of Computer Applications', 'Delhi, India', '2026-03-28 10:53:02', '0-3 years, 4-6 years'),
(3, 'Full Stack Developer', 'Innovatech Labs', 'Handle both frontend and backend development tasks for web applications.', 'html,css,javascript,php,mysql', 'BCA - Bachelor of Computer Applications, MSc - MSc Computer Science', 'Noida, Uttar Pradesh', '2026-03-28 10:53:02', 'Fresher, 0-3 years'),
(4, 'Database Administrator', 'DataSecure Solutions', 'Manage MySQL databases, optimize queries, and ensure data integrity.', 'mysql,php', 'MCA - Master of Computer Applications, MSc - MSc Computer Science', 'Mumbai, Maharashtra', '2026-03-28 10:53:02', '0-3 years, 4-6 years, 7-10 years'),
(5, 'Full Stack Developer\r\n', 'IT Solutions\r\n\r\n', 'Handle both frontend and backend development tasks...', 'wordpress,python,c++,JQuery,AJAX,java,php, mysql', 'BSc - BSc Computer Science, MSc - MSc Computer Science, BCA - Bachelor of Computer Applications, MCA', 'Pune, Maharashtra', '2026-03-30 17:47:48', '4-6 years, 7-10 years, 10+ years'),
(6, 'Frontend Developer', 'TechNova Pvt Ltd', 'Develop responsive web interfaces and improve UI performance.', 'HTML, CSS, JavaScript, React', 'BTech - Bachelor of Technology, BE - Bachelor of Engineering', 'Bangalore, Karnataka, India', '2026-03-31 10:19:19', '0-3 years, 4-6 years'),
(7, 'Backend Developer', 'CodeCraft Solutions', 'Build server-side logic, APIs, and database integration.', 'PHP, MySQL, Laravel, API Development', 'BTech - Bachelor of Technology, BE - Bachelor of Engineering, MTech - Master of Technology', 'Hyderabad, Telangana, India', '2026-03-31 10:19:19', 'Fresher, 0-3 years'),
(8, 'Full Stack Developer', 'Innovatech Labs', 'Work on both frontend and backend systems.', 'JavaScript, Node.js, React, MongoDB', 'BTech - Bachelor of Technology, BE - Bachelor of Engineering', 'Pune, Maharashtra', '2026-03-31 10:19:19', '0-3 years, 4-6 years'),
(9, 'Software Engineer', 'Infosys', 'Design, develop and maintain scalable software applications.', 'Java, Data Structures, Algorithms, SQL', 'BTech - Bachelor of Technology, BE - Bachelor of Engineering, MTech - Master of Technology', 'Chennai, Tamil Nadu, India', '2026-03-31 10:19:19', 'Fresher, 0-3 years, 4-6 years, 7-10 years, 10+ yea'),
(10, 'Business Analyst', 'Deloitte', 'Analyze business processes and suggest improvements.', 'Excel, Data Analysis, Communication, SQL', 'BBA - Bachelor of Business Administration, MBA - Master of Business Administration', 'Gurgaon, Haryana, India', '2026-03-31 10:19:19', '0-3 years, 4-6 years'),
(11, 'Marketing Manager', 'Reliance Industries', 'Plan and execute marketing strategies and campaigns.', 'Digital Marketing, SEO, Social Media, Branding', 'BBA - Bachelor of Business Administration, MBA - Master of Business Administration', 'Mumbai, Maharashtra', '2026-03-31 10:19:19', 'Fresher, 0-3 years'),
(12, 'HR Executive', 'Tata Consultancy Services', 'Manage recruitment, employee relations and HR policies.', 'Communication, Recruitment, HR Management', 'BBA - Bachelor of Business Administration, MBA - Master of Business Administration', 'Noida, Uttar Pradesh', '2026-03-31 10:19:19', '0-3 years, 4-6 years, 7-10 years, 10+ years'),
(13, 'Accountant', 'KPMG', 'Handle financial records, audits and tax filings.', 'Tally, GST, Accounting, Excel', 'BCom - Bachelor of Commerce, CA - Chartered Accountant', 'Delhi, India', '2026-03-31 10:19:19', '0-3 years, 4-6 years'),
(14, 'Financial Analyst', 'HDFC Bank', 'Analyze financial data and prepare reports.', 'Financial Analysis, Excel, Data Interpretation', 'BCom - Bachelor of Commerce, MBA - Master of Business Administration', 'Mumbai, Maharashtra', '2026-03-31 10:19:19', 'Fresher, 0-3 years, 4-6 years'),
(15, 'Hotel Manager', 'Taj Hotels', 'Oversee hotel operations and ensure customer satisfaction.', 'Management, Communication, Hospitality', 'BHM - Bachelor of Hotel Management, MHM - Master of Hotel Management', 'Jaipur, Rajasthan, India', '2026-03-31 10:19:19', '0-3 years, 4-6 years, 7-10 years, 10+ years'),
(16, 'Front Office Executive', 'Oberoi Hotels', 'Handle guest check-in, reservations, and customer service.', 'Communication, Customer Service, MS Office', 'BHM - Bachelor of Hotel Management, MHM - Master of Hotel Management', 'Goa, India', '2026-03-31 10:19:19', '0-3 years, 4-6 years, 7-10 years'),
(17, 'Project Manager', 'Wipro', 'Manage software projects and coordinate teams.', 'Project Management, Agile, Leadership', 'BTech - Bachelor of Technology, MBA - Master of Business Administration', 'Bangalore, Karnataka, India', '2026-03-31 10:19:19', '6-10 years'),
(18, 'Senior Software Architect', 'Microsoft India', 'Design system architecture and lead development teams.', 'System Design, Java, Cloud Computing', 'BTech - Bachelor of Technology, MTech - Master of Technology', 'Hyderabad, Telangana, India', '2026-03-31 10:19:19', '7-10 years, 10+ years');

-- --------------------------------------------------------

--
-- Table structure for table `resumes`
--

CREATE TABLE `resumes` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `skills` text NOT NULL,
  `qualification` varchar(100) DEFAULT NULL,
  `linkedin` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `experience` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `resumes`
--

INSERT INTO `resumes` (`id`, `user_id`, `name`, `email`, `phone`, `address`, `skills`, `qualification`, `linkedin`, `created_at`, `experience`) VALUES
(38, 2, 'Gagandeep singh', 'gagandeep@gmail.com', '9911335566', 'Amritsar, Punjab', 'html,css,javascript', 'MSc - MSc Computer Science', '', '2026-04-01 17:32:18', '0-3 years'),
(39, 3, 'Jasleen  Kaur', 'jasleen@gmail.com', '9815571493', 'Amritsar, Punjab', 'html,javascript', 'MSc - MSc Computer Science', '', '2026-04-02 05:01:41', '0-3 years'),
(40, 2, 'Jasleen  Kaur', 'jasleen@gmail.com', '9815571493', 'Amritsar, Punjab', 'html,css', 'MSc - MSc Computer Science', '', '2026-04-02 05:33:27', '0-3 years'),
(41, 2, 'GAGANDEEP SINGH', 'gagandeep@gmail.com', '9911335566', 'Amritsar, Punjab', 'html,css,javascript', 'MSc - MSc Computer Science', '', '2026-04-03 04:59:36', '0-3 years'),
(42, 2, 'GAGANDEEP SINGH', 'gagandeep@gmail.com', '9911335566', 'Amritsar, Punjab', 'html', 'MSc - MSc Computer Science', '', '2026-04-03 05:14:59', '0-3 years'),
(43, 2, 'GAGANDEEP SINGH', 'gagandeep@gmail.com', '9911335566', 'Amritsar, Punjab', 'html', 'MSc - MSc Computer Science', '', '2026-04-03 05:19:06', '0-3 years'),
(44, 2, 'GAGANDEEP SINGH', 'gagandeep@gmail.com', '9911335566', 'Amritsar, Punjab', 'html', 'MSc - MSc Computer Science', '', '2026-04-03 05:21:45', '0-3 years'),
(45, 2, 'GAGANDEEP SINGH', 'gagandeep@gmail.com', '9911335566', 'Amritsar, Punjab', 'html,css,javascript', 'MSc - MSc Computer Science', '', '2026-04-03 05:57:03', '0-3 years'),
(46, 2, 'GAGANDEEP SINGH', 'gagandeep@gmail.com', '9911335566', 'Amritsar, Punjab', 'html,css,javascript', 'MSc - MSc Computer Science', '', '2026-04-03 06:56:06', '0-3 years'),
(47, 2, 'GAGANDEEP SINGH', 'gagandeep@gmail.com', '9911335566', 'Amritsar, Punjab', 'html,css,javascript\r\n', 'MSc - MSc Computer Science', '', '2026-04-04 11:36:41', '0-3 years'),
(48, 2, 'Gagandeep singh', 'jasleen@gmail.com', '9815571493', 'Amritsar, Punjab', 'html', 'MSc - MSc Computer Science', '', '2026-04-04 12:15:29', '0-3 years'),
(49, 2, 'Gagandeep singh', 'jasleen@gmail.com', '9815571493', 'Amritsar, Punjab', 'html', 'MSc - MSc Computer Science', '', '2026-04-04 12:19:01', '0-3 years'),
(50, 2, 'Gagandeep singh', 'jasleen@gmail.com', '9815571493', 'Amritsar, Punjab', 'html', 'MSc - MSc Computer Science', '', '2026-04-04 12:20:49', '0-3 years'),
(51, 2, 'Gagandeep singh', 'gagandeep@gmail.com', '9815571493', 'Amritsar, Punjab', 'html,css,javascript', 'MSc - MSc Computer Science', '', '2026-04-04 14:51:14', '0-3 years'),
(52, 2, 'Gagandeep singh', 'gagandeep@gmail.com', '9815571493', 'Amritsar, Punjab', 'html,css,javascript', 'MSc - MSc Computer Science', '', '2026-04-04 15:56:43', '0-3 years'),
(53, 2, 'Gagandeep singh', 'gagandeep@gmail.com', '9815571493', 'Amritsar, Punjab', 'html,css,javascript', 'MSc - MSc Computer Science', '', '2026-04-04 16:54:01', '0-3 years'),
(54, 2, 'Gagandeep singh', 'gagandeep@gmail.com', '9815571493', 'Amritsar, Punjab', 'html,css,javascript', 'MSc - MSc Computer Science', '', '2026-04-05 11:08:41', '0-3 years'),
(55, 2, 'Gagandeep singh', 'gagandeep@gmail.com', '9815571493', 'Amritsar, Punjab', 'html,css,javascript', 'MSc - MSc Computer Science', '', '2026-04-06 06:40:30', '0-3 years'),
(56, 2, 'JASLEEN KAUR', 'jasleen@gmail.com', '9815571493', 'Amritsar, Punjab', 'HTML', 'MSc - MSc Computer Science', '', '2026-04-06 07:48:35', '0-3 years'),
(57, 2, 'JASLEEN KAUR', 'jasleen@gmail.com', '9815571493', 'Amritsar, Punjab', 'html,css,javascript', 'MSc - MSc Computer Science', '', '2026-04-07 08:01:01', '0-3 years'),
(58, 2, 'JASLEEN KAUR', 'jasleen@gmail.com', '9815571493', 'Amritsar, Punjab', 'html\r\n', 'MSc - MSc Computer Science', '', '2026-04-09 12:04:54', '0-3 years'),
(59, 2, 'JASLEEN KAUR', 'jasleen@gmail.com', '9815571493', 'Amritsar, Punjab', 'html,css,javascript', 'MSc - MSc Computer Science', '', '2026-04-13 05:43:09', '0-3 years'),
(60, 2, 'JASLEEN KAUR', 'jasleen@gmail.com', '9815571493', 'Amritsar, Punjab', 'html,css,javascript', 'MSc - MSc Computer Science', '', '2026-04-14 17:32:09', '0-3 years'),
(61, 2, 'JASLEEN KAUR', 'jasleen@gmail.com', '9815571493', 'Amritsar, Punjab', 'html,css,javascript', 'MSc - MSc Computer Science', '', '2026-04-14 17:53:06', '0-3 years'),
(62, 3, 'Gagandeep singh', 'gagandeep@gmail.com', '9911335566', 'Amritsar, Punjab', 'html,css,javascript', 'MSc - MSc Computer Science', '', '2026-04-14 17:56:28', '0-3 years'),
(63, 2, 'GAGANDEEP SINGH', 'gagandeep@gmail.com', '9911335566', 'Amritsar, Punjab', 'html,css,javascript', 'MSc - MSc Computer Science', '', '2026-04-15 04:43:02', '0-3 years'),
(64, 2, 'GAGANDEEP SINGH', 'gagandeep@gmail.com', '9911335566', 'Amritsar, Punjab', 'html,css,javascript', 'MSc - MSc Computer Science', '', '2026-04-15 04:45:41', '0-3 years'),
(65, 2, 'GAGANDEEP SINGH', 'gagandeep@gmail.com', '9911335566', 'Amritsar, Punjab', 'html,css,javascript', 'MSc - MSc Computer Science', '', '2026-04-15 05:36:59', '0-3 years'),
(66, 2, 'Simranjit Kaur', 'Simranjitkaurkaur894@GMAIL.COM', '8198095361', 'Amritsar, Punjab', 'HTML,CSS\r\n', 'BCA - Bachelor of Computer Applications', '', '2026-04-15 05:51:35', 'Fresher'),
(67, 2, 'Simranjit Kaur', 'Simranjitkaurkaur894@GMAIL.COM', '8198095361', 'Amritsar, Punjab', 'html,css,javascript', 'BCA - Bachelor of Computer Applications', '', '2026-04-15 06:56:32', 'Fresher'),
(68, 2, 'Simranjit Kaur', 'Simranjitkaurkaur894@GMAIL.COM', '8198095361', 'Amritsar, Punjab', 'html,css,javascript', 'BCA - Bachelor of Computer Applications', '', '2026-04-15 06:57:00', 'Fresher'),
(69, 4, 'GURPREET KAUR', 'gurpreet@gmail.com', '9876543210', 'Delhi, India', 'html,css,javascript, php,', 'MCA - Master of Computer Applications', '', '2026-04-15 07:06:07', '0-3 years'),
(70, 4, 'Gagandeep singh', 'gagandeep@gmail.com', '9911335566', 'Amritsar, Punjab', 'html,css', 'MSc - MSc Computer Science', '', '2026-04-15 07:26:48', '0-3 years'),
(71, 2, 'Gagandeep singh', 'gagandeep@gmail.com', '9911335566', 'Amritsar, Punjab', 'html,css,javascript', 'MSc - MSc Computer Science', '', '2026-04-17 06:48:52', '0-3 years');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `profile_photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `email`, `password`, `profile_photo`) VALUES
(2, 'GAGANDEEP SINGH', 'gagandeep@gmail.com', '$2y$10$o9wX3Z.uHf/x/5EZiO5a1OgpwhZ/G36B2/jRoyRJcHvLoirCy.bR.', 'uploads/1776236430_resumeimage.jpg'),
(3, 'JASLEEN KAUR', 'jasleen@gmail.com', '$2y$10$eoTLCPozl4U3CFS8GiVm3OqDEavMr/FDerfNfW35SYAhbrFpefA9C', NULL),
(4, 'GURPREET KAUR', 'gurpreet@gmail.com', '$2y$10$hCuTp/1sKIpjZ0mYkj1OQukDq2OUmPzic7VDcZByMNLYf78J4/Ebi', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_job` (`user_id`,`job_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `resumes`
--
ALTER TABLE `resumes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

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
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `resumes`
--
ALTER TABLE `resumes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `resumes`
--
ALTER TABLE `resumes`
  ADD CONSTRAINT `resumes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
