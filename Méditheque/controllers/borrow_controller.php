<?php

/**
 * When calling this method, make sure you have media_id and user_id in post 
 * and a redirect_page if you want to go back on same page
 */
function borrow_media()
{

    if (is_post()) {
        $csrf = post('csrf_token');
        if (!verify_csrf_token($csrf)) {
            set_flash('error', 'Token CSRF invalide.');
            redirect('auth/register');
        }
        if (post('redirect_page'))
            $redirect = post('redirect_page');
        else
            $redirect = 'home';

        if (post('media_id') and post('user_id')) {

            $user_id = post('user_id');
            $media_id = post('media_id');

            // Vérifier si le média est disponible en stock
            $stock = get_media_stock($media_id);
            if ($stock < 1) {
                set_flash('error', "Media indisponible!");
                redirect($redirect);
            }

            // Vérifier si l'utilisateur a des emprunts en retard
            if (user_has_late_borrows($user_id)) {
                $late_count = count_user_late_borrows($user_id);
                $message = "Emprunt impossible! Vous avez $late_count emprunt(s) en retard. ";
                $message .= "Veuillez d'abord retourner vos médias en retard avant d'effectuer un nouvel emprunt.";
                set_flash('error', $message);
                redirect($redirect);
            }

            // Vérifier le nombre maximum d'emprunts en cours
            $borrow_count = count_active_borrows($user_id);

            if ($borrow_count >= 3) {
                set_flash('error', "Vous avez déjà atteint la limite de 3 emprunts simultanés.");
                redirect($redirect);
            }

            set_media_stock(post('media_id'), $stock - 1);

            borrow_item(post('media_id'), post('user_id'));

            date_default_timezone_set('CET');
            $return_date = date('d-m-Y', strtotime('+ 14 day'));
            set_flash('success', "Emprunt enregistré avec succès. Date de retour prévue : " . $return_date);
            redirect($redirect);
        }
    }

    redirect('home');
}


function borrow_return()
{
    if (is_post()) {
        $csrf = post('csrf_token');
        if (!verify_csrf_token($csrf)) {
            set_flash('error', 'Token CSRF invalide.');
            redirect('auth/register');
        }

        if (post('redirect_page'))
            $redirect = post('redirect_page');
        else
            $redirect = 'home';

        if (post('borrow_id')) {
            $borrow_id = post('borrow_id');

            if (post('media_id'))
                $media_id = post('media_id');
            else
                $media_id = get_borrow_media_id($borrow_id);

            $stock = get_media_stock($media_id);
            if (post('undo')) {
                set_media_stock($media_id, $stock - 1);
                set_flash('success', 'Operation reussie.');
                borrow_set_status($borrow_id, 'borrowed');
            } else {
                set_media_stock($media_id, $stock + 1);
                set_flash('success', 'Media restitué avec succes!');
                borrow_set_status($borrow_id);
            }
        }
        redirect($redirect);
    }

    redirect('home');
}


function borrow_undo_return()
{
    if (is_post()) {
        if (post('redirect_page'))
            $redirect = post('redirect_page');
        else
            $redirect = 'home';

        if (post('borrow_id')) {
            borrow_set_status(post('borrow_id'), 'borrowed');

            if (post('media_id'))
                $media_id = post('media_id');
            else
                $media_id = get_borrow_media_id(post('borrow_id'));

            $stock = get_media_stock($media_id);
            set_media_stock($media_id, $stock - 1);
            set_flash('success', 'Retour du media annulé.');
        }
        redirect($redirect);
    }

    redirect('home');
}
