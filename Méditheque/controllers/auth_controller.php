<?php
// Contrôleur d'authentification

/**
 * Page de connexion
 */
function auth_login()
{

    // Rediriger si déjà connecté
    if (is_logged_in()) {
        redirect('home');
    }

    $data = [
        'title' => 'Connexion'
    ];

    if (is_post()) {
        $csrf = post('csrf_token');
        if (!verify_csrf_token($csrf)) {
            set_flash('error', 'Token CSRF invalide.');
            redirect('auth/login');
        }
        $email = clean_input(post('email'));
        $password = post('password');

        if (empty($email) || empty($password)) {
            set_flash('error', 'Email et mot de passe obligatoires.');
        } else {
            // Rechercher l'utilisateur
            $user = get_user_by_email($email);


            if ($user && verify_password($password, $user['password'])) {
                // Connexion réussie
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['last_activity'] = time();
                $user['admin'] === 1 ? $_SESSION['user_role'] = 'admin' : $_SESSION['user_role'] = 'user';

                // Mettre à jour les statistiques de connexion
                update_user_login_stats($user['id']);

                set_flash('success', 'Connexion réussie !');
                redirect('home');
            } else {
                set_flash('error', 'Email ou mot de passe incorrect.');
            }
        }
    }

    load_view_with_layout('auth/login', $data);
}

/**
 * Page d'inscription
 */
function auth_register()
{
    // Rediriger si déjà connecté
    if (is_logged_in()) {
        redirect('home');
    }

    $data = [
        'title' => 'Créer un compte'
    ];

    if (is_post()) {
        $csrf = post('csrf_token');
        if (!verify_csrf_token($csrf)) {
            set_flash('error', 'Token CSRF invalide.');
            redirect('auth/register');
        }
        $first_name = clean_input(post('first_name'));
        $last_name = clean_input(post('last_name'));
        $email = clean_input(post('email'));
        $password = post('password');
        $confirm_password = post('confirm_password');


        $ok = user_info_validation($first_name, $last_name, $email, $password, $confirm_password);
        if ($ok) {
            // Créer l'utilisateur
            $user_id = create_user(ucfirst($first_name), ucfirst($last_name), $email, $password);

            if ($user_id) {
                set_flash('success', 'Inscription réussie ! Vous pouvez maintenant vous connecter.');
                redirect('auth/login');
            } else {
                set_flash('error', 'Erreur lors de l\'inscription.');
            }
        }
    }

    load_view_with_layout('auth/register', $data);
}

/**
 * Déconnexion
 */
function auth_logout()
{
    // Mettre à jour le temps passé avant la déconnexion
    if (is_logged_in()) {
        $user_id = $_SESSION['user_id'];
        $session_time = calculate_current_session_time($user_id);
        update_user_session_time($user_id, $session_time);
    }

    logout();
}
