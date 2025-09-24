-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Sep 19, 2025 at 09:55 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.16

START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mediatheque_review`
--

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `media_id` int UNSIGNED NOT NULL,
  `isbn` bigint UNSIGNED NOT NULL,
  `author` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `pages` smallint UNSIGNED NOT NULL,
  `year_published` smallint UNSIGNED NOT NULL,
  `summary` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`media_id`, `isbn`, `author`, `pages`, `year_published`, `summary`) VALUES
(45, 2818061989, 'Emmanuel Carrère', 560, 2025, 'Cette nuit-là, rassemblés tous les trois autour de notre mère, nous avons pour la dernière fois fait kolkhoze.'),
(46, 2344062815, 'Eiichiro Oda', 208, 2025, 'L’intervention de l’équipage des géants apporte une lueur d’espoir à Luffy et ses amis dans leur tentative de s’évader de l’île futuriste, mais c’était sans compter l’arrivée des cinq doyens venus leur barrer le chemin ! Pendant ce temps, le monde entier frémit à l’écoute du message de Végapunk dont la diffusion vient tout juste de débuter… Les aventures de Luffy à la poursuite du One Piece continuent !'),
(47, 2111103163573, 'J.K. Rowling', 896, 2023, 'Cette année, Harry a dix-sept ans et ne retourne pas à Poudlard. Avec Ron et Hermione, il se consacre à la dernière mission confiée par Dumbledore. Mais le Seigneur des Ténèbres règne en maître. Traqués, les trois fidèles amis sont contraints à la clandestinité. D&#039;épreuves en révélations, le courage, les choix et les sacrifices de Harry seront déterminants dans la lutte contre les forces du Mal.'),
(50, 2290391174, 'Freida McFadden', 416, 2023, 'Chaque jour, Millie fait le ménage dans la belle maison des Winchester, une riche famille new-yorkaise. Elle récupère aussi leur fille à l&#039;école et prépare les repas avant d&#039;aller se coucher dans sa chambre, au grenier. Pour la jeune femme, ce nouveau travail est une chance inespérée. L&#039;occasion de repartir de zéro. Mais, sous des dehors respectables, sa patronne se montre de plus en plus instable et toxique. Et puis il y a aussi cette rumeur dérangeante qui court dans le quartier : Mme Winchester aurait tenté de noyer sa fille quelques années auparavant. Heureusement, le charmant M. Winchester est là pour rendre la situation plus supportable. Mais le danger se tapit parfois sous des apparences trompeuses. Et lorsque Millie découvre que la porte de sa chambre mansardée ne ferme que de l&#039;extérieur, il est peut-être déjà trop tard...'),
(51, 23812250310, 'Kate Quinn', 744, 2023, '1940. Alors que l&amp;amp;#039;Angleterre se prépare à combattre les nazis, trois femmes très différentes répondent à l&amp;amp;#039;appel d&amp;amp;#039;un mystérieux domaine, Bletchley Park, où les cerveaux les plus brillants de Grande-Bretagne sont formés à casser les codes de l&amp;amp;#039;armée allemande. La pétulante et belle débutante, Osla  ; l&amp;amp;#039;impérieuse et autodidacte Mab, et enfin, la vieille fille du village, Beth. Mais la guerre, le deuil et une sombre trahison sépareront les trois amies désormais ennemies... jusqu&amp;amp;#039;à ce qu&amp;amp;#039;elles soient de nouveau réunies, quelques années plus tard, par une mystérieuse lettre codée. Un traître émerge des ombres de leur passé, forçant les trois jeunes femmes à renouer leur vieille alliance pour casser un dernier code. Mais chaque pétale qu&amp;amp;#039;elles effeuillent du Code Rose les rapproche du danger et de leur véritable ennemi...'),
(52, 2381222383, 'Claire Mcgowan', 384, 2023, 'Alison organise une réunion d&#039;anciens camarades d&#039;Oxford pour fêter une amitié longue d&#039;un quart de siècle. Entre-temps, elle s&#039;est mariée avec Mike, avocat d&#039;affaires, dont elle a eu deux enfants. Elle vit dans la maison de ses rêves dans le Kent. Elle a réussi sa vie, et elle a bien l&#039;intention d&#039;en faire la démonstration lors de ces retrouvailles.  Mais la fête vire au drame lorsque Karen, la meilleure amie d&#039;Alison, fait irruption dans la maison, en état de choc. Elle affirme que le mari d&#039;Alison l&#039;a violée. Mike jure qu&#039;il est innocent. À qui se fier ? Ce douloureux épisode fait resurgir les plus sombres souvenirs de leurs années de fac. Et certains sont prêts à tuer pour que ces souvenirs restent des secrets bien gardés.'),
(53, 2711611329, 'Georges Canguilhem', 304, 2000, 'Les études réunies dans cet ouvrage datent des années 1945-50, à l&#039;exception de la dernière. Depuis quarante ans l&#039;auteur n&#039;a pas ignoré les découvertes et les révolutions conceptuelles dans les sciences biologiques. Il n&#039;a donc pas répugné à reconnaître l&#039;archaïsme de certaines de ses premières positions et propositions. Mais il maintient que « nouvelle connaissance » n&#039;entraîne pas, pour le philosophe, l&#039;abandon du projet inspirateur de La connaissance de la vie : s&#039;interroger sur l&#039;étonnant opportunisme de la relation des vivants avec leur milieux, sur l&#039;originalité de cette présence au monde qu&#039;on nomme la vie, alors même que, selon un grand biologiste français, « on n&#039;interroge plus la vie aujourd&#039;hui dans les laboratoires ».'),
(54, 2073113206, 'Giuliano Da Empoli', 160, 2025, '&amp;amp;quot;Aujourd&amp;amp;#039;hui, l&amp;amp;#039;heure des prédateurs a sonné et partout les choses évoluent d&amp;amp;#039;une telle façon que tout ce qui doit être réglé le sera par le feu et par l&amp;amp;#039;épée. Ce petit livre est le récit de cette conquête, écrit du point de vue d&amp;amp;#039;un scribe aztèque et à sa manière, par images, plutôt que par concepts, dans le but de saisir le souffle d&amp;amp;#039;un monde, au moment où il sombre dans l&amp;amp;#039;abîme, et l&amp;amp;#039;emprise glacée d&amp;amp;#039;un autre, qui prend sa place.&amp;amp;quot; Giuliano da Empoli nous livre le compte-rendu aussi haletant que glaçant de ses pérégrinations au pays de la puissance, de New York à Riyad, de l&amp;amp;#039;ONU au Ritz-Carlton de MBS. Il nous guide de l&amp;amp;#039;autre côté du miroir, là où le pouvoir s&amp;amp;#039;acquiert par des actions irréfléchies et tapageuses, où des autocrates décomplexés sont à l&amp;amp;#039;affût du maximum de chaos, où les seigneurs de la tech semblent déjà habiter un autre monde, où l&amp;amp;#039;IA s&amp;amp;#039;avère incontrôlable... Aucun doute, l&amp;amp;#039;heure des prédateurs a sonné. L&amp;amp;#039;auteur du Mage du Kremlin les regarde en face, avec la lucidité d&amp;amp;#039;un Machiavel et la hauteur de vue du moraliste.'),
(55, 2017306347, 'Ema Dinkel', 448, 2025, 'La haine est à un pas de danse de l&#039;amour. Danseuse talentueuse, Iris touche enfin son rêve du bout des doigts : son club est sélectionné pour le prestigieux Gala des Sept Danses, une opportunité en or pour intégrer une grande école. Mais l’aventure prend une tournure inattendue lorsque la troupe se voit imposer une collaboration avec… l’équipe de football  !   D’abord réticents, les joueurs acceptent le défi, motivés par l’enjeu académique et surtout financier de ce concours. Chaque danseuse est dès lors associée à un footballeur, et Iris se retrouve forcée de faire équipe avec Ange, un garçon qu’elle connaît trop bien et qu’elle préférerait éviter. Car, s’ils ont grandi ensemble, la complicité d’autrefois s’est brisée après un drame qui a bouleversé leurs familles. Depuis, non seulement ils s’évitent, mais ils se détestent. Forcés de s’entraîner ensemble pendant un an, Iris et Ange enchaînent tensions et rivalités à chaque pas. Leur danse a ses propres règles, et celles-ci pourraient bien tout changer.');

-- --------------------------------------------------------

--
-- Table structure for table `borrow_list`
--

CREATE TABLE `borrow_list` (
  `id` int UNSIGNED NOT NULL,
  `user_id` int UNSIGNED NOT NULL,
  `media_id` int UNSIGNED NOT NULL,
  `borrow_date` date NOT NULL,
  `return_delay` int NOT NULL,
  `status` enum('borrowed','returned') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `borrow_list`
--

INSERT INTO `borrow_list` (`id`, `user_id`, `media_id`, `borrow_date`, `return_delay`, `status`) VALUES
(6, 3, 44, '2025-09-08', 3, 'returned'),
(7, 3, 47, '2025-09-08', 0, 'returned'),
(8, 3, 47, '2025-09-08', 3, 'returned'),
(9, 3, 48, '2025-07-09', 64, 'returned'),
(10, 3, 40, '2025-09-09', 0, 'returned'),
(11, 3, 42, '2025-09-09', 0, 'returned'),
(12, 4, 36, '2025-09-09', 0, 'returned'),
(13, 4, 36, '2025-09-09', 0, 'returned'),
(14, 4, 48, '2025-09-09', 0, 'returned'),
(15, 3, 36, '2025-09-09', 0, 'returned'),
(16, 6, 38, '2025-09-09', 0, 'returned'),
(17, 3, 36, '2025-09-10', 0, 'returned'),
(18, 4, 36, '2025-09-11', 0, 'returned'),
(19, 7, 36, '2025-09-12', 0, 'returned'),
(20, 3, 54, '2025-09-12', 4, 'returned'),
(21, 4, 35, '2025-09-15', 0, 'returned'),
(22, 3, 49, '2025-09-16', 0, 'returned'),
(23, 3, 49, '2025-09-16', 0, 'returned'),
(24, 3, 56, '2025-08-04', 43, 'returned'),
(25, 3, 35, '2025-08-15', 32, 'returned'),
(26, 3, 55, '2025-09-17', 0, 'returned'),
(27, 3, 55, '2025-09-17', 0, 'returned'),
(28, 3, 36, '2025-09-17', 0, 'returned'),
(29, 3, 37, '2025-09-17', -1, 'borrowed'),
(30, 3, 36, '2025-09-19', 0, 'returned'),
(31, 3, 36, '2025-09-19', 0, 'returned');

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int NOT NULL,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `read_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `games`
--

CREATE TABLE `games` (
  `media_id` int UNSIGNED NOT NULL,
  `editor` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `platform` set('PC','PlayStation','Xbox','Nintendo','Mobile') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `minimum_age` enum('3','7','12','16','18') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `games`
--

INSERT INTO `games` (`media_id`, `editor`, `platform`, `minimum_age`, `description`) VALUES
(48, 'EA Sports', 'PC,PlayStation,Xbox', '3', 'Le club vous appartient dans EA SPORTS FC™ 26. Jouez à votre façon avec une expérience de jeu remaniée grâce aux retours de la communauté FC. Le nouveau préréglage de jouabilité réaliste offre une expérience de football plus vraie que nature en mode Carrière, tandis que le préréglage de jouabilité compétitive – basé sur des fondamentaux peaufinés, une cohérence accrue et une réactivité améliorée – est parfait pour jouer dans Football Ultimate Team™ et Clubs.'),
(49, 'EA', 'PC,PlayStation,Xbox', '16', 'L&#039;expérience de guerre totale ultime. Participez à des combats d&#039;infanterie acharnés. Déchirez les cieux lors de combats aériens épiques. Détruisez l&#039;environnement pour prendre un avantage stratégique. Dans une guerre de chars, d’avions de chasse et d&#039;arsenaux massifs, le plus redoutable, c&#039;est votre escouade. Bienvenue dans Battlefield™ 6.');

-- --------------------------------------------------------

--
-- Table structure for table `medias`
--

CREATE TABLE `medias` (
  `id` int UNSIGNED NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `stock` int UNSIGNED NOT NULL,
  `type` enum('livre','film','jeu') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `genre` enum('Science Fiction','Fantasy','Horror','Mystery','Thriller','Romance','Historical','Comedy','Adventure','Dystopian','Supernatural','Crime / Detective','Action') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medias`
--

INSERT INTO `medias` (`id`, `title`, `stock`, `type`, `genre`, `image`) VALUES
(35, 'Les Evades', 1, 'film', 'Science Fiction', '1757336557_les_evades.png'),
(36, 'Le Parrain', 1, 'film', 'Science Fiction', '1757941291_le_parrain.jpg'),
(37, 'The Dark Knight', 0, 'film', 'Thriller', '1757082429_dark_knight.png'),
(38, 'Le Seigneur des anneaux : Le Retour du roi', 3, 'film', 'Adventure', '1757083404_seigneur_des_anneaux_retour_du_roi.jpg'),
(39, 'La liste de Schindler', 1, 'film', 'Historical', '1757083554_la_liste_de_schindler.jpg'),
(40, 'Forrest Gump', 1, 'film', 'Romance', '1757083863_forrest_gump.png'),
(41, 'Inception', 2, 'film', 'Science Fiction', '1757313897_inception.jpg'),
(42, 'Interstellar', 3, 'film', 'Science Fiction', '1757314045_interstellar.gif'),
(43, 'Il faut sauver le soldat Ryan', 1, 'film', 'Historical', '1757314200_il_faut_sauver_soldat_ryan.jpg'),
(44, 'Le Roi lion', 2, 'film', 'Adventure', '1757314738_roi_lion.jpg'),
(45, 'Kolkhoze', 1, 'livre', 'Science Fiction', '1757335634_Kolkhoze.jpg'),
(46, 'One Piece - Tome 110', 4, 'livre', 'Action', '1757315865_One-Piece-Edition-originale-Tome-110.jpg'),
(47, 'Harry Potter et les Reliques de la Mort', 2, 'livre', 'Fantasy', '1757316101_Harry-Potter-et-les-Reliques-de-la-Mort.jpg'),
(48, 'FC 26', 2, 'jeu', 'Action', '1757316241_FC26.jpg'),
(49, 'Battlefield 6', 2, 'jeu', 'Science Fiction', '1757335844_battlefield6.jpg'),
(50, 'La Femme de Menage', 1, 'livre', 'Thriller', '1757422889_la_femme_de_menage.png'),
(51, 'Le Code Rose', 1, 'livre', 'Historical', '1757424886_code_rose.jpg'),
(52, 'Personne ne doit savoir', 1, 'livre', 'Romance', '1757425106_personne_ne_doit_savoir.gif'),
(53, 'Les connaisance de la vie', 1, 'livre', 'Historical', '1757425329_les_connaisances_de_la_vie.jpg'),
(54, 'L\'heure des predateurs', 1, 'livre', 'Science Fiction', '1757425578_l\'heure_des_predateurs.png'),
(55, 'Altitude', 2, 'livre', 'Adventure', '1757426004_altitude.jpg'),
(56, 'Tarzan', 1, 'film', 'Science Fiction', '1757504634_tarzan.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `movies`
--

CREATE TABLE `movies` (
  `media_id` int UNSIGNED NOT NULL,
  `producer` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `length` smallint UNSIGNED NOT NULL,
  `year` smallint NOT NULL,
  `classification` enum('-12','-16','-18','Everyone') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `synopsis` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `movies`
--

INSERT INTO `movies` (`media_id`, `producer`, `length`, `year`, `classification`, `synopsis`) VALUES
(35, 'Frank Darabont', 142, 1994, 'Everyone', 'Le banquier Andy Dufresne est arrêté pour avoir tué sa femme et son amant. Après une dure adaptation, il tente d&#039;améliorer les conditions de la prison et de redonner de l&#039;espoir à ses compagnons.'),
(36, 'Francis Ford Coppola', 175, 1972, '-12', 'Le patriarche vieillissant d&amp;amp;amp;amp;amp;amp;amp;amp;amp;amp;amp;amp;amp;amp;amp;amp;amp;amp;#039;une dynastie de la mafia New Yorkaise passe le flambeau de son empire clandestin à son fils réticent.'),
(37, 'Christopher Nolan', 152, 2008, 'Everyone', 'Lorsqu&#039;une menace mieux connue sous le nom du Joker émerge de son passé mystérieux et déclenche le chaos sur la ville de Gotham, Batman doit faire face au plus grand des défis psychologique et physique afin de combattre l&#039;injustice.'),
(38, 'Peter Jackson', 201, 2003, 'Everyone', 'Gandalf et Aragorn mènent le monde des hommes contre l&#039;armée de Sauron pour éloigner son regard de Frodon et Sam lorsqu&#039;ils s&#039;approchent du Mont Destin avec l&#039;Anneau.'),
(39, 'Steven Spielberg', 195, 1993, 'Everyone', 'Dans la Pologne occupée par les Allemands durant la Seconde Guerre mondiale, Oskar Schindler se préoccupe peu à peu de sa main-d&#039;oeuvre juive après avoir été témoin de la persécution des Allemands nazis.'),
(40, 'Robert Zemeckis', 142, 1994, 'Everyone', 'Les présidences de Kennedy et Johnson, le Vietnam, le Watergate et d&#039;autres histoires se déroulent à travers la perspective d&#039;un homme d&#039;Alabama avec un QI de 75.'),
(41, 'Christopher Nolan', 148, 2010, 'Everyone', 'Un voleur qui s&#039;approprie des secrets d&#039;entreprise à l&#039;aide d&#039;une technique de partage de rêves se voit contraint d&#039;effectuer la tâche inverse : implanter une idée dans l&#039;esprit d&#039;un PDG, pour revoir ses enfants.'),
(42, 'Christopher Nolan', 169, 2014, 'Everyone', 'Dans un monde post-apocalyptique et en famine, une équipe d&#039;explorateurs cherche une nouvelle planète habitable pour l&#039;espèce humaine.'),
(43, 'Steven Spielberg', 169, 1998, 'Everyone', 'À la suite du débarquement en Normandie, un groupe de soldats américains passe derrière les lignes ennemies pour récupérer un parachutiste dont les frères ont été tués au combat.'),
(44, 'Roger Allers', 88, 1994, 'Everyone', 'Un lionceau prince héritier est convaincu par son oncle perfide qu&#039;il a causé la mort de son père. Désespéré, il s&#039;enfuit en exil pour apprendre seulement à l&#039;âge adulte son identité et ses responsabilités.'),
(56, 'Chris Buck', 88, 1999, 'Everyone', 'Un homme élevé par des gorilles doit décider où est réellement sa place quand il apprend qu&amp;amp;amp;#039;il est un humain.');

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int NOT NULL,
  `key_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `value` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `key_name`, `value`, `description`, `created_at`, `updated_at`) VALUES
(1, 'site_name', 'Médiatheque', 'Nom du site web', '2025-08-26 14:14:30', '2025-09-18 13:41:10'),
(2, 'maintenance_mode', '0', 'Mode maintenance (0 = désactivé, 1 = activé)', '2025-08-26 14:14:30', '2025-08-26 14:14:30'),
(3, 'max_login_attempts', '5', 'Nombre maximum de tentatives de connexion', '2025-08-26 14:14:30', '2025-08-26 14:14:30'),
(4, 'session_timeout', '3600', 'Timeout de session en secondes', '2025-08-26 14:14:30', '2025-08-26 14:14:30');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int UNSIGNED NOT NULL,
  `first_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `last_name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `admin` tinyint(1) NOT NULL DEFAULT '0',
  `monthly_connections` int DEFAULT '0',
  `total_time_spent` int DEFAULT '0' COMMENT 'Temps total en secondes',
  `last_login` timestamp NULL DEFAULT NULL,
  `session_start` timestamp NULL DEFAULT NULL,
  `last_month_reset` date DEFAULT ((last_day((now() - interval 1 month)) + interval 1 day))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `first_name`, `last_name`, `email`, `password`, `created_at`, `updated_at`, `admin`, `monthly_connections`, `total_time_spent`, `last_login`, `session_start`, `last_month_reset`) VALUES
(1, 'John', 'Doe', 'john@example.com', '$2y$10$/vD8hGtkBJsAae2TiSkbV.jg0bnNDAFv8xBewH14.OKvR0PpeVbq6', '2025-08-26 14:14:30', '2025-08-27 13:29:02', 0, 0, 0, NULL, NULL, '2025-09-01'),
(2, 'Jane', 'Smith', 'jane@example.com', '$2y$10$/vD8hGtkBJsAae2TiSkbV.jg0bnNDAFv8xBewH14.OKvR0PpeVbq6', '2025-08-26 14:14:30', '2025-08-27 13:29:26', 0, 0, 0, NULL, NULL, '2025-09-01'),
(3, 'Admin', 'User', 'admin@example.com', '$2y$10$/vD8hGtkBJsAae2TiSkbV.jg0bnNDAFv8xBewH14.OKvR0PpeVbq6', '2025-08-26 14:14:30', '2025-09-19 08:56:33', 1, 19, 119543, '2025-09-19 08:17:45', '2025-09-19 08:56:33', '2025-09-01'),
(4, 'Cosmin', 'Bilga', 'cosmin@exemple.com', '$2y$10$3nyjsQdDnG.2VJE./.p5au5zIKdfkg3uL3um35gR2AX5P5mhM8/Hi', '2025-08-27 10:17:29', '2025-09-15 12:24:31', 0, 4, 905, '2025-09-15 12:22:47', '2025-09-15 12:24:23', '2025-09-01'),
(5, 'Soumman', 'Guirassy', 'soumman@example.com', '$2y$10$8ipVmXiTmYWCUWXlYwRT0eASVtv7tvL.fAjPmfFMDWTIvAQCnboLy', '2025-08-27 12:58:32', '2025-09-15 12:27:28', 0, 0, 0, NULL, NULL, '2025-09-01'),
(6, 'Cristina', 'Bilga', 'cristina@exemple.com', '$2y$10$ecWtZIN72vp30eMq8anoROQRxisqEl2RmEA8erCX6CwDNUnCSZs.W', '2025-09-09 16:27:27', '2025-09-11 14:22:06', 0, 0, 0, NULL, NULL, '2025-09-01'),
(10, 'Test', 'Test', 'test@example.com', '$2y$10$QnkLXwRomOk6Rdo1GHcOWur2MHBuXq8/fTb0OultUya/vns7LvpZC', '2025-09-15 09:01:07', '2025-09-15 10:18:13', 0, 1, 2047, '2025-09-15 09:44:06', '2025-09-15 10:17:55', '2025-09-01');

-- --------------------------------------------------------

--
-- Stand-in structure for view `user_stats`
-- (See below for the actual view)
--
CREATE TABLE `user_stats` (
`new_users_30d` bigint
,`new_users_7d` bigint
,`total_users` bigint
);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`media_id`),
  ADD UNIQUE KEY `isbn` (`isbn`),
  ADD KEY `media_id` (`media_id`);

--
-- Indexes for table `borrow_list`
--
ALTER TABLE `borrow_list`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `media_id` (`media_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `games`
--
ALTER TABLE `games`
  ADD PRIMARY KEY (`media_id`),
  ADD UNIQUE KEY `media_id_2` (`media_id`),
  ADD KEY `media_id` (`media_id`);

--
-- Indexes for table `medias`
--
ALTER TABLE `medias`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `movies`
--
ALTER TABLE `movies`
  ADD PRIMARY KEY (`media_id`),
  ADD KEY `media_id` (`media_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `key_name` (`key_name`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `email_2` (`email`),
  ADD KEY `idx_users_email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `borrow_list`
--
ALTER TABLE `borrow_list`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `medias`
--
ALTER TABLE `medias`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

-- --------------------------------------------------------

--
-- Structure for view `user_stats`
--
DROP TABLE IF EXISTS `user_stats`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `user_stats`  AS SELECT count(0) AS `total_users`, count((case when (`users`.`created_at` >= (now() - interval 30 day)) then 1 end)) AS `new_users_30d`, count((case when (`users`.`created_at` >= (now() - interval 7 day)) then 1 end)) AS `new_users_7d` FROM `users` ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `books_ibfk_1` FOREIGN KEY (`media_id`) REFERENCES `medias` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `borrow_list`
--
ALTER TABLE `borrow_list`
  ADD CONSTRAINT `borrow_list_ibfk_2` FOREIGN KEY (`media_id`) REFERENCES `medias` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `games`
--
ALTER TABLE `games`
  ADD CONSTRAINT `games_ibfk_1` FOREIGN KEY (`media_id`) REFERENCES `medias` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `movies`
--
ALTER TABLE `movies`
  ADD CONSTRAINT `movies_ibfk_1` FOREIGN KEY (`media_id`) REFERENCES `medias` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
