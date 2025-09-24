<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h1>Ajoutez un film</h1>
        </div>

        <form method="POST" class="auth-form" id="add-book-form">
            <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
            <input type="hidden" name="type" value="film">
            <input type="hidden" id="title" name="title" value="<?php e(post('title', '') ?? $data['title']); ?>">
            <input type="hidden" id="upload-file" name="upload_file" value="<?php e($data['upload_file'] ?? post('upload_file') ?? ''); ?>">
            <input type="hidden" name="genre" value="<?php e(post('genre') ?? $data['genre'] ?? ''); ?>">
            <input type="hidden" id="stock" name="stock" value="<?php e(post('stock', '') ?? $data['stock']); ?>">

            <div class="form-group">
                <label for="producer">Réalisateur</label>
                <input type="text" id="producer" name="producer" required
                    value="<?php e($data['producer'] ?? ''); ?>"
                    placeholder="Realisateur du film">
            </div>

            <div class="form-group">
                <label for="length">Durée du film</label>
                <input type="text" id="length" name="length" required
                    value="<?php e($data['length'] ?? ''); ?>"
                    placeholder="Durée du film en minutes">
            </div>

            <div class="form-group">
                <label for="year">Année</label>
                <input type="text" id="year" name="year" required
                    value="<?php e($data['year'] ?? ''); ?>"
                    placeholder="Année">
            </div>

            <div class="form-group">
                <label for="classification">Classification</label>
                <select id="classification" name="classification" required>
                    <option value="-12">12+</option>
                    <option value="-16">16+</option>
                    <option value="-18">18+</option>
                    <option value="Everyone">Toutes les audiences</option>
                </select>
            </div>

            <div class="form-group">
                <label for="synopsis">Synopsis</label>
                <input type="text" id="synopsis" name="synopsis"
                    value="<?php e($data['synopsis'] ?? ''); ?>"
                    placeholder="Synopsis du film">
            </div>

            <button type="submit" class="btn btn-primary btn-full">
                <i class="fas fa-user-plus"></i>
                Ajouter
            </button>
        </form>

    </div>
</div>