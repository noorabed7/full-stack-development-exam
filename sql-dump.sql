
-- SQL Dump for Games table

-- Create Table Statement
CREATE TABLE `db2528160`.`games` (
  `id` INT NOT NULL AUTO_INCREMENT , 
  `game_title` VARCHAR(100) NOT NULL , 
  `genre` VARCHAR(50) NOT NULL , 
  `release_year` INT NOT NULL , 
  `platform` VARCHAR(50) NOT NULL , 
  `rating` DECIMAL(3,1) NOT NULL , 
  PRIMARY KEY (`id`)
) ENGINE = InnoDB;


-- Insert Statements
INSERT INTO `games` (`id`, `game_title`, `genre`, `release_year`, `platform`, `rating`) 
VALUES (1, 'The Legend of Zelda: Breath of the Wild', 'Action-Adventure', 2017, 'Nintendo Switch', 9.5);

INSERT INTO `games` (`id`, `game_title`, `genre`, `release_year`, `platform`, `rating`) 
VALUES (2, 'God of War', 'Action-Adventure', 2018, 'PlayStation 4', 9.2);

INSERT INTO `games` (`id`, `game_title`, `genre`, `release_year`, `platform`, `rating`) 
VALUES (3, 'Minecraft', 'Sandbox', 2011, 'Multi-platform', 9.0);

INSERT INTO `games` (`id`, `game_title`, `genre`, `release_year`, `platform`, `rating`) 
VALUES (4, 'Fortnite', 'Battle Royale', 2017, 'Multi-platform', 8.5);

INSERT INTO `games` (`id`, `game_title`, `genre`, `release_year`, `platform`, `rating`) 
VALUES (5, 'Red Dead Redemption 2', 'Action-Adventure', 2018, 'PlayStation 4', 9.7);


