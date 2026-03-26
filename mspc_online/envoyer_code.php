<?php
session_start();
include('config.php');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$email = $_POST['email'];

// Vérifier si l'email existe
$stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header("Location: mot_de_passe_oublie.php?erreur=1");
    exit;
}

// Générer un code à 6 chiffres
$code = rand(100000, 999999);

// Stocker le code et l'email en session
$_SESSION['reset_code'] = $code;
$_SESSION['reset_email'] = $email;

// Envoyer l'email avec PHPMailer
$mail = new PHPMailer(true);
$envoiOk = false;

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'ecolemspc@gmail.com';
    $mail->Password   = 'ikrtavgcpgqanqtr';
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;
    $mail->CharSet    = 'UTF-8';

    $mail->setFrom('ecolemspc@gmail.com', 'École MSPC');
    $mail->addAddress($email, $user['prenom'] . ' ' . $user['nom']);

    $mail->isHTML(true);
    $mail->Subject = 'Code de réinitialisation de mot de passe';
    $mail->Body    = "
        <div style='font-family: Arial, sans-serif; max-width: 500px; margin: auto;'>
            <h2 style='color: #0066cc;'>École MSPC</h2>
            <p>Bonjour <strong>{$user['prenom']}</strong>,</p>
            <p>Tu as demandé à réinitialiser ton mot de passe. Voici ton code de vérification :</p>
            <div style='background:#f0f0f0; border: 2px dashed #0066cc; border-radius: 8px; padding: 20px; text-align: center; font-size: 32px; font-weight: bold; letter-spacing: 10px; color: #0066cc;'>
                $code
            </div>
            <p style='color:#888; font-size:13px;'>Ce code est valable une seule fois. Si tu n'es pas à l'origine de cette demande, ignore cet email.</p>
        </div>
    ";

    $mail->send();
    $envoiOk = true;
} catch (Exception $e) {
    $envoiOk = false;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Code de vérification</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 400px; margin: 80px auto; }
        input { display: block; width: 100%; padding: 8px; margin: 8px 0; box-sizing: border-box; }
        button { padding: 10px 20px; background: #0066cc; color: white; border: none; cursor: pointer; width: 100%; }
        button:hover { background: #0055aa; }
        .erreur { color: red; }
        .info { color: #555; font-size: 14px; margin-bottom: 15px; }
        .succes { background: #e8f5e9; border: 1px solid #4CAF50; border-radius: 8px; padding: 12px; color: #2e7d32; margin-bottom: 15px; }
        .warning { background: #fff3e0; border: 1px solid #ff9800; border-radius: 8px; padding: 12px; color: #e65100; margin-bottom: 15px; }
        a { display: block; margin-top: 15px; text-align: center; }
    </style>
</head>
<body>
    <h2>Code de vérification</h2>

    <?php if ($envoiOk): ?>
        <div class="succes">
            ✅ Un code a été envoyé à <strong><?php echo htmlspecialchars($email); ?></strong>. Vérifie ta boîte mail !
        </div>
    <?php else: ?>
        <div class="warning">
            ⚠️ L'envoi d'email a échoué. Voici ton code (mode test) :
            <div style='text-align:center; font-size:28px; font-weight:bold; letter-spacing:8px; color:#0066cc; margin:10px 0;'>
                <?php echo $code; ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['erreur'])) echo "<p class='erreur'>Mauvais code de vérification, réessaie.</p>"; ?>

    <form action="verifier_code.php" method="POST">
        <label>Entre le code à 6 chiffres :</label>
        <input type="text" name="code" maxlength="6" required>
        <button type="submit">Vérifier</button>
    </form>
    <a href="login.php">← Retour à la connexion</a>
</body>
</html>
