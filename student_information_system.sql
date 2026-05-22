-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 22, 2026 at 11:50 AM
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
-- Database: `student_information_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `course_id` int(11) NOT NULL,
  `course_name` varchar(100) NOT NULL,
  `department_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`course_id`, `course_name`, `department_id`) VALUES
(1, 'Database Systems', 1),
(2, 'Networking Fundamentals', 1),
(3, 'Thermodynamics', 2),
(4, 'Accounting Principles', 3),
(5, 'Educational Psychology', 4),
(6, 'Human Anatomy', 5),
(7, 'Structural Design', 2),
(8, 'Marketing Management', 3),
(9, 'Criminal Law Basics', 8),
(10, 'Software Engineering', 1);

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `department_id` int(11) NOT NULL,
  `department_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `departments`
--

INSERT INTO `departments` (`department_id`, `department_name`) VALUES
(1, 'Information Technology'),
(2, 'Engineering'),
(3, 'Business Administration'),
(4, 'Education'),
(5, 'Nursing'),
(6, 'Architecture'),
(7, 'Psychology'),
(8, 'Criminology'),
(9, 'Tourism'),
(10, 'Arts');

-- --------------------------------------------------------

--
-- Stand-in structure for view `department_student_report`
-- (See below for the actual view)
--
CREATE TABLE `department_student_report` (
`department_name` varchar(100)
,`student_first_name` varchar(100)
,`student_last_name` varchar(100)
);

-- --------------------------------------------------------

--
-- Table structure for table `enrollments`
--

CREATE TABLE `enrollments` (
  `enrollment_id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `course_id` int(11) DEFAULT NULL,
  `instructor_id` int(11) DEFAULT NULL,
  `semester` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollments`
--

INSERT INTO `enrollments` (`enrollment_id`, `student_id`, `course_id`, `instructor_id`, `semester`) VALUES
(1, 1, 1, 1, '1st Semester 2025'),
(2, 2, 2, 2, '1st Semester 2025'),
(3, 3, 1, 3, '2nd Semester 2025'),
(4, 4, 3, 4, '1st Semester 2025'),
(5, 5, 4, 5, '2nd Semester 2025'),
(6, 6, 5, 6, '1st Semester 2025'),
(7, 7, 2, 7, '2nd Semester 2025'),
(8, 8, 1, 8, '1st Semester 2025'),
(9, 9, 3, 9, '2nd Semester 2025'),
(10, 10, 2, 10, '1st Semester 2025');

--
-- Triggers `enrollments`
--
DELIMITER $$
CREATE TRIGGER `trg_after_delete_enrollment` AFTER DELETE ON `enrollments` FOR EACH ROW INSERT INTO enrollment_log(action_type, description)
VALUES (
'DELETE',
CONCAT('Enrollment deleted ID ', OLD.enrollment_id)
)
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_after_insert_enrollment` AFTER INSERT ON `enrollments` FOR EACH ROW INSERT INTO enrollment_log(action_type, description)
VALUES (
'INSERT',
CONCAT('New enrollment added for student ID ', NEW.student_id)
)
$$
DELIMITER ;
DELIMITER $$
CREATE TRIGGER `trg_after_update_enrollment` AFTER UPDATE ON `enrollments` FOR EACH ROW INSERT INTO enrollment_log(action_type, description)
VALUES (
'UPDATE',
CONCAT('Enrollment updated ID ', NEW.enrollment_id)
)
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `enrollment_log`
--

CREATE TABLE `enrollment_log` (
  `log_id` int(11) NOT NULL,
  `action_type` varchar(20) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `log_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `enrollment_log`
--

INSERT INTO `enrollment_log` (`log_id`, `action_type`, `description`, `log_date`) VALUES
(1, 'INSERT', 'New enrollment added for student ID 1', '2026-05-22 09:48:14'),
(2, 'UPDATE', 'Enrollment updated ID 11', '2026-05-22 09:48:14'),
(3, 'DELETE', 'Enrollment deleted ID 11', '2026-05-22 09:48:14');

-- --------------------------------------------------------

--
-- Table structure for table `instructors`
--

CREATE TABLE `instructors` (
  `instructor_id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `department_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `instructors`
--

INSERT INTO `instructors` (`instructor_id`, `first_name`, `last_name`, `department_id`) VALUES
(1, 'John', 'Santos', 1),
(2, 'Mary', 'Grace', 2),
(3, 'John', 'Paul', 1),
(4, 'Linda', 'Grey', 3),
(5, 'Carlos', 'Perez', 2),
(6, 'Mary', 'Ann', 4),
(7, 'Daniel', 'Cruz', 5),
(8, 'Daniela', 'Ramos', 1),
(9, 'Kevin', 'Corpal', 3),
(10, 'Kyle', 'Morales', 2);

-- --------------------------------------------------------

--
-- Stand-in structure for view `instructor_assignment_report`
-- (See below for the actual view)
--
CREATE TABLE `instructor_assignment_report` (
`instructor_first_name` varchar(100)
,`instructor_last_name` varchar(100)
,`course_name` varchar(100)
);

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `student_id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `birtdate` date DEFAULT NULL,
  `department_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`student_id`, `first_name`, `last_name`, `birtdate`, `department_id`) VALUES
(1, 'Loyd', 'Casasis', '2005-06-16', 1),
(2, 'Djory', 'Seguritan', '2005-04-04', 2),
(3, 'Ryan', 'Banares', '2005-12-08', 3),
(4, 'Manny', 'Pacquiao', '2000-01-01', 1),
(5, 'Aj', 'Manas', '2007-04-28', 3),
(6, 'Rick', 'Tan', '2006-08-16', 2),
(7, 'Kim', 'Chu', '2005-10-19', 4),
(8, 'Daniel', 'Rodriguez', '2004-02-14', 5),
(9, 'Thom', 'Dominic', '2006-01-22', 1),
(10, 'Mark', 'Padilla', '2004-07-24', 2);

-- --------------------------------------------------------

--
-- Stand-in structure for view `student_enrollment_report`
-- (See below for the actual view)
--
CREATE TABLE `student_enrollment_report` (
`first_name` varchar(100)
,`last_name` varchar(100)
,`course_name` varchar(100)
,`semester` varchar(50)
);

-- --------------------------------------------------------

--
-- Structure for view `department_student_report`
--
DROP TABLE IF EXISTS `department_student_report`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `department_student_report`  AS SELECT `d`.`department_name` AS `department_name`, `s`.`first_name` AS `student_first_name`, `s`.`last_name` AS `student_last_name` FROM (`students` `s` join `departments` `d` on(`s`.`department_id` = `d`.`department_id`)) ;

-- --------------------------------------------------------

--
-- Structure for view `instructor_assignment_report`
--
DROP TABLE IF EXISTS `instructor_assignment_report`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `instructor_assignment_report`  AS SELECT `i`.`first_name` AS `instructor_first_name`, `i`.`last_name` AS `instructor_last_name`, `c`.`course_name` AS `course_name` FROM ((`instructors` `i` join `enrollments` `e` on(`i`.`instructor_id` = `e`.`instructor_id`)) join `courses` `c` on(`e`.`course_id` = `c`.`course_id`)) ;

-- --------------------------------------------------------

--
-- Structure for view `student_enrollment_report`
--
DROP TABLE IF EXISTS `student_enrollment_report`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `student_enrollment_report`  AS SELECT `s`.`first_name` AS `first_name`, `s`.`last_name` AS `last_name`, `c`.`course_name` AS `course_name`, `e`.`semester` AS `semester` FROM ((`enrollments` `e` join `students` `s` on(`e`.`student_id` = `s`.`student_id`)) join `courses` `c` on(`e`.`course_id` = `c`.`course_id`)) ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`course_id`),
  ADD KEY `department_id` (`department_id`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`department_id`);

--
-- Indexes for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD PRIMARY KEY (`enrollment_id`),
  ADD KEY `student_id` (`student_id`),
  ADD KEY `course_id` (`course_id`),
  ADD KEY `instructor_id` (`instructor_id`);

--
-- Indexes for table `enrollment_log`
--
ALTER TABLE `enrollment_log`
  ADD PRIMARY KEY (`log_id`);

--
-- Indexes for table `instructors`
--
ALTER TABLE `instructors`
  ADD PRIMARY KEY (`instructor_id`),
  ADD KEY `department_id` (`department_id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`student_id`),
  ADD KEY `department_id` (`department_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `course_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `department_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `enrollments`
--
ALTER TABLE `enrollments`
  MODIFY `enrollment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `enrollment_log`
--
ALTER TABLE `enrollment_log`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `instructors`
--
ALTER TABLE `instructors`
  MODIFY `instructor_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `student_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `courses`
--
ALTER TABLE `courses`
  ADD CONSTRAINT `courses_ibfk_1` FOREIGN KEY (`department_id`) REFERENCES `departments` (`department_id`);

--
-- Constraints for table `enrollments`
--
ALTER TABLE `enrollments`
  ADD CONSTRAINT `enrollments_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`),
  ADD CONSTRAINT `enrollments_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`course_id`),
  ADD CONSTRAINT `enrollments_ibfk_3` FOREIGN KEY (`instructor_id`) REFERENCES `instructors` (`instructor_id`);

--
-- Constraints for table `instructors`
--
ALTER TABLE `instructors`
  ADD CONSTRAINT `instructors_ibfk_1` FOREIGN KEY (`department_id`) REFERENCES `departments` (`department_id`);

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_ibfk_1` FOREIGN KEY (`department_id`) REFERENCES `departments` (`department_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

-- --------------------------------------------------------
-- Table structure for table `users` (Activity 4 - User Management)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `user_id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `role` varchar(50) DEFAULT 'Staff',
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `security_question` varchar(255) DEFAULT NULL,
  `security_answer` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Default admin account (password: admin123)
INSERT INTO `users` (`username`,`password`,`first_name`,`last_name`,`email`,`role`,`status`,`security_question`,`security_answer`) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Loyd', 'Casasis', 'admin@sis.edu', 'Administrator', 'Active', 'What was the name of your first pet?', 'fluffy');
