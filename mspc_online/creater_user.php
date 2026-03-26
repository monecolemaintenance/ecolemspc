<?php
include('config.php');

$prenom = $_POST['prenom'];
$nom = $_POST['nom'];
$email = $_POST['email'];
$mdp = password_hash($_POST['mot_de_passe'], PASSWORD_DEFAULT);
$role = $_POST['role'];
$classe = ($role === 'eleve') ? $_POST['classe'] : null;

$stmt = $pdo->prepare("INSERT INTO utilisateurs (prenom, nom, email, mot_de_passe, role, classe) VALUES (?, ?, ?, ?, ?, ?)");

if ($stmt->execute([$prenom, $nom, $email, $mdp, $role, $classe])) {
    echo "Inscription réussie ! <a href='login.php'>Se connecter</a>";
} else {
    echo "Erreur lors de l'inscription.";
}
?>
