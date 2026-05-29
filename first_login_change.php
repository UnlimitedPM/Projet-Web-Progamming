<?php
session_start();
// Sécurité : Si l'utilisateur n'est pas passé par l'étape du premier login, on le jette
if (!isset($_SESSION['first_login_user_id'])) {
    header('Location: login.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Changement de mot de passe obligatoire - Webshop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark text-center">
                    <h3><i class="fas fa-key"></i> Première connexion</h3>
                    <p class="mb-0">Vous devez obligatoirement définir votre mot de passe sécurisé.</p>
                </div>
                <div class="card-body p-4">

                    <div id="passwordError" class="alert alert-danger d-none" role="alert"></div>

                    <form id="changePasswordForm" action="actions/process_first_login_change.php" method="POST">
                        
                        <div class="mb-3">
                            <label for="new_password" class="form-label">Nouveau mot de passe</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                <input type="password" class="form-control" id="new_password" required>
                            </div>
                            <div class="form-text text-muted">Minimum 9 caractères, au moins 1 majuscule, 1 minuscule et 1 chiffre.</div>
                        </div>

                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Confirmez le mot de passe</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-check-double"></i></span>
                                <input type="password" class="form-control" id="confirm_password" required>
                            </div>
                        </div>

                        <input type="hidden" id="new_password_hash" name="new_password_hash">

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-warning fw-bold">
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/crypto-js/4.1.1/crypto-js.min.js"></script>

<script>
$(document).ready(function() {
    $('#changePasswordForm').on('submit', function(e) {
        let password = $('#new_password').val();
        let confirm = $('#confirm_password').val();
        let errorDiv = $('#passwordError');

        errorDiv.addClass('d-none').text('');

        // 1. Validation des exigences de complexité (Étape 1 & Étape 2 du PDF)
        let passwordRegex = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{9,}$/;
        if (!passwordRegex.test(password)) {
            e.preventDefault();
            errorDiv.removeClass('d-none').text('❌ Le mot de passe doit faire au moins 9 caractères et contenir une majuscule, une minuscule et un chiffre.');
            return false;
        }

        // 2. Validation de la correspondance
        if (password !== confirm) {
            e.preventDefault();
            errorDiv.removeClass('d-none').text('❌ Les deux mots de passe ne correspondent pas.');
            return false;
        }

        // 3. Hachage SHA512 côté client (Exigence Étape 6.2)
        let hash = CryptoJS.SHA512(password).toString();
        $('#new_password_hash').val(hash);

        // On nettoie les champs en texte clair avant l'envoi réseau
        $('#new_password').val('');
        $('#confirm_password').val('');
    });
});
</script>
</body>
</html>