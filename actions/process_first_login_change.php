<?php
// actions/process_first_login_change.php
session_start(); // OBLIGATOIREMENT EN PREMIER
require_once '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['first_login_user_id'])) {
    
    $user_id = $_SESSION['first_login_user_id'];
    $new_password_hash = isset($_POST['new_password_hash']) ? $_POST['new_password_hash'] : '';

    if (empty($new_password_hash) || strlen($new_password_hash) !== 128) {
        die("Erreur : Le mot de passe haché transmis est invalide.");
    }

    try {
        $stmt = $pdo->prepare("UPDATE users SET password_hash = ?, is_first_login = 0 WHERE id = ?");
        $stmt->execute([$new_password_hash, $user_id]);

        // On bascule l'ID de session vers l'étape suivante (2FA)
        $_SESSION['setup_2fa_user_id'] = $user_id;
        
        // On supprime proprement l'ancienne variable temporaire
        unset($_SESSION['first_login_user_id']);

        // Redirection
        echo "<script>
                alert('Mot de passe enregistré ! Configuration du 2FA.');
                window.location.href='../setup_2fa.php';
              </script>";
        exit();

    } catch (PDOException $e) {
        die("Erreur : " . $e->getMessage());
    }
} else {
    header('Location: ../login.php');
    exit();
}