<?php
// Admin-only endpoint to assign images to medias lacking covers
// - Tries to generate PNG placeholders with title text using GD
// - Falls back to copying default SVGs per type if GD is unavailable

require_once __DIR__ . '/../bootstrap.php';

header('Content-Type: text/plain; charset=utf-8');

if (!function_exists('is_admin') || !is_admin()) {
    http_response_code(403);
    echo "Accès refusé. Veuillez vous connecter en tant qu'administrateur.\n";
    exit;
}

if (!is_dir(IMG_UPLOAD_PATH)) {
    @mkdir(IMG_UPLOAD_PATH, 0777, true);
}

function slugify_filename($text, $suffix = '', $ext = 'png') {
    $text = iconv('UTF-8', 'ASCII//TRANSLIT', $text);
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text ?: 'media');
    return $text . ($suffix ? '_' . $suffix : '') . '.' . $ext;
}

function ensure_default_in_uploads($type) {
    $map = [
        'film' => 'default_movie.svg',
        'livre' => 'default_book.svg',
        'jeu' => 'default_game.svg',
    ];
    $src = __DIR__ . '/assets/images/' . ($map[$type] ?? 'default-cover.svg');
    $destName = basename($src);
    $dest = IMG_UPLOAD_PATH . $destName;
    if (!file_exists($dest) && file_exists($src)) {
        @copy($src, $dest);
    }
    return $destName;
}

function gd_available() {
    return function_exists('imagecreatetruecolor') && function_exists('imagepng');
}

function draw_placeholder_png($title, $type, $filePath) {
    $w = 300; $h = 400;
    $im = imagecreatetruecolor($w, $h);

    // Colors per type
    switch ($type) {
        case 'film':
            $bg = imagecolorallocate($im, 27, 110, 243); // blue
            break;
        case 'livre':
            $bg = imagecolorallocate($im, 36, 161, 72); // green
            break;
        case 'jeu':
            $bg = imagecolorallocate($im, 243, 156, 18); // orange
            break;
        default:
            $bg = imagecolorallocate($im, 90, 90, 90);
    }
    $white = imagecolorallocate($im, 255, 255, 255);

    imagefilledrectangle($im, 0, 0, $w, $h, $bg);

    // Title wrapping using built-in font 5
    $font = 5; // width ~9px, height ~15px
    $charW = imagefontwidth($font);
    $charH = imagefontheight($font);
    $maxChars = max(8, (int) floor(($w - 40) / $charW));

    $words = preg_split('/\s+/', trim($title));
    $lines = [];
    $current = '';
    foreach ($words as $word) {
        if (strlen($current) + strlen($word) + 1 <= $maxChars) {
            $current = $current ? ($current . ' ' . $word) : $word;
        } else {
            $lines[] = $current;
            $current = $word;
        }
    }
    if ($current !== '') $lines[] = $current;
    $lines = array_slice($lines, 0, 6); // cap to 6 lines

    $lineSpacing = 6;
    $totalTextH = count($lines) * $charH + (count($lines) - 1) * $lineSpacing;
    $y = max(20, (int) (($h - $totalTextH) / 2));

    foreach ($lines as $line) {
        $lineW = strlen($line) * $charW;
        $x = (int) (($w - $lineW) / 2);
        imagestring($im, $font, $x, $y, $line, $white);
        $y += $charH + $lineSpacing;
    }

    // Footer bar
    $barH = 28;
    imagefilledrectangle($im, 0, $h - $barH, $w, $h, $white);
    $label = strtoupper($type ?: 'media');
    $labelColor = imagecolorallocate($im, 40, 40, 40);
    $lw = strlen($label) * $charW;
    $lx = (int) (($w - $lw) / 2);
    $ly = (int) ($h - $barH + ($barH - $charH) / 2);
    imagestring($im, $font, $lx, $ly, $label, $labelColor);

    imagepng($im, $filePath);
    imagedestroy($im);
}

// Fetch medias without image or with missing file
$medias = db_select("SELECT id, title, type, genre, stock, image FROM medias ORDER BY id ASC");

$created = 0; $updated = 0; $skipped = 0; $errors = 0;

$useGd = gd_available();
echo $useGd ? "GD détecté: génération d'images PNG.\n" : "GD indisponible: copie d'images par défaut (SVG).\n";

foreach ($medias as $m) {
    $id = (int)$m['id'];
    $title = $m['title'];
    $type = $m['type'];
    $genre = $m['genre'];
    $stock = (int)$m['stock'];
    $img = $m['image'] ?? '';

    $hasFile = ($img && file_exists(IMG_UPLOAD_PATH . $img));
    if ($hasFile) { $skipped++; continue; }

    try {
        if ($useGd) {
            $filename = slugify_filename($title, (string)$id, 'png');
            $dest = IMG_UPLOAD_PATH . $filename;
            draw_placeholder_png($title, $type, $dest);
        } else {
            // fallback: copy default svg by type, one-time copy
            $filename = ensure_default_in_uploads($type);
        }

        if (update_media($id, $title, $filename, $type, $genre, $stock)) {
            $updated++;
            echo "OK #$id: $title -> $filename\n";
        } else {
            $errors++;
            echo "ERREUR MAJ DB #$id: $title\n";
        }
    } catch (Throwable $e) {
        $errors++;
        echo "ERREUR #$id: " . $e->getMessage() . "\n";
    }
}

echo "\nTerminé. Créés/MAJ: $updated | Ignorés (déjà avec cover): $skipped | Erreurs: $errors\n";
