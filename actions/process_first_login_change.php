<?php
// actions/process_first_login_change.php
session_start();
require_once '../config/db.php';

$current_lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'fr';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password_hash = isset($_POST['password_hash']) ? strtolower(trim($_POST['password_hash'])) : '';
    $user_id = isset($_SESSION['first_login_user_id']) ? $_SESSION['first_login_user_id'] : null;

    if (!$user_id || empty($password_hash)) {
        header("Location: ../login.php?lang=" . $current_lang);
        exit();
    }

    try {
        // Mise à jour du mot de passe haché (is_first_login reste à 1 pour le moment car le 2FA n'est pas encore validé)
        $stmt = $pdo->prepare("UPDATE users SET password_hash = ? WHERE id = ?");
        $stmt->execute([$password_hash, $user_id]);

        // Redirection vers l'étape suivante : la configuration du QR Code 2FA
        header("Location: ../setup_2fa.php?lang=" . $current_lang);
        exit();

    } catch (PDOException $e) {
        die("Erreur lors de la mise à jour : " . $e->getMessage());
    }
} else {
    header("Location: ../login.php?lang=" . $current_lang);
    exit();
}