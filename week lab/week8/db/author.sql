-- COMP1841 Week 5 - the author table for the joke database.
--
-- Run this in phpMyAdmin against the comp1841 database (or with
--   mysql -u root -p comp1841 < db/author.sql
--
-- It creates the author table, links it to the joke table with a foreign key
-- and inserts a few sample authors.

-- The author table -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `author` (
  `id` INT NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(70) NOT NULL,
  `email` VARCHAR(100) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- Link the author to the joke --------------------------------------------
-- If the joke table already has an authorid column, drop the ADD COLUMN
-- line and keep only the ADD CONSTRAINT line.
ALTER TABLE `joke`
  ADD COLUMN `authorid` INT NULL DEFAULT NULL AFTER `jokedate`,
  ADD CONSTRAINT `fk_joke_author` FOREIGN KEY (`authorid`)
    REFERENCES `author` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

-- Sample data ------------------------------------------------------------
INSERT INTO `author` (`name`, `email`) VALUES
  ('matt', 'matt@example.com'),
  ('dave', 'dave@example.com'),
  ('nhiem', 'nhiem@example.com'),
  ('sara', 'sara@example.com'),
  ('lee', 'lee@example.com');

-- Give the existing jokes an author
UPDATE `joke` SET `authorid` = 1 WHERE `id` IN (1,2,3);
UPDATE `joke` SET `authorid` = 2 WHERE `id` = 4;
UPDATE `joke` SET `authorid` = 3 WHERE `id` = 5;
