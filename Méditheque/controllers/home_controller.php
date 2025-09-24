<?php
// Contrôleur pour la page d'accueil

/**
 * Page d'accueil
 */
function home_index()
{
    $data = [
        'title' => 'Accueil',
        'message' => "Découvrez, lisez\net partagez votre culture"
    ];

    // Récupérer les dernières nouveautés (10 éléments pour le carousel: 5 sur desktop, 2 sur mobile)
    $new_items = get_all_medias(8, 0, null, false, null, null, null, null, 'latest');
    $data['new_items'] = $new_items;

    // Découper en pages de 4 éléments pour desktop, mais sera redimensionné pour mobile via CSS
    $data['new_items_pages'] = array_chunk(is_array($new_items) ? $new_items : [], 4);

    // Carrousels par type: récupérer jusqu'à 12 éléments récents par type (3 slides x 4)
    $latest_books = get_all_books(12, 0, null, false, null, null, null, null, 'latest');
    $latest_movies = get_all_movies(12, 0, null, false, null, null, null, null, 'latest');
    $latest_games = get_all_games(12, 0, null, false, null, null, null, null, 'latest');

    // Découper en pages de 4 éléments
    $data['books_pages'] = array_chunk(is_array($latest_books) ? $latest_books : [], 4);
    $data['movies_pages'] = array_chunk(is_array($latest_movies) ? $latest_movies : [], 4);
    $data['games_pages'] = array_chunk(is_array($latest_games) ? $latest_games : [], 4);

    // Récupérer les suggestions pour le datalist
    $data['search_suggestions'] = get_random_media_for_datalist(15);

    load_view_with_layout('home/index', $data);
}

/**
 * Page à propos
 */
function home_about()
{
    $data = [
        'title' => 'À propos',
        'content' => 'Cette application est un starter kit PHP MVC développé avec une approche procédurale.'
    ];

    load_view_with_layout('home/about', $data);
}

/**
 * Page contact
 */
function home_contact()
{
    $data = [
        'title' => 'Contact'
    ];

    if (is_post()) {
        $name = clean_input(post('name'));
        $email = clean_input(post('email'));
        $message = clean_input(post('message'));

        // Validation simple
        if (empty($name) || empty($email) || empty($message)) {
            set_flash('error', 'Tous les champs sont obligatoires.');
        } elseif (!validate_email($email)) {
            set_flash('error', 'Adresse email invalide.');
        } else {
            // Ici vous pourriez envoyer l'email ou sauvegarder en base
            set_flash('success', 'Votre message a été envoyé avec succès !');
            redirect('home/contact');
        }
    }

    load_view_with_layout('home/contact', $data);
}


/**
 * Page profil
 */
function home_profile()
{
    if (!is_logged_in()) {
        redirect('auth/login');
    }

    $user_id = $_SESSION['user_id'];
    $user = get_user_by_id($user_id);

    // Préparer valeurs affichage (utilise first_name / last_name)
    $first_name = $user['first_name'] ?? '';
    $last_name = $user['last_name'] ?? '';
    $email = $user['email'] ?? '';
    $borrow_history = get_borrow_list(null, 0, $user_id, null, 'returned');
    $recent_returns = get_recent_returns_for_user($user_id, 3);
    $active_borrows = get_borrow_list(null, 0, $user_id, null, 'borrowed');

    // Récupérer les emprunts en retard
    $late_borrows = get_user_late_borrows_details($user_id);

    for ($i = 0; $i < count($active_borrows); $i += 1) {
        $res = get_media_by_id($active_borrows[$i]['media_id']);
        $active_borrows[$i]['title'] = $res['title'];
        $active_borrows[$i]['type'] = $res['type'];
        // Compute image URL or default thumbnail
        $image_url = '';
        if (!empty($res['image']) && file_exists(IMG_UPLOAD_PATH . $res['image'])) {
            $image_url = COVERS_URL . $res['image'];
        } else {
            switch ($res['type']) {
                case 'film':
                    $image_url = BASE_URL . 'assets/images/default_movie.svg';
                    break;
                case 'jeu':
                    $image_url = BASE_URL . 'assets/images/default_game.svg';
                    break;
                case 'livre':
                    $image_url = BASE_URL . 'assets/images/default_book.svg';
                    break;
                default:
                    $image_url = BASE_URL . 'assets/images/default-cover.svg';
            }
        }
        $active_borrows[$i]['image_url'] = $image_url;
        $return_date = date_create($active_borrows[$i]['borrow_date']);
        date_add($return_date, date_interval_create_from_date_string("14 days"));
        $active_borrows[$i]['return_date'] = format_date_fr_abbr($return_date->getTimestamp());
        $active_borrows[$i]['borrow_date'] = format_date_fr_abbr($active_borrows[$i]['borrow_date']);

        // Marquer si l'emprunt est en retard
        $days_since_borrow = (strtotime('now') - strtotime($active_borrows[$i]['borrow_date'])) / (60 * 60 * 24);
        $active_borrows[$i]['is_late'] = $days_since_borrow > 14;
    }

    for ($i = 0; $i < count($borrow_history); $i += 1) {
        $res = get_media_by_id($borrow_history[$i]['media_id']);
        $borrow_history[$i]['title'] = $res['title'];
        $borrow_history[$i]['type'] = $res['type'];
        $borrow_history[$i]['borrow_date'] = format_date_fr_abbr($borrow_history[$i]['borrow_date']);
    }

    // Enrichir les 3 derniers emprunts rendus
    for ($i = 0; $i < count($recent_returns); $i += 1) {
        $res = get_media_by_id($recent_returns[$i]['media_id']);
        $recent_returns[$i]['title'] = $res['title'];
        $recent_returns[$i]['type'] = $res['type'];
        // Image
        $image_url = '';
        if (!empty($res['image']) && file_exists(IMG_UPLOAD_PATH . $res['image'])) {
            $image_url = COVERS_URL . $res['image'];
        } else {
            switch ($res['type']) {
                case 'film':
                    $image_url = BASE_URL . 'assets/images/default_movie.svg';
                    break;
                case 'jeu':
                    $image_url = BASE_URL . 'assets/images/default_game.svg';
                    break;
                case 'livre':
                    $image_url = BASE_URL . 'assets/images/default_book.svg';
                    break;
                default:
                    $image_url = BASE_URL . 'assets/images/default-cover.svg';
            }
        }
        $recent_returns[$i]['image_url'] = $image_url;
        // Calculer la date de rendu réelle à partir de la date brute (avant formatage)
        $raw_ts = strtotime($recent_returns[$i]['borrow_date']);
        $returned_dt = date_create($recent_returns[$i]['borrow_date']);
        $delay_days = (int)($recent_returns[$i]['return_delay'] ?? 0);
        date_add($returned_dt, date_interval_create_from_date_string($delay_days . ' days'));
        $recent_returns[$i]['returned_date'] = format_date_fr_abbr($returned_dt->getTimestamp());
        // Formater ensuite les dates d'affichage
        $recent_returns[$i]['borrow_date'] = format_date_fr_abbr($raw_ts);
    }

    if (is_post()) {
        $first_name = clean_input(post('first_name'));
        $last_name = clean_input(post('last_name'));
        $email = clean_input(post('email'));
        $password = post('password');
        $confirm_password = post('confirm_password');

        if ($password === $confirm_password and $password === '') {
            if (!user_info_validation($first_name, $last_name, $email, null, null, $user_id)) {
                set_flash('error', 'Erreur lors de la mise à jour du profil.');
            } elseif (update_user($user_id, $first_name, $last_name, $email)) {
                $_SESSION['user_name'] = $first_name . ' ' . $last_name;
                $_SESSION['user_email'] = $email;
                set_flash('success', 'Profil mis à jour avec succès.');
                redirect('home/profile');
            } else {
                set_flash('error', 'Erreur lors de la mise à jour du profil.');
            }
        } else {
            if (!user_info_validation($first_name, $last_name, $email, $password, $confirm_password, $user_id)) {
                set_flash('error', 'Erreur lors de la mise à jour du profil.');
            } elseif (update_user($user_id, $first_name, $last_name, $email, $password)) {
                $_SESSION['user_name'] = $first_name . ' ' . $last_name;
                $_SESSION['user_email'] = $email;
                set_flash('success', 'Profil mis à jour avec succès.');
                redirect('home/profile');
            } else {
                set_flash('error', 'Erreur lors de la mise à jour du profil.');
            }
        }
    }

    $data = [
        'title' => 'Profil',
        'first_name' => $first_name,
        'last_name' => $last_name,
        'email' => $email,
        'borrow_history' => $borrow_history,
        'active_borrows' => $active_borrows,
        'recent_returns' => $recent_returns,
        'late_borrows' => $late_borrows,
        'user_stats' => get_user_tracking_stats($user_id)
    ];

    load_view_with_layout('home/profile', $data);
}

/**
 * Page test
 */
function home_test()
{
    $data = [
        'title' => 'Page test',
        'message' => 'Bienvenue sur votre page test',
    ];

    load_view_with_layout('home/test', $data);
}
