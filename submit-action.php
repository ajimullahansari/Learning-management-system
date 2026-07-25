<?php
// Session Initialize
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// All Session Variables Unset
$_SESSION = array();

// Session Cookie Delete (if exists)
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Session Destroy
session_destroy();

// Redirect to Login Page
header("Location: login.php");
exit();
?>