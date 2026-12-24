-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 24, 2026 at 09:09 PM
-- Server version: 9.7.4
-- PHP Version: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cinevault`
--

-- --------------------------------------------------------

--
-- Table structure for table `genre`
--

DROP TABLE IF EXISTS `genre`;
CREATE TABLE IF NOT EXISTS `genre` (
  `genre_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`genre_id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `genre`
--

INSERT INTO `genre` (`genre_id`, `name`) VALUES
(1, 'Action'),
(2, 'Drama'),
(3, 'Comedy\r\n'),
(4, 'Horror'),
(5, 'Sci-Fi'),
(6, 'Thriller');

-- --------------------------------------------------------

--
-- Table structure for table `movie`
--

DROP TABLE IF EXISTS `movie`;
CREATE TABLE IF NOT EXISTS `movie` (
  `movie_id` int NOT NULL AUTO_INCREMENT,
  `genre_id` int NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `director` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `year` int NOT NULL,
  `poster` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`movie_id`),
  KEY `genre_id` (`genre_id`)
) ENGINE=MyISAM AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `movie`
--

INSERT INTO `movie` (`movie_id`, `genre_id`, `name`, `director`, `year`, `poster`, `description`) VALUES
(9, 4, 'Obsession', 'Curry Barker', 2026, 'obsession.webp', 'After breaking the mysterious \"One Wish Willow\" to win his crush\'s heart, a hopeless romantic finds himself getting exactly what he asked for but soon discovers that some desires come at a dark, sinister price.'),
(10, 6, 'Memento', 'Christopher Nolan', 2000, 'memento.webp', 'Guy Pearce plays Leonard Shelby, a man with anterograde amnesia who cannot form new memories and uses Polaroids, notes, and tattoos to hunt his wife\'s killer.'),
(7, 5, 'Blade runner 2049', 'Denis Villeneuve', 2017, 'bladerunner.webp', 'Blade Runner 2049 is a 2017 neo-noir science fiction film directed by Denis Villeneuve, the sequel to the 1982 original, in which a new blade runner uncovers a secret that could destabilize society.'),
(11, 6, 'Parasite', 'Bong Joon-ho', 2019, 'parasite.webp', 'The destitute Kim family infiltrates the home of the affluent Park family by posing as unrelated, highly qualified workers — until a hidden bunker and its secret upend everything.'),
(12, 6, 'Get out', 'Jordan Peele', 2017, 'getout.webp', 'Daniel Kaluuya\'s character travels to upstate New York, where the Armitage family runs a scheme to transplant wealthy white people\'s brains into Black bodies, trapping victims\' consciousness in the \"Sunken Place.\" '),
(13, 5, 'Interstellar', 'Christopher Nolan', 2014, 'interstellar.webp', 'In a dystopian future plagued by crop blight and dust storms, widowed farmer and ex-NASA pilot Joseph Cooper (Matthew McConaughey) leaves his children Murph and Tom to pilot the spacecraft Endurance through a wormhole near Saturn, seeking habitable planets orbiting the black hole Gargantua.'),
(14, 5, 'WALL-E', 'Andrew Stanton', 2008, 'walle.webp', 'WALL-E is a solitary trash-compacting robot left alone on an uninhabitable Earth in 2805, who develops sentience and falls in love with a probe robot named EVE.'),
(15, 5, 'Arrival', 'Denis Villeneuve', 2017, 'arrival.webp', 'Linguistics professor Louise Banks leads an elite team of investigators when gigantic spaceships touch down in 12 locations around the world. As nations teeter on the verge of global war, Banks and her crew must race against time to find a way to communicate with the extraterrestrial visitors. Hoping to unravel the mystery, she takes a chance that could threaten her life and quite possibly all mankind.'),
(16, 1, 'Spider-man No Way Home', 'Kevim Feige', 2021, 'spiderman.webp', 'After Mysterio\'s broadcast reveals his secret identity, Peter Parker asks Doctor Strange for a spell but it fractures the multiverse, pulling in villains from other Spider-Man universes.');

-- --------------------------------------------------------

--
-- Table structure for table `role`
--

DROP TABLE IF EXISTS `role`;
CREATE TABLE IF NOT EXISTS `role` (
  `role_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(25) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`role_id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role`
--

INSERT INTO `role` (`role_id`, `name`) VALUES
(1, 'user'),
(2, 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `role_id` int NOT NULL,
  `username` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  KEY `role_id` (`role_id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `role_id`, `username`, `email`, `password`) VALUES
(1, 2, 'Dimitrije', 'email@gmail.com', '$2y$12$wytW39RmyoBxNpzXphg7JOmS8XHHdKVBJqo37DZUmF7sD9UalK502'),
(3, 1, 'Pera', 'pera@gmail.com', '$2y$12$ztVDC5oAOv5a/MxxxnirLOKlM8cPamY.z7HlWlC3.ghx/InEMtqDq'),
(6, 1, 'Mare', 'mare@gmail.com', '$2y$12$FjBArV5razwMPXEoKF2Qe.iG2Dw2t9dCgshP5he67FFkreEjFdpoS');

-- --------------------------------------------------------

--
-- Table structure for table `watchlist`
--

DROP TABLE IF EXISTS `watchlist`;
CREATE TABLE IF NOT EXISTS `watchlist` (
  `list_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `movie_id` int NOT NULL,
  PRIMARY KEY (`list_id`),
  UNIQUE KEY `user_id` (`user_id`,`movie_id`),
  KEY `movie_id` (`movie_id`)
) ENGINE=MyISAM AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `watchlist`
--

INSERT INTO `watchlist` (`list_id`, `user_id`, `movie_id`) VALUES
(21, 3, 12),
(26, 6, 9),
(27, 3, 16),
(14, 3, 13);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
