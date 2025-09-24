<?php
// Seed 20 films into the catalogue without images
// Usage (PowerShell): php .\scripts\seed_movies.php

require_once __DIR__ . '/../bootstrap.php';

$movies = [
    ['title' => 'Star Wars: Episode I - La Menace fantôme', 'genre' => 'Science Fiction', 'producer' => 'George Lucas', 'length' => 136, 'year' => 1999, 'classification' => 'Everyone', 'synopsis' => "Un jeune Anakin est découvert par des Jedi tandis que la galaxie entre en crise.", 'stock' => 2],
    ['title' => 'The Matrix', 'genre' => 'Dystopian', 'producer' => 'Wachowski', 'length' => 136, 'year' => 1999, 'classification' => 'Everyone', 'synopsis' => "Un pirate découvre la réalité simulée qui emprisonne l'humanité.", 'stock' => 2],
    ['title' => 'Avatar', 'genre' => 'Science Fiction', 'producer' => 'James Cameron', 'length' => 162, 'year' => 2009, 'classification' => 'Everyone', 'synopsis' => "Sur Pandora, un soldat se lie à un peuple et remet en question sa mission.", 'stock' => 1],
    ['title' => 'Gladiator', 'genre' => 'Historical', 'producer' => 'Ridley Scott', 'length' => 155, 'year' => 2000, 'classification' => 'Everyone', 'synopsis' => "Un général déchu devient gladiateur pour venger sa famille et son empire.", 'stock' => 1],
    ['title' => 'Titanic', 'genre' => 'Romance', 'producer' => 'James Cameron', 'length' => 195, 'year' => 1997, 'classification' => 'Everyone', 'synopsis' => "Deux destins se croisent à bord d'un paquebot voué au naufrage.", 'stock' => 1],
    ['title' => 'Jurassic Park', 'genre' => 'Adventure', 'producer' => 'Steven Spielberg', 'length' => 127, 'year' => 1993, 'classification' => 'Everyone', 'synopsis' => "Un parc de dinosaures clonés tourne au chaos.", 'stock' => 1],
    ['title' => 'Mad Max: Fury Road', 'genre' => 'Action', 'producer' => 'George Miller', 'length' => 120, 'year' => 2015, 'classification' => 'Everyone', 'synopsis' => "Dans un désert post-apo, une fuite à haut risque bouscule un tyran.", 'stock' => 2],
    ['title' => 'The Avengers', 'genre' => 'Action', 'producer' => 'Joss Whedon', 'length' => 143, 'year' => 2012, 'classification' => 'Everyone', 'synopsis' => "Des héros s'unissent contre une invasion menée par un dieu malicieux.", 'stock' => 2],
    ['title' => 'Spider-Man: No Way Home', 'genre' => 'Action', 'producer' => 'Jon Watts', 'length' => 148, 'year' => 2021, 'classification' => 'Everyone', 'synopsis' => "Un sort fissure les réalités et ramène d'anciens ennemis.", 'stock' => 1],
    ['title' => 'Toy Story', 'genre' => 'Comedy', 'producer' => 'John Lasseter', 'length' => 81, 'year' => 1995, 'classification' => 'Everyone', 'synopsis' => "Des jouets prennent vie et apprennent l'amitié.", 'stock' => 1],
    ['title' => 'Finding Nemo', 'genre' => 'Comedy', 'producer' => 'Andrew Stanton', 'length' => 100, 'year' => 2003, 'classification' => 'Everyone', 'synopsis' => "Un père poisson traverse l'océan pour retrouver son fils.", 'stock' => 1],
    ['title' => 'The Incredibles', 'genre' => 'Action', 'producer' => 'Brad Bird', 'length' => 115, 'year' => 2004, 'classification' => 'Everyone', 'synopsis' => "Une famille de super-héros reprend du service.", 'stock' => 2],
    ['title' => 'Parasite', 'genre' => 'Thriller', 'producer' => 'Bong Joon-ho', 'length' => 132, 'year' => 2019, 'classification' => 'Everyone', 'synopsis' => "Deux familles s'entremêlent dans une ascension sociale dangereuse.", 'stock' => 1],
    ['title' => 'The Bourne Identity', 'genre' => 'Thriller', 'producer' => 'Doug Liman', 'length' => 119, 'year' => 2002, 'classification' => 'Everyone', 'synopsis' => "Un amnésique traqué cherche son identité.", 'stock' => 1],
    ['title' => 'Skyfall', 'genre' => 'Action', 'producer' => 'Sam Mendes', 'length' => 143, 'year' => 2012, 'classification' => 'Everyone', 'synopsis' => "Bond affronte un ennemi lié au passé de M.", 'stock' => 1],
    ['title' => 'Guardians of the Galaxy', 'genre' => 'Adventure', 'producer' => 'James Gunn', 'length' => 121, 'year' => 2014, 'classification' => 'Everyone', 'synopsis' => "Des marginaux sauvent la galaxie avec humour et musique.", 'stock' => 2],
    ['title' => 'John Wick', 'genre' => 'Action', 'producer' => 'Chad Stahelski', 'length' => 101, 'year' => 2014, 'classification' => '-12', 'synopsis' => "Un ancien tueur reprend les armes après une perte personnelle.", 'stock' => 1],
    ['title' => 'Mission: Impossible – Fallout', 'genre' => 'Action', 'producer' => 'Christopher McQuarrie', 'length' => 147, 'year' => 2018, 'classification' => 'Everyone', 'synopsis' => "Des plans dérapent, l'équipe doit empêcher une catastrophe mondiale.", 'stock' => 1],
    ['title' => 'The Prestige', 'genre' => 'Mystery', 'producer' => 'Christopher Nolan', 'length' => 130, 'year' => 2006, 'classification' => 'Everyone', 'synopsis' => "Deux illusionnistes rivaux se livrent une guerre d'ingéniosité.", 'stock' => 1],
    ['title' => 'Shutter Island', 'genre' => 'Thriller', 'producer' => 'Martin Scorsese', 'length' => 138, 'year' => 2010, 'classification' => 'Everyone', 'synopsis' => "Un marshal enquête sur une disparition dans un asile isolé.", 'stock' => 1],
];

$added = 0;
foreach ($movies as $m) {
    // Skip if a film with same title already exists
    $existing = db_select_one("SELECT id FROM medias WHERE title = ? AND type = 'film'", [$m['title']]);
    if (!empty($existing['id'])) {
        echo "Déjà présent: {$m['title']} (ID {$existing['id']})\n";
        continue;
    }

    $id = create_media_movie(
        $m['title'],
        null, // image
        'film',
        $m['genre'],
        $m['producer'],
        (int)$m['length'],
        (int)$m['year'],
        $m['classification'],
        $m['synopsis'],
        (int)$m['stock']
    );

    if ($id) {
        echo "Ajouté: {$m['title']} (ID {$id})\n";
        $added++;
    } else {
        echo "Échec: {$m['title']}\n";
    }
}

echo "Total ajoutés: {$added}\n";
