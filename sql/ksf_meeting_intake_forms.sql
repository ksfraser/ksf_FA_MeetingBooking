-- ksf_FA_MeetingBooking module database schema for FrontAccounting
-- Table: 0_ksf_meeting_intake_forms

CREATE TABLE IF NOT EXISTS `0_ksf_meeting_intake_forms` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `name` VARCHAR(255) NOT NULL,
    `booking_type` VARCHAR(100) NOT NULL,
    `description` TEXT,
    `is_required` TINYINT(1) NOT NULL DEFAULT 0,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `booking_type` (`booking_type`),
    KEY `is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
