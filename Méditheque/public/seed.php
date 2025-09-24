<?php
// Admin-only web entry to run all seeders without CLI
// Visit: http://localhost/seed.php (must be logged in as admin)

require_once __DIR__ . '/../bootstrap.php';

header('Content-Type: text/plain; charset=utf-8');

if (!is_admin()) {
    http_response_code(403);
    echo "Accès refusé. Connectez-vous en admin.";
    exit;
}

echo "=== Démarrage seeders (films, livres, jeux) ===\n\n";

// Each seeder echoes its own output
require_once __DIR__ . '/../scripts/seed_movies.php';
echo "\n";
require_once __DIR__ . '/../scripts/seed_books.php';
echo "\n";
require_once __DIR__ . '/../scripts/seed_games.php';

echo "\nTerminé.\n";
