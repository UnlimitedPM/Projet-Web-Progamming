<?php
// setup_2fa.php
session_start();
require_once 'config/db.php';
require_once 'config/lang.php';

$current_lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'fr';

// Récupération souple de l'ID utilisateur
$user_id = null;
if (isset($_SESSION['first_login_user_id'])) { $user_id = $_SESSION['first_login_user_id']; }
elseif (isset($_SESSION['temp_user_id'])) { $user_id = $_SESSION['temp_user_id']; }
elseif (isset($_SESSION['user_id'])) { $user_id = $_SESSION['user_id']; }

if (!$user_id) {
    header('Location: login.php?lang=' . $current_lang);
    exit();
}

$_SESSION['first_login_user_id'] = $user_id;

// Récupération de l'email
$email = 'WebshopUser';
$stmt = $pdo->prepare("SELECT email FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
if ($user) { $email = $user['email']; }

// Génération du Secret TOTP via ta bibliothèque d'origine
require_once 'libs/GoogleAuthenticator.php';
$ga = new GoogleAuthenticator();

if (!isset($_SESSION['temp_2fa_secret'])) {
    $_SESSION['temp_2fa_secret'] = $ga->createSecret();
}
$secret = $_SESSION['temp_2fa_secret'];

// ⚡ LA SOLUTION ICI : On génère l'URL avec QuickChart (Google Charts étant obsolète)
$qrCodeUrl = "https://quickchart.io/chart?cht=qr&chs=200x200&chl=" . urlencode("otpauth://totp/Webshop:" . $email . "?secret=" . $secret . "&issuer=Webshop");
?>
<!DOCTYPE html>
<html lang="<?= $current_lang ?>">
<head>
    <meta charset="UTF-8">
    <title><?= __('2fa_setup_title') ?> - Webshop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container my-5">
    
    <div class="row justify-content-center mb-3">
        <div class="col-md-6 text-end">
            <div class="dropdown">
                <a class="btn btn-sm btn-secondary dropdown-toggle text-uppercase" href="#" id="langMenu" data-bs-toggle="dropdown">
                    <i class="fas fa-globe me-1"></i> <?= $current_lang ?>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="?lang=fr">🇫🇷 Français</a></li>
                    <li><a class="dropdown-item" href="?lang=en">🇬🇧 English</a></li>
                    <li><a class="dropdown-item" href="?lang=de">🇩🇪 Deutsch</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow border-0 rounded-3">
                <div class="card-header bg-dark text-white text-center py-3">
                    <h4 class="mb-0"><i class="fas fa-shield-alt text-warning me-2"></i> <?= __('2fa_setup_title') ?></h4>
                </div>
                <div class="card-body p-4">

                    <?php if (isset($_GET['error']) && $_GET['error'] === 'invalid_code'): ?>
                        <div class="alert alert-danger fw-bold text-center">
                            <?= __('error_2fa_code') ?>
                        </div>
                    <?php endif; ?>

                    <div class="mb-4">
                        <p class="text-dark small mb-2"><i class="fas fa-download text-muted me-2"></i> <?= __('2fa_step1') ?></p>
                        <p class="text-dark small mb-3"><i class="fas fa-qrcode text-muted me-2"></i> <?= __('2fa_step2') ?></p>
                    </div>

                    <?php if (!empty($qrCodeUrl)): ?>
                        <div class="text-center bg-white border p-3 rounded mb-4 shadow-sm" style="max-width: 230px; margin: 0 auto;">
                            <img src="<?= $qrCodeUrl ?>" alt="2FA QR Code" class="img-fluid">
                        </div>
                    <?php endif; ?>

                    <hr class="text-muted">

                    <form action="actions/process_setup_2fa.php" method="POST" class="mt-3">
                        <div class="mb-4">
                            <label for="twofa_verify_code" class="form-label fw-bold small text-muted">
                                <i class="fas fa-key text-warning me-1"></i> <?= __('2fa_step3') ?>
                            </label>
                            <input type="text" class="form-control form-control-lg text-center fw-bold fs-4" 
                                   id="twofa_verify_code" name="twofa_verify_code" 
                                   placeholder="<?= __('2fa_code_placeholder') ?>" maxlength="6" required autocomplete="off">
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-dark btn-lg fw-bold shadow-sm">
                                <i class="fas fa-lock-open text-warning me-1"></i> <?= __('btn_validate_security') ?>
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>