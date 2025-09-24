<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h1>Modifier un jeu</h1>
        </div>

        <form method="POST" class="auth-form" id="edit-game-form" enctype="multipart/form-data">
            <form method="POST" class="auth-form" id="edit-game-form" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                <input type="hidden" name="type" value="jeu">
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
                    <label for="editor">Editeur</label>
                    <input type="text" id="editor" name="editor" required
                        value="<?php e($data['editor'] ?? $media['editor'] ?? ''); ?>"
                        placeholder="Editeur du jeu">
                </div>

                <div class="form-group">
                    <label>Plateformes</label>
                    <div>
                        <label for="platform-pc">PC</label>
                        <input type="checkbox" id="platform-pc" name="platform-pc" value="True" <?php echo (strpos($media['platform'] ?? '', 'PC') !== false) ? 'checked' : ''; ?>>
                        <label for="platform-ps">PlayStation</label>
                        <input type="checkbox" id="platform-ps" name="platform-ps" value="True" <?php echo (strpos($media['platform'] ?? '', 'PlayStation') !== false) ? 'checked' : ''; ?>>
                        <label for="platform-xbox">Xbox</label>
                        <input type="checkbox" id="platform-xbox" name="platform-xbox" value="True" <?php echo (strpos($media['platform'] ?? '', 'Xbox') !== false) ? 'checked' : ''; ?>>
                        <label for="platform-nintendo">Nintendo</label>
                        <input type="checkbox" id="platform-nintendo" name="platform-nintendo" value="True" <?php echo (strpos($media['platform'] ?? '', 'Nintendo') !== false) ? 'checked' : ''; ?>>
                        <label for="platform-mobile">Mobile</label>
                        <input type="checkbox" id="platform-mobile" name="platform-mobile" value="True" <?php echo (strpos($media['platform'] ?? '', 'Mobile') !== false) ? 'checked' : ''; ?>>
                    </div>
                </div>

                <div class="form-group">
                    <label for="min-age">Age requis</label>
                    <select id="min-age" name="minimum_age" required>
                        <option value="3" <?php echo (($data['minimum_age'] ?? $media['minimum_age'] ?? '') === '3') ? 'selected' : ''; ?>>3+</option>
                        <option value="7" <?php echo (($data['minimum_age'] ?? $media['minimum_age'] ?? '') === '7') ? 'selected' : ''; ?>>7+</option>
                        <option value="12" <?php echo (($data['minimum_age'] ?? $media['minimum_age'] ?? '') === '12') ? 'selected' : ''; ?>>12+</option>
                        <option value="16" <?php echo (($data['minimum_age'] ?? $media['minimum_age'] ?? '') === '16') ? 'selected' : ''; ?>>16+</option>
                        <option value="18" <?php echo (($data['minimum_age'] ?? $media['minimum_age'] ?? '') === '18') ? 'selected' : ''; ?>>18+</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <input type="text" id="description" name="description" required
                        value="<?php echo html_entity_decode($data['description'] ?? $media['description'] ?? ''); ?>"
                        placeholder="Description du jeu">
                </div>

                <button type="submit" class="btn btn-primary btn-full">
                    Enregistrer
                </button>
            </form>

    </div>
</div>