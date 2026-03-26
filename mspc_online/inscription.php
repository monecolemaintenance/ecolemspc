<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription - École de Maintenance</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 400px; margin: 80px auto; }
        input { display: block; width: 100%; padding: 8px; margin: 8px 0; box-sizing: border-box; }
        button { padding: 10px 20px; background: #0066cc; color: white; border: none; cursor: pointer; width: 100%; }
        button:hover { background: #0055aa; }
        .role { margin: 10px 0; }
        a { display: block; margin-top: 15px; text-align: center; }
        #erreur_classe {
            display: none;
            background-color: #e74c3c;
            color: white;
            padding: 12px 40px 12px 15px;
            border-radius: 8px;
            margin: 10px 0;
            position: relative;
            font-size: 14px;
        }
        #erreur_classe .fermer {
            position: absolute;
            top: 8px;
            right: 12px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            color: white;
        }
    </style>
</head>
<body>
    <h2>Inscription - École MSPC</h2>
    <?php if (isset($_GET['erreur'])) echo "<p style='color:red;'>Email déjà utilisé.</p>"; ?>

    <div id="erreur_classe">
        ⚠️ Veuillez sélectionner votre classe.
        <span class="fermer" onclick="document.getElementById('erreur_classe').style.display='none'">✕</span>
    </div>

    <form action="creater_user.php" method="POST">
        <label>Prénom :</label>
        <input type="text" name="prenom" required>
        <label>Nom :</label>
        <input type="text" name="nom" required>
        <label>Email :</label>
        <input type="email" name="email" required>
        <label>Mot de passe :</label>
        <input type="password" name="mot_de_passe" required>
        <div class="role">
            <label><input type="radio" name="role" value="professeur" required onclick="document.getElementById('classe_div').style.display='none'"> Professeur</label>
            <label><input type="radio" name="role" value="eleve" onclick="document.getElementById('classe_div').style.display='block'"> Élève</label>
        </div>
        <div id="classe_div" style="display:none;">
            <label>Classe :</label>
            <select name="classe" style="display:block; width:100%; padding:8px; margin:8px 0;">
                <option value="">-- Choisir une classe --</option>
                <option value="seconde">Seconde</option>
                <option value="premiere">Première</option>
                <option value="terminale">Terminale</option>
            </select>
        </div>
        <button type="submit" onclick="
            var role = document.querySelector('input[name=role]:checked');
            if (role && role.value === 'eleve') {
                var classe = document.querySelector('select[name=classe]').value;
                if (!classe) {
                    document.getElementById('erreur_classe').style.display = 'block';
                    return false;
                }
            }
        ">S'inscrire</button>
    </form>
    <a href="login.php">Déjà un compte ? Se connecter</a>
</body>
</html>
