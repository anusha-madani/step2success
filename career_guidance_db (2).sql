-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 25, 2026 at 02:57 PM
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
-- Database: `career_guidance_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `level` varchar(100) NOT NULL,
  `price_credits` int(11) NOT NULL DEFAULT 0,
  `file_path` varchar(255) DEFAULT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `title`, `description`, `level`, `price_credits`, `file_path`, `thumbnail`, `created_at`, `updated_at`, `is_featured`) VALUES
(2, 'Frontend Development', 'Learn to build modern, responsive, and interactive websites using HTML, CSS, JavaScript, and Bootstrap. Master the fundamentals of web design and create user-friendly interfaces.', 'basic', 10, 'uploads/courses/ahGhmuVhckIgr7kO0SWvCINSZTNzo9xOApujFXJA.pdf', NULL, '2026-05-08 05:31:17', '2026-05-08 05:31:17', 0),
(3, 'Microsoft Office (Word, Excel & PowerPoint)', 'Develop practical skills in Microsoft Word, Excel, and PowerPoint to create professional documents, analyze data, and deliver impactful presentations for work and study.', 'basic', 25, 'uploads/courses/i20Jvzkfe7STcsPWIhAoDN6IQ0trTN2Gy72hOCfE.pdf', NULL, '2026-05-08 05:34:24', '2026-05-08 05:34:24', 0),
(4, 'UI/UX Design', 'Learn the fundamentals of UI/UX design using Figma. Create visually appealing interfaces, wireframes, and prototypes while understanding user-centered design principles.', 'basic', 25, NULL, NULL, '2026-07-04 10:30:40', '2026-07-04 10:30:40', 0),
(5, 'Digital Marketing', 'Discover essential digital marketing strategies including social media marketing, SEO, email marketing, and online advertising to effectively grow businesses online.', 'basic', 15, NULL, NULL, '2026-07-04 10:30:40', '2026-07-04 10:30:40', 0),
(6, 'Git & GitHub for Beginners', 'Master version control with Git and GitHub. Learn to track code changes, collaborate with teams, manage repositories, and contribute to software projects confidently.', 'basic', 15, NULL, NULL, '2026-07-04 10:30:40', '2026-07-04 10:30:40', 0),
(7, 'Cybersecurity Fundamentals', 'Understand the basics of cybersecurity, online safety, network security, and common cyber threats. Learn best practices to protect digital systems and sensitive information.', 'basic', 25, NULL, NULL, '2026-07-04 10:41:31', '2026-07-04 10:41:31', 0),
(8, 'Graphic Design', 'Learn the principles of graphic design and create eye-catching visuals using industry-standard tools. Explore typography, color theory, branding, and social media design.', 'basic', 20, NULL, NULL, '2026-07-04 10:41:31', '2026-07-04 10:41:31', 0),
(9, 'Database Fundamentals (SQL & MySQL)', 'Gain a strong foundation in relational databases using SQL and MySQL. Learn how to create databases, write queries, manage data, and design efficient database structures.', 'basic', 20, NULL, NULL, '2026-07-04 10:41:31', '2026-07-04 10:41:31', 0);

-- --------------------------------------------------------

--
-- Table structure for table `course_contents`
--

CREATE TABLE `course_contents` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `type` enum('pdf','video') NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `course_user`
--

CREATE TABLE `course_user` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `is_completed` tinyint(1) NOT NULL DEFAULT 0,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `course_user`
--

INSERT INTO `course_user` (`id`, `course_id`, `is_completed`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 2, 0, 4, NULL, NULL),
(2, 2, 0, 6, NULL, NULL),
(3, 2, 0, 7, NULL, NULL),
(4, 2, 0, 9, NULL, NULL),
(5, 2, 0, 12, NULL, NULL),
(6, 2, 1, 18, '2026-07-21 17:27:35', '2026-07-21 17:27:35'),
(7, 3, 0, 18, '2026-07-21 17:57:16', '2026-07-21 17:57:16'),
(10, 4, 0, 18, '2026-07-21 18:21:28', '2026-07-21 18:21:28'),
(12, 2, 1, 19, '2026-07-24 12:24:33', '2026-07-24 12:24:33'),
(13, 5, 0, 19, '2026-07-21 18:52:02', '2026-07-21 18:52:02'),
(14, 3, 0, 19, '2026-07-21 18:52:33', '2026-07-21 18:52:33'),
(15, 4, 0, 19, '2026-07-21 18:52:58', '2026-07-21 18:52:58'),
(16, 6, 0, 19, '2026-07-22 15:54:14', '2026-07-22 15:54:14'),
(17, 7, 0, 19, '2026-07-22 15:58:02', '2026-07-22 15:58:02'),
(18, 8, 0, 19, '2026-07-22 18:20:01', '2026-07-22 18:20:01'),
(19, 9, 0, 19, '2026-07-22 18:31:03', '2026-07-22 18:31:03'),
(20, 2, 1, 20, '2026-07-25 07:11:05', '2026-07-25 07:11:05'),
(21, 3, 0, 20, '2026-07-24 19:14:46', '2026-07-24 19:14:46'),
(22, 4, 0, 20, '2026-07-25 05:48:11', '2026-07-25 05:48:11');

-- --------------------------------------------------------

--
-- Table structure for table `credit_transactions`
--

CREATE TABLE `credit_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `amount` int(11) NOT NULL,
  `description` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_03_07_191329_create_credit_transactions_table', 1),
(5, '2026_05_06_102946_create_courses_table', 1),
(6, '2026_05_08_110123_create_course_user_table', 2),
(7, '2026_06_10_211730_create_course_contents_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'student',
  `credits` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `role`, `credits`, `created_at`, `updated_at`) VALUES
(1, 'Laiba', 'laiba@gmail.com', NULL, '$2y$12$vmvem1pUhte3DRYU5ft2P.1zs/0/oGXIq/.jhnKmyLk2XUpErT7Au', NULL, 'admin\r\n', 0, '2026-05-06 06:12:58', '2026-05-06 06:12:58'),
(2, 'hamza', 'hamza@gmail.com', NULL, '$2y$12$R6X.5oZfUa2hP/mP1S5OhuVjY6f.BNo2lR2v.C8eZJ3kK2A5T/K/6', NULL, 'admin', 0, NULL, NULL),
(4, 'Kashaf', 'kashaf@gmail.com', NULL, '$2y$12$.lAVhM1I5/W/wfsqG2D9tunp206i.suglg9yd/mc1Vlsc8urqSbW.', NULL, 'student', 5, '2026-05-11 03:24:12', '2026-05-13 15:52:34'),
(5, 'hareem', 'hareem@gmail.com', NULL, '$2y$12$90bg/U0Ltf1EBQFTbKeR6ezpqlA.WGv7/JSSQOKTIZuOiS7l61X2a', NULL, 'student', 15, '2026-06-02 13:54:29', '2026-06-02 13:54:29'),
(6, 'Amimah', 'amimah@gmail.com', NULL, '$2y$12$/d1LGw8/PkQBPGGycQVeHuHMnnoZfpK/LWkrE1im70XSAQ4bbtt2.', NULL, 'student', 15, '2026-06-10 15:59:12', '2026-06-10 15:59:12'),
(7, 'amna', 'amna@gmail.com', NULL, '$2y$12$2A.OA3brImOQQCVV00PwdOShkk7Gh5tMwbA7dwZdfYZwr10umEKiW', NULL, 'student', 5, '2026-07-02 14:40:40', '2026-07-04 05:31:13'),
(8, 'anas', 'anas@gmail.com', NULL, '$2y$12$GFmQKI1g3hF8675Tr46mnujn8t6H0SmXlicwsDsv9xdywXm3nnXGK', NULL, 'student', 15, '2026-07-04 06:12:56', '2026-07-04 06:12:56'),
(9, 'adeeba', 'adeeba@gmail.com', NULL, '$2y$12$9CQ7bqykAnMzajzoeq2X1u9vGnzicBlfoyCPywHoU//m4b0.PnXlS', NULL, 'student', 5, '2026-07-08 12:43:42', '2026-07-08 12:44:29'),
(10, 'asher', 'asher@gmail.com', NULL, '$2y$12$zaqlcH4VEVix7vwSSC6ikOY/lT8kt2ORAGyXxPancCmFOSFOUOD1a', NULL, 'student', 15, '2026-07-14 15:48:06', '2026-07-14 15:48:06'),
(11, 'asher', 'asher11@gmail.com', NULL, '$2y$12$duDyMc15nheUm6tf3tXnhOgsRk4XJQeluCW.4jvTjE4LXMSiylTPy', NULL, 'student', 15, '2026-07-14 15:48:47', '2026-07-14 15:48:47'),
(12, 'asher', 'asher20@gmail.com', NULL, '$2y$12$96Tr09/gu0GR.THaLIJVDe6Bp48magCZ5q3E6nFYS3cMjPHXXvI8G', NULL, 'student', 5, '2026-07-14 15:49:39', '2026-07-14 15:50:17'),
(13, 'ahmed', 'ahmed@gmail.com', NULL, '$2y$12$0J67taIM25kbDnNxtlHADeeGlq0DFJExN.Ek7BBgSaKnl0LuHtuy2', NULL, 'student', 15, '2026-07-14 17:03:45', '2026-07-14 17:03:45'),
(14, 'alina', 'alina@gmail.com', NULL, '$2y$12$dsnE1o0fNnEE158L1ZyU7.G5RCQFgz32XDi9tS3CHnR6/dBimEIqS', NULL, 'student', 15, '2026-07-16 14:38:55', '2026-07-16 14:38:55'),
(15, 'umer', 'umer@gmail.com', NULL, '$2y$12$L.amXQTS72sbpa.8SixE.eCYZUU2cIYQIgpSdExawQ82Pi1tlYPAq', NULL, 'student', 15, '2026-07-20 15:17:43', '2026-07-20 15:17:43'),
(16, 'kinzaa', 'kinzaa@gmail.com', NULL, '$2y$12$V.XGigrRcv/qaRccnzrGs.DrkC46o0D66wUGQTulY7xqHoexGyPKq', NULL, 'student', 15, '2026-07-20 17:24:40', '2026-07-20 17:24:40'),
(17, 'lia', 'lia@gmail.com', NULL, '$2y$12$JORgX/C8xTuwpWYiaApZpu4l25fqun68tbpFtrVNSLB7gxMFgWu56', NULL, 'student', 15, '2026-07-21 07:39:44', '2026-07-21 07:39:44'),
(18, 'ansaa', 'ansaa@gmail.com', NULL, '$2y$12$PMF0dOjFz0gONRoTPkGOEuxtuf/Qw9X..e6PsMvQ9eW258Msy.9r.', NULL, 'student', 5, '2026-07-21 17:16:57', '2026-07-21 18:21:28'),
(19, 'raees', 'raees@gmail.com', NULL, '$2y$12$3C1ax9sar76e4JkPy56XmOuE6RRXEsm9R3LJHDESVHycQ1AXR7n.2', NULL, 'student', 115, '2026-07-21 18:45:32', '2026-07-22 18:31:03'),
(20, 'saim', 'saim@gmail.com', NULL, '$2y$12$kDcrSYP5hAwjTAmNjfVIoO3XCESSdtmaoQ94nSYabvks0c0O98bd.', NULL, 'student', 75, '2026-07-24 19:12:12', '2026-07-25 05:48:11');

--
-- Indexes for dumped tables
--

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
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `course_contents`
--
ALTER TABLE `course_contents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_contents_course_id_foreign` (`course_id`);

--
-- Indexes for table `course_user`
--
ALTER TABLE `course_user`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_user_course_id_foreign` (`course_id`),
  ADD KEY `course_user_user_id_foreign` (`user_id`);

--
-- Indexes for table `credit_transactions`
--
ALTER TABLE `credit_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `credit_transactions_user_id_foreign` (`user_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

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
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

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
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `course_contents`
--
ALTER TABLE `course_contents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `course_user`
--
ALTER TABLE `course_user`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `credit_transactions`
--
ALTER TABLE `credit_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `course_contents`
--
ALTER TABLE `course_contents`
  ADD CONSTRAINT `course_contents_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `course_user`
--
ALTER TABLE `course_user`
  ADD CONSTRAINT `course_user_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `course_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `credit_transactions`
--
ALTER TABLE `credit_transactions`
  ADD CONSTRAINT `credit_transactions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
