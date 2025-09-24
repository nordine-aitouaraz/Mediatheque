<?php


// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'mediatheque_review');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8');

// Configuration générale de l'application
define('BASE_URL', 'http://localhost/');
define('APP_NAME', 'Médiathèque Groupe 4');
define('APP_VERSION', '1.0.0');
define('COVERS_URL', 'http://localhost/uploads/covers/');

// Configuration des chemins
define('ROOT_PATH', dirname(__DIR__));
define('CONFIG_PATH', ROOT_PATH . '/config');
define('CONTROLLER_PATH', ROOT_PATH . '/controllers');
define('MODEL_PATH', ROOT_PATH . '/models');
define('VIEW_PATH', ROOT_PATH . '/views');
define('INCLUDE_PATH', ROOT_PATH . '/includes');
define('CORE_PATH', ROOT_PATH . '/core');
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('IMG_UPLOAD_PATH', PUBLIC_PATH . '/uploads/covers/');
