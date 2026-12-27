-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 21, 2026 at 06:29 AM
-- Server version: 11.8.6-MariaDB-5ubuntu0.1 from Ubuntu
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `np02cs4s260007`
--

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `course_id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED NOT NULL,
  `course_title` varchar(120) NOT NULL,
  `description` text NOT NULL,
  `level` enum('Beginner','Intermediate','Advanced') NOT NULL,
  `duration_weeks` tinyint(3) UNSIGNED NOT NULL,
  `image_url` varchar(500) NOT NULL,
  `image_alt` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`course_id`, `category_id`, `course_title`, `description`, `level`, `duration_weeks`, `image_url`, `image_alt`) VALUES
(1, 1, 'Web Development', 'Learn HTML, CSS and JavaScript to build responsive websites.', 'Beginner', 6, 'https://images.unsplash.com/photo-1498050108023-c5249f4df085?w=800', 'Laptop showing a web development workspace'),
(2, 2, 'Java Programming', 'Learn Java fundamentals and object-oriented programming.', 'Intermediate', 8, 'https://images.unsplash.com/photo-1515879218367-8466d910aaa4?w=800', 'Code displayed on a computer screen'),
(3, 3, 'Computer Science', 'Explore computers, algorithms and modern technology.', 'Beginner', 5, 'https://images.unsplash.com/photo-1518770660439-4636190af475?w=800', 'Computer circuit board close up'),
(4, 4, 'Study Skills', 'Build useful habits for planning and completing your studies.', 'Beginner', 3, 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?w=800', 'Notebook and study materials');

-- --------------------------------------------------------

--
-- Table structure for table `course_categories`
--

CREATE TABLE `course_categories` (
  `category_id` int(10) UNSIGNED NOT NULL,
  `category_name` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `course_categories`
--

INSERT INTO `course_categories` (`category_id`, `category_name`) VALUES
(3, 'Computer Science'),
(2, 'Programming'),
(4, 'Study Skills'),
(1, 'Technology');

-- --------------------------------------------------------

--
-- Stand-in structure for view `course_resource_overview`
-- (See below for the actual view)
--
CREATE TABLE `course_resource_overview` (
`course_id` int(10) unsigned
,`course_title` varchar(120)
,`level` enum('Beginner','Intermediate','Advanced')
,`duration_weeks` tinyint(3) unsigned
,`resource_title` varchar(150)
,`resource_type` varchar(50)
);

-- --------------------------------------------------------

--
-- Table structure for table `learning_resources`
--

CREATE TABLE `learning_resources` (
  `resource_id` int(10) UNSIGNED NOT NULL,
  `course_id` int(10) UNSIGNED DEFAULT NULL,
  `resource_type_id` int(10) UNSIGNED NOT NULL,
  `resource_title` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `resource_url` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `learning_resources`
--

INSERT INTO `learning_resources` (`resource_id`, `course_id`, `resource_type_id`, `resource_title`, `description`, `resource_url`) VALUES
(1, 1, 1, 'HTML and CSS Study Notes', 'A written introduction to page structure and styling.', 'https://developer.mozilla.org/'),
(2, 1, 2, 'Responsive Layout Video', 'A video lesson about layouts for different screen sizes.', 'https://www.youtube.com/'),
(3, 2, 3, 'Java Practice Exercises', 'Practice questions for Java programming fundamentals.', 'https://dev.java/'),
(4, 3, 4, 'Algorithms Introduction', 'An introductory resource about algorithms.', 'https://www.geeksforgeeks.org/'),
(5, NULL, 1, 'General Study Planner', 'A planning resource that is not assigned to one course.', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `resource_types`
--

CREATE TABLE `resource_types` (
  `resource_type_id` int(10) UNSIGNED NOT NULL,
  `type_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `resource_types`
--

INSERT INTO `resource_types` (`resource_type_id`, `type_name`) VALUES
(1, 'Notes'),
(3, 'Practice'),
(2, 'Video'),
(4, 'Website');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`course_id`),
  ADD KEY `fk_courses_category` (`category_id`);

--
-- Indexes for table `course_categories`
--
ALTER TABLE `course_categories`
  ADD PRIMARY KEY (`category_id`),
  ADD UNIQUE KEY `category_name` (`category_name`);

--
-- Indexes for table `learning_resources`
--
ALTER TABLE `learning_resources`
  ADD PRIMARY KEY (`resource_id`),
  ADD KEY `fk_resources_course` (`course_id`),
  ADD KEY `fk_resources_type` (`resource_type_id`);

--
-- Indexes for table `resource_types`
--
ALTER TABLE `resource_types`
  ADD PRIMARY KEY (`resource_type_id`),
  ADD UNIQUE KEY `type_name` (`type_name`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `course_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `course_categories`
--
ALTER TABLE `course_categories`
  MODIFY `category_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `learning_resources`
--
ALTER TABLE `learning_resources`
  MODIFY `resource_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `resource_types`
--
ALTER TABLE `resource_types`
  MODIFY `resource_type_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

-- --------------------------------------------------------

--
-- Structure for view `course_resource_overview`
--
DROP TABLE IF EXISTS `course_resource_overview`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np02cs4s260007`@`localhost` SQL SECURITY DEFINER VIEW `course_resource_overview`  AS SELECT `c`.`course_id` AS `course_id`, `c`.`course_title` AS `course_title`, `c`.`level` AS `level`, `c`.`duration_weeks` AS `duration_weeks`, `r`.`resource_title` AS `resource_title`, `rt`.`type_name` AS `resource_type` FROM ((`courses` `c` left join `learning_resources` `r` on(`c`.`course_id` = `r`.`course_id`)) left join `resource_types` `rt` on(`r`.`resource_type_id` = `rt`.`resource_type_id`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `fk_courses_category` FOREIGN KEY (`category_id`) REFERENCES `course_categories` (`category_id`) ON UPDATE CASCADE;

--
-- Constraints for table `learning_resources`
--
ALTER TABLE `learning_resources`
  ADD CONSTRAINT `fk_resources_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_resources_type` FOREIGN KEY (`resource_type_id`) REFERENCES `resource_types` (`resource_type_id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
