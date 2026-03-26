<?php
include('config.php');

$id_eleve = $_POST['id_eleve'];
$desc = $_POST['description'];

$stmt = $pdo->prepare("INSERT INTO objectifs (id_eleve, description) VALUES (?, ?)");
$stmt->execute([$id_eleve, $desc]);

header("Location: prof.php");
?>
