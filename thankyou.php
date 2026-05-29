<?php
// thankyou.php
session_start();
require_once 'config/lang.php';

// On récupère le dernier ID de commande généré pour l'afficher
$last_order_id = isset($_SESSION['last_order_id']) ? $_SESSION['last_order_id'] : 'N/A';
?>
<!DOCTYPE html>
<html lang="<?= $current_lang ?>">
<head>
    <meta charset="UTF-8">
    <title><?= __('thankyou_title') ?> - Webshop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php"><i class="fas fa-shopping-bag text-success"></i> Webshop</a>
            
            <div class="dropdown ms-auto">
                <a class="nav-link dropdown-toggle text-white btn btn-sm btn-outline-secondary px-2 text-uppercase" href="#" id="langMenu" data-bs-toggle="dropdown">
                    <i class="fas fa-globe text-muted"></i> <?= $current_lang ?>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="?lang=fr">🇫🇷 Français</a></li>
                    <li><a class="dropdown-item" href="?lang=en">🇬🇧 English</a></li>
                    <li><a class="dropdown-item" href="?lang=de">🇩🇪 Deutsch</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container my-5 py-5 text-center">
        <div class="row justify-content-center">
            <div class="col-md-7">
                <div class="card border-0 shadow-lg p-5 bg-white rounded-3 border-top border-success border-5">
                    
                    <div class="mb-4">
                        <i class="fas fa-check-circle text-success" style="font-size: 5rem;"></i>
                    </div>

                    <h1 class="fw-bold text-dark mb-3"><?= __('thankyou_title') ?></h1>
                    
                    <p class="fs-5 text-muted mb-4">
                        <?= __('thankyou_sub') ?> <strong class="text-primary">#<?= $last_order_id ?></strong>.
                    </p>

                    <div class="alert alert-secondary text-start border-0 py-3 mb-4 small">
                        <i class="fas fa-file-invoice-dollar text-success me-2 fs-5 align-middle"></i>
                        <span><?= __('invoice_generated') ?> <code class="fw-bold">mails_sent/invoice_<?= $last_order_id ?>.html</code>.</span>
                    </div>

                    <div class="d-grid gap-2">
                        <a href="index.php" class="btn btn-success btn-lg fw-bold shadow-sm">
                            <i class="fas fa-shopping-basket me-2"></i> <?= __('back_shop') ?>
                        </a>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>