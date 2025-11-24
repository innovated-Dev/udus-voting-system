-- Use your database
USE `online_voting`;

-- Create positions table
CREATE TABLE IF NOT EXISTS `positions` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `title` VARCHAR(100) NOT NULL UNIQUE,
    `description` TEXT,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create candidates table
CREATE TABLE IF NOT EXISTS `candidates` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(100) NOT NULL,
    `position_id` INT(11) NOT NULL,
    `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`position_id`) REFERENCES `positions`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create votes table (FIXED - removed UNIQUE from admissionNo)
CREATE TABLE IF NOT EXISTS `votes` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `admissionNo` VARCHAR(50) NOT NULL,
    `position_id` INT(11) NOT NULL,
    `candidate_id` INT(11) NOT NULL,
    `voted_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `unique_vote_per_position` (`admissionNo`, `position_id`),
    FOREIGN KEY (`admissionNo`) REFERENCES `users`(`admissionNo`) ON DELETE CASCADE,
    FOREIGN KEY (`position_id`) REFERENCES `positions`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`candidate_id`) REFERENCES `candidates`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default positions
INSERT IGNORE INTO `positions` (`title`, `description`) VALUES
('President', 'Student Union President'),
('Vice President', 'Student Union Vice President'),
('Secretary', 'Student Union Secretary'),
('Treasurer', 'Student Union Treasurer'),
('Social Director', 'Student Union Social Director');

-- Insert sample candidates (for testing)
INSERT IGNORE INTO `candidates` (`name`, `position_id`) VALUES
-- President candidates
('John Doe', 1),
('Jane Smith', 1),
-- Vice President candidates
('Mike Johnson', 2),
('Sarah Williams', 2),
-- Secretary candidates
('David Brown', 3),
('Emily Davis', 3),
-- Treasurer candidates
('Chris Wilson', 4),
('Amanda Taylor', 4),
-- Social Director candidates
('Robert Anderson', 5),
('Lisa Martinez', 5);