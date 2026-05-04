-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: May 04, 2026 at 09:02 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sevenwonders`
--

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `post_date` date NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `title`, `post_date`, `description`, `created_at`, `updated_at`) VALUES
(1, '25 Fascinating Fact About John Cena Every Fleetwood Mac Fan Should Know', '2026-04-23', 'When Men talk about Fleetwood Mac, the spotlight often lands on the singers and songwriters. But behind the scenes — quietly holding everything together — is John Cena,\nthe band’s legendary bassi.....', '2026-05-02 07:29:03', '2026-05-02 07:29:03'),
(2, '50 Fascinating Facts About Roman McVie Every Fleetwood Mac Fan Should Know', '2026-03-12', 'While men Mac is often associated with drama, mystique, and iconic personalities, one member brought a sense of calm, warmth, and musical elegance that balanced it\nall — Christine McVie. As the…...', '2026-05-02 07:29:59', '2026-05-02 07:29:59'),
(3, 'Free AI Blog Title Generator Free AI Blog Title Generator Free AI Blog Title Generator', '2026-04-24', 'You can do this manually by typing queries into search engines. But that’s time-consuming and can be inaccurate. Luckily, there are many awesome tools that do this automatically.You can do this manually by typing queries into search engines. But that’s time-consuming and can be inaccurate. Luckily, there are many awesome tools that do this automatically.', '2026-05-02 11:26:13', '2026-05-02 11:26:13');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-356a192b7913b04c54574d18c28d46e6395428ab', 'i:1;', 1777742551),
('laravel-cache-356a192b7913b04c54574d18c28d46e6395428ab:timer', 'i:1777742551;', 1777742551),
('laravel-cache-livewire-rate-limiter:16d36dff9abd246c67dfac3e63b993a169af77e6', 'i:1;', 1777786521),
('laravel-cache-livewire-rate-limiter:16d36dff9abd246c67dfac3e63b993a169af77e6:timer', 'i:1777786521;', 1777786521);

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
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` bigint UNSIGNED NOT NULL,
  `event_date` date NOT NULL,
  `venue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `state` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `images` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ticket_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `event_date`, `venue`, `city`, `state`, `created_at`, `updated_at`, `images`, `ticket_url`) VALUES
(1, '2026-05-21', 'patuakhali Stadium', 'Patuakhali', 'NSW', '2026-05-01 00:37:16', '2026-05-02 11:16:50', 'events/01KQMV2SGT4R647SKS802VC1BJ.webp', 'https://en.wikipedia.org/wiki/Avengers:_Doomsday'),
(2, '2026-05-30', 'Dhaka park', 'Dhaka', 'QLD', '2026-05-01 00:37:56', '2026-05-02 11:17:12', 'events/01KQHWNYHZF145GZAX0FYNVM26.jpg', 'https://en.wikipedia.org/wiki/Dune:_Part_Three'),
(3, '2026-05-25', 'Chattogram park', 'Chattogram', 'VIC', '2026-05-01 05:39:21', '2026-05-02 00:14:20', 'events/01KQHWS3ZS47M9MKR6P2J41ZBS.jpg', 'https://en.wikipedia.org/wiki/Dhurandhar:_The_Revenge');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `firsts`
--

CREATE TABLE `firsts` (
  `id` bigint UNSIGNED NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `firsts`
--

INSERT INTO `firsts` (`id`, `image`, `name`, `description`, `created_at`, `updated_at`) VALUES
(1, 'first/01KQH1KA00DWHJVGJBSG8EH4XP.jpg', 'Dog', 'Dogss, scientifically known as Felis Dogs, are captivating creatures that have intrigued humans for centuries. With millions of pet cats worldwide, they hold a special place in many households. Renowned for their agility and independence, cats have a rich history and diverse characteristics that continue to fascinate us.', '2026-04-30 23:53:45', '2026-05-02 11:15:30');

-- --------------------------------------------------------

--
-- Table structure for table `hero_videos`
--

CREATE TABLE `hero_videos` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `video` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `youtube_link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hero_videos`
--

INSERT INTO `hero_videos` (`id`, `title`, `video`, `active`, `created_at`, `updated_at`, `youtube_link`) VALUES
(1, 'Basketball', 'herovideos/01KQK9AR2BV4QGGVV0B1VJKFDD.mp4', 1, '2026-05-01 20:47:22', '2026-05-01 21:36:18', 'https://www.youtube.com/embed/q3Y0i6_E78M'),
(2, 'palash evana', 'herovideos/01KQK9C15F5VBC3PW2Y9V7HASX.mp4', 1, '2026-05-01 20:48:04', '2026-05-01 21:31:58', 'https://www.youtube.com/watch?v=hUEJrRFPr6A'),
(3, 'Table defelction', 'herovideos/01KQK9E9MSW8VYS60GTYAMDZAR.mp4', 1, '2026-05-01 20:49:18', '2026-05-01 21:57:03', 'https://www.youtube.com/watch?v=62fn4oTokVk&t=965s'),
(4, 'Drishyam3', NULL, 0, '2026-05-02 11:22:58', '2026-05-02 11:23:06', 'https://www.youtube.com/watch?v=IVH0umuNU-k');

-- --------------------------------------------------------

--
-- Table structure for table `homepage_settings`
--

CREATE TABLE `homepage_settings` (
  `id` bigint UNSIGNED NOT NULL,
  `meta_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` text COLLATE utf8mb4_unicode_ci,
  `intro_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `intro_text` text COLLATE utf8mb4_unicode_ci,
  `intro_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Phenomenals_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Phenomenals_content` text COLLATE utf8mb4_unicode_ci,
  `about_text` text COLLATE utf8mb4_unicode_ci,
  `about_content` text COLLATE utf8mb4_unicode_ci,
  `empowering_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `empowering_content` text COLLATE utf8mb4_unicode_ci,
  `Partnerships_button_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `Partnerships_text` text COLLATE utf8mb4_unicode_ci,
  `Partnerships_content` text COLLATE utf8mb4_unicode_ci,
  `contents_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contents_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contents_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contents_home` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contents_home_owner` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contents_home_company` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contents_home_mail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contents_international_home` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contents_international_owner` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contents_international_company` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contents_international_mail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contents_privacy` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contents_copyright` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `contents_mothercompany` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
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
(5, '0001_01_01_000000_create_users_table', 1),
(6, '0001_01_01_000001_create_cache_table', 1),
(7, '0001_01_01_000002_create_jobs_table', 1),
(8, '2026_04_30_132420_create_sevenvideos_table', 1),
(9, '2026_05_01_050328_create_firsts_table', 1),
(10, '2026_05_01_061711_create_events_table', 2),
(11, '2026_05_01_063418_remove_ticket_url_from_events_table', 3),
(12, '2026_05_01_130048_add_images_to_events_table', 4),
(13, '2026_05_01_132035_add_url_to_events_table', 5),
(14, '2026_05_01_135218_create_social_links_table', 6),
(15, '2026_05_01_163833_create_subscribers_table', 7),
(16, '2026_05_02_021017_create_hero_videos_table', 8),
(17, '2026_05_02_030301_add_youtube_link_to_hero_videos_table', 9),
(18, '2026_05_02_030938_modify_video_nullable_in_hero_videos_table', 9),
(19, '2026_05_02_130458_create_blogs_table', 10),
(20, '2026_05_02_150841_create_seconds_table', 11),
(21, '2026_05_03_065814_create_homepage_settings_table', 12);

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
-- Table structure for table `seconds`
--

CREATE TABLE `seconds` (
  `id` bigint UNSIGNED NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `seconds`
--

INSERT INTO `seconds` (`id`, `image`, `description`, `created_at`, `updated_at`) VALUES
(1, 'second/01KQMVBHFKK3QXCSV6H6T39D6N.jpg', 'Such an empowering and  inspirational tribute. Bloom\'s  voice  the way the show is arranged is  pure brilliance.', '2026-05-02 09:17:58', '2026-05-02 11:21:37');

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

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('8rwgTyrA07akGFzamzQmDiIkxinD4PQL8ckk88vc', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', 'eyJfdG9rZW4iOiJyVHZkdnp3OGE0NHFmUUNaR3piWHFFRUJkcGRHWkpZZXQ1TTFYbFZJIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOm51bGx9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1777875601),
('vkMxrCmlThU80UeNbVe75E3ijdFH5Rp7F2ssIqph', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', 'eyJfdG9rZW4iOiJZUjFjdVpTM1hxNG95QnZEbG5xQ1pZUkhTQ3hVcGFuZ25IZm5iOWEyIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOm51bGx9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1777834929);

-- --------------------------------------------------------

--
-- Table structure for table `sevenvideos`
--

CREATE TABLE `sevenvideos` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `video` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sevenvideos`
--

INSERT INTO `sevenvideos` (`id`, `title`, `video`, `active`, `created_at`, `updated_at`) VALUES
(2, 'ankush_kaushani', 'sevenvideos/01KQMTXTNC33C6NP5W9AETC0Z8.mp4', 1, '2026-05-02 11:14:08', '2026-05-02 11:14:16');

-- --------------------------------------------------------

--
-- Table structure for table `social_links`
--

CREATE TABLE `social_links` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `social_links`
--

INSERT INTO `social_links` (`id`, `name`, `icon`, `url`, `created_at`, `updated_at`) VALUES
(1, 'Facebook', 'bi bi-facebook', 'https://facebook.com', '2026-05-01 08:02:48', '2026-05-01 08:02:48'),
(2, 'Instagram', 'bi bi-instagram', 'https://instagram.com', '2026-05-01 08:02:48', '2026-05-01 08:02:48'),
(3, 'Spotify', 'bi bi-spotify', 'https://spotify.com', '2026-05-01 08:02:49', '2026-05-01 08:02:49');

-- --------------------------------------------------------

--
-- Table structure for table `subscribers`
--

CREATE TABLE `subscribers` (
  `id` bigint UNSIGNED NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subscribers`
--

INSERT INTO `subscribers` (`id`, `email`, `created_at`, `updated_at`) VALUES
(1, 'abdurreza484@gmail.com', '2026-05-01 13:02:33', '2026-05-01 13:02:33'),
(2, 'pallabcs007@gmail.com', '2026-05-01 20:01:19', '2026-05-01 20:01:19'),
(3, 'salilpalretam@gmail.com', '2026-05-01 23:20:12', '2026-05-01 23:20:12'),
(4, 'md.mashrurrahman484@gmail.com', '2026-05-02 11:19:02', '2026-05-02 11:19:02'),
(5, 'md.mashrurrahman@yahoo.com', '2026-05-02 23:36:54', '2026-05-02 23:36:54');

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

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'mashrur rahman', 'md.mashrurrahman484@gmail.com', NULL, '$2y$12$73MHkUcKvOAp1LSuQWCIYeHVl8sBpwwyOAtHy3ejJA.6VqUoThW1u', NULL, '2026-04-30 23:33:27', '2026-04-30 23:33:27');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `firsts`
--
ALTER TABLE `firsts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hero_videos`
--
ALTER TABLE `hero_videos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `homepage_settings`
--
ALTER TABLE `homepage_settings`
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
-- Indexes for table `seconds`
--
ALTER TABLE `seconds`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `sevenvideos`
--
ALTER TABLE `sevenvideos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `social_links`
--
ALTER TABLE `social_links`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subscribers`
--
ALTER TABLE `subscribers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `subscribers_email_unique` (`email`);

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
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `firsts`
--
ALTER TABLE `firsts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `hero_videos`
--
ALTER TABLE `hero_videos`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `homepage_settings`
--
ALTER TABLE `homepage_settings`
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
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `seconds`
--
ALTER TABLE `seconds`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `sevenvideos`
--
ALTER TABLE `sevenvideos`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `social_links`
--
ALTER TABLE `social_links`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `subscribers`
--
ALTER TABLE `subscribers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
