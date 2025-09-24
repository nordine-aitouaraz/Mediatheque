
<?php

function admin_main()
{
    if (!is_admin()) {
        reset_session();
    }

    $data = [];


    // Recuperer l'historique des emprunts
    $borrow_list =  get_borrow_list();

    for ($i = 0; $i < count($borrow_list); $i += 1) {
        $res = get_media_by_id($borrow_list[$i]['media_id']);
        $borrow_list[$i]['title'] = $res['title'];
        $borrow_list[$i]['type'] = $res['type'];
        $return_date = date_create($borrow_list[$i]['borrow_date']);
        date_add($return_date, date_interval_create_from_date_string("14 days"));
        $borrow_list[$i]['return_date'] = format_date_fr_abbr($return_date->getTimestamp());
        $borrow_list[$i]['borrow_date'] = format_date_fr_abbr($borrow_list[$i]['borrow_date']);
    }

    // Recuperer les emprunts actifs
    $active_borrows_list = get_all_active_borrows();

    // Gestion recherche utilisateurs
    $user_search = get('user_search') ? trim(get('user_search')) : '';
    $borrow_search = get('borrow_search') ? trim(get('borrow_search')) : '';

    // Traitement ajout utilisateur
    if (is_post()) {
        $csrf = post('csrf_token');
        if (!verify_csrf_token($csrf)) {
            set_flash('error', 'Token CSRF invalide.');
            redirect('admin/main');
        }
        $first_name = trim(post('first_name'));
        $last_name = trim(post('last_name'));
        $email = trim(post('email'));
        $password = post('password');
        if (!$first_name || !$last_name || !$email || !$password) {
            set_flash('error', 'Tous les champs sont obligatoires.');
        } elseif (email_exists($email)) {
            set_flash('error', "L'email est déjà utilisé par un autre compte.");
        } else {
            if (create_user($first_name, $last_name, $email, $password)) {
                set_flash('success', 'Utilisateur ajouté avec succès.');
            } else {
                set_flash('error', 'Erreur lors de l\'ajout.');
            }
        }
        redirect('admin/main');
    }




    $users_per_page = 5;
    $total_users = count_users();

    // Récupération des utilisateurs avec ou sans recherche
    if (!empty($user_search)) {
        $users = search_users($user_search);
    } else {
        if (get('user_page') !== null and is_numeric(get('user_page')))
            $users = get_all_users($users_per_page, (get('user_page') - 1) * $users_per_page);
        else
            $users = get_all_users($users_per_page);
    }




    // Récupération des emprunts avec ou sans recherche
    if (!empty($borrow_search)) {
        $searched_borrows = search_borrow_history($borrow_search);
        // Reformater les données pour la compatibilité
        foreach ($searched_borrows as &$borrow) {
            $return_date = date_create($borrow['borrow_date']);
            date_add($return_date, date_interval_create_from_date_string("14 days"));
            $borrow['return_date'] = format_date_fr_abbr($return_date->getTimestamp());
            $borrow['borrow_date'] = format_date_fr_abbr($borrow['borrow_date']);
        }
        $borrow_list = $searched_borrows;
    }


    // Ajoute stats emprunts à chaque utilisateur
    foreach ($users as &$u) {
        $u['borrow_stats'] = get_user_borrow_stats($u['id']);
        if (($u['borrow_stats']['late'] ?? 0) > 0) {
            $u['late_borrows_detail'] = get_user_late_borrows($u['id']);
        } else {
            $u['late_borrows_detail'] = [];
        }
    }
    unset($u);

    $medias_by_cat = get_medias_count_by_category();
    $medias_by_genre = get_medias_count_by_genre();
    $borrow_count = get_borrow_count();
    $late_borrows = get_late_borrows();
    $total_borrows = count($borrow_list);
    $borrows_per_page = 10;

    if (get('borrow_page') !== null and is_numeric(get('borrow_page'))) {
        $borrow_list = array_slice($borrow_list, (get('borrow_page') - 1) * $borrows_per_page, $borrows_per_page);
        $min_borrow_page = get('borrow_page') - 5 > 0 ? get('borrow_page') - 5 : 1;
        $max_borrow_page =  get('borrow_page') + 5 < ($total_borrows / $borrows_per_page) + 1 ? get('borrow_page') + 5 : ($total_borrows / $borrows_per_page) + 1;
    } else {
        $borrow_list = array_slice($borrow_list, 0, $borrows_per_page);
        $min_borrow_page = 1;
        $max_borrow_page = ($total_borrows / $borrows_per_page) + 1 > 5 ? 5 : ($total_borrows / $borrows_per_page) + 1;
    }

    if (get('user_page') !== null and is_numeric(get('user_page'))) {
        // plage de pages +- 5
        $min_user_page = get('user_page') - 5 > 0 ? get('user_page') - 5 : 1;
        $max_user_page =  get('user_page') + 5 < ($total_users / $users_per_page) + 1 ? get('user_page') + 5 : ($total_users / $users_per_page) + 1;
    } else {
        $min_user_page = 1;
        $max_user_page = ($total_users / $users_per_page) + 1 > 5 ? 5 : ($total_users / $users_per_page) + 1;
    }

    $data = [
        'title' => 'Gestion des utilisateurs',
        'users' => $users,
        'users_per_page' => $users_per_page,
        'total_users' => $total_users,
        'medias_by_cat' => $medias_by_cat,
        'medias_by_genre' => $medias_by_genre,
        'borrow_count' => $borrow_count,
        'late_borrows' => $late_borrows,
        'active_borrows_list' => $active_borrows_list,
        'borrow_list' => $borrow_list,
        'total_borrows' => $total_borrows,
        'borrows_per_page' => $borrows_per_page,
        'user_search' => $user_search,
        'borrow_search' => $borrow_search,
        'min_borrow_page' => $min_borrow_page,
        'max_borrow_page' => $max_borrow_page,
        'min_user_page' => $min_user_page,
        'max_user_page' => $max_user_page
    ];
    load_view_with_layout('admin/main', $data);
}


// Forcer le retour d'un emprunt (admin)
function admin_force_return($borrow_id = null)
{

    if (!is_admin()) {
        reset_session("Accès refusé.");
    }

    if (!$borrow_id) {
        set_flash('error', 'ID emprunt manquant.');
        redirect('admin/main');
    }
    // Met à jour le statut de l'emprunt
    if (borrow_set_status($borrow_id, 'returned')) {
        set_flash('success', 'Emprunt marqué comme rendu.');
    } else {
        set_flash('error', 'Erreur lors de la mise à jour.');
    }
    redirect('admin/main');
}

// Formulaire et traitement modification utilisateur
function admin_edit_user($user_id = null)
{
    if (!is_admin()) {
        reset_session();
    }

    if (!$user_id) {
        set_flash('error', 'ID utilisateur manquant.');
        redirect('admin/main');
    }
    $user = get_user_by_id($user_id);
    if (!$user) {
        set_flash('error', 'Utilisateur introuvable.');
        redirect('admin/main');
    }
    if (is_post()) {
        $csrf = post('csrf_token');
        if (!verify_csrf_token($csrf)) {
            set_flash('error', 'Token CSRF invalide.');
            redirect('admin/edit_user/' . $user_id);
        }
        $first_name = trim(post('first_name'));
        $last_name = trim(post('last_name'));
        $email = trim(post('email'));
        if (!$first_name || !$last_name || !$email) {
            set_flash('error', 'Tous les champs sont obligatoires.');
        } elseif (email_exists($email, $user_id)) {
            set_flash('error', 'Cet email existe déjà.');
        } else {
            if (update_user($user_id, $first_name, $last_name, $email)) {
                set_flash('success', 'Utilisateur modifié.');
            } else {
                set_flash('error', 'Erreur lors de la modification.');
            }
            redirect('admin/main');
        }
    }
    $data = [
        'user' => $user
    ];
    load_view_with_layout('admin/edit_user', $data);
}

// Suppression utilisateur
function admin_delete_user($user_id = null)
{
    if (!is_admin()) {
        reset_session();
    }

    if (!$user_id) {
        set_flash('error', 'ID utilisateur manquant.');
        redirect('admin/main');
    }
    if ($user_id == current_user_id()) {
        set_flash('error', 'Vous ne pouvez pas vous supprimer vous-même.');
        redirect('admin/main');
    }
    if (delete_user($user_id)) {
        set_flash('success', 'Utilisateur supprimé.');
    } else {
        set_flash('error', 'Erreur lors de la suppression.');
    }
    redirect('admin/main');
}

// Réinitialisation du mot de passe
function admin_reset_password($user_id = null)
{
    if (!is_admin()) {
        reset_session();
    }

    if (!$user_id) {
        set_flash('error', 'ID utilisateur manquant.');
        redirect('admin/main');
    }
    $user = get_user_by_id($user_id);
    if (!$user) {
        set_flash('error', 'Utilisateur introuvable.');
        redirect('admin/main');
    }
    if (is_post()) {
        $csrf = post('csrf_token');
        if (!verify_csrf_token($csrf)) {
            set_flash('error', 'Token CSRF invalide.');
            redirect('admin/reset_password/' . $user_id);
        }
        $password = post('password');
        if (!$password) {
            set_flash('error', 'Mot de passe requis.');
        } else {
            if (update_user_password($user_id, $password)) {
                set_flash('success', 'Mot de passe réinitialisé.');
            } else {
                set_flash('error', 'Erreur lors de la réinitialisation.');
            }
            redirect('admin/main');
        }
    }
    $data = [
        'user' => $user
    ];
    load_view_with_layout('admin/reset_password', $data);
}

/**
 * Promouvoir un utilisateur en admin
 */
function admin_promote_user($user_id = null)
{
    if (!is_admin()) {
        reset_session();
    }

    if ($user_id === null) {
        set_flash('error', 'ID utilisateur manquant.');
        redirect('admin/main');
    }

    if (update_user_role($user_id, 1)) {
        set_flash('success', 'Utilisateur promu administrateur.');
    } else {
        set_flash('error', 'Erreur lors de la promotion.');
    }

    redirect('admin/main');
}

/**
 * Rétrograder un admin en utilisateur normal
 */
function admin_demote_user($user_id = null)
{
    if (!is_admin()) {
        reset_session();
    }

    if ($user_id === null) {
        set_flash('error', 'ID utilisateur manquant.');
        redirect('admin/main');
    }

    // Vérifier qu'on ne se rétrograde pas soi-même
    if ($user_id == current_user_id()) {
        set_flash('error', 'Vous ne pouvez pas vous rétrograder vous-même.');
        redirect('admin/main');
    }

    if (update_user_role($user_id, 0)) {
        set_flash('success', 'Administrateur rétrogradé en utilisateur.');
    } else {
        set_flash('error', 'Erreur lors de la rétrogradation.');
    }

    redirect('admin/main');
}


function admin_clean_uploads()
{
    if (!is_admin()) {
        reset_session();
    }

    $covers_list = get_covers_list();
    $files_list = scandir(IMG_UPLOAD_PATH);

    $remove_list = [];

    foreach ($files_list as $file) {
        if (!in_array($file, $covers_list) and $file !== "." and $file !== "..")
            $remove_list[] = $file;
    }

    foreach ($remove_list as $file) {
        unlink(IMG_UPLOAD_PATH . $file);
    }

    set_flash('success', 'Fichiers inutiles supprimées.');

    redirect('admin/main');
}
