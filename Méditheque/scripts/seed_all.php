<?php
// Run all seeders: movies, books, games (idempotent)
// Usage (PowerShell): php .\scripts\seed_all.php

require_once __DIR__ . '/../bootstrap.php';

echo "=== Seeding films ===\n";
require __DIR__ . '/seed_movies.php';

echo "\n=== Seeding books ===\n";
require __DIR__ . '/seed_books.php';

echo "\n=== Seeding games ===\n";
require __DIR__ . '/seed_games.php';

echo "\nTous les seeders ont terminé.\n";
