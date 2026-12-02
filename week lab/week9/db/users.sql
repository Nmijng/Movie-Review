-- COMP1841 Week 5 - users table for the joke database login system.
--
-- Run this in phpMyAdmin against the comp1841 database (or with
--   mysql -u root -p comp1841 < db/users.sql

CREATE TABLE IF NOT EXISTS `users` (
  `user_id` INT NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(50) NOT NULL,
  `password_hash` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `uq_users_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Seed accounts for the login system. admin moderates the joke database
-- (add / edit / delete jokes), player is a regular member.
-- Passwords for the seeded accounts: admin123 and player123
INSERT INTO `users` (`username`, `password_hash`, `email`) VALUES
  ('admin', '$2y$10$W.fM7vprPmhVqxbPQMS62eAQbn8l4wmrmkvBccSQwaFHIhhAiR5N.', 'admin@jokedb.local'),
  ('player', '$2y$10$64KV3Nrw5jOTgegAuO0PJOB/kmBQgBlMgNKxZLaH00HCjya6SNTRe', 'player@jokedb.local');
