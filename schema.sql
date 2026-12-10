-- Harbour Health Hub — Database Schema
-- Import via phpMyAdmin or: mysql -u root -p < schema.sql

CREATE DATABASE IF NOT EXISTS harbour_health_hub
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE harbour_health_hub;

-- --------------------------------------------------------
-- Table: slots (available booking slots)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `slots` (
  `id`          INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  `service`     VARCHAR(100)     NOT NULL,
  `slot_date`   DATE             NOT NULL,
  `slot_time`   TIME             NOT NULL,
  `capacity`    TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `booked`      TINYINT UNSIGNED NOT NULL DEFAULT 0,
  `created_at`  TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_date_service` (`slot_date`, `service`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table: bookings
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `bookings` (
  `id`           INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `slot_id`      INT UNSIGNED NOT NULL,
  `first_name`   VARCHAR(60)  NOT NULL,
  `last_name`    VARCHAR(60)  NOT NULL,
  `email`        VARCHAR(120) NOT NULL,
  `phone`        VARCHAR(20)  NOT NULL,
  `membership`   ENUM('pay-as-you-go','standard','premium') NOT NULL DEFAULT 'pay-as-you-go',
  `notes`        TEXT,
  `status`       ENUM('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending',
  `booked_at`    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_slot` (`slot_id`),
  CONSTRAINT `fk_slot` FOREIGN KEY (`slot_id`) REFERENCES `slots` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table: contacts (enquiry / contact form submissions)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `contacts` (
  `id`         INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`       VARCHAR(120) NOT NULL,
  `email`      VARCHAR(120) NOT NULL,
  `phone`      VARCHAR(20),
  `subject`    VARCHAR(200) NOT NULL,
  `message`    TEXT         NOT NULL,
  `status`     ENUM('new','read','replied') NOT NULL DEFAULT 'new',
  `created_at` TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table: users (staff accounts for the login / dashboard)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `users` (
  `id`            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name`          VARCHAR(100) NOT NULL,
  `email`         VARCHAR(120) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `created_at`    TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Default staff login: admin@harbourhealthhub.com.au / Admin123!  (bcrypt hash; change it outside local testing)
INSERT IGNORE INTO `users` (`name`, `email`, `password_hash`) VALUES
('Admin', 'admin@harbourhealthhub.com.au', '$2y$10$AHhentNEfqN/jqCFdnmMI.LIeOaTx8mdjHNYrMDq9kR3dFPi7iID2');

-- --------------------------------------------------------
-- Seed: sample slots for the next 14 days
-- --------------------------------------------------------
INSERT INTO `slots` (`service`, `slot_date`, `slot_time`, `capacity`) VALUES
('General Health Consultation', DATE_ADD(CURDATE(), INTERVAL 1 DAY), '09:00:00', 1),
('General Health Consultation', DATE_ADD(CURDATE(), INTERVAL 1 DAY), '10:00:00', 1),
('General Health Consultation', DATE_ADD(CURDATE(), INTERVAL 1 DAY), '11:00:00', 1),
('Physiotherapy',                DATE_ADD(CURDATE(), INTERVAL 1 DAY), '09:30:00', 1),
('Physiotherapy',                DATE_ADD(CURDATE(), INTERVAL 1 DAY), '11:30:00', 1),
('Mental Wellbeing Counselling', DATE_ADD(CURDATE(), INTERVAL 2 DAY), '10:00:00', 1),
('Mental Wellbeing Counselling', DATE_ADD(CURDATE(), INTERVAL 2 DAY), '14:00:00', 1),
('Nutrition Advice',             DATE_ADD(CURDATE(), INTERVAL 2 DAY), '09:00:00', 1),
('Nutrition Advice',             DATE_ADD(CURDATE(), INTERVAL 3 DAY), '10:30:00', 1),
('Yoga Class',                   DATE_ADD(CURDATE(), INTERVAL 1 DAY), '07:00:00', 12),
('Yoga Class',                   DATE_ADD(CURDATE(), INTERVAL 3 DAY), '07:00:00', 12),
('Pilates Class',                DATE_ADD(CURDATE(), INTERVAL 2 DAY), '08:00:00', 10),
('Pilates Class',                DATE_ADD(CURDATE(), INTERVAL 4 DAY), '08:00:00', 10),
('Low-Impact Cardio',            DATE_ADD(CURDATE(), INTERVAL 1 DAY), '17:30:00', 15),
('Low-Impact Cardio',            DATE_ADD(CURDATE(), INTERVAL 5 DAY), '17:30:00', 15),
('Health Check',                 DATE_ADD(CURDATE(), INTERVAL 3 DAY), '09:00:00', 1),
('Health Check',                 DATE_ADD(CURDATE(), INTERVAL 3 DAY), '10:00:00', 1),
('Stress Management Workshop',   DATE_ADD(CURDATE(), INTERVAL 7 DAY), '10:00:00', 20),
('Group Meditation',             DATE_ADD(CURDATE(), INTERVAL 5 DAY), '08:00:00', 12),
('Corporate Wellbeing Session',  DATE_ADD(CURDATE(), INTERVAL 7 DAY), '09:00:00', 30);
