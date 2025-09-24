<?php
// Fonctions utilitaires

/**
 * Sécurise l'affichage d'une chaîne de caractères (protection XSS)
 */
function escape($string)
{
    // Normalize any pre-encoded entities to characters, then escape once
    $normalized = html_entity_decode((string)$string, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    return htmlspecialchars($normalized, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/**
 * Affiche une chaîne sécurisée (échappée)
 */
function e($string)
{
    echo escape($string);
}

/**
 * Retourne une chaîne sécurisée sans l'afficher
 */
function esc($string)
{
    return escape($string);
}

/**
 * Génère une URL absolue
 */
function url($path = '')
{
    $base_url = rtrim(BASE_URL, '/');
    $path = ltrim($path, '/');
    return $base_url . '/' . $path;
}

/**
 * Redirection HTTP
 */
function redirect($path = '')
{
    $url = url($path);
    header("Location: $url");
    exit;
}

/**
 * Génère un token CSRF
 */
function csrf_token()
{
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Vérifie un token CSRF
 */
function verify_csrf_token($token)
{
    if (!isset($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token']) || !is_string($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Définit un message flash
 */
function set_flash($type, $message)
{
    $_SESSION['flash_messages'][$type][] = $message;
}

/**
 * Récupère et supprime les messages flash
 */
function get_flash_messages($type = null)
{
    if (!isset($_SESSION['flash_messages'])) {
        return [];
    }

    if ($type) {
        $messages = $_SESSION['flash_messages'][$type] ?? [];
        unset($_SESSION['flash_messages'][$type]);
        return $messages;
    }

    $messages = $_SESSION['flash_messages'];
    unset($_SESSION['flash_messages']);
    return $messages;
}

/**
 * Vérifie s'il y a des messages flash
 */
function has_flash_messages($type = null)
{
    if (!isset($_SESSION['flash_messages'])) {
        return false;
    }

    if ($type) {
        return !empty($_SESSION['flash_messages'][$type]);
    }

    return !empty($_SESSION['flash_messages']);
}

/**
 * Nettoie une chaîne de caractères
 */
function clean_input($data)
{
    // Accepter null et tableaux : renvoyer une chaîne vide pour null,
    // nettoyer récursivement les tableaux.
    if ($data === null) {
        return '';
    }

    if (is_array($data)) {
        $clean = [];
        foreach ($data as $k => $v) {
            $clean[$k] = clean_input($v);
        }
        return $clean;
    }

    // Normaliser en string, retirer espaces et backslashes
    $data = trim((string)$data);
    $data = stripslashes($data);
    // Optionnel: interdire les balises HTML dans les champs texte usuels
    // (l'échappement est assuré à l'affichage via escape())
    $data = strip_tags($data);
    return $data;
}

/**
 * Valide une adresse email
 */
function validate_email($email)
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Valide une nom/prenom
 */
function validate_name($name)
{
    if (strlen($name) < 2 or strlen($name) > 50)
        return false;
}


/**
 * Valide les titres
 */
function validate_title($title)
{
    return (strlen($title) >= 1 and strlen($title) <= 200);
}

/**
 * Valide les auteurs/realisateurs
 */
function validate_author($author)
{
    return (strlen($author) >= 2 and strlen($author) <= 200);
}


/**
 * Valide les summary/description
 */
function validate_desc($text)
{
    return (strlen($text) <= 2000);
}


/**
 * Valide le ISBN
 */
function validate_isbn_format($isbn)
{
    return ((int) $isbn >= 1000000000 and (int) $isbn <= 9999999999999);
}

/**
 * Valide le ISBN
 */
function validate_pages($pages)
{
    return ((int) $pages >= 1 and (int) $pages <= 9999);
}

/**
 * Valide le durée du film
 */
function validate_movie_length($length)
{
    return ((int) $length >= 1 and (int) $length <= 999);
}

/**
 * Valide l'année de publication
 */
function validate_publish_year($year)
{
    $curr_year = date("Y");
    return ((int) $year >= 1900 and (int) $year <= $curr_year);
}


/**
 * Valide les titres
 */
function validate_stock($stock)
{
    return ((int) $stock >= 1);
}

/**
 * Génère un mot de passe sécurisé
 */
function generate_password($length = 12)
{
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ!@#$%^&*()';
    $password = '';
    for ($i = 0; $i < $length; $i++) {
        $password .= $characters[rand(0, strlen($characters) - 1)];
    }
    return $password;
}

/**
 * Hache un mot de passe
 */
function hash_password($password)
{
    return password_hash($password, PASSWORD_DEFAULT);
}

/**
 * Vérifie un mot de passe
 */
function verify_password($password, $hash)
{
    return password_verify($password, $hash);
}

/**
 * Formate une date
 */
function format_date($date, $format = 'd/m/Y H:i')
{
    return date($format, strtotime($date));
}

/**
 * Formate une date en français abrégé: jour/mois(abbr)/année
 * Exemple: 17/sept./2025
 * Accepte une chaîne date/time ou un timestamp.
 */
function format_date_fr_abbr($date)
{
    if ($date === null || $date === '') {
        return '';
    }
    if (is_numeric($date)) {
        $ts = (int)$date;
    } else {
        $ts = strtotime((string)$date);
        if ($ts === false) {
            return '';
        }
    }

    // Cartographie des mois abrégés en français
    $months = [
        1 => 'janv.', 2 => 'févr.', 3 => 'mars', 4 => 'avr.', 5 => 'mai', 6 => 'juin',
        7 => 'juil.', 8 => 'août', 9 => 'sept.', 10 => 'oct.', 11 => 'nov.', 12 => 'déc.'
    ];

    $d = (int)date('j', $ts);
    $m = (int)date('n', $ts);
    $y = date('Y', $ts);
    $mon = $months[$m] ?? date('M', $ts);

    return $d . ' ' . $mon . ' ' . $y;
}

/**
 * Vérifie si une requête est en POST
 */
function is_post()
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

/**
 * Vérifie si une requête est en GET
 */
function is_get()
{
    return $_SERVER['REQUEST_METHOD'] === 'GET';
}

/**
 * Retourne la valeur d'un paramètre POST
 */
function post($key, $default = null)
{
    return $_POST[$key] ?? $default;
}

/**
 * Retourne la valeur d'un paramètre GET
 */
function get($key, $default = null)
{
    return $_GET[$key] ?? $default;
}

/**
 * Vérifie si un utilisateur est connecté
 */
function is_logged_in()
{
    return isset($_SESSION['user_id']);
}

/**
 * Vérifie si l'utilisateur est admin (basé sur la session)
 * Note: vous devez définir $_SESSION['user_role'] = 'admin' lors de l'authentification pour en profiter.
 */
function is_admin()
{
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

/**
 * Retourne l'ID de l'utilisateur connecté
 */
function current_user_id()
{
    return $_SESSION['user_id'] ?? null;
}

/**
 * Déconnecte l'utilisateur
 */
function logout()
{
    session_destroy();
    redirect('auth/login');
}

/**
 * Formate un nombre
 */
function format_number($number, $decimals = 2)
{
    return number_format($number, $decimals, ',', ' ');
}

/**
 * Génère un slug à partir d'une chaîne
 */
function generate_slug($string)
{
    $string = strtolower($string);
    $string = preg_replace('/[^a-z0-9\s-]/', '', $string);
    $string = preg_replace('/[\s-]+/', '-', $string);
    return trim($string, '-');
}

/**
 * Gère l'upload d'une image
 */
function handle_image_upload($file, $subfolder = '')
{
    $result = ['success' => false, 'filename' => '', 'error' => ''];

    // Vérifications de base
    if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
        $result['error'] = 'Aucun fichier valide uploadé.';
        return $result;
    }

    // Vérifier la taille (max 5MB)
    $max_size = 5 * 1024 * 1024; // 5MB
    if ($file['size'] > $max_size) {
        $result['error'] = 'Le fichier est trop volumineux (max 5MB).';
        return $result;
    }

    // Vérifier le type MIME
    $allowed_types = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime_type = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mime_type, $allowed_types)) {
        $result['error'] = 'Type de fichier non autorisé. Utilisez JPG, PNG, GIF ou WebP.';
        return $result;
    }

    // Définir l'extension selon le type MIME
    $extension_map = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/gif' => 'gif',
        'image/webp' => 'webp'
    ];
    $extension = $extension_map[$mime_type];

    // Générer un nom de fichier unique
    $timestamp = time();
    $random = rand(1000, 9999);
    $filename = $timestamp . '_' . $random . '.' . $extension;

    // Définir le chemin de destination
    $upload_dir = IMG_UPLOAD_PATH;
    if ($subfolder) {
        $upload_dir .= $subfolder . DIRECTORY_SEPARATOR;
        // Créer le sous-dossier s'il n'existe pas
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
    }

    $destination = $upload_dir . $filename;

    // Déplacer le fichier uploadé
    if (move_uploaded_file($file['tmp_name'], $destination)) {
        $result['success'] = true;
        $result['filename'] = $filename;
    } else {
        $result['error'] = 'Erreur lors de la sauvegarde du fichier.';
    }

    return $result;
}


/**
 * Validation de tous les données user
 */
function user_info_validation($first_name, $last_name, $email, $password = null, $confirm_password = null, $user_id = null)
{
    // pour passer les tests de password si on ne veut pas modifier le MDP
    if (!isset($confirm_password) and !isset($password)) {
        $confirm_password = "Motdepasse456";
        $password = "Motdepasse456";
    }

    if (empty($first_name) || empty($last_name) || empty($email) || empty($password)) {
        set_flash('error', 'Tous les champs sont obligatoires.');
        return false;
    } else {
        $ok = true;
        if (!validate_email($email)) {
            set_flash('error', 'Adresse email invalide.');
            $ok = false;
        }
        if (strlen($password) < 8) {
            set_flash('error', 'Le mot de passe doit contenir au moins 8 caractères.');
            $ok = false;
        }
        if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).+$/', $password)) {
            set_flash('error', 'Le mot de passe doit contenir au moins une minuscule, une majuscule et un chiffre.');
            $ok = false;
        }
        if (strlen($first_name) < 2 or strlen($first_name) > 50) {
            set_flash('error', 'Le prénom doit contenir au moins 2 caractères et ne doit pas dépasser 50 caractères.');
            $ok = false;
        }
        if (strlen($last_name) < 2 or strlen($last_name) > 50) {
            set_flash('error', 'Le nom de famille doit contenir au moins 2 caractères et ne doit pas dépasser 50 caractères.');
            $ok = false;
        }
        if (!preg_match('/^([a-zA-Z0-9\s-]){2,}$/', $first_name) or !preg_match('/^([a-zA-Z0-9\s-]){2,}$/', $last_name)) {
            set_flash('error', 'Le noms et prenoms peuvent contenir que des lettres, espaces et tirets.');
            $ok = false;
        }
        if ($password !== $confirm_password) {
            set_flash('error', 'Les mots de passe ne correspondent pas.');
            $ok = false;
        }
        if (isset($user_id)) {

            $check_id = get_user_by_email($email)['id'] ?? -1;

            if (!($check_id === $user_id))
                if (get_user_by_email($email)) {
                    set_flash('error', 'Cette adresse email est déjà utilisée.');
                    $ok = false;
                }
        } else {
            if (get_user_by_email($email)) {
                set_flash('error', 'Cette adresse email est déjà utilisée.');
                $ok = false;
            }
        }
    }
    return $ok;
}
