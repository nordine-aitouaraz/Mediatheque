<?php
// Modèle pour les utilisateurs

/**
 * Récupère un utilisateur par son email
 */
function get_user_by_email($email)
{
    $query = "SELECT * FROM users WHERE email = ? LIMIT 1";
    return db_select_one($query, [$email]);
}

/**
 * Récupère un utilisateur par son ID
 */
function get_user_by_id($id)
{
    $query = "SELECT * FROM users WHERE id = ? LIMIT 1";
    return db_select_one($query, [$id]);
}

/**
 * Créer un nouvel utilisateur
 */
function create_user($first_name, $last_name, $email, $password)
{
    $hashed_password = hash_password($password);
    $query = "INSERT INTO users (first_name, last_name, email, password, created_at) VALUES (?, ?, ?, ?, NOW())";

    if (db_execute($query, [$first_name, $last_name, $email, $hashed_password])) {
        return db_last_insert_id();
    }

    return false;
}

/**
 * Met à jour un utilisateur (prénom, nom, email)
 */
function update_user($id, $first_name, $last_name, $email, $password = null)
{
    if (isset($password)) {
        $hashed_password = hash_password($password);
        $query = "UPDATE users SET first_name = ?, last_name = ?, email = ?, password = ?, updated_at = NOW() WHERE id = ?";
        return db_execute($query, [$first_name, $last_name, $email, $hashed_password, $id]);
    } else {
        $query = "UPDATE users SET first_name = ?, last_name = ?, email = ?, updated_at = NOW() WHERE id = ?";
        return db_execute($query, [$first_name, $last_name, $email, $id]);
    }
}

/**
 * Met à jour le mot de passe d'un utilisateur
 */
function update_user_password($id, $password)
{
    $hashed_password = hash_password($password);
    $query = "UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?";
    return db_execute($query, [$hashed_password, $id]);
}

/**
 * Supprime un utilisateur
 */
function delete_user($id)
{
    $query = "DELETE FROM users WHERE id = ?";
    return db_execute($query, [$id]);
}

/**
 * Récupère tous les utilisateurs
 */
function get_all_users($limit = null, $offset = 0)
{
    $query = "SELECT id, first_name, last_name, email, admin, created_at, monthly_connections, total_time_spent, last_login FROM users ORDER BY created_at DESC";
    if ($limit !== null) {
        $query .= " LIMIT $offset, $limit";
    }

    return db_select($query);
}

/**
 * Recherche des utilisateurs par nom ou email
 */
function search_users($search_term, $limit = null, $offset = 0)
{
    $search_term = '%' . $search_term . '%';
    $query = "SELECT id, first_name, last_name, email, admin, created_at, monthly_connections, total_time_spent, last_login 
              FROM users 
              WHERE CONCAT(first_name, ' ', last_name) LIKE ? 
                 OR email LIKE ? 
                 OR first_name LIKE ? 
                 OR last_name LIKE ?
              ORDER BY first_name, last_name";
    
    if ($limit !== null) {
        $query .= " LIMIT $offset, $limit";
    }

    return db_select($query, [$search_term, $search_term, $search_term, $search_term]);
}

/**
 * Compte le nombre total d'utilisateurs
 */
function count_users()
{
    $query = "SELECT COUNT(*) as total FROM users";
    $result = db_select_one($query);
    return $result['total'] ?? 0;
}

/**
 * Vérifie si un email existe déjà
 */
function email_exists($email, $exclude_id = null)
{
    $query = "SELECT COUNT(*) as count FROM users WHERE email = ?";
    $params = [$email];

    if ($exclude_id) {
        $query .= " AND id != ?";
        $params[] = $exclude_id;
    }

    $result = db_select_one($query, $params);
    return $result['count'] > 0;
}


/**
 * Met à jour le rôle d'un utilisateur
 */
function update_user_role($id, $role = 0)
{
    $query = "UPDATE users SET admin = ?, updated_at = NOW() WHERE id = ?";
    return db_execute($query, [$role, $id]);
}



/**
 * Récupère tous les administrateurs
 */
function get_all_admins()
{
    $query = "SELECT id, first_name, last_name, email, role, created_at, updated_at FROM users WHERE role = 'admin' ORDER BY created_at DESC";
    return db_select($query);
}

/**
 * Vérifie si un utilisateur est administrateur
 */
function is_user_admin($user_id)
{
    $query = "SELECT role FROM users WHERE id = ?";
    $user = db_select_one($query, [$user_id]);
    return $user && $user['role'] === 'admin';
}

/**
 * Met à jour les statistiques de connexion d'un utilisateur
 */
function update_user_login_stats($user_id)
{
    // Récupérer les données actuelles de l'utilisateur
    $user = get_user_by_id($user_id);
    if (!$user) {
        return false;
    }

    date_default_timezone_set('CET');
    $now = date('Y-m-d H:i:s');
    $current_month = date('Y-m');
    $last_reset = $user['last_month_reset'] ?? date('Y-m-01');

    // Vérifier si on doit réinitialiser le compteur mensuel
    $reset_month = date('Y-m', strtotime($last_reset));
    $monthly_connections = $user['monthly_connections'] ?? 0;
    $new_month_reset = $last_reset;

    if ($current_month !== $reset_month) {
        // Nouveau mois, réinitialiser le compteur
        $monthly_connections = 1;
        $new_month_reset = date('Y-m-01');
    } else {
        // Même mois, incrémenter
        $monthly_connections++;
    }

    // Mettre à jour les statistiques
    $query = "UPDATE users SET 
                monthly_connections = ?, 
                last_login = ?, 
                session_start = ?, 
                last_month_reset = ?, 
                updated_at = NOW() 
              WHERE id = ?";

    return db_execute($query, [
        $monthly_connections,
        $now,
        $now,
        $new_month_reset,
        $user_id
    ]);
}

/**
 * Met à jour le temps passé sur l'application
 */
function update_user_session_time($user_id, $additional_seconds = 0)
{
    $user = get_user_by_id($user_id);
    if (!$user) {
        return false;
    }

    $current_total = $user['total_time_spent'] ?? 0;
    $new_total = $current_total + $additional_seconds;

    $query = "UPDATE users SET total_time_spent = ?, updated_at = NOW() WHERE id = ?";
    return db_execute($query, [$new_total, $user_id]);
}

/**
 * Calcule le temps de session actuel en secondes
 */
function calculate_current_session_time($user_id)
{
    date_default_timezone_set('CET');
    $user = get_user_by_id($user_id);
    if (!$user || !$user['session_start']) {
        return 0;
    }

    $session_start = strtotime($user['session_start']);
    $now = strtotime(date("Y-m-d H:i:s"));

    return max(0, $now - $session_start);
}

/**
 * Récupère les statistiques de tracking d'un utilisateur
 */
function get_user_tracking_stats($user_id)
{
    $query = "SELECT 
                monthly_connections,
                total_time_spent,
                last_login,
                session_start,
                last_month_reset
              FROM users 
              WHERE id = ?";

    return db_select_one($query, [$user_id]);
}

/**
 * Formate le temps total en format lisible
 */
function format_time_spent($seconds)
{
    if ($seconds < 60) {
        return $seconds . 's';
    } elseif ($seconds < 3600) {
        $minutes = floor($seconds / 60);
        $remaining_seconds = $seconds % 60;
        return $minutes . 'min' . ($remaining_seconds > 0 ? ' ' . $remaining_seconds . 's' : '');
    } else {
        $hours = floor($seconds / 3600);
        $remaining_minutes = floor(($seconds % 3600) / 60);
        return $hours . 'h' . ($remaining_minutes > 0 ? ' ' . $remaining_minutes . 'min' : '');
    }
}


function update_session_start($user_id)
{
    $query = "UPDATE users SET session_start = NOW() WHERE id = ?";
    db_execute($query, [$user_id]);
}
