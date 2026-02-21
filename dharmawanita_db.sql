-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 30, 2025 at 04:09 PM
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
-- Database: `dharmawanita_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `photos`
--

CREATE TABLE `photos` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `album` varchar(50) NOT NULL,
  `image_path` varchar(500) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `photos`
--

INSERT INTO `photos` (`id`, `title`, `description`, `album`, `image_path`, `created_at`) VALUES
(1, 'cobaa aja', '', 'coba saja', 'kebersamaan', '2025-10-30 14:01:04'),
(2, 'tess', 'uploads/1761833376_bersama2.jpg', '', 'kebersamaan', '2025-10-30 14:01:16'),
(5, 'tessssss', '', 'cobaaa', 'rapat', '2025-10-30 14:30:43'),
(6, 'tessssss', 'uploads/1761834972_bali.jpg', '', 'rapat', '2025-10-30 14:36:12'),
(7, 'tessssss', 'uploads/1761835024_bali.jpg', '', 'rapat', '2025-10-30 14:37:04'),
(8, 'tesss', 'uploads/1761835113_baca.JPG', 'coba', 'kebersamaan', '2025-10-30 14:38:33'),
(9, 'tesss', 'uploads/1761835119_baca.JPG', 'coba', 'kebersamaan', '2025-10-30 14:38:39'),
(10, 'tesss', 'uploads/1761836115_baca.JPG', 'coba', 'kebersamaan', '2025-10-30 14:55:15'),
(11, 'asdas', 'uploads/1761836132_bersama3.jpg', 'asdasd', 'kebersamaan', '2025-10-30 14:55:32'),
(12, 'sadasasdasdsad', 'uploads/1761836189_buku.JPG', 'sad', 'kebersamaan', '2025-10-30 14:56:29');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `photos`
--
ALTER TABLE `photos`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `photos`
--
ALTER TABLE `photos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
