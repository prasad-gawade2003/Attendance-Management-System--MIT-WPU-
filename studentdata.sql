
CREATE DATABASE IF NOT EXISTS `attendance_system`;

-- Select the database to use.
USE `attendance_system`;

-- Ensure tables exist without dropping them
CREATE TABLE IF NOT EXISTS `students` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `number` VARCHAR(20),
  `city` VARCHAR(100),
  `rollNo` VARCHAR(50) NOT NULL UNIQUE, -- Changed to VARCHAR to allow alphanumeric Roll Nos
  `attendance` VARCHAR(20) DEFAULT NULL
);

-- Create the `teacherlogin` table.
CREATE TABLE IF NOT EXISTS `teacherlogin` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(50) NOT NULL,
  `pass` VARCHAR(50) NOT NULL
);

-- Insert a default teacher login if not exists
INSERT IGNORE INTO `teacherlogin` (name, pass) VALUES ('prasad', 'prasad');

-- Ensure attendance table exists without dropping it
CREATE TABLE IF NOT EXISTS `attendance` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `student_id` INT NOT NULL,
  `date` DATE NOT NULL,
  `status` VARCHAR(20) NOT NULL,
  UNIQUE KEY `unique_attendance` (`student_id`, `date`),
  FOREIGN KEY (`student_id`) REFERENCES `students`(`id`) ON DELETE CASCADE
);

-- Insert the 10 students (using IGNORE to prevent duplicate Roll No errors)
INSERT IGNORE INTO `students` (name, number, city, rollNo) VALUES
('Amit Kumar', '9876543210', 'Pune', 'MITWPU001'),
('Priya Sharma', '9876543211', 'Mumbai', 'MITWPU002'),
('Rahul Verma', '9876543212', 'Pune', 'MITWPU003'),
('Sneha Patil', '9876543213', 'Delhi', 'MITWPU004'),
('John Doe', '9876543214', 'Pune', 'MITWPU005'),
('Jane Smith', '9876543215', 'Mumbai', 'MITWPU006'),
('Alice Johnson', '9876543216', 'Pune', 'MITWPU007'),
('Bob Brown', '9876543217', 'Delhi', 'MITWPU008'),
('Charlie Davis', '9876543218', 'Nagpur', 'MITWPU009'),
('Emily Clark', '9876543219', 'Pune', 'MITWPU010');

-- Create a stored procedure to insert 15 days of attendance for these students
DELIMITER //
CREATE PROCEDURE UpdateSeedAttendance()
BEGIN
    DECLARE i INT DEFAULT 1;
    WHILE i <= 15 DO
        -- Using INSERT IGNORE so we don't duplicate attendance if it already exists for that date
        INSERT IGNORE INTO `attendance` (student_id, date, status)
        SELECT id, CURDATE() - INTERVAL i DAY, IF(RAND() > 0.2, 'Present', 'Absent')
        FROM `students`;
        SET i = i + 1;
    END WHILE;
END //
DELIMITER ;

CALL UpdateSeedAttendance();
DROP PROCEDURE UpdateSeedAttendance;