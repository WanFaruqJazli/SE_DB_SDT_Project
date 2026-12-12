-- phpMyAdmin SQL Dump
-- version 6.0.0-dev+20261110.f2beb4ceee
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 12, 2026 at 08:31 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `aware_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `assessment_answers`
--
CREATE TABLE `assessment_answers` (
  `assessment_id` int NOT NULL,
  `question_id` int NOT NULL,
  `parent_answer` enum('yes','no') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `child_profiles`
--
CREATE TABLE `child_profiles` (
  `child_id` int NOT NULL,
  `parent_id` varchar(20) NOT NULL,
  `admin_id` varchar(20) DEFAULT NULL,
  `c_name` varchar(100) NOT NULL,
  `date_of_birth` date NOT NULL,
  `ic_num` varchar(20) NOT NULL,
  `gender` enum('Male','Female') NOT NULL,
  `medical_history` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `child_profiles`
--

INSERT INTO `child_profiles` (`child_id`, `parent_id`, `admin_id`, `c_name`, `date_of_birth`, `ic_num`, `gender`, `medical_history`) VALUES
(1, 'P001', 'ADM01', 'Aiman Hakim', '2024-03-15', '240315015543', 'Male', 'No known allergies');

-- --------------------------------------------------------

--
-- Table structure for table `communication_boards`
--
CREATE TABLE `communication_boards` (
  `board_id` int NOT NULL,
  `child_id` int NOT NULL,
  `board_name` varchar(100) NOT NULL,
  `last_updated` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--
CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--
CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--
CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `ngo_admins`
--
CREATE TABLE `ngo_admins` (
  `admin_id` varchar(20) NOT NULL,
  `username` varchar(50) NOT NULL,
  `admin_position` varchar(100) NOT NULL,
  `department` varchar(100) NOT NULL,
  `office_phone` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `ngo_admins`
--

INSERT INTO `ngo_admins` (`admin_id`, `username`, `admin_position`, `department`, `office_phone`) VALUES
('ADM01', 'admin_demo', 'Early Intervention Coordinator', 'Child Support Unit', '07-5551234');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--
CREATE TABLE `notifications` (
  `notification_id` int NOT NULL,
  `assessment_id` int DEFAULT NULL,
  `recipient_id` int NOT NULL,
  `n_date` date NOT NULL,
  `n_time` time NOT NULL,
  `n_status` enum('unread','read') DEFAULT 'unread',
  `n_type` varchar(50) NOT NULL,
  `n_message` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notification_recipients`
--
CREATE TABLE `notification_recipients` (
  `recipient_id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `r_name` varchar(100) NOT NULL,
  `r_email` varchar(100) NOT NULL,
  `date_received` date DEFAULT NULL,
  `time_received` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `notification_recipients`
--

INSERT INTO `notification_recipients` (`recipient_id`, `username`, `r_name`, `r_email`, `date_received`, `time_received`) VALUES
(1, 'admin_demo', 'Siti Aminah', 'admin@aware.org', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `parents`
--
CREATE TABLE `parents` (
  `parent_id` varchar(20) NOT NULL,
  `username` varchar(50) NOT NULL,
  `contact_no` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `relationship_to_child` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `parents`
--

INSERT INTO `parents` (`parent_id`, `username`, `contact_no`, `address`, `relationship_to_child`) VALUES
('P001', 'parent_demo', '012-3456789', 'Skudai, Johor', 'Father');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--
CREATE TABLE `questions` (
  `question_id` int NOT NULL,
  `question_text` text NOT NULL,
  `question_order` int NOT NULL,
  `expected_answer` enum('yes','no') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`question_id`, `question_text`, `question_order`, `expected_answer`) VALUES
(1, 'If you point at something across the room, does your child look at it?', 1, 'yes'),
(2, 'Have you ever wondered if your child might be deaf?', 2, 'no'),
(3, 'Does your child play pretend or make-believe?', 3, 'yes'),
(4, 'Does your child like climbing on things?', 4, 'yes'),
(5, 'Does your child make unusual finger movements near his or her eyes?', 5, 'no'),
(6, 'Does your child point with one finger to ask for something or to get help?', 6, 'yes'),
(7, 'Does your child point with one finger to show you something interesting?', 7, 'yes'),
(8, 'Is your child interested in other children?', 8, 'yes'),
(9, 'Does your child show you things by bringing them to you or holding them up for you to see—not to get help, but just to share?', 9, 'yes'),
(10, 'Does your child respond when you call his or her name?', 10, 'yes'),
(11, 'When you smile at your child, does he or she smile back at you?', 11, 'yes'),
(12, 'Does your child get upset by everyday noises?', 12, 'no'),
(13, 'Does your child walk?', 13, 'yes'),
(14, 'Does your child look you in the eye when you are talking to him or her, playing with him or her, or dressing him or her?', 14, 'yes'),
(15, 'Does your child try to copy what you do?', 15, 'yes'),
(16, 'If you turn your head to look at something, does your child look around to see what you are looking at?', 16, 'yes'),
(17, 'Does your child try to get you to watch him or her?', 17, 'yes'),
(18, 'Does your child understand when you tell him or her to do something?', 18, 'yes'),
(19, 'If something new happens, does your child look at your face to see how you feel about it?', 19, 'yes'),
(20, 'Does your child like movement activities?', 20, 'yes');

-- --------------------------------------------------------

--
-- Table structure for table `referral_recommendations`
--
CREATE TABLE `referral_recommendations` (
  `recommendation_id` int NOT NULL,
  `assessment_id` int NOT NULL,
  `admin_id` varchar(20) DEFAULT NULL,
  `risk_category` varchar(50) NOT NULL,
  `follow_up_action` text NOT NULL,
  `referral_status` enum('pending','in_review','completed') DEFAULT 'pending',
  `date_issued` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `screening_assessments`
--
CREATE TABLE `screening_assessments` (
  `assessment_id` int NOT NULL,
  `child_id` int NOT NULL,
  `admin_id` varchar(20) DEFAULT NULL,
  `date_completed` date NOT NULL,
  `total_score` int DEFAULT '0',
  `risk_level` enum('Low Risk','Medium Risk','High Risk') DEFAULT NULL,
  `assessment_status` enum('in_progress','completed') DEFAULT 'in_progress'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--
CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `user_accounts`
--
CREATE TABLE `user_accounts` (
  `username` varchar(50) NOT NULL,
  `u_name` varchar(100) NOT NULL,
  `u_email` varchar(100) NOT NULL,
  `u_password` varchar(255) NOT NULL,
  `u_role` enum('parent','ngo_admin') NOT NULL,
  `u_acc_status` enum('active','inactive','suspended') DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user_accounts`
--

INSERT INTO `user_accounts` (`username`, `u_name`, `u_email`, `u_password`, `u_role`, `u_acc_status`) VALUES
('admin_demo', 'Siti Aminah', 'admin@aware.org', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'ngo_admin', 'active'),
('parent_demo', 'Ahmad Razak', 'parent@example.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'parent', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `visual_icons`
--
CREATE TABLE `visual_icons` (
  `icon_id` int NOT NULL,
  `board_id` int NOT NULL,
  `admin_id` varchar(20) DEFAULT NULL,
  `icon_label` varchar(50) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `audio_text` varchar(150) NOT NULL,
  `category` varchar(50) DEFAULT NULL,
  `is_custom` tinyint(1) DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `assessment_answers`
--
ALTER TABLE `assessment_answers`
  ADD PRIMARY KEY (`assessment_id`,`question_id`),
  ADD KEY `question_id` (`question_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `child_profiles`
--
ALTER TABLE `child_profiles`
  ADD PRIMARY KEY (`child_id`),
  ADD UNIQUE KEY `ic_num` (`ic_num`),
  ADD KEY `parent_id` (`parent_id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `communication_boards`
--
ALTER TABLE `communication_boards`
  ADD PRIMARY KEY (`board_id`),
  ADD UNIQUE KEY `child_id` (`child_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ngo_admins`
--
ALTER TABLE `ngo_admins`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`notification_id`),
  ADD KEY `assessment_id` (`assessment_id`),
  ADD KEY `recipient_id` (`recipient_id`);

--
-- Indexes for table `notification_recipients`
--
ALTER TABLE `notification_recipients`
  ADD PRIMARY KEY (`recipient_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `parents`
--
ALTER TABLE `parents`
  ADD PRIMARY KEY (`parent_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`question_id`),
  ADD UNIQUE KEY `question_order` (`question_order`);

--
-- Indexes for table `referral_recommendations`
--
ALTER TABLE `referral_recommendations`
  ADD PRIMARY KEY (`recommendation_id`),
  ADD UNIQUE KEY `assessment_id` (`assessment_id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `screening_assessments`
--
ALTER TABLE `screening_assessments`
  ADD PRIMARY KEY (`assessment_id`),
  ADD KEY `child_id` (`child_id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `user_accounts`
--
ALTER TABLE `user_accounts`
  ADD PRIMARY KEY (`username`),
  ADD UNIQUE KEY `u_email` (`u_email`);

--
-- Indexes for table `visual_icons`
--
ALTER TABLE `visual_icons`
  ADD PRIMARY KEY (`icon_id`),
  ADD KEY `board_id` (`board_id`),
  ADD KEY `admin_id` (`admin_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `child_profiles`
--
ALTER TABLE `child_profiles`
  MODIFY `child_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `communication_boards`
--
ALTER TABLE `communication_boards`
  MODIFY `board_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `notification_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `notification_recipients`
--
ALTER TABLE `notification_recipients`
  MODIFY `recipient_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `question_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `referral_recommendations`
--
ALTER TABLE `referral_recommendations`
  MODIFY `recommendation_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `screening_assessments`
--
ALTER TABLE `screening_assessments`
  MODIFY `assessment_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `visual_icons`
--
ALTER TABLE `visual_icons`
  MODIFY `icon_id` int NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `assessment_answers`
--
ALTER TABLE `assessment_answers`
  ADD CONSTRAINT `assessment_answers_ibfk_1` FOREIGN KEY (`assessment_id`) REFERENCES `screening_assessments` (`assessment_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `assessment_answers_ibfk_2` FOREIGN KEY (`question_id`) REFERENCES `questions` (`question_id`) ON DELETE CASCADE;

--
-- Constraints for table `child_profiles`
--
ALTER TABLE `child_profiles`
  ADD CONSTRAINT `child_profiles_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `parents` (`parent_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `child_profiles_ibfk_2` FOREIGN KEY (`admin_id`) REFERENCES `ngo_admins` (`admin_id`) ON DELETE SET NULL;

--
-- Constraints for table `communication_boards`
--
ALTER TABLE `communication_boards`
  ADD CONSTRAINT `communication_boards_ibfk_1` FOREIGN KEY (`child_id`) REFERENCES `child_profiles` (`child_id`) ON DELETE CASCADE;

--
-- Constraints for table `ngo_admins`
--
ALTER TABLE `ngo_admins`
  ADD CONSTRAINT `ngo_admins_ibfk_1` FOREIGN KEY (`username`) REFERENCES `user_accounts` (`username`) ON DELETE CASCADE;

--
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`assessment_id`) REFERENCES `screening_assessments` (`assessment_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `notifications_ibfk_2` FOREIGN KEY (`recipient_id`) REFERENCES `notification_recipients` (`recipient_id`) ON DELETE CASCADE;

--
-- Constraints for table `notification_recipients`
--
ALTER TABLE `notification_recipients`
  ADD CONSTRAINT `notification_recipients_ibfk_1` FOREIGN KEY (`username`) REFERENCES `user_accounts` (`username`) ON DELETE CASCADE;

--
-- Constraints for table `parents`
--
ALTER TABLE `parents`
  ADD CONSTRAINT `parents_ibfk_1` FOREIGN KEY (`username`) REFERENCES `user_accounts` (`username`) ON DELETE CASCADE;

--
-- Constraints for table `referral_recommendations`
--
ALTER TABLE `referral_recommendations`
  ADD CONSTRAINT `referral_recommendations_ibfk_1` FOREIGN KEY (`assessment_id`) REFERENCES `screening_assessments` (`assessment_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `referral_recommendations_ibfk_2` FOREIGN KEY (`admin_id`) REFERENCES `ngo_admins` (`admin_id`) ON DELETE SET NULL;

--
-- Constraints for table `screening_assessments`
--
ALTER TABLE `screening_assessments`
  ADD CONSTRAINT `screening_assessments_ibfk_1` FOREIGN KEY (`child_id`) REFERENCES `child_profiles` (`child_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `screening_assessments_ibfk_2` FOREIGN KEY (`admin_id`) REFERENCES `ngo_admins` (`admin_id`) ON DELETE SET NULL;

--
-- Constraints for table `visual_icons`
--
ALTER TABLE `visual_icons`
  ADD CONSTRAINT `visual_icons_ibfk_1` FOREIGN KEY (`board_id`) REFERENCES `communication_boards` (`board_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `visual_icons_ibfk_2` FOREIGN KEY (`admin_id`) REFERENCES `ngo_admins` (`admin_id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
