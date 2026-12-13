-- phpMyAdmin SQL Dump
-- version 5.0.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Mar 24, 2021 at 02:06 PM
-- Server version: 8.0.21-0ubuntu0.20.04.4
-- PHP Version: 7.4.10

SET
SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET
time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kav9911`
--

-- --------------------------------------------------------

--
-- Table structure for table `states`
--

CREATE TABLE `states`
(
    `id`      bigint                                                        NOT NULL,
    `name`    varchar(200) COLLATE utf8mb4_persian_ci                       NOT NULL,
    `country` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_persian_ci NOT NULL DEFAULT 'ایران'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_persian_ci;

--
-- Dumping data for table `states`
--

INSERT INTO `states` (`id`, `name`, `country`)
VALUES (1, 'تهران', 'ایران'),
       (2, 'خراسان رضوی', 'ایران'),
       (3, 'اصفهان', 'ایران'),
       (4, 'البرز', 'ایران'),
       (5, 'فارس', 'ایران'),
       (6, 'آذربایجان شرقی', 'ایران'),
       (7, 'خوزستان', 'ایران'),
       (8, 'قم', 'ایران'),
       (9, 'کرمانشاه', 'ایران'),
       (10, 'آذربایجان غربی', 'ایران'),
       (11, 'گیلان', 'ایران'),
       (12, 'کرمان', 'ایران'),
       (13, 'هرمزگان', 'ایران'),
       (14, 'همدان', 'ایران'),
       (15, 'سیستان و بلوچستان', 'ایران'),
       (16, 'یزد', 'ایران'),
       (17, 'اردبیل', 'ایران'),
       (18, 'قزوین', 'ایران'),
       (19, 'مرکزی', 'ایران'),
       (20, 'مازندران', 'ایران'),
       (21, 'زنجان', 'ایران'),
       (22, 'لرستان', 'ایران'),
       (23, 'کردستان', 'ایران'),
       (24, 'گلستان', 'ایران'),
       (25, 'خراسان شمالی', 'ایران'),
       (26, 'چهارمحال و بختیاری', 'ایران'),
       (27, 'کهگیلویه و بویراحمد', 'ایران'),
       (28, 'بوشهر', 'ایران'),
       (29, 'خراسان جنوبی', 'ایران'),
       (30, 'ایلام', 'ایران'),
       (31, 'سمنان', 'ایران');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `states`
--
ALTER TABLE `states`
    ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `states`
--
ALTER TABLE `states`
    MODIFY `id` bigint NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
