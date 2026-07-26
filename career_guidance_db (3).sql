-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 27, 2026 at 12:55 AM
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
(9, 'Database Fundamentals (SQL & MySQL)', 'Gain a strong foundation in relational databases using SQL and MySQL. Learn how to create databases, write queries, manage data, and design efficient database structures.', 'basic', 20, NULL, NULL, '2026-07-04 10:41:31', '2026-07-04 10:41:31', 0),
(10, 'Advanced Full-Stack Development', 'Instructor-led advanced track covering full-stack web development with real-world projects.', 'advanced', 25, NULL, NULL, '2026-07-26 11:24:55', '2026-07-26 11:24:55', 1),
(11, 'Data Science & Machine Learning', 'Master data analysis, statistical modeling, and machine learning algorithms using Python, Pandas, and Scikit-learn with real-world projects.', 'advanced', 30, NULL, NULL, '2026-07-26 08:01:54', '2026-07-26 08:01:54', 1),
(12, 'Cloud Computing with AWS', 'Instructor-led track covering AWS core services, cloud architecture, deployment pipelines, and hands-on labs for real-world cloud infrastructure.', 'advanced', 25, NULL, NULL, '2026-07-26 08:01:54', '2026-07-26 08:01:54', 0),
(13, 'Mobile App Development with Flutter', 'Build and ship cross-platform mobile apps using Flutter and Dart, covering state management, APIs, and app store deployment.', 'advanced', 25, NULL, NULL, '2026-07-26 08:01:54', '2026-07-26 08:01:54', 0),
(14, 'Ethical Hacking & Penetration Testing', 'Advanced offensive security track covering network penetration testing, vulnerability assessment, and real-world red-teaming exercises.', 'advanced', 30, NULL, NULL, '2026-07-26 08:01:54', '2026-07-26 08:01:54', 1);

-- --------------------------------------------------------

--
-- Table structure for table `course_applications`
--

CREATE TABLE `course_applications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `country` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `highest_qualification` varchar(255) NOT NULL,
  `current_status` varchar(255) NOT NULL,
  `previous_experience` text DEFAULT NULL,
  `skill_level` varchar(255) NOT NULL,
  `preferred_learning_mode` varchar(255) NOT NULL,
  `preferred_batch_timing` varchar(255) NOT NULL,
  `motivation` text NOT NULL,
  `declaration_accepted` tinyint(1) NOT NULL DEFAULT 0,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `admin_notes` text DEFAULT NULL,
  `reviewed_by` bigint(20) UNSIGNED DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `enrollment_requested_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `course_applications`
--

INSERT INTO `course_applications` (`id`, `user_id`, `course_id`, `full_name`, `email`, `phone`, `country`, `city`, `highest_qualification`, `current_status`, `previous_experience`, `skill_level`, `preferred_learning_mode`, `preferred_batch_timing`, `motivation`, `declaration_accepted`, `status`, `admin_notes`, `reviewed_by`, `reviewed_at`, `enrollment_requested_at`, `created_at`, `updated_at`) VALUES
(3, 21, 11, 'zaha noor', 'zaha123@gmail.com', '12345678', 'pakistan', 'karachi', 'inter', 'student', 'none', 'beginner', 'online', 'morning', 'i have interest in it', 1, 'pending', NULL, NULL, NULL, NULL, '2026-07-26 13:45:45', '2026-07-26 13:45:45');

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
  `is_test_completed` tinyint(1) NOT NULL DEFAULT 0,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `course_user`
--

INSERT INTO `course_user` (`id`, `course_id`, `is_completed`, `is_test_completed`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 2, 0, 0, 4, NULL, NULL),
(2, 2, 0, 0, 6, NULL, NULL),
(3, 2, 0, 0, 7, NULL, NULL),
(4, 2, 0, 0, 9, NULL, NULL),
(5, 2, 0, 0, 12, NULL, NULL),
(6, 2, 1, 0, 18, '2026-07-21 17:27:35', '2026-07-21 17:27:35'),
(7, 3, 0, 0, 18, '2026-07-21 17:57:16', '2026-07-21 17:57:16'),
(10, 4, 0, 0, 18, '2026-07-21 18:21:28', '2026-07-21 18:21:28'),
(12, 2, 1, 0, 19, '2026-07-24 12:24:33', '2026-07-24 12:24:33'),
(13, 5, 0, 0, 19, '2026-07-21 18:52:02', '2026-07-21 18:52:02'),
(14, 3, 0, 0, 19, '2026-07-21 18:52:33', '2026-07-21 18:52:33'),
(15, 4, 0, 0, 19, '2026-07-21 18:52:58', '2026-07-21 18:52:58'),
(16, 6, 0, 0, 19, '2026-07-22 15:54:14', '2026-07-22 15:54:14'),
(17, 7, 0, 0, 19, '2026-07-22 15:58:02', '2026-07-22 15:58:02'),
(18, 8, 0, 0, 19, '2026-07-22 18:20:01', '2026-07-22 18:20:01'),
(19, 9, 0, 0, 19, '2026-07-22 18:31:03', '2026-07-22 18:31:03'),
(20, 2, 1, 0, 20, '2026-07-25 07:11:05', '2026-07-25 07:11:05'),
(21, 3, 0, 0, 20, '2026-07-24 19:14:46', '2026-07-24 19:14:46'),
(22, 4, 0, 0, 20, '2026-07-25 05:48:11', '2026-07-25 05:48:11'),
(23, 3, 1, 0, 21, '2026-07-26 17:48:43', '2026-07-26 17:48:43');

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
-- Table structure for table `internships`
--

CREATE TABLE `internships` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `company` varchar(255) NOT NULL,
  `location` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'Remote',
  `category` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `requirements` text DEFAULT NULL,
  `linkedin_link` varchar(255) NOT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `internships`
--

INSERT INTO `internships` (`id`, `title`, `company`, `location`, `type`, `category`, `description`, `requirements`, `linkedin_link`, `latitude`, `longitude`, `created_at`, `updated_at`) VALUES
(1, 'Curriculum Development Intern', 'EduFutures Org', 'Karachi, Pakistan', 'Remote', 'Education', 'Help us design and structure interactive learning modules for school students.', 'Good communication and content writing skills.', 'https://www.linkedin.com/jobs/', 24.86070000, 67.00110000, '2026-07-26 13:57:27', '2026-07-26 13:57:27'),
(2, 'EdTech Software Engineer Intern', 'CodeSkills Ltd', 'Lahore, Pakistan', 'Full-time', 'Tech', 'Work on scaling our online learning platform using Laravel and Vue.js.', 'Basic PHP and Web development knowledge.', 'https://www.linkedin.com/jobs/', 31.52040000, 74.35870000, '2026-07-26 13:57:27', '2026-07-26 13:57:27'),
(3, 'UI/UX Product Design Intern', 'CreativeMind Studio', 'Islamabad, Pakistan', 'Remote', 'Design', 'Create user-friendly wireframes, prototypes, and mobile interfaces for student dashboards.', 'Figma proficiency and portfolio of design projects.', 'https://www.linkedin.com/jobs/', 33.68440000, 73.04790000, '2026-07-26 13:57:27', '2026-07-26 13:57:27'),
(4, 'Digital Marketing & Growth Intern', 'EduReach Media', 'Karachi, Pakistan', 'Part-time', 'Marketing', 'Manage social media campaigns, SEO content, and student community engagement.', 'Experience with Canva, Meta Ads, and social media management.', 'https://www.linkedin.com/jobs/', 24.89340000, 67.02810000, '2026-07-26 13:57:27', '2026-07-26 13:57:27'),
(5, 'Educational Data Analyst Intern', 'Insight Analytics', 'Peshawar, Pakistan', 'Remote', 'Tech', 'Analyze student course completion rates and generate actionable learning insights.', 'Python, SQL, and Excel reporting skills.', 'https://www.linkedin.com/jobs/', 34.01510000, 71.52490000, '2026-07-26 13:57:27', '2026-07-26 13:57:27'),
(6, 'Academic Content Writer', 'Global Scholars Network', 'Rawalpindi, Pakistan', 'Remote', 'Education', 'Write high-quality blogs, study guides, and scholarship information for students.', 'Strong English grammar and research capabilities.', 'https://www.linkedin.com/jobs/', 33.56510000, 73.01690000, '2026-07-26 13:57:27', '2026-07-26 13:57:27'),
(7, 'Graphic & Visual Arts Intern', 'PixelCraft Education', 'Faisalabad, Pakistan', 'Full-time', 'Design', 'Design course banners, social posts, and educational infographics.', 'Adobe Photoshop & Illustrator proficiency.', 'https://www.linkedin.com/jobs/', 31.45040000, 73.13500000, '2026-07-26 13:57:27', '2026-07-26 13:57:27'),
(8, 'AI Learning Assistant Intern', 'NextGen AI Labs', 'Lahore, Pakistan', 'Full-time', 'Tech', 'Assist in fine-tuning AI models for automated student grading and feedback.', 'Basic understanding of Python and LLM prompt engineering.', 'https://www.linkedin.com/jobs/', 31.48150000, 74.30300000, '2026-07-26 13:57:27', '2026-07-26 13:57:27'),
(9, 'HR & Student Relations Intern', 'EduFutures Org', 'Karachi, Pakistan', 'On-site', 'Management', 'Manage student onboarding, mentorship sessions, and internship feedback.', 'Strong interpersonal and organization skills.', 'https://www.linkedin.com/jobs/', 24.82970000, 67.07380000, '2026-07-26 13:57:27', '2026-07-26 13:57:27'),
(10, 'Cyber Security Analyst Intern', 'SecureNet PK', 'Islamabad, Pakistan', 'Remote', 'Tech', 'Monitor platform security, conduct vulnerability scans, and safeguard student data.', 'Basic understanding of Web Security & Ethical Hacking fundamentals.', 'https://www.linkedin.com/jobs/', 33.72940000, 73.09310000, '2026-07-26 13:57:27', '2026-07-26 13:57:27');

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
(7, '2026_06_10_211730_create_course_contents_table', 3),
(8, '2026_07_21_001007_add_credits_to_users_table', 4),
(9, '2026_07_24_164245_add_is_test_completed_to_course_user_table', 5),
(10, '2026_07_25_211314_create_internships_table', 5),
(11, '2026_07_26_120057_create_course_applications_table', 6);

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

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('KnkkHvFR5wx2g3YVIsjaB61cQZuwyt35LuC1fKtN', 21, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiSXQ1OU5yN001dDdnUnYyeGI3N1RHQ2Zuamg1QnQ0UHNjMDBiQkt3NSI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9jb3Vyc2VzIjtzOjU6InJvdXRlIjtzOjE4OiJ1c2VyLmNvdXJzZXMuaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyMTt9', 1785106410);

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
(20, 'saim', 'saim@gmail.com', NULL, '$2y$12$kDcrSYP5hAwjTAmNjfVIoO3XCESSdtmaoQ94nSYabvks0c0O98bd.', NULL, 'student', 75, '2026-07-24 19:12:12', '2026-07-25 05:48:11'),
(21, 'zaha noor', 'zaha123@gmail.com', NULL, '$2y$12$ORBoZzHns52yvMD5.nUUVeL2RBViCRWrRpQogYPvgDFXEa5z3aeiG', NULL, 'student', 15, '2026-07-26 06:28:41', '2026-07-26 06:29:10');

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
-- Indexes for table `course_applications`
--
ALTER TABLE `course_applications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `course_applications_user_id_foreign` (`user_id`),
  ADD KEY `course_applications_course_id_foreign` (`course_id`),
  ADD KEY `course_applications_reviewed_by_foreign` (`reviewed_by`);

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
-- Indexes for table `internships`
--
ALTER TABLE `internships`
  ADD PRIMARY KEY (`id`);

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `course_applications`
--
ALTER TABLE `course_applications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `course_contents`
--
ALTER TABLE `course_contents`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `course_user`
--
ALTER TABLE `course_user`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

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
-- AUTO_INCREMENT for table `internships`
--
ALTER TABLE `internships`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `course_applications`
--
ALTER TABLE `course_applications`
  ADD CONSTRAINT `course_applications_course_id_foreign` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `course_applications_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `course_applications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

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
