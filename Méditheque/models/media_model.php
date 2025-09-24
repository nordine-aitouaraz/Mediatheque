<?php
// Modele pour les medias (requêtes paramétrées et recherche sécurisée)


function get_media_stock($media_id)
{
    $query = "SELECT stock from medias WHERE id = ?";
    $stock = db_select_one($query, [$media_id]);
    return $stock['stock'];
}

function set_media_stock($media_id, $stock)
{
    $query = "UPDATE medias SET stock= ? WHERE id = ?";

    return db_execute($query, [$stock, $media_id]);
}


/**
 * Récupere un media par id
 */
function get_media_by_id($media_id, $type = null)
{
    $params = [$media_id];
    if ($type !== null) {
        if ($type === 'livre')
            $query = "SELECT medias.*, books.* FROM medias JOIN books ON books.media_id = medias.id WHERE medias.id = ?";
        elseif ($type === 'film')
            $query = "SELECT medias.*, movies.* FROM medias JOIN movies ON movies.media_id = medias.id WHERE medias.id = ?";
        elseif ($type === 'jeu')
            $query = "SELECT medias.*, games.* FROM medias JOIN games ON games.media_id = medias.id WHERE medias.id = ?";
        else
            $query = "SELECT medias.*, books.*, movies.*, games.* FROM medias LEFT JOIN books ON books.media_id = medias.id LEFT JOIN movies ON movies.media_id = medias.id LEFT JOIN games ON games.media_id = medias.id WHERE medias.id = ?";
    } else {
        $query = "SELECT medias.*, books.*, movies.*, games.* FROM medias LEFT JOIN books ON books.media_id = medias.id LEFT JOIN movies ON movies.media_id = medias.id LEFT JOIN games ON games.media_id = medias.id WHERE medias.id = ?";
    }

    return db_select_one($query, $params);
}


/**
 * Récupere un media par l'isbn
 */
function get_media_by_isbn($isbn)
{
    $query = "SELECT medias.*, books.* FROM medias JOIN books ON books.media_id = medias.id WHERE books.isbn = ?";
    return db_select_one($query, [$isbn]);
}

/**
 * Construire WHERE clause et paramètres pour la recherche
 */
function build_search_where(&$params, $search = null, $type = null, $available = false, $genre = null, $author = null, $year = null, $isbn = null)
{
    $where = [];

    if ($search !== null && $search !== '') {
        $where[] = "medias.title LIKE ?";
        $params[] = "%$search%";
    }

    if ($type) {
        $where[] = "medias.type = ?";
        $params[] = $type;
    }

    if ($available) {
        $where[] = "medias.stock > 0";
    }

    // genre can be string or array for multi-selection
    if ($genre !== null && $genre !== '') {
        if (is_array($genre)) {
            $placeholders = implode(',', array_fill(0, count($genre), '?'));
            $where[] = "medias.genre IN ($placeholders)";
            foreach ($genre as $g) $params[] = $g;
        } else {
            $where[] = "medias.genre = ?";
            $params[] = $genre;
        }
    }

    // Auteur (books.author)
    if ($author !== null && $author !== '') {
        $where[] = "books.author LIKE ?";
        $params[] = "%$author%";
    }

    // ISBN exact match
    if ($isbn !== null && $isbn !== '') {
        $where[] = "books.isbn = ?";
        $params[] = $isbn;
    }

    // Année: chercher dans books.year_published OR movies.year
    if ($year !== null && $year !== '') {
        $where[] = "(books.year_published = ? OR movies.year = ? )";
        $params[] = $year;
        $params[] = $year;
    }

    if (!empty($where)) {
        return ' WHERE ' . implode(' AND ', $where);
    }

    return '';
}

/**
 * Recuperer tous les medias
 */
function get_all_medias($limit = null, $offset = 0, $search = null, $available = false, $genre = null, $author = null, $year = null, $isbn = null, $order_by = null)
{
    $query = "SELECT medias.*, books.*, movies.*, games.* FROM medias LEFT JOIN books ON books.media_id = medias.id LEFT JOIN movies ON movies.media_id = medias.id LEFT JOIN games ON games.media_id = medias.id";
    $params = [];

    // Respect function signature: ($params, $search, $type, $available, $genre, $author, $year, $isbn)
    $query .= build_search_where($params, $search, null, $available, $genre, $author, $year, $isbn);

    // order by
    if ($order_by === 'title_asc') {
        $query .= " ORDER BY medias.title ASC";
    } elseif ($order_by === 'title_desc') {
        $query .= " ORDER BY medias.title DESC";
    } elseif ($order_by === 'year_desc') {
        $query .= " ORDER BY COALESCE(movies.year, books.year_published) DESC";
    } elseif ($order_by === 'latest') {
        $query .= " ORDER BY medias.id DESC";
    }

    if ($limit !== null) {
        $query .= " LIMIT " . (int)$offset . ", " . (int)$limit;
    }

    return db_select($query, $params);
}

/**
 * Compte total des médias pour pagination
 */
function count_medias($search = null, $type = null, $available = false, $genre = null, $author = null, $year = null, $isbn = null)
{
    $query = "SELECT COUNT(DISTINCT medias.id) as total FROM medias LEFT JOIN books ON books.media_id = medias.id LEFT JOIN movies ON movies.media_id = medias.id LEFT JOIN games ON games.media_id = medias.id";
    $params = [];

    $query .= build_search_where($params, $search, $type, $available, $genre, $author, $year, $isbn);

    $row = db_select_one($query, $params);
    return $row['total'] ?? 0;
}

/**
 * Recuperer tous les livres
 */
function get_all_books($limit = null, $offset = 0, $search = null, $available = false, $genre = null, $author = null, $year = null, $isbn = null, $order_by = null)
{
    $query = "SELECT medias.*, books.* FROM medias JOIN books ON books.media_id = medias.id";
    $params = [];

    // Filter within books; pass correct argument order
    $query .= build_search_where($params, $search, 'livre', $available, $genre, $author, $year, $isbn);

    if ($order_by === 'title_asc') {
        $query .= " ORDER BY medias.title ASC";
    } elseif ($order_by === 'title_desc') {
        $query .= " ORDER BY medias.title DESC";
    }

    if ($limit !== null) {
        $query .= " LIMIT " . (int)$offset . ", " . (int)$limit;
    }

    return db_select($query, $params);
}

/**
 * Recuperer tous les films
 */
function get_all_movies($limit = null, $offset = 0, $search = null, $available = false, $genre = null, $author = null, $year = null, $isbn = null, $order_by = null)
{
    $query = "SELECT medias.*, movies.* FROM medias JOIN movies ON movies.media_id = medias.id";
    $params = [];

    // Filter within movies; pass correct argument order
    $query .= build_search_where($params, $search, 'film', $available, $genre, $author, $year, $isbn);

    if ($order_by === 'title_asc') {
        $query .= " ORDER BY medias.title ASC";
    } elseif ($order_by === 'title_desc') {
        $query .= " ORDER BY medias.title DESC";
    }

    if ($limit !== null) {
        $query .= " LIMIT " . (int)$offset . ", " . (int)$limit;
    }

    return db_select($query, $params);
}

/**
 * Recuperer tous les jeux
 */
function get_all_games($limit = null, $offset = 0, $search = null, $available = false, $genre = null, $author = null, $year = null, $isbn = null, $order_by = null)
{
    $query = "SELECT medias.*, games.* FROM medias JOIN games ON games.media_id = medias.id";
    $params = [];

    // Filter within games; pass correct argument order
    $query .= build_search_where($params, $search, 'jeu', $available, $genre, $author, $year, $isbn);

    if ($order_by === 'title_asc') {
        $query .= " ORDER BY medias.title ASC";
    } elseif ($order_by === 'title_desc') {
        $query .= " ORDER BY medias.title DESC";
    }

    if ($limit !== null) {
        $query .= " LIMIT " . (int)$offset . ", " . (int)$limit;
    }

    return db_select($query, $params);
}

/**
 * Ajout dans la table medias
 */
function create_media($title, $image, $type, $genre, $stock = 1)
{
    $query = "INSERT INTO medias (stock, title, type, genre, image) VALUES (?, ?, ?, ?, ?)";

    if (db_execute($query, [$stock, $title, $type, $genre, $image])) {
        return db_last_insert_id();
    }

    return false;
}

/**
 * Créer un nouveau media de type livre
 */
function create_media_book($title, $image, $type, $genre, $isbn, $author, $pages, $year_published, $summary, $stock = 1)
{
    // Ajout dans medias
    if (!$media_id = create_media($title, $image, $type, $genre, $stock))
        return $media_id;

    // Ajout dans books
    $query = "INSERT INTO books (media_id, isbn, author, pages, year_published, summary) VALUES (?, ?, ?, ?, ?, ?)";

    if (db_execute($query, [$media_id, $isbn, $author, $pages, $year_published, $summary])) {
        return $media_id;
    }

    return false;
}

/**
 * Créer un nouveau media de type film
 */
function create_media_movie($title, $image, $type, $genre, $producer, $length, $year, $classification, $synopsis, $stock = 1)
{

    /// Ajout dans medias
    if (!$media_id = create_media($title, $image, $type, $genre, $stock))
        return $media_id;

    // Ajout dans movies
    $query = "INSERT INTO movies (media_id, producer, length, year, classification, synopsis) VALUES (?, ?, ?, ?, ?, ?)";

    if (db_execute($query, [$media_id, $producer, $length, $year, $classification, $synopsis])) {
        return $media_id;
    }

    return false;
}

/**
 * Créer un nouveau media de type jeu
 */
function create_media_game($title, $image, $type, $genre, $editor, $platform, $minimum_age, $description, $stock = 1)
{

    /// Ajout dans medias
    if (!$media_id = create_media($title, $image, $type, $genre, $stock))
        return $media_id;

    // Ajout dans games
    $query = "INSERT INTO games (media_id, editor, platform, minimum_age, description) VALUES (?, ?, ?, ?, ?)";

    if (db_execute($query, [$media_id, $editor, $platform, $minimum_age, $description])) {
        return $media_id;
    }

    return false;
}


/**
 * Mettre à jour la table medias (champs communs)
 */
function update_media($media_id, $title, $image, $type, $genre, $stock)
{
    $query = "UPDATE medias SET title = ?, image = ?, type = ?, genre = ?, stock = ? WHERE id = ?";
    return db_execute($query, [$title, $image, $type, $genre, $stock, $media_id]);
}


/**
 * Mettre à jour les champs spécifiques d'un livre
 */
function update_media_book($media_id, $isbn, $author, $pages, $year_published, $summary)
{
    $query = "UPDATE books SET isbn = ?, author = ?, pages = ?, year_published = ?, summary = ? WHERE media_id = ?";
    return db_execute($query, [$isbn, $author, $pages, $year_published, $summary, $media_id]);
}


/**
 * Mettre à jour les champs spécifiques d'un film
 */
function update_media_movie($media_id, $producer, $length, $year, $classification, $synopsis)
{
    $query = "UPDATE movies SET producer = ?, length = ?, year = ?, classification = ?, synopsis = ? WHERE media_id = ?";
    return db_execute($query, [$producer, $length, $year, $classification, $synopsis, $media_id]);
}


/**
 * Mettre à jour les champs spécifiques d'un jeu
 */
function update_media_game($media_id, $editor, $platform, $minimum_age, $description)
{
    $query = "UPDATE games SET editor = ?, platform = ?, minimum_age = ?, description = ? WHERE media_id = ?";
    return db_execute($query, [$editor, $platform, $minimum_age, $description, $media_id]);
}

function get_medias_count_by_category()
{
    $query = "SELECT type, COUNT(*) as count FROM medias GROUP BY type";
    return db_select($query);
}

function get_medias_count_by_genre()
{
    $query = "SELECT genre, COUNT(*) as count FROM medias GROUP BY genre";
    return db_select($query);
}


/**
 * Renvoie la liste de tous les covers utilsées par les medias
 */
function get_covers_list()
{
    $query = "SELECT image FROM medias GROUP BY image";
    $result = db_select($query);
    $covers_list = [];
    foreach ($result as $r)
        $covers_list[] = $r["image"];
    return $covers_list;
}

/**
 * Récupère des suggestions de médias pour l'autocomplétion
 */
function get_media_suggestions_for_datalist($limit = 20)
{
    $query = "SELECT DISTINCT medias.title, medias.type 
              FROM medias 
              ORDER BY medias.title ASC 
              LIMIT ?";

    return db_select($query, [$limit]);
}

/**
 * Récupère des médias aléatoires pour les suggestions par défaut
 */
function get_random_media_for_datalist($limit = 10)
{
    $query = "SELECT DISTINCT medias.title, medias.type 
              FROM medias 
              ORDER BY RAND() 
              LIMIT ?";

    return db_select($query, [$limit]);
}

/**
 * Supprime un média et ses dépendances
 * - Efface les emprunts liés dans borrow_list (FK sans ON DELETE CASCADE)
 * - Supprime l'entrée dans medias (les tables spécifiques sont en CASCADE)
 * - Supprime le fichier de cover s'il existe
 */
function delete_media($media_id)
{
    $media_id = (int)$media_id;
    // Récupérer l'image avant suppression DB
    $media = db_select_one("SELECT image FROM medias WHERE id = ?", [$media_id]);

    // Sécurité: empêcher la suppression si emprunts actifs
    $row = db_select_one("SELECT COUNT(*) as cnt FROM borrow_list WHERE media_id = ? AND status = 'borrowed'", [$media_id]);
    if ((int)($row['cnt'] ?? 0) > 0) {
        return false;
    }

    db_begin_transaction();

    // Supprimer l'historique d'emprunts (aucun emprunt actif à ce stade)
    db_execute("DELETE FROM borrow_list WHERE media_id = ?", [$media_id]);

    // Supprimer le média (cascade vers books/movies/games)
    $ok = db_execute("DELETE FROM medias WHERE id = ?", [$media_id]);
    if (!$ok) {
        db_rollback();
        return false;
    }

    db_commit();

    // Supprimer le fichier cover si présent
    if (!empty($media['image'])) {
        $path = IMG_UPLOAD_PATH . $media['image'];
        if (file_exists($path)) {
            @unlink($path);
        }
    }

    return true;
}
