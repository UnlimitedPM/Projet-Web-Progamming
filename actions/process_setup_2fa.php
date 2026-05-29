<?php
session_start();
require_once '../config/db.php';
require_once '../libs/GoogleAuthenticator.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['setup_2fa_user_id'])) {
    $user_id = $_SESSION['setup_2fa_user_id'];
    $code = trim($_POST['verify_code']);

    $stmt = $pdo->prepare("SELECT two_fa_secret FROM users WHERE id = ?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch();

    $ga = new GoogleAuthenticator();
    
    // Vérification du code entré par rapport au secret en BDD
    if ($ga->verifyCode($user['two_fa_secret'], $code)) {
        // C'est valide ! On nettoie la session de configuration
        unset($_SESSION['setup_2fa_user_id']);
        
        echo "<script>
                alert('Félicitations, votre sécurité 2FA est maintenant active ! Veuillez vous connecter.');
                window.location.href='../login.php';
              </script>";
        exit();
    } else {
        echo "<script>alert('Code incorrect. Veuillez réessayer.'); window.history.back();</script>";
        exit();
    }
}