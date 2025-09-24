<?php

/**
 * Controlleur pour afficher l'ensemble des medias
 */
function media_catalogue()
{
    // Récupérer paramètres de recherche GET
    $q = clean_input(get('q')); // q = search
    $type = clean_input(get('type'));
    $page = max(1, (int)get('page', 1));
    // 20 éléments par page par défaut (modifiable via ?per_page=)
    $per_page = max(5, (int)get('per_page', 20));
    $offset = ($page - 1) * $per_page;
    $available = get('available') ? true : false;
    // le genre peut être multiple (cases à cocher) donc utiliser get mais permettre séparation par virgules
    $genre = get('genre');
    if ($genre && is_string($genre) && strpos($genre, ',') !== false) {
        $genre = array_map('trim', explode(',', $genre));
    }
    $author = clean_input(get('author'));
    $year = clean_input(get('year'));
    $isbn = clean_input(get('isbn'));
    $order_by = clean_input(get('order_by'));

    $data = [];

    if ($type === 'livre') {
        $results = get_all_books($per_page, $offset, $q, $available, $genre, $author, $year, $isbn, $order_by);
        $total = count_medias($q, $type, $available, $genre, $author, $year, $isbn);
    } elseif ($type === 'film') {
        $results = get_all_movies($per_page, $offset, $q, $available, $genre, $author, $year, $isbn, $order_by);
        $total = count_medias($q, $type, $available, $genre, $author, $year, $isbn);
    } elseif ($type === 'jeu') {
        $results = get_all_games($per_page, $offset, $q, $available, $genre, $author, $year, $isbn, $order_by);
        $total = count_medias($q, $type, $available, $genre, $author, $year, $isbn);
    } else {
        $results = get_all_medias($per_page, $offset, $q, $available, $genre, $author, $year, $isbn, $order_by);
        $total = count_medias($q, $type, $available, $genre, $author, $year, $isbn);
    }

    $data['results'] = $results;
    $data['q'] = $q;
    $data['type'] = $type;
    $data['page'] = $page;
    $data['per_page'] = $per_page;
    $data['total'] = $total;
    $data['available'] = $available;
    $data['genre'] = $genre;
    $data['author'] = $author;
    $data['year'] = $year;
    $data['isbn'] = $isbn;
    $data['order_by'] = $order_by;

    // Récupérer les suggestions pour le datalist
    $data['search_suggestions'] = get_media_suggestions_for_datalist(20);

    // Vérifier si l'utilisateur connecté a des emprunts en retard
    if (is_logged_in()) {
        $user_id = $_SESSION['user_id'];
        $data['user_has_late_borrows'] = user_has_late_borrows($user_id);
        $data['late_borrows_count'] = count_user_late_borrows($user_id);
        $data['can_borrow'] = can_user_borrow();
    } else {
        $data['user_has_late_borrows'] = false;
        $data['late_borrows_count'] = 0;
        $data['can_borrow'] = false;
    }

    load_view_with_layout('media/catalogue', $data);
}

/**
 * Fonction qui gere l'upload d'une image et renvoie son nom
 */
function upload_file()
{
    if (!isset($_FILES["file_to_upload"]) or $_FILES["file_to_upload"]["error"] != 0) {
        set_flash('warning', "Image de cover non selectionné.");
        return null;
    }

    $file_name = basename(time() . '_' . $_FILES["file_to_upload"]["name"]);
    $target_file = IMG_UPLOAD_PATH . $file_name;
    $upload_ok = 1;

    $check = getimagesize($_FILES["file_to_upload"]["tmp_name"]);
    if ($check !== false)
        $upload_ok = 1;
    else {
        //set_flash('error', "Le Fichier choisi n'est pas une image.");
        set_flash('error', "Erreur lors de l'upload de l'image. Vérifiez le format et la taille.");
        $upload_ok = 0;
    }

    // Vérifier si le fichier existe déjà
    if (file_exists($target_file)) {
        //set_flash('error', 'Erreur upload image. Veuillez réesayer.');
        set_flash('error', 'Une erreur est survenue. Veuillez réessayer.');
        $upload_ok = 0;
    }

    // Check file size
    if ($_FILES["file_to_upload"]["size"] > 2097152) {
        //set_flash('error', 'Fichier trop lourd (taille maximale 2Mo).');
        set_flash('error', "Erreur lors de l'upload de l'image. Vérifiez le format et la taille.");
        $upload_ok = 0;
    }

    // Autoriser certains formats de fichier
    $image_type = $check["mime"];
    if (
        $image_type != "image/jpg" && $image_type != "image/png" && $image_type != "image/jpeg"
        && $image_type != "image/gif"
    ) {
        //set_flash('error', 'Seulement les formats JPG, JPEG, PNG & GIF sont autorisées.');
        set_flash('error', "Erreur lors de l'upload de l'image. Vérifiez le format et la taille.");
        $upload_ok = 0;
    }

    $width = $check[0];
    $height = $check[1];

    if ($width < 100 or $height < 100) {
        //set_flash('error', "Image trop petite, il faut avoir une taille d'au moins 100 x 100.");
        set_flash('error', "Erreur lors de l'upload de l'image. Vérifiez le format et la taille.");
        $upload_ok = 0;
        return null;
    }

    // Nouvelles largeur/hauteur en conservant le même ratio
    if ($width < 400 and $height < 300) {
        $new_width = $width;
        $new_height = $height;
    } elseif ($width / $height > 3 / 4) {
        $new_width = 300;
        $new_height = (int) ($height * ($new_width / $width));
    } else {
        $new_height = 400;
        $new_width = (int) ($width * ($new_height / $height));
    }

    // Redimensionnement
    $image_p = imagecreatetruecolor($new_width, $new_height);
    if ($image_type == "image/jpg" or $image_type == "image/jpeg")
        $image = imagecreatefromjpeg($_FILES["file_to_upload"]["tmp_name"]);
    elseif ($image_type == "image/gif")
        $image = imagecreatefromgif($_FILES["file_to_upload"]["tmp_name"]);
    else
        $image = imagecreatefrompng($_FILES["file_to_upload"]["tmp_name"]);


    imagecopyresampled($image_p, $image, 0, 0, 0, 0, $new_width, $new_height, $width, $height);

    if ($image_type == "image/jpg" or $image_type == "image/jpeg")
        imagejpeg($image_p, $target_file);
    elseif ($image_type == "image/gif")
        imagegif($image_p, $target_file);
    else
        imagepng($image_p, $target_file);


    // Vérifier si $upload_ok a été mis à 0 par une erreur
    if ($upload_ok == 0)
        set_flash('error', "Une erreur est survenue. Veuillez réessayer.");
    else {
        //set_flash('success', "Fichier " . htmlspecialchars(basename($_FILES["file_to_upload"]["name"])) . " à été upload.");
        return $file_name;
    }
}

/**
 * Controlleur pour ajouter une media
 */
function media_add_media()
{
    if (!is_admin()) {
        reset_session();
    }

    $data = [];

    if (is_post()) {

        $data['titre'] = post('titre');
        $data['stock'] = post('stock');

        if (empty(post('title')) || empty(post('stock'))) {
            set_flash('error', 'Tous les champs sont obligatoires.');
            load_view_with_layout('media/add_media', $data);
        } elseif (!validate_title(post('title'))) {
            set_flash('error', 'Le titre ne doit pas etre vide et comporter maximum 200 characteres.');
            load_view_with_layout('media/add_media', $data);
        } elseif (!validate_stock(post('stock'))) {
            set_flash('error', 'Le stock doit etre un entier positif.');
            load_view_with_layout('media/add_media', $data);
        }

        // FILE UPLOAD
        if (post('upload_file') === null)
            $data["upload_file"] = upload_file();
        else
            $data["upload_file"] = post('upload_file');

        if (post('type') === "livre") {
            $data['title'] = "Ajout Livre";
            if (post('isbn') && post('author') && post('pages') && post('year')) {
                add_book();
                redirect('media/add_media');
            } else
                load_view_with_layout('media/add_book', $data);
        } elseif (post('type') === "film") {
            $data['title'] = "Ajout Film";
            if (post('producer') && post('length') && post('year')) {
                add_movie();
                redirect('media/add_media');
            } else
                load_view_with_layout('media/add_movie', $data);
        } elseif (post('type') === "jeu") {
            $data['title'] = "Ajout Jeu";
            if (post('editor')) {
                add_game();
                redirect('media/add_media');
            } else
                load_view_with_layout('media/add_game', $data);
        }
    } else
        load_view_with_layout('media/add_media', $data);
}


/**
 * Ajout des livres
 * 
 */
function add_book()
{

    $data = [];

    if (is_post()) {

        $data['title'] = $title = clean_input(post('title'));
        $data['type'] = $type = post('type');
        $data['genre'] = $genre = post('genre');
        $data['isbn'] = $isbn = clean_input(post('isbn'));
        $data['author'] = $author = clean_input(post('author'));
        $data['pages'] = $pages = clean_input(post('pages'));
        $data['year_published'] = $year_published = clean_input(post('year'));
        $data['summary'] = $summary = clean_input(post('summary'));
        $data['stock'] = $stock = clean_input(post('stock'));
        $data['upload_file'] = $image = post('upload_file');


        // Validation
        if (empty($title) || empty($isbn) || empty($author) || empty($pages) || empty($year_published))
            set_flash('error', 'Tous les champs sont obligatoires.');
        elseif (!validate_author($author))
            set_flash('error', "Le nom de l'auteur doit comporter entre 2 et 200 characteres.");
        elseif (!validate_isbn_format($isbn))
            set_flash('error', 'Format ISBN invalide: il doit comporter de 10 à 13 chiffres.');
        elseif (!empty(get_media_by_isbn($isbn)))
            set_flash('error', 'ISBN deja existant.');
        elseif (!validate_pages($pages))
            set_flash('error', 'Nombre de page invalide: la valeur doit etre comprise entre 1 et 9999.');
        elseif (!validate_publish_year($year_published))
            set_flash('error', 'Année de publication invalide: seulement à partir de 1900.');
        else {
            // Créer l'utilisateur
            $media_id = create_media_book($title, $image, $type, $genre, $isbn, $author, $pages, $year_published, $summary, $stock);

            if ($media_id) {
                set_flash('success', 'Média ajouté avec succès.');
                redirect('media/add_media');
            } else {
                set_flash('error', 'Erreur lors de l\'ajout du nouvel media.');
            }
        }
    }

    load_view_with_layout('media/add_book', $data);
}

function add_movie()
{

    $data = [];

    if (is_post()) {

        $data['title'] = $title = clean_input(post('title'));
        $data['type'] = $type = post('type');
        $data['genre'] = $genre = post('genre');
        $data['producer'] = $producer = clean_input(post('producer'));
        $data['length'] = $length = clean_input(post('length'));
        $data['year'] = $year = clean_input(post('year'));
        $data['classification'] = $classification = clean_input(post('classification'));
        $data['synopsis'] = $synopsis = clean_input(post('synopsis'));
        $data['stock'] = $stock = clean_input(post('stock'));
        $data['upload_file'] = $image = post('upload_file');

        // Validation
        if (empty($title) || empty($producer) || empty($length) || empty($year) || empty($classification))
            set_flash('error', 'Tous les champs sont obligatoires.');
        elseif (!validate_title($title))
            set_flash('error', 'Le titre ne doit pas etre vide et comporter maximum 200 characteres.');
        elseif (!validate_stock($stock))
            set_flash('error', 'Le stock doit etre un entier positif.');
        elseif (!validate_author($producer))
            set_flash('error', "Le nom du réalisateur doit comporter entre 2 et 200 characteres.");
        elseif (!validate_movie_length($length))
            set_flash('error', 'Durée du film invalide: la valeur doit etre comprise entre 1 et 999.');
        elseif (!validate_publish_year($year))
            set_flash('error', 'Année de sortie invalide: seulement à partir de 1900.');
        else {
            $media_id = create_media_movie($title, $image, $type, $genre, $producer, $length, $year, $classification, $synopsis, $stock);

            if ($media_id) {
                set_flash('success', 'Ajout du media reussi!');
                redirect('media/add_media');
            } else {
                set_flash('error', 'Erreur lors de l\'ajout du nouvel media.');
            }
        }
    }

    load_view_with_layout('media/add_movie', $data);
}

function add_game()
{
    $data = [];

    if (is_post()) {

        $data['title'] = $title = clean_input(post('title'));
        $data['type'] = $type = post('type');
        $data['genre'] = $genre = post('genre');
        $data['editor'] = $editor = clean_input(post('editor'));
        $data['description'] = $description = clean_input(post('description'));
        $platform = [];
        if (post('platform-pc'))
            $platform[] = "PC";
        if (post('platform-ps'))
            $platform[] = "PlayStation";
        if (post('platform-xbox'))
            $platform[] = "Xbox";
        if (post('platform-nintendo'))
            $platform[] = "Nintendo";
        if (post('platform-mobile'))
            $platform[] = "Mobile";
        $data['platform'] = $platform = implode(",", $platform);
        $data['minimum_age'] = $minimum_age = clean_input(post('minimum_age'));
        $data['stock'] = $stock = clean_input(post('stock'));
        $data['upload_file'] = $image = post('upload_file');


        // Validation
        if (empty($title) || empty($editor) || empty($platform) || empty($minimum_age))
            set_flash('error', 'Tous les champs sont obligatoires.');
        elseif (!validate_author($editor))
            set_flash('error', "Le nom de l'editeur doit comporter entre 2 et 200 characteres.");
        elseif (strlen($platform) < 1)
            set_flash('error', 'Il faut selectionner au moins une plateforme.');
        else {
            // Créer l'utilisateur
            $media_id = create_media_game($title, $image, $type, $genre, $editor, $platform, $minimum_age, $description, $stock);

            if ($media_id) {
                set_flash('success', 'Ajout du media reussi!');
                redirect('media/add_media');
            } else {
                set_flash('error', 'Erreur lors de l\'ajout du nouvel media.');
            }
        }
    }

    load_view_with_layout('media/add_game', $data);
}


/**
 * Action: afficher le détail d'un media
 */
function media_show()
{
    // id peut venir en GET (?id=) ou en param (/media/show/123)
    $id = get('id');
    if (!$id) {
        // vérifier les params si appel via /media/show/123
        $parts = explode('/', trim($_SERVER['REQUEST_URI'], '/'));
        $id = $parts[2] ?? null;
    }

    if (!$id) {
        load_404();
        return;
    }

    // récupérer le media
    $media = get_media_by_id((int)$id);
    if (!$media) {
        load_404();
        return;
    }

    $data = [
        'title' => $media['title'] ?? 'Détail média',
        'media' => $media,
        'hide_footer' => true
    ];

    // Exposer un indicateur d'emprunt actif pour la vue (désactive suppression)
    $data['has_active_borrows'] = has_active_borrows_for_media((int)$id);
    $data['active_borrows_count'] = $data['has_active_borrows'] ? count_active_borrows_for_media((int)$id) : 0;

    load_view_with_layout('media/show', $data);
}


/**
 * Action: éditer un media (admin only)
 */
function media_edit()
{
    if (!is_admin()) {
        reset_session();
    }

    // id peut venir en GET (?id=) ou en param (/media/edit/123)
    $id = get('id');
    if (!$id) {
        $parts = explode('/', trim($_SERVER['REQUEST_URI'], '/'));
        $id = $parts[2] ?? null;
    }

    if (!$id) {
        load_404();
        return;
    }

    $media = get_media_by_id((int)$id);
    if (!$media) {
        load_404();
        return;
    }

    $data = ['media' => $media, 'title' => 'Modifier média'];

    if (is_post()) {
        // Gestion de la demande de confirmation de suppression
        if (post('action') === 'confirm_delete_cover') {
            $data['show_delete_confirmation'] = true;
        }

        // Gestion de la suppression effective de cover
        if (post('action') === 'delete_cover_confirmed') {
            if (!empty($media['image']) && file_exists(IMG_UPLOAD_PATH . $media['image'])) {
                if (unlink(IMG_UPLOAD_PATH . $media['image'])) {
                    if (update_media((int)$id, $media['title'], null, $media['type'], $media['genre'], $media['stock'])) {
                        set_flash('success', 'Cover supprimée avec succès.');
                    } else {
                        set_flash('error', 'Erreur lors de la mise à jour en base de données.');
                    }
                } else {
                    set_flash('error', 'Erreur lors de la suppression du fichier.');
                }
            } else {
                set_flash('warning', 'Aucune cover à supprimer.');
            }

            // Recharger les données du média après modification
            $media = get_media_by_id((int)$id);
            $data['media'] = $media;
            /*foreach ($media as $k => $v) {
                $data[$k] = $v;
            }*/

            // Charger la vue correspondante selon le type
            if (($media['type'] ?? '') === 'livre')
                load_view_with_layout('media/edit_book', $data);
            elseif (($media['type'] ?? '') === 'film')
                load_view_with_layout('media/edit_movie', $data);
            elseif (($media['type'] ?? '') === 'jeu')
                load_view_with_layout('media/edit_game', $data);
            else
                load_view_with_layout('media/add_media', $data);
            return;
        }

        // Gestion de l'annulation de suppression
        if (post('action') === 'cancel_delete_cover') {
            $data['show_delete_confirmation'] = false;
        }

        // champs communs
        $title = clean_input(post('title')) ?: $media['title'];
        $type = post('type') ?: $media['type'];
        $genre = post('genre') ?: $media['genre'];
        $stock = clean_input(post('stock')) !== null ? clean_input(post('stock')) : $media['stock'];

        if ($upload_file = upload_file()) {
            if (!empty($media['image']) && file_exists(IMG_UPLOAD_PATH . $media['image'])) {
                unlink(IMG_UPLOAD_PATH . $media['image']);
            }
        } else {
            $upload_file = $media['image'];
        }

        // validation basic
        if (empty($title)) {
            set_flash('error', 'Le titre est obligatoire.');
        } else {
            // mettre à jour la table medias
            if (!update_media((int)$id, $title, $upload_file, $type, $genre, $stock)) {
                set_flash('error', 'Erreur lors de la mise à jour du media.');
            } else {
                // mises à jour spécifiques au type
                if ($type === 'livre') {
                    $isbn = clean_input(post('isbn')) ?: $media['isbn'];
                    $author = clean_input(post('author')) ?: $media['author'];
                    $pages = clean_input(post('pages')) ?: $media['pages'];
                    $year_published = clean_input(post('year')) ?: $media['year_published'];
                    $summary = clean_input(post('summary')) ?: $media['summary'];

                    if (!update_media_book((int)$id, $isbn, $author, $pages, $year_published, $summary))
                        set_flash('warning', 'Le média principal a été mis à jour, mais les informations du livre n\'ont pas pu être mises à jour.');
                } elseif ($type === 'film') {
                    $producer = clean_input(post('producer')) ?: $media['producer'];
                    $length = clean_input(post('length')) ?: $media['length'];
                    $year = clean_input(post('year')) ?: $media['year'];
                    $classification = clean_input(post('classification')) ?: $media['classification'];
                    $synopsis = clean_input(post('synopsis')) ?: $media['synopsis'];

                    if (!update_media_movie((int)$id, $producer, $length, $year, $classification, $synopsis))
                        set_flash('warning', 'Le média principal a été mis à jour, mais les informations du film n\'ont pas pu être mises à jour.');
                } elseif ($type === 'jeu') {
                    $editor = clean_input(post('editor')) ?: $media['editor'];
                    $platform = [];
                    if (post('platform-pc')) $platform[] = 'PC';
                    if (post('platform-ps')) $platform[] = 'PlayStation';
                    if (post('platform-xbox')) $platform[] = 'Xbox';
                    if (post('platform-nintendo')) $platform[] = 'Nintendo';
                    if (post('platform-mobile')) $platform[] = 'Mobile';
                    $platform = count($platform) ? implode(',', $platform) : ($media['platform'] ?? '');
                    $minimum_age = clean_input(post('minimum_age')) ?: $media['minimum_age'];
                    $description = clean_input(post('description')) ?: $media['description'];

                    if (!update_media_game((int)$id, $editor, $platform, $minimum_age, $description))
                        set_flash('warning', 'Le média principal a été mis à jour, mais les informations du jeu n\'ont pas pu être mises à jour.');
                }

                set_flash('success', 'Mise à jour effectuée.');
                redirect('media/show?id=' . (int)$id);
            }
        }
    }

    // préparer les données pour remplir le formulaire
    // copier les champs du media dans $data pour que les vues d'édition réutilisent $data
    /*foreach ($media as $k => $v) {
        $data[$k] = $v;
    }*/

    // charger la vue correspondante selon le type
    if (($media['type'] ?? '') === 'livre')
        load_view_with_layout('media/edit_book', $data);
    elseif (($media['type'] ?? '') === 'film')
        load_view_with_layout('media/edit_movie', $data);
    elseif (($media['type'] ?? '') === 'jeu')
        load_view_with_layout('media/edit_game', $data);
    else
        load_view_with_layout('media/add_media', $data);
}

function media_mail_test()
{

    $message = "Line 1\r\nLine 2\r\nLine 3";

    // In case any of our lines are larger than 70 characters, we should use wordwrap()
    $message = wordwrap($message, 70, "\r\n");

    $headers = 'From: noreply@37.26.187.6' . "\r\n" .
        'Reply-To: noreply@37.26.187.6' . "\r\n" .
        'X-Mailer: PHP/' . phpversion();

    // Send
    if (mail('cosmin.bilga@laplateforme.io', 'My Subject', $message, $headers) === false)
        echo "envoie echoué";
}

/**
 * Action: supprimer un media (admin only)
 */
function media_delete()
{
    if (!is_admin()) {
        reset_session();
    }

    // id via POST ou URL /media/delete/123
    $id = post('id');
    if (!$id) {
        $parts = explode('/', trim($_SERVER['REQUEST_URI'], '/'));
        $id = $parts[2] ?? null;
    }

    if (!$id) {
        set_flash('error', 'Identifiant du média manquant.');
        redirect('media/catalogue');
    }

    $media = get_media_by_id((int)$id);
    if (!$media) {
        set_flash('error', 'Média introuvable.');
        redirect('media/catalogue');
    }

    // CSRF pour POST
    if (is_post()) {
        $token = post('csrf_token');
        if (!$token || !verify_csrf_token($token)) {
            set_flash('error', 'Jeton CSRF invalide.');
            redirect('media/show?id=' . (int)$id);
        }

        // Empêcher la suppression s'il existe des emprunts actifs
        $active_count = count_active_borrows_for_media((int)$id);
        if ($active_count > 0) {
            set_flash('warning', "Suppression impossible: $active_count emprunt(s) en cours pour ce média. Veuillez les clôturer avant suppression.");
            redirect('media/show?id=' . (int)$id);
        }

        if (delete_media((int)$id)) {
            set_flash('success', 'Média supprimé avec succès.');
            redirect('media/catalogue');
        } else {
            set_flash('error', 'Erreur lors de la suppression du média.');
            redirect('media/show?id=' . (int)$id);
        }
    }

    // Si GET, afficher simplement la page show avec un message?
    redirect('media/show?id=' . (int)$id);
}
