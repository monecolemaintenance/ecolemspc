<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - École de Maintenance</title>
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
    <h2>Connexion - École MSPC</h2>
    <?php if (isset($_GET['erreur'])) echo "<p class='erreur'>Identifiants incorrects.</p>"; ?>
    <?php if (isset($_GET['mdp_change'])) echo "<p style='color:green;'>✅ Mot de passe modifié avec succès !</p>"; ?>
    <form action="login_process.php" method="POST">
        <label>Email :</label>
        <input type="email" name="email" required>
        <label>Mot de passe :</label>
        <input type="password" name="mot_de_passe" required>
        <button type="submit">Connexion</button>
    </form>
    <a href="mot_de_passe_oublie.php" style="color: #888; font-size: 14px;">Mot de passe oublié ?</a>
    <a href="inscription.php">Pas encore de compte ? S'inscrire</a>
</body>
</html>
