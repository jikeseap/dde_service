-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Εξυπηρετητής: 127.0.0.1
-- Χρόνος δημιουργίας: 04 Αυγ 2023 στις 14:03:05
-- Έκδοση διακομιστή: 10.4.22-MariaDB
-- Έκδοση PHP: 7.4.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Βάση δεδομένων: `eservices_db`
--

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `deputy_transforms`
--

CREATE TABLE `deputy_transforms` (
  `id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `school_year` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `month` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `received` tinyint(1) NOT NULL,
  `received_at` timestamp NULL DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deputyTransform_form_file_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Άδειασμα δεδομένων του πίνακα `deputy_transforms`
--

INSERT INTO `deputy_transforms` (`id`, `created_at`, `updated_at`, `user_id`, `school_year`, `month`, `received`, `received_at`, `notes`, `deputyTransform_form_file_name`) VALUES
(4, '2023-04-25 08:30:21', '2023-04-25 08:30:21', 5, '2022-2023', 'Απρίλιος', 0, NULL, NULL, '@ΠΙΝΑΚΑΣ ΟΡΓΑΝΙΚΩΝ ΥΠΕΡΑΡΙΘΜΙΩΝ_2021 ΤΕΛΙΚΟ.pdf');

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `licences`
--

CREATE TABLE `licences` (
  `id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `school_year` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `received` tinyint(1) NOT NULL,
  `received_at` timestamp NULL DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `licence_form_file_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `managers`
--

CREATE TABLE `managers` (
  `id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `school_year` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `first_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `received` tinyint(1) NOT NULL,
  `received_at` timestamp NULL DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `manager_form_file_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Άδειασμα δεδομένων του πίνακα `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2019_08_26_101639_create_transforms_table', 1),
(2, '2019_08_26_101639_create_deputyTransforms_table', 2),
(3, '2019_08_26_101639_create_overtimes_table', 3);

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `motions`
--

CREATE TABLE `motions` (
  `id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `school_year` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `month` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `received` tinyint(1) NOT NULL,
  `received_at` timestamp NULL DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `motion_form_file_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `needs`
--

CREATE TABLE `needs` (
  `id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `school_year` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `received` tinyint(1) NOT NULL,
  `received_at` timestamp NULL DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `need_form_file_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `overtimes`
--

CREATE TABLE `overtimes` (
  `id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `school_year` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `month` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `received` tinyint(1) NOT NULL,
  `received_at` timestamp NULL DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `overtime_form_file_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Άδειασμα δεδομένων του πίνακα `overtimes`
--

INSERT INTO `overtimes` (`id`, `created_at`, `updated_at`, `user_id`, `school_year`, `month`, `received`, `received_at`, `notes`, `overtime_form_file_name`) VALUES
(13, '2023-04-25 08:30:56', '2023-04-25 08:30:56', 5, '2022-2023', 'Απρίλιος', 0, NULL, NULL, 'Ωράριο υπαλλήλων ΔΥΕΕ Ν Καστοριάς.pdf');

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `roles`
--

CREATE TABLE `roles` (
  `id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Άδειασμα δεδομένων του πίνακα `roles`
--

INSERT INTO `roles` (`id`, `created_at`, `updated_at`, `name`) VALUES
(1, '2019-07-15 03:21:37', '2019-07-17 03:03:17', 'ROLE_ADMIN'),
(2, '2020-02-13 06:42:06', '2020-02-13 06:42:06', 'ROLE_SCHOOL'),
(3, '2020-02-13 06:42:26', '2020-02-13 06:42:26', 'ROLE_DPE_WORKER'),
(4, '2020-05-26 10:22:34', '2020-05-26 10:22:34', 'ROLE_SCHOOL_STRIKE'),
(5, '2020-05-26 10:23:20', '2020-05-26 10:23:20', 'ROLE_DPE_WORKER_STRIKE'),
(6, '2022-10-17 10:37:47', '2022-10-17 10:37:47', 'ROLE_SCHOOL_MOTION'),
(7, '2022-10-17 10:38:00', '2022-10-17 10:38:00', 'ROLE_SCHOOL_NEED'),
(8, '2022-10-17 10:38:31', '2022-10-17 10:38:31', 'ROLE_DPE_WORKER_NEED'),
(9, '2022-10-17 10:38:45', '2022-10-17 10:38:45', 'ROLE_DPE_WORKER_MOTION'),
(10, '2022-10-17 10:58:55', '2022-10-17 10:58:55', 'ROLE_METAFORA'),
(11, '2022-10-18 06:17:09', '2022-10-18 06:17:09', 'ROLE_DPE_WORKER_LICENCE'),
(12, '2022-10-18 06:17:22', '2022-10-18 06:17:22', 'ROLE_DPE_WORKER_MANAGER'),
(13, '2022-10-18 06:17:40', '2022-10-18 06:17:40', 'ROLE_SCHOOL_LICENCE'),
(14, '2022-10-18 06:17:51', '2022-10-18 06:17:51', 'ROLE_SCHOOL_MANAGER'),
(15, '2023-03-07 11:37:49', '2023-03-07 11:37:49', 'ROLE_DPE_WORKER_TRANSFORM'),
(16, '2023-03-07 11:41:20', '2023-03-07 11:41:20', 'ROLE_SCHOOL_TRANSFORM'),
(17, '2023-03-21 12:48:40', '2023-03-21 12:48:40', 'ROLE_SCHOOL_OVERTIME'),
(18, '2023-03-21 12:49:02', '2023-03-21 12:49:02', 'ROLE_DPE_WORKER_OVERTIME'),
(19, '2023-03-29 06:08:51', '2023-03-29 06:08:51', 'ROLE_DPE_WORKER_DEPUTY'),
(20, '2023-03-29 06:09:06', '2023-03-29 06:09:06', 'ROLE_SCHOOL_DEPUTY');

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `role_user`
--

CREATE TABLE `role_user` (
  `id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Άδειασμα δεδομένων του πίνακα `role_user`
--

INSERT INTO `role_user` (`id`, `created_at`, `updated_at`, `role_id`, `user_id`) VALUES
(1, NULL, NULL, 1, 1),
(2, NULL, NULL, 3, 2),
(3, NULL, NULL, 5, 2),
(8, NULL, NULL, 2, 3),
(9, NULL, NULL, 4, 3),
(10, NULL, NULL, 2, 5),
(11, NULL, NULL, 4, 5),
(12, NULL, NULL, 4, 6),
(13, NULL, NULL, 2, 6),
(14, NULL, NULL, 2, 7),
(15, NULL, NULL, 4, 7),
(16, NULL, NULL, 2, 8),
(17, NULL, NULL, 4, 8),
(18, NULL, NULL, 2, 9),
(19, NULL, NULL, 4, 9),
(20, NULL, NULL, 2, 10),
(21, NULL, NULL, 4, 10),
(22, NULL, NULL, 2, 11),
(23, NULL, NULL, 4, 11),
(24, NULL, NULL, 2, 12),
(25, NULL, NULL, 4, 12),
(26, NULL, NULL, 2, 13),
(27, NULL, NULL, 4, 13),
(28, NULL, NULL, 2, 14),
(29, NULL, NULL, 4, 14),
(30, NULL, NULL, 2, 15),
(31, NULL, NULL, 4, 15),
(32, NULL, NULL, 2, 16),
(33, NULL, NULL, 4, 16),
(34, NULL, NULL, 2, 17),
(35, NULL, NULL, 4, 17),
(36, NULL, NULL, 2, 18),
(37, NULL, NULL, 4, 18),
(38, NULL, NULL, 2, 19),
(39, NULL, NULL, 4, 19),
(40, NULL, NULL, 2, 20),
(41, NULL, NULL, 4, 20),
(42, NULL, NULL, 2, 21),
(43, NULL, NULL, 4, 21),
(44, NULL, NULL, 2, 22),
(45, NULL, NULL, 4, 22),
(46, NULL, NULL, 2, 23),
(47, NULL, NULL, 4, 23),
(48, NULL, NULL, 2, 24),
(49, NULL, NULL, 4, 24),
(50, NULL, NULL, 2, 25),
(51, NULL, NULL, 4, 25),
(52, NULL, NULL, 2, 26),
(53, NULL, NULL, 4, 26),
(54, NULL, NULL, 2, 27),
(55, NULL, NULL, 4, 27),
(56, NULL, NULL, 2, 28),
(57, NULL, NULL, 4, 28),
(58, NULL, NULL, 2, 29),
(59, NULL, NULL, 4, 29),
(60, NULL, NULL, 2, 30),
(61, NULL, NULL, 4, 30),
(62, NULL, NULL, 2, 31),
(63, NULL, NULL, 4, 31),
(64, NULL, NULL, 2, 32),
(65, NULL, NULL, 4, 32),
(66, NULL, NULL, 3, 33),
(67, NULL, NULL, 5, 33),
(68, NULL, NULL, 1, 4),
(69, NULL, NULL, 6, 3),
(70, NULL, NULL, 7, 3),
(71, NULL, NULL, 6, 5),
(72, NULL, NULL, 7, 5),
(73, NULL, NULL, 6, 6),
(74, NULL, NULL, 7, 6),
(75, NULL, NULL, 6, 7),
(76, NULL, NULL, 7, 7),
(77, NULL, NULL, 6, 8),
(78, NULL, NULL, 7, 8),
(79, NULL, NULL, 6, 9),
(80, NULL, NULL, 7, 9),
(81, NULL, NULL, 6, 10),
(82, NULL, NULL, 7, 10),
(83, NULL, NULL, 6, 11),
(84, NULL, NULL, 7, 11),
(85, NULL, NULL, 6, 12),
(86, NULL, NULL, 7, 12),
(87, NULL, NULL, 6, 13),
(88, NULL, NULL, 7, 13),
(89, NULL, NULL, 6, 14),
(90, NULL, NULL, 7, 14),
(91, NULL, NULL, 6, 15),
(92, NULL, NULL, 7, 15),
(93, NULL, NULL, 6, 16),
(94, NULL, NULL, 7, 16),
(95, NULL, NULL, 6, 17),
(96, NULL, NULL, 7, 17),
(97, NULL, NULL, 6, 18),
(98, NULL, NULL, 7, 18),
(99, NULL, NULL, 6, 19),
(100, NULL, NULL, 7, 19),
(101, NULL, NULL, 6, 20),
(102, NULL, NULL, 7, 20),
(103, NULL, NULL, 6, 21),
(104, NULL, NULL, 7, 21),
(105, NULL, NULL, 6, 22),
(106, NULL, NULL, 7, 22),
(107, NULL, NULL, 6, 23),
(108, NULL, NULL, 7, 23),
(109, NULL, NULL, 6, 24),
(110, NULL, NULL, 7, 24),
(111, NULL, NULL, 6, 25),
(112, NULL, NULL, 7, 25),
(113, NULL, NULL, 6, 26),
(114, NULL, NULL, 7, 26),
(115, NULL, NULL, 6, 27),
(116, NULL, NULL, 7, 27),
(117, NULL, NULL, 6, 28),
(118, NULL, NULL, 7, 28),
(119, NULL, NULL, 6, 29),
(120, NULL, NULL, 7, 29),
(121, NULL, NULL, 6, 30),
(122, NULL, NULL, 7, 30),
(123, NULL, NULL, 6, 31),
(124, NULL, NULL, 7, 31),
(125, NULL, NULL, 6, 32),
(126, NULL, NULL, 7, 32),
(127, NULL, NULL, 8, 2),
(128, NULL, NULL, 9, 2),
(131, NULL, NULL, 8, 33),
(132, NULL, NULL, 9, 33),
(133, NULL, NULL, 10, 5),
(134, NULL, NULL, 10, 6),
(135, NULL, NULL, 10, 7),
(136, NULL, NULL, 10, 8),
(137, NULL, NULL, 10, 9),
(138, NULL, NULL, 10, 10),
(139, NULL, NULL, 10, 11),
(140, NULL, NULL, 10, 12),
(141, NULL, NULL, 10, 13),
(142, NULL, NULL, 10, 14),
(143, NULL, NULL, 10, 15),
(144, NULL, NULL, 10, 16),
(145, NULL, NULL, 10, 17),
(146, NULL, NULL, 10, 18),
(147, NULL, NULL, 10, 19),
(148, NULL, NULL, 10, 20),
(149, NULL, NULL, 10, 21),
(150, NULL, NULL, 10, 22),
(151, NULL, NULL, 10, 23),
(152, NULL, NULL, 10, 24),
(153, NULL, NULL, 10, 25),
(154, NULL, NULL, 10, 26),
(155, NULL, NULL, 10, 27),
(156, NULL, NULL, 10, 28),
(157, NULL, NULL, 10, 29),
(158, NULL, NULL, 10, 30),
(159, NULL, NULL, 10, 31),
(160, NULL, NULL, 10, 32),
(161, NULL, NULL, 10, 3),
(162, NULL, NULL, 13, 3),
(163, NULL, NULL, 14, 3),
(164, NULL, NULL, 13, 5),
(165, NULL, NULL, 14, 5),
(166, NULL, NULL, 13, 6),
(167, NULL, NULL, 14, 6),
(168, NULL, NULL, 13, 7),
(169, NULL, NULL, 14, 7),
(170, NULL, NULL, 13, 8),
(171, NULL, NULL, 14, 8),
(172, NULL, NULL, 13, 9),
(173, NULL, NULL, 14, 9),
(174, NULL, NULL, 13, 10),
(175, NULL, NULL, 14, 10),
(176, NULL, NULL, 13, 11),
(177, NULL, NULL, 14, 11),
(178, NULL, NULL, 13, 12),
(179, NULL, NULL, 14, 12),
(180, NULL, NULL, 13, 13),
(181, NULL, NULL, 14, 13),
(182, NULL, NULL, 13, 14),
(183, NULL, NULL, 14, 14),
(184, NULL, NULL, 13, 15),
(185, NULL, NULL, 14, 15),
(186, NULL, NULL, 13, 16),
(187, NULL, NULL, 14, 16),
(188, NULL, NULL, 13, 17),
(189, NULL, NULL, 14, 17),
(190, NULL, NULL, 13, 18),
(191, NULL, NULL, 14, 18),
(192, NULL, NULL, 13, 19),
(193, NULL, NULL, 14, 19),
(194, NULL, NULL, 13, 20),
(195, NULL, NULL, 14, 20),
(196, NULL, NULL, 13, 21),
(197, NULL, NULL, 14, 21),
(198, NULL, NULL, 13, 22),
(199, NULL, NULL, 14, 22),
(200, NULL, NULL, 13, 23),
(201, NULL, NULL, 14, 23),
(202, NULL, NULL, 13, 24),
(203, NULL, NULL, 14, 24),
(204, NULL, NULL, 13, 25),
(205, NULL, NULL, 14, 25),
(206, NULL, NULL, 13, 26),
(207, NULL, NULL, 14, 26),
(208, NULL, NULL, 13, 27),
(209, NULL, NULL, 14, 27),
(210, NULL, NULL, 13, 28),
(211, NULL, NULL, 14, 28),
(212, NULL, NULL, 13, 29),
(213, NULL, NULL, 14, 29),
(214, NULL, NULL, 13, 30),
(215, NULL, NULL, 14, 30),
(216, NULL, NULL, 13, 31),
(217, NULL, NULL, 14, 31),
(218, NULL, NULL, 13, 32),
(219, NULL, NULL, 14, 32),
(222, NULL, NULL, 11, 33),
(223, NULL, NULL, 12, 33),
(224, NULL, NULL, 10, 33),
(227, NULL, NULL, 13, 34),
(228, NULL, NULL, 14, 34),
(229, NULL, NULL, 8, 35),
(230, NULL, NULL, 9, 35),
(233, NULL, NULL, 10, 35),
(234, NULL, NULL, 3, 36),
(235, NULL, NULL, 11, 36),
(236, NULL, NULL, 12, 36),
(237, NULL, NULL, 3, 35),
(238, NULL, NULL, 15, 35),
(239, NULL, NULL, 16, 5),
(240, NULL, NULL, 16, 6),
(241, NULL, NULL, 16, 7),
(242, NULL, NULL, 16, 8),
(243, NULL, NULL, 16, 9),
(244, NULL, NULL, 16, 10),
(245, NULL, NULL, 16, 11),
(246, NULL, NULL, 16, 12),
(247, NULL, NULL, 16, 13),
(248, NULL, NULL, 16, 14),
(249, NULL, NULL, 16, 15),
(250, NULL, NULL, 16, 16),
(251, NULL, NULL, 16, 17),
(252, NULL, NULL, 16, 18),
(253, NULL, NULL, 16, 19),
(254, NULL, NULL, 16, 20),
(255, NULL, NULL, 16, 21),
(256, NULL, NULL, 16, 22),
(257, NULL, NULL, 16, 23),
(258, NULL, NULL, 16, 24),
(259, NULL, NULL, 16, 25),
(260, NULL, NULL, 16, 26),
(261, NULL, NULL, 16, 27),
(262, NULL, NULL, 16, 28),
(263, NULL, NULL, 16, 29),
(264, NULL, NULL, 16, 30),
(265, NULL, NULL, 16, 31),
(266, NULL, NULL, 16, 32),
(267, NULL, NULL, 18, 35),
(268, NULL, NULL, 17, 5),
(269, NULL, NULL, 20, 5),
(270, NULL, NULL, 19, 35);

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `settings`
--

CREATE TABLE `settings` (
  `id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `current_motion_month` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `current_transform_month` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `current_deputyTransform_month` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `current_overtime_month` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Άδειασμα δεδομένων του πίνακα `settings`
--

INSERT INTO `settings` (`id`, `created_at`, `updated_at`, `current_motion_month`, `current_transform_month`, `current_deputyTransform_month`, `current_overtime_month`) VALUES
(1, NULL, '2023-04-06 10:09:25', 'Οκτώβριος', 'Απρίλιος', 'Απρίλιος', 'Απρίλιος');

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `strikes`
--

CREATE TABLE `strikes` (
  `id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `date` date NOT NULL,
  `workers` int(10) UNSIGNED NOT NULL,
  `strikers` int(10) UNSIGNED NOT NULL,
  `percentage` decimal(8,2) NOT NULL,
  `received` tinyint(1) NOT NULL DEFAULT 0,
  `received_at` timestamp NULL DEFAULT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `school_year` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `offworkers` int(11) UNSIGNED NOT NULL,
  `names` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `strike_form_file_name` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `transforms`
--

CREATE TABLE `transforms` (
  `id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `school_year` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `month` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `received` tinyint(1) NOT NULL,
  `received_at` timestamp NULL DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transform_form_file_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Άδειασμα δεδομένων του πίνακα `transforms`
--

INSERT INTO `transforms` (`id`, `created_at`, `updated_at`, `user_id`, `school_year`, `month`, `received`, `received_at`, `notes`, `transform_form_file_name`) VALUES
(9, '2023-04-25 08:28:36', '2023-04-25 08:28:36', 5, '2022-2023', 'Απρίλιος', 0, NULL, NULL, '@ΠΙΝΑΚΑΣ ΟΡΓΑΝΙΚΩΝ ΥΠΕΡΑΡΙΘΜΙΩΝ_2021 ΤΕΛΙΚΟ.pdf');

-- --------------------------------------------------------

--
-- Δομή πίνακα για τον πίνακα `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `telephone` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nickname` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_login` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Άδειασμα δεδομένων του πίνακα `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `remember_token`, `created_at`, `updated_at`, `telephone`, `nickname`, `last_login`) VALUES
(1, 'admin', 'admin@dide.kas.sch.gr', '$2y$10$gkc8LxwXQ0uMjkY0x36voeqGyaVs3rPNrqGiQEZNdrczMcj93tOqW', '9yAOh8moOQyJDIETqrIKGou58sx9kjVO4VBUfDnPHHyTgSgMAO8LAAqB5lgK', '2020-02-19 05:14:01', '2023-04-25 08:36:42', '24670 55272', 'admin', '2023-04-25 08:36:42'),
(2, 'editor', 'editor@dipe.kas.sch.gr', '$2y$10$LzMKpUrpl.6gyLoPOXvUJ.CGW.0dxJldOkqvBhZCBzysaYeO6PGg2', 'lhDeY32ulBxj8Pywst8PR4DdT9uBbvBeoI26YtLhc9qlmoDkFQOs54Bbd2Kk', '2020-03-04 04:13:54', '2022-10-04 11:44:57', '24670 55219', 'editor', NULL),
(3, 'demoschol', 'demoschool@dide.kas.sch.gr', '$2y$10$RrEFt0HKsAkDDWrIwty.VOEZEKQKcf89iYm5R91FKvz5KEKUPyYRi', 'YdO97NWG0wwvUfvpRnUdTH6whXMkgBrlgNh7gA9OAM4tEKxFcX3F3cXyY0SW', '2022-09-29 07:34:34', '2022-10-04 11:40:52', '24670', 'demoschool', '2022-10-04 11:40:52'),
(4, 'Απόστολος Μαμάρας', 'tiplinetkas@sch.gr', '$2y$10$gh137qTtAZBYCnGsc6ePqeD4ale7gkJbbfEcpc7pui6Cuakm9G2Oa', 'XHufID4RneKY89HX3CM3IUiFdin2hDLJ2bzAwkpC1ZgjJDhTJx5c3ZZIOHZd', '2022-09-29 07:19:59', '2022-10-07 06:02:52', '2467055216', 'jikes', '2022-10-07 06:02:52'),
(5, '1ο ΓΕΛ Καστοριάς', 'mail@1lyk-kastor.kas.sch.gr', '$2y$10$Pbj2V6NjZnydVLHIOzqhQuaE7cRWZo1zlm.hvJb5E/RHx0ZqC1V2K', 'EEDhZnV44dOc9weMKznS9bAoJw0khxdMJDIsaa4FBSs3VbRsPsOOzElV1xUr', '2022-10-04 11:47:03', '2023-04-25 08:28:00', '2467027046', '1o_gel_kastorias', '2023-04-25 08:28:00'),
(6, '2ο ΓΕΛ Καστοριάς', 'mail@2lyk-kastor.kas.sch.gr', '$2y$10$Lm14vGCpkJ8F3WuLm5He2Oq20t.nqjeTce1052HsgzfUhvc7G1wdq', '4jsMhuv9giXTpIxJS0rWJM4H0ahd4Ch25ITCJz0Byf9GJhyitYwYagG28jJS', '2022-10-05 05:36:53', '2022-10-06 09:44:38', '2467024742', '2o_gel_kastorias', NULL),
(7, '3ο ΓΕΛ Καστοριάς', 'mail@3lyk-kastor.kas.sch.gr', '$2y$10$aHdPxVvmys1yd7dfs57dv.y6zB4XORCJfifNINZXVTRLM.sXeftXy', 'DrgkOpNhfARgRVfJD7cb07MOooNqPpF4d5iOgxD3lQAQKmzKUHTnt4o2w4IW', '2022-10-05 05:38:11', '2022-10-06 09:45:23', '2467022141', '3o_gel_kastorias', NULL),
(8, 'ΓΕΛ Άργους Ορεστικού', 'mail@lyk-argous.kas.sch.gr', '$2y$10$Ov..xFM4Y8XIKPTdEDxSBuMEYRJoT.CW0UuMRyEzZwUz0jkFqohTS', 'if7ndfMjc4bzmorPQLKRdHMHqVgvvcis0I7DFYlumN7mjUv39L16Riyi5anC', '2022-10-05 06:15:36', '2022-10-06 09:40:53', '2467044544', 'gel_argous_orestikou', '2022-10-06 09:40:53'),
(9, 'ΓΕΛ Μεσοποταμίας', 'mail@lyk-mesop.kas.sch.gr', '$2y$10$WoM.tBS1ZIpeVy.SLA6cJeD6T.Zc2/7EeHai14CJ872LeXR//q7Ei', 'MlxCee4tGTeJBeM20H8tB9wElt7tk6l0xcdApHAgeSWrxiFBPF0rHdQvgkfO', '2022-10-05 06:18:06', '2022-10-05 08:55:43', '2467061194', 'gel_mesopotamias', NULL),
(10, 'ΓΕΛ Νεστορίου', 'mail@lyk-nestor.kas.sch.gr', '$2y$10$EHr94nagYv1BIjwi6S/23eB5Jh/OLOrXLCyiszcNBxhqfnKlVm/Fu', 'WfD4Yslom1vY0hpDPcZ9M592NQTfn7uqEGo3Z6SdEgcGzhjpioKRetLYe2uz', '2022-10-05 06:20:56', '2022-10-05 08:55:56', '2467031214', 'gel_nestoriou', '2022-10-05 06:21:39'),
(11, 'Εσπερινό ΓΕ.Λ. Καστοριάς', 'mail@lyk-esp-kastor.kas.sch.gr', '$2y$10$LIZkOw8Zss0whmMlJo6r5OckrmWuf7gn5ZXJUxCFgtmegAwvOesk6', 'dzOIAfuYPgMA0TPxCVX2OzLvcCFR16uRTSyjPMHcdxxGFnCdNzwQaqIuMhVM', '2022-10-05 06:24:54', '2022-10-05 08:56:16', '2467028092', 'esperino_gel_kastorias', NULL),
(12, 'ΕΠΑ.Λ. Καστοριάς', 'mail@1epal-kastor.kas.sch.gr', '$2y$10$uYZVn7ra1kWPdNjB2WGm1ODsWTHFwtHThnIaQ78isXu99dN6uWvWm', 'idkaBF2utHhNZ21uq2FckqxYLORpJH6EpVqFJbgJ9FDpi92aOMTW7WRUPvfZ', '2022-10-05 06:28:54', '2022-10-05 08:56:32', '2467028206', 'epal_kastorias', NULL),
(13, 'ΕΠΑ.Λ. Άργους Ορεστικού', 'mail@1epal-argous.kas.sch.gr', '$2y$10$1M8ruBtYzoQVbo0.oPEvaOurabsKuJwMWPtYmza6D1hUvmCbs/nqK', 'Rc1DgQBev6muLqJaJvRXgcC5RTsJ7Ul30aJgWwqxy5p1f5T8ACENxBaS34iS', '2022-10-05 06:32:35', '2022-10-05 08:56:53', '2467044612', 'epal_argous_orestikou', NULL),
(14, 'ΕΕΕΕΚ Άργους Ορεστικού', 'mail@eeeek.kas.sch.gr', '$2y$10$PUICk5GH6HC0cqGKYX1TheIe9M1SmCDtKVBJDLlQWL9VcuRN261w.', 'zGq3UtT5R0VMrxWUbKhmICd5qXqOvdhmPL0bTpvB0uZ6Zr3yaU600zc9vvey', '2022-10-05 06:39:41', '2022-10-05 08:57:12', '2467042168', 'eeeek_argous_orestikou', NULL),
(15, 'ΕΝΙΑΙΟ ΕΙΔΙΚΟ ΕΠΑΓΓΕΛΜΑΤΙΚΟ ΓΥΜΝΑΣΙΟ-ΛΥΚΕΙΟ ΚΑΣΤΟΡΙΑΣ', 'mail@gym-ee-kastor.kas.sch.gr', '$2y$10$QAij9XYnblKrOh4IAb2DAuuLXUdLlR9QVU6PD93GoAvkP.prU3.mK', 'hPx7uCmEuifh1wUDwT52nVlQ6tpm9PPtsZheIXCyai4vR3JCraJ4kb33inja', '2022-10-05 06:41:58', '2022-10-05 08:57:36', '2467084243', 'ene_gyl', NULL),
(16, '1ο Γυμνάσιο Καστοριάς', 'mail@1gym-kastor.kas.sch.gr', '$2y$10$qftSLOeKVJMYZPRefKuMC.fJEUFMai5tcxJlEPxXFUwuL0Nl4NjqW', 'tnhtRgduk7SWddMq06WouX1de3MUoorF45Ci45OvYrgecLLNSDiixeLYimlW', '2022-10-05 06:44:24', '2022-10-07 06:17:17', '2467022698', '1o_gym_kastorias', '2022-10-07 06:17:17'),
(17, '2ο Γυμνάσιο Καστοριάς', 'mail@2gym-kastor.kas.sch.gr', '$2y$10$VTdGvAygfABiL/yzR4bmnuPh/Otgci.aR6uBEG4dz3DNNxmCwTwBC', '5I1IpyJh4DSRLZ3rrdivdLtEJLKJswBSiaTQjp8fC2NEcsoHBZB7oJZVTUGg', '2022-10-05 06:46:35', '2022-10-07 06:19:56', '2467083041', '2o_gumnasio_kastorias', '2022-10-07 06:19:56'),
(18, '3ο Γυμνάσιο Καστοριάς', 'mail@3gym-kastor.kas.sch.gr', '$2y$10$HUtRnL8nGPpgbSFlcXAXJ.m9j2491beX1rEtvKWIQWbfZ4HFTmXZO', 'L35GoZOOivZFFu0TeEgffwuivHGOsVRhFj5aTQjM88YcbDlbkroHphsDYzet', '2022-10-05 06:48:08', '2022-10-06 09:48:24', '2467023431', '3o_gym_kastorias', NULL),
(19, '4ο Γυμνάσιο Καστοριάς', 'mail@4gym-kastor.kas.sch.gr', '$2y$10$tpFY4Jzlhhzc8mTZQMRYNeAfZ7af8bTbL9C.DHzd0oj.ZCof2dRvW', 'P7sJ7KehjGIp7ZZt634TY4ZyOqIsfZeJhZ8HOe2XAD3u4WvtU0cEAqVvLck0', '2022-10-05 06:54:39', '2022-10-06 09:54:46', '2467082072', '4o_gym_kastorias', NULL),
(20, '1ο Γυμνάσιο Άργους Ορεστικού', 'mail@1gym-argous.kas.sch.gr', '$2y$10$t9WnjTKq8hbJ2fxYtSR.Ye.AxWPFSTnJH0xI6PxNsE6umHdhuU25i', 'vDOXxnfr2o1gl4j5V9ZCu4kLn9OLrEBAmab52t3VDNhj6Orw3IU8sR3znpCJ', '2022-10-05 06:55:50', '2022-10-05 08:58:47', '2467042262', '1o_gym_argous_orestikou', NULL),
(21, '2ο Γυμνάσιο Άργους Ορεστικού', 'mail@2gym-argous.kas.sch.gr', '$2y$10$OJiDAND.kiuPl6JxYoEQB.Nk5bsURgfZnscltnuF1anj4roPrQX5W', 'TzEToC77uCXPbg2OjBKCzIgqBMoNVvm75ht1qxrkSyk73hH38Cl68ADXyRoh', '2022-10-05 06:59:27', '2022-10-21 12:09:03', '2467043388', '2o_gym_argous_orestikou', '2022-10-21 12:09:03'),
(22, 'Γυμνάσιο Μανιάκων', 'mail@gym-maniak.kas.sch.gr', '$2y$10$7U2W1.Wl9rAu3xScK/HZuu7aJI4fGnANC8Du9jZePhqoak7oE7A5m', 'a8UpxnM31FbDUsVP8GVdmTajiBUNsDt0UqVFUoySqR5LyIskBPdOFFWgu3tL', '2022-10-05 07:03:32', '2022-10-06 10:04:15', '2467080053', 'gymansio_maniakon', NULL),
(23, 'Γυμνάσιο Πενταβρύσου', 'mail@gym-pentavr.kas.sch.gr', '$2y$10$XFCUbGyso01SZSdBuGMWTuwxOdtrr9dNWuiontzlTD7nHgiOZ8zPq', 'C9vYW88FeDrJCIpPmIaaGYJGS0AGLOiawjknbsTRtHzRlJb7li2BdRTBoi1g', '2022-10-05 07:07:00', '2022-10-05 11:08:53', '2467097015', 'gymnasio_pentavrusou', NULL),
(24, 'Γυμνάσιο Οινόης', 'mail@gym-oinois.kas.sch.gr', '$2y$10$7pFUAfuCierRdbINgZS2K.9O.FHmrHJRWtcbBww4oUjbsahpnuDVC', 'ILZa5N0uZ61V5lmWZDKb9LsyVdgMTyG3o3GalabpRKh1RMhqvj1IPbHeQe8A', '2022-10-05 07:09:34', '2022-10-06 10:22:22', '2467092211', 'gymnasio_oinois', NULL),
(25, 'Γυμνάσιο Μεσοποταμίας', 'mail@gym-mesop.kas.sch.gr', '$2y$10$JGOlZc/kv4ieHuylZ/GZs.Ta6qCI37wrKpNejEqhsHcmZfLK6mr4.', 'sKGFmkWB3pn5AD6cetflS0xhIDH29SkirKJC4jJ3dIhPlQSqhrutiuzGzZEt', '2022-10-05 07:11:05', '2022-10-05 09:01:24', '2467061381', 'gymnasio_mesopotamias', NULL),
(26, 'Γυμνάσιο Νεστορίου', 'mail@gym-nestor.kas.sch.gr', '$2y$10$p.VXNarcco.XkDhr5vjc4uAFcgnNO7FbI1YNrt8JcR3OezOm1bkey', 'IwuPcVe8K4dFg6susF0rQzHFyG7YUa6Ea6YHKQOsvPKVmP0q5xGuABnDOy1s', '2022-10-05 07:13:32', '2022-10-05 09:01:45', '2467031071', 'gymnasio_nestoriou', NULL),
(27, 'Γυμνάσιο Βογατσικού', 'mail@gym-vogats.kas.sch.gr', '$2y$10$0ReNUdeBI4s8ZJvh7yCjBuGmXrZQg6nwelij.tUTY/k8xUyL1E4Ky', 'gkAL1Bs4qnUdb2pg18zmDP5hrZ6D8KYb3ueWmGckiqkGcTOxPPMuTt83enLd', '2022-10-05 07:16:04', '2022-10-06 10:22:55', '2467095214', 'gymnasio_vogatsikou', '2022-10-05 08:27:19'),
(28, 'Γυμνάσιο Μαυροχωρίου', 'mail@gym-mavroch.kas.sch.gr', '$2y$10$hf2zlkOjD1mKJDeSX4h3DOxkgr7jAVKGIG8ch7Keg.zZXPPaRvQOm', 'fCO7HchGYHrMUCRWrPdCctZEyOd0JCZuXZpS61GHzagE12LKRe4mPaD8Vndu', '2022-10-05 07:18:57', '2022-10-06 10:23:21', '2467074438', 'gymnasio_mavrochoriou', NULL),
(29, 'Γυμνάσιο Κορησού', 'mail@gym-koris.kas.sch.gr', '$2y$10$qS/SyMv4d.se8Sh.UQkMB.fuH5tKrkmLAkaFSoJK7Kbizoav8o8VG', '5UCCRB8bY8GQGZ6kKmmoQwjYkakgwoU7DXRe5BhFQB8B04H8EyGBX78dI8p6', '2022-10-05 07:20:41', '2022-10-06 10:23:55', '2467051295', 'gymnasio_korisou', NULL),
(30, 'Μουσικό Γυμνάσιο Καστοριάς με Λυκειακές Τάξεις', 'mail@gym-mous-kastor.kas.sch.gr', '$2y$10$DMu7AzivSZlLQ/o41becKeE7QTEU40QShWaqSRtg9tSKjhov44/ui', 'SUKQOLXCkXRLLO4VFP1QlR0NcraPRLHscZkGGVpZugpaMN8rXTn8PsCXY9pc', '2022-10-05 07:24:31', '2022-10-05 09:03:00', '2467028605', 'mousiko_sxoleio_kastorias', NULL),
(31, 'Εσπερινό Γυμνάσιο Καστοριάς', 'mail@gym-esp-kastor.kas.sch.gr', '$2y$10$hhhzJw5E.Yy8JIV6lKOl1.HyrYsDZwkPnK5MrKNup.ZsgTIcdRIyK', '2Xgqu82Fux7Fs2jr6oiYDKBQJbLuNpg3882jPBB0mSCZSRvb6cC2ndw53t4T', '2022-10-05 07:28:51', '2022-10-05 09:03:22', '246728174', 'esperino_gymnasio_kastorias', NULL),
(32, 'Εσπερινό ΕΠΑ.Λ. Καστοριάς', 'mail@epal-esp-kastor.kas.sch.gr', '$2y$10$IvE3/.2vc2Auxh0gJyjVm./P9.4DmrzG3sXw1kTWOmH.//vjuTLGG', 'di9GfaXiia4nWoMqVkXuW0S4OlayDDMKl4BzxI6bv8kA7SXjJicCJaYyoJfW', '2022-10-05 07:31:27', '2022-10-05 09:03:40', '2467028338', 'esperino_epal_kastorias', NULL),
(33, 'Σταυρούλα Δεληδίνα', 'greekas@sch.gr', '$2y$10$yLeee1Mrd9Y1ALo/8LpiVelbC6Dfqj7hFh0Eu4Ql2/SWSiihAIjDW', '53MsdLWFNDDY7DieLAcs2VUFPHXJoNZWYDFtlOCLt3ameXsPJ6DMe08U2vBQ', '2022-10-05 07:35:07', '2022-11-09 07:26:43', '2467055219', 'stauroula', '2022-11-09 07:26:43'),
(34, 'Εργαστηριακό Κέντρο Καστοριάς', 'mail@1sek-kastor.kas.sch.gr', '$2y$10$SKjeQlurFArrQ43lO34gSewO2jax6Z7q3.XFhcp/5O1X0MaW7S98u', 'QTEXHwG7fACS8rIYaNbkgDygGsBIYNYRQPTdtBy1dgmd130S0LrmPtXYmNV7', '2022-10-20 07:05:44', '2022-10-20 07:05:44', '2467026195', 'ek_kastorias', NULL),
(35, 'Τμήμα Οικονομικού', 'ddeeconomy@dide.kas.sch.gr', '$2y$10$65VcvZYCerY7KQ3xF9chLu9UmZ6WX9E6gzuxDSp2.CDNjwVKs8VZK', 'qQuQTEubU3KMm7UADISEmZfvjr86mrWPvzegVUbUK6RfOlUqkpFBDOkIreXz', '2022-10-20 07:14:50', '2023-04-10 11:17:02', '2467055232', 'dde_economy', '2023-04-10 11:17:02'),
(36, 'Τμήμα Προσωπικού', 'ddestaff@dide.kas.sch.gr', '$2y$10$5QAiJC.i5g8ft4XE0r517egYh6e0dzzosqToC5wapEHG9nml9CUju', 'PUvDtg35tPkFgFoddQjdWLl7SpVykrmL1akGn3JkYAJNKsJrzak7CKMrBEbn', '2022-10-20 07:34:29', '2022-10-21 10:39:34', '2467055221', 'staff_dde', '2022-10-21 10:39:34');

--
-- Ευρετήρια για άχρηστους πίνακες
--

--
-- Ευρετήρια για πίνακα `deputy_transforms`
--
ALTER TABLE `deputy_transforms`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `deputytransforms_user_id_month_unique` (`user_id`,`month`);

--
-- Ευρετήρια για πίνακα `licences`
--
ALTER TABLE `licences`
  ADD PRIMARY KEY (`id`),
  ADD KEY `leaves_user_id_foreign` (`user_id`);

--
-- Ευρετήρια για πίνακα `managers`
--
ALTER TABLE `managers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `managers_user_id_foreign` (`user_id`);

--
-- Ευρετήρια για πίνακα `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Ευρετήρια για πίνακα `motions`
--
ALTER TABLE `motions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `motions_user_id_month_unique` (`user_id`,`month`);

--
-- Ευρετήρια για πίνακα `needs`
--
ALTER TABLE `needs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `needs_user_id_foreign` (`user_id`);

--
-- Ευρετήρια για πίνακα `overtimes`
--
ALTER TABLE `overtimes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `overtimes_user_id_month_unique` (`user_id`,`month`);

--
-- Ευρετήρια για πίνακα `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Ευρετήρια για πίνακα `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Ευρετήρια για πίνακα `role_user`
--
ALTER TABLE `role_user`
  ADD PRIMARY KEY (`id`),
  ADD KEY `role_user_table_role_id_foreign` (`role_id`),
  ADD KEY `role_user_table_user_id_foreign` (`user_id`);

--
-- Ευρετήρια για πίνακα `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`);

--
-- Ευρετήρια για πίνακα `strikes`
--
ALTER TABLE `strikes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `strikes_user_id_date_unique` (`user_id`,`date`);

--
-- Ευρετήρια για πίνακα `transforms`
--
ALTER TABLE `transforms`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `transforms_user_id_month_unique` (`user_id`,`month`);

--
-- Ευρετήρια για πίνακα `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT για άχρηστους πίνακες
--

--
-- AUTO_INCREMENT για πίνακα `deputy_transforms`
--
ALTER TABLE `deputy_transforms`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT για πίνακα `licences`
--
ALTER TABLE `licences`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT για πίνακα `managers`
--
ALTER TABLE `managers`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT για πίνακα `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT για πίνακα `motions`
--
ALTER TABLE `motions`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT για πίνακα `needs`
--
ALTER TABLE `needs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT για πίνακα `overtimes`
--
ALTER TABLE `overtimes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT για πίνακα `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT για πίνακα `role_user`
--
ALTER TABLE `role_user`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=271;

--
-- AUTO_INCREMENT για πίνακα `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT για πίνακα `strikes`
--
ALTER TABLE `strikes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT για πίνακα `transforms`
--
ALTER TABLE `transforms`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT για πίνακα `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- Περιορισμοί για άχρηστους πίνακες
--

--
-- Περιορισμοί για πίνακα `deputy_transforms`
--
ALTER TABLE `deputy_transforms`
  ADD CONSTRAINT `deputytransforms_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Περιορισμοί για πίνακα `overtimes`
--
ALTER TABLE `overtimes`
  ADD CONSTRAINT `overtimes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Περιορισμοί για πίνακα `transforms`
--
ALTER TABLE `transforms`
  ADD CONSTRAINT `transforms_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
