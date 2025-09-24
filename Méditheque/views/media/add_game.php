<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h1>Ajoutez un jeu</h1>
        </div>

        <form method="POST" class="auth-form" id="add-book-form">
            <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
            <input type="hidden" name="type" value="jeu">
            <input type="hidden" id="title" name="title" value="<?php e(post('title', '') ?? $data['title'] ?? ''); ?>">
            <input type="hidden" id="upload-file" name="upload_file" value="<?php e($data['upload_file'] ?? ''); ?>">
            <input type="hidden" name="genre" value="<?php e(post('genre') ?? $data['genre'] ?? ''); ?>">
            <input type="hidden" id="stock" name="stock" value="<?php e(post('stock', '') ?? $data['stock'] ?? ''); ?>">

            <div class="form-group">
                <label for="editor">Editeur</label>
                <input type="text" id="editor" name="editor" required
                    value="<?php e($data['editor'] ?? ''); ?>"
                    placeholder="Editeur du jeu">
            </div>

            <div class="form-group">
                <label for="platform-pc">PC</label>
                <input type="checkbox" id="platform-pc" name="platform-pc" value="True">
                <label for="platform-ps">PlayStation</label>
                <input type="checkbox" id="platform-ps" name="platform-ps" value="True">
                <label for="platform-xbox">Xbox</label>
                <input type="checkbox" id="platform-xbox" name="platform-xbox" value="True">
                <label for="platform-nintendo">Nintendo</label>
                <input type="checkbox" id="platform-nintendo" name="platform-nintendo" value="True">
                <label for="platform-mobile">Mobile</label>
                <input type="checkbox" id="platform-mobile" name="platform-mobile" value="True">
            </div>

            <div class="form-group">
                <label for="min-age">Age requis</label>
                <select id="min-age" name="minimum_age" required>
                    <option value="3">3+</option>
                    <option value="7">7+</option>
                    <option value="12">12+</option>
                    <option value="16">16+</option>
                    <option value="18">18+</option>
                </select>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <input type="text" id="description" name="description" required
                    value="<?php e($data['description'] ?? ''); ?>"
                    placeholder="Description du jeu">
            </div>

            <button type="submit" class="btn btn-primary btn-full">
                <i class="fas fa-user-plus"></i>
                Ajouter
            </button>
        </form>

    </div>
</div>