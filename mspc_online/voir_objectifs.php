<?php
function afficherObjectifs($pourProf = false, $id_eleve = null) {
    include('config.php');

    if ($pourProf) {
        $stmt = $pdo->query("SELECT o.id, u.prenom, u.nom, u.classe, o.description, o.statut
                             FROM objectifs o
                             JOIN utilisateurs u ON o.id_eleve = u.id
                             ORDER BY o.date_creation DESC");
    } else {
        $stmt = $pdo->prepare("SELECT id, description, statut FROM objectifs WHERE id_eleve = ? ORDER BY date_creation DESC");
        $stmt->execute([$id_eleve]);
    }

    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($rows)) {
        echo "<p style='color:#888;'>Aucun objectif pour le moment.</p>";
        return;
    }

    echo "<ul>";
    foreach ($rows as $row) {
        echo "<li>";
        if ($pourProf) echo "<b>" . htmlspecialchars($row['prenom'] . ' ' . $row['nom']) . "</b> (" . htmlspecialchars($row['classe']) . ") : ";
        echo htmlspecialchars($row['description']) . " - <i>" . $row['statut'] . "</i>";

        if (!$pourProf && $row['statut'] === 'en_attente') {
            echo " <form method='POST' action='terminer_objectif.php' style='display:inline'>
                    <input type='hidden' name='id_objectif' value='{$row['id']}'>
                    <button type='submit'>J'ai terminé</button>
                   </form>";
        }
        echo "</li>";
    }
    echo "</ul>";
}
?>
