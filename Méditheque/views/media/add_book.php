<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h1>Ajoutez un livre</h1>
        </div>

        <form method="POST" class="auth-form" id="add-book-form">
            <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
            <input type="hidden" name="type" value="livre">
            <input type="hidden" id="title" name="title" value="<?php e(post('title', '') ?? $data['title']); ?>">
            <input type="hidden" name="genre" value="<?php e(post('genre') ?? $data['genre'] ?? ''); ?>">
            <input type="hidden" id="upload-file" name="upload_file" value="<?php e($data['upload_file'] ?? ''); ?>">
            <input type="hidden" id="stock" name="stock" value="<?php e(post('stock', '') ?? $data['stock']) ?>">

            <div class="form-group">
                <label for="isbn">ISBN</label>
                <input type="text" id="isbn" name="isbn" required
                    value="<?php e($data['isbn'] ?? ''); ?>"
                    placeholder="ISBN du livre">
            </div>

            <div class="form-group">
                <label for="author">Auteur</label>
                <input type="text" id="author" name="author" required
                    value="<?php e($data['author'] ?? ''); ?>"
                    placeholder="Nom de l'auteur">
            </div>

            <div class="form-group">
                <label for="summary">Resumé</label>
                <input type="text" id="summary" name="summary"
                    value="<?php e($data['summary'] ?? ''); ?>"
                    placeholder="Resumé du livre">
            </div>

            <div class="form-group">
                <label for="pages">Nombre de pages</label>
                <input type="text" id="pages" name="pages" required
                    value="<?php e($data['pages'] ?? ''); ?>"
                    placeholder="Nombre de pages">
            </div>

            <div class="form-group">
                <label for="year">Année de publication</label>
                <input type="text" id="year" name="year" required
                    value="<?php e($data['year_published'] ?? ''); ?>"
                    placeholder="Année de publication">
            </div>

            <button type="submit" class="btn btn-primary btn-full">
                <i class="fas fa-user-plus"></i>
                Ajouter
            </button>
        </form>

    </div>
</div>