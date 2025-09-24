<?php

define('SESSION_TIMEOUT', 7200); //in seconds

function reset_activity()
{
    $_SESSION['last_activity'] = time();
}

function check_session_activity()
{
    if (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT)
        return false;
    return true;
}

function reset_session($message = "Page protegée. Veuillez vous reconnecter.")
{
    session_unset();
    session_destroy();
    session_start();
    set_flash('error', $message);
    redirect('auth/login');
}
