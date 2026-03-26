<?php
include('verif_auth.php');
if ($_SESSION['user_type'] !== 'professeur') header("Location: login.php");
include('voir_objectifs.php');
include('config.php');

// Récupérer tous les élèves groupés par classe pour le JavaScript
$stmt = $pdo->query("SELECT id, prenom, nom, classe FROM utilisateurs WHERE role = 'eleve' ORDER BY classe, nom");
$eleves = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Préparer les élèves par classe en JSON pour le JavaScript
$elevesParClasse = [];
foreach ($eleves as $eleve) {
    $elevesParClasse[$eleve['classe']][] = [
        'id' => $eleve['id'],
        'nom' => $eleve['prenom'] . ' ' . $eleve['nom']
    ];
}
$elevesJson = json_encode($elevesParClasse);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Espace Professeur</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 700px; margin: 40px auto; }
        select, textarea { display: block; width: 100%; padding: 8px; margin: 8px 0; box-sizing: border-box; }
        button { padding: 10px 20px; background: #0066cc; color: white; border: none; cursor: pointer; }
        button:hover { background: #0055aa; }
        hr { margin: 30px 0; }
        #eleve_div { display: none; }
    </style>
</head>
<body>
<h1>Bienvenue Professeur <?php echo htmlspecialchars($_SESSION['user_nom']); ?> | <a href="logout.php">Déconnexion</a></h1>

<h2>Ajouter un objectif</h2>
<form action="ajouter_objectif.php" method="POST">

    <label>Classe :</label>
    <select name="classe" id="select_classe" onchange="chargerEleves(this.value)">
        <option value="">-- Sélectionner une classe --</option>
        <option value="seconde">Seconde</option>
        <option value="premiere">Première</option>
        <option value="terminale">Terminale</option>
    </select>

    <div id="eleve_div">
        <label>Élève :</label>
        <select name="id_eleve" id="select_eleve">
            <option value="">-- Sélectionner un élève --</option>
        </select>
    </div>

    <label>Description de la tâche :</label>
    <textarea name="description" rows="4" required></textarea>

    <button type="submit">Ajouter</button>
</form>

<script>
var elevesParClasse = <?php echo $elevesJson; ?>;

function chargerEleves(classe) {
    var selectEleve = document.getElementById('select_eleve');
    var eleveDiv = document.getElementById('eleve_div');

    // Vider la liste
    selectEleve.innerHTML = '<option value="">-- Sélectionner un élève --</option>';

    if (!classe || !elevesParClasse[classe]) {
        eleveDiv.style.display = 'none';
        return;
    }

    // Remplir avec les élèves de la classe
    elevesParClasse[classe].forEach(function(eleve) {
        var option = document.createElement('option');
        option.value = eleve.id;
        option.textContent = eleve.nom;
        selectEleve.appendChild(option);
    });

    eleveDiv.style.display = 'block';
}
</script>

<hr>
<h2>Objectifs des élèves</h2>
<?php afficherObjectifs(true); ?>

<hr>
<h2>Demandes de nouvelles tâches</h2>
<?php
$stmt = $pdo->query("SELECT d.id, u.prenom, u.nom, u.classe, d.date_demande 
                     FROM demandes_taches d
                     JOIN utilisateurs u ON d.id_eleve = u.id
                     WHERE d.statut = 'en_attente'
                     ORDER BY d.date_demande DESC");

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "<div style='border:1px solid #aaa; padding:10px; margin:10px 0'>";
    echo "<strong>Élève :</strong> " . htmlspecialchars($row['prenom'] . ' ' . $row['nom']) . "<br>";
    echo "<strong>Classe :</strong> " . htmlspecialchars($row['classe']) . "<br>";
    echo "<strong>Date :</strong> " . $row['date_demande'] . "<br>";
    echo "<form method='POST' action='ajouter_objectif.php'>
            <input type='hidden' name='id_demande' value='{$row['id']}'>
            <label>Nouvel objectif :</label><br>
            <textarea name='description' required></textarea><br>
            <button type='submit'>Attribuer</button>
          </form></div>";
}
?>
</body>
</html>
