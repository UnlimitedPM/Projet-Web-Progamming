<?php
// actions/process_register.php

// 1. Initialisation et inclusions
session_start();
require_once '../config/db.php';

// Si tu as installé PHPMailer via Composer, décommente la ligne suivante :
// require '../vendor/autoload.php';
// Sinon, si tu l'as téléchargé manuellement, inclus les fichiers nécessaires :
// require '../libs/PHPMailer/src/Exception.php';
// require '../libs/PHPMailer/src/PHPMailer.php';
// require '../libs/PHPMailer/src/SMTP.php';

// use PHPMailer\PHPMailer\PHPMailer;
// use PHPMailer\PHPMailer\Exception;

// 2. Vérification de la soumission du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';

    // Validation stricte du format d'email (exigence : au moins 5 caractères + @)
    if (strlen($email) < 5 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Erreur : L'adresse e-mail n'est pas valide ou est trop courte.");
    }

    try {
        // 3. Vérification des doublons (sécurité côté serveur)
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            die("Erreur : Cet e-mail est déjà enregistré.");
        }

        // 4. Génération d'un mot de passe temporaire aléatoire (ex: 10 caractères)
        $bytes = random_bytes(5);
        $temporary_password = bin2hex($bytes); // Génère une chaîne comme "a1b2c3d4e5"

        // 5. Hachage du mot de passe en SHA512 (Exigence générale du sujet)
        $password_hash = hash('sha512', $temporary_password);

        // 6. Génération d'un secret 2FA unique pour cet utilisateur
        // Pour l'instant, on génère une chaîne aléatoire unique. Plus tard, on utilisera une vraie clé Base32 compatible Google Authenticator.
        require_once '../libs/GoogleAuthenticator.php';
        $ga = new GoogleAuthenticator();
        $two_fa_secret = $ga->createSecret(); // Crée un secret compatible Google Authenticator (ex: ORXW233SMV2A)

        // 7. Insertion de l'utilisateur en Base de Données
        // is_first_login est à 1 par défaut (le user devra réassigner son mot de passe au premier login)
        $insert = $pdo->prepare("INSERT INTO users (email, password_hash, is_first_login, two_fa_secret) VALUES (?, ?, 1, ?)");
        $insert->execute([$email, $password_hash, $two_fa_secret]);

        // =========================================================================
        // 8. ENVOI DE L'E-MAIL VIA PHPMAILER (OU SIMULATION POUR TES TESTS LOCAUX)
        // =========================================================================
        
        $subject = "Votre inscription - Webshop";
        $message = "Bonjour,\n\nVotre compte a bien été créé.\n";
        $message .= "Voici votre mot de passe temporaire pour votre première connexion : $temporary_password\n\n";
        $message .= "Il vous sera demandé de le modifier immédiatement lors de votre première connexion.\n";
        $message .= "Cordialement,\nL'équipe Webshop.";

        // --- CODE DE SIMULATION (Très pratique si ton serveur SMTP n'est pas encore configuré) ---
        // On écrit le mail dans un fichier texte local dans un dossier "mails_sent" pour vérifier que ça fonctionne
        if (!is_dir('../mails_sent')) {
            mkdir('../mails_sent', 0777, true);
        }
        $filename = '../mails_sent/mail_' . time() . '_' . preg_replace('/[^a-zA-Z0-9]/', '_', $email) . '.txt';
        file_put_contents($filename, "Sujet: $subject\n\n$message");
        // -----------------------------------------------------------------------------------------

        /* // --- VRAI CODE PHPMailer (À activer une fois tes identifiants SMTP configurés) ---
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = 'smtp.tonfournisseur.com'; // Ex: smtp.gmail.com
            $mail->SMTPAuth   = true;
            $mail->Username   = 'ton_email@exemple.com';
            $mail->Password   = 'ton_mot_de_passe';
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            $mail->setFrom('no-reply@webshop.com', 'Webshop');
            $mail->addAddress($email);

            $mail->isHTML(false); // Version texte brute pour le mot de passe initial
            $mail->Subject = $subject;
            $mail->Body    = $message;

            $mail->send();
        } catch (Exception $e) {
            // Optionnel : journaliser l'erreur de mail sans bloquer l'affichage
        }
        // -----------------------------------------------------------------------------------------
        */

        // 9. Succès ! Redirection ou message positif
        echo "<div style='font-family: Arial, sans-serif; max-width: 600px; margin: 50px auto; padding: 20px; border: 1px solid #d4edda; background-color: #d4edda; color: #155724; id_alert_success_div_anyway_skip: 1;'>
                <h4>🎉 Inscription réussie !</h4>
                <p>Un e-mail de confirmation contenant votre mot de passe temporaire vient de vous être envoyé.</p>
                <p><em>(Pour vos tests locaux, le contenu de l'e-mail a été sauvegardé dans le dossier <strong>mails_sent/</strong> à la racine du projet).</em></p>
                <a href='../login.php' style='display: inline-block; background: #155724; color: #fff; padding: 10px 15px; text-decoration: none; border-radius: 4px; margin-top: 10px;'>Aller à la page de connexion</a>
              </div>";

    } catch (PDOException $e) {
        die("Erreur lors de l'enregistrement en base de données : " . $e->getMessage());
    }

} else {
    // Si le fichier est accédé directement sans POST, on redirige vers le formulaire
    header('Location: ../register.php');
    exit();
}