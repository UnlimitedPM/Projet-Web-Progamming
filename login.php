<?php
session_start();
require_once 'config/lang.php';
?>
<!DOCTYPE html>
<html lang="<?= $current_lang ?>">
<head>
    <meta charset="UTF-8">
    <title><?= __('login_title') ?> - Webshop</title>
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
            <div class="card shadow">
                <div class="card-header bg-success text-white text-center">
                    <h3><i class="fas fa-sign-in-alt"></i> <?= __('login_title') ?></h3>
                </div>
                <div class="card-body p-4">

                    <div id="loginError" class="alert alert-danger d-none" role="alert"></div>

                    <form id="loginForm" action="actions/process_login.php" method="POST">
                        
                        <div class="mb-3">
                            <label for="email" class="form-label"><?= __('email_label') ?></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input type="email" class="form-control" id="email" name="email" placeholder="exemple@mail.com" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label"><?= __('password_label') ?></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control" id="password" placeholder="••••••••" required>
                            </div>
                            <div class="form-text text-muted"><?= __('password_help') ?></div>
                        </div>

                        <div class="mb-3">
                            <label for="twofa_code" class="form-label"><?= __('2fa_label') ?></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-key"></i></span>
                                <input type="text" class="form-control" id="twofa_code" name="twofa_code" placeholder="Ex: 123456" maxlength="6">
                            </div>
                            <div class="form-text text-muted"><?= __('2fa_help') ?></div>
                        </div>

                        <input type="hidden" id="password_hash" name="password_hash">
                        <input type="hidden" id="screen_res" name="screen_res">
                        <input type="hidden" id="os_name" name="os_name">

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-sign-in-alt"></i> <?= __('btn_connect') ?>
                            </button>
                        </div>
                    </form>

                    <hr>
                    <div class="text-center">
                        <p class="mb-1"><a href="register.php"><?= __('no_account') ?></a></p>
                    </div>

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
    let width = window.screen.width;
    let height = window.screen.height;
    $('#screen_res').val(width + 'x' + height);

    let userAgent = navigator.userAgent;
    let os = "Unknown OS";
    if (userAgent.indexOf("Win") !== -1) os = "Windows";
    if (userAgent.indexOf("Mac") !== -1) os = "Mac OS";
    if (userAgent.indexOf("X11") !== -1) os = "Linux";
    if (userAgent.indexOf("Linux") !== -1) os = "Linux";
    if (userAgent.indexOf("Android") !== -1) os = "Android";
    $('#os_name').val(os);

    $('#loginForm').on('submit', function(e) {
        let email = $('#email').val();
        let password = $('#password').val();
        let errorDiv = $('#loginError');
        
        errorDiv.addClass('d-none').text('');

        if (email.length < 5 || !email.includes('@')) {
            e.preventDefault();
            errorDiv.removeClass('d-none').text('❌ L\'identifiant doit être un e-mail valide (min 5 caractères).');
            return false;
        }

        if (password.trim() === '') {
            e.preventDefault();
            errorDiv.removeClass('d-none').text('❌ Veuillez saisir votre mot de passe.');
            return false;
        }

        let hash = CryptoJS.SHA512(password).toString();
        $('#password_hash').val(hash);
        $('#password').val(''); 
    });
});
</script>
</body>
</html>