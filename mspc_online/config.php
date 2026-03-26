<?php
$host = "sql100.infinityfree.com";
$user = "if0_40910422";
$password = "Mppe1011";
$dbname = "if0_40910422_MSPC";
$port = 3306;

// Connexion PDO
try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>
