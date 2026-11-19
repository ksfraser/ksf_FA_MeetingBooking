-- ksf_FA_MeetingBooking module database schema for FrontAccounting
-- Table: 0_ksf_meeting_intake_responses

CREATE TABLE IF NOT EXISTS `0_ksf_meeting_intake_responses` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `booking_id` INT(11) NOT NULL,
    `form_id` INT(11) NOT NULL,
    `field_id` INT(11) NOT NULL,
    `value` TEXT,
    `value_json` TEXT,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    KEY `booking_id` (`booking_id`),
    KEY `form_id` (`form_id`),
    KEY `field_id` (`field_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
