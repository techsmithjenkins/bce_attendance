-- Create the new database
CREATE DATABASE IF NOT EXISTS `bce_attendance` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

-- Select the database to use
USE `bce_attendance`;

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--
CREATE TABLE IF NOT EXISTS `admin` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(100) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- --------------------------------------------------------

--
-- Table structure for table `students`
--
CREATE TABLE IF NOT EXISTS `students` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `index_number` VARCHAR(50) NOT NULL UNIQUE,
  `name` VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--
CREATE TABLE IF NOT EXISTS `courses` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `course_name` VARCHAR(255) NOT NULL UNIQUE,
  `is_active` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '0 = Closed, 1 = Open'
) ENGINE=InnoDB;

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--
CREATE TABLE IF NOT EXISTS `attendance` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `student_id` INT NOT NULL,
  `course_id` INT NOT NULL,
  `timestamp` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ip_address` VARCHAR(45) NOT NULL,
  KEY `student_id` (`student_id`),
  KEY `course_id` (`course_id`)
) ENGINE=InnoDB;

-- --------------------------------------------------------

--
-- Add Foreign Key Constraints
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `fk_attendance_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_attendance_course` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

-- --------------------------------------------------------

--
-- Insert dummy data for students
--
INSERT INTO `students` (`index_number`, `name`) VALUES
('1704135871', 'Sylvia Owusu Kwabea');

--
-- Insert dummy data for courses
--
INSERT INTO `courses` (`course_name`, `is_active`) VALUES
('Control Theory', 0);