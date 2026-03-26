<?php
include('verif_auth.php');
if ($_SESSION['user_type'] !== 'eleve') header("Location: login.php");
include('voir_objectifs.php');
include('config.php');

$id_eleve = $_SESSION['user_id'];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Espace Élève</title>
    <script>
    // Vérifie toutes les 10 secondes si une nouvelle tâche est arrivée
    var nbObjectifsActuels = <?php
        $s = $pdo->prepare("SELECT COUNT(*) FROM objectifs WHERE id_eleve = ?");
        $s->execute([$id_eleve]);
        echo $s->fetchColumn();
    ?>;

    setInterval(function() {
        fetch('check_objectifs.php')
            .then(function(response) { return response.json(); })
            .then(function(data) {
                if (data.nb > nbObjectifsActuels) {
                    nbObjectifsActuels = data.nb;
                    location.reload();
                }
            });
    }, 10000);
    </script>
</head>
<body>
<h1>Bienvenue <?php echo htmlspecialchars($_SESSION['user_nom']); ?> | <a href="logout.php">Déconnexion</a></h1>
<h2>Mes Objectifs</h2>

<?php afficherObjectifs(false, $id_eleve); ?>

<?php
// Afficher notification si la demande vient d'être envoyée
if (isset($_GET['demande']) && $_GET['demande'] == 'ok') {
    echo "
    <div id='notification' style='
        position: fixed;
        top: 30px;
        left: 50%;
        transform: translateX(-50%);
        background-color: #4CAF50;
        color: white;
        padding: 16px 40px 16px 30px;
        border-radius: 10px;
        font-size: 16px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        z-index: 9999;
        text-align: center;
    '>
        ✅ Ta demande a bien été envoyée ! Le professeur va te donner une nouvelle tâche.
        <span onclick=\"document.getElementById('notification').style.display='none'\" style='
            position: absolute;
            top: 8px;
            right: 12px;
            cursor: pointer;
            font-size: 18px;
            font-weight: bold;
            color: white;
        '>✕</span>
    </div>";
}

$stmt = $pdo->prepare("SELECT COUNT(*) FROM objectifs WHERE id_eleve = ? AND statut = 'en_attente'");
$stmt->execute([$id_eleve]);
$restants = $stmt->fetchColumn();

// Vérifier si une demande est déjà en attente
$stmt2 = $pdo->prepare("SELECT COUNT(*) FROM demandes_taches WHERE id_eleve = ? AND statut = 'en_attente'");
$stmt2->execute([$id_eleve]);
$dejaEnAttente = $stmt2->fetchColumn();

if ($restants == 0) {
    if ($dejaEnAttente > 0) {
        echo "<p style='color: orange; font-style: italic;'>⏳ Ta demande est déjà envoyée, attends que le professeur te donne une nouvelle tâche.</p>";
    } else {
        echo "<form method='POST' action='demander_tache.php'>
                <input type='hidden' name='id_eleve' value='$id_eleve'>
                <button type='submit'>Demander une autre tâche</button>
              </form>";
    }
}
?>
</body>
</html>
