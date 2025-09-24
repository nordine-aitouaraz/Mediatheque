<?php

/**
 * Construire WHERE clause et paramètres pour la recherche
 */
function search_where_borrow(&$params, $search_user = null, $search_media = null, $status = null)
{
    $where = [];

    if ($search_user !== null && $search_user !== '') {
        $where[] = "user_id = ?";
        $params[] = $search_user;
    }

    if ($search_media !== null && $search_media !== '') {
        $where[] = "media_id = ?";
        $params[] = $search_media;
    }

    if ($status === 'borrowed' or $status === 'returned') {
        $where[] = "status = ?";
        $params[] = $status;
    }

    if (!empty($where)) {
        return ' WHERE ' . implode(' AND ', $where);
    }

    return '';
}

function get_borrow_list($limit = null, $offset = 0, $search_user = null, $search_media = null, $status = null, $delay = null, $order_by = null)
{
    $query = "SELECT * from borrow_list";
    $params = [];

    $query .= search_where_borrow($params, $search_user, $search_media, $status, $delay);

    if ($limit !== null) {
        $query .= " LIMIT " . (int)$offset . ", " . (int)$limit;
    }

    return db_select($query, $params);
}

/**
 * Recherche dans l'historique des emprunts par nom d'utilisateur ou titre de média
 */
function search_borrow_history($search_term, $limit = null, $offset = 0)
{
    $search_term = '%' . $search_term . '%';
    $query = "SELECT b.*, m.title, m.type, CONCAT(u.first_name, ' ', u.last_name) as user_name
              FROM borrow_list b
              LEFT JOIN medias m ON m.id = b.media_id 
              LEFT JOIN users u ON u.id = b.user_id 
              WHERE CONCAT(u.first_name, ' ', u.last_name) LIKE ? 
                 OR m.title LIKE ?
                 OR u.first_name LIKE ?
                 OR u.last_name LIKE ?
              ORDER BY b.borrow_date DESC";
    
    if ($limit !== null) {
        $query .= " LIMIT " . (int)$offset . ", " . (int)$limit;
    }

    return db_select($query, [$search_term, $search_term, $search_term, $search_term]);
}

function get_borrow_media_id($borrow_id)
{
    $query = "SELECT media_id FROM borrow_list WHERE id= ?";

    return db_select_one($query, [$borrow_id])['media_id'];
}

function borrow_item($media_id, $user_id)
{

    $query = "INSERT INTO borrow_list (user_id, media_id, borrow_date, return_delay, status) VALUES (?, ?, NOW(), -1, ?)";

    //echo $query;
    if (db_execute($query, [$user_id, $media_id, 'borrowed'])) {
        return db_last_insert_id();
    }

    return false;
}

function borrow_set_status($borrow_id, $status = 'returned')
{

    //echo "borrow_id " . $borrow_id;
    if ($status === 'borrowed')
        $query = "UPDATE borrow_list SET status= ?, return_delay=-1 WHERE id= ?";
    elseif ($status === 'returned')
        $query = "UPDATE borrow_list SET status= ?, return_delay=DATEDIFF(NOW(), borrow_date) WHERE id= ?";

    //echo $query;
    if (db_execute($query, [$status, $borrow_id])) {
        return db_last_insert_id();
    }

    return false;
}

function count_active_borrows($user_id)
{
    $query = "SELECT COUNT(*) as count FROM borrow_list WHERE user_id = ? AND status = 'borrowed'";
    $row = db_select_one($query, [(int)$user_id]);
    return (int)($row['count'] ?? 0);
}

function get_borrow_count()
{
    $query = "SELECT COUNT(*) as count FROM borrow_list WHERE status = 'borrowed'";
    $row = db_select_one($query);
    return $row['count'] ?? 0;
}

function get_late_borrows()
{
    $query = "SELECT b.id, b.user_id, b.media_id, b.borrow_date, u.first_name, u.last_name, m.title as media_title
              FROM borrow_list b
              LEFT JOIN users u ON u.id = b.user_id
              LEFT JOIN medias m ON m.id = b.media_id
              WHERE b.status = 'borrowed' AND DATEDIFF(CURRENT_DATE(), b.borrow_date) > 14";
    $rows = db_select($query);
    // Ajoute le nom complet de l'utilisateur
    foreach ($rows as &$r) {
        $r['user_name'] = isset($r['first_name']) ? $r['first_name'] . ' ' . $r['last_name'] : $r['user_id'];
    }
    return $rows;
}

function get_all_active_borrows()
{
    $query = "SELECT b.id, m.title, u.first_name, u.last_name, b.borrow_date FROM borrow_list b LEFT JOIN medias m ON m.id = b.media_id LEFT JOIN users u ON u.id = b.user_id WHERE b.status = 'borrowed' ORDER BY b.borrow_date DESC";
    return db_select($query);
}

function get_user_borrow_stats($user_id)
{
    // Emprunts en cours
    $q1 = "SELECT COUNT(*) as count FROM borrow_list WHERE user_id = ? AND status = 'borrowed'";
    $active = db_select_one($q1, [$user_id]);
    $active_count = $active['count'] ?? 0;

    // Emprunts en retard
    $q2 = "SELECT COUNT(*) as count FROM borrow_list WHERE user_id = ? AND status = 'borrowed' AND return_delay > 0";
    $late = db_select_one($q2, [$user_id]);
    $late_count = $late['count'] ?? 0;

    return [
        'active' => $active_count,
        'late' => $late_count
    ];
}

function get_user_late_borrows($user_id)
{
    // Late = more than 14 days since borrow_date for active borrows
    $query = "SELECT b.id, m.title, b.borrow_date, DATEDIFF(CURRENT_DATE(), b.borrow_date) AS days_late
              FROM borrow_list b
              LEFT JOIN medias m ON m.id = b.media_id
              WHERE b.user_id = ? AND b.status = 'borrowed' AND DATEDIFF(CURRENT_DATE(), b.borrow_date) > 14
              ORDER BY b.borrow_date DESC";
    return db_select($query, [(int)$user_id]);
}

/**
 * Derniers emprunts rendus pour un utilisateur, triés par date de rendu réelle (borrow_date + return_delay)
 */
function get_recent_returns_for_user($user_id, $limit = 3)
{
    $limit = (int)$limit;
    $query = "SELECT * FROM borrow_list WHERE user_id = ? AND status = 'returned' ORDER BY DATE_ADD(borrow_date, INTERVAL return_delay DAY) DESC LIMIT $limit";
    return db_select($query, [(int)$user_id]);
}

/**
 * Vérifier si un utilisateur a des emprunts en retard
 * @param int $user_id L'ID de l'utilisateur
 * @return bool true si l'utilisateur a des emprunts en retard, false sinon
 */
function user_has_late_borrows($user_id)
{
    $query = "SELECT COUNT(*) as count FROM borrow_list 
              WHERE user_id = ? 
              AND status = 'borrowed' 
              AND DATEDIFF(CURRENT_DATE(), borrow_date) > 14";

    $result = db_select_one($query, [$user_id]);
    return ($result['count'] ?? 0) > 0;
}

/**
 * Obtenir le nombre d'emprunts en retard pour un utilisateur
 * @param int $user_id L'ID de l'utilisateur
 * @return int Le nombre d'emprunts en retard
 */
function count_user_late_borrows($user_id)
{
    $query = "SELECT COUNT(*) as count FROM borrow_list 
              WHERE user_id = ? 
              AND status = 'borrowed' 
              AND DATEDIFF(CURRENT_DATE(), borrow_date) > 14";

    $result = db_select_one($query, [$user_id]);
    return $result['count'] ?? 0;
}

/**
 * Obtenir les détails des emprunts en retard d'un utilisateur
 * @param int $user_id L'ID de l'utilisateur
 * @return array Liste des emprunts en retard avec les détails des médias
 */
function get_user_late_borrows_details($user_id)
{
    $query = "SELECT b.id, b.borrow_date, b.media_id, m.title, m.type,
              DATEDIFF(CURRENT_DATE(), b.borrow_date) as days_late
              FROM borrow_list b 
              LEFT JOIN medias m ON m.id = b.media_id 
              WHERE b.user_id = ? 
              AND b.status = 'borrowed' 
              AND DATEDIFF(CURRENT_DATE(), b.borrow_date) > 14
              ORDER BY b.borrow_date ASC";

    return db_select($query, [$user_id]);
}

/**
 * Vérifier si l'utilisateur connecté peut effectuer un emprunt
 * (pas d'emprunts en retard et moins de 3 emprunts actifs)
 * @param int|null $user_id L'ID de l'utilisateur (optionnel, utilise la session si non fourni)
 * @return bool true si l'utilisateur peut emprunter, false sinon
 */
function can_user_borrow($user_id = null)
{
    if ($user_id === null) {
        if (!is_logged_in()) {
            return false;
        }
        $user_id = $_SESSION['user_id'];
    }

    // Vérifier les emprunts en retard
    if (user_has_late_borrows($user_id)) {
        return false;
    }

    // Vérifier le nombre d'emprunts actifs
    $active_borrows = count_active_borrows($user_id);
    if ($active_borrows >= 3) {
        return false;
    }

    return true;
}

/**
 * Obtenir les emprunts en retard de l'utilisateur connecté
 * @return array Liste des emprunts en retard ou array vide si non connecté
 */
function get_current_user_late_borrows()
{
    if (!is_logged_in()) {
        return [];
    }

    $user_id = $_SESSION['user_id'];
    return get_user_late_borrows_details($user_id);
}

/**
 * Renvoie le nombre d'emprunts actifs pour un média donné
 */
function count_active_borrows_for_media($media_id)
{
    $row = db_select_one("SELECT COUNT(*) as count FROM borrow_list WHERE media_id = ? AND status = 'borrowed'", [(int)$media_id]);
    return (int)($row['count'] ?? 0);
}

/**
 * Indique si un média a au moins un emprunt actif
 */
function has_active_borrows_for_media($media_id)
{
    return count_active_borrows_for_media($media_id) > 0;
}

/**
 * Fonction qui verifie que l'utilisateur n'as pas des emprunts en cours plus de plus de 14 jours
 */
function has_late_borrows($user_id)
{
    // Keep for backward compatibility but use proper condition
    $query = "SELECT COUNT(*) AS cnt FROM borrow_list WHERE status = 'borrowed' AND user_id = ? AND DATEDIFF(CURRENT_DATE(), borrow_date) > 14";
    $row = db_select_one($query, [(int)$user_id]);
    return ((int)($row['cnt'] ?? 0)) > 0;
}
