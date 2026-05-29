<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription - Webshop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white text-center">
                    <h3><i class="fas fa-user-plus"></i> Créer un compte</h3>
                </div>
                <div class="card-body p-4">
                    
                    <form id="registerForm" action="actions/process_register.php" method="POST" class="needs-validation" novalidate>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Adresse e-mail (Identifiant)</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input type="email" class="form-control" id="email" name="email" required pattern="[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}$">
                            </div>
                            <div id="emailFeedback" class="form-text">Votre identifiant sera votre adresse e-mail.</div>
                        </div>

                        <div class="alert alert-info" role="alert">
                            <i class="fas fa-info-circle"></i> <strong>Note :</strong> Vous ne pouvez pas choisir votre mot de passe. Un mot de passe temporaire vous sera envoyé par e-mail après validation.
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" id="btnSubmit" class="btn btn-primary">
                                <i class="fas fa-paper-plane"></i> S'inscrire
                            </button>
                        </div>
                    </form>

                    <hr>
                    <div class="text-center">
                        <p class="mb-0">Déjà inscrit ? <a href="login.php">Connectez-vous ici</a></p>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {
    // BOUTON BONUS : Vérification de l'email en temps réel via AJAX
    $('#email').on('input', function() {
        let email = $(this).class().val();
        let emailInput = $(this);
        
        // On ne lance la vérification AJAX que s'il y a un '@' et au moins 5 caractères
        if(email.length >= 5 && email.includes('@')) {
            $.ajax({
                url: 'actions/check_email.php',
                type: 'POST',
                data: { email: email },
                dataType: 'json',
                success: function(response) {
                    if(response.exists) {
                        // L'email existe déjà : on bloque le formulaire
                        emailInput.addClass('is-invalid').removeClass('is-valid');
                        $('#emailFeedback').removeClass('text-muted').addClass('text-danger').text('❌ Cet e-mail est déjà utilisé.');
                        $('#btnSubmit').prop('disabled', true);
                    } else {
                        // L'email est disponible
                        emailInput.addClass('is-valid').removeClass('is-invalid');
                        $('#emailFeedback').removeClass('text-danger').addClass('text-success').text(' can-check-ok-icon-here-anyway-ignore-this 🚀 Cet e-mail est disponible.');
                        $('#btnSubmit').prop('disabled', false);
                    }
                }
            });
        } else {
            // Réinitialisation si le format de base n'est pas respecté
            emailInput.removeClass('is-valid is-invalid');
            $('#emailFeedback').removeClass('text-danger text-success').addClass('text-muted').text('Votre identifiant sera votre adresse e-mail.');
            $('#btnSubmit').prop('disabled', false);
        }
    });

    // Validation HTML5 native de Bootstrap pour bloquer l'envoi si des champs sont invalides
    let form = document.getElementById('registerForm');
    form.addEventListener('submit', function(event) {
        if (!form.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }
        form.classList.add('was-validated');
    }, false);
});
</script>
</body>
</html>