

-- Create database if it doesn't exist
CREATE DATABASE IF NOT EXISTS `online_voting` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `online_voting`;

-- ============================================
-- 1. USERS TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `admissionNo` VARCHAR(50) NOT NULL,
    `fullname` VARCHAR(100) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `role` VARCHAR(20) NOT NULL DEFAULT 'student',
    `email_verified` TINYINT(1) NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `unique_admissionNo` (`admissionNo`),
    UNIQUE KEY `unique_email` (`email`),
    INDEX `idx_admissionNo` (`admissionNo`),
    INDEX `idx_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 2. EMAIL VERIFICATION OTP TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS `email_verification_otp` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `admissionNo` VARCHAR(50) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `otp_code` VARCHAR(10) NOT NULL,
    `verified` TINYINT(1) NOT NULL DEFAULT 0,
    `expires_at` DATETIME NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_admissionNo` (`admissionNo`),
    INDEX `idx_otp_lookup` (`admissionNo`, `otp_code`, `verified`, `expires_at`),
    FOREIGN KEY (`admissionNo`) REFERENCES `users`(`admissionNo`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- 3. PASSWORD RESET OTP TABLE
-- ============================================
CREATE TABLE IF NOT EXISTS `password_reset_otp` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `admissionNo` VARCHAR(50) NOT NULL,
    `email` VARCHAR(100) NOT NULL,
    `otp_code` VARCHAR(10) NOT NULL,
    `used` TINYINT(1) NOT NULL DEFAULT 0,
    `expires_at` DATETIME NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_admissionNo` (`admissionNo`),
    INDEX `idx_otp_lookup` (`admissionNo`, `otp_code`, `used`, `expires_at`),
    FOREIGN KEY (`admissionNo`) REFERENCES `users`(`admissionNo`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;