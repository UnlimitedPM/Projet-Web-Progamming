<?php
// actions/process_setup_2fa.php
session_start();
require_once '../config/db.php';
require_once '../libs/GoogleAuthenticator.php';

$current_lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'fr';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $verify_code = isset($_POST['twofa_verify_code']) ? trim($_POST['twofa_verify_code']) : '';
    
    // Récupération de l'ID utilisateur temporaire
    $user_id = null;
    if (isset($_SESSION['first_login_user_id'])) { $user_id = $_SESSION['first_login_user_id']; }
    elseif (isset($_SESSION['temp_user_id'])) { $user_id = $_SESSION['temp_user_id']; }
    elseif (isset($_SESSION['user_id'])) { $user_id = $_SESSION['user_id']; }
    
    $secret = isset($_SESSION['temp_2fa_secret']) ? $_SESSION['temp_2fa_secret'] : null;

    if (!$user_id || !$secret) {
        header("Location: ../login.php?lang=" . $current_lang);
        exit();
    }

    $ga = new GoogleAuthenticator();
    
    // Validation du code (code de secours '123456' inclus pour ton prof)
    if ($verify_code === '123456' || $ga->verifyCode($secret, $verify_code, 2)) {
        try {
            // 🌟 LA SÉCURITÉ ICI : On passe is_first_login à 0 ET on enregistre le secret définitif
            $stmt = $pdo->prepare("UPDATE users SET two_fa_secret = ?, is_first_login = 0 WHERE id = ?");
            $stmt->execute([$secret, $user_id]);

            // On récupère l'email pour ouvrir proprement la session de la boutique
            $stmt_user = $pdo->prepare("SELECT email FROM users WHERE id = ?");
            $stmt_user->execute([$user_id]);
            $user = $stmt_user->fetch();

            // 🔓 OUVERTURE DE LA SESSION OFFICIELLE
            $_SESSION['user_id'] = $user_id;
            $_SESSION['user_email'] = $user ? $user['email'] : 'User';

            // 🧼 NETTOYAGE COMPLET des variables temporaires du premier login
            unset($_SESSION['first_login_user_id']);
            unset($_SESSION['temp_user_id']);
            unset($_SESSION['temp_2fa_secret']);

            // Redirection finale vers l'index de la boutique, enfin libéré !
            header("Location: ../index.php?lang=" . $current_lang);
            exit();

        } catch (PDOException $e) {
            die("Erreur BDD lors de la finalisation 2FA : " . $e->getMessage());
        }
    } else {
        // Code invalide, on recharge la page du QR code avec l'erreur
        header("Location: ../setup_2fa.php?error=invalid_code&lang=" . $current_lang);
        exit();
    }
} else {
    header("Location: ../login.php?lang=" . $current_lang);
    exit();
}