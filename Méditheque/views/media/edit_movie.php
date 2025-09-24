<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h1>Modifier un film</h1>
        </div>

        <form method="POST" class="auth-form" id="edit-movie-form" enctype="multipart/form-data">
            <form method="POST" class="auth-form" id="edit-movie-form" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                <input type="hidden" name="type" value="film">
                <input type="hidden" name="id" value="<?php e($data['id'] ?? $media['id']); ?>">

                <div class="form-group">
                    <label for="title">Titre</label>
                    <input type="text" id="title" name="title" required
                        value="<?php e($media['title'] ?? ''); ?>"
                        placeholder="Titre du media">
                </div>

                <div class="form-group">
                    <label for="file-to-upload">New Cover image</label>
                    <input type="file" name="file_to_upload" id="file-to-upload">

                    <?php if (!empty($media['image']) && file_exists(IMG_UPLOAD_PATH . $media['image'])): ?>
                        <div class="current-cover">
                            <p><strong>Cover actuelle :</strong></p>
                            <img src="<?php echo BASE_URL; ?>/uploads/covers/<?php e($media['image']); ?>"
                                alt="Cover actuelle" class="current-cover-img">
                            <br>

                            <?php if (isset($data['show_delete_confirmation']) && $data['show_delete_confirmation']): ?>
                                <div class="delete-confirmation" id="del-conf">
                                    <p>
                                        ⚠️ Êtes-vous sûr de vouloir supprimer cette cover ?
                                    </p>
                                    <div>
                                        <button type="submit" name="action" value="delete_cover_confirmed"
                                            class="btn btn-danger btn-sm">
                                            Oui, supprimer
                                        </button>
                                        <button type="submit" name="action" value="cancel_delete_cover"
                                            class="btn btn-secondary btn-sm">
                                            Annuler
                                        </button>
                                    </div>
                                </div>
                            <?php else: ?>
                                <button type="submit" name="action" value="confirm_delete_cover"
                                    class="btn btn-danger btn-sm">
                                    Supprimer la cover
                                </button>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <?php $genre = post('genre', '') ?? ($data['genre'] ?? $media['genre'] ?? '');
                $genres = ['Science Fiction', 'Fantasy', 'Horror', 'Mystery', 'Thriller', 'Romance', 'Action', 'Historical', 'Comedy', 'Adventure', 'Dystopian', 'Supernatural', 'Crime / Detective']; ?>
                <div class="form-group">
                    <label for="genre">Genre</label>
                    <select id="genre" name="genre">
                        <?php foreach ($genres as $g): ?>
                            <option value="<?php e($g); ?>" <?php echo ($genre === $g) ? 'selected' : ''; ?>><?php e($g); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="stock">Stock</label>
                    <input type="text" id="stock" name="stock" value="<?php e($data['stock'] ?? $media['stock'] ?? 0); ?>">
                </div>

                <div class="form-group">
                    <label for="producer">Réalisateur</label>
                    <input type="text" id="producer" name="producer" required
                        value="<?php e($data['producer'] ?? $media['producer'] ?? ''); ?>"
                        placeholder="Realisateur du film">
                </div>

                <div class="form-group">
                    <label for="length">Durée du film</label>
                    <input type="text" id="length" name="length" required
                        value="<?php e($data['length'] ?? $media['length'] ?? ''); ?>"
                        placeholder="Durée du film en minutes">
                </div>

                <div class="form-group">
                    <label for="year">Année</label>
                    <input type="text" id="year" name="year" required
                        value="<?php e($data['year'] ?? $media['year'] ?? ''); ?>"
                        placeholder="Année">
                </div>

                <div class="form-group">
                    <label for="classification">Classification</label>
                    <select id="classification" name="classification" required>
                        <option value="-12" <?php echo (($data['classification'] ?? $media['classification'] ?? '') === '-12') ? 'selected' : ''; ?>>12+</option>
                        <option value="-16" <?php echo (($data['classification'] ?? $media['classification'] ?? '') === '-16') ? 'selected' : ''; ?>>16+</option>
                        <option value="-18" <?php echo (($data['classification'] ?? $media['classification'] ?? '') === '-18') ? 'selected' : ''; ?>>18+</option>
                        <option value="Everyone" <?php echo (($data['classification'] ?? $media['classification'] ?? '') === 'Everyone') ? 'selected' : ''; ?>>Toutes les audiences</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="synopsis">Synopsis</label>
                    <input type="text" id="synopsis" name="synopsis"
                        value="<?php e($data['synopsis'] ?? $media['synopsis'] ?? ''); ?>"
                        placeholder="Synopsis du film">
                </div>

                <button type="submit" class="btn btn-primary btn-full">
                    Enregistrer
                </button>
            </form>

    </div>
</div>