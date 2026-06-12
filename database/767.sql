-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 28, 2025 at 03:47 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `767`
--

-- --------------------------------------------------------

--
-- Table structure for table `about_us`
--

CREATE TABLE `about_us` (
  `id` int(11) NOT NULL,
  `paragraph` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `about_us`
--

INSERT INTO `about_us` (`id`, `paragraph`, `created_at`, `updated_at`) VALUES
(1, '<p>767 - Seven Six Seven is more than just a clan. it\'s a brotherhood. Founded by Maximus, Trigger and Caps, and later joined by skilled players like RiFt, Kefta and Og-loc, our group was born from the legacy of TGT - TeaGang Tranquilo and the legendary THC - Tennis High Club from the SA-MP community under Code5 gaming.</p><p>We carry the spirit of unity, loyalty, and calm strength. in short tranquilo. For us, gaming is not just about dominating servers. it\'s about creating bonds, building memories, and honoring the players who shaped our journey.</p><p>What 767 stands for:</p><p><strong>Brotherhood</strong> - We\'ve got each other\'s backs, in-game and beyond.<br><strong>Balance</strong> û Compete with skill, but always with respect.<br><strong>Legacy</strong> û Turning pixels into memories that last forever.</p><p>Wherever we go, whether SA-MP, modern games, or future battlegrounds, 767 lives on as a symbol of friendship, loyalty, and greatness.</p>', '2025-09-28 13:10:16', '2025-09-28 13:10:16');

-- --------------------------------------------------------

--
-- Table structure for table `awardees`
--

CREATE TABLE `awardees` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `medal_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `awardees`
--

INSERT INTO `awardees` (`id`, `user_id`, `medal_id`, `created_at`, `updated_at`) VALUES
(4, 4, 7, '2025-09-26 13:48:31', '2025-09-26 13:48:31'),
(5, 4, 15, '2025-09-26 13:48:31', '2025-09-26 13:48:31'),
(6, 4, 14, '2025-09-26 13:48:31', '2025-09-26 13:48:31'),
(7, 4, 19, '2025-09-26 13:48:31', '2025-09-26 13:48:31'),
(8, 4, 25, '2025-09-26 13:48:31', '2025-09-26 13:48:31'),
(9, 4, 23, '2025-09-26 13:48:31', '2025-09-26 13:48:31'),
(10, 4, 24, '2025-09-26 13:48:31', '2025-09-26 13:48:31'),
(11, 4, 46, '2025-09-26 13:48:31', '2025-09-26 13:48:31'),
(12, 4, 45, '2025-09-26 13:48:31', '2025-09-26 13:48:31'),
(13, 4, 44, '2025-09-26 13:48:31', '2025-09-26 13:48:31'),
(14, 4, 38, '2025-09-26 13:48:31', '2025-09-26 13:48:31'),
(15, 4, 37, '2025-09-26 13:48:31', '2025-09-26 13:48:31');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(10) UNSIGNED NOT NULL,
  `discord_name_id` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `statement` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `games`
--

CREATE TABLE `games` (
  `id` int(11) NOT NULL,
  `game_icon` varchar(255) NOT NULL,
  `game_name` varchar(255) NOT NULL,
  `game_description` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `games`
--

INSERT INTO `games` (`id`, `game_icon`, `game_name`, `game_description`, `created_at`, `updated_at`) VALUES
(1, 'gta_samp.png', 'Grand Theft Auto San Andreas Multiplayer', 'Grand Theft Auto: San Andreas is an open-world action-adventure game where you play as Carl “CJ” Johnson, returning to the 1990s-style state of San Andreas to restore his family’s honor and confront gangs, corrupt police, and organized crime. The game features three large cities to explore, extensive customization of CJ’s skills and appearance, and a wide range of story missions and side activities across a vast, free-roaming world.Grand Theft Auto: San Andreas Multiplayer (GTA SAMP) is a free online modification of GTA: San Andreas that lets players join custom servers to role-play, race, fight, or create unique game modes with friends and a large global community.', '2025-09-27 11:52:59', '2025-09-27 11:52:59'),
(3, 'valorant.png', 'VALORANT', 'Valorant is a free-to-play tactical first-person shooter from Riot Games where players compete in 5v5 matches, combining precise gunplay with unique agent abilities for strategic, fast-paced team action.', '2025-09-27 11:56:11', '2025-09-27 11:56:11');

-- --------------------------------------------------------

--
-- Table structure for table `history`
--

CREATE TABLE `history` (
  `id` int(11) NOT NULL,
  `paragraph` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `history`
--

INSERT INTO `history` (`id`, `paragraph`, `created_at`, `updated_at`) VALUES
(1, 'Not so long ago, in the year 2022, MaXiMus, Trigger, and Caps. renowned players from the C5 community under the gaming community of SA-MP (San Andreas Multiplayer). were once part of the great faction called THC - Tennis High Club. They had been hand in hand for a long time, trying to restore the glory of THC on a very old game.\n\nOne day, MaXiMus, the leader of THC, decided to create a new faction called TGT - TeaGang Tranquilo, still under the wing of the great legendary clan THC. At that time, MaXiMus called upon Trigger to co-create this new faction, and soon after, Caps joined as the third wingman. Together, they successfully established TGT - TeaGang Tranquilo.\n\nTGT quickly rose to dominance on the server for many months. Many renowned players joined, such as Prime, OG-Loc, and Kefta. the legendary MW3 players and close friend of founder MaXiMus. The group faced many challenges, but through unity and determination, they reached glory. In fact, TGT became the first-ever faction in the C5 community to reach Level 5. on previous community.\n\nSpecial thanks went to Prime, who sponsored the very first Faction Island that became TGT’s official HQ. The team had each other’s backs, taking on challenges without backing down, and together, they achieved greatness across the entire server. \nBut one day, it all came to an end. The server closed. not because of the server itself, but because many players grew inactive or had moved on from SA-MP. Everyone moved forward, but the memories remained, treasured by each member who had been part of the faction.\n\nThen came Trigger, one of the founders of TGT. Determined to keep the spirit alive, he decided to create a group under its legacy called 767 - Seven Six Seven (also known as TEA). The purpose of this clan was to bring back the good memories and gather the best players possible under one banner.\n\nTrigger once again called upon Caps, also a TGT leader, and together they built the foundation of 767. Soon after, they invited RiFt, a player with top notch sniper skills, to join their cause.\n\nFrom that moment, 767 was not just a faction but a brotherhood a group of players seeking greatness, unity, and memories that could outlast the game itself. Their journey was no longer just about domination on a server. it was about carrying forward a legacy of friendship, loyalty, and the pursuit of glory wherever they went.\n\nAnd so, 767  Seven Six Seven lives on, a symbol of the bond between players who once turned pixels into memories and challenges into victories.', '2025-09-28 13:14:01', '2025-09-28 13:14:01');

-- --------------------------------------------------------

--
-- Table structure for table `matches`
--

CREATE TABLE `matches` (
  `id` int(11) NOT NULL,
  `game_id` int(11) NOT NULL,
  `group_a_name` varchar(255) NOT NULL DEFAULT '767',
  `group_a_score` int(11) NOT NULL DEFAULT 0,
  `group_b_name` varchar(255) NOT NULL,
  `group_b_score` int(11) NOT NULL DEFAULT 0,
  `match_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `matches`
--

INSERT INTO `matches` (`id`, `game_id`, `group_a_name`, `group_a_score`, `group_b_name`, `group_b_score`, `match_date`, `created_at`, `updated_at`) VALUES
(13, 1, '767', 10, 'FFA', 6, '2025-09-26 16:48:00', '2025-09-27 16:49:42', '2025-09-27 17:24:33');

-- --------------------------------------------------------

--
-- Table structure for table `medals`
--

CREATE TABLE `medals` (
  `id` int(11) NOT NULL,
  `medal_name` varchar(255) NOT NULL,
  `medal_description` text NOT NULL,
  `requirement` text NOT NULL,
  `points` int(11) NOT NULL,
  `medal_image` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medals`
--

INSERT INTO `medals` (`id`, `medal_name`, `medal_description`, `requirement`, `points`, `medal_image`, `created_at`, `updated_at`) VALUES
(1, 'City Shield', 'Honors outstanding protection of Los Santos.', 'Arrest 100 wanted suspects without dying.', 20, 'm1.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(2, 'Iron Badge', 'Recognition for sheer dedication.', 'Log 250 hours of duty as a police officer.', 18, 'm2.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(3, 'Rapid Response', 'Awarded for quick emergency action.', 'Arrive at 20 dispatch calls within 60 seconds.', 6, 'm3.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(4, 'Traffic Tamer', 'For controlling dangerous traffic offenders.', 'Issue 200 speeding tickets.', 8, 'm4.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(5, 'Night Watch', 'For those who guard while others sleep.', 'Complete 50 patrols during server night hours.', 6, 'm5.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(6, 'SWAT Specialist', 'Commended for tactical excellence.', 'Participate in 15 successful SWAT operations.', 15, 'm6.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(7, 'Negotiator’s Star', 'For peaceful conflict resolution.', 'End 10 hostage situations without gunfire.', 16, 'm7.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(8, 'Covert Operator', 'Expert in undercover work.', 'Complete 5 sting operations disguised as a civilian.', 12, 'm8.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(9, 'Pilot Wings', 'For exceptional air support.', 'Perform 30 helicopter-assisted arrests.', 10, 'm9.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(10, 'Maritime Guardian', 'Defender of waterways.', 'Capture 15 suspects using police boats.', 10, 'm10.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(11, 'High-Speed Hunter', 'Catch the fastest criminals.', 'Apprehend 25 suspects after a high-speed chase.', 12, 'm11.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(12, 'Tire Sniper', 'Precision matters.', 'Successfully disable 50 suspect vehicles using spike strips or gunfire.', 8, 'm12.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(13, 'Bounty King', 'Tracking the most wanted.', 'Arrest 10 suspects with a bounty of $50,000+ each.', 16, 'm13.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(14, 'Chase Master', 'For legendary pursuit skills.', 'Complete 100 chases without losing the target.', 12, 'm14.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(15, 'Silent Capture', 'A clean arrest.', 'Arrest 20 suspects without firing a single shot.', 10, 'm15.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(16, 'Hot Pursuit Hero', 'Relentless dedication to the chase.', 'Spend 10 cumulative hours in pursuit mode.', 12, 'm16.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(17, 'Justice Rider', 'Motorcycle enforcement expert.', 'Make 30 arrests while on a police bike.', 8, 'm17.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(18, 'Gridlock Breaker', 'Turning chaos into order.', 'Clear 15 roadblocks set by criminals.', 7, 'm18.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(19, 'Radar Ace', 'Speed enforcement master.', 'Catch 40 speeders using radar gun.', 6, 'm19.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(20, 'Interceptor Elite', 'For precision vehicular takedowns.', 'Immobilize 25 fleeing vehicles without fatalities.', 12, 'm20.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(21, 'Medal of Valor', 'For risking life under heavy fire.', 'Survive and succeed in 10 shootouts with 5+ armed criminals.', 25, 'm21.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(22, 'Blue Heart', 'For sustaining duty injuries.', 'Be critically wounded and recover in 20+ operations.', 6, 'm22.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(23, 'Guardian Angel', 'Protecting the public.', 'Save 20 civilians from active robbery or assault.', 12, 'm23.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(24, 'First Responder', 'Always first on the scene.', 'Be the first officer to respond to 50 emergencies.', 8, 'm24.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(25, 'Operation Savior', 'Rescue heroics.', 'Free 10 kidnapped players alive.', 15, 'm25.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(26, 'Public Trust', 'Earning the people’s respect.', 'Maintain 100% clean internal affairs record for 100 hours.', 9, 'm26.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(27, 'Crisis Commander', 'Leader in chaos.', 'Successfully lead 10 multi-officer raids.', 16, 'm27.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(28, 'Lifesaver Cross', 'Life-saving actions.', 'Revive or heal 30 downed officers.', 12, 'm28.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(29, 'Bomb Disposal Ribbon', 'Master of nerve.', 'Safely disarm 5 planted explosives.', 15, 'm29.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(30, 'Community Guardian', 'Presence of peace.', 'Patrol 500 in-game miles without a civilian complaint.', 10, 'm30.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(31, 'Undercover Ghost', 'Master infiltrator.', 'Spend 10 hours undercover without detection.', 12, 'm31.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(32, 'Tech Enforcer', 'Digital crime stopper.', 'Solve 15 cybercrime RP cases.', 10, 'm32.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(33, 'Sky Marshal', 'Aerial interception.', 'Arrest 10 suspects using aircraft boarding.', 12, 'm33.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(34, 'Sharpshooter Cross', 'Unmatched accuracy.', 'Achieve 100 headshot arrests.', 16, 'm34.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(35, 'Bomb Squad Chief', 'Explosive expertise.', 'Lead 5 bomb threat operations.', 16, 'm35.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(36, 'Tactical Driver', 'Expert wheelman.', 'Perform 50 PIT maneuvers without damage.', 9, 'm36.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(37, 'Forensic Ace', 'Evidence collector.', 'Successfully process 25 crime scenes.', 9, 'm37.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(38, 'Riot Pacifier', 'Crowd control specialist.', 'Defuse 10 riots with minimal force.', 12, 'm38.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(39, 'Hostage Liberator', 'High-stakes rescuer.', 'Free 20 hostages unharmed.', 15, 'm39.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(40, 'Air Support Hero', 'Eye in the sky.', 'Provide 10 hours of aerial overwatch.', 10, 'm40.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(41, 'Long Service Ribbon', 'Years of dedication.', '500 total duty hours.', 20, 'm41.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(42, 'Mentor’s Crest', 'Guiding the new generation.', 'Train 20 rookie officers.', 9, 'm42.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(43, 'Decorated Officer', 'Recognition of excellence.', 'Collect 10 different medals.', 12, 'm43.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(44, 'Chief’s Honor', 'Highest command recognition.', 'Serve as Chief or equivalent for 50 hours.', 18, 'm44.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(45, 'Peacekeeper', 'Rare restraint.', 'Go 30 hours without firing a weapon on duty.', 12, 'm45.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(46, 'City Hero', 'Celebrated public servant.', 'Receive 100 player commendations.', 15, 'm46.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30'),
(47, 'Legend of Los Santos', 'Ultimate law enforcer.', 'Earn every other medal in the system.', 30, 'm47.png', '2025-09-26 02:57:30', '2025-09-26 02:57:30');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `message_text` text NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `sent_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `read_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`id`, `sender_id`, `receiver_id`, `message_text`, `is_read`, `sent_at`, `read_at`) VALUES
(1, 15, 1, 'hey', 1, '2025-09-28 13:43:03', '2025-09-28 13:43:13'),
(2, 1, 15, 'hello, sup?', 1, '2025-09-28 13:43:20', '2025-09-28 13:43:23');

-- --------------------------------------------------------

--
-- Table structure for table `ranks`
--

CREATE TABLE `ranks` (
  `id` int(11) NOT NULL,
  `rank_icon` varchar(255) NOT NULL,
  `rank_name` enum('Founder','Co-Founder','Leader','OG') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ranks`
--

INSERT INTO `ranks` (`id`, `rank_icon`, `rank_name`, `created_at`, `updated_at`) VALUES
(1, 'founder.png', 'Founder', '2025-09-26 13:08:19', '2025-09-26 13:08:19'),
(2, 'co-founder.png', 'Co-Founder', '2025-09-26 05:56:48', '2025-09-26 05:56:48'),
(3, 'leader.png', 'Leader', '2025-09-26 05:56:51', '2025-09-26 05:56:51'),
(4, 'og.png', 'OG', '2025-09-26 05:56:53', '2025-09-26 05:56:53');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `profile_picture` varchar(255) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `rank_id` int(11) NOT NULL,
  `username` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `status` enum('Active','Semi-active','In-active','Kicked') NOT NULL,
  `role_id` int(11) NOT NULL,
  `special_role` enum('Owner','Co-Owner') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `profile_picture`, `name`, `rank_id`, `username`, `password`, `status`, `role_id`, `special_role`, `created_at`, `updated_at`) VALUES
(1, 'profile_1_1758888296.png', 'Trigger', 1, 'trigger', '$2y$10$.moCqTC0JXhszvAqy7B8qOCMzP3ZrAyEK5z3SPkYXM3IyBlbPgZva', 'Active', 1, 'Owner', '2025-09-26 13:23:09', '2025-09-27 13:33:11'),
(3, 'profile_3_1758896776.png', 'Caps', 1, 'caps', '$2y$10$ulO6DmnXVxkStlBgO9xM7uEDhjdaCEOCfoAbe6ZMinl8DnGChTFYm', 'Active', 1, 'Co-Owner', '2025-09-26 13:41:08', '2025-09-27 13:44:03'),
(4, NULL, 'RiFT', 2, 'rift', '$2y$10$YbIpQCkReXpCrzGRky6qQO7XPXN1e0aFFoRQ.cdklOfYEK0w95dau', 'Active', 2, NULL, '2025-09-26 13:47:14', '2025-09-26 17:44:29'),
(6, NULL, 'Gwxzl.', 4, 'harry', '$2y$10$9Z3v8ErO4UX64lSSgPfWt.0LmkEgHS3ExF7cT2kdplSpSJVzZYJn6', 'Active', 4, NULL, '2025-09-26 13:54:36', '2025-09-28 13:18:04'),
(7, NULL, 'Mike', 3, 'mike', '$2y$10$6LbIREtHfle.SyqYr1oC0OIXM.RqokRK9lvPG/qTlPtNfmrClskwi', 'Active', 3, NULL, '2025-09-26 13:59:10', '2025-09-26 17:49:46'),
(8, 'profile_8_1758909340.jpeg', 'giyyu', 3, 'giyyu', '$2y$10$y6n1TvvqoktI0V.VnVJb4ujddUYyf9BzpVWxpHiHKqvBgDZbYBqNa', 'Active', 3, NULL, '2025-09-26 17:51:16', '2025-09-26 17:55:40'),
(11, NULL, 'navi', 4, 'navi', '$2y$10$aWzhXY4kK49PeJi7a.oPu.imJskpbbicvCQE63m1BZUKdSE/s8MdO', 'Active', 4, NULL, '2025-09-26 18:01:49', '2025-09-26 18:01:49'),
(12, NULL, 'shaggy', 4, 'shaggy', '$2y$10$iU3mowWywXDbN5n9htqDxuTxu3jFYc0OJF6EUzQ7YnZ2LKo5B/AjO', 'Active', 4, NULL, '2025-09-26 18:02:48', '2025-09-26 18:02:48'),
(13, NULL, 'darktask', 3, 'darktask', '$2y$10$e2eO90Ptorvc4Ddz3LyFG.6/swCkAckFXmckO8rd7OgpZPbwr7uDe', 'Active', 3, NULL, '2025-09-26 18:03:06', '2025-09-26 18:13:03'),
(14, NULL, 'vesko', 4, 'vesko', '$2y$10$TND3FJXpHWxQDoVrYlJpPOyZr1Sy3jEFw3lV4kdO9Cp75W3.SKmR6', 'Active', 4, NULL, '2025-09-26 18:03:21', '2025-09-26 18:03:21'),
(15, NULL, 'fenrir', 4, 'fenrir', '$2y$10$wunC11OEiSpVzGZMi1TBpuPR247DLxJ119wkRdZj/oKgi3tXOgZ7q', 'Active', 4, NULL, '2025-09-26 18:03:41', '2025-09-26 18:03:41'),
(16, NULL, 'popilito', 4, 'popilito', '$2y$10$nkBDS5fDieD2kZPwxFggq.vTCOAAO6KxzIb5hzzXjEtVI2EpnFyzO', 'Active', 4, NULL, '2025-09-26 18:03:56', '2025-09-27 11:03:24');

-- --------------------------------------------------------

--
-- Table structure for table `warnings`
--

CREATE TABLE `warnings` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `issued_by` int(11) DEFAULT NULL,
  `reason` varchar(255) NOT NULL,
  `severity` enum('1','2','3','4','5') NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `warnings`
--

INSERT INTO `warnings` (`id`, `user_id`, `issued_by`, `reason`, `severity`, `created_at`, `updated_at`) VALUES
(4, 15, 7, 'test', '1', '2025-09-28 03:08:33', '2025-09-28 03:08:33'),
(6, 15, 4, 'attacking member', '2', '2025-09-28 03:51:12', '2025-09-28 03:51:12'),
(7, 6, 4, 'test', '1', '2025-09-28 12:19:26', '2025-09-28 12:19:26'),
(8, 6, 4, 'test', '2', '2025-09-28 12:19:44', '2025-09-28 12:19:44'),
(9, 6, 4, 'test', '3', '2025-09-28 12:19:56', '2025-09-28 12:19:56'),
(10, 6, 1, 'test', '4', '2025-09-28 12:31:49', '2025-09-28 12:31:49'),
(11, 6, 1, 'test', '5', '2025-09-28 12:32:02', '2025-09-28 12:32:02');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `about_us`
--
ALTER TABLE `about_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `awardees`
--
ALTER TABLE `awardees`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `leaderboard_ibfk_2` (`medal_id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `games`
--
ALTER TABLE `games`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `history`
--
ALTER TABLE `history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `matches`
--
ALTER TABLE `matches`
  ADD PRIMARY KEY (`id`),
  ADD KEY `game_id` (`game_id`);

--
-- Indexes for table `medals`
--
ALTER TABLE `medals`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sender_id` (`sender_id`),
  ADD KEY `receiver_id` (`receiver_id`),
  ADD KEY `sent_at` (`sent_at`);

--
-- Indexes for table `ranks`
--
ALTER TABLE `ranks`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `users_ibfk_1` (`rank_id`),
  ADD KEY `users_ibfk_2` (`role_id`);

--
-- Indexes for table `warnings`
--
ALTER TABLE `warnings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_warnings_user` (`user_id`),
  ADD KEY `fk_warnings_issuer` (`issued_by`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `about_us`
--
ALTER TABLE `about_us`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `awardees`
--
ALTER TABLE `awardees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `games`
--
ALTER TABLE `games`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `history`
--
ALTER TABLE `history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `matches`
--
ALTER TABLE `matches`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `medals`
--
ALTER TABLE `medals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `ranks`
--
ALTER TABLE `ranks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `warnings`
--
ALTER TABLE `warnings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `awardees`
--
ALTER TABLE `awardees`
  ADD CONSTRAINT `awardees_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `awardees_ibfk_2` FOREIGN KEY (`medal_id`) REFERENCES `medals` (`id`);

--
-- Constraints for table `matches`
--
ALTER TABLE `matches`
  ADD CONSTRAINT `matches_ibfk_1` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `messages_ibfk_2` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`rank_id`) REFERENCES `ranks` (`id`),
  ADD CONSTRAINT `users_ibfk_2` FOREIGN KEY (`role_id`) REFERENCES `ranks` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `warnings`
--
ALTER TABLE `warnings`
  ADD CONSTRAINT `fk_warnings_issuer` FOREIGN KEY (`issued_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_warnings_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Table structure for table `calendar_events`
--
CREATE TABLE `calendar_events` (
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
  CONSTRAINT `fk_calendar_events_user` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
