CREATE DATABASE IF NOT EXISTS `lms_db`;
USE `lms_db`;

-- 1. Users Table
CREATE TABLE IF NOT EXISTS `users` (
  `user_id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(100) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'teacher', 'student') NOT NULL DEFAULT 'student',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Courses Table
CREATE TABLE IF NOT EXISTS `courses` (
  `course_id` INT AUTO_INCREMENT PRIMARY KEY,
  `course_name` VARCHAR(150) NOT NULL,
  `teacher_id` INT,
  `description` TEXT,
  FOREIGN KEY (`teacher_id`) REFERENCES `users`(`user_id`) ON DELETE SET NULL
);

-- 3. Assignments Table
CREATE TABLE IF NOT EXISTS `assignments` (
  `assignment_id` INT AUTO_INCREMENT PRIMARY KEY,
  `course_id` INT NOT NULL,
  `title` VARCHAR(150) NOT NULL,
  `due_date` DATE NOT NULL,
  `file_path` VARCHAR(255),
  FOREIGN KEY (`course_id`) REFERENCES `courses`(`course_id`) ON DELETE CASCADE
);

-- 4. Attendance Table
CREATE TABLE IF NOT EXISTS `attendance` (
  `attendance_id` INT AUTO_INCREMENT PRIMARY KEY,
  `student_id` INT NOT NULL,
  `course_id` INT NOT NULL,
  `date` DATE NOT NULL,
  `status` ENUM('present', 'absent') NOT NULL,
  FOREIGN KEY (`student_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE,
  FOREIGN KEY (`course_id`) REFERENCES `courses`(`course_id`) ON DELETE CASCADE
);

-- Seed Default Test Accounts (Passwords are: adminpassword, teacherpassword, studentpassword)
INSERT INTO `users` (`name`, `email`, `password`, `role`) VALUES
('System Admin', 'admin@lms.com', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe11m/d.y8B65q/Q9y0x4R1Y0v4uR3m0S', 'admin'),
('Prof. Sharma', 'teacher@lms.com', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe11m/d.y8B65q/Q9y0x4R1Y0v4uR3m0S', 'teacher'),
('Rahul Verma', 'student@lms.com', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe11m/d.y8B65q/Q9y0x4R1Y0v4uR3m0S', 'student');