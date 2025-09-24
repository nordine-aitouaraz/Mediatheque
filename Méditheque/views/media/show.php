<?php
// Vue détail media
$media = $media ?? ($data['media'] ?? []);

// Déterminer une URL de retour sûre (priorité au référer interne, sinon catalogue)
$back_url = url('media/catalogue');
if (!empty($_SERVER['HTTP_REFERER'])) {
    $ref = $_SERVER['HTTP_REFERER'];
    $ref_host = parse_url($ref, PHP_URL_HOST);
    if ($ref_host && isset($_SERVER['HTTP_HOST']) && $ref_host === $_SERVER['HTTP_HOST']) {
        $back_url = htmlspecialchars($ref, ENT_QUOTES, 'UTF-8');
    }
}

?>

<div class="container media-detail">
    <div class="content-card content-card-show">
        <h2><?php echo esc($media['title'] ?? 'Titre inconnu'); ?></h2>
        <div class="content-card-show-info">
            <div class="card-info-img">
                <img src="<?php
                            if (!empty($media['image']) && file_exists(IMG_UPLOAD_PATH . $media['image']))
                                echo COVERS_URL . $media['image'];
                            else
                                switch ($media['type'] ?? '') {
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
                            ?>" alt="Cover" class="cover-image" id="media-cover-image">
            </div>

            <div class="card-info-txt">
                <p><strong>Type :</strong> <?php echo esc($media['type'] ?? ''); ?></p>
                <p><strong>Genre :</strong> <?php echo esc($media['genre'] ?? ''); ?></p>
                <p><strong>Stock :</strong> <?php echo isset($media['stock']) ? (int)$media['stock'] : 0; ?></p>

                <?php if (!empty($media['author'])): ?>
                    <p><strong>Auteur :</strong> <?php echo esc($media['author']); ?></p>
                    <p><strong>ISBN :</strong> <?php echo esc($media['isbn']); ?></p>
                    <p><strong>Pages :</strong> <?php echo esc($media['pages']); ?></p>
                    <p><strong>Année :</strong> <?php echo esc($media['year_published']); ?></p>
                    <p><strong>Résumé :</strong><br><?php echo nl2br(html_entity_decode($media['summary'] ?? '')); ?></p>
                <?php endif; ?>

                <?php if (!empty($media['producer'])): ?>
                    <p><strong>Réalisateur :</strong> <?php echo esc($media['producer']); ?></p>
                    <p><strong>Durée :</strong> <?php echo esc($media['length']); ?> min</p>
                    <p><strong>Année :</strong> <?php echo esc($media['year']); ?></p>
                    <p><strong>Classification :</strong> <?php echo esc($media['classification']); ?></p>
                    <p><strong>Synopsis :</strong><br><?php echo nl2br(html_entity_decode($media['synopsis'] ?? '')); ?></p>
                <?php endif; ?>

                <?php if (!empty($media['editor'])): ?>
                    <p><strong>Editeur :</strong> <?php echo esc($media['editor']); ?></p>
                    <p><strong>Plateformes :</strong> <?php echo esc($media['platform']); ?></p>
                    <p><strong>Âge minimum :</strong> <?php echo esc($media['minimum_age']); ?></p>
                    <p><strong>Description :</strong><br><?php echo nl2br(html_entity_decode($media['description'] ?? '')); ?></p>
                <?php endif; ?>

                <div class="action-row" id="borrow-actions">
                    <a class="btn btn-primary" href="<?php echo $back_url; ?>">Retour</a>
                    <?php if (is_admin()): ?>
                        <a class="btn btn-secondary" href="<?php echo url('media/edit?id=' . ($media['id'] ?? '')); ?>">Modifier</a>
                    <?php endif; ?>

                    <?php $stock = isset($media['stock']) ? (int)$media['stock'] : 0; ?>
                    <?php if (!is_logged_in()): ?>
                        <a class="btn btn-secondary btn-borrow" href="<?php echo url('auth/login'); ?>">S'authentifier</a>
                    <?php else: ?>
                        <?php $borrow_disabled = $stock < 1; ?>
                        <?php if ($borrow_disabled): ?>
                            <button type="button" class="btn btn-primary" disabled>Indisponible</button>
                        <?php else: ?>
                            <a class="btn btn-primary btn-borrow" href="#confirm-borrow">Emprunter</a>
                        <?php endif; ?>
                    <?php endif; ?>

                    <?php if (is_admin()): ?>
                        <form method="post" action="<?php echo url('media/delete'); ?>" onsubmit="return <?php echo !empty($has_active_borrows ?? null) ? 'false' : "confirm('Confirmer la suppression de ce média ?')"; ?>;">
                            <input type="hidden" name="id" value="<?php echo (int)($media['id'] ?? 0); ?>">
                            <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                            <button type="submit" class="btn btn-danger" <?php echo !empty($has_active_borrows ?? null) ? 'disabled title=\"Impossible de supprimer: emprunt en cours\"' : ''; ?>>Supprimer</button>
                        </form>
                        <?php if (!empty($has_active_borrows ?? null)): ?>
                            <small class="text-muted">Suppression désactivée: <?php echo (int)($active_borrows_count ?? 1); ?> emprunt(s) en cours.</small>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>

                <!-- CSS-only modal for borrow confirmation -->
                <div id="confirm-borrow" class="modal-overlay" aria-hidden="true">
                    <div class="modal" role="dialog" aria-labelledby="confirm-borrow-title">
                        <header id="confirm-borrow-title">Confirmer l'emprunt</header>
                        <div class="modal-body">
                            <div class="ab-thumb">
                                <img src="<?php
                                            if (!empty($media['image']) && file_exists(IMG_UPLOAD_PATH . $media['image']))
                                                echo COVERS_URL . $media['image'];
                                            else
                                                switch ($media['type'] ?? '') {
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
                            <p>Voulez-vous emprunter « <?php echo esc($media['title'] ?? 'ce média'); ?> » ?</p>
                        </div>
                        <div class="modal-actions">
                            <a href="#borrow-actions" class="btn btn-secondary">Annuler</a>
                            <form method="post" action="<?php echo url('borrow/media'); ?>">
                                <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                                <input type="hidden" name="user_id" value="<?php echo (int)($_SESSION['user_id'] ?? 0); ?>">
                                <input type="hidden" name="media_id" value="<?php echo (int)($media['id'] ?? 0); ?>">
                                <input type="hidden" name="redirect_page" value="<?php echo esc('media/show?id=' . ($media['id'] ?? '')); ?>">
                                <button type="submit" class="btn btn-primary">Confirmer</button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>