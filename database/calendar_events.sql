-- Migration: Calendar of Events
-- Stores event images placed on specific calendar dates by officers.
-- Run this against the `767` database to enable the Calendar of Events page.

CREATE TABLE IF NOT EXISTS `calendar_events` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `event_date` DATE NOT NULL,
  `title` VARCHAR(255) DEFAULT NULL,
  `image` VARCHAR(255) NOT NULL,
  `created_by` INT(11) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `event_date` (`event_date`),
  KEY `created_by` (`created_by`),
  CONSTRAINT `fk_calendar_events_user`
      FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
      ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_general_ci;
