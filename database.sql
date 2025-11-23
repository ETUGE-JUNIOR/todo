-- Create Todo Database
-- Run this SQL to set up your database schema

-- Create database
CREATE DATABASE IF NOT EXISTS `todo`;
USE `todo`;

-- Create tasks table
CREATE TABLE IF NOT EXISTS `tasks` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `status` TINYINT(1) DEFAULT 0 COMMENT '0 = incomplete, 1 = complete',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_status` (`status`),
    INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Optional: Insert sample data
INSERT INTO `tasks` (`title`, `status`) VALUES
('Learn PHP', 0),
('Build a Todo App', 1),
('Study Database Design', 0),
('Master HTML & CSS', 1),
('Deploy to Server', 0);
