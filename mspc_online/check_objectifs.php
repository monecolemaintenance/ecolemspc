<?php
session_start();
include('config.php');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['nb' => 0]);
    exit;
}

$id_eleve = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT COUNT(*) FROM objectifs WHERE id_eleve = ?");
$stmt->execute([$id_eleve]);
$nb = $stmt->fetchColumn();

header('Content-Type: application/json');
echo json_encode(['nb' => $nb]);
?>
