-- COMP1841 Week 5 - categories for the joke database.
-- Run this after the original joke table has been created.
-- This project already uses category(ID, categoryName).

CREATE TABLE IF NOT EXISTS `category` (
  `ID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `categoryName` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`ID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

ALTER TABLE `category`
  MODIFY `ID` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  ADD PRIMARY KEY (`ID`),
  ADD UNIQUE KEY `uq_category_name` (`categoryName`);

INSERT IGNORE INTO `category` (`categoryName`) VALUES
  ('Knock knock'),
  ('Chicken joke'),
  ('Doctor joke'),
  ('Lightbulb joke');

ALTER TABLE `joke`
  ADD COLUMN `categoryid` INT UNSIGNED NULL DEFAULT NULL AFTER `authorid`,
  ADD CONSTRAINT `fk_joke_category` FOREIGN KEY (`categoryid`)
    REFERENCES `category` (`ID`) ON DELETE SET NULL ON UPDATE CASCADE;
