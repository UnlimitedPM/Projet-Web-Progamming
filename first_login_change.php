<?php
// first_login_change.php
session_start();
require_once 'config/db.php';
require_once 'config/lang.php';

$current_lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : 'fr';

// Sécurité : On vérifie qu'il y a bien un utilisateur en cours de premier login
if (!isset($_SESSION['first_login_user_id'])) {
    header("Location: login.php?lang=" . $current_lang);
    exit();
}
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
        <div class="col-md-5 text-end">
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
        <div class="col-md-5">
            <div class="card shadow border-0 rounded-3">
                <div class="card-header bg-warning text-dark text-center py-3">
                    <h3 class="mb-0"><i class="fas fa-key"></i> <?= __('2fa_setup_title') ?></h3>
                </div>
                <div class="card-body p-4">

                    <div id="passwordError" class="alert alert-danger d-none"></div>

                    <?php if (isset($_GET['error']) && $_GET['error'] === 'weak'): ?>
                        <div class="alert alert-danger">❌ <?= __('password_help') ?></div>
                    <?php endif; ?>

                    <form id="changePasswordForm" action="actions/process_first_login_change.php" method="POST">
                        
                        <div class="mb-3">
                            <label for="new_password" class="form-label fw-bold"><?= __('password_label') ?></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control" id="new_password" placeholder="••••••••" required>
                            </div>
                            <div class="form-text text-muted small"><?= __('password_help') ?></div>
                        </div>

                        <div class="mb-3">
                            <label for="confirm_password" class="form-label fw-bold">Confirmez le mot de passe</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock text-muted"></i></span>
                                <input type="password" class="form-control" id="confirm_password" placeholder="••••••••" required>
                            </div>
                        </div>

                        <input type="hidden" id="password_hash" name="password_hash">

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-warning fw-bold shadow-sm">
                                <i class="fas fa-save"></i> Enregistrer et continuer
                            </button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/4.1.1/crypto-js.min.js"></script>
<script>
$(document).ready(function() {
    $('#changePasswordForm').on('submit', function(e) {
        let pass = $('#new_password').val();
        let confirm = $('#confirm_password').val();
        let errorDiv = $('#passwordError');

        errorDiv.addClass('d-none').text('');

        // Vérification de correspondance des deux champs
        if (pass !== confirm) {
            e.preventDefault();
            errorDiv.removeClass('d-none').text('❌ Les deux mots de passe ne correspondent pas.');
            return false;
        }

        // Hachage SHA512 du mot de passe validé
        let hash = CryptoJS.SHA512(pass).toString();
        $('#password_hash').val(hash);
        
        // Sécurité : On vide les champs en clair avant l'envoi réseau
        $('#new_password').val('');
        $('#confirm_password').val('');
    });
});
</script>
</body>
</html>