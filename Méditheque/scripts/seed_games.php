<?php
// Seed 20 games into the catalogue without images
// Usage (PowerShell): php .\scripts\seed_games.php

require_once __DIR__ . '/../bootstrap.php';

$games = [
    ['title' => 'The Legend of Zelda: Breath of the Wild', 'genre' => 'Adventure', 'editor' => 'Nintendo', 'platform' => 'Nintendo', 'minimum_age' => '12', 'description' => "Explorez Hyrule librement et relevez des défis variés.", 'stock' => 2],
    ['title' => 'The Witcher 3: Wild Hunt', 'genre' => 'Fantasy', 'editor' => 'CD Projekt', 'platform' => 'PC,PlayStation,Xbox', 'minimum_age' => '18', 'description' => "Un RPG vaste où chaque choix compte.", 'stock' => 2],
    ['title' => 'Minecraft', 'genre' => 'Adventure', 'editor' => 'Mojang', 'platform' => 'PC,PlayStation,Xbox,Nintendo,Mobile', 'minimum_age' => '7', 'description' => "Créez, explorez et survivez dans un monde de blocs.", 'stock' => 2],
    ['title' => 'Fortnite', 'genre' => 'Action', 'editor' => 'Epic Games', 'platform' => 'PC,PlayStation,Xbox,Nintendo,Mobile', 'minimum_age' => '12', 'description' => "Battle Royale effréné et construction rapide.", 'stock' => 2],
    ['title' => 'God of War', 'genre' => 'Action', 'editor' => 'Sony Santa Monica', 'platform' => 'PlayStation', 'minimum_age' => '18', 'description' => "Kratos affronte dieux et monstres nordiques.", 'stock' => 1],
    ['title' => 'Horizon Zero Dawn', 'genre' => 'Science Fiction', 'editor' => 'Guerrilla Games', 'platform' => 'PlayStation,PC', 'minimum_age' => '16', 'description' => "Aloy combat des machines dans un monde post-apo.", 'stock' => 1],
    ['title' => 'Super Mario Odyssey', 'genre' => 'Comedy', 'editor' => 'Nintendo', 'platform' => 'Nintendo', 'minimum_age' => '3', 'description' => "Mario voyage entre des royaumes colorés avec Cappy.", 'stock' => 2],
    ['title' => 'Overwatch', 'genre' => 'Action', 'editor' => 'Blizzard', 'platform' => 'PC,PlayStation,Xbox,Nintendo', 'minimum_age' => '12', 'description' => "FPS par équipes avec des héros aux capacités uniques.", 'stock' => 1],
    ['title' => 'Red Dead Redemption 2', 'genre' => 'Historical', 'editor' => 'Rockstar Games', 'platform' => 'PC,PlayStation,Xbox', 'minimum_age' => '18', 'description' => "L'ouest sauvage dans une fresque immersive.", 'stock' => 1],
    ['title' => 'Assassin’s Creed Valhalla', 'genre' => 'Historical', 'editor' => 'Ubisoft', 'platform' => 'PC,PlayStation,Xbox', 'minimum_age' => '18', 'description' => "Conquérez l’Angleterre en tant que viking.", 'stock' => 1],
    ['title' => 'League of Legends', 'genre' => 'Action', 'editor' => 'Riot Games', 'platform' => 'PC', 'minimum_age' => '12', 'description' => "MOBA stratégique à 5 contre 5.", 'stock' => 2],
    ['title' => 'Apex Legends', 'genre' => 'Action', 'editor' => 'Respawn', 'platform' => 'PC,PlayStation,Xbox,Nintendo', 'minimum_age' => '16', 'description' => "Battle Royale avec héros et déplacements fluides.", 'stock' => 1],
    ['title' => 'Genshin Impact', 'genre' => 'Fantasy', 'editor' => 'miHoYo', 'platform' => 'PC,PlayStation,Mobile', 'minimum_age' => '12', 'description' => "Action-RPG en monde ouvert inspiré de l'anime.", 'stock' => 1],
    ['title' => 'Celeste', 'genre' => 'Adventure', 'editor' => 'Matt Makes Games', 'platform' => 'PC,PlayStation,Xbox,Nintendo', 'minimum_age' => '7', 'description' => "Plateformer exigeant sur le dépassement de soi.", 'stock' => 1],
    ['title' => 'Stardew Valley', 'genre' => 'Romance', 'editor' => 'ConcernedApe', 'platform' => 'PC,PlayStation,Xbox,Nintendo,Mobile', 'minimum_age' => '7', 'description' => "Faites prospérer votre ferme et liez des amitiés.", 'stock' => 2],
    ['title' => 'Elden Ring', 'genre' => 'Fantasy', 'editor' => 'FromSoftware', 'platform' => 'PC,PlayStation,Xbox', 'minimum_age' => '16', 'description' => "Action-RPG exigeant dans l’Entre-Terre.", 'stock' => 1],
    ['title' => 'Hades', 'genre' => 'Supernatural', 'editor' => 'Supergiant Games', 'platform' => 'PC,PlayStation,Xbox,Nintendo', 'minimum_age' => '12', 'description' => "Échappez aux Enfers dans un roguelite nerveux.", 'stock' => 1],
    ['title' => 'Animal Crossing: New Horizons', 'genre' => 'Comedy', 'editor' => 'Nintendo', 'platform' => 'Nintendo', 'minimum_age' => '3', 'description' => "Créez votre île et vivez paisiblement avec des voisins.", 'stock' => 2],
    ['title' => 'Counter-Strike 2', 'genre' => 'Action', 'editor' => 'Valve', 'platform' => 'PC', 'minimum_age' => '16', 'description' => "FPS compétitif emblématique.", 'stock' => 2],
    ['title' => 'Forza Horizon 5', 'genre' => 'Adventure', 'editor' => 'Playground Games', 'platform' => 'PC,PlayStation,Xbox', 'minimum_age' => '3', 'description' => "Course en monde ouvert dans des paysages somptueux.", 'stock' => 1],
];

$added = 0;
foreach ($games as $g) {
    // Skip if a game with same title already exists
    $existing = db_select_one("SELECT id FROM medias WHERE title = ? AND type = 'jeu'", [$g['title']]);
    if (!empty($existing['id'])) {
        echo "Déjà présent: {$g['title']} (ID {$existing['id']})\n";
        continue;
    }

    $id = create_media_game(
        $g['title'],
        null, // image
        'jeu',
        $g['genre'],
        $g['editor'],
        $g['platform'],
        $g['minimum_age'],
        $g['description'],
        (int)$g['stock']
    );

    if ($id) {
        echo "Ajouté: {$g['title']} (ID {$id})\n";
        $added++;
    } else {
        echo "Échec: {$g['title']}\n";
    }
}

echo "Total jeux ajoutés: {$added}\n";
