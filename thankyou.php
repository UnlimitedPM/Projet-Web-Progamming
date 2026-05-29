<?php
// thankyou.php
session_start();
if (!isset($_SESSION['last_order_id'])) {
    header('Location: index.php');
    exit();
}
$order_id = $_SESSION['last_order_id'];
// On nettoie la variable pour éviter d'actualiser la page indéfiniment
unset($_SESSION['last_order_id']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Merci pour votre commande ! - Webshop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container my-5 text-center">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card shadow p-5 border-0 rounded-3">
                    <div class="card-body">
                        <i class="fas fa-check-circle text-success fs-1 mb-4" style="font-size: 4rem !important;"></i>
                        <h1 class="fw-bold text-dark mb-3">Commande validée avec succès !</h1>
                        <p class="fs-5 text-muted">Merci pour votre confiance. Votre commande porte le numéro unique : <strong>#<?= $order_id ?></strong></p>
                        
                        <div class="alert alert-info my-4" role="alert">
                            <i class="fas fa-envelope-open-text"></i> Un e-mail de facture au format HTML professionnel vient de vous être envoyé. 
                            <br><small>Vous pouvez consulter le rendu du mail dans le dossier <code>mails_sent/invoice_<?= $order_id ?>.html</code> à la racine de votre projet.</small>
                        </div>

                        <div class="d-grid gap-2 d-sm-flex justify-content-sm-center mt-4">
                            <a href="index.php" class="btn btn-primary btn-lg px-4 gap-3"><i class="fas fa-shopping-basket"></i> Continuer mes achats</a>
                            <a href="orders_history.php" class="btn btn-outline-secondary btn-lg px-4"><i class="fas fa-history"></i> Voir mes commandes</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>