<?php
session_start();

$code_entre = $_POST['code'];

if (!isset($_SESSION['reset_code']) || $code_entre != $_SESSION['reset_code']) {
    header("Location: envoyer_code.php?erreur=1");
    exit;
}

// Code correct → on marque la session comme vérifiée
$_SESSION['reset_verifie'] = true;

header("Location: nouveau_mot_de_passe.php");
?>
