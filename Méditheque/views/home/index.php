<?php // debug: removed print_r($_SESSION) 
?>


<div class="hero">
    <div class="hero-content">
        <h1><?php echo nl2br(esc($message)); ?></h1>
        <?php if (!is_logged_in()): ?>
            <div class="hero-buttons">
                <a href="<?php echo url('auth/register'); ?>" class="btn btn-primary">S'enregistrer</a>
                <a href="<?php echo url('auth/login'); ?>" class="btn btn-secondary">Se connecter</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Barre de recherche (champ avec icône, soumission à la touche Entrée ou clic sur la loupe) -->
    <div class="hero-search">
        <form action="<?php echo url('media/catalogue'); ?>" method="get" class="search-form" role="search" aria-label="Barre de recherche">
            <div class="search-wrapper">
                <input type="text" name="q" id="search-input-home" list="search-suggestions-home" aria-label="Recherche" placeholder="Rechercher des livres, films, jeux-vidéo..." value="<?php echo esc($q ?? get('q') ?? ''); ?>" autocomplete="off" />
                <datalist id="search-suggestions-home">
                    <?php if (!empty($search_suggestions)): ?>
                        <?php foreach ($search_suggestions as $suggestion): ?>
                            <?php
                            $type_display = '';
                            switch ($suggestion['type']) {
                                case 'livre':
                                    $type_display = 'Livre';
                                    break;
                                case 'film':
                                    $type_display = 'Film';
                                    break;
                                case 'jeu':
                                    $type_display = 'Jeu';
                                    break;
                                default:
                                    $type_display = ucfirst($suggestion['type']);
                            }
                            ?>
                            <option value="<?php echo esc($suggestion['title']); ?>"><?php echo esc($suggestion['title'] . ' (' . $type_display . ')'); ?></option>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </datalist>
                <button type="submit" class="search-button" aria-label="Rechercher">
                    <!-- Icône loupe SVG -->
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="7"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                </button>
            </div>
        </form>
    </div>
</div>

<?php if (!empty($new_items_pages) && is_array($new_items_pages)): ?>
    <?php render_carousel('Nouveautés', 'nouveautes', $new_items_pages); ?>
<?php endif; ?>

<?php
// Helper to render a carousel section
function render_carousel($title, $type_key, $pages)
{
    if (empty($pages) || !is_array($pages)) return;
    $total = count($pages);
?>
    <section class="carousel-section">
        <div class="container">
            <h2><?php echo esc($title); ?></h2>
            <div class="carousel" id="carousel-<?php echo esc($type_key); ?>">
                <?php // Radios de contrôle (CSS-only)
                for ($i = 1; $i <= $total; $i++): ?>
                    <input type="radio" name="<?php echo esc($type_key); ?>-slider" id="<?php echo esc($type_key); ?>-s<?php echo (int)$i; ?>" class="carousel-input" <?php echo $i === 1 ? 'checked' : ''; ?> />
                <?php endfor; ?>
                <div class="carousel-viewport">
                    <?php foreach ($pages as $i => $page): $index = $i + 1;
                        $prev = $index === 1 ? $total : $index - 1;
                        $next = $index === $total ? 1 : $index + 1; ?>
                        <div class="slide" data-index="<?php echo (int)$index; ?>">
                            <label class="carousel-arrow left" for="<?php echo esc($type_key); ?>-s<?php echo (int)$prev; ?>" aria-label="Slide précédente">&#10094;</label>
                            <label class="carousel-arrow right" for="<?php echo esc($type_key); ?>-s<?php echo (int)$next; ?>" aria-label="Slide suivante">&#10095;</label>
                            <?php foreach ($page as $item): ?>
                                <div class="content-card" id="media-card-<?php echo (int)($item['id'] ?? $item['media_id'] ?? 0); ?>">
                                    <a class="media-card" href="<?php echo url('media/show?id=' . ($item['id'] ?? $item['media_id'] ?? '')); ?>">
                                        <img src="<?php
                                                    if (!empty($item['image']) && file_exists('uploads/covers/' . $item['image']))
                                                        echo COVERS_URL . $item['image'];
                                                    else
                                                        switch ($item['type'] ?? '') {
                                                            case 'film':
                                                                echo BASE_URL . 'assets/images/default_movie.svg';
                                                                break;
                                                            case 'jeu':
                                                                echo BASE_URL . 'assets/images/default_game.svg';
                                                                break;
                                                            case 'livre':
                                                                echo BASE_URL . 'assets/images/default_book.svg';
                                                                break;
                                                            default:
                                                                echo BASE_URL . 'assets/images/default-cover.svg';
                                                        }
                                                    ?>" class="cover-image" alt="Cover">
                                        <h3><?php echo html_entity_decode($item['title'] ?? ''); ?></h3>
                                        <?php $stock = (int)($item['stock'] ?? ($item->stock ?? 0));
                                        $in_stock = $stock > 0; ?>
                                        <p class="availability">
                                            <span class="status-dot <?php echo $in_stock ? 'available' : 'unavailable'; ?>"></span>
                                            <?php echo $in_stock ? 'Disponible' : 'Indisponible'; ?>
                                        </p>
                                    </a>
                                    <p class="meta small">
                                        <?php if (!is_logged_in()): ?>
                                    <form action="/auth/login">
                                        <input type="submit" value="S'authentifier" class="btn btn-full btn-borrow">
                                    </form>
                                <?php else: ?>
                                    <?php if (($item['stock'] ?? 0) < 1): ?>
                                        <input type="submit" value="Indisponible" class="btn btn-full" disabled>
                                    <?php else: ?>
                                        <a href="#confirm-borrow-<?php echo (int)($item['id'] ?? 0); ?>" class="btn btn-full btn-borrow">Emprunter</a>
                                    <?php endif; ?>
                                <?php endif; ?>
                                </p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <?php // Modals pour chaque item du carousel
    foreach ($pages as $page):
        foreach ($page as $item):
            $item_id = $item['id'] ?? $item['media_id'] ?? 0;
            if ($item_id > 0): ?>
                <!-- CSS-only modal for borrow confirmation per item -->
                <div id="confirm-borrow-<?php echo (int)$item_id; ?>" class="modal-overlay" aria-hidden="true">
                    <div class="modal" role="dialog" aria-labelledby="confirm-borrow-title-<?php echo (int)$item_id; ?>">
                        <header id="confirm-borrow-title-<?php echo (int)$item_id; ?>">Confirmer l'emprunt</header>
                        <div class="modal-body">
                            <div class="ab-thumb">
                                <img src="<?php
                                            if (!empty($item['image']) && file_exists('uploads/covers/' . $item['image']))
                                                echo COVERS_URL . $item['image'];
                                            else
                                                switch ($item['type'] ?? '') {
                                                    case 'film':
                                                        echo BASE_URL . 'assets/images/default_movie.svg';
                                                        break;
                                                    case 'jeu':
                                                        echo BASE_URL . 'assets/images/default_game.svg';
                                                        break;
                                                    case 'livre':
                                                        echo BASE_URL . 'assets/images/default_book.svg';
                                                        break;
                                                    default:
                                                        echo BASE_URL . 'assets/images/default-cover.svg';
                                                }
                                            ?>" alt="Miniature">
                            </div>
                            <p>Voulez-vous emprunter « <?php echo esc($item['title'] ?? ''); ?> » ?</p>
                        </div>
                        <div class="modal-actions">
                            <a href="#media-card-<?php echo (int)$item_id; ?>" class="btn btn-secondary">Annuler</a>
                            <form method="post" action="<?php echo url('borrow/media'); ?>">
                                <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                                <input type="hidden" name="user_id" value="<?php echo (int)($_SESSION['user_id'] ?? 0); ?>">
                                <input type="hidden" name="media_id" value="<?php echo (int)$item_id; ?>">
                                <input type="hidden" name="redirect_page" value="<?php echo esc('home/index'); ?>">
                                <button type="submit" class="btn btn-primary">Confirmer</button>
                            </form>
                        </div>
                    </div>
                </div>
    <?php endif;
        endforeach;
    endforeach;
    ?>
<?php
}

// Helper to render a carousel with modals for nouveautés
function render_carousel_nouveautes($title, $type_key, $pages)
{
    if (empty($pages) || !is_array($pages)) return;
    $total = count($pages);
?>
    <section class="carousel-section new-items">
        <div class="container">
            <h2><?php echo esc($title); ?></h2>
            <div class="carousel" id="carousel-<?php echo esc($type_key); ?>">
                <?php // Radios de contrôle (CSS-only)
                for ($i = 1; $i <= $total; $i++): ?>
                    <input type="radio" name="<?php echo esc($type_key); ?>-slider" id="<?php echo esc($type_key); ?>-s<?php echo (int)$i; ?>" class="carousel-input" <?php echo $i === 1 ? 'checked' : ''; ?> />
                <?php endfor; ?>
                <div class="carousel-viewport">
                    <?php foreach ($pages as $i => $page): $index = $i + 1;
                        $prev = $index === 1 ? $total : $index - 1;
                        $next = $index === $total ? 1 : $index + 1; ?>
                        <div class="slide" data-index="<?php echo (int)$index; ?>">
                            <label class="carousel-arrow left" for="<?php echo esc($type_key); ?>-s<?php echo (int)$prev; ?>" aria-label="Slide précédente">&#10094;</label>
                            <label class="carousel-arrow right" for="<?php echo esc($type_key); ?>-s<?php echo (int)$next; ?>" aria-label="Slide suivante">&#10095;</label>
                            <?php foreach ($page as $item): ?>
                                <div class="content-card" id="media-card-<?php echo (int)$item['id']; ?>">
                                    <a class="media-card" href="<?php echo url('media/show?id=' . ($item['id'] ?? $item['media_id'] ?? '')); ?>">
                                        <img src="<?php
                                                    if ($item['image'] and file_exists("uploads/covers/" . $item['image']))
                                                        e(COVERS_URL . $item['image']);
                                                    else
                                                        switch ($item['type']) {
                                                            case 'film':
                                                                echo BASE_URL . "assets/images/default_movie.svg";
                                                                break;
                                                            case 'jeu':
                                                                echo BASE_URL . "assets/images/default_game.svg";
                                                                break;
                                                            case 'livre':
                                                                echo BASE_URL . "assets/images/default_book.svg";
                                                                break;
                                                            default:
                                                        } ?>" class="cover-image">
                                        <h3><?php echo html_entity_decode($item['title']); ?></h3>
                                        <?php if (!empty($item['author'])): ?>
                                            <p class="meta">Par <?php echo esc($item['author']); ?></p>
                                        <?php endif; ?>
                                        <p class="meta small">Type: <?php echo esc($item['type'] ?? $item['media_type'] ?? 'N/A'); ?></p>
                                        <?php $stock = (int)($item['stock'] ?? ($item->stock ?? 0)); ?>
                                        <?php $in_stock = $stock > 0; ?>
                                        <p class="availability">
                                            <span class="status-dot <?php echo $in_stock ? 'available' : 'unavailable'; ?>"></span>
                                            <?php echo $in_stock ? 'Disponible' : 'Indisponible'; ?>
                                        </p>
                                    </a>
                                    <p class="meta small">
                                        <?php if (!is_logged_in()): ?>
                                    <form action="/auth/login">
                                        <input type="submit" value="S'authentifier pour emprunter" class="btn btn-full btn-borrow">
                                    </form>
                                <?php else: ?>
                                    <?php if (($item['stock'] ?? 0) < 1): ?>
                                        <input type="submit" value="Indisponible" class="btn btn-full" disabled>
                                    <?php else: ?>
                                        <!-- Trigger CSS-only modal via anchor fragment -->
                                        <a href="#confirm-borrow-<?php echo (int)$item['id']; ?>" class="btn btn-full btn-borrow">Emprunter</a>
                                    <?php endif; ?>
                                <?php endif; ?>
                                </p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <?php // Modals pour chaque item des nouveautés
    foreach ($pages as $page):
        foreach ($page as $item): ?>
            <!-- CSS-only modal for borrow confirmation per item -->
            <div id="confirm-borrow-<?php echo (int)$item['id']; ?>" class="modal-overlay" aria-hidden="true">
                <div class="modal" role="dialog" aria-labelledby="confirm-borrow-title-<?php echo (int)$item['id']; ?>">
                    <header id="confirm-borrow-title-<?php echo (int)$item['id']; ?>">Confirmer l'emprunt</header>
                    <div class="modal-body">
                        <div class="ab-thumb">
                            <img src="<?php
                                        if (!empty($item['image']) && file_exists('uploads/covers/' . $item['image']))
                                            echo COVERS_URL . $item['image'];
                                        else
                                            switch ($item['type'] ?? '') {
                                                case 'film':
                                                    echo BASE_URL . 'assets/images/default_movie.svg';
                                                    break;
                                                case 'jeu':
                                                    echo BASE_URL . 'assets/images/default_game.svg';
                                                    break;
                                                case 'livre':
                                                    echo BASE_URL . 'assets/images/default_book.svg';
                                                    break;
                                                default:
                                                    echo BASE_URL . 'assets/images/default-cover.svg';
                                            }
                                        ?>" alt="Miniature">
                        </div>
                        <p>Voulez-vous emprunter « <?php echo esc($item['title']); ?> » ?</p>
                    </div>
                    <div class="modal-actions">
                        <a href="#media-card-<?php echo (int)$item['id']; ?>" class="btn btn-secondary">Annuler</a>
                        <form method="post" action="<?php echo url('borrow/media'); ?>">
                            <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                            <input type="hidden" name="user_id" value="<?php echo (int)($_SESSION['user_id'] ?? 0); ?>">
                            <input type="hidden" name="media_id" value="<?php echo (int)$item['id']; ?>">
                            <input type="hidden" name="redirect_page" value="<?php echo esc('home/index'); ?>">
                            <button type="submit" class="btn btn-primary">Confirmer</button>
                        </form>
                    </div>
                </div>
            </div>
<?php endforeach;
    endforeach;
}
?>

<?php
// Render carousels: Livres, Films, Jeux
render_carousel('Livres', 'books', $books_pages ?? []);
render_carousel('Films', 'movies', $movies_pages ?? []);
render_carousel('Jeux', 'games', $games_pages ?? []);
?>