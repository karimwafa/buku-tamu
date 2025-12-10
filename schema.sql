-- Database Schema for Buku Tamu (Visitor Management System)
-- Created: 2025-12-10

-- Create Database
CREATE DATABASE IF NOT EXISTS `visitor_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `visitor_db`;

-- Visitors Table
CREATE TABLE IF NOT EXISTS `visitors` (
    `id` INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(20) NOT NULL,
    `nik` VARCHAR(20) DEFAULT NULL,
    `company_name` VARCHAR(100) DEFAULT NULL,
    `company_address` TEXT DEFAULT NULL,
    `vehicle_plate` VARCHAR(20) DEFAULT NULL,
    `visit_purpose` VARCHAR(50) DEFAULT NULL,
    `visit_date` DATE DEFAULT NULL,
    `visit_time` TIME DEFAULT NULL,
    `pic_name` VARCHAR(100) DEFAULT NULL,
    `pic_department` VARCHAR(50) DEFAULT NULL,
    `check_in_time` DATETIME DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_visit_date` (`visit_date`),
    INDEX `idx_check_in` (`check_in_time`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Admins Table
CREATE TABLE IF NOT EXISTS `admins` (
    `id` INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin (username: admin, password: secret)
INSERT INTO `admins` (`username`, `password`) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Sample visitor data (optional)
-- INSERT INTO `visitors` (`name`, `phone`, `nik`, `company_name`, `visit_purpose`, `visit_date`, `visit_time`, `pic_name`, `pic_department`) VALUES
-- ('John Doe', '628111222333', '3201234567890123', 'PT Maju Jaya', 'Meeting', '2025-12-15', '14:00:00', 'Budi Santoso', 'HR');
