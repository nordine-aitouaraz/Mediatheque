<?php

/**
 * Point d'entrée principal de l'application PHP MVC
 * 
 * Ce fichier initialise l'application et lance le système de routing
 */

// Démarrer la session
session_start();

// Charger la configuration
require_once '../config/database.php';

// Charger les fichiers core
require_once CORE_PATH . '/database.php';
require_once CORE_PATH . '/router.php';
require_once CORE_PATH . '/view.php';
require_once CORE_PATH . '/session.php';


// Charger les fichiers utilitaires
require_once INCLUDE_PATH . '/helpers.php';

// Charger les modèles
require_once MODEL_PATH . '/user_model.php';
require_once MODEL_PATH . '/media_model.php';
require_once MODEL_PATH . '/borrow_model.php';


if (is_logged_in() and check_session_activity()) {
    reset_activity();
} elseif (is_logged_in()) {
    session_unset();
    session_destroy();
}

// Mettre à jour le temps de session pour les utilisateurs connectés
if (is_logged_in()) {
    // Mettre à jour le temps de session toutes les 30 secondes minimum

    $last_update = $_SESSION['last_time_update'] ?? 0;
    $current_time = time();

    if ($current_time - $last_update >= 30) {
        $user_id = $_SESSION['user_id'];
        $session_time = calculate_current_session_time($user_id);

        // Mettre à jour le temps total et redémarrer le compteur de session
        update_user_session_time($user_id, $session_time);

        // Redémarrer le compteur de session
        update_session_start($user_id);


        $_SESSION['last_time_update'] = $current_time;
    }
}




// Activer l'affichage des erreurs en développement
// À désactiver en production
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Lancer le système de routing
dispatch();
