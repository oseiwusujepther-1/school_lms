-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 15, 2026 at 09:14 PM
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
-- Database: `school_lms`
--

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

CREATE TABLE `classes` (
  `id` int(11) NOT NULL,
  `class_name` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `academic_year` varchar(20) DEFAULT '2025/2026',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`id`, `class_name`, `description`, `academic_year`, `created_at`) VALUES
(1, 'Creche', 'Creche class', '2025/2026', '2026-07-29 16:36:48'),
(2, 'Nursery', 'Nursery class', '2025/2026', '2026-07-29 16:36:48'),
(3, 'KG 1', 'Kindergarten 1', '2025/2026', '2026-07-29 16:36:48'),
(4, 'KG 2', 'Kindergarten 2', '2025/2026', '2026-07-29 16:36:48'),
(5, 'Basic 1', 'Primary Basic 1', '2025/2026', '2026-07-29 16:36:48'),
(6, 'Basic 2', 'Primary Basic 2', '2025/2026', '2026-07-29 16:36:48'),
(7, 'Basic 3', 'Primary Basic 3', '2025/2026', '2026-07-29 16:36:48'),
(8, 'Basic 4', 'Primary Basic 4', '2025/2026', '2026-07-29 16:36:48'),
(9, 'Basic 5', 'Primary Basic 5', '2025/2026', '2026-07-29 16:36:48'),
(10, 'Basic 6', 'Primary Basic 6', '2025/2026', '2026-07-29 16:36:48'),
(11, 'JHS 1', 'Junior High School 1', '2025/2026', '2026-07-29 16:36:48'),
(12, 'JHS 2', 'Junior High School 2', '2025/2026', '2026-07-29 16:36:48'),
(13, 'JHS 3', 'Junior High School 3', '2025/2026', '2026-07-29 16:36:48');

-- --------------------------------------------------------

--
-- Table structure for table `class_teachers`
--

CREATE TABLE `class_teachers` (
  `id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `assigned_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `learners`
--

CREATE TABLE `learners` (
  `id` int(11) NOT NULL,
  `admission_no` varchar(50) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `date_of_birth` date NOT NULL,
  `age` int(11) DEFAULT NULL,
  `sex` enum('Male','Female') NOT NULL,
  `nhis_no` varchar(50) DEFAULT NULL,
  `ghana_card_no` varchar(50) DEFAULT NULL,
  `class_id` int(11) DEFAULT NULL,
  `previous_school` varchar(150) DEFAULT NULL,
  `mother_name` varchar(150) DEFAULT NULL,
  `mother_occupation` varchar(100) DEFAULT NULL,
  `mother_contact` varchar(20) DEFAULT NULL,
  `father_name` varchar(150) DEFAULT NULL,
  `father_occupation` varchar(100) DEFAULT NULL,
  `father_contact` varchar(20) DEFAULT NULL,
  `parents_resident` varchar(200) DEFAULT NULL,
  `guardian_name` varchar(150) DEFAULT NULL,
  `guardian_occupation` varchar(100) DEFAULT NULL,
  `guardian_contact` varchar(20) DEFAULT NULL,
  `passport_photo` varchar(255) DEFAULT NULL,
  `enrollment_date` date DEFAULT curdate(),
  `academic_year` varchar(20) DEFAULT '2025/2026',
  `is_active` tinyint(1) DEFAULT 1,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `matron_records`
--

CREATE TABLE `matron_records` (
  `id` int(11) NOT NULL,
  `record_date` date NOT NULL,
  `day_name` varchar(20) NOT NULL,
  `matron_name` varchar(150) NOT NULL DEFAULT '',
  `meal_type` varchar(50) NOT NULL DEFAULT 'Lunch',
  `food_type` varchar(255) NOT NULL,
  `portions` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `report_submissions`
--

CREATE TABLE `report_submissions` (
  `id` int(11) NOT NULL,
  `learner_id` int(11) NOT NULL,
  `term_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `position` varchar(20) DEFAULT NULL,
  `grand_total` decimal(7,2) DEFAULT NULL,
  `aggregate_number` int(11) DEFAULT NULL,
  `no_on_roll` varchar(20) DEFAULT NULL,
  `term_ends` date DEFAULT NULL,
  `next_term_begins` date DEFAULT NULL,
  `attendance_present` int(11) DEFAULT NULL,
  `attendance_total` int(11) DEFAULT NULL,
  `conduct` varchar(50) DEFAULT NULL,
  `interest` varchar(50) DEFAULT NULL,
  `promotion_status` varchar(50) DEFAULT NULL,
  `promotion_class_id` int(11) DEFAULT NULL,
  `promotion_class` varchar(50) DEFAULT NULL,
  `teacher_remark` text DEFAULT NULL,
  `headteacher_name` varchar(150) DEFAULT NULL,
  `teacher_tel` varchar(20) DEFAULT NULL,
  `status` enum('draft','submitted','approved','printed') DEFAULT 'draft',
  `submitted_at` timestamp NULL DEFAULT NULL,
  `approved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `school_settings`
--

CREATE TABLE `school_settings` (
  `id` int(11) NOT NULL,
  `school_name` varchar(200) DEFAULT 'ESSIENIMPONG M/A PRIMARY AND KG SCHOOL',
  `address` text DEFAULT NULL,
  `gps` varchar(50) DEFAULT NULL,
  `emis_code` varchar(50) DEFAULT NULL,
  `telephone` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `logo_path` varchar(255) DEFAULT NULL,
  `headteacher_name` varchar(150) DEFAULT 'MR. EDWARD KWAME ADJEI',
  `academic_year` varchar(20) DEFAULT '2025/2026'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `school_settings`
--

INSERT INTO `school_settings` (`id`, `school_name`, `address`, `gps`, `emis_code`, `telephone`, `email`, `logo_path`, `headteacher_name`, `academic_year`) VALUES
(1, 'ESSIENIMPONG M/A PRIMARY AND KG SCHOOL', 'Post Office Box 30, Essienimpong, Ejisu-Ashanti', 'AE-0847-9957', '106620098', '+233243819559', 'essienimpongmaprim@gmail.com', NULL, 'MR. EDWARD KWAME ADJEI', '2025/2026');

-- --------------------------------------------------------

--
-- Table structure for table `scores`
--

CREATE TABLE `scores` (
  `id` int(11) NOT NULL,
  `learner_id` int(11) NOT NULL,
  `subject_id` int(11) NOT NULL,
  `term_id` int(11) NOT NULL,
  `class_score` decimal(5,2) DEFAULT 0.00,
  `exam_score` decimal(5,2) DEFAULT 0.00,
  `total_score` decimal(5,2) DEFAULT 0.00,
  `grade` varchar(5) DEFAULT NULL,
  `remark` varchar(50) DEFAULT NULL,
  `aggregate_value` int(11) DEFAULT 9,
  `recorded_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `staff_attendance`
--

CREATE TABLE `staff_attendance` (
  `id` int(11) NOT NULL,
  `term_name` varchar(50) NOT NULL,
  `academic_year` varchar(20) NOT NULL,
  `week_no` int(11) NOT NULL,
  `week_start_date` date NOT NULL,
  `staff_id` varchar(50) NOT NULL,
  `staff_name` varchar(150) NOT NULL,
  `attendance_date` date NOT NULL,
  `day_name` enum('Monday','Tuesday','Wednesday','Thursday','Friday') NOT NULL,
  `present` tinyint(1) DEFAULT 0,
  `arrival_time` time DEFAULT NULL,
  `departure_time` time DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `staff_attendance`
--

INSERT INTO `staff_attendance` (`id`, `term_name`, `academic_year`, `week_no`, `week_start_date`, `staff_id`, `staff_name`, `attendance_date`, `day_name`, `present`, `arrival_time`, `departure_time`, `created_at`) VALUES
(6, 'Term 1', '2025/2026', 1, '2026-09-07', 'HT-002', 'MR. EDWARD KWAME ADJEI', '2026-09-07', 'Monday', 1, '01:29:00', '01:22:00', '2026-08-03 04:20:10'),
(7, 'Term 1', '2025/2026', 1, '2026-09-07', 'HT-002', 'MR. EDWARD KWAME ADJEI', '2026-09-08', 'Tuesday', 0, NULL, NULL, '2026-08-03 04:20:10'),
(8, 'Term 1', '2025/2026', 1, '2026-09-07', 'HT-002', 'MR. EDWARD KWAME ADJEI', '2026-09-09', 'Wednesday', 0, NULL, NULL, '2026-08-03 04:20:10'),
(9, 'Term 1', '2025/2026', 1, '2026-09-07', 'HT-002', 'MR. EDWARD KWAME ADJEI', '2026-09-10', 'Thursday', 0, NULL, NULL, '2026-08-03 04:20:10'),
(10, 'Term 1', '2025/2026', 1, '2026-09-07', 'HT-002', 'MR. EDWARD KWAME ADJEI', '2026-09-11', 'Friday', 0, NULL, NULL, '2026-08-03 04:20:10');

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `id` int(11) NOT NULL,
  `subject_name` varchar(100) NOT NULL,
  `is_core` tinyint(1) DEFAULT 0,
  `sort_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `subject_name`, `is_core`, `sort_order`) VALUES
(1, 'ENGLISH LANGUAGE', 1, 1),
(2, 'MATHEMATICS', 1, 2),
(3, 'INTEGRATED SCIENCE', 1, 3),
(4, 'HISTORY', 1, 4),
(5, 'CREATIVE ARTS', 0, 5),
(6, 'R.M.E', 0, 6),
(7, 'ASANTE TWI', 0, 7),
(8, 'COMPUTING', 0, 8);

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `staff_id` varchar(50) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `sex` enum('Male','Female') NOT NULL,
  `marital_status` enum('Single','Married','Divorced','Widowed') DEFAULT 'Single',
  `current_rank` varchar(100) DEFAULT NULL,
  `license_number` varchar(50) DEFAULT NULL,
  `gps` varchar(100) DEFAULT NULL,
  `ssnit_no` varchar(50) DEFAULT NULL,
  `emis_code` varchar(50) DEFAULT NULL,
  `bank_name` varchar(100) DEFAULT NULL,
  `bank_account_number` varchar(50) DEFAULT NULL,
  `bank_branch` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `passport_photo` varchar(255) DEFAULT NULL,
  `class_taught` varchar(50) DEFAULT NULL,
  `is_approved` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `terms`
--

CREATE TABLE `terms` (
  `id` int(11) NOT NULL,
  `term_name` varchar(50) NOT NULL,
  `academic_year` varchar(20) NOT NULL,
  `term_ends` date DEFAULT NULL,
  `next_term_begins` date DEFAULT NULL,
  `is_current` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `terms`
--

INSERT INTO `terms` (`id`, `term_name`, `academic_year`, `term_ends`, `next_term_begins`, `is_current`) VALUES
(1, 'Term 1', '2025/2026', NULL, NULL, 1),
(2, 'Term 2', '2025/2026', NULL, NULL, 0),
(3, 'Term 3', '2025/2026', NULL, NULL, 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `password_plain` varchar(255) DEFAULT NULL,
  `role` enum('admin','headteacher','teacher') NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `security_question` varchar(255) DEFAULT NULL,
  `security_answer` varchar(255) DEFAULT NULL,
  `email_verified` tinyint(1) NOT NULL DEFAULT 1,
  `email_verification_code_hash` varchar(255) DEFAULT NULL,
  `email_verification_expires_at` datetime DEFAULT NULL,
  `email_verification_attempts` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `email_verification_sent_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `password_plain`, `role`, `full_name`, `email`, `phone`, `is_active`, `created_at`, `updated_at`, `security_question`, `security_answer`) VALUES
(1, 'admin', '$2y$10$/wGLefdYZbfqmgBp4PzU0OEuG69hgg7lN63NTS.wLVsnH.XbXAEvu', 'admin', 'admin', 'System Administrator', 'admin@school.edu.gh', NULL, 1, '2026-07-29 16:36:48', '2026-08-02 19:51:53', NULL, NULL),
(2, 'headteacher', '$2y$10$/wGLefdYZbfqmgBp4PzU0OEuG69hgg7lN63NTS.wLVsnH.XbXAEvu', 'admin', 'headteacher', 'MR. EDWARD KWAME ADJEI', 'head@school.edu.gh', NULL, 1, '2026-07-29 16:36:48', '2026-08-02 19:51:53', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `weekly_enrollment`
--

CREATE TABLE `weekly_enrollment` (
  `id` int(11) NOT NULL,
  `term_name` varchar(50) NOT NULL,
  `academic_year` varchar(20) NOT NULL,
  `week_date` date NOT NULL,
  `week_no` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `active_boys` int(11) DEFAULT 0,
  `active_girls` int(11) DEFAULT 0,
  `dropout_boys` int(11) DEFAULT 0,
  `dropout_girls` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `class_name` (`class_name`);

--
-- Indexes for table `class_teachers`
--
ALTER TABLE `class_teachers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_assignment` (`class_id`,`teacher_id`),
  ADD KEY `teacher_id` (`teacher_id`);

--
-- Indexes for table `learners`
--
ALTER TABLE `learners`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admission_no` (`admission_no`),
  ADD KEY `class_id` (`class_id`),
  ADD KEY `created_by` (`created_by`);

--
-- Indexes for table `matron_records`
--
ALTER TABLE `matron_records`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `report_submissions`
--
ALTER TABLE `report_submissions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `learner_id` (`learner_id`),
  ADD KEY `term_id` (`term_id`),
  ADD KEY `class_id` (`class_id`),
  ADD KEY `teacher_id` (`teacher_id`);

--
-- Indexes for table `school_settings`
--
ALTER TABLE `school_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `scores`
--
ALTER TABLE `scores`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_score` (`learner_id`,`subject_id`,`term_id`),
  ADD KEY `subject_id` (`subject_id`),
  ADD KEY `term_id` (`term_id`),
  ADD KEY `recorded_by` (`recorded_by`);

--
-- Indexes for table `staff_attendance`
--
ALTER TABLE `staff_attendance`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_daily` (`term_name`,`academic_year`,`week_no`,`staff_id`,`attendance_date`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `subject_name` (`subject_name`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `staff_id` (`staff_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `terms`
--
ALTER TABLE `terms`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `weekly_enrollment`
--
ALTER TABLE `weekly_enrollment`
  ADD PRIMARY KEY (`id`),
  ADD KEY `class_id` (`class_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `class_teachers`
--
ALTER TABLE `class_teachers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `learners`
--
ALTER TABLE `learners`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `matron_records`
--
ALTER TABLE `matron_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `report_submissions`
--
ALTER TABLE `report_submissions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `school_settings`
--
ALTER TABLE `school_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `scores`
--
ALTER TABLE `scores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=65;

--
-- AUTO_INCREMENT for table `staff_attendance`
--
ALTER TABLE `staff_attendance`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `terms`
--
ALTER TABLE `terms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `weekly_enrollment`
--
ALTER TABLE `weekly_enrollment`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `class_teachers`
--
ALTER TABLE `class_teachers`
  ADD CONSTRAINT `class_teachers_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `class_teachers_ibfk_2` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `learners`
--
ALTER TABLE `learners`
  ADD CONSTRAINT `learners_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `learners_ibfk_2` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `report_submissions`
--
ALTER TABLE `report_submissions`
  ADD CONSTRAINT `report_submissions_ibfk_1` FOREIGN KEY (`learner_id`) REFERENCES `learners` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `report_submissions_ibfk_2` FOREIGN KEY (`term_id`) REFERENCES `terms` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `report_submissions_ibfk_3` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `report_submissions_ibfk_4` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `scores`
--
ALTER TABLE `scores`
  ADD CONSTRAINT `scores_ibfk_1` FOREIGN KEY (`learner_id`) REFERENCES `learners` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `scores_ibfk_2` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `scores_ibfk_3` FOREIGN KEY (`term_id`) REFERENCES `terms` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `scores_ibfk_4` FOREIGN KEY (`recorded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `teachers`
--
ALTER TABLE `teachers`
  ADD CONSTRAINT `teachers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `weekly_enrollment`
--
ALTER TABLE `weekly_enrollment`
  ADD CONSTRAINT `weekly_enrollment_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
