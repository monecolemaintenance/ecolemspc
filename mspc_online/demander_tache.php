<?php
include('config.php');

$id_eleve = $_POST['id_eleve'];

$stmt = $pdo->prepare("INSERT INTO demandes_taches (id_eleve) VALUES (?)");
$stmt->execute([$id_eleve]);

header("Location: eleve.php?demande=ok");
?>
