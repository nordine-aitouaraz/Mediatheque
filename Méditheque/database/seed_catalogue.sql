USE mediatheque_review;

-- Idempotent seeding for medias, movies, books, games
-- How to use in phpMyAdmin:
-- 1) Select DB mediatheque_review
-- 2) SQL tab → paste this file content → Go

START TRANSACTION;

-- =====================
-- Films (20 entries)
-- =====================

-- Star Wars: Episode I - La Menace fantôme
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Star Wars: Episode I - La Menace fantôme', 2, 'film', 'Science Fiction', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='Star Wars: Episode I - La Menace fantôme' AND type='film');
SET @mid := (SELECT id FROM medias WHERE title='Star Wars: Episode I - La Menace fantôme' AND type='film' LIMIT 1);
INSERT INTO movies (media_id, producer, length, year, classification, synopsis)
SELECT @mid, 'George Lucas', 136, 1999, 'Everyone', 'Alors que la galaxie vacille, un jeune Anakin Skywalker est découvert par des Jedi.'
WHERE NOT EXISTS (SELECT 1 FROM movies WHERE media_id=@mid);

-- The Matrix
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'The Matrix', 2, 'film', 'Dystopian', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='The Matrix' AND type='film');
SET @mid := (SELECT id FROM medias WHERE title='The Matrix' AND type='film' LIMIT 1);
INSERT INTO movies (media_id, producer, length, year, classification, synopsis)
SELECT @mid, 'Wachowski', 136, 1999, 'Everyone', 'Un pirate découvre la réalité simulée qui emprisonne l''humanité.'
WHERE NOT EXISTS (SELECT 1 FROM movies WHERE media_id=@mid);

-- Avatar
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Avatar', 1, 'film', 'Science Fiction', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='Avatar' AND type='film');
SET @mid := (SELECT id FROM medias WHERE title='Avatar' AND type='film' LIMIT 1);
INSERT INTO movies (media_id, producer, length, year, classification, synopsis)
SELECT @mid, 'James Cameron', 162, 2009, 'Everyone', 'Sur Pandora, un soldat se lie à un peuple et remet en question sa mission.'
WHERE NOT EXISTS (SELECT 1 FROM movies WHERE media_id=@mid);

-- Gladiator
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Gladiator', 1, 'film', 'Historical', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='Gladiator' AND type='film');
SET @mid := (SELECT id FROM medias WHERE title='Gladiator' AND type='film' LIMIT 1);
INSERT INTO movies (media_id, producer, length, year, classification, synopsis)
SELECT @mid, 'Ridley Scott', 155, 2000, 'Everyone', 'Un général déchu devient gladiateur pour venger sa famille et son empire.'
WHERE NOT EXISTS (SELECT 1 FROM movies WHERE media_id=@mid);

-- Titanic
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Titanic', 1, 'film', 'Romance', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='Titanic' AND type='film');
SET @mid := (SELECT id FROM medias WHERE title='Titanic' AND type='film' LIMIT 1);
INSERT INTO movies (media_id, producer, length, year, classification, synopsis)
SELECT @mid, 'James Cameron', 195, 1997, 'Everyone', 'Deux destins se croisent à bord d''un paquebot voué au naufrage.'
WHERE NOT EXISTS (SELECT 1 FROM movies WHERE media_id=@mid);

-- Jurassic Park
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Jurassic Park', 1, 'film', 'Adventure', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='Jurassic Park' AND type='film');
SET @mid := (SELECT id FROM medias WHERE title='Jurassic Park' AND type='film' LIMIT 1);
INSERT INTO movies (media_id, producer, length, year, classification, synopsis)
SELECT @mid, 'Steven Spielberg', 127, 1993, 'Everyone', 'Un parc de dinosaures clonés tourne au chaos.'
WHERE NOT EXISTS (SELECT 1 FROM movies WHERE media_id=@mid);

-- Mad Max: Fury Road
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Mad Max: Fury Road', 2, 'film', 'Action', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='Mad Max: Fury Road' AND type='film');
SET @mid := (SELECT id FROM medias WHERE title='Mad Max: Fury Road' AND type='film' LIMIT 1);
INSERT INTO movies (media_id, producer, length, year, classification, synopsis)
SELECT @mid, 'George Miller', 120, 2015, 'Everyone', 'Dans un désert post-apo, une fuite à haut risque bouscule un tyran.'
WHERE NOT EXISTS (SELECT 1 FROM movies WHERE media_id=@mid);

-- The Avengers
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'The Avengers', 2, 'film', 'Action', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='The Avengers' AND type='film');
SET @mid := (SELECT id FROM medias WHERE title='The Avengers' AND type='film' LIMIT 1);
INSERT INTO movies (media_id, producer, length, year, classification, synopsis)
SELECT @mid, 'Joss Whedon', 143, 2012, 'Everyone', 'Des héros s''unissent contre une invasion menée par un dieu malicieux.'
WHERE NOT EXISTS (SELECT 1 FROM movies WHERE media_id=@mid);

-- Spider-Man: No Way Home
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Spider-Man: No Way Home', 1, 'film', 'Action', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='Spider-Man: No Way Home' AND type='film');
SET @mid := (SELECT id FROM medias WHERE title='Spider-Man: No Way Home' AND type='film' LIMIT 1);
INSERT INTO movies (media_id, producer, length, year, classification, synopsis)
SELECT @mid, 'Jon Watts', 148, 2021, 'Everyone', 'Un sort fissure les réalités et ramène d''anciens ennemis.'
WHERE NOT EXISTS (SELECT 1 FROM movies WHERE media_id=@mid);

-- Toy Story
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Toy Story', 1, 'film', 'Comedy', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='Toy Story' AND type='film');
SET @mid := (SELECT id FROM medias WHERE title='Toy Story' AND type='film' LIMIT 1);
INSERT INTO movies (media_id, producer, length, year, classification, synopsis)
SELECT @mid, 'John Lasseter', 81, 1995, 'Everyone', 'Des jouets prennent vie et apprennent l''amitié.'
WHERE NOT EXISTS (SELECT 1 FROM movies WHERE media_id=@mid);

-- Finding Nemo
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Finding Nemo', 1, 'film', 'Comedy', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='Finding Nemo' AND type='film');
SET @mid := (SELECT id FROM medias WHERE title='Finding Nemo' AND type='film' LIMIT 1);
INSERT INTO movies (media_id, producer, length, year, classification, synopsis)
SELECT @mid, 'Andrew Stanton', 100, 2003, 'Everyone', 'Un père poisson traverse l''océan pour retrouver son fils.'
WHERE NOT EXISTS (SELECT 1 FROM movies WHERE media_id=@mid);

-- The Incredibles
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'The Incredibles', 2, 'film', 'Action', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='The Incredibles' AND type='film');
SET @mid := (SELECT id FROM medias WHERE title='The Incredibles' AND type='film' LIMIT 1);
INSERT INTO movies (media_id, producer, length, year, classification, synopsis)
SELECT @mid, 'Brad Bird', 115, 2004, 'Everyone', 'Une famille de super-héros reprend du service.'
WHERE NOT EXISTS (SELECT 1 FROM movies WHERE media_id=@mid);

-- Parasite
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Parasite', 1, 'film', 'Thriller', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='Parasite' AND type='film');
SET @mid := (SELECT id FROM medias WHERE title='Parasite' AND type='film' LIMIT 1);
INSERT INTO movies (media_id, producer, length, year, classification, synopsis)
SELECT @mid, 'Bong Joon-ho', 132, 2019, 'Everyone', 'Deux familles s''entremêlent dans une ascension sociale dangereuse.'
WHERE NOT EXISTS (SELECT 1 FROM movies WHERE media_id=@mid);

-- The Bourne Identity
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'The Bourne Identity', 1, 'film', 'Thriller', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='The Bourne Identity' AND type='film');
SET @mid := (SELECT id FROM medias WHERE title='The Bourne Identity' AND type='film' LIMIT 1);
INSERT INTO movies (media_id, producer, length, year, classification, synopsis)
SELECT @mid, 'Doug Liman', 119, 2002, 'Everyone', 'Un amnésique traqué cherche son identité.'
WHERE NOT EXISTS (SELECT 1 FROM movies WHERE media_id=@mid);

-- Skyfall
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Skyfall', 1, 'film', 'Action', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='Skyfall' AND type='film');
SET @mid := (SELECT id FROM medias WHERE title='Skyfall' AND type='film' LIMIT 1);
INSERT INTO movies (media_id, producer, length, year, classification, synopsis)
SELECT @mid, 'Sam Mendes', 143, 2012, 'Everyone', 'Bond affronte un ennemi lié au passé de M.'
WHERE NOT EXISTS (SELECT 1 FROM movies WHERE media_id=@mid);

-- Guardians of the Galaxy
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Guardians of the Galaxy', 2, 'film', 'Adventure', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='Guardians of the Galaxy' AND type='film');
SET @mid := (SELECT id FROM medias WHERE title='Guardians of the Galaxy' AND type='film' LIMIT 1);
INSERT INTO movies (media_id, producer, length, year, classification, synopsis)
SELECT @mid, 'James Gunn', 121, 2014, 'Everyone', 'Des marginaux sauvent la galaxie avec humour et musique.'
WHERE NOT EXISTS (SELECT 1 FROM movies WHERE media_id=@mid);

-- John Wick
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'John Wick', 1, 'film', 'Action', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='John Wick' AND type='film');
SET @mid := (SELECT id FROM medias WHERE title='John Wick' AND type='film' LIMIT 1);
INSERT INTO movies (media_id, producer, length, year, classification, synopsis)
SELECT @mid, 'Chad Stahelski', 101, 2014, '-12', 'Un ancien tueur reprend les armes après une perte personnelle.'
WHERE NOT EXISTS (SELECT 1 FROM movies WHERE media_id=@mid);

-- Mission: Impossible – Fallout
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Mission: Impossible – Fallout', 1, 'film', 'Action', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='Mission: Impossible – Fallout' AND type='film');
SET @mid := (SELECT id FROM medias WHERE title='Mission: Impossible – Fallout' AND type='film' LIMIT 1);
INSERT INTO movies (media_id, producer, length, year, classification, synopsis)
SELECT @mid, 'Christopher McQuarrie', 147, 2018, 'Everyone', 'Des plans dérapent, l''équipe doit empêcher une catastrophe mondiale.'
WHERE NOT EXISTS (SELECT 1 FROM movies WHERE media_id=@mid);

-- The Prestige
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'The Prestige', 1, 'film', 'Mystery', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='The Prestige' AND type='film');
SET @mid := (SELECT id FROM medias WHERE title='The Prestige' AND type='film' LIMIT 1);
INSERT INTO movies (media_id, producer, length, year, classification, synopsis)
SELECT @mid, 'Christopher Nolan', 130, 2006, 'Everyone', 'Deux illusionnistes rivaux se livrent une guerre d''ingéniosité.'
WHERE NOT EXISTS (SELECT 1 FROM movies WHERE media_id=@mid);

-- Shutter Island
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Shutter Island', 1, 'film', 'Thriller', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='Shutter Island' AND type='film');
SET @mid := (SELECT id FROM medias WHERE title='Shutter Island' AND type='film' LIMIT 1);
INSERT INTO movies (media_id, producer, length, year, classification, synopsis)
SELECT @mid, 'Martin Scorsese', 138, 2010, 'Everyone', 'Un marshal enquête sur une disparition dans un asile isolé.'
WHERE NOT EXISTS (SELECT 1 FROM movies WHERE media_id=@mid);

-- =====================
-- Livres (20 entries)
-- =====================

-- Dune
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Dune', 2, 'livre', 'Science Fiction', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9780441013593);
SET @mid := (SELECT media_id FROM books WHERE isbn=9780441013593);
SET @mid := IFNULL(@mid, (SELECT id FROM medias WHERE title='Dune' AND type='livre' ORDER BY id DESC LIMIT 1));
INSERT INTO books (media_id, isbn, author, pages, year_published, summary)
SELECT @mid, 9780441013593, 'Frank Herbert', 688, 1965, 'Épopée sur la planète Arrakis et la lutte pour l''épice.'
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9780441013593);

-- 1984
INSERT INTO medias (title, stock, type, genre, image)
SELECT '1984', 2, 'livre', 'Dystopian', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9780451524935);
SET @mid := (SELECT media_id FROM books WHERE isbn=9780451524935);
SET @mid := IFNULL(@mid, (SELECT id FROM medias WHERE title='1984' AND type='livre' ORDER BY id DESC LIMIT 1));
INSERT INTO books (media_id, isbn, author, pages, year_published, summary)
SELECT @mid, 9780451524935, 'George Orwell', 328, 1949, 'Un régime totalitaire surveille et réécrit la réalité.'
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9780451524935);

-- La Communauté de l’Anneau
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Le Seigneur des Anneaux: La Communauté de l’Anneau', 2, 'livre', 'Fantasy', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9780261102354);
SET @mid := (SELECT media_id FROM books WHERE isbn=9780261102354);
SET @mid := IFNULL(@mid, (SELECT id FROM medias WHERE title='Le Seigneur des Anneaux: La Communauté de l’Anneau' AND type='livre' ORDER BY id DESC LIMIT 1));
INSERT INTO books (media_id, isbn, author, pages, year_published, summary)
SELECT @mid, 9780261102354, 'J. R. R. Tolkien', 576, 1954, 'La quête pour détruire l’Anneau de pouvoir commence.'
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9780261102354);

-- Le Nom de la Rose
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Le Nom de la Rose', 1, 'livre', 'Mystery', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9782253031382);
SET @mid := (SELECT media_id FROM books WHERE isbn=9782253031382);
SET @mid := IFNULL(@mid, (SELECT id FROM medias WHERE title='Le Nom de la Rose' AND type='livre' ORDER BY id DESC LIMIT 1));
INSERT INTO books (media_id, isbn, author, pages, year_published, summary)
SELECT @mid, 9782253031382, 'Umberto Eco', 592, 1980, 'Enquête au sein d’une abbaye médiévale pleine de secrets.'
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9782253031382);

-- Le Parfum
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Le Parfum', 1, 'livre', 'Thriller', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9782253072330);
SET @mid := (SELECT media_id FROM books WHERE isbn=9782253072330);
SET @mid := IFNULL(@mid, (SELECT id FROM medias WHERE title='Le Parfum' AND type='livre' ORDER BY id DESC LIMIT 1));
INSERT INTO books (media_id, isbn, author, pages, year_published, summary)
SELECT @mid, 9782253072330, 'Patrick Süskind', 336, 1985, 'Un homme doté d’un odorat hors du commun franchit l’irréparable.'
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9782253072330);

-- Fondation
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Fondation', 2, 'livre', 'Science Fiction', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9780553293357);
SET @mid := (SELECT media_id FROM books WHERE isbn=9780553293357);
SET @mid := IFNULL(@mid, (SELECT id FROM medias WHERE title='Fondation' AND type='livre' ORDER BY id DESC LIMIT 1));
INSERT INTO books (media_id, isbn, author, pages, year_published, summary)
SELECT @mid, 9780553293357, 'Isaac Asimov', 296, 1951, 'La psychohistoire prévoit la chute d’un empire galactique.'
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9780553293357);

-- La Horde du Contrevent
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'La Horde du Contrevent', 1, 'livre', 'Adventure', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9782070462294);
SET @mid := (SELECT media_id FROM books WHERE isbn=9782070462294);
SET @mid := IFNULL(@mid, (SELECT id FROM medias WHERE title='La Horde du Contrevent' AND type='livre' ORDER BY id DESC LIMIT 1));
INSERT INTO books (media_id, isbn, author, pages, year_published, summary)
SELECT @mid, 9782070462294, 'Alain Damasio', 736, 2004, 'Une horde lutte contre des vents implacables pour atteindre l’Extrême-Amont.'
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9782070462294);

-- Neuromancien
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Neuromancien', 1, 'livre', 'Science Fiction', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9782070327630);
SET @mid := (SELECT media_id FROM books WHERE isbn=9782070327630);
SET @mid := IFNULL(@mid, (SELECT id FROM medias WHERE title='Neuromancien' AND type='livre' ORDER BY id DESC LIMIT 1));
INSERT INTO books (media_id, isbn, author, pages, year_published, summary)
SELECT @mid, 9782070327630, 'William Gibson', 352, 1984, 'Cyberespace, IA et hackers à l’aube du cyberpunk.'
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9782070327630);

-- Le Meilleur des mondes
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Le Meilleur des mondes', 2, 'livre', 'Dystopian', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9782253006328);
SET @mid := (SELECT media_id FROM books WHERE isbn=9782253006328);
SET @mid := IFNULL(@mid, (SELECT id FROM medias WHERE title='Le Meilleur des mondes' AND type='livre' ORDER BY id DESC LIMIT 1));
INSERT INTO books (media_id, isbn, author, pages, year_published, summary)
SELECT @mid, 9782253006328, 'Aldous Huxley', 288, 1932, 'Une société conditionnée pour le bonheur et la stabilité.'
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9782253006328);

-- Dracula
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Dracula', 1, 'livre', 'Horror', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9780141439846);
SET @mid := (SELECT media_id FROM books WHERE isbn=9780141439846);
SET @mid := IFNULL(@mid, (SELECT id FROM medias WHERE title='Dracula' AND type='livre' ORDER BY id DESC LIMIT 1));
INSERT INTO books (media_id, isbn, author, pages, year_published, summary)
SELECT @mid, 9780141439846, 'Bram Stoker', 488, 1897, 'Le comte vampire sème la terreur en Angleterre.'
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9780141439846);

-- Le Chien des Baskerville
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Sherlock Holmes: Le Chien des Baskerville', 1, 'livre', 'Crime / Detective', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9782253003969);
SET @mid := (SELECT media_id FROM books WHERE isbn=9782253003969);
SET @mid := IFNULL(@mid, (SELECT id FROM medias WHERE title='Sherlock Holmes: Le Chien des Baskerville' AND type='livre' ORDER BY id DESC LIMIT 1));
INSERT INTO books (media_id, isbn, author, pages, year_published, summary)
SELECT @mid, 9782253003969, 'Arthur Conan Doyle', 288, 1902, 'Une légende meurtrière plane sur la lande.'
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9782253003969);

-- Orgueil et Préjugés
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Orgueil et Préjugés', 2, 'livre', 'Romance', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9780141439518);
SET @mid := (SELECT media_id FROM books WHERE isbn=9780141439518);
SET @mid := IFNULL(@mid, (SELECT id FROM medias WHERE title='Orgueil et Préjugés' AND type='livre' ORDER BY id DESC LIMIT 1));
INSERT INTO books (media_id, isbn, author, pages, year_published, summary)
SELECT @mid, 9780141439518, 'Jane Austen', 432, 1813, 'Amour et quiproquos dans la société anglaise.'
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9780141439518);

-- L’Étranger
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'L’Étranger', 2, 'livre', 'Historical', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9782070360026);
SET @mid := (SELECT media_id FROM books WHERE isbn=9782070360026);
SET @mid := IFNULL(@mid, (SELECT id FROM medias WHERE title='L’Étranger' AND type='livre' ORDER BY id DESC LIMIT 1));
INSERT INTO books (media_id, isbn, author, pages, year_published, summary)
SELECT @mid, 9782070360026, 'Albert Camus', 184, 1942, 'Un homme confronté à l’absurde et à la justice.'
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9782070360026);

-- American Gods
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'American Gods', 1, 'livre', 'Supernatural', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9780062572233);
SET @mid := (SELECT media_id FROM books WHERE isbn=9780062572233);
SET @mid := IFNULL(@mid, (SELECT id FROM medias WHERE title='American Gods' AND type='livre' ORDER BY id DESC LIMIT 1));
INSERT INTO books (media_id, isbn, author, pages, year_published, summary)
SELECT @mid, 9780062572233, 'Neil Gaiman', 640, 2001, 'Anciens dieux et nouvelles divinités s’affrontent en Amérique.'
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9780062572233);

-- La Fille du train
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'La Fille du train', 1, 'livre', 'Thriller', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9782266260576);
SET @mid := (SELECT media_id FROM books WHERE isbn=9782266260576);
SET @mid := IFNULL(@mid, (SELECT id FROM medias WHERE title='La Fille du train' AND type='livre' ORDER BY id DESC LIMIT 1));
INSERT INTO books (media_id, isbn, author, pages, year_published, summary)
SELECT @mid, 9782266260576, 'Paula Hawkins', 453, 2015, 'Un regard par la fenêtre révèle une vérité glaçante.'
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9782266260576);

-- La Vérité sur l’Affaire Harry Quebert
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'La Vérité sur l’Affaire Harry Quebert', 1, 'livre', 'Mystery', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9782877068128);
SET @mid := (SELECT media_id FROM books WHERE isbn=9782877068128);
SET @mid := IFNULL(@mid, (SELECT id FROM medias WHERE title='La Vérité sur l’Affaire Harry Quebert' AND type='livre' ORDER BY id DESC LIMIT 1));
INSERT INTO books (media_id, isbn, author, pages, year_published, summary)
SELECT @mid, 9782877068128, 'Joël Dicker', 672, 2012, 'Un écrivain enquête sur un meurtre ancien.'
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9782877068128);

-- Le Trône de Fer
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Le Trône de Fer', 1, 'livre', 'Fantasy', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9780553573404);
SET @mid := (SELECT media_id FROM books WHERE isbn=9780553573404);
SET @mid := IFNULL(@mid, (SELECT id FROM medias WHERE title='Le Trône de Fer' AND type='livre' ORDER BY id DESC LIMIT 1));
INSERT INTO books (media_id, isbn, author, pages, year_published, summary)
SELECT @mid, 9780553573404, 'George R. R. Martin', 835, 1996, 'Une lutte féroce pour le pouvoir dans Westeros.'
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9780553573404);

-- Les Misérables
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Les Misérables', 1, 'livre', 'Historical', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9782070409183);
SET @mid := (SELECT media_id FROM books WHERE isbn=9782070409183);
SET @mid := IFNULL(@mid, (SELECT id FROM medias WHERE title='Les Misérables' AND type='livre' ORDER BY id DESC LIMIT 1));
INSERT INTO books (media_id, isbn, author, pages, year_published, summary)
SELECT @mid, 9782070409183, 'Victor Hugo', 1232, 1862, 'Destins croisés dans une France tourmentée.'
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9782070409183);

-- Da Vinci Code
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Da Vinci Code', 2, 'livre', 'Mystery', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9780307474278);
SET @mid := (SELECT media_id FROM books WHERE isbn=9780307474278);
SET @mid := IFNULL(@mid, (SELECT id FROM medias WHERE title='Da Vinci Code' AND type='livre' ORDER BY id DESC LIMIT 1));
INSERT INTO books (media_id, isbn, author, pages, year_published, summary)
SELECT @mid, 9780307474278, 'Dan Brown', 592, 2003, 'Un secret enfoui au cœur de l’art et de l’histoire.'
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9780307474278);

-- Shining
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Shining', 2, 'livre', 'Horror', NULL
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9780307743657);
SET @mid := (SELECT media_id FROM books WHERE isbn=9780307743657);
SET @mid := IFNULL(@mid, (SELECT id FROM medias WHERE title='Shining' AND type='livre' ORDER BY id DESC LIMIT 1));
INSERT INTO books (media_id, isbn, author, pages, year_published, summary)
SELECT @mid, 9780307743657, 'Stephen King', 688, 1977, 'Un hôtel isolé réveille des forces terrifiantes.'
WHERE NOT EXISTS (SELECT 1 FROM books WHERE isbn=9780307743657);

-- =====================
-- Jeux (20 entries)
-- =====================

-- The Legend of Zelda: Breath of the Wild
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'The Legend of Zelda: Breath of the Wild', 2, 'jeu', 'Adventure', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='The Legend of Zelda: Breath of the Wild' AND type='jeu');
SET @mid := (SELECT id FROM medias WHERE title='The Legend of Zelda: Breath of the Wild' AND type='jeu' LIMIT 1);
INSERT INTO games (media_id, editor, platform, minimum_age, description)
SELECT @mid, 'Nintendo', 'Nintendo', '12', 'Explorez Hyrule librement et relevez des défis variés.'
WHERE NOT EXISTS (SELECT 1 FROM games WHERE media_id=@mid);

-- The Witcher 3: Wild Hunt
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'The Witcher 3: Wild Hunt', 2, 'jeu', 'Fantasy', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='The Witcher 3: Wild Hunt' AND type='jeu');
SET @mid := (SELECT id FROM medias WHERE title='The Witcher 3: Wild Hunt' AND type='jeu' LIMIT 1);
INSERT INTO games (media_id, editor, platform, minimum_age, description)
SELECT @mid, 'CD Projekt', 'PC,PlayStation,Xbox', '18', 'Un RPG vaste où chaque choix compte.'
WHERE NOT EXISTS (SELECT 1 FROM games WHERE media_id=@mid);

-- Minecraft
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Minecraft', 2, 'jeu', 'Adventure', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='Minecraft' AND type='jeu');
SET @mid := (SELECT id FROM medias WHERE title='Minecraft' AND type='jeu' LIMIT 1);
INSERT INTO games (media_id, editor, platform, minimum_age, description)
SELECT @mid, 'Mojang', 'PC,PlayStation,Xbox,Nintendo,Mobile', '7', 'Créez, explorez et survivez dans un monde de blocs.'
WHERE NOT EXISTS (SELECT 1 FROM games WHERE media_id=@mid);

-- Fortnite
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Fortnite', 2, 'jeu', 'Action', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='Fortnite' AND type='jeu');
SET @mid := (SELECT id FROM medias WHERE title='Fortnite' AND type='jeu' LIMIT 1);
INSERT INTO games (media_id, editor, platform, minimum_age, description)
SELECT @mid, 'Epic Games', 'PC,PlayStation,Xbox,Nintendo,Mobile', '12', 'Battle Royale effréné et construction rapide.'
WHERE NOT EXISTS (SELECT 1 FROM games WHERE media_id=@mid);

-- God of War
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'God of War', 1, 'jeu', 'Action', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='God of War' AND type='jeu');
SET @mid := (SELECT id FROM medias WHERE title='God of War' AND type='jeu' LIMIT 1);
INSERT INTO games (media_id, editor, platform, minimum_age, description)
SELECT @mid, 'Sony Santa Monica', 'PlayStation', '18', 'Kratos affronte dieux et monstres nordiques.'
WHERE NOT EXISTS (SELECT 1 FROM games WHERE media_id=@mid);

-- Horizon Zero Dawn
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Horizon Zero Dawn', 1, 'jeu', 'Science Fiction', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='Horizon Zero Dawn' AND type='jeu');
SET @mid := (SELECT id FROM medias WHERE title='Horizon Zero Dawn' AND type='jeu' LIMIT 1);
INSERT INTO games (media_id, editor, platform, minimum_age, description)
SELECT @mid, 'Guerrilla Games', 'PlayStation,PC', '16', 'Aloy combat des machines dans un monde post-apo.'
WHERE NOT EXISTS (SELECT 1 FROM games WHERE media_id=@mid);

-- Super Mario Odyssey
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Super Mario Odyssey', 2, 'jeu', 'Comedy', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='Super Mario Odyssey' AND type='jeu');
SET @mid := (SELECT id FROM medias WHERE title='Super Mario Odyssey' AND type='jeu' LIMIT 1);
INSERT INTO games (media_id, editor, platform, minimum_age, description)
SELECT @mid, 'Nintendo', 'Nintendo', '3', 'Mario voyage entre des royaumes colorés avec Cappy.'
WHERE NOT EXISTS (SELECT 1 FROM games WHERE media_id=@mid);

-- Overwatch
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Overwatch', 1, 'jeu', 'Action', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='Overwatch' AND type='jeu');
SET @mid := (SELECT id FROM medias WHERE title='Overwatch' AND type='jeu' LIMIT 1);
INSERT INTO games (media_id, editor, platform, minimum_age, description)
SELECT @mid, 'Blizzard', 'PC,PlayStation,Xbox,Nintendo', '12', 'FPS par équipes avec des héros aux capacités uniques.'
WHERE NOT EXISTS (SELECT 1 FROM games WHERE media_id=@mid);

-- Red Dead Redemption 2
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Red Dead Redemption 2', 1, 'jeu', 'Historical', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='Red Dead Redemption 2' AND type='jeu');
SET @mid := (SELECT id FROM medias WHERE title='Red Dead Redemption 2' AND type='jeu' LIMIT 1);
INSERT INTO games (media_id, editor, platform, minimum_age, description)
SELECT @mid, 'Rockstar Games', 'PC,PlayStation,Xbox', '18', 'L''ouest sauvage dans une fresque immersive.'
WHERE NOT EXISTS (SELECT 1 FROM games WHERE media_id=@mid);

-- Assassin’s Creed Valhalla
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Assassin’s Creed Valhalla', 1, 'jeu', 'Historical', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='Assassin’s Creed Valhalla' AND type='jeu');
SET @mid := (SELECT id FROM medias WHERE title='Assassin’s Creed Valhalla' AND type='jeu' LIMIT 1);
INSERT INTO games (media_id, editor, platform, minimum_age, description)
SELECT @mid, 'Ubisoft', 'PC,PlayStation,Xbox', '18', 'Conquérez l’Angleterre en tant que viking.'
WHERE NOT EXISTS (SELECT 1 FROM games WHERE media_id=@mid);

-- League of Legends
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'League of Legends', 2, 'jeu', 'Action', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='League of Legends' AND type='jeu');
SET @mid := (SELECT id FROM medias WHERE title='League of Legends' AND type='jeu' LIMIT 1);
INSERT INTO games (media_id, editor, platform, minimum_age, description)
SELECT @mid, 'Riot Games', 'PC', '12', 'MOBA stratégique à 5 contre 5.'
WHERE NOT EXISTS (SELECT 1 FROM games WHERE media_id=@mid);

-- Apex Legends
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Apex Legends', 1, 'jeu', 'Action', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='Apex Legends' AND type='jeu');
SET @mid := (SELECT id FROM medias WHERE title='Apex Legends' AND type='jeu' LIMIT 1);
INSERT INTO games (media_id, editor, platform, minimum_age, description)
SELECT @mid, 'Respawn', 'PC,PlayStation,Xbox,Nintendo', '16', 'Battle Royale avec héros et déplacements fluides.'
WHERE NOT EXISTS (SELECT 1 FROM games WHERE media_id=@mid);

-- Genshin Impact
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Genshin Impact', 1, 'jeu', 'Fantasy', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='Genshin Impact' AND type='jeu');
SET @mid := (SELECT id FROM medias WHERE title='Genshin Impact' AND type='jeu' LIMIT 1);
INSERT INTO games (media_id, editor, platform, minimum_age, description)
SELECT @mid, 'miHoYo', 'PC,PlayStation,Mobile', '12', 'Action-RPG en monde ouvert inspiré de l''anime.'
WHERE NOT EXISTS (SELECT 1 FROM games WHERE media_id=@mid);

-- Celeste
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Celeste', 1, 'jeu', 'Adventure', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='Celeste' AND type='jeu');
SET @mid := (SELECT id FROM medias WHERE title='Celeste' AND type='jeu' LIMIT 1);
INSERT INTO games (media_id, editor, platform, minimum_age, description)
SELECT @mid, 'Matt Makes Games', 'PC,PlayStation,Xbox,Nintendo', '7', 'Plateformer exigeant sur le dépassement de soi.'
WHERE NOT EXISTS (SELECT 1 FROM games WHERE media_id=@mid);

-- Stardew Valley
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Stardew Valley', 2, 'jeu', 'Romance', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='Stardew Valley' AND type='jeu');
SET @mid := (SELECT id FROM medias WHERE title='Stardew Valley' AND type='jeu' LIMIT 1);
INSERT INTO games (media_id, editor, platform, minimum_age, description)
SELECT @mid, 'ConcernedApe', 'PC,PlayStation,Xbox,Nintendo,Mobile', '7', 'Faites prospérer votre ferme et liez des amitiés.'
WHERE NOT EXISTS (SELECT 1 FROM games WHERE media_id=@mid);

-- Elden Ring
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Elden Ring', 1, 'jeu', 'Fantasy', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='Elden Ring' AND type='jeu');
SET @mid := (SELECT id FROM medias WHERE title='Elden Ring' AND type='jeu' LIMIT 1);
INSERT INTO games (media_id, editor, platform, minimum_age, description)
SELECT @mid, 'FromSoftware', 'PC,PlayStation,Xbox', '16', 'Action-RPG exigeant dans l’Entre-Terre.'
WHERE NOT EXISTS (SELECT 1 FROM games WHERE media_id=@mid);

-- Hades
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Hades', 1, 'jeu', 'Supernatural', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='Hades' AND type='jeu');
SET @mid := (SELECT id FROM medias WHERE title='Hades' AND type='jeu' LIMIT 1);
INSERT INTO games (media_id, editor, platform, minimum_age, description)
SELECT @mid, 'Supergiant Games', 'PC,PlayStation,Xbox,Nintendo', '12', 'Échappez aux Enfers dans un roguelite nerveux.'
WHERE NOT EXISTS (SELECT 1 FROM games WHERE media_id=@mid);

-- Animal Crossing: New Horizons
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Animal Crossing: New Horizons', 2, 'jeu', 'Comedy', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='Animal Crossing: New Horizons' AND type='jeu');
SET @mid := (SELECT id FROM medias WHERE title='Animal Crossing: New Horizons' AND type='jeu' LIMIT 1);
INSERT INTO games (media_id, editor, platform, minimum_age, description)
SELECT @mid, 'Nintendo', 'Nintendo', '3', 'Créez votre île et vivez paisiblement avec des voisins.'
WHERE NOT EXISTS (SELECT 1 FROM games WHERE media_id=@mid);

-- Counter-Strike 2
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Counter-Strike 2', 2, 'jeu', 'Action', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='Counter-Strike 2' AND type='jeu');
SET @mid := (SELECT id FROM medias WHERE title='Counter-Strike 2' AND type='jeu' LIMIT 1);
INSERT INTO games (media_id, editor, platform, minimum_age, description)
SELECT @mid, 'Valve', 'PC', '16', 'FPS compétitif emblématique.'
WHERE NOT EXISTS (SELECT 1 FROM games WHERE media_id=@mid);

-- Forza Horizon 5
INSERT INTO medias (title, stock, type, genre, image)
SELECT 'Forza Horizon 5', 1, 'jeu', 'Adventure', NULL
WHERE NOT EXISTS (SELECT 1 FROM medias WHERE title='Forza Horizon 5' AND type='jeu');
SET @mid := (SELECT id FROM medias WHERE title='Forza Horizon 5' AND type='jeu' LIMIT 1);
INSERT INTO games (media_id, editor, platform, minimum_age, description)
SELECT @mid, 'Playground Games', 'PC,PlayStation,Xbox', '3', 'Course en monde ouvert dans des paysages somptueux.'
WHERE NOT EXISTS (SELECT 1 FROM games WHERE media_id=@mid);

COMMIT;
