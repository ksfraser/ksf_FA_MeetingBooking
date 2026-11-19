-- ksf_FA_MeetingBooking module database schema for FrontAccounting
-- Table: 0_ksf_meeting_bookings

CREATE TABLE IF NOT EXISTS `0_ksf_meeting_bookings` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `booking_number` VARCHAR(20) NOT NULL,
    `form_id` INT(11) NOT NULL,
    `customer_id` INT(11) DEFAULT NULL,
    `lead_id` INT(11) DEFAULT NULL,
    `employee_id` INT(11) DEFAULT NULL,
    `calendar_event_id` INT(11) DEFAULT NULL,
    `start_date` DATETIME NOT NULL,
    `end_date` DATETIME NOT NULL,
    `status` ENUM('pending','confirmed','cancelled','completed') NOT NULL DEFAULT 'pending',
    `payment_status` ENUM('pending','paid','failed','refunded') NOT NULL DEFAULT 'pending',
    `deposit_amount` DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    `deposit_invoice_id` INT(11) DEFAULT NULL,
    `deposit_currency` VARCHAR(3) NOT NULL DEFAULT 'USD',
    `intake_form_id` INT(11) DEFAULT NULL,
    `intake_form_response_id` INT(11) DEFAULT NULL,
    `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_booking_number` (`booking_number`),
    KEY `form_id` (`form_id`),
    KEY `customer_id` (`customer_id`),
    KEY `employee_id` (`employee_id`),
    KEY `status` (`status`),
    KEY `payment_status` (`payment_status`),
    KEY `created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
