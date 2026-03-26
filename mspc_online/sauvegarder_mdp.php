<?php
session_start();
include('config.php');

if (!isset($_SESSION['reset_verifie']) || $_SESSION['reset_verifie'] !== true) {
    header("Location: login.php");
    exit;
}

$mdp = $_POST['mdp'];
$mdp_confirm = $_POST['mdp_confirm'];

if ($mdp !== $mdp_confirm) {
    header("Location: nouveau_mot_de_passe.php?erreur=1");
    exit;
}

$email = $_SESSION['reset_email'];
$mdp_hash = password_hash($mdp, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("UPDATE utilisateurs SET mot_de_passe = ? WHERE email = ?");
$stmt->execute([$mdp_hash, $email]);

// Nettoyer la session
unset($_SESSION['reset_code']);
unset($_SESSION['reset_email']);
unset($_SESSION['reset_verifie']);

header("Location: login.php?mdp_change=1");
?>
