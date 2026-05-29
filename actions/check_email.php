<?php
// actions/check_email.php

// On inclut la connexion à la BDD
require_once '../config/db.php';

$response = ['exists' => false];

if (isset($_POST['email'])) {
    $email = trim($_POST['email']);

    try {
        // Requête préparée pour chercher si l'email existe déjà (Sécurité injections SQL)
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->fetch()) {
            $response['exists'] = true; // Doublon trouvé !
        }
    } catch (PDOException $e) {
        // En cas d'erreur de base de données, on considère par sécurité que l'action est bloquée
        $response['exists'] = true;
    }
}

// On renvoie la réponse au format JSON pour le script jQuery
header('Content-Type: application/json');
echo json_encode($response);