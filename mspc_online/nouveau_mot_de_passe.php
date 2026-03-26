<?php
session_start();

// Vérifier que la personne a bien validé le code
if (!isset($_SESSION['reset_verifie']) || $_SESSION['reset_verifie'] !== true) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouveau mot de passe</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 400px; margin: 80px auto; }
        input { display: block; width: 100%; padding: 8px; margin: 8px 0; box-sizing: border-box; }
        button { padding: 10px 20px; background: #0066cc; color: white; border: none; cursor: pointer; width: 100%; }
        button:hover { background: #0055aa; }
        .erreur { color: red; }
        a { display: block; margin-top: 15px; text-align: center; }
    </style>
</head>
<body>
    <h2>Nouveau mot de passe</h2>
    <?php if (isset($_GET['erreur'])) echo "<p class='erreur'>Les mots de passe ne correspondent pas.</p>"; ?>
    <form action="sauvegarder_mdp.php" method="POST">
        <label>Nouveau mot de passe :</label>
        <input type="password" name="mdp" required>
        <label>Confirmer le mot de passe :</label>
        <input type="password" name="mdp_confirm" required>
        <button type="submit">Enregistrer</button>
    </form>
</body>
</html>
