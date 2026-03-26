<?php
session_start();
include('config.php');

$email = $_POST['email'];
$mot_de_passe = $_POST['mot_de_passe'];

$stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($mot_de_passe, $user['mot_de_passe'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_nom'] = $user['nom'];
    $_SESSION['user_type'] = $user['role'];

    if ($user['role'] == 'professeur') {
        header("Location: prof.php");
    } else {
        header("Location: eleve.php");
    }
} else {
    header("Location: login.php?erreur=1");
}
?>
