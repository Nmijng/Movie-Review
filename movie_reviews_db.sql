-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1:3306
-- Thời gian đã tạo: Th10 30, 2026 lúc 06:55 PM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `movie_reviews_db`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `app_settings`
--

CREATE TABLE `app_settings` (
  `setting_key` varchar(100) NOT NULL,
  `setting_value` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `app_settings`
--

INSERT INTO `app_settings` (`setting_key`, `setting_value`) VALUES
('catalogue_seeded_v1', '1'),
('demon_slayer_infinity_castle_v1', '1'),
('korean_2025_2026_seeded_v1', '1'),
('tv_shows_top10_seeded_v1', '1');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `contact_messages`
--

CREATE TABLE `contact_messages` (
  `message_id` int(11) NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` enum('pending','accepted','rejected') NOT NULL DEFAULT 'pending',
  `status_updated_at` timestamp NULL DEFAULT NULL,
  `user_seen` tinyint(1) NOT NULL DEFAULT 1,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `reply_message` text DEFAULT NULL,
  `replied_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `contact_messages`
--

INSERT INTO `contact_messages` (`message_id`, `user_id`, `name`, `email`, `message`, `status`, `status_updated_at`, `user_seen`, `is_read`, `reply_message`, `replied_at`, `created_at`) VALUES
(1, NULL, 'Minh Huỳnh', 'minhhtnm7@gmail.com', 'minh', 'pending', NULL, 1, 1, NULL, NULL, '2026-11-03 02:48:07'),
(2, NULL, 'Minh Huỳnh', 'minhhtnm7@gmail.com', 'hi', 'accepted', '2026-11-27 14:48:27', 1, 0, 'what u need\r\n·', '2026-11-18 20:01:45', '2026-11-08 10:22:06'),
(3, NULL, 'Minh Huỳnh', 'minhhtnm7@gmail.com', '5555', 'pending', NULL, 1, 0, NULL, NULL, '2026-11-10 02:37:57'),
(7, 3, 'nmjing_', 'minhhtnm7@gmail.com', 'i wanna add new film', 'accepted', '2026-11-27 14:48:10', 1, 0, 'ok wait', '2026-11-27 14:23:31', '2026-11-27 14:21:51'),
(9, 2, 'player', 'player@gamereview.local', 'Could you please add Dune: Part Two (2024) to the Sci-Fi catalogue? Thank you!', 'pending', NULL, 0, 1, 'Thank you for your suggestion! Dune: Part Two has been scheduled for our next catalogue update.', '2026-11-30 08:02:24', '2026-11-30 08:02:14');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cookie_consents`
--

CREATE TABLE `cookie_consents` (
  `consent_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `visitor_token` varchar(64) NOT NULL,
  `essential` tinyint(1) NOT NULL DEFAULT 1,
  `preferences` tinyint(1) NOT NULL DEFAULT 0,
  `analytics` tinyint(1) NOT NULL DEFAULT 0,
  `consent_version` varchar(16) NOT NULL DEFAULT '1.0',
  `ip_hash` char(64) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `cookie_consents`
--

INSERT INTO `cookie_consents` (`consent_id`, `user_id`, `visitor_token`, `essential`, `preferences`, `analytics`, `consent_version`, `ip_hash`, `created_at`, `updated_at`) VALUES
(1, NULL, '3f21b47d0889bcaef58eb60f41edb265', 1, 1, 0, '1.0', '52515773ab4b64da8ce3359fb2028d14e993c072b17ee05ba324a70bc265eced', '2026-11-27 10:07:30', '2026-11-27 10:07:30'),
(2, 3, 'dc546aa97bb513901e59a9843aba9c3f', 1, 1, 1, '1.0', '52515773ab4b64da8ce3359fb2028d14e993c072b17ee05ba324a70bc265eced', '2026-11-27 10:09:11', '2026-11-27 10:09:11'),
(3, NULL, '06cdf66534301d0182ba6fc641ad942e', 1, 0, 0, '1.0', '52515773ab4b64da8ce3359fb2028d14e993c072b17ee05ba324a70bc265eced', '2026-11-27 10:10:17', '2026-11-27 10:10:23'),
(5, NULL, 'ae9f308dba78610a0cd84a5c87d5a6f2', 1, 0, 0, '1.0', '52515773ab4b64da8ce3359fb2028d14e993c072b17ee05ba324a70bc265eced', '2026-11-27 12:35:53', '2026-11-27 12:35:59'),
(7, NULL, '5e8f99719fbb72008145dd27339ef823', 1, 1, 1, '1.0', '52515773ab4b64da8ce3359fb2028d14e993c072b17ee05ba324a70bc265eced', '2026-11-27 15:59:22', '2026-11-27 15:59:22'),
(8, NULL, '536e24e8af5900f9b9c127d3fce43fab', 1, 1, 1, '1.0', '52515773ab4b64da8ce3359fb2028d14e993c072b17ee05ba324a70bc265eced', '2026-11-27 16:18:04', '2026-11-27 16:18:04'),
(9, NULL, '394cf18c822a2bc971c255b014fb7771', 1, 1, 1, '1.0', '52515773ab4b64da8ce3359fb2028d14e993c072b17ee05ba324a70bc265eced', '2026-11-27 16:19:04', '2026-11-27 16:19:04'),
(10, NULL, '4872db7784144a5b52339f775310e8ec', 1, 1, 1, '1.0', '52515773ab4b64da8ce3359fb2028d14e993c072b17ee05ba324a70bc265eced', '2026-11-27 16:20:12', '2026-11-27 16:20:12'),
(11, NULL, 'd1c98b0deac95e7ff0c76d7ce784574b', 1, 1, 1, '1.0', '52515773ab4b64da8ce3359fb2028d14e993c072b17ee05ba324a70bc265eced', '2026-11-27 16:56:59', '2026-11-27 16:56:59'),
(12, NULL, '0ce8243c0e60de38d731ee4c4990acd2', 1, 1, 1, '1.0', '52515773ab4b64da8ce3359fb2028d14e993c072b17ee05ba324a70bc265eced', '2026-11-27 17:01:23', '2026-11-27 17:01:23'),
(13, NULL, '3f0e8b4960dcf07a9975b1b42c03b12f', 1, 1, 1, '1.0', '52515773ab4b64da8ce3359fb2028d14e993c072b17ee05ba324a70bc265eced', '2026-11-27 17:24:20', '2026-11-27 17:24:20'),
(14, NULL, '218afd050657b57aec3bb888e67348ae', 1, 1, 1, '1.0', '52515773ab4b64da8ce3359fb2028d14e993c072b17ee05ba324a70bc265eced', '2026-11-28 17:56:19', '2026-11-28 17:56:19'),
(15, NULL, '2e6de56e7c1b9cfc6276111e2bbd2632', 1, 1, 1, '1.0', '52515773ab4b64da8ce3359fb2028d14e993c072b17ee05ba324a70bc265eced', '2026-11-28 17:57:16', '2026-11-28 17:57:16'),
(16, NULL, '9fc02ac1908a5edb0b9bce75a05b8ebd', 1, 1, 1, '1.0', '52515773ab4b64da8ce3359fb2028d14e993c072b17ee05ba324a70bc265eced', '2026-11-28 18:09:23', '2026-11-28 18:09:23'),
(17, NULL, '788c49465ddb3d38f5c6c931e819cc3f', 1, 1, 1, '1.0', '52515773ab4b64da8ce3359fb2028d14e993c072b17ee05ba324a70bc265eced', '2026-11-28 18:11:44', '2026-11-28 18:11:44'),
(18, NULL, 'af6d862db7f25ba3017396f209263a86', 1, 1, 1, '1.0', '52515773ab4b64da8ce3359fb2028d14e993c072b17ee05ba324a70bc265eced', '2026-11-28 18:12:48', '2026-11-28 18:12:48'),
(19, NULL, 'e680f02193a3817f9777a2f18a9553ff', 1, 1, 1, '1.0', '52515773ab4b64da8ce3359fb2028d14e993c072b17ee05ba324a70bc265eced', '2026-11-28 18:13:46', '2026-11-28 18:13:46'),
(20, NULL, 'b29ca64874a5eeb52d7ee38e1df0de30', 1, 1, 1, '1.0', '52515773ab4b64da8ce3359fb2028d14e993c072b17ee05ba324a70bc265eced', '2026-11-30 02:24:36', '2026-11-30 02:24:36'),
(21, NULL, '5d100038c2b162e5fcb6cf1aff38a18c', 1, 1, 1, '1.0', '52515773ab4b64da8ce3359fb2028d14e993c072b17ee05ba324a70bc265eced', '2026-11-30 05:00:49', '2026-11-30 05:00:49'),
(22, NULL, 'ce8e150ea017b3c05fc5be5078ecd1ef', 1, 1, 1, '1.0', '52515773ab4b64da8ce3359fb2028d14e993c072b17ee05ba324a70bc265eced', '2026-11-30 05:11:18', '2026-11-30 05:11:18'),
(23, NULL, '7ebc078300a799dc6dec48c984c69de9', 1, 1, 1, '1.0', '52515773ab4b64da8ce3359fb2028d14e993c072b17ee05ba324a70bc265eced', '2026-11-30 05:19:51', '2026-11-30 05:19:51'),
(24, NULL, '934b69daf51dc7431f64f1f80a8ddf60', 1, 1, 1, '1.0', '52515773ab4b64da8ce3359fb2028d14e993c072b17ee05ba324a70bc265eced', '2026-11-30 07:59:36', '2026-11-30 07:59:36'),
(25, NULL, '931357eea5984f59cdb11e9bebdbe575', 1, 1, 1, '1.0', '52515773ab4b64da8ce3359fb2028d14e993c072b17ee05ba324a70bc265eced', '2026-11-30 08:02:04', '2026-11-30 08:02:04'),
(26, NULL, '62d3bba4600021887af3c70d150a2cce', 1, 1, 1, '1.0', '52515773ab4b64da8ce3359fb2028d14e993c072b17ee05ba324a70bc265eced', '2026-11-30 08:04:18', '2026-11-30 08:04:18'),
(27, NULL, 'bbae67cf62177579bd87582a3f5c6f6d', 1, 1, 1, '1.0', '52515773ab4b64da8ce3359fb2028d14e993c072b17ee05ba324a70bc265eced', '2026-11-30 08:05:46', '2026-11-30 08:05:46'),
(28, NULL, '5c595534d44df8ff7b393a8c911d5451', 1, 1, 1, '1.0', '52515773ab4b64da8ce3359fb2028d14e993c072b17ee05ba324a70bc265eced', '2026-11-30 08:16:24', '2026-11-30 08:16:24');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `genres`
--

CREATE TABLE `genres` (
  `genre_id` int(10) UNSIGNED NOT NULL,
  `genre_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `genres`
--

INSERT INTO `genres` (`genre_id`, `genre_name`) VALUES
(1, 'Action'),
(16, 'Adventure'),
(17, 'Animation'),
(2, 'Comedy'),
(9, 'Crime'),
(3, 'Drama'),
(5, 'Horror'),
(15, 'Romance'),
(4, 'Sci-Fi'),
(10, 'Thriller');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `movies`
--

CREATE TABLE `movies` (
  `movie_id` int(10) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `rating` decimal(3,1) DEFAULT NULL CHECK (`rating` >= 0 and `rating` <= 10),
  `image_path` varchar(255) DEFAULT NULL,
  `media_type` varchar(16) NOT NULL DEFAULT 'movie',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `movies`
--

INSERT INTO `movies` (`movie_id`, `title`, `description`, `rating`, `image_path`, `media_type`, `created_at`) VALUES
(1, 'Inception', 'A thief who steals corporate secrets through the use of dream-sharing technology.', 8.8, 'movie_6ae94cfa760b6.jpg', 'movie', '2026-10-28 13:08:13'),
(2, 'The Dark Knight', 'When the menace known as the Joker wreaks havoc on Gotham.', 9.0, 'movie_6ae94cbc089b3.jpg', 'movie', '2026-10-28 13:08:13'),
(3, 'Interstellar', 'A team of explorers travel through a wormhole in space in an attempt to ensure humanity survival.', 8.6, 'movie_6ae9641ad71fa.jpg', 'movie', '2026-10-28 13:08:13'),
(4, 'The Godfather', 'The aging patriarch of an organized crime dynasty transfers control of his clandestine empire to his reluctant son.', 9.2, 'movie_6ae94aa792cca.jpg', 'movie', '2026-10-28 13:08:13'),
(5, 'Parasite', 'Greed and class discrimination threaten the newly formed symbiotic relationship between the wealthy Park family and the destitute Kim clan.', 8.5, 'movie_6ae94ccb6fe7d.jpg', 'movie', '2026-10-28 13:08:13'),
(8, 'Pulp Fiction', 'Five interwoven tales of violence and redemption unfold in Los Angeles: a burger-loving hitman, a boxer, a mob boss\'s wife, and a pair of small-time crooks.', 9.6, 'pulp_fiction.jpg', 'movie', '2026-11-03 02:52:01'),
(9, 'The Matrix', 'A computer hacker learns from mysterious rebels about the true nature of his reality and his power to free his mind.', 9.4, 'the_matrix.jpg', 'movie', '2026-11-03 02:52:01'),
(10, 'Forrest Gump', 'The presidencies of Kennedy and Johnson, the Vietnam War, and the Apollo missions — Forrest Gump weaves together the defining moments of the 20th century through the eyes of a kind man with a simple heart.', 9.2, 'forrest_gump.jpg', 'movie', '2026-11-03 02:52:01'),
(11, 'The Silence of the Lambs', 'A young FBI cadet must receive the help of an incarcerated and manipulative cannibal killer to catch another serial killer who skins his victims.', 9.6, 'movie_6ae963ef95e96.jpg', 'movie', '2026-11-03 02:52:01'),
(12, 'Titanic', 'A seventeen-year-old aristocrat falls in love with a kind but poor artist aboard the luxurious, ill-fated R.M.S. Titanic.', 9.0, 'movie_6ae961d012b80.jpg', 'movie', '2026-11-03 02:52:01'),
(13, 'Jurassic Park', 'A pragmatic paleontologist touring an almost complete theme park on an island must protect a couple of kids when the power fails and the dinosaurs run loose.', 9.4, 'movie_6ae9620557343.jpg', 'movie', '2026-11-03 02:52:01'),
(14, 'The Lion King', 'Lion prince Simba flees his kingdom after the tragedy of his father\'s death, only to learn the true meaning of responsibility, bravery and belonging.', 9.4, 'movie_6ae9607eb8bc8.jpg', 'movie', '2026-11-03 02:52:01'),
(15, 'Train to Busan', 'A workaholic and his wife struggle to protect their daughter when a mysterious zombie outbreak spreads through South Korea, turning a high-speed train into a death trap.', 8.6, 'train_to_busan.jpg', 'movie', '2026-11-03 02:52:01'),
(16, 'Death Note', 'A brilliant high school student discovers a supernatural notebook that grants the power to kill any person by writing their name in it, and sets a dangerous game with the world\'s greatest detective.', 8.8, 'death_note.jpg', 'tv', '2026-11-03 02:52:01'),
(17, 'The King\'s Warden', 'In Joseon-era Yeongwol, village headman Eom Heung-do reluctantly guards the deposed young King Danjong during his mountain exile. What begins as a guarded duty evolves into an unforgettable bond of compassion, quiet defiance, and devotion against royal intrigue.', 9.6, 'kr_kings_warden.png', 'movie', '2026-11-13 18:28:23'),
(18, 'HUMINT', 'In the frozen port city of Vladivostok, operatives from South and North Korean intelligence cross paths while investigating a brutal cross-border human-trafficking ring, forcing uneasy alliances amid subzero gunfights and double crosses.', 9.0, 'kr_humint.png', 'movie', '2026-11-13 18:28:23'),
(19, 'Project Y', 'Desperate to escape the neon underworld of Gangnam, lifelong friends Mi-seon and Do-kyung plot to steal hidden gold bullion and dirty cash from a ruthless syndicate boss, triggering an explosive nocturnal chase across Seoul.', 8.8, 'kr_project_y.jpg', 'movie', '2026-11-13 18:28:23'),
(20, 'Pavane', 'Working in the basement stockroom of a Seoul department store, guarded Mi-jung, witty Yo-han, and quiet part-timer Kyung-rok gradually dismantle each other\'s loneliness in this tender romance adapted from Park Min-gyu\'s beloved novel.', 8.6, 'kr_pavane.png', 'movie', '2026-11-13 18:28:23'),
(21, 'Hope', 'When an inexplicable entity is discovered on the outskirts of isolated Hopo Port near the DMZ, local constable Bum-seok and suspicious villagers confront paranoia, fear, and first-contact chaos in Na Hong-jin\'s visionary sci-fi thriller.', 9.2, 'kr_hope.png', 'movie', '2026-11-13 18:28:23'),
(22, 'Colony', 'After an unidentified pathogen turns an entire biotechnology complex into a sealed lethal labyrinth, biotechnologist Se-jung, squad commander Choi, and security lead Seok-tae fight through shifting mutated threats to survive until dawn.', 8.8, 'kr_colony.png', 'movie', '2026-11-13 18:28:23'),
(23, 'Salmokji: Whispering Water', 'Sent to reshoot corrupted road-view footage around the remote Salmokji Reservoir, director Su-in and her small film crew uncover drowned secrets and a creeping waterborne curse that refuses to let any witness leave.', 8.0, 'kr_salmokji.jpg', 'movie', '2026-11-13 18:28:23'),
(24, 'No Other Choice', 'Abruptly fired after 25 years of loyal service at a paper mill, desperate family man Man-soo conceives an absurd yet chilling scheme to eliminate his job rivals one by one in Park Chan-wook\'s razor-sharp black comedy thriller.', 9.4, 'kr_no_other_choice.jpg', 'movie', '2026-11-13 18:28:23'),
(25, 'Yadang: The Snitch', 'Operating in the shadows between drug cartels and law enforcement, street informant Lee Kang-soo strikes a volatile partnership with ambitious prosecutor Gu Gwan-hee—until a high-profile scandal puts a target on every player\'s back.', 8.6, 'kr_yadang.jpg', 'movie', '2026-11-13 18:28:23'),
(26, 'My Daughter Is a Zombie', 'When his beloved teenage daughter Su-a becomes the last surviving zombie after a nationwide outbreak, doting animal trainer Jung-hwan flees to a coastal village to secretly train her table manners and keep his family intact.', 9.0, 'kr_zombie_daughter.jpg', 'movie', '2026-11-13 18:28:23'),
(27, 'Dark Nuns', 'Determined to save young Hee-joon from a vicious demonic possession that defies psychiatric care, fiercely pragmatic Sister Junia joins forces with conflicted Sister Michaela in an illicit exorcism set in the universe of The Priests.', 8.0, 'kr_dark_nuns.png', 'movie', '2026-11-13 18:28:23'),
(28, 'Hitman 2', 'Former black-ops assassin turned struggling webtoon creator Jun finally scores a viral Season 2 hit, only for a mysterious syndicate to reenact his fictional attacks in real life and frame him as the mastermind.', 7.6, 'kr_hitman_2.jpg', 'movie', '2026-11-13 18:28:23'),
(29, 'Omniscient Reader: The Prophecy', 'On the day the web novel Kim Dok-ja faithfully read for ten years suddenly becomes apocalyptic reality across Seoul\'s subways, the sole reader must team up with stoic protagonist Yoo Joong-hyuk to survive escalating lethal scenarios.', 8.8, 'kr_omniscient_reader.jpg', 'movie', '2026-11-13 18:28:23'),
(30, 'Holy Night: Demon Hunters', 'When a sinister occult sect plunges Seoul into demonic terror, bare-knuckle brawler Ba-woo, exorcist Sharon, and tech specialist Kim Gun run an underground fix-it agency hunting down possessed criminals in the shadows.', 7.6, 'kr_holy_night.jpg', 'movie', '2026-11-13 18:28:23'),
(31, 'Wall to Wall', 'Buried under mortgage debt after buying a coveted 84-square-meter apartment in Seoul, exhausted office worker Woo-sung becomes besieged by relentless inter-floor knocking and hostile neighbors pointing the finger right back at him.', 7.6, 'kr_wall_to_wall.jpg', 'movie', '2026-11-13 18:28:23'),
(32, 'The Great Flood', 'On the final day before catastrophic climate deluge submerges the city, AI researcher An-na fights to protect her young son inside a flooding apartment tower while covert extraction agent Hee-jo races against rising water to reach her.', 7.6, 'kr_great_flood.jpg', 'movie', '2026-11-13 18:28:23'),
(33, 'Lost in Starlight', 'In retro-futuristic 2050 Seoul, aspiring Mars expedition scientist Nan-young and vintage audio restorer Jay spark a luminous romance just before her cosmic launch forces their love across 225 million kilometers of space.', 9.6, 'kr_lost_in_starlight.jpg', 'movie', '2026-11-13 18:28:23'),
(34, 'Mantis', 'Set in the stylish underworld of Kill Boksoon, prodigy killer Han-ul—known as Mantis—returns from leave to find MK Ent.\'s chairman dead, sparking a razor-edged rivalry with estranged fellow trainee Jae-yi and legendary mentor Dok-go.', 8.4, 'kr_mantis.png', 'movie', '2026-11-13 18:28:23'),
(35, 'Secret: Untold Melody', 'Returning to Korea as a haunted piano prodigy, Yu-jun follows an enchanting melody inside an old campus practice room and meets enigmatic student Jung-ah, unaware of the bittersweet temporal secret uniting their music.', 8.6, 'kr_secret_untold_melody.png', 'movie', '2026-11-13 18:28:23'),
(36, 'The Match', 'Inspired by the legendary real-life rivalry in Korean baduk, world champion Cho Hun-hyun mentors gifted youth Lee Chang-ho inside his own home—only to face the agonizing pride and heartbreak of battling his pupil for the crown.', 9.2, 'kr_the_match.jpg', 'movie', '2026-11-13 18:28:23'),
(37, 'Breaking Bad', 'After a terminal lung cancer diagnosis, high school chemistry teacher Walter White teams up with former student Jesse Pinkman in Albuquerque to secure his family\'s future—slowly losing his soul across five razor-sharp seasons.', 9.8, 'tv_breaking_bad.jpg', 'tv', '2026-11-13 19:15:11'),
(38, 'Attack on Titan', 'When colossal Titans shatter Shiganshina District, young Eren Yeager enlists in the Scout Regiment—uncovering political conspiracies, ancestral trauma, and devastating moral warfare across an epic four-season anime milestone.', 9.6, 'tv_attack_on_titan.jpg', 'tv', '2026-11-13 19:15:11'),
(39, 'Better Call Saul', 'Tracking scrappy public defender Jimmy McGill\'s six-season transformation into flamboyant cartel lawyer Saul Goodman alongside legal strategist Kim Wexler and enforcer Mike Ehrmantraut.', 9.6, 'tv_better_call_saul.jpg', 'tv', '2026-11-13 19:15:11'),
(40, 'Arcane', 'Set across gilded innovation hub Piltover and suffocating undercity Zaun, sisters Vi and Jinx are torn apart by volatile arcane science, political betrayal, and breathtaking painterly animation.', 9.6, 'tv_arcane.jpg', 'tv', '2026-11-13 19:15:11'),
(41, 'Squid Game', 'Deeply indebted citizens accept a mysterious invitation to compete in lethal twists on Korean childhood games for a 45.6 billion won prize—while Seong Gi-hun fights to dismantle the system from within.', 9.4, 'tv_squid_game.jpg', 'tv', '2026-11-13 19:15:11'),
(42, 'Weak Hero: Class 1', 'Quiet top student Yeon Si-eun uses razor-sharp observation, everyday objects, and loyalty to two unlikely friends to confront escalating high-school violence head-on.', 9.2, 'tv_weak_hero.jpg', 'tv', '2026-11-13 19:15:11'),
(43, 'Moving', 'High schoolers hiding inherited superhuman abilities cross paths with retired Black Ops parents when ruthless foreign assassins resurface across modern Seoul.', 9.2, 'tv_moving.jpg', 'tv', '2026-11-13 19:15:11'),
(44, 'The Glory', 'Surviving horrific teenage bullying, Moon Dong-eun dedicates nearly twenty years to orchestrating meticulous psychological retribution against her tormentors and those who enabled them.', 9.0, 'tv_the_glory.jpg', 'tv', '2026-11-13 19:15:11'),
(45, 'Dark', 'When two children vanish in small German town Winden, four estranged families uncover a labyrinth of time cycles, nuclear secrets, and generational paradoxes spanning 1921 to 2053.', 9.0, 'tv_dark.jpg', 'tv', '2026-11-13 19:15:11'),
(46, 'Stranger Things', 'Following the disappearance of young Will Byers, a tight-knit band of Hawkins kids teams up with telekinetic escapee Eleven against government labs and Lovecraftian terrors.', 8.8, 'tv_stranger_things.jpg', 'tv', '2026-11-13 19:15:11'),
(47, 'The Last of Us', 'Hardened smuggler Joel escorts resilient teenager Ellie across quarantined wastelands—forging a fiercely tender paternal bond amid infected horrors and desperate survivors.', 8.8, 'tv_the_last_of_us.jpg', 'tv', '2026-11-13 19:15:11'),
(48, 'Crash Landing on You', 'South Korean fashion mogul Yoon Se-ri crash-lands inside North Korea straight into Captain Ri Jeong-hyeok\'s patrol—igniting an unforgettable forbidden romance full of humor and heartache.', 8.4, 'tv_crash_landing_on_you.jpg', 'tv', '2026-11-13 19:15:11'),
(49, 'Game of Thrones', 'Spanning treacherous courts of King\'s Landing, icy nights atop the Wall, and dragons soaring across Essos, George R.R. Martin\'s saga reshaped television scale forever.', 8.4, 'tv_game_of_thrones.jpg', 'tv', '2026-11-13 19:15:11'),
(50, 'All of Us Are Dead', 'When a failed science experiment turns Hyosan High into ground zero of a fast-spreading zombie virus, unarmed students fight with classroom desks and fierce loyalty to survive until rescue.', 8.0, 'tv_all_of_us_are_dead.jpg', 'tv', '2026-11-13 19:15:11'),
(54, 'Demon Slayer: Infinity Castle', 'Tanjiro and the Demon Slayer Corps plunge into Muzan Kibutsuji\'s terrifying Infinity Castle for the definitive, world-shaking final war against the Upper Rank demons.', 9.8, 'demon_slayer_infinity_castle.jpg', 'movie', '2026-11-23 05:44:36'),
(60, 'demo', 'update', NULL, '', 'movie', '2026-11-30 07:23:13');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `movie_favorites`
--

CREATE TABLE `movie_favorites` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `movie_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `movie_favorites`
--

INSERT INTO `movie_favorites` (`user_id`, `movie_id`, `created_at`) VALUES
(2, 1, '2026-11-30 07:59:40'),
(2, 2, '2026-11-30 08:02:08'),
(3, 17, '2026-11-30 07:07:05'),
(3, 21, '2026-11-30 02:29:56'),
(4, 2, '2026-11-12 15:01:21');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `movie_genres`
--

CREATE TABLE `movie_genres` (
  `movie_id` int(10) UNSIGNED NOT NULL,
  `genre_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `movie_genres`
--

INSERT INTO `movie_genres` (`movie_id`, `genre_id`, `created_at`) VALUES
(1, 4, '2026-11-18 15:19:57'),
(2, 1, '2026-11-18 15:19:57'),
(3, 4, '2026-11-18 15:19:57'),
(4, 3, '2026-11-18 15:19:57'),
(5, 3, '2026-11-18 15:19:57'),
(8, 9, '2026-11-18 15:19:57'),
(9, 4, '2026-11-18 15:19:57'),
(10, 3, '2026-11-18 15:19:57'),
(11, 10, '2026-11-18 15:19:57'),
(12, 15, '2026-11-18 15:19:57'),
(13, 16, '2026-11-18 15:19:57'),
(14, 17, '2026-11-18 15:19:57'),
(15, 5, '2026-11-18 15:19:57'),
(16, 10, '2026-11-18 15:19:57'),
(17, 3, '2026-11-18 15:19:57'),
(18, 1, '2026-11-18 15:19:57'),
(19, 9, '2026-11-18 15:19:57'),
(20, 15, '2026-11-18 15:19:57'),
(21, 4, '2026-11-18 15:19:57'),
(22, 5, '2026-11-18 15:19:57'),
(23, 5, '2026-11-18 15:19:57'),
(24, 10, '2026-11-18 15:19:57'),
(25, 9, '2026-11-18 15:19:57'),
(26, 2, '2026-11-18 15:19:57'),
(27, 5, '2026-11-18 15:19:57'),
(28, 2, '2026-11-18 15:19:57'),
(29, 16, '2026-11-18 15:19:57'),
(30, 1, '2026-11-18 15:19:57'),
(31, 10, '2026-11-18 15:19:57'),
(32, 4, '2026-11-18 15:19:57'),
(33, 17, '2026-11-18 15:19:57'),
(34, 1, '2026-11-18 15:19:57'),
(35, 15, '2026-11-18 15:19:57'),
(36, 3, '2026-11-18 15:19:57'),
(37, 9, '2026-11-18 15:19:57'),
(38, 1, '2026-11-18 15:19:57'),
(39, 9, '2026-11-18 15:19:57'),
(40, 17, '2026-11-18 15:19:57'),
(41, 10, '2026-11-18 15:19:57'),
(42, 1, '2026-11-18 15:19:57'),
(43, 1, '2026-11-18 15:19:57'),
(44, 3, '2026-11-18 15:19:57'),
(45, 4, '2026-11-18 15:19:57'),
(46, 4, '2026-11-18 15:19:57'),
(47, 3, '2026-11-18 15:19:57'),
(48, 15, '2026-11-18 15:19:57'),
(49, 16, '2026-11-18 15:19:57'),
(50, 5, '2026-11-18 15:19:57'),
(54, 1, '2026-11-23 05:44:36'),
(54, 16, '2026-11-23 05:44:36'),
(54, 17, '2026-11-23 05:44:36'),
(60, 4, '2026-11-30 07:28:22'),
(60, 5, '2026-11-30 07:28:22'),
(60, 17, '2026-11-30 07:28:22');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `movie_watchlist`
--

CREATE TABLE `movie_watchlist` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `movie_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `movie_watchlist`
--

INSERT INTO `movie_watchlist` (`user_id`, `movie_id`, `created_at`) VALUES
(2, 1, '2026-11-30 07:59:41'),
(2, 2, '2026-11-30 08:02:09'),
(3, 15, '2026-11-09 17:28:27');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `review_comments`
--

CREATE TABLE `review_comments` (
  `comment_id` int(10) UNSIGNED NOT NULL,
  `review_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) NOT NULL DEFAULT 'Approved',
  `moderation_reason` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `review_comments`
--

INSERT INTO `review_comments` (`comment_id`, `review_id`, `user_id`, `content`, `created_at`, `status`, `moderation_reason`) VALUES
(1, 62, 1, 'hi', '2026-11-13 18:32:33', 'Approved', NULL),
(2, 62, 1, 'hi', '2026-11-13 18:32:41', 'Approved', NULL),
(18, 41, 2, 'Great breakdown of the pacing and cinematography — completely agree with this rating!', '2026-11-30 08:05:51', 'Approved', 'Constructive and civil film commentary.');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `review_likes`
--

CREATE TABLE `review_likes` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `review_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `review_likes`
--

INSERT INTO `review_likes` (`user_id`, `review_id`, `created_at`) VALUES
(2, 41, '2026-11-30 08:04:22'),
(3, 9, '2026-11-18 20:05:32'),
(3, 14, '2026-11-27 13:57:52'),
(3, 15, '2026-11-13 19:32:21'),
(3, 122, '2026-11-27 08:40:37'),
(3, 144, '2026-11-27 08:30:17');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `submitted_reviews`
--

CREATE TABLE `submitted_reviews` (
  `review_id` int(10) UNSIGNED NOT NULL,
  `movie_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `title` varchar(120) NOT NULL,
  `content` text NOT NULL,
  `rating` tinyint(3) UNSIGNED NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'Pending',
  `spoiler` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `moderation_reason` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `submitted_reviews`
--

INSERT INTO `submitted_reviews` (`review_id`, `movie_id`, `user_id`, `title`, `content`, `rating`, `status`, `spoiler`, `created_at`, `updated_at`, `moderation_reason`) VALUES
(9, 17, 8, 'Yoo Hae-jin and Park Ji-hoon anchor an unforgettable tragedy', 'Jang Hang-jun balances rustic warmth with creeping political dread. Watching the exiled teen monarch gain brief solace under his warden makes the final act shatteringly moving.', 5, 'Accepted', 0, '2026-02-18 12:20:00', '2026-11-18 15:19:58', NULL),
(10, 17, 6, 'A historic box-office triumph that earns every single tear', 'Lush mountain cinematography around Yeongwol and a restrained score elevate what could have been textbook historical melodrama into timeless Korean cinema.', 5, 'Accepted', 0, '2026-02-22 07:10:00', '2026-11-18 15:19:58', NULL),
(11, 17, 7, 'Park Ji-hoon delivers a career-defining royal performance', 'His quiet dignity opposite Yoo Hae-jin\'s gruff humanity carries every frame. Even knowing the Joseon history beforehand does not dull the emotional punch.', 5, 'Accepted', 0, '2026-03-01 13:05:00', '2026-11-18 15:19:58', NULL),
(12, 17, 9, 'Masterclass in pacing and moral loyalty', 'Jeon Mi-do and Yoo Ji-tae bring tremendous gravity in limited screen time. The winter lighting inside the exile cottage looks hand-painted.', 5, 'Accepted', 0, '2026-03-08 04:45:00', '2026-11-18 15:19:58', NULL),
(13, 17, 10, 'Slow opening half blooms into heartbreaking grandeur', 'Takes a little time establishing village customs, yet once court envoys arrive in Act Three you cannot look away.', 4, 'Accepted', 0, '2026-03-14 14:30:00', '2026-11-18 15:19:58', NULL),
(14, 17, 2, 'Best Korean period drama of 2026 by far', 'Walked into the theater expecting quiet dialogue and walked out completely stunned by the emotional finale.', 5, 'Accepted', 0, '2026-03-25 09:40:00', '2026-11-18 15:19:58', NULL),
(15, 17, 3, 'Pending check: breathtaking final winter sequence', 'The snowy river crossing scene is one of the finest moments in recent Korean cinema—just awaiting moderation to appear publicly.', 5, 'Pending', 1, '2026-04-02 02:15:00', '2026-11-18 15:19:58', NULL),
(16, 18, 7, 'Ryoo Seung-wan strikes espionage gold in icy Vladivostok', 'Sharp tactical choreography meets crisp cold-war atmosphere. Zo In-sung\'s alleyway hand-to-hand brawl rivals The Berlin File at its peak.', 5, 'Accepted', 0, '2026-02-14 13:00:00', '2026-11-18 15:19:58', NULL),
(17, 18, 8, 'Gritty spy craft without superhero gimmicks', 'Park Jeong-min brings coiled menace while Shin Se-kyung anchors the story\'s moral core inside hostile territory.', 5, 'Accepted', 0, '2026-02-19 11:30:00', '2026-11-18 15:19:58', NULL),
(18, 18, 6, 'Sound design in the harbor shootout shakes your seat', 'Every gunshot echoes off frozen steel hulls with tactile weight. Tight 120-minute espionage thriller that never loses momentum.', 5, 'Accepted', 0, '2026-02-26 14:15:00', '2026-11-18 15:19:58', NULL),
(19, 18, 9, 'Muscular action set pieces elevate a lean plot', 'Familiar double-agent tropes are forgiven thanks to crisp staging, frosty Baltic/Vladivostok textures, and strong cast chemistry.', 4, 'Accepted', 0, '2026-03-04 08:20:00', '2026-11-18 15:19:58', NULL),
(20, 18, 10, 'Tense border intrigue from start to finish', 'Keeps shifting loyalties grounded in human stakes rather than convoluted twists.', 4, 'Accepted', 0, '2026-03-11 12:50:00', '2026-11-18 15:19:58', NULL),
(21, 18, 2, 'Pure theatrical adrenaline', 'Needed slightly more breathing room for Park Hae-joon\'s character, yet as a winter action blockbuster it thoroughly delivers.', 4, 'Accepted', 0, '2026-03-19 15:00:00', '2026-11-18 15:19:58', NULL),
(22, 18, 6, 'Pending review: dockside extraction twist', 'Worth noting how well the third-act betrayal mirrors Act One\'s interrogation room framing.', 4, 'Pending', 1, '2026-04-03 03:12:00', '2026-11-18 15:19:58', NULL),
(23, 19, 6, 'Han So-hee and Jeon Jong-seo own Seoul after midnight', 'Electric chemistry drives this sleek neo-noir crime thriller. Both leads command every neon-drenched club and rain-slick backstreet.', 5, 'Accepted', 0, '2026-01-24 15:10:00', '2026-11-18 15:19:58', NULL),
(24, 19, 8, 'Pulpy, reckless, and impossibly stylish crime storytelling', 'Lee Hwan channels raw street urgency alongside sleek cinematography and a propulsive hip-hop score by Gray.', 5, 'Accepted', 0, '2026-01-29 12:45:00', '2026-11-18 15:19:58', NULL),
(25, 19, 7, 'Ferocious buddy noir with bite', 'When the gold bullion heist spins sideways, the tension escalates relentlessly without relying on cheap coincidence.', 4, 'Accepted', 0, '2026-02-05 13:30:00', '2026-11-18 15:19:58', NULL),
(26, 19, 9, 'Wild nocturnal energy and sharp dialogue', 'Some supporting thugs feel cartoonish, yet the fierce bond between Mi-seon and Do-kyung keeps you completely hooked.', 4, 'Accepted', 0, '2026-02-12 10:15:00', '2026-11-18 15:19:58', NULL),
(27, 19, 10, 'Adrenaline-soaked Gangnam underworld tale', 'Unapologetic, gritty, and anchored by two fearless star turns.', 4, 'Accepted', 0, '2026-02-21 14:05:00', '2026-11-18 15:19:58', NULL),
(28, 20, 10, 'A tender hymn for anyone who ever felt invisible', 'Lee Jong-pil handles Park Min-gyu\'s bittersweet novel with delicate warmth. Go Ah-sung, Byun Yo-han, and Moon Sang-min harmonize effortlessly.', 5, 'Accepted', 0, '2026-02-23 13:15:00', '2026-11-18 15:19:58', NULL),
(29, 20, 6, 'Warm 1990s-tinged melancholy inside modern Seoul', 'Byun Yo-han steals laughs before breaking your heart, and the basement parking-lot scenes glow with quiet intimacy.', 4, 'Accepted', 0, '2026-02-28 11:40:00', '2026-11-18 15:19:58', NULL),
(30, 20, 8, 'Gentle romance that prefers honesty over glossy clichés', 'Moon Sang-min shows remarkable vulnerability alongside seasoned co-stars Go Ah-sung and Byun Yo-han.', 4, 'Accepted', 0, '2026-03-06 07:55:00', '2026-11-18 15:19:58', NULL),
(31, 20, 2, 'Bittersweet comfort watch worth savoring slowly', 'Its Ravel-inspired score lingers long after the credits roll.', 4, 'Accepted', 0, '2026-03-12 15:20:00', '2026-11-18 15:19:58', NULL),
(32, 21, 8, 'Na Hong-jin returns with staggering sci-fi paranoia', 'Worth every year of the decade-long wait since The Wailing. Hong Kyung-pyo\'s coastal fog cinematography creates suffocating dread.', 5, 'Accepted', 0, '2026-07-18 14:00:00', '2026-11-18 15:19:58', NULL),
(33, 21, 7, 'Slow-burn cosmic mystery collides with small-town hysteria', 'Hwang Jung-min and Zo In-sung anchor the escalating chaos while HoYeon Jung shines as the steadfast local officer.', 5, 'Accepted', 0, '2026-07-22 12:30:00', '2026-11-18 15:19:58', NULL),
(34, 21, 9, 'Unpredictable, ambitious, and viscerally unsettling', 'Refuses spoon-fed sci-fi exposition—every rumor spreading through Hopo Port feels dangerously plausible.', 5, 'Accepted', 0, '2026-07-29 13:45:00', '2026-11-18 15:19:58', NULL),
(35, 21, 6, 'Atmospheric masterpiece with a daringly cryptic finale', 'A towering audio-visual achievement that demands a big screen and full surround sound.', 4, 'Accepted', 0, '2026-08-04 09:10:00', '2026-11-18 15:19:58', NULL),
(36, 21, 10, 'Haunting first-contact thriller rooted in Korean village realism', 'Leaves questions echoing in your head for days afterward.', 4, 'Accepted', 0, '2026-08-10 14:25:00', '2026-11-18 15:19:58', NULL),
(37, 22, 7, 'Yeon Sang-ho rediscovers Train to Busan intensity', 'Jun Ji-hyun returns to theatrical action in towering form. The quarantined lab set pieces crackle with relentless urgency.', 5, 'Accepted', 0, '2026-05-24 13:15:00', '2026-11-18 15:19:58', NULL),
(38, 22, 9, 'Koo Kyo-hwan and Ji Chang-wook bring wild momentum', 'Clever creature evolution keeps every corridor encounter fresh rather than repetitive zombie waves.', 5, 'Accepted', 0, '2026-05-29 12:00:00', '2026-11-18 15:19:58', NULL),
(39, 22, 8, 'Tightly engineered survival horror inside concrete chaos', 'Sleek creature VFX and sharp editing elevate Yeon Sang-ho\'s return to big-screen outbreak cinema.', 4, 'Accepted', 0, '2026-06-03 10:40:00', '2026-11-18 15:19:58', NULL),
(40, 22, 6, 'Jun Ji-hyun commands every frame with icy composure', 'A couple of supporting lab tech subplots rush past, yet the containment breach sequences are pure adrenaline.', 4, 'Accepted', 0, '2026-06-09 14:30:00', '2026-11-18 15:19:58', NULL),
(41, 22, 2, 'Edge-of-seat biohazard mayhem done right', 'Loved the escalation in the final underground reactor chase.', 4, 'Accepted', 0, '2026-06-15 08:50:00', '2026-11-18 15:19:58', NULL),
(42, 22, 10, 'Pending review: secret lab basement reveal', 'Incredible twist around patient zero inside Wing B!', 5, 'Pending', 1, '2026-06-20 04:00:00', '2026-11-18 15:19:58', NULL),
(43, 23, 6, 'Kim Hye-yoon proves she is a scream-queen force in horror', 'The creeping dread around flooded road-view photos gives you chills long before any apparition even moves.', 5, 'Accepted', 0, '2026-04-11 15:00:00', '2026-11-18 15:19:58', NULL),
(44, 23, 7, 'Claustrophobic aquatic folklore with nasty acoustic scares', 'Using real Korean street-view photography aesthetics makes the haunted reservoir feel uncomfortably real.', 4, 'Accepted', 0, '2026-04-16 13:30:00', '2026-11-18 15:19:58', NULL),
(45, 23, 9, 'Moody nocturnal mystery anchored by strong cast tension', 'Kim Hye-yoon and Lee Jong-won sell every shiver in the fog.', 4, 'Accepted', 0, '2026-04-21 12:15:00', '2026-11-18 15:19:58', NULL),
(46, 23, 10, 'Creepy urban-legend Premise executed with restraint', 'Prioritizes eerie atmosphere and water ripples over noisy jump cuts.', 4, 'Accepted', 0, '2026-04-27 14:40:00', '2026-11-18 15:19:58', NULL),
(47, 23, 8, 'Spooky first two acts before a rushed lore dump', 'Still delivers several nerve-wracking lakeside sequences ideal for midnight horror crowds.', 3, 'Accepted', 0, '2026-05-02 11:10:00', '2026-11-18 15:19:58', NULL),
(48, 24, 8, 'Park Chan-wook turns corporate layoffs into operatic mayhem', 'Scathing, wickedly funny, and impossibly crafted. Lee Byung-hun\'s descent from polite family man to frantic schemer is staggering.', 5, 'Accepted', 0, '2025-09-27 13:10:00', '2026-11-18 15:19:58', NULL),
(49, 24, 6, 'Lee Byung-hun and Son Ye-jin spark razor-sharp dark comedy', 'Every domestic dinner conversation crackles with concealed panic. Easily one of 2025\'s absolute finest films globally.', 5, 'Accepted', 0, '2025-10-03 12:45:00', '2026-11-18 15:19:58', NULL),
(50, 24, 7, 'Devious plotting wrapped in dazzling camera transitions', 'Classic Park Chan-wook precision—every paper-mill metaphor lands cleanly without sacrificing suspense.', 5, 'Accepted', 0, '2025-10-11 14:20:00', '2026-11-18 15:19:58', NULL),
(51, 24, 9, 'Pitch-black capitalism satire at its sharpest', 'You catch yourself laughing at grotesque absurdity right before gasping at how dark Man-soo actually goes.', 5, 'Accepted', 0, '2025-10-19 09:00:00', '2026-11-18 15:19:58', NULL),
(52, 24, 10, 'Savvy ensemble anchored by Park Hee-soon and Yeom Hye-ran', 'Even brief rivals feel fully lived-in, making the ethical spiral sting even harder.', 4, 'Accepted', 0, '2025-11-02 11:30:00', '2026-11-18 15:19:58', NULL),
(53, 24, 2, 'Brilliant craft from first cut to closing irony', 'Needs dark-humor tolerance, yet its editing and Lee Byung-hun\'s facial control are untouchable.', 4, 'Accepted', 0, '2025-11-18 15:15:00', '2026-11-18 15:19:58', NULL),
(54, 25, 7, 'Kang Ha-neul and Yoo Hae-jin dance circles in slick crime noir', 'Explores a fascinating real corner of Korea\'s narcotics underworld with relentless twists and muscular prosecution drama.', 5, 'Accepted', 0, '2025-04-20 13:00:00', '2026-11-18 15:19:58', NULL),
(55, 25, 8, 'Smart, gritty Korean crime entertainment', 'Zero fat on the pacing—watching informant and prosecutor weaponize each other makes every interrogation electric.', 5, 'Accepted', 0, '2025-04-25 11:50:00', '2026-11-18 15:19:58', NULL),
(56, 25, 9, 'No wonder it dominated the 2025 spring box office', 'Yoo Hae-jin\'s icy swagger as Prosecutor Gu elevates every boardroom standoff.', 4, 'Accepted', 0, '2025-05-03 12:20:00', '2026-11-18 15:19:58', NULL),
(57, 25, 6, 'Sharp double-crosses and charismatic leads', 'Hits classic Insider Men crime thrills while keeping Kang Ha-neul\'s street-smart broker sympathetic.', 4, 'Accepted', 0, '2025-05-12 14:10:00', '2026-11-18 15:19:58', NULL),
(58, 25, 10, 'Propulsive R-rated thriller with great sting setups', 'The third-act courtroom trap pays off every earlier clue.', 4, 'Accepted', 0, '2025-05-24 07:40:00', '2026-11-18 15:19:58', NULL),
(59, 25, 2, 'Slick criminal chess match from start to finish', 'Brisk, punchy, and delightfully cynical.', 4, 'Accepted', 0, '2025-06-02 13:05:00', '2026-11-18 15:19:58', NULL),
(60, 26, 6, 'Ridiculously heartwarming zombie comedy with real soul', 'Only Jo Jung-suk could make zombie obedience training simultaneously hilarious and deeply touching. An absolute crowd-pleaser.', 5, 'Accepted', 0, '2025-08-03 10:30:00', '2026-11-18 15:19:58', NULL),
(61, 26, 10, 'Huge laughs and unexpected tears in the third act', 'Lee Jung-eun as Grandma Bam-sun steals every kitchen gag, yet the father-daughter heart shines brightest.', 5, 'Accepted', 0, '2025-08-09 13:00:00', '2026-11-18 15:19:58', NULL),
(62, 26, 9, 'Faithful, vibrant webtoon adaptation full of charm', 'Bright summer comedy energy that broke box-office records for good reason.', 4, 'Accepted', 0, '2025-08-18 12:15:00', '2026-11-18 15:19:58', NULL),
(63, 26, 2, 'Warm family comedy hidden inside a zombie outbreak', 'Watched with friends and laughed nonstop before getting genuinely misty-eyed at the end.', 4, 'Accepted', 0, '2025-08-29 14:45:00', '2026-11-18 15:19:58', NULL),
(64, 27, 8, 'Song Hye-kyo radiates steel and smoke in occult horror', 'Playing a fiercely unconventional nun fighting church bureaucracy as much as demons, Song Hye-kyo anchors every candlelit confrontation.', 5, 'Accepted', 0, '2025-01-27 13:30:00', '2026-11-18 15:19:58', NULL),
(65, 27, 6, 'Jeon Yeo-been makes an electric foil as skeptical Michaela', 'Their prickly slow-burn partnership gives the exorcism drama emotional gravity beyond genre scares.', 4, 'Accepted', 0, '2025-02-02 12:10:00', '2026-11-18 15:19:58', NULL),
(66, 27, 7, 'Moody liturgical aesthetics and intense vocal performances', 'Stands proudly alongside The Priests with haunting choral textures.', 4, 'Accepted', 0, '2025-02-09 15:00:00', '2026-11-18 15:19:58', NULL),
(67, 27, 9, 'Solemn occult thriller with fierce defiance', 'Takes deliberate pacing in the hospital scenes before unleashing an intense final ritual.', 4, 'Accepted', 0, '2025-02-15 09:45:00', '2026-11-18 15:19:58', NULL),
(68, 27, 10, 'Strong lead performances carry a familiar possession plot', 'Less jumpy than modern horror, yet Song Hye-kyo\'s stoic conviction keeps you gripped.', 3, 'Accepted', 0, '2025-02-22 13:20:00', '2026-11-18 15:19:58', NULL),
(69, 28, 9, 'Bigger cartoon-to-live-action gags and snappy Kwon Sang-woo charm', 'Keeps the chaotic spirit of the first Hitman with inventive animated transition sequences and breezy Lunar New Year fun.', 4, 'Accepted', 0, '2025-01-25 11:20:00', '2026-11-18 15:19:58', NULL),
(70, 28, 2, 'Pure popcorn action comedy that knows its audience', 'Jung Joon-ho and Kwon Sang-woo bounce off each other effortlessly.', 4, 'Accepted', 0, '2025-01-31 13:40:00', '2026-11-18 15:19:58', NULL),
(71, 28, 10, 'Clever webtoon-panel choreography sparks big laughs', 'Not reinventing spy comedy, just delivering two solid hours of lighthearted action chaos.', 4, 'Accepted', 0, '2025-02-08 08:10:00', '2026-11-18 15:19:58', NULL),
(72, 28, 7, 'Silly villains, yet the comedy cast pulls it through', 'Best enjoyed purely as escapist weekend entertainment.', 3, 'Accepted', 0, '2025-02-17 12:00:00', '2026-11-18 15:19:58', NULL),
(73, 29, 2, 'Subway-train apocalypse kicks off with blockbuster scale', 'Watching Ahn Hyo-seop\'s Kim Dok-ja outsmart impossible survival quests using decade-old novel trivia is thrilling.', 5, 'Accepted', 0, '2025-07-26 12:50:00', '2026-11-18 15:19:58', NULL),
(74, 29, 6, 'Lee Min-ho and Nana shine in dark fantasy action', 'Staggering production design across wrecked Seoul bridges and monster arenas sets up an irresistible trilogy launcher.', 5, 'Accepted', 0, '2025-08-01 14:00:00', '2026-11-18 15:19:58', NULL),
(75, 29, 9, 'Smart adaptation compressing massive web-novel lore cleanly', 'Balances tactical puzzle-solving with splashy sword-and-skill spectacle.', 4, 'Accepted', 0, '2025-08-08 11:30:00', '2026-11-18 15:19:58', NULL),
(76, 29, 7, 'High-energy summer fantasy spectacle', 'Chae Soo-bin brings warmth amid apocalyptic chaos and great creature design.', 4, 'Accepted', 0, '2025-08-14 13:10:00', '2026-11-18 15:19:58', NULL),
(77, 29, 8, 'Propulsive world-building leaves you craving Part Two', 'Some streamlining from the web novel works nicely for theatrical pacing.', 4, 'Accepted', 0, '2025-08-22 10:05:00', '2026-11-18 15:19:58', NULL),
(78, 30, 2, 'Ma Dong-seok punching demons never gets old', 'Exactly what you crave: thunderous haymakers colliding with possessed cultists inside smoky warehouses.', 5, 'Accepted', 0, '2025-05-03 14:15:00', '2026-11-18 15:19:58', NULL),
(79, 30, 9, 'Seohyun brings sharp presence as exorcist Sharon', 'Fun occult-noir camaraderie between the three-person squad gives the brawler core extra flair.', 4, 'Accepted', 0, '2025-05-10 12:30:00', '2026-11-18 15:19:58', NULL),
(80, 30, 10, 'Brisk midnight-movie energy with punchy sound mixing', 'Lean runtime keeps every demonic takedown moving swiftly.', 4, 'Accepted', 0, '2025-05-18 15:00:00', '2026-11-18 15:19:58', NULL),
(81, 30, 7, 'Lightweight plot held together by Ma Dong-seok charisma', 'Simple good-vs-evil setup, yet those heavyweight punches still land.', 3, 'Accepted', 0, '2025-05-25 11:00:00', '2026-11-18 15:19:58', NULL),
(82, 30, 8, 'Occult brawler aimed squarely at genre fans', 'Could deepen the demonic lore, though the dark humor works cleanly.', 3, 'Accepted', 0, '2025-06-01 09:40:00', '2026-11-18 15:19:58', NULL),
(83, 31, 8, 'Kang Ha-neul captures suffocating urban housing anxiety', 'Kim Tae-joon turns everyday apartment-noise dread into a spiraling psychological pressure cooker of mortgage debt and paranoia.', 4, 'Accepted', 0, '2025-07-20 13:15:00', '2026-11-18 15:19:58', NULL),
(84, 31, 6, 'Sleep-deprived editing puts you inside Woo-sung\'s head', 'Every dull thud above the ceiling grates on your nerves; Yeom Hye-ran is chillingly composed as the residents\' leader.', 4, 'Accepted', 0, '2025-07-24 14:40:00', '2026-11-18 15:19:58', NULL),
(85, 31, 7, 'Uncomfortably relatable Seoul apartment nightmare', 'Strong sound design blurs real footsteps from fractured stress.', 4, 'Accepted', 0, '2025-07-30 12:00:00', '2026-11-18 15:19:58', NULL),
(86, 31, 9, 'Tight domestic suspense with sharp social bite', 'Escalates smoothly from petty hallway glare to dangerous obsession.', 4, 'Accepted', 0, '2025-08-06 11:20:00', '2026-11-18 15:19:58', NULL),
(87, 31, 2, 'Tense setup though late twists feel slightly contrived', 'Still worth watching purely for Kang Ha-neul\'s frayed nervous breakdown.', 3, 'Accepted', 0, '2025-08-12 15:10:00', '2026-11-18 15:19:58', NULL),
(88, 32, 6, 'Kim Da-mi anchors an astonishingly intense flooded tower climb', 'Opens with breathtaking water physics and keeps escalating the emotional sci-fi stakes floor by drowning floor.', 5, 'Accepted', 0, '2025-12-21 13:00:00', '2026-11-18 15:19:58', NULL),
(89, 32, 9, 'Ambitious genre pivot from survival disaster into AI sci-fi', 'Kim Da-mi and Park Hae-soo sell every exhausted breath inside submerged stairwells.', 4, 'Accepted', 0, '2025-12-26 12:30:00', '2026-11-18 15:19:58', NULL),
(90, 32, 2, 'Claustrophobic deluge visuals look phenomenal on a dark screen', 'The hallway tidal wave shot alone justifies the watch.', 4, 'Accepted', 0, '2026-01-03 14:15:00', '2026-11-18 15:19:58', NULL),
(91, 32, 8, 'Daring second-half sci-fi twist divides as much as it intrigues', 'Respects the big swing even if its narrative puzzle gets tangled near the climax.', 3, 'Accepted', 0, '2026-01-09 10:45:00', '2026-11-18 15:19:58', NULL),
(92, 32, 7, 'Visceral disaster craft slightly muddied by exposition', 'Kim Da-mi keeps you invested even when the high-concept rules wobble.', 3, 'Accepted', 0, '2026-01-14 11:50:00', '2026-11-18 15:19:58', NULL),
(93, 33, 10, 'Breathtaking Korean animation painting Seoul in 2050 glow', 'Han Ji-won blends warm painterly light with poignant longing. Kim Tae-ri and Hong Kyung give tender soul to every quiet pause.', 5, 'Accepted', 0, '2025-06-02 13:30:00', '2026-11-18 15:19:58', NULL),
(94, 33, 6, 'Achingly romantic sci-fi animated gem', 'The vinyl turntable scenes versus dusty Martian horizons hit straight in the chest. Deserves global animation awards.', 5, 'Accepted', 0, '2025-06-07 12:20:00', '2026-11-18 15:19:58', NULL),
(95, 33, 8, 'Luminous color work and Dalpalan\'s soaring synth score', 'Proof that Korean feature animation has arrived as a major artistic force.', 5, 'Accepted', 0, '2025-06-14 09:00:00', '2026-11-18 15:19:58', NULL),
(96, 33, 9, 'Deeply moving love story across 225 million kilometers', 'Balances cozy nostalgic vinyl craft with cosmic aspiration without ever turning cheesy.', 5, 'Accepted', 0, '2025-06-21 14:10:00', '2026-11-18 15:19:58', NULL),
(97, 33, 2, 'Gorgeous dreamlike romance to watch late at night', 'Every frame feels like album cover art brought tenderly to life.', 4, 'Accepted', 0, '2025-06-29 15:05:00', '2026-11-18 15:19:58', NULL),
(98, 34, 7, 'Yim Si-wan unleashes razor-sharp assassin poise', 'Carries Kill Boksoon\'s slick neon-soaked universe forward while carving out its own ruthless power struggle with Park Gyu-young.', 5, 'Accepted', 0, '2025-09-29 14:00:00', '2026-11-18 15:19:58', NULL),
(99, 34, 9, 'Stylish blade choreography and wicked rivalry tension', 'Jo Woo-jin as old-school mentor Dok-go adds intimidating presence whenever he steps onscreen.', 4, 'Accepted', 0, '2025-10-04 12:40:00', '2026-11-18 15:19:58', NULL),
(100, 34, 6, 'Park Gyu-young matches Yim Si-wan beat for stylish beat', 'Crisp fight framing avoids shaky-cam clutter so you actually admire every stunt.', 4, 'Accepted', 0, '2025-10-12 13:15:00', '2026-11-18 15:19:58', NULL),
(101, 34, 2, 'Sleek spin-off expanding the contract-killer syndicate', 'Fast, cold, and sharply dressed from first contract to penthouse showdown.', 4, 'Accepted', 0, '2025-10-19 15:30:00', '2026-11-18 15:19:58', NULL),
(102, 34, 8, 'Entertaining neo-noir action powered by strong young leads', 'Leaner on emotion than Kill Boksoon, yet effortlessly cool.', 4, 'Accepted', 0, '2025-10-25 11:10:00', '2026-11-18 15:19:58', NULL),
(103, 35, 10, 'Do Kyung-soo\'s piano duets make your heart ache with nostalgia', 'Refreshes the beloved Taiwanese classic with dreamy Korean campus autumn hues and genuine musical sparkle.', 5, 'Accepted', 0, '2025-01-31 12:00:00', '2026-11-18 15:19:58', NULL),
(104, 35, 6, 'Won Jin-ah brings effortless warmth and mystery', 'The four-hands piano scene glows with playful chemistry before the temporal secret lands.', 4, 'Accepted', 0, '2025-02-06 13:45:00', '2026-11-18 15:19:58', NULL),
(105, 35, 9, 'Gentle musical fantasy romance done with real affection', 'Shin Ye-eun adds lively charm to the conservatory subplot.', 4, 'Accepted', 0, '2025-02-14 11:30:00', '2026-11-18 15:19:58', NULL),
(106, 35, 2, 'Soothing piano melodies and sweet time-crossed longing', 'A warm winter romance that treats its music scenes with real care.', 4, 'Accepted', 0, '2025-02-23 14:20:00', '2026-11-18 15:19:58', NULL),
(107, 36, 8, 'Makes silent 19x19 Go stones feel like gladiatorial war', 'Lee Byung-hun and Yoo Ah-in turn subtle flicks of the wrist into monumental psychological duels of mentor pride versus rising genius.', 5, 'Accepted', 0, '2025-03-29 13:00:00', '2026-11-18 15:19:58', NULL),
(108, 36, 7, 'Gripping biographical drama you do not need Go rules to love', 'Kim Hyung-joo captures 1980s–90s Seoul period detail while letting emotional silence speak louder than dialogue.', 5, 'Accepted', 0, '2025-04-04 12:15:00', '2026-11-18 15:19:58', NULL),
(109, 36, 6, 'Masterclass in quiet rivalry and paternal heartbreak', 'Every stone placed across the wooden board lands like thunder thanks to razor-sharp editing.', 5, 'Accepted', 0, '2025-04-12 10:30:00', '2026-11-18 15:19:58', NULL),
(110, 36, 9, 'Two powerhouse performances across one wooden board', 'Jo Woo-jin and Ko Chang-seok provide rich humanity around the pressrooms and match halls.', 4, 'Accepted', 0, '2025-04-19 14:05:00', '2026-11-18 15:19:58', NULL),
(111, 36, 10, 'Stirring true-story sports drama with classical weight', 'Finally reaching theaters in 2025 proved completely worth every bit of anticipation.', 4, 'Accepted', 0, '2025-04-28 13:20:00', '2026-11-18 15:19:58', NULL),
(118, 37, 8, 'Television tragedy perfected across five immaculate seasons', 'Every visual cue, desert framing, and escalating lie hits like classical Shakespeare. Bryan Cranston and Aaron Paul set the gold standard.', 5, 'Accepted', 0, '2026-01-12 13:10:00', '2026-11-18 15:19:58', NULL),
(119, 37, 7, 'Ozymandias remains the single finest hour ever aired', 'Unflinching character consequence with zero filler episodes once the pace locks in.', 5, 'Accepted', 0, '2026-01-20 12:00:00', '2026-11-18 15:19:58', NULL),
(120, 37, 6, 'Tightest writing room in prestige TV history', 'Every cold open tease pays off seamlessly months later.', 5, 'Accepted', 0, '2026-02-02 14:30:00', '2026-11-18 15:19:58', NULL),
(121, 37, 9, 'Giancarlo Esposito as Gus Fring chills the room silently', 'Season 4\'s cat-and-mouse chess match alone earns timeless five-star status.', 5, 'Accepted', 0, '2026-02-14 11:45:00', '2026-11-18 15:19:58', NULL),
(122, 37, 10, 'Zero wasted arcs from pilot to Felina', 'Rare series that improves on every single rewatch.', 5, 'Accepted', 0, '2026-02-26 13:15:00', '2026-11-18 15:19:58', NULL),
(123, 37, 2, 'Unmatched tension even when you think Walter cannot escape', 'Chemistry lessons turned into edge-of-your-seat crime drama.', 5, 'Accepted', 0, '2026-03-08 15:00:00', '2026-11-18 15:19:58', NULL),
(124, 37, 8, 'Early domestic scenes take patience before exploding', 'Once Tuco enters the picture, the entire series becomes completely magnetic.', 4, 'Accepted', 0, '2026-03-15 09:40:00', '2026-11-18 15:19:58', NULL),
(125, 38, 7, 'An epic war mystery that transforms completely every season', 'What starts as kinetic survival horror blooms into devastating geopolitical tragedy. Sawano\'s choir hits straight to the spine.', 5, 'Accepted', 0, '2026-01-18 13:30:00', '2026-11-18 15:19:58', NULL),
(126, 38, 9, 'Season 3 Part 2 in Shiganshina is peak animated storytelling', 'Erwin\'s cavalry charge and Levi\'s rooftop sprint remain untouchable.', 5, 'Accepted', 0, '2026-02-01 12:45:00', '2026-11-18 15:19:58', NULL),
(127, 38, 6, 'Relentless foreshadowing laid out from Episode 1', 'Rewatching early episodes reveals twists hidden right in plain sight.', 5, 'Accepted', 0, '2026-02-16 14:10:00', '2026-11-18 15:19:58', NULL),
(128, 38, 10, 'Emotionally exhausting in the best way', 'Refuses clean heroes and villains by the final rumbling arc.', 5, 'Accepted', 0, '2026-03-01 11:20:00', '2026-11-18 15:19:58', NULL),
(129, 38, 2, '3D maneuver gear sequences set a new bar for action anime', 'Every blade slash carries desperate physical momentum.', 5, 'Accepted', 0, '2026-03-19 13:05:00', '2026-11-18 15:19:58', NULL),
(130, 38, 8, 'Bleak late-season pacing rewards committed viewers', 'Heavy philosophical debates slow the pace slightly yet deepen every tragedy.', 4, 'Accepted', 0, '2026-04-01 08:30:00', '2026-11-18 15:19:58', NULL),
(131, 39, 8, 'Arguably even richer character study than Breaking Bad', 'Rhea Seehorn as Kim Wexler brings heartbreaking nuance to every courtroom glance and diner conversation.', 5, 'Accepted', 0, '2026-01-25 12:20:00', '2026-11-18 15:19:58', NULL),
(132, 39, 6, 'Chicanery and Plan and Execution are landmark television', 'Turns mundane elder law and bar hearings into agonizing suspense.', 5, 'Accepted', 0, '2026-02-09 14:00:00', '2026-11-18 15:19:58', NULL),
(133, 39, 7, 'Masterful visual storytelling with barely any wasted dialogue', 'The black-and-white epilogue brings Jimmy\'s story full circle with rare honesty.', 5, 'Accepted', 0, '2026-02-24 13:40:00', '2026-11-18 15:19:58', NULL),
(134, 39, 9, 'Tony Dalton\'s Lalo Salamanca electrifies Season 5–6', 'Charming and terrifying inside a single smile.', 5, 'Accepted', 0, '2026-03-10 11:15:00', '2026-11-18 15:19:58', NULL),
(135, 39, 2, 'Slow-burn legal opening blooms into masterwork crime drama', 'Demands patience in Season 1, then delivers five unforgettable follow-ups.', 4, 'Accepted', 0, '2026-03-27 15:10:00', '2026-11-18 15:19:58', NULL),
(136, 40, 10, 'Every frame looks like an oil painting brought vividly to life', 'Fortiche crafts staggering facial acting and kinetic fight choreography without ever losing Jinx and Vi\'s heartbreak.', 5, 'Accepted', 0, '2026-01-14 14:00:00', '2026-11-18 15:19:58', NULL),
(137, 40, 6, 'Zero League knowledge needed to fall in love with Piltover and Zaun', 'Episode 3\'s ending alone locks Arcane into modern animation history.', 5, 'Accepted', 0, '2026-02-05 13:20:00', '2026-11-18 15:19:58', NULL),
(138, 40, 9, 'Silco is one of animation\'s most compelling antagonists', 'Every line drips with tragic conviction and crooked tenderness.', 5, 'Accepted', 0, '2026-02-22 12:35:00', '2026-11-18 15:19:58', NULL),
(139, 40, 8, 'Season 2 hurtles along at breakneck visual speed', 'Slightly crowded subplots late on, yet its ambition dwarfs almost every animated series out there.', 4, 'Accepted', 0, '2026-03-18 10:50:00', '2026-11-18 15:19:58', NULL),
(140, 41, 8, 'Global Korean phenomenon with razor-sharp social critique', 'Red Light, Green Light and Marbles turn playground nostalgia into devastating emotional tests of class desperation.', 5, 'Accepted', 0, '2026-01-08 12:50:00', '2026-11-18 15:19:58', NULL),
(141, 41, 6, 'Lee Jung-jae and Lee Byung-hun command every psychological duel', 'Pastel staircases and Jung Jae-il\'s haunting flutes linger in memory forever.', 5, 'Accepted', 0, '2026-01-28 14:15:00', '2026-11-18 15:19:58', NULL),
(142, 41, 7, 'Gganbu episode breaks you completely in 60 minutes', 'Unbearable human choice anchored by extraordinary ensemble acting.', 5, 'Accepted', 0, '2026-02-11 13:30:00', '2026-11-18 15:19:58', NULL),
(143, 41, 9, 'Gong Yoo\'s subway recruiter steals every scene effortlessly', 'Lean, brightly lit terror that never hides from grotesque greed.', 5, 'Accepted', 0, '2026-03-03 11:40:00', '2026-11-18 15:19:58', NULL),
(144, 41, 10, 'Brutal survival premise carried by genuine empathy', 'VIP dialogue feels stiff compared to the Korean cast\'s brilliant realism.', 4, 'Accepted', 0, '2026-03-21 15:05:00', '2026-11-18 15:19:58', NULL),
(145, 41, 2, 'Binge-worthy thriller you finish in one sleepless weekend', 'Every cliffhanger drops right when your pulse peaks.', 4, 'Accepted', 0, '2026-04-04 12:10:00', '2026-11-18 15:19:58', NULL),
(146, 42, 7, 'Park Ji-hoon delivers haunting precision in brutal action', 'Eight tight episodes of raw teenage friendship and heartbreaking betrayal that stick with you long after the finale.', 5, 'Accepted', 0, '2026-01-19 13:00:00', '2026-11-18 15:19:58', NULL),
(147, 42, 6, 'Street fights choreographed with vicious realism and smarts', 'Watching Si-eun weaponize pens, curtains, and Newton\'s laws makes every confrontation electric.', 5, 'Accepted', 0, '2026-02-08 12:25:00', '2026-11-18 15:19:58', NULL),
(148, 42, 9, 'Chemistry between Si-eun, Su-ho, and Beom-seok is tragic gold', 'Choi Hyun-wook lights up the screen before tragedy shatters their bond.', 5, 'Accepted', 0, '2026-02-27 14:40:00', '2026-11-18 15:19:58', NULL),
(149, 42, 10, 'Taut pacing with zero filler across every single episode', 'Bleak high-school underworld drama elevated by extraordinary young acting.', 4, 'Accepted', 0, '2026-03-14 13:15:00', '2026-11-18 15:19:58', NULL),
(150, 42, 2, 'Instant K-drama binge favorite from Episode 1', 'Hits hard emotionally as well as physically.', 4, 'Accepted', 0, '2026-03-29 15:30:00', '2026-11-18 15:19:58', NULL),
(151, 43, 8, 'Superhero storytelling anchored by aching Korean parental love', 'Spend seven quiet episodes loving the kids, then watch Kang Full weave their parents\' covert pasts into towering cinema.', 5, 'Accepted', 0, '2026-01-21 12:15:00', '2026-11-18 15:19:58', NULL),
(152, 43, 6, 'Zo In-sung and Han Hyo-joo give superhero romance real soul', 'Their Namsan secret romance episodes feel like a lush theatrical melodrama.', 5, 'Accepted', 0, '2026-02-10 13:45:00', '2026-11-18 15:19:58', NULL),
(153, 43, 7, 'Ryu Seung-ryong\'s pork-cutlet dad backstory ruins you gently', 'Visceral R-rated brawl physics balanced by enormous tenderness.', 5, 'Accepted', 0, '2026-02-28 14:20:00', '2026-11-18 15:19:58', NULL),
(154, 43, 9, 'School hallway climax is breathtaking blockbuster spectacle', 'Twenty episodes fly past effortlessly thanks to richly drawn supporting agents.', 4, 'Accepted', 0, '2026-03-16 11:55:00', '2026-11-18 15:19:58', NULL),
(155, 43, 10, 'Best Korean superhero series made so far', 'Balances earnest teen warmth with spy-thriller grit.', 4, 'Accepted', 0, '2026-04-02 13:05:00', '2026-11-18 15:19:58', NULL),
(156, 44, 6, 'Song Hye-kyo reinvents herself in ice-cold vengeance drama', 'Zero romantic detours—just patient, razor-focused dismantling of unapologetic cruelty.', 5, 'Accepted', 0, '2026-01-17 13:30:00', '2026-11-18 15:19:58', NULL),
(157, 44, 8, 'Yeom Hye-ran steals every single car-ride check-in scene', 'Her unlikely alliance with Dong-eun gives the series vital humanity.', 5, 'Accepted', 0, '2026-02-07 12:10:00', '2026-11-18 15:19:58', NULL),
(158, 44, 10, 'Addictive chessboard plotting and chilling villain turns', 'Lim Ji-yeon makes Park Yeon-jin effortlessly detestable without turning cartoonish.', 4, 'Accepted', 0, '2026-02-25 14:50:00', '2026-11-18 15:19:58', NULL),
(159, 44, 2, 'Satisfying payoff across both parts', 'Dark, cathartic, and impossibly bingeable once Dong-eun springs the trap.', 4, 'Accepted', 0, '2026-03-17 15:15:00', '2026-11-18 15:19:58', NULL),
(160, 45, 9, 'The smartest time-travel puzzle ever constructed on screen', 'Every casting choice across three eras looks uncannily identical, and Ben Frost\'s drone score oozes dread.', 5, 'Accepted', 0, '2026-01-22 14:15:00', '2026-11-18 15:19:58', NULL),
(161, 45, 8, 'Three tightly planned seasons that stick a miraculous landing', 'Zero loose threads despite juggling dozens of Winden bloodlines.', 5, 'Accepted', 0, '2026-02-15 13:00:00', '2026-11-18 15:19:58', NULL),
(162, 45, 6, 'Bring a notebook for Season 2 family trees and embrace the ride', 'Hypnotic German sci-fi tragedy about grief disguised as knot theory.', 4, 'Accepted', 0, '2026-03-05 12:30:00', '2026-11-18 15:19:58', NULL),
(163, 45, 10, 'Haunting, labyrinthine, and deeply fatalistic', 'Unmatched atmosphere from the first rainstorm over Winden caves.', 4, 'Accepted', 0, '2026-03-22 13:40:00', '2026-11-18 15:19:58', NULL),
(164, 46, 2, 'Pure 1980s Amblin adventure magic infused with horror thrills', 'Running Up That Hill in Season 4 alone makes this series iconic pop culture.', 5, 'Accepted', 0, '2026-01-11 12:00:00', '2026-11-18 15:19:58', NULL),
(165, 46, 6, 'Season 1 and Season 4 are peak blockbuster nostalgia', 'Joyful kid camaraderie makes every Upside Down peril feel personal.', 5, 'Accepted', 0, '2026-02-04 13:20:00', '2026-11-18 15:19:58', NULL),
(166, 46, 9, 'Lush synth score and lovable Hawkins ensemble', 'Steve Harrington\'s babysitter evolution remains one of TV\'s best turns.', 4, 'Accepted', 0, '2026-02-21 11:50:00', '2026-11-18 15:19:58', NULL),
(167, 46, 10, 'Sprawling, loud, and endlessly entertaining monster sci-fi', 'Runtime balloons in later seasons, yet Hawkins still charms effortlessly.', 4, 'Accepted', 0, '2026-03-12 14:05:00', '2026-11-18 15:19:58', NULL),
(168, 46, 8, 'Crisp genre pastiche carried by earnest young actors', 'Ideal Friday night sci-fi horror comfort viewing.', 4, 'Accepted', 0, '2026-03-30 15:00:00', '2026-11-18 15:19:58', NULL),
(169, 47, 8, 'Video game adaptation finally reaches prestige HBO heights', 'Long, Long Time stops time completely while Pedro Pascal and Bella Ramsey anchor Joel and Ellie with aching tenderness.', 5, 'Accepted', 0, '2026-01-16 13:30:00', '2026-11-18 15:19:58', NULL),
(170, 47, 7, 'Devastating moral horror wrapped inside a quiet road journey', 'Every spore-choked street and fragile quiet dinner lands emotionally.', 5, 'Accepted', 0, '2026-02-13 12:15:00', '2026-11-18 15:19:58', NULL),
(171, 47, 6, 'Faithful soul with smart expansions to Bill and Frank', 'Leaner on Clicker encounters late on, yet devastating on character stakes.', 4, 'Accepted', 0, '2026-03-02 13:45:00', '2026-11-18 15:19:58', NULL),
(172, 47, 9, 'Gustavo Santaolalla\'s lonely acoustic strings break your heart', 'Bella Ramsey nails Ellie\'s fierce humor and vulnerability alike.', 4, 'Accepted', 0, '2026-03-20 11:30:00', '2026-11-18 15:19:58', NULL),
(173, 47, 2, 'Unforgettable post-apocalyptic drama that avoids zombie clichés', 'Every surviving settlement feels chillingly believable.', 4, 'Accepted', 0, '2026-04-05 14:10:00', '2026-11-18 15:19:58', NULL),
(174, 48, 10, 'Peak romantic K-drama magic with tears, laughter, and longing', 'Son Ye-jin and Hyun Bin spark magic in every gaze, while Captain Ri\'s squad provides endless warmth.', 5, 'Accepted', 0, '2026-01-13 13:00:00', '2026-11-18 15:19:58', NULL),
(175, 48, 6, 'Sweeping Swiss lakes meet cozy village sisterhood', 'Unashamedly romantic and impossibly charming from Episode 1.', 4, 'Accepted', 0, '2026-02-06 12:30:00', '2026-11-18 15:19:58', NULL),
(176, 48, 9, 'Hilarious culture-clash comedy turning deeply moving', 'Supporting village aunties and loyal soldiers make every rewatch cozy.', 4, 'Accepted', 0, '2026-02-23 14:00:00', '2026-11-18 15:19:58', NULL),
(177, 48, 2, 'Unstoppable chemistry across impossible borders', 'Episodes run long yet fly right past in pure melodrama bliss.', 4, 'Accepted', 0, '2026-03-15 13:10:00', '2026-11-18 15:19:58', NULL),
(178, 48, 8, 'Gateway K-drama romance that knows exactly why fans adore it', 'Rich humor balances the soaring orchestral romance.', 4, 'Accepted', 0, '2026-03-31 11:20:00', '2026-11-18 15:19:58', NULL),
(179, 49, 7, 'Seasons 1–4 reshaped television drama and political stakes forever', 'Tyrion\'s trial, Blackwater Bay, and Hardhome stand as monumental high-fantasy filmmaking.', 5, 'Accepted', 0, '2026-01-23 14:00:00', '2026-11-18 15:19:58', NULL),
(180, 49, 8, 'Battle of the Bastards and The Winds of Winter soar musically', 'Ramin Djawadi\'s Light of the Seven creates unforgettable opera suspense.', 5, 'Accepted', 0, '2026-02-12 13:15:00', '2026-11-18 15:19:58', NULL),
(181, 49, 6, 'Rich Westeros intrigue nobody else has matched since', 'Clever writing shines whenever sharp dialogue dictates war.', 4, 'Accepted', 0, '2026-03-04 12:00:00', '2026-11-18 15:19:58', NULL),
(182, 49, 9, 'Peter Dinklage and Charles Dance own every council chamber', 'Unforgettable ensemble towering above standard fantasy tropes.', 4, 'Accepted', 0, '2026-03-23 14:45:00', '2026-11-18 15:19:58', NULL),
(183, 49, 2, 'Rushed final stretch cannot erase six peak seasons of glory', 'Worth every second of the early King\'s Landing chess match.', 3, 'Accepted', 0, '2026-04-06 13:20:00', '2026-11-18 15:19:58', NULL),
(184, 50, 7, 'Kinetic one-take cafeteria outbreak launches a wild binge', 'Turns desks, archery bows, and rainy construction sites into inventive survival thrills.', 4, 'Accepted', 0, '2026-01-27 14:20:00', '2026-11-18 15:19:58', NULL),
(185, 50, 9, 'Teen loyalty hits surprisingly hard amidst relentless bites', 'Cho Yi-hyun and Park Solomon command their scenes effortlessly.', 4, 'Accepted', 0, '2026-02-19 13:05:00', '2026-11-18 15:19:58', NULL),
(186, 50, 6, 'Inventive vertical high-school geography keeps chases fresh', 'Library bookshelves and rooftop barricades pulse with adrenaline.', 4, 'Accepted', 0, '2026-03-09 12:40:00', '2026-11-18 15:19:58', NULL),
(187, 50, 2, 'Fast-paced Korean zombie horror built for late-night marathons', 'Brutal, chaotic, and packed with emotional farewells.', 4, 'Accepted', 0, '2026-03-28 15:10:00', '2026-11-18 15:19:58', NULL),
(202, 33, 3, 'good', 'phim ok', 3, 'Accepted', 0, '2026-11-21 12:24:32', '2026-11-22 19:51:17', NULL),
(204, 54, 6, 'ufotable achieves absolute animation perfection', 'The Infinity Castle sequences defy imagination. The multidimensional camera choreography, lighting, and visceral emotion make this a cinematic milestone.', 5, 'Accepted', 0, '2024-10-18 07:20:00', '2026-11-23 05:44:36', NULL),
(205, 54, 8, 'An epic escalation for the Demon Slayer Corps', 'Heart-pounding sound design and relentless pacing. The confrontation between Hashira and Upper Rank demons delivers on every promise.', 5, 'Accepted', 0, '2024-10-20 11:45:00', '2026-11-23 05:44:36', NULL),
(206, 41, 2, 'hi', 'hi', 4, 'Accepted', 0, '2026-11-23 14:23:34', '2026-11-23 14:23:34', 'Constructive and civil film commentary.'),
(210, 1, 2, 'Mind-bending final spinning top ending', 'The final scene where Cobb leaves the spinning totem on the table to greet his children leaves the reality of Limbo brilliantly ambiguous.', 5, 'Accepted', 1, '2026-11-30 08:16:30', '2026-11-30 08:16:30', 'Constructive and civil film commentary.');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'member',
  `email` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`user_id`, `username`, `password_hash`, `role`, `email`, `created_at`) VALUES
(1, 'admin', '$2y$10$4HFyT2BZIKG6Lus5hREKvuCIsZ3.gbkHdO83CvU0.8QNBzzDnpTfK', 'admin', 'admin@gamereview.local', '2026-11-02 02:42:27'),
(2, 'player', '$2y$10$D4fsITxrb2iKWc6fkMgfm.s4AZ4ZemNQRrCa8ptfzf09e2NDN5TwK', 'member', 'player@gamereview.local', '2026-11-02 02:42:27'),
(3, 'nmjing_', '$2y$10$qq3WQzXOp7cVjUn.n93qtuHouFYcD7AeDKHdGB8GfyAeh1mlZ6rii', 'member', 'minhhtnm7@gmail.com', '2026-11-02 15:26:37'),
(4, 'adminn', '$2y$10$sZAVBIm6des8SfwiFlgtf.EboR0psfb2Nac4NuQCzeQ0IFq.R2W7K', 'admin', 'admin@gmail.com', '2026-11-08 08:51:28'),
(6, 'minji_film', '$2y$10$D4fsITxrb2iKWc6fkMgfm.s4AZ4ZemNQRrCa8ptfzf09e2NDN5TwK', 'member', 'minji@kcinema.local', '2026-11-13 18:28:23'),
(7, 'hyun_cinema', '$2y$10$D4fsITxrb2iKWc6fkMgfm.s4AZ4ZemNQRrCa8ptfzf09e2NDN5TwK', 'member', 'hyun@kcinema.local', '2026-11-13 18:28:23'),
(8, 'seoul_critic', '$2y$10$D4fsITxrb2iKWc6fkMgfm.s4AZ4ZemNQRrCa8ptfzf09e2NDN5TwK', 'member', 'seoul@kcinema.local', '2026-11-13 18:28:23'),
(9, 'jihoon_k', '$2y$10$D4fsITxrb2iKWc6fkMgfm.s4AZ4ZemNQRrCa8ptfzf09e2NDN5TwK', 'member', 'jihoon@kcinema.local', '2026-11-13 18:28:23'),
(10, 'haneul_rev', '$2y$10$D4fsITxrb2iKWc6fkMgfm.s4AZ4ZemNQRrCa8ptfzf09e2NDN5TwK', 'member', 'haneul@kcinema.local', '2026-11-13 18:28:23');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `user_favorite_genres`
--

CREATE TABLE `user_favorite_genres` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `genre_id` int(10) UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `user_favorite_genres`
--

INSERT INTO `user_favorite_genres` (`user_id`, `genre_id`, `created_at`) VALUES
(3, 4, '2026-11-18 19:58:26'),
(3, 5, '2026-11-18 19:58:26'),
(3, 15, '2026-11-18 19:58:26'),
(3, 17, '2026-11-18 19:58:26');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `user_profiles`
--

CREATE TABLE `user_profiles` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `biography` varchar(500) NOT NULL DEFAULT '',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `user_profiles`
--

INSERT INTO `user_profiles` (`user_id`, `biography`, `updated_at`) VALUES
(3, 'minh huỳnh', '2026-11-18 15:19:58');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `app_settings`
--
ALTER TABLE `app_settings`
  ADD PRIMARY KEY (`setting_key`);

--
-- Chỉ mục cho bảng `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`message_id`),
  ADD KEY `idx_contact_user` (`user_id`);

--
-- Chỉ mục cho bảng `cookie_consents`
--
ALTER TABLE `cookie_consents`
  ADD PRIMARY KEY (`consent_id`),
  ADD UNIQUE KEY `visitor_token` (`visitor_token`),
  ADD KEY `fk_cookie_user` (`user_id`);

--
-- Chỉ mục cho bảng `genres`
--
ALTER TABLE `genres`
  ADD PRIMARY KEY (`genre_id`),
  ADD UNIQUE KEY `genre_name` (`genre_name`);

--
-- Chỉ mục cho bảng `movies`
--
ALTER TABLE `movies`
  ADD PRIMARY KEY (`movie_id`);

--
-- Chỉ mục cho bảng `movie_favorites`
--
ALTER TABLE `movie_favorites`
  ADD PRIMARY KEY (`user_id`,`movie_id`),
  ADD KEY `fk_favs_movie` (`movie_id`);

--
-- Chỉ mục cho bảng `movie_genres`
--
ALTER TABLE `movie_genres`
  ADD PRIMARY KEY (`movie_id`,`genre_id`),
  ADD KEY `fk_mg_genre` (`genre_id`);

--
-- Chỉ mục cho bảng `movie_watchlist`
--
ALTER TABLE `movie_watchlist`
  ADD PRIMARY KEY (`user_id`,`movie_id`),
  ADD KEY `fk_watch_movie` (`movie_id`);

--
-- Chỉ mục cho bảng `review_comments`
--
ALTER TABLE `review_comments`
  ADD PRIMARY KEY (`comment_id`),
  ADD KEY `review_id` (`review_id`),
  ADD KEY `idx_comments_user` (`user_id`),
  ADD KEY `idx_comments_status` (`status`);

--
-- Chỉ mục cho bảng `review_likes`
--
ALTER TABLE `review_likes`
  ADD PRIMARY KEY (`user_id`,`review_id`),
  ADD KEY `review_id` (`review_id`);

--
-- Chỉ mục cho bảng `submitted_reviews`
--
ALTER TABLE `submitted_reviews`
  ADD PRIMARY KEY (`review_id`),
  ADD KEY `movie_id` (`movie_id`),
  ADD KEY `status` (`status`),
  ADD KEY `idx_reviews_user` (`user_id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `uq_users_email` (`email`);

--
-- Chỉ mục cho bảng `user_favorite_genres`
--
ALTER TABLE `user_favorite_genres`
  ADD PRIMARY KEY (`user_id`,`genre_id`),
  ADD KEY `fk_ufg_genre` (`genre_id`);

--
-- Chỉ mục cho bảng `user_profiles`
--
ALTER TABLE `user_profiles`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `message_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT cho bảng `cookie_consents`
--
ALTER TABLE `cookie_consents`
  MODIFY `consent_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT cho bảng `genres`
--
ALTER TABLE `genres`
  MODIFY `genre_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT cho bảng `movies`
--
ALTER TABLE `movies`
  MODIFY `movie_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT cho bảng `review_comments`
--
ALTER TABLE `review_comments`
  MODIFY `comment_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT cho bảng `submitted_reviews`
--
ALTER TABLE `submitted_reviews`
  MODIFY `review_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=211;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD CONSTRAINT `fk_contact_messages_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `cookie_consents`
--
ALTER TABLE `cookie_consents`
  ADD CONSTRAINT `fk_cookie_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `movie_favorites`
--
ALTER TABLE `movie_favorites`
  ADD CONSTRAINT `fk_favs_movie` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`movie_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_favs_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `movie_genres`
--
ALTER TABLE `movie_genres`
  ADD CONSTRAINT `fk_mg_genre` FOREIGN KEY (`genre_id`) REFERENCES `genres` (`genre_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_mg_movie` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`movie_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `movie_watchlist`
--
ALTER TABLE `movie_watchlist`
  ADD CONSTRAINT `fk_watch_movie` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`movie_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_watch_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `review_comments`
--
ALTER TABLE `review_comments`
  ADD CONSTRAINT `fk_comments_review` FOREIGN KEY (`review_id`) REFERENCES `submitted_reviews` (`review_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_comments_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `review_likes`
--
ALTER TABLE `review_likes`
  ADD CONSTRAINT `fk_likes_review` FOREIGN KEY (`review_id`) REFERENCES `submitted_reviews` (`review_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_likes_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `submitted_reviews`
--
ALTER TABLE `submitted_reviews`
  ADD CONSTRAINT `fk_reviews_movie` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`movie_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_reviews_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `user_favorite_genres`
--
ALTER TABLE `user_favorite_genres`
  ADD CONSTRAINT `fk_ufg_genre` FOREIGN KEY (`genre_id`) REFERENCES `genres` (`genre_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_ufg_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `user_profiles`
--
ALTER TABLE `user_profiles`
  ADD CONSTRAINT `fk_profiles_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
