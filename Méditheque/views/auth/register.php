<div class="auth-container register-page">
    <div class="auth-card">
        <div class="auth-header">
            <h1><?php e($title); ?></h1>
        </div>

        <form method="POST" class="auth-form">
            <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">

            <div class="form-group">
                <label for="first_name">Prenom</label>
                <input type="text" id="first_name" name="first_name" minlength=2 maxlength=50 required
                    value="<?php echo escape(post('first_name', '')); ?>"
                    placeholder="">
            </div>

            <div class="form-group">
                <label for="last_name">Nom</label>
                <input type="text" id="last_name" name="last_name" minlength="2" maxlength="50" required
                    value="<?php echo escape(post('last_name', '')); ?>"
                    placeholder="">
            </div>

            <div class="form-group">
                <label for="email">Adresse email</label>
                <input type="email" id="email" name="email" maxlength="100" required
                    value="<?php echo escape(post('email', '')); ?>"
                    placeholder="">
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" minlength="8" required
                    placeholder="">
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirmer le mot de passe</label>
                <input type="password" id="confirm_password" name="confirm_password" minlength="8" required
                    placeholder="">
            </div>

            <button type="submit" class="btn btn-primary btn-full">
                <i class="fas fa-user-plus"></i>
                Créer un compte
            </button>
        </form>

        <div class="auth-footer">
            <p>Déjà un compte ?
                <a href="<?php echo url('auth/login'); ?>">Se connecter</a>
            </p>
        </div>
        <p class="auth-note">
            Prénom et nom 2 à 50 caractères ; adresse email unique ; mot de passe d'au moins 8 caractères avec au moins une lettre minuscule, une lettre majuscule et un chiffre.
        </p>
    </div>
</div>