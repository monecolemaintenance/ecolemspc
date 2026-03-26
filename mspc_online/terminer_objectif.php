<?php
include('config.php');

$id = $_POST['id_objectif'];

$stmt = $pdo->prepare("UPDATE objectifs SET statut = 'termine' WHERE id = ?");
$stmt->execute([$id]);

header("Location: eleve.php");
?>
