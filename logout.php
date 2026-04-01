<?php
/**
 * logout.php - Secure Logout
 * Satit School Management System
 * 
 * Security: Properly destroys session data and cookie
 */

require_once 'includes/auth.php';

// Delete the session cookie to force browser to forget it
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(), '',
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Destroy all session data
session_unset();
session_destroy();

// Redirect to login with a clean message
header('Location: login.php?msg=logged_out');
exit;
