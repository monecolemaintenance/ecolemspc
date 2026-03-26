<?php
ini_set('session.gc_maxlifetime', 14400);
ini_set('session.cookie_lifetime', 14400);
session_set_cookie_params(14400);
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Renouveler la session à chaque page visitée
$_SESSION['last_activity'] = time();
?>
