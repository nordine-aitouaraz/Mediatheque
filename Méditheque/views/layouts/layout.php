<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($title) ? esc($title) . ' - ' . APP_NAME : APP_NAME; ?></title>
    <link rel="stylesheet" href="<?php echo url('assets/css/style.css'); ?>">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>

<body>
    <header class="header">
        <div class="mobile-site-title">Médiathèque</div>
        <nav class="navbar">
            <div class="nav-brand">
                <a href="<?php echo url(); ?>"><?php echo esc('Médiathèque'); ?></a>
            </div>
            <!-- Mobile nav toggle (CSS-only) -->
            <input type="checkbox" id="nav-toggle" class="nav-toggle" aria-label="Ouvrir le menu">
            <label for="nav-toggle" class="nav-toggle-label" aria-hidden="true">
                <span></span><span></span><span></span>
            </label>
            <ul class="nav-menu">
                <li><a href="<?php echo url(); ?>" aria-label="Accueil"><i class="fas fa-house"></i> <span class="label">Accueil</span></a></li>
                <li><a href="<?php echo url('media/catalogue'); ?>" aria-label="Catalogue"><i class="fas fa-book-open"></i> <span class="label">Catalogue</span></a></li>
                <!-- 'À propos' et 'Contact' déplacés vers le footer -->
                <!-- recherche déplacée dans la page d'accueil -->
                <?php if (is_admin()): ?>
                    <li><a href="<?php echo url('admin/main'); ?>" aria-label="Administration"><i class="fas fa-gauge"></i> <span class="label">Admin</span></a></li>
                    <li><a href="<?php echo url('media/add_media'); ?>" aria-label="Ajouter un média"><i class="fas fa-plus-square"></i> <span class="label">Ajouter</span></a></li>
                <?php endif; ?>
                <?php if (is_logged_in()): ?>
                    <li><a href="<?php echo url('home/profile'); ?>" aria-label="Profil"><i class="fas fa-user"></i> <span class="label">Profil</span></a></li>
                    <li><a href="<?php echo url('auth/logout'); ?>" aria-label="Déconnexion"><i class="fas fa-right-from-bracket"></i> <span class="label">Déconnexion</span></a></li>
                <?php else: ?>
                    <li><a href="<?php echo url('auth/login'); ?>" aria-label="Connexion"><i class="fas fa-right-to-bracket"></i> <span class="label">Connexion</span></a></li>
                    <li><a href="<?php echo url('auth/register'); ?>" aria-label="Créer un compte"><i class="fas fa-user-plus"></i> <span class="label">Créer un compte</span></a></li>
                <?php endif; ?>
            </ul>
            <?php if (is_logged_in()): ?>
                <div class="nav-user">
                    <a href="<?php echo url('home/profile'); ?>"><?php echo 'Bienvenue, ' . esc($_SESSION['user_name']); ?> </a>
                </div>
            <?php endif; ?>
        </nav>
    </header>

    <main class="main-content">
        <?php flash_messages(); ?>
        <?php echo $content ?? ''; ?>
    </main>

    <?php if (empty($hide_footer)): ?>
        <footer class="footer">
            <div class="footer-content">
                <p>&copy; <?php echo date('Y'); ?> <?php echo APP_NAME; ?>. Tous droits réservés.</p>
                <p>
                    <a href="<?php echo url('home/about'); ?>">À propos</a>
                    <!-- <a href="<?php //echo url('home/contact'); 
                                    ?>">Contact</a> -->
                </p>
            </div>
        </footer>
    <?php endif; ?>

    <!-- JavaScript removed per project preference -->
</body>

</html>