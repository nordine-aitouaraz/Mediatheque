<?php
// Affiche les résultats du catalogue

$results = $results ?? ($data ?? []);

// S'assurer que $results est itérable
if (!is_iterable($results)) {
	$results = [];
}

?>

<div class="container">


	<?php if (isset($data['user_has_late_borrows']) && $data['user_has_late_borrows']): ?>
		<div class="alert alert-warning">
			<h4 class="alert-retard">
				<i class="fas fa-exclamation-triangle"></i> Emprunts en retard
			</h4>
			<p>
				Vous avez <?= $data['late_borrows_count'] ?> emprunt(s) en retard.
				Vous ne pouvez pas effectuer de nouveaux emprunts tant que ces médias ne sont pas retournés.
				<a href="<?= url('home/profile') ?>" class="alert-retard-link">
					Voir mes emprunts en retard →
				</a>
			</p>
		</div>
	<?php endif; ?>

	<!-- Barre de recherche minimale : titre + genre + type -->
	<form method="get" action="<?php echo url('media/catalogue'); ?>" class="catalogue-filters">
		<div class="filters-row filters-top">
			<input class="search-input" type="text" name="q" id="search-input-catalogue" list="search-suggestions-catalogue" placeholder="Rechercher des livres, films, jeux-vidéo..." value="<?php echo esc($q ?? ($data['q'] ?? '')); ?>" autocomplete="off" />
			<datalist id="search-suggestions-catalogue">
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
		</div>
		<div class="filters-row filters-bottom">
			<?php $genres = ['Science Fiction', 'Fantasy', 'Horror', 'Mystery', 'Thriller', 'Romance', 'Action', 'Historical', 'Comedy', 'Adventure', 'Dystopian', 'Supernatural', 'Crime / Detective']; ?>
			<select name="genre">
				<option value="">Tous les genres</option>
				<?php foreach ($genres as $g): ?>
					<option value="<?php echo esc($g); ?>" <?php echo (isset($data['genre']) && $data['genre'] === $g) ? 'selected' : ''; ?>><?php echo esc($g); ?></option>
				<?php endforeach; ?>
			</select>
			<select name="type">
				<option value="">Tous</option>
				<option value="livre" <?php echo (isset($data['type']) && $data['type'] === 'livre') ? 'selected' : ''; ?>>Livres</option>
				<option value="film" <?php echo (isset($data['type']) && $data['type'] === 'film') ? 'selected' : ''; ?>>Films</option>
				<option value="jeu" <?php echo (isset($data['type']) && $data['type'] === 'jeu') ? 'selected' : ''; ?>>Jeux</option>
			</select>
			<label class="checkbox" style="display:flex; align-items:center; gap:0.4rem;">
				<input type="checkbox" name="available" value="1" <?php echo (!empty($available) || (!empty($data['available']))) ? 'checked' : ''; ?> />
				<span>Disponibles uniquement</span>
			</label>
			<a class="btn btn-secondary" href="<?php echo url('media/catalogue'); ?>">Effacer les filtres</a>
			<button type="submit" class="btn btn-primary" aria-label="Rechercher">Rechercher</button>
		</div>
	</form>

	<?php if (empty($results)): ?>
		<p>Aucun média trouvé.</p>
	<?php else: ?>
		<div class="content-grid catalogue-grid">
			<?php foreach ($results as $item): ?>
				<?php $media_id = $item['id'] ?? ($item['media_id'] ?? ''); ?>
				<div class="content-card" id="media-card-<?php echo (int)$media_id; ?>">
					<a class="media-card" href="<?php echo url('media/show?id=' . $media_id); ?>">
						<img src="<?php
									if (!empty($item['image']) && file_exists(IMG_UPLOAD_PATH . $item['image']))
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

						<h3><?php echo html_entity_decode($item['title'] ?? $item->title ?? 'Titre inconnu'); ?></h3>
						<?php $in_stock = (int)($item['stock'] ?? ($item->stock ?? 0)) > 0; ?>
						<p class="availability">
							<span class="status-dot <?php echo $in_stock ? 'available' : 'unavailable'; ?>"></span>
							<?php echo $in_stock ? 'Disponible' : 'Indisponible'; ?>
						</p>
						<?php if (!empty($item['author'] ?? $item->author ?? null)): ?>
							<p>Auteur: <?php echo esc($item['author'] ?? $item->author); ?></p>
						<?php endif; ?>
						<?php if (!empty($item['producer'] ?? $item->producer ?? null)): ?>
							<p>Réalisateur: <?php echo esc($item['producer'] ?? $item->producer); ?></p>
						<?php endif; ?>
						<?php if (!empty($item['editor'] ?? $item->editor ?? null)): ?>
							<p>Edité par: <?php echo esc($item['editor'] ?? $item->editor); ?></p>
						<?php endif; ?>
						<p class="meta small">
							<?php if (!is_logged_in()): ?>
								<form action="/auth/login">
									<input type="submit" value="S'authentifier" class="btn btn-full btn-borrow">
								</form>
							<?php else: ?>
								<?php if (($item['stock'] ?? 0) < 1): ?>
									<input type="submit" value="Indisponible" class="btn btn-full" disabled>
								<?php elseif (!empty($data['user_has_late_borrows'])): ?>
									<input type="submit" value="Emprunts en retard" class="btn btn-full button-disabled" disabled>
								<?php else: ?>
									<!-- Trigger CSS-only modal via anchor fragment -->
									<form method="get" action="#confirm-borrow-<?php echo (int)$media_id; ?>">
										<input type="submit" value="Emprunter" class="btn btn-full btn-borrow">
									</form>
								<?php endif; ?>
							<?php endif; ?>
						</p>

					</a>
				</div>

				<!-- CSS-only modal for borrow confirmation per item -->
				<div id="confirm-borrow-<?php echo (int)$media_id; ?>" class="modal-overlay" aria-hidden="true">
					<div class="modal" role="dialog" aria-labelledby="confirm-borrow-title-<?php echo (int)$media_id; ?>">
						<header id="confirm-borrow-title-<?php echo (int)$media_id; ?>">Confirmer l'emprunt</header>
						<div class="modal-body">
							<div class="ab-thumb" style="margin-bottom: 0.5rem;">
								<img src="<?php
											if (!empty($item['image']) && file_exists(IMG_UPLOAD_PATH . $item['image']))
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
							<p>Voulez-vous emprunter « <?php echo esc($item['title'] ?? 'ce média'); ?> » ?</p>
						</div>
						<div class="modal-actions">
							<a href="#media-card-<?php echo (int)$media_id; ?>" class="btn btn-secondary">Annuler</a>
							<form method="post" action="<?php echo url('borrow/media'); ?>">
								<input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
								<input type="hidden" name="user_id" value="<?php echo (int)($_SESSION['user_id'] ?? 0); ?>">
								<input type="hidden" name="media_id" value="<?php echo (int)$media_id; ?>">
								<input type="hidden" name="redirect_page" value="<?php echo esc($_SERVER['REQUEST_URI'] ?? url('media/catalogue')); ?>">
								<button type="submit" class="btn btn-primary">Confirmer</button>
							</form>
						</div>
					</div>
				</div>
			<?php endforeach; ?>
		</div>

		<!-- Pagination simple -->
		<?php
		$total = $data['total'] ?? 0;
		$per_page = $data['per_page'] ?? 20;
		$page = $data['page'] ?? 1;
		$last = (int)ceil($total / $per_page);
		?>
		<?php ?>
		<?php if ($last > 1): ?>
			<div class="pagination">
				<?php for ($p = 1; $p <= $last; $p++): ?>
					<?php $qs = $_GET;
					$qs['page'] = $p;
					$link = url('media/catalogue') . '?' . http_build_query($qs); ?>
					<a class="btn <?php echo $p == $page ? 'btn-primary' : 'btn-secondary'; ?>" href="<?php echo $link; ?>"><?php echo $p; ?></a>
				<?php endfor; ?>
			</div>
		<?php endif; ?>
	<?php endif; ?>

</div>