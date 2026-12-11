<?php
// Initialize the session
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

// Unset all of the session variables
$_SESSION = array();

// If it's desired to kill the session, also delete the session cookie.
// This completely resets the session for the browser.
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Finally, destroy the session.
session_destroy();

// Redirect to the home page or login page with a logout message
// Using home.php as the primary landing page
header("Location: home.php?loggedout=true");
exit;
?>