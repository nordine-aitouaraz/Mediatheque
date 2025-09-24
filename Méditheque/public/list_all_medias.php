<?php
require_once __DIR__ . '/../bootstrap.php';

header('Content-Type: text/plain; charset=utf-8');

$rows = db_select("SELECT id, title, type FROM medias ORDER BY title ASC");

if (empty($rows)) {
    echo "Aucun média.\n";
    exit;
}

foreach ($rows as $r) {
    echo '#' . (int)$r['id'] . ' [' . $r['type'] . '] ' . $r['title'] . "\n";
}
