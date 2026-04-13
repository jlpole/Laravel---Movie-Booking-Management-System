-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Apr 13, 2026 at 07:39 AM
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
-- Database: `movies`
--

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `booking_id` bigint(20) UNSIGNED NOT NULL,
  `booking_date` datetime NOT NULL,
  `watching_date` datetime NOT NULL,
  `watching_time` varchar(255) DEFAULT NULL,
  `booking_status` enum('booked','watching','watched') NOT NULL DEFAULT 'booked',
  `movie_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `seat_number` varchar(255) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `ticket_quantity` int(11) NOT NULL DEFAULT 1,
  `customer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `staff_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`booking_id`, `booking_date`, `watching_date`, `watching_time`, `booking_status`, `movie_id`, `created_at`, `updated_at`, `seat_number`, `total_amount`, `ticket_quantity`, `customer_id`, `staff_id`) VALUES
(34, '2025-04-25 02:59:32', '2025-04-30 00:00:00', '10:30', 'booked', 18, '2025-04-24 18:59:32', '2025-04-24 18:59:32', 'A10,C10', 1000.00, 2, 3, NULL),
(35, '2025-04-25 02:59:54', '2025-04-30 00:00:00', '10:30', 'booked', 18, '2025-04-24 18:59:54', '2025-04-24 18:59:54', 'B10,B9,A9', 1500.00, 3, 2, NULL),
(36, '2025-04-25 03:06:13', '2025-05-02 00:00:00', '05:50', 'booked', 19, '2025-04-24 19:06:13', '2025-04-24 19:06:13', 'A6', 550.00, 1, 2, NULL),
(37, '2025-04-25 04:17:12', '2025-04-30 00:00:00', '10:30', 'booked', 18, '2025-04-24 20:17:12', '2025-04-24 20:17:12', 'C9', 500.00, 1, 3, NULL),
(38, '2025-04-25 04:18:06', '2025-04-30 00:00:00', '10:30', 'booked', 18, '2025-04-24 20:18:06', '2025-04-24 20:18:06', 'C8,B8', 1000.00, 2, 3, NULL),
(39, '2025-05-21 01:39:24', '2025-05-30 00:00:00', '11:50', 'booked', 21, '2025-05-20 17:39:24', '2025-05-20 17:39:24', 'A1,A2,A3,A4,A5,A6,A7,A8,A9,A10,B10,B9,B8,B7,B6,B5,B4,B3,B2,B1,C1,C2,C3,C4,C5,C6,C7,C8,C9,C10', 13500.00, 30, 6, NULL),
(40, '2025-05-21 01:41:36', '2025-05-30 00:00:00', '09:50', 'booked', 21, '2025-05-20 17:41:36', '2025-05-20 17:41:36', 'A2,A1', 900.00, 2, 5, NULL),
(41, '2025-05-21 01:43:29', '2025-05-30 00:00:00', '09:50', 'booked', 21, '2025-05-20 17:43:29', '2025-05-20 17:43:29', 'A4,A3', 900.00, 2, 2, NULL),
(42, '2025-05-21 05:24:22', '2025-05-22 00:00:00', '09:50', 'booked', 21, '2025-05-20 21:24:22', '2025-05-20 21:24:22', 'A2,A1,A3,A4,A5', 2250.00, 5, 5, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `customer_id` bigint(20) UNSIGNED NOT NULL,
  `customer_firstname` varchar(100) NOT NULL,
  `customer_lastname` varchar(100) NOT NULL,
  `phone_number` varchar(20) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`customer_id`, `customer_firstname`, `customer_lastname`, `phone_number`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 'Jhon', 'Cena', '09657183643', 3, '2025-03-23 18:55:11', '2025-03-23 18:55:11'),
(2, 'Jhon', 'Gwapo', '09353618854', 4, '2025-03-24 01:04:30', '2025-03-24 01:04:30'),
(3, 'ben', 'jo', '09968394693', 6, '2025-03-27 20:04:07', '2025-03-27 20:04:07'),
(4, 'Data', 'entry', '12345678922', 7, '2025-03-27 20:05:58', '2025-03-27 20:05:58'),
(5, 'Ivan', 'Tabaranza', '09353618954', 9, '2025-04-28 05:56:37', '2025-04-28 05:56:37'),
(6, 'Kevin', 'Reyes', '09353418854', 11, '2025-05-20 17:32:08', '2025-05-20 17:32:08');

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
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2025_02_25_145917_create_stafftable', 1),
(6, '2025_02_25_151420_create_customers_table', 1),
(7, '2025_03_12_164206_movie_table', 1),
(8, '2025_03_17_042013_bookingtable', 1),
(9, '2025_03_28_035852_create_sessions_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `movies`
--

CREATE TABLE `movies` (
  `movie_id` bigint(20) UNSIGNED NOT NULL,
  `movie_name` varchar(255) NOT NULL,
  `movie_description` text NOT NULL,
  `status` enum('showing','not_showing') NOT NULL,
  `start_showing_days` date DEFAULT NULL,
  `duration` int(11) NOT NULL COMMENT 'Length of the movie in minutes',
  `price` decimal(8,2) NOT NULL,
  `genre` varchar(255) NOT NULL,
  `movie_image` varchar(255) NOT NULL,
  `trailer_video` varchar(255) NOT NULL,
  `end_showing_days` date DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `showing_times` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Array of showing times in format [{"date": "YYYY-MM-DD", "times": ["HH:MM", "HH:MM"]}]' CHECK (json_valid(`showing_times`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `movies`
--

INSERT INTO `movies` (`movie_id`, `movie_name`, `movie_description`, `status`, `start_showing_days`, `duration`, `price`, `genre`, `movie_image`, `trailer_video`, `end_showing_days`, `user_id`, `created_at`, `updated_at`, `showing_times`) VALUES
(18, 'One Piece', 'sadadasdasdas', 'showing', '2025-04-25', 120, 500.00, 'Anime', 'uploads/movies/n9DVxJDxTAAYDghUuWj7K5FYtXk7yu9zHQv0c4O0.jpg', 'trailers/DmOCH2qPhFfy84Bdnp7eh81CnLiVx5pVYFmLddq3.mp4', '2025-04-30', 1, '2025-04-24 18:59:08', '2025-04-24 18:59:08', '[\"10:30\"]'),
(19, 'Final Destination', 'Tsadaha gud', 'showing', '2025-04-26', 120, 550.00, 'Horror', 'uploads/movies/Gds2xhCeFs8aUb7K7ZtKUwz09E95P1WKUWiTnWrl.jpg', 'trailers/8y4DFtdH1nP4WPbBCjN1EKzKj9tSJ7YHWBZNUX9G.mp4', '2025-05-02', 1, '2025-04-24 19:05:29', '2025-04-24 19:05:29', '[\"05:50\"]'),
(20, 'Superman', 'Tsaha kaayo kay power2', 'showing', '2025-04-30', 110, 400.00, 'Power2', 'uploads/movies/DNAyDvKeIPQEbvRtrA2LIBkVEharofM7vusX0IVV.jpg', 'trailers/afevVv8WdkzR2uOgWEsfgTwSKFv2ySpW6aswUTG2.mp4', '2025-05-03', 1, '2025-04-24 19:26:14', '2025-04-24 19:26:14', '[\"11:30\"]'),
(21, 'Final Destination2', 'DSDASDASD', 'showing', '2025-05-21', 130, 450.00, 'Horror', 'uploads/movies/yhcNuEcHJxf6xzWgDBinZ5XXYLDlQDNfDHoqIaHg.jpg', 'trailers/RIhrb1q5QafNMpoGjmqrnQdAfmPjVdWwRKqhQDHn.mp4', '2025-05-30', 1, '2025-05-20 17:36:40', '2025-05-20 17:36:40', '[\"09:50\",\"11:50\",\"01:50\",\"03:50\"]');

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
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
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
('Q9FHY4ITlea8ryODsUzPEgwBFXrEwiEHbxOlxtel', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/134.0.0.0 Safari/537.36 Edg/134.0.0.0', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoibjZBTUNyNmYxOHczaERieElmdER3N1F2U042QmNiOWttdHVEYXJPcSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTU6ImxvZ2luX2N1c3RvbWVyXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO3M6MTQ6Impob25AZ21haWwuY29tIjtzOjc6InVzZXJfaWQiO2k6Mzt9', 1743135715);

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `staff_id` bigint(20) UNSIGNED NOT NULL,
  `staff_firstname` varchar(100) NOT NULL,
  `staff_lastname` varchar(100) NOT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`staff_id`, `staff_firstname`, `staff_lastname`, `status`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 'Jenny', 'Padla', 'inactive', 2, '2025-03-23 05:57:43', '2025-04-23 23:12:56'),
(2, 'ben', 'jo', 'inactive', 5, '2025-03-26 02:20:14', '2025-04-28 05:04:11'),
(3, 'Garque', 'Kenneth', 'inactive', 8, '2025-03-27 20:51:15', '2025-04-28 05:04:21'),
(4, 'Auron', 'Pader', 'active', 10, '2025-05-20 17:29:48', '2025-05-20 17:29:48');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','staff','customer') NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`, `role`, `created_at`, `updated_at`) VALUES
(1, 'admin@gmail.com', '$2y$12$ewcdhPJVYM7zbMWdCIbug.vDGj9JFDNCKsquvmAz.eAYXrlqq1mbG', 'admin', '2025-03-23 05:52:01', '2025-03-23 05:52:01'),
(2, 'Padla@gmail.com', '$2y$12$1/4Xx3lIK.3BPEyJ2lnGn.vE89XVubMdOxyn6jzBredBO1agwXfoG', 'staff', '2025-03-23 05:57:43', '2025-03-23 05:57:43'),
(3, 'jhon@gmail.com', '$2y$12$qUfnZ0.amXoMLLqXkB7rJezFwmd7uTErSARhLmiamQ3PyDnUBbjR2', 'customer', '2025-03-23 18:55:11', '2025-03-23 18:55:11'),
(4, 'gwapo@gmail.om', '$2y$12$VpkSvDSTuxXcYXhOZjiP.uROVnxyq02JTw9S7.LqiI9KCMQEWL3im', 'customer', '2025-03-24 01:04:30', '2025-03-24 01:04:30'),
(5, 'john@gmail.com', '$2y$12$uqX8PjtJSJOXyWY.EMiWxuuZcJjdC51oA1olo2FHp5wNSOylLpXQ6', 'staff', '2025-03-26 02:20:14', '2025-03-26 02:20:14'),
(6, 'kevinjoe@gmail.com', '$2y$12$RCAkJZKn.wCNngI8vtN5AuXSpiecAS8kDkubf741HlBU8yOR06jGe', 'customer', '2025-03-27 20:04:07', '2025-03-27 20:04:07'),
(7, '@gmail.com', '$2y$12$22VLGc0dHk9DKrJFdwJL4.KAWt5Spre2ul.ZvmBqjWH28tZAVF1ta', 'customer', '2025-03-27 20:05:57', '2025-03-27 20:05:57'),
(8, 'kenneth@gmail.com', '$2y$12$lEsn6SpcgZrNfVJThna.OOW3lhQQxgzqqbY1BqxBPX85QUQfDBDq2', 'staff', '2025-03-27 20:51:15', '2025-03-27 20:51:15'),
(9, 'clark@gmail.com', '$2y$12$t5XM2o10HPN8J5Ny17W48eWJ34WjcZeU73vpGNlWhHPO/XLF1yc/O', 'customer', '2025-04-28 05:56:37', '2025-04-28 05:56:37'),
(10, 'Pader@gmail.com', '$2y$12$CL1uXuHPohuzIBHyuFPN/Oz5nosAyMXGDpM59lB5vbUDensW61O0.', 'staff', '2025-05-20 17:29:48', '2025-05-20 17:29:48'),
(11, 'kevins@gmail.com', '$2y$12$YPPoau0kdACzVZ.raLj9nOI5S4IGPbRsVv15eC4FhicLNDsZWrK22', 'customer', '2025-05-20 17:32:08', '2025-05-20 17:32:08');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `bookings_movie_id_foreign` (`movie_id`),
  ADD KEY `fk_booking_customer` (`customer_id`),
  ADD KEY `fk_booking_staff` (`staff_id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`customer_id`),
  ADD UNIQUE KEY `customers_phone_number_unique` (`phone_number`),
  ADD KEY `customers_user_id_foreign` (`user_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `movies`
--
ALTER TABLE `movies`
  ADD PRIMARY KEY (`movie_id`),
  ADD KEY `movies_user_id_foreign` (`user_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`staff_id`),
  ADD KEY `staff_user_id_foreign` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `users_username_unique` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `booking_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `customer_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `movies`
--
ALTER TABLE `movies`
  MODIFY `movie_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `staff_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `booking`
--
ALTER TABLE `booking`
  ADD CONSTRAINT `booking_movie_id_foreign` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`movie_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `bookings_movie_id_foreign` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`movie_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_booking_customer` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`customer_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_booking_staff` FOREIGN KEY (`staff_id`) REFERENCES `staff` (`staff_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `customers`
--
ALTER TABLE `customers`
  ADD CONSTRAINT `customers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `movies`
--
ALTER TABLE `movies`
  ADD CONSTRAINT `movies_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `staff`
--
ALTER TABLE `staff`
  ADD CONSTRAINT `staff_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
