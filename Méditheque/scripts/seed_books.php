<?php
// Seed 20 books into the catalogue without images
// Usage (PowerShell): php .\scripts\seed_books.php

require_once __DIR__ . '/../bootstrap.php';

$books = [
    ['title' => 'Dune', 'genre' => 'Science Fiction', 'isbn' => '9780441013593', 'author' => 'Frank Herbert', 'pages' => 688, 'year' => 1965, 'summary' => "Épopée sur la planète Arrakis et la lutte pour l'épice.", 'stock' => 2],
    ['title' => '1984', 'genre' => 'Dystopian', 'isbn' => '9780451524935', 'author' => 'George Orwell', 'pages' => 328, 'year' => 1949, 'summary' => "Un régime totalitaire surveille et réécrit la réalité.", 'stock' => 2],
    ['title' => 'Le Seigneur des Anneaux: La Communauté de l’Anneau', 'genre' => 'Fantasy', 'isbn' => '9780261102354', 'author' => 'J. R. R. Tolkien', 'pages' => 576, 'year' => 1954, 'summary' => "La quête pour détruire l’Anneau de pouvoir commence.", 'stock' => 2],
    ['title' => 'Le Nom de la Rose', 'genre' => 'Mystery', 'isbn' => '9782253031382', 'author' => 'Umberto Eco', 'pages' => 592, 'year' => 1980, 'summary' => "Enquête au sein d’une abbaye médiévale pleine de secrets.", 'stock' => 1],
    ['title' => 'Le Parfum', 'genre' => 'Thriller', 'isbn' => '9782253072330', 'author' => 'Patrick Süskind', 'pages' => 336, 'year' => 1985, 'summary' => "Un homme doté d’un odorat hors du commun franchit l’irreparable.", 'stock' => 1],
    ['title' => 'Fondation', 'genre' => 'Science Fiction', 'isbn' => '9780553293357', 'author' => 'Isaac Asimov', 'pages' => 296, 'year' => 1951, 'summary' => "La psychohistoire prévoit la chute d’un empire galactique.", 'stock' => 2],
    ['title' => 'La Horde du Contrevent', 'genre' => 'Adventure', 'isbn' => '9782070462294', 'author' => 'Alain Damasio', 'pages' => 736, 'year' => 2004, 'summary' => "Une horde lutte contre des vents implacables pour atteindre l’Extrême-Amont.", 'stock' => 1],
    ['title' => 'Neuromancien', 'genre' => 'Science Fiction', 'isbn' => '9782070327630', 'author' => 'William Gibson', 'pages' => 352, 'year' => 1984, 'summary' => "Cyberespace, IA et hackers à l’aube du cyberpunk.", 'stock' => 1],
    ['title' => 'Le Meilleur des mondes', 'genre' => 'Dystopian', 'isbn' => '9782253006328', 'author' => 'Aldous Huxley', 'pages' => 288, 'year' => 1932, 'summary' => "Une société conditionnée pour le bonheur et la stabilité.", 'stock' => 2],
    ['title' => 'Dracula', 'genre' => 'Horror', 'isbn' => '9780141439846', 'author' => 'Bram Stoker', 'pages' => 488, 'year' => 1897, 'summary' => "Le comte vampire sème la terreur en Angleterre.", 'stock' => 1],
    ['title' => 'Sherlock Holmes: Le Chien des Baskerville', 'genre' => 'Crime / Detective', 'isbn' => '9782253003969', 'author' => 'Arthur Conan Doyle', 'pages' => 288, 'year' => 1902, 'summary' => "Une légende meurtrière plane sur la lande.", 'stock' => 1],
    ['title' => 'Orgueil et Préjugés', 'genre' => 'Romance', 'isbn' => '9780141439518', 'author' => 'Jane Austen', 'pages' => 432, 'year' => 1813, 'summary' => "Amour et quiproquos dans la société anglaise.", 'stock' => 2],
    ['title' => 'L’Étranger', 'genre' => 'Historical', 'isbn' => '9782070360026', 'author' => 'Albert Camus', 'pages' => 184, 'year' => 1942, 'summary' => "Un homme confronté à l’absurde et à la justice.", 'stock' => 2],
    ['title' => 'American Gods', 'genre' => 'Supernatural', 'isbn' => '9780062572233', 'author' => 'Neil Gaiman', 'pages' => 640, 'year' => 2001, 'summary' => "Anciens dieux et nouvelles divinités s’affrontent en Amérique.", 'stock' => 1],
    ['title' => 'La Fille du train', 'genre' => 'Thriller', 'isbn' => '9782266260576', 'author' => 'Paula Hawkins', 'pages' => 453, 'year' => 2015, 'summary' => "Un regard par la fenêtre révèle une vérité glaçante.", 'stock' => 1],
    ['title' => 'La Vérité sur l’Affaire Harry Quebert', 'genre' => 'Mystery', 'isbn' => '9782877068128', 'author' => 'Joël Dicker', 'pages' => 672, 'year' => 2012, 'summary' => "Un écrivain enquête sur un meurtre ancien.", 'stock' => 1],
    ['title' => 'Le Trône de Fer', 'genre' => 'Fantasy', 'isbn' => '9780553573404', 'author' => 'George R. R. Martin', 'pages' => 835, 'year' => 1996, 'summary' => "Une lutte féroce pour le pouvoir dans Westeros.", 'stock' => 1],
    ['title' => 'Les Misérables', 'genre' => 'Historical', 'isbn' => '9782070409183', 'author' => 'Victor Hugo', 'pages' => 1232, 'year' => 1862, 'summary' => "Destins croisés dans une France tourmentée.", 'stock' => 1],
    ['title' => 'Da Vinci Code', 'genre' => 'Mystery', 'isbn' => '9780307474278', 'author' => 'Dan Brown', 'pages' => 592, 'year' => 2003, 'summary' => "Un secret enfoui au cœur de l’art et de l’histoire.", 'stock' => 2],
    ['title' => 'Shining', 'genre' => 'Horror', 'isbn' => '9780307743657', 'author' => 'Stephen King', 'pages' => 688, 'year' => 1977, 'summary' => "Un hôtel isolé réveille des forces terrifiantes.", 'stock' => 2],
];

$added = 0;
foreach ($books as $b) {
    // Skip if ISBN already exists (unique)
    $existing = get_media_by_isbn($b['isbn']);
    if (!empty($existing['id'])) {
        echo "Déjà présent (ISBN): {$b['title']} ({$b['isbn']})\n";
        continue;
    }

    $id = create_media_book(
        $b['title'],
        null, // image
        'livre',
        $b['genre'],
        $b['isbn'],
        $b['author'],
        (int)$b['pages'],
        (int)$b['year'],
        $b['summary'],
        (int)$b['stock']
    );

    if ($id) {
        echo "Ajouté: {$b['title']} (ID {$id})\n";
        $added++;
    } else {
        echo "Échec: {$b['title']}\n";
    }
}

echo "Total livres ajoutés: {$added}\n";
