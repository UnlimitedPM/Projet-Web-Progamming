<?php
// actions/logout.php
session_start();

// On vide le tableau de session
$_SESSION = array();

// On détruit physiquement la session
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}
session_destroy();

// Redirection vers la boutique
header("Location: ../index.php");
exit();