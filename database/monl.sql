-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 13, 2025 at 11:50 AM
-- Server version: 10.4.20-MariaDB
-- PHP Version: 8.0.9

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `monl`
--

-- --------------------------------------------------------

--
-- Table structure for table `album`
--

CREATE TABLE `album` (
  `id` int(11) NOT NULL,
  `albName` varchar(100) DEFAULT NULL,
  `albDescription` varchar(500) DEFAULT NULL,
  `release_date` varchar(10) DEFAULT NULL,
  `fk_genre_id` int(11) DEFAULT NULL,
  `fk_artist_id` int(11) DEFAULT NULL,
  `fk_record_label_id` int(11) DEFAULT NULL,
  `is_active` tinyint(4) DEFAULT 0,
  `image` varchar(100) DEFAULT NULL,
  `fk_user_id` int(11) DEFAULT NULL,
  `price` smallint(6) DEFAULT 0,
  `album_condition` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `album`
--

INSERT INTO `album` (`id`, `albName`, `albDescription`, `release_date`, `fk_genre_id`, `fk_artist_id`, `fk_record_label_id`, `is_active`, `image`, `fk_user_id`, `price`, `album_condition`) VALUES
(25, 'Gorillaz (2001)', 'Released on March 26, 2001, “Gorillaz” marked the first studio endeavor of the English virtual band Gorillaz, presenting a fusion of music and artistry. Published by Parlophone in the UK and Virgin Records in the US', '2001', 3, 41, 1, 1, 'Gorillaz-Albums-Gorillaz-image.jpg', 18, 100, 'New'),
(26, 'Demon Days (2005)', 'Gorillaz’s second studio album, released on 11 May 2005 in Japan and 23 May 2005 in the UK and US, transformed the music landscape. Co-produced by Gorillaz, Danger Mouse, Jason Cox, and James Dring, it featured a diverse lineup including De La Soul, Neneh Cherry, and MF Doom. ', '2005', 3, 42, 1, 1, 'Gorillaz-Albums-Demon-Days-image.jpg', 18, 100, 'New'),
(27, 'Plastic Beach (2010)', '“Plastic Beach,” the visionary third studio album by the innovative British virtual band Gorillaz, was unveiled on 3 March 2010. ', '2010', 3, 43, 1, 1, 'Gorillaz-Albums-Plastic-Beach-image.jpg', 18, 100, 'New'),
(28, 'Night Visions (2012)', 'Imagine Dragons burst onto the music scene with their dynamic debut studio album, “Night Visions,” released on September 4, 2012, through Kidinakorner and Interscope Records. ', '2012', 1, 44, 1, 1, 'Imagine-Dragons-Night-Visions-Album-image.jpg', 18, 100, 'New'),
(29, 'Evolve (2017)', 'Imagine Dragons’ “Evolve” (stylized as ƎVOLVE) marked a pivotal moment in the band’s journey, released on June 23, 2017, after a period of anticipation fueled by cryptic social media messages following their hiatus in 2016. ', '2017', 1, 45, 1, 1, 'Imagine-Dragons-Evolve-Album-image.jpg', 18, 100, 'New'),
(30, 'Origins (2018)', 'Imagine Dragons’ “Origins,” their fourth studio album, debuted on November 9, 2018, under Kidinakorner, Polydor Records, and Interscope Records. ', '2018', 1, 46, 1, 1, 'Imagine-Dragons-Origins-Album-image.jpg', 18, 100, 'New');

-- --------------------------------------------------------

--
-- Table structure for table `artist`
--

CREATE TABLE `artist` (
  `id` int(11) NOT NULL,
  `artName` varchar(255) NOT NULL,
  `artDescription` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `artist`
--

INSERT INTO `artist` (`id`, `artName`, `artDescription`) VALUES
(41, 'Gorillaz ', 'Gorillaz are a British virtual band created in 1998 by British musician Damon Albarn and artist Jamie Hewlett, from London. '),
(42, 'Gorillaz ', 'Gorillaz are a British virtual band created in 1998 by British musician Damon Albarn and artist Jamie Hewlett, from London. '),
(43, 'Gorillaz ', 'Gorillaz are a British virtual band created in 1998 by British musician Damon Albarn and artist Jamie Hewlett, from London. '),
(44, 'Imagine Dragons', 'Imagine Dragons is an American pop rock band from Las Vegas, Nevada. They gained worldwide fame with hits like \"Radioactive,\" \"Demons,\" and \"Believer.\" Their music is known for its energetic and anthemic style, blending rock, pop, and electronic elements. The band consists of lead vocalist Dan Reynolds, guitarist Wayne Sermon, bassist Ben McKee, and drummer Daniel Platzman.'),
(45, 'Imagine Dragons', 'Imagine Dragons is an American pop rock band from Las Vegas, Nevada. They gained worldwide fame with hits like \"Radioactive,\" \"Demons,\" and \"Believer.\" Their music is known for its energetic and anthemic style, blending rock, pop, and electronic elements. The band consists of lead vocalist Dan Reynolds, guitarist Wayne Sermon, bassist Ben McKee, and drummer Daniel Platzman.'),
(46, 'Imagine Dragons', 'Imagine Dragons is an American pop rock band from Las Vegas, Nevada. They gained worldwide fame with hits like \"Radioactive,\" \"Demons,\" and \"Believer.\" Their music is known for its energetic and anthemic style, blending rock, pop, and electronic elements. The band consists of lead vocalist Dan Reynolds, guitarist Wayne Sermon, bassist Ben McKee, and drummer Daniel Platzman.');

-- --------------------------------------------------------

--
-- Table structure for table `genre`
--

CREATE TABLE `genre` (
  `id` int(11) NOT NULL,
  `genreName` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `genre`
--

INSERT INTO `genre` (`id`, `genreName`) VALUES
(1, 'Pop Music'),
(2, 'Indie'),
(3, 'Rock Music'),
(4, 'Folk Music'),
(6, 'Blues'),
(7, 'Soul Music'),
(8, 'Funk'),
(9, 'Country Music'),
(10, 'Rhythm & Blues'),
(11, 'Electronic Music'),
(12, 'Dance Music'),
(13, 'Punk Rock'),
(14, 'House Music'),
(15, 'Rap');

-- --------------------------------------------------------

--
-- Table structure for table `record_label`
--

CREATE TABLE `record_label` (
  `id` int(11) NOT NULL,
  `rlName` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `record_label`
--

INSERT INTO `record_label` (`id`, `rlName`) VALUES
(1, 'Warner Music Group'),
(2, 'EMI'),
(3, 'Sony Music'),
(4, 'BMG'),
(5, 'Universal Music Group'),
(6, 'PolyGram'),
(7, 'Released Independently'),
(8, 'Bad Vibes Forever'),
(9, 'Blow Up'),
(10, 'Rhymes Music'),
(11, 'Grade A'),
(12, 'VS music');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `password` varchar(60) DEFAULT NULL,
  `is_admin` tinyint(1) DEFAULT 0,
  `email` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `username` varchar(50) DEFAULT NULL,
  `salt` varchar(32) DEFAULT NULL,
  `is_retail` tinyint(1) DEFAULT 0,
  `user_type` varchar(50) DEFAULT NULL,
  `on_sale` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `password`, `is_admin`, `email`, `is_active`, `username`, `salt`, `is_retail`, `user_type`, `on_sale`) VALUES
(1, 'password', 1, 'admin@email.com', 1, 'admin', '', 0, 'Admin', 0),
(16, '$2y$10$BC5.Vr3RcGiP3r5YDRtn8u/Jcf2VoflmaiDKgx3U3Ot3C7RL4zC8u', 1, 'adminUser@gmail.com', 1, 'adminUser', 'a67cab1e71f9954242d2b729980be155', 0, 'Admin', 0),
(18, '$2y$10$5kC5IE0yCIQsK1bEwGIMau7S1HG.qfbX7l2403.5ws7ZSER1cYTQq', 1, 'papin.vlad2010@gmail.com', 1, 'vlad', '086fb1768492e4a4c75b296fb514edd8', 0, 'Admin', 0),
(19, '$2y$10$ERDZMFNtdLFabHpc9DZMl.QSXOCHzd71FJTQAc/QCQSvMqZB6md5K', 0, 'papin.vlad@gmail.com', 1, 'defaultUser', '815e135d20a3504e36af8f57ccc1139c', 0, 'User', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `album`
--
ALTER TABLE `album`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `artist`
--
ALTER TABLE `artist`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `genre`
--
ALTER TABLE `genre`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `record_label`
--
ALTER TABLE `record_label`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `album`
--
ALTER TABLE `album`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `artist`
--
ALTER TABLE `artist`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `genre`
--
ALTER TABLE `genre`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `record_label`
--
ALTER TABLE `record_label`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
