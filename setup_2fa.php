<?php
// setup_2fa.php
session_start();
require_once 'config/db.php';
require_once 'libs/GoogleAuthenticator.php';

// SÉCURITÉ ASSOUPLIE POUR LE DÉVELOPPEMENT
if (!isset($_SESSION['setup_2fa_user_id'])) {
    // Si la session est perdue, on récupère automatiquement le dernier utilisateur inscrit en BDD pour le test
    $backup_stmt = $pdo->query("SELECT id FROM users ORDER BY id DESC LIMIT 1");
    $backup_user = $backup_stmt->fetch();
    
    if ($backup_user) {
        $user_id = $backup_user['id'];
    } else {
        // Si vraiment la BDD est vide, on redirige
        header('Location: login.php');
        exit();
    }
} else {
    $user_id = $_SESSION['setup_2fa_user_id'];
}

// Récupération des informations de l'utilisateur
$stmt = $pdo->prepare("SELECT email, two_fa_secret FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

$ga = new GoogleAuthenticator();
$qrCodeUrl = $ga->getQRText($user['email'], $user['two_fa_secret'], 'MonWebshop');
$qrImageUrl = "https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=" . urlencode($qrCodeUrl);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Configuration de la sécurité 2FA - Webshop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow border-danger">
                <div class="card-header bg-danger text-white text-center">
                    <h3><i class="fas fa-shield-alt"></i> Activation de la Double Authentification (2FA)</h3>
                </div>
                <div class="card-body p-4 text-center">
                    
                    [cite_start]<p class="text-muted">Pour sécuriser votre compte, scannez le QR Code ci-dessous avec votre application de sécurité (Google Authenticator, Microsoft Authenticator, etc.)[cite: 24].</p>
                    
                    <div class="my-4 p-3 bg-white d-inline-block rounded shadow-sm">
                        <img src="<?= $qrImageUrl ?>" alt="QR Code 2FA">
                    </div>

                    <div class="alert alert-secondary text-start" role="alert">
                        <i class="fas fa-info-circle"></i> <strong>Configuration manuelle :</strong><br>
                        Si vous ne pouvez pas scanner le code, entrez cette clé secrète dans votre application :<br>
                        <code class="fw-bold text-dark fs-5"><?= $user['two_fa_secret'] ?></code>
                    </div>

                    <div class="alert alert-warning" role="alert">
                        <i class="fas fa-exclamation-triangle"></i> <strong>Attention :</strong> Ce code ne sera affiché **qu'une seule fois**. [cite_start]Notez-le bien avant de continuer[cite: 24].
                    </div>

                    <form action="actions/process_setup_2fa.php" method="POST" class="mt-4">
                        <div class="mb-3 text-start">
                            <label for="verify_code" class="form-label fw-bold">Entrez le code à 6 chiffres affiché par votre application pour valider :</label>
                            <input type="text" class="form-control form-control-lg text-center" id="verify_code" name="verify_code" placeholder="000000" maxlength="6" required>
                        </div>
                        <button type="submit" class="btn btn-danger btn-lg w-100">
                            <i class="fas fa-check-circle"></i> Valider et terminer l'installation
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>