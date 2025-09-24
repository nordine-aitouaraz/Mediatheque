<?php
require_once __DIR__ . '/../bootstrap.php';

header('Content-Type: text/plain; charset=utf-8');

if (!function_exists('is_admin') || !is_admin()) {
    http_response_code(403);
    echo "Accès refusé. Connectez-vous en admin.\n";
    exit;
}

$rows = db_select("SELECT id, title, type, image FROM medias ORDER BY id ASC");
$missing = [];

foreach ($rows as $r) {
    $img = $r['image'] ?? '';
    $hasFile = ($img && file_exists(IMG_UPLOAD_PATH . $img));
    if (!$img || !$hasFile) {
        $missing[] = $r;
    }
}

if (empty($missing)) {
    echo "Tous les médias ont une image valide.\n";
    exit;
}

echo "Titres sans image (ou fichier manquant):\n";
foreach ($missing as $m) {
    $id = (int)$m['id'];
    $type = $m['type'];
    $img = $m['image'] ?? '';
    echo "#{$id} [{$type}] " . $m['title'] . ($img ? " (image: {$img} introuvable)" : " (aucune image)") . "\n";
}
