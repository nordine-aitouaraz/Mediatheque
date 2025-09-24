<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h1>Modifier un livre</h1>
        </div>

        <form method="POST" class="auth-form" id="edit-book-form" enctype="multipart/form-data">
            <form method="POST" class="auth-form" id="edit-book-form" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                <input type="hidden" name="type" value="livre">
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
                                <div class="delete-confirmation">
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
                    <label for="isbn">ISBN</label>
                    <input type="text" id="isbn" name="isbn" required
                        value="<?php e($data['isbn'] ?? $media['isbn'] ?? ''); ?>"
                        placeholder="ISBN du livre">
                </div>

                <div class="form-group">
                    <label for="author">Auteur</label>
                    <input type="text" id="author" name="author" required
                        value="<?php e($data['author'] ?? $media['author'] ?? ''); ?>"
                        placeholder="Nom de l'auteur">
                </div>

                <div class="form-group">
                    <label for="summary">Resumé</label>
                    <input type="text" id="summary" name="summary"
                        value="<?php e($data['summary'] ?? $media['summary'] ?? ''); ?>"
                        placeholder="Resumé du livre">
                </div>

                <div class="form-group">
                    <label for="pages">Nombre de pages</label>
                    <input type="text" id="pages" name="pages" required
                        value="<?php e($data['pages'] ?? $media['pages'] ?? ''); ?>"
                        placeholder="Nombre de pages">
                </div>

                <div class="form-group">
                    <label for="year">Année de publication</label>
                    <input type="text" id="year" name="year" required
                        value="<?php e($data['year_published'] ?? $media['year_published'] ?? ''); ?>"
                        placeholder="Année de publication">
                </div>

                <button type="submit" class="btn btn-primary btn-full">
                    Enregistrer
                </button>
            </form>

    </div>
</div>