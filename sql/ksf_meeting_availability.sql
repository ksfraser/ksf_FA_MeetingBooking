-- ksf_FA_MeetingBooking module database schema for FrontAccounting
-- Table: 0_ksf_meeting_availability

CREATE TABLE IF NOT EXISTS `0_ksf_meeting_availability` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `calendar_id` VARCHAR(100) NOT NULL,
    `day_of_week` ENUM('Monday','Tuesday','Wednesday','Thursday','Friday','Saturday','Sunday') NOT NULL,
    `start_time` TIME NOT NULL,
    `end_time` TIME NOT NULL,
    `is_available` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `calendar_id` (`calendar_id`),
    KEY `day_of_week` (`day_of_week`),
    KEY `is_available` (`is_available`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
