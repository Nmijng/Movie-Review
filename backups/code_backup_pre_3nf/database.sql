-- Create the database
CREATE DATABASE IF NOT EXISTS movie_reviews_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE movie_reviews_db;

-- Create genres table (Third Normal Form - 3NF Lookup Table)
CREATE TABLE IF NOT EXISTS genres (
    genre_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    genre_name VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create movies table (Core catalog entity, 1:N with genres)
CREATE TABLE IF NOT EXISTS movies (
    movie_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    genre_id INT UNSIGNED NULL,
    description TEXT,
    rating DECIMAL(3,1) CHECK (rating >= 0 AND rating <= 10),
    image_path VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_movies_genre FOREIGN KEY (genre_id) REFERENCES genres(genre_id) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Tracks one-time application migrations, including the public catalogue seed.
CREATE TABLE IF NOT EXISTS app_settings (
    setting_key VARCHAR(100) PRIMARY KEY,
    setting_value VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- Insert some sample data into genres
INSERT INTO genres (genre_name) VALUES
('Action'),
('Comedy'),
('Drama'),
('Sci-Fi'),
('Horror');

-- Insert some sample data into movies
INSERT INTO movies (title, genre_id, description, rating, image_path) VALUES
('Inception', 4, 'A thief who steals corporate secrets through the use of dream-sharing technology.', 8.8, 'inception.jpg'),
('The Dark Knight', 1, 'When the menace known as the Joker wreaks havoc on Gotham.', 9.0, 'dark_knight.jpg'),
('Interstellar', 4, 'A team of explorers travel through a wormhole in space in an attempt to ensure humanity survival.', 8.6, 'interstellar.jpg'),
('The Godfather', 3, 'The aging patriarch of an organized crime dynasty transfers control of his clandestine empire to his reluctant son.', 9.2, 'godfather.jpg'),
('Parasite', 3, 'Greed and class discrimination threaten the newly formed symbiotic relationship between the wealthy Park family and the destitute Kim clan.', 8.5, 'parasite.jpg');

-- Create users table for authentication
CREATE TABLE IF NOT EXISTS users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Store contact form submissions. If SMTP is configured, the PHP form also emails the administrator.
CREATE TABLE IF NOT EXISTS contact_messages (
    message_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Persistent community reviews and saved movies (3NF transactional table)
CREATE TABLE IF NOT EXISTS submitted_reviews (
    review_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    movie_id INT UNSIGNED NOT NULL,
    username VARCHAR(50) NOT NULL,
    title VARCHAR(120) NOT NULL,
    content TEXT NOT NULL,
    rating TINYINT UNSIGNED NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'Pending',
    spoiler TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX(status),
    CONSTRAINT fk_reviews_movie FOREIGN KEY (movie_id) REFERENCES movies(movie_id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_reviews_user FOREIGN KEY (username) REFERENCES users(username) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- M:N Junction table for user saved favorites (Composite PK)
CREATE TABLE IF NOT EXISTS movie_favorites (
    username VARCHAR(50) NOT NULL,
    movie_id INT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY(username, movie_id),
    CONSTRAINT fk_favs_movie FOREIGN KEY (movie_id) REFERENCES movies(movie_id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_favs_user FOREIGN KEY (username) REFERENCES users(username) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Persistent profile information (1:1 extension of users)
CREATE TABLE IF NOT EXISTS user_profiles (
    username VARCHAR(50) PRIMARY KEY,
    biography VARCHAR(500) NOT NULL DEFAULT '',
    favorite_genres VARCHAR(255) NOT NULL DEFAULT '',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_profiles_user FOREIGN KEY (username) REFERENCES users(username) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 1NF/3NF Normalized Bridge table for user favorite genres (Eliminates delimited string)
CREATE TABLE IF NOT EXISTS user_favorite_genres (
    username VARCHAR(50) NOT NULL,
    genre_id INT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (username, genre_id),
    CONSTRAINT fk_ufg_user FOREIGN KEY (username) REFERENCES users(username) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_ufg_genre FOREIGN KEY (genre_id) REFERENCES genres(genre_id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- M:N Junction table for review likes/helpfulness (Composite PK prevents duplicate votes)
CREATE TABLE IF NOT EXISTS review_likes (
    username VARCHAR(50) NOT NULL,
    review_id INT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (username, review_id),
    CONSTRAINT fk_likes_review FOREIGN KEY (review_id) REFERENCES submitted_reviews(review_id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_likes_user FOREIGN KEY (username) REFERENCES users(username) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- M:N Junction table for user watchlist queue (Composite PK)
CREATE TABLE IF NOT EXISTS movie_watchlist (
    username VARCHAR(50) NOT NULL,
    movie_id INT UNSIGNED NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (username, movie_id),
    CONSTRAINT fk_watch_movie FOREIGN KEY (movie_id) REFERENCES movies(movie_id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_watch_user FOREIGN KEY (username) REFERENCES users(username) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 1:N Discussion comments attached to community reviews
CREATE TABLE IF NOT EXISTS review_comments (
    comment_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    review_id INT UNSIGNED NOT NULL,
    username VARCHAR(50) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_comments_review FOREIGN KEY (review_id) REFERENCES submitted_reviews(review_id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_comments_user FOREIGN KEY (username) REFERENCES users(username) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create a default admin account (password: admin123)
INSERT IGNORE INTO users (username, password_hash, email) VALUES
('admin', '$2y$10$4HFyT2BZIKG6Lus5hREKvuCIsZ3.gbkHdO83CvU0.8QNBzzDnpTfK', 'admin@moviereview.local');

-- Create a default player account (password: player123)
INSERT IGNORE INTO users (username, password_hash, email) VALUES
('player', '$2y$10$D4fsITxrb2iKWc6fkMgfm.s4AZ4ZemNQRrCa8ptfzf09e2NDN5TwK', 'player@moviereview.local'),
('minji_film', '$2y$10$D4fsITxrb2iKWc6fkMgfm.s4AZ4ZemNQRrCa8ptfzf09e2NDN5TwK', 'minji@kcinema.local'),
('hyun_cinema', '$2y$10$D4fsITxrb2iKWc6fkMgfm.s4AZ4ZemNQRrCa8ptfzf09e2NDN5TwK', 'hyun@kcinema.local'),
('seoul_critic', '$2y$10$D4fsITxrb2iKWc6fkMgfm.s4AZ4ZemNQRrCa8ptfzf09e2NDN5TwK', 'seoul@kcinema.local'),
('jihoon_k', '$2y$10$D4fsITxrb2iKWc6fkMgfm.s4AZ4ZemNQRrCa8ptfzf09e2NDN5TwK', 'jihoon@kcinema.local'),
('haneul_rev', '$2y$10$D4fsITxrb2iKWc6fkMgfm.s4AZ4ZemNQRrCa8ptfzf09e2NDN5TwK', 'haneul@kcinema.local');

INSERT IGNORE INTO genres (genre_name) VALUES
('Crime'),
('Thriller'),
('Romance'),
('Adventure'),
('Animation');

-- 2025-2026 South Korean cinema catalog (also auto-synchronized by GameController::synchronizeCatalog)
INSERT INTO movies (title, genre_id, description, rating, image_path)
SELECT 'The King''s Warden', genre_id, 'In Joseon-era Yeongwol, village headman Eom Heung-do reluctantly guards the deposed young King Danjong during his mountain exile. What begins as a guarded duty evolves into an unforgettable bond of compassion, quiet defiance, and devotion against royal intrigue.', 9.6, 'kr_kings_warden.png' FROM genres WHERE genre_name = 'Drama'
  AND NOT EXISTS (SELECT 1 FROM movies WHERE title = 'The King''s Warden')
UNION ALL
SELECT 'HUMINT', genre_id, 'In the frozen port city of Vladivostok, operatives from South and North Korean intelligence cross paths while investigating a brutal cross-border human-trafficking ring, forcing uneasy alliances amid subzero gunfights and double crosses.', 9.0, 'kr_humint.png' FROM genres WHERE genre_name = 'Action'
  AND NOT EXISTS (SELECT 1 FROM movies WHERE title = 'HUMINT')
UNION ALL
SELECT 'Project Y', genre_id, 'Desperate to escape the neon underworld of Gangnam, lifelong friends Mi-seon and Do-kyung plot to steal hidden gold bullion and dirty cash from a ruthless syndicate boss, triggering an explosive nocturnal chase across Seoul.', 8.8, 'kr_project_y.jpg' FROM genres WHERE genre_name = 'Crime'
  AND NOT EXISTS (SELECT 1 FROM movies WHERE title = 'Project Y')
UNION ALL
SELECT 'Pavane', genre_id, 'Working in the basement stockroom of a Seoul department store, guarded Mi-jung, witty Yo-han, and quiet part-timer Kyung-rok gradually dismantle each other''s loneliness in this tender romance adapted from Park Min-gyu''s beloved novel.', 8.6, 'kr_pavane.png' FROM genres WHERE genre_name = 'Romance'
  AND NOT EXISTS (SELECT 1 FROM movies WHERE title = 'Pavane')
UNION ALL
SELECT 'Hope', genre_id, 'When an inexplicable entity is discovered on the outskirts of isolated Hopo Port near the DMZ, local constable Bum-seok and suspicious villagers confront paranoia, fear, and first-contact chaos in Na Hong-jin''s visionary sci-fi thriller.', 9.2, 'kr_hope.png' FROM genres WHERE genre_name = 'Sci-Fi'
  AND NOT EXISTS (SELECT 1 FROM movies WHERE title = 'Hope')
UNION ALL
SELECT 'Colony', genre_id, 'After an unidentified pathogen turns an entire biotechnology complex into a sealed lethal labyrinth, biotechnologist Se-jung, squad commander Choi, and security lead Seok-tae fight through shifting mutated threats to survive until dawn.', 8.8, 'kr_colony.png' FROM genres WHERE genre_name = 'Horror'
  AND NOT EXISTS (SELECT 1 FROM movies WHERE title = 'Colony')
UNION ALL
SELECT 'Salmokji: Whispering Water', genre_id, 'Sent to reshoot corrupted road-view footage around the remote Salmokji Reservoir, director Su-in and her small film crew uncover drowned secrets and a creeping waterborne curse that refuses to let any witness leave.', 8.0, 'kr_salmokji.jpg' FROM genres WHERE genre_name = 'Horror'
  AND NOT EXISTS (SELECT 1 FROM movies WHERE title = 'Salmokji: Whispering Water')
UNION ALL
SELECT 'No Other Choice', genre_id, 'Abruptly fired after 25 years of loyal service at a paper mill, desperate family man Man-soo conceives an absurd yet chilling scheme to eliminate his job rivals one by one in Park Chan-wook''s razor-sharp black comedy thriller.', 9.4, 'kr_no_other_choice.jpg' FROM genres WHERE genre_name = 'Thriller'
  AND NOT EXISTS (SELECT 1 FROM movies WHERE title = 'No Other Choice')
UNION ALL
SELECT 'Yadang: The Snitch', genre_id, 'Operating in the shadows between drug cartels and law enforcement, street informant Lee Kang-soo strikes a volatile partnership with ambitious prosecutor Gu Gwan-hee—until a high-profile scandal puts a target on every player''s back.', 8.6, 'kr_yadang.jpg' FROM genres WHERE genre_name = 'Crime'
  AND NOT EXISTS (SELECT 1 FROM movies WHERE title = 'Yadang: The Snitch')
UNION ALL
SELECT 'My Daughter Is a Zombie', genre_id, 'When his beloved teenage daughter Su-a becomes the last surviving zombie after a nationwide outbreak, doting animal trainer Jung-hwan flees to a coastal village to secretly train her table manners and keep his family intact.', 9.0, 'kr_zombie_daughter.jpg' FROM genres WHERE genre_name = 'Comedy'
  AND NOT EXISTS (SELECT 1 FROM movies WHERE title = 'My Daughter Is a Zombie')
UNION ALL
SELECT 'Dark Nuns', genre_id, 'Determined to save young Hee-joon from a vicious demonic possession that defies psychiatric care, fiercely pragmatic Sister Junia joins forces with conflicted Sister Michaela in an illicit exorcism set in the universe of The Priests.', 8.0, 'kr_dark_nuns.png' FROM genres WHERE genre_name = 'Horror'
  AND NOT EXISTS (SELECT 1 FROM movies WHERE title = 'Dark Nuns')
UNION ALL
SELECT 'Hitman 2', genre_id, 'Former black-ops assassin turned struggling webtoon creator Jun finally scores a viral Season 2 hit, only for a mysterious syndicate to reenact his fictional attacks in real life and frame him as the mastermind.', 7.6, 'kr_hitman_2.jpg' FROM genres WHERE genre_name = 'Comedy'
  AND NOT EXISTS (SELECT 1 FROM movies WHERE title = 'Hitman 2')
UNION ALL
SELECT 'Omniscient Reader: The Prophecy', genre_id, 'On the day the web novel Kim Dok-ja faithfully read for ten years suddenly becomes apocalyptic reality across Seoul''s subways, the sole reader must team up with stoic protagonist Yoo Joong-hyuk to survive escalating lethal scenarios.', 8.8, 'kr_omniscient_reader.jpg' FROM genres WHERE genre_name = 'Adventure'
  AND NOT EXISTS (SELECT 1 FROM movies WHERE title = 'Omniscient Reader: The Prophecy')
UNION ALL
SELECT 'Holy Night: Demon Hunters', genre_id, 'When a sinister occult sect plunges Seoul into demonic terror, bare-knuckle brawler Ba-woo, exorcist Sharon, and tech specialist Kim Gun run an underground fix-it agency hunting down possessed criminals in the shadows.', 7.6, 'kr_holy_night.jpg' FROM genres WHERE genre_name = 'Action'
  AND NOT EXISTS (SELECT 1 FROM movies WHERE title = 'Holy Night: Demon Hunters')
UNION ALL
SELECT 'Wall to Wall', genre_id, 'Buried under mortgage debt after buying a coveted 84-square-meter apartment in Seoul, exhausted office worker Woo-sung becomes besieged by relentless inter-floor knocking and hostile neighbors pointing the finger right back at him.', 7.6, 'kr_wall_to_wall.jpg' FROM genres WHERE genre_name = 'Thriller'
  AND NOT EXISTS (SELECT 1 FROM movies WHERE title = 'Wall to Wall')
UNION ALL
SELECT 'The Great Flood', genre_id, 'On the final day before catastrophic climate deluge submerges the city, AI researcher An-na fights to protect her young son inside a flooding apartment tower while covert extraction agent Hee-jo races against rising water to reach her.', 7.6, 'kr_great_flood.jpg' FROM genres WHERE genre_name = 'Sci-Fi'
  AND NOT EXISTS (SELECT 1 FROM movies WHERE title = 'The Great Flood')
UNION ALL
SELECT 'Lost in Starlight', genre_id, 'In retro-futuristic 2050 Seoul, aspiring Mars expedition scientist Nan-young and vintage audio restorer Jay spark a luminous romance just before her cosmic launch forces their love across 225 million kilometers of space.', 9.6, 'kr_lost_in_starlight.jpg' FROM genres WHERE genre_name = 'Animation'
  AND NOT EXISTS (SELECT 1 FROM movies WHERE title = 'Lost in Starlight')
UNION ALL
SELECT 'Mantis', genre_id, 'Set in the stylish underworld of Kill Boksoon, prodigy killer Han-ul—known as Mantis—returns from leave to find MK Ent.''s chairman dead, sparking a razor-edged rivalry with estranged fellow trainee Jae-yi and legendary mentor Dok-go.', 8.4, 'kr_mantis.png' FROM genres WHERE genre_name = 'Action'
  AND NOT EXISTS (SELECT 1 FROM movies WHERE title = 'Mantis')
UNION ALL
SELECT 'Secret: Untold Melody', genre_id, 'Returning to Korea as a haunted piano prodigy, Yu-jun follows an enchanting melody inside an old campus practice room and meets enigmatic student Jung-ah, unaware of the bittersweet temporal secret uniting their music.', 8.6, 'kr_secret_untold_melody.png' FROM genres WHERE genre_name = 'Romance'
  AND NOT EXISTS (SELECT 1 FROM movies WHERE title = 'Secret: Untold Melody')
UNION ALL
SELECT 'The Match', genre_id, 'Inspired by the legendary real-life rivalry in Korean baduk, world champion Cho Hun-hyun mentors gifted youth Lee Chang-ho inside his own home—only to face the agonizing pride and heartbreak of battling his pupil for the crown.', 9.2, 'kr_the_match.jpg' FROM genres WHERE genre_name = 'Drama'
  AND NOT EXISTS (SELECT 1 FROM movies WHERE title = 'The Match')
UNION ALL
SELECT 'Demon Slayer: Infinity Castle', genre_id, 'Tanjiro Kamado and the Demon Slayer Corps plunge directly into Muzan Kibutsuji''s boundless, shifting Infinity Castle for the decisive final war against the lethal Upper Rank demons.', 9.8, 'demon_slayer_infinity_castle.jpg' FROM genres WHERE genre_name = 'Animation'
  AND NOT EXISTS (SELECT 1 FROM movies WHERE title = 'Demon Slayer: Infinity Castle');

