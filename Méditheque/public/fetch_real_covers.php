<?php
// Admin-only endpoint: fetch real covers from public APIs and assign to medias
// Books: Open Library (by ISBN if present, otherwise search by title)
// Films: OMDb (API key optional but recommended)
// Games: RAWG (API key optional)

require_once __DIR__ . '/../bootstrap.php';

header('Content-Type: text/plain; charset=utf-8');

if (!function_exists('is_admin') || !is_admin()) {
    http_response_code(403);
    echo "Accès refusé. Connectez-vous en admin.\n";
    exit;
}

if (!is_dir(IMG_UPLOAD_PATH)) {
    @mkdir(IMG_UPLOAD_PATH, 0777, true);
}

function http_get_json($url) {
    $opts = [
        'http' => [
            'method' => 'GET',
            'header' => [
                'Accept: application/json'
            ],
            'timeout' => 10
        ]
    ];
    $ctx = stream_context_create($opts);
    $raw = @file_get_contents($url, false, $ctx);
    if ($raw === false) return null;
    $data = json_decode($raw, true);
    return $data;
}

function download_image_to_covers($url, $baseName) {
    $ext = pathinfo(parse_url($url, PHP_URL_PATH), PATHINFO_EXTENSION);
    if (!$ext) $ext = 'jpg';
    $filename = time() . '_' . rand(1000,9999) . '_' . preg_replace('/[^a-z0-9_-]/i','_', $baseName) . '.' . $ext;
    $dest = IMG_UPLOAD_PATH . $filename;
    $img = @file_get_contents($url);
    if ($img === false) return null;
    if (@file_put_contents($dest, $img) === false) return null;
    return $filename;
}

function fetch_book_cover($title, $isbn) {
    // Prefer ISBN via Open Library
    if ($isbn) {
        $isbn = preg_replace('/[^0-9Xx]/','',$isbn);
        $coverUrl = "https://covers.openlibrary.org/b/isbn/{$isbn}-L.jpg";
        // OpenLibrary returns a 1x1 gif for missing covers; try to detect by size
        return download_image_to_covers($coverUrl, 'book_' . $isbn) ?: null;
    }
    // Fallback: search by title
    $q = urlencode($title);
    $data = http_get_json("https://openlibrary.org/search.json?title={$q}&limit=1");
    $coverId = $data['docs'][0]['cover_i'] ?? null;
    if ($coverId) {
        $coverUrl = "https://covers.openlibrary.org/b/id/{$coverId}-L.jpg";
        return download_image_to_covers($coverUrl, 'book_' . $coverId);
    }
    return null;
}

function fetch_movie_poster($title, $year) {
    $apiKey = defined('OMDB_API_KEY') ? (string) constant('OMDB_API_KEY') : '';
    $t = urlencode($title);
    $y = $year ? '&y=' . urlencode($year) : '';
    $url = $apiKey
        ? "http://www.omdbapi.com/?apikey={$apiKey}&t={$t}{$y}"
        : "http://www.omdbapi.com/?t={$t}{$y}";
    $data = http_get_json($url);
    $poster = $data['Poster'] ?? '';
    if ($poster && strtolower($poster) !== 'n/a') {
        return download_image_to_covers($poster, 'movie_' . preg_replace('/\s+/', '_', $title));
    }
    return null;
}

function fetch_game_cover($title) {
    $apiKey = defined('RAWG_API_KEY') ? (string) constant('RAWG_API_KEY') : '';
    $q = urlencode($title);
    $url = "https://api.rawg.io/api/games?search={$q}&page_size=1" . ($apiKey ? "&key={$apiKey}" : '');
    $data = http_get_json($url);
    $result = $data['results'][0] ?? null;
    $img = $result['background_image'] ?? '';
    if ($img) {
        return download_image_to_covers($img, 'game_' . preg_replace('/\s+/', '_', $title));
    }
    return null;
}

// Get medias joined to specific tables to have metadata
// Select all; we'll skip those already having a valid file
$books = db_select("SELECT m.id, m.title, m.type, m.genre, m.stock, m.image, b.isbn FROM medias m JOIN books b ON b.media_id=m.id");
$movies = db_select("SELECT m.id, m.title, m.type, m.genre, m.stock, m.image, v.year FROM medias m JOIN movies v ON v.media_id=m.id");
$games = db_select("SELECT m.id, m.title, m.type, m.genre, m.stock, m.image FROM medias m JOIN games g ON g.media_id=m.id");

// Simpler fetch: we’ll re-check file existence before updating
$updated = 0; $skipped = 0; $errors = 0;

echo "== LIVRES ==\n";
foreach ($books as $b) {
    $id = (int)$b['id'];
    if (!empty($b['image']) && file_exists(IMG_UPLOAD_PATH . $b['image'])) { $skipped++; continue; }
    $file = fetch_book_cover($b['title'], $b['isbn'] ?? '');
    if ($file) {
        if (update_media($id, $b['title'], $file, 'livre', $b['genre'], (int)$b['stock'])) { $updated++; echo "OK #$id: {$b['title']} -> $file\n"; }
        else { $errors++; echo "ERREUR DB #$id: {$b['title']}\n"; }
    } else { echo "AUCUNE COUVERTURE: {$b['title']}\n"; }
}

echo "\n== FILMS ==\n";
foreach ($movies as $v) {
    $id = (int)$v['id'];
    if (!empty($v['image']) && file_exists(IMG_UPLOAD_PATH . $v['image'])) { $skipped++; continue; }
    $file = fetch_movie_poster($v['title'], $v['year'] ?? '');
    if ($file) {
        if (update_media($id, $v['title'], $file, 'film', $v['genre'], (int)$v['stock'])) { $updated++; echo "OK #$id: {$v['title']} -> $file\n"; }
        else { $errors++; echo "ERREUR DB #$id: {$v['title']}\n"; }
    } else { echo "AUCUNE AFFICHE: {$v['title']}\n"; }
}

echo "\n== JEUX ==\n";
foreach ($games as $g) {
    $id = (int)$g['id'];
    if (!empty($g['image']) && file_exists(IMG_UPLOAD_PATH . $g['image'])) { $skipped++; continue; }
    $file = fetch_game_cover($g['title']);
    if ($file) {
        if (update_media($id, $g['title'], $file, 'jeu', $g['genre'], (int)$g['stock'])) { $updated++; echo "OK #$id: {$g['title']} -> $file\n"; }
        else { $errors++; echo "ERREUR DB #$id: {$g['title']}\n"; }
    } else { echo "AUCUNE JAQUETTE: {$g['title']}\n"; }
}

echo "\nTerminé. MAJ: $updated | Ignorés: $skipped | Erreurs: $errors\n";
