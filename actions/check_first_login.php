<?php
// actions/check_first_login.php
require_once '../config/db.php';

$response = ['is_first' => false];

if (isset($_POST['email'])) {
    $email = trim($_POST['email']);

    try {
        $stmt = $pdo->prepare("SELECT is_first_login FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        // Si l'utilisateur existe et que son flag is_first_login est à 1
        if ($user && $user['is_first_login'] == 1) {
            $response['is_first'] = true;
        }
    } catch (PDOException $e) {
        // En cas d'erreur, on ne change rien
    }
}

header('Content-Type: application/json');
echo json_encode($response);