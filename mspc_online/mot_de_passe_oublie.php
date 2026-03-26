<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mot de passe oublié</title>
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
    <h2>Mot de passe oublié</h2>
    <?php if (isset($_GET['erreur'])) echo "<p class='erreur'>Aucun compte trouvé avec cet email.</p>"; ?>
    <form action="envoyer_code.php" method="POST">
        <label>Ton adresse email :</label>
        <input type="email" name="email" required>
        <button type="submit">Envoyer le code</button>
    </form>
    <a href="login.php">← Retour à la connexion</a>
</body>
</html>
