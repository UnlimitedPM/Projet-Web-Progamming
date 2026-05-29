<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// actions/process_register.php
session_start();
require_once '../config/db.php';

// On détermine proprement la langue pour la redirection
$current_lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'fr';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';

    if (empty($email)) {
        header("Location: ../register.php?error=empty&lang=" . $current_lang);
        exit();
    }

    try {
        // Vérification si l'e-mail existe déjà
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->fetch()) {
            header("Location: ../register.php?error=already_exists&lang=" . $current_lang);
            exit();
        }

        // Génération du mot de passe temporaire à 9 caractères
        $chars = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        $temp_password = '';
        for ($i = 0; $i < 9; $i++) {
            $temp_password .= $chars[rand(0, strlen($chars) - 1)];
        }

        $password_hash = hash('sha512', $temp_password);

        // Insertion du nouvel utilisateur en BDD
        // On insère uniquement l'email et le mot de passe, le reste se gère tout seul
        $stmt_insert = $pdo->prepare("INSERT INTO users (email, password_hash) VALUES (?, ?)");
        $stmt_insert->execute([$email, $password_hash]);

        // Création du mail HTML de bienvenue dans mails_sent/
        $email_html = "
        <div style='font-family: Arial, sans-serif; max-width: 500px; margin: 0 auto; padding: 20px; border: 1px solid #e2e8f0; border-radius: 8px;'>
            <h2 style='color: #2b6cb0; text-align: center;'>Bienvenue !</h2>
            <p>Votre compte a été créé avec succès.</p>
            <div style='background-color: #f7fafc; padding: 15px; border-radius: 6px; border-left: 4px solid #2b6cb0; margin: 20px 0;'>
                <p style='margin: 0 0 8px 0;'><strong>Identifiant :</strong> {$email}</p>
                <p style='margin: 0;'><strong>Mot de passe temporaire :</strong> <code style='font-size: 16px; color: #c53030;'>{$temp_password}</code></p>
            </div>
        </div>";

        if (!is_dir('../mails_sent')) {
            mkdir('../mails_sent', 0777, true);
        }
        
        $filename = '../mails_sent/register_' . time() . '.html';
        file_put_contents($filename, $email_html);

        // REDIRECTION CRITIQUE : renvoie vers la page register qui affichera le bouton de connexion
        header("Location: ../register.php?success=registered&lang=" . $current_lang);
        exit();

    } catch (PDOException $e) {
        die("Erreur lors de l'inscription : " . $e->getMessage());
    }
} else {
    header("Location: ../register.php?lang=" . $current_lang);
    exit();
}