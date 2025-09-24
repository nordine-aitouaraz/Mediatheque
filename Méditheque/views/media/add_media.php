<div class="auth-container">
    <div class="auth-card">
        <div class="auth-header">
            <h1>Ajoutez un media</h1>
        </div>

        <form method="POST" class="auth-form" id="add-book-form" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
            <input type="hidden" name="type" value="livre">

            <div class="form-group">
                <label for="title">Titre</label>
                <input type="text" id="title" name="title" required
                    value="<?php echo escape(post('title', '')); ?>"
                    placeholder="Titre du media">
            </div>

            <div class="form-group">
                <label for="type">Type</label>
                <select id="type" name="type">
                    <option value="livre">Livre</option>
                    <option value="film">Film</option>
                    <option value="jeu">Jeu</option>
                </select>
            </div>

            <div class="form-group">
                <label for="genre">Genre</label>
                <?php $genre = post('genre', '') ?? ($data['genre'] ?? '');
                $genres = [
                    'Science Fiction',
                    'Fantasy',
                    'Horror',
                    'Mystery',
                    'Thriller',
                    'Romance',
                    'Action',
                    'Historical',
                    'Comedy',
                    'Adventure',
                    'Dystopian',
                    'Supernatural',
                    'Crime / Detective'
                ]; ?>
                <select id="genre" name="genre">
                    <?php foreach ($genres as $g): ?>
                        <option value="<?php e($g); ?>" <?php echo ($genre === $g) ? 'selected' : ''; ?>><?php e($g); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="stock">Stock</label>
                <input type="text" id="stock" name="stock" required
                    placeholder="Stock initial">
            </div>

            <div class="form-group">
                <label for="file-to-upload">Cover image</label>
                <input type="file" name="file_to_upload" id="file-to-upload">
            </div>

            <button type="submit" class="btn btn-primary btn-full">
                <i class="fas fa-user-plus"></i>
                Ajouter
            </button>
        </form>

    </div>
</div>