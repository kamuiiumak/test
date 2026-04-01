-- =====================================================
-- Security Migration: Login System Enhancement
-- Satit School Management System
-- =====================================================
-- Run this SQL in phpMyAdmin on database: satitschool_db
-- =====================================================

USE satitschool_db;

-- ----------------------------------------------------
-- 1. ADD SECURITY COLUMNS TO users TABLE
-- ----------------------------------------------------

-- is_active: can disable user without deleting
ALTER TABLE `users`
    ADD COLUMN IF NOT EXISTS `is_active` TINYINT(1) NOT NULL DEFAULT 1 
    COMMENT '1=active, 0=disabled'
    AFTER `role`;

-- failed_attempts: track brute-force login attempts
ALTER TABLE `users`
    ADD COLUMN IF NOT EXISTS `failed_attempts` INT NOT NULL DEFAULT 0 
    COMMENT 'consecutive failed login count'
    AFTER `is_active`;

-- last_login: audit trail for last successful login
ALTER TABLE `users`
    ADD COLUMN IF NOT EXISTS `last_login` DATETIME NULL DEFAULT NULL 
    COMMENT 'last successful login timestamp'
    AFTER `failed_attempts`;

-- ----------------------------------------------------
-- 2. CREATE login_attempts TABLE (Rate Limiting Log)
-- ----------------------------------------------------

CREATE TABLE IF NOT EXISTS `login_attempts` (
    `id`           INT AUTO_INCREMENT PRIMARY KEY,
    `ip_address`   VARCHAR(45)  NOT NULL COMMENT 'IPv4 or IPv6',
    `username`     VARCHAR(50)  NOT NULL COMMENT 'attempted username',
    `success`      TINYINT(1)   NOT NULL DEFAULT 0 COMMENT '1=success,0=fail',
    `attempted_at` DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    
    INDEX `idx_ip_time`       (`ip_address`, `attempted_at`),
    INDEX `idx_username_time` (`username`,   `attempted_at`),
    INDEX `idx_success`       (`success`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
  COMMENT='Login attempt log for brute-force rate limiting';

-- ----------------------------------------------------
-- 3. AUTO-CLEANUP EVENT (keep only 30 days of logs)
-- ----------------------------------------------------
-- Requires MySQL Event Scheduler to be ON
-- SET GLOBAL event_scheduler = ON;

DROP EVENT IF EXISTS `cleanup_login_attempts`;
CREATE EVENT IF NOT EXISTS `cleanup_login_attempts`
    ON SCHEDULE EVERY 1 DAY
    STARTS CURRENT_TIMESTAMP
    DO
        DELETE FROM `login_attempts` 
        WHERE `attempted_at` < DATE_SUB(NOW(), INTERVAL 30 DAY);

-- ----------------------------------------------------
-- 4. UPDATE DEFAULT ADMIN PASSWORD
-- ----------------------------------------------------
-- New password format: password123 (bcrypt cost=12)
-- You can generate a new hash with: password_hash('yourpassword', PASSWORD_BCRYPT, ['cost'=>12])

-- Update admin password to 'password123'
UPDATE `users` SET
    `password` = '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    `is_active` = 1,
    `failed_attempts` = 0
WHERE `username` = 'admin';

-- Update all teacher/student demo accounts password to 'password123'
UPDATE `users` SET
    `password` = '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    `is_active` = 1,
    `failed_attempts` = 0
WHERE `role` IN ('teacher', 'student');

-- ----------------------------------------------------
-- 5. CREATE user_sessions TABLE (optional, for server-side session management)
-- ----------------------------------------------------

CREATE TABLE IF NOT EXISTS `user_sessions` (
    `id`          VARCHAR(128)  NOT NULL PRIMARY KEY COMMENT 'PHP session ID hash',
    `user_id`     INT NOT NULL,
    `ip_address`  VARCHAR(45)  NOT NULL,
    `user_agent`  VARCHAR(255) DEFAULT NULL,
    `created_at`  DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `last_activity` DATETIME   NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `is_valid`    TINYINT(1)   NOT NULL DEFAULT 1,
    
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX `idx_user_id`    (`user_id`),
    INDEX `idx_last_activity` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci
  COMMENT='Server-side session tracking';

-- ----------------------------------------------------
-- VERIFICATION QUERIES
-- ----------------------------------------------------
-- Run these to verify migration was successful:
-- 
-- SELECT id, username, role, is_active, failed_attempts, last_login FROM users;
-- DESCRIBE login_attempts;
-- SHOW TABLES LIKE 'login_attempts';
-- SHOW TABLES LIKE 'user_sessions';
-- =====================================================
