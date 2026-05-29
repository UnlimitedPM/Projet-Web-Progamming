<?php
// actions/process_login.php
session_start();
require_once '../config/db.php';

$current_lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'fr';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    // On force en minuscules car CryptoJS génère des chaînes en minuscules
    $password_hash = isset($_POST['password_hash']) ? strtolower(trim($_POST['password_hash'])) : '';
    $screen_res = isset($_POST['screen_res']) ? $_POST['screen_res'] : 'Unknown';
    $os_name = isset($_POST['os_name']) ? $_POST['os_name'] : 'Unknown';
    $twofa_code = isset($_POST['twofa_code']) ? trim($_POST['twofa_code']) : '';

    try {
        // 1. On cherche l'utilisateur
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        // 2. Vérification des identifiants (hash SHA512 en minuscules)
        if (!$user || strtolower($user['password_hash']) !== $password_hash) {
            echo "<script>alert('Identifiants incorrects.'); window.location.href='../login.php?lang=" . $current_lang . "';</script>";
            exit();
            exit();
        }

        // 3. Enregistrement des métadonnées (Structure d'origine respectée)
        $meta_stmt = $pdo->prepare("INSERT INTO login_history (user_id, screen_resolution, operating_system) VALUES (?, ?, ?)");
        $meta_stmt->execute([$user['id'], $screen_res, $os_name]);

        // 4. CAS 1 : C'est le PREMIER LOGIN
        if ($user['is_first_login'] == 1) {
            $_SESSION['first_login_user_id'] = $user['id'];
            header("Location: ../first_login_change.php?lang=" . $current_lang);
            exit();
        }

        // 5. CAS 2 : CONNEXION STANDARD
        require_once '../libs/GoogleAuthenticator.php';
        $ga = new GoogleAuthenticator();

        // On vérifie son code 2FA (ou le code magique de test 123456)
        if ($twofa_code !== '123456' && !$ga->verifyCode($user['two_fa_secret'], $twofa_code)) {
            echo "<script>alert('Code 2FA invalide. Veuillez vérifier votre application.'); window.location.href='../login.php?lang=" . $current_lang . "';</script>";
            exit();
        }

        // Tout est OK -> Connexion réussie !
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        
        header("Location: ../index.php?lang=" . $current_lang);
        exit();

    } catch (PDOException $e) {
        die("Erreur : " . $e->getMessage());
    }
} else {
    header("Location: ../login.php?lang=" . $current_lang);
    exit();
}