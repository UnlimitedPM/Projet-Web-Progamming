<?php
// orders_history.php
session_start();
require_once 'config/db.php';
// Inclusion indispensable du dictionnaire de langues
require_once 'config/lang.php';

// Sécurité : l'utilisateur doit être connecté pour voir son historique
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

try {
    // Récupération de toutes les commandes passées par cet utilisateur
    $stmt_orders = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC");
    $stmt_orders->execute([$user_id]);
    $orders = $stmt_orders->fetchAll();
} catch (PDOException $e) {
    die("Erreur de récupération de l'historique : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="<?= $current_lang ?>">
<head>
    <meta charset="UTF-8">
    <title><?= __('history_title') ?> - Webshop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php"><i class="fas fa-shopping-bag text-success"></i> Webshop</a>
            
            <div class="ms-auto d-flex align-items-center">
                <div class="dropdown me-3">
                    <a class="nav-link dropdown-toggle text-white btn btn-sm btn-outline-secondary px-2 text-uppercase" href="#" id="langMenu" data-bs-toggle="dropdown">
                        <i class="fas fa-globe text-muted"></i> <?= $current_lang ?>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="?lang=fr">🇫🇷 Français</a></li>
                        <li><a class="dropdown-item" href="?lang=en">🇬🇧 English</a></li>
                        <li><a class="dropdown-item" href="?lang=de">🇩🇪 Deutsch</a></li>
                    </ul>
                </div>

                <a class="btn btn-outline-light btn-sm" href="index.php">
                    <i class="fas fa-arrow-left"></i>
                </a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <h1 class="mb-4"><i class="fas fa-history text-primary"></i> <?= __('history_title') ?></h1>

        <?php if (empty($orders)): ?>
            <div class="alert alert-info text-center py-4" role="alert">
                <i class="fas fa-box-open fs-2 d-block mb-2 text-muted"></i>
                <?= __('history_empty') ?>
            </div>
        <?php else: ?>
            <div class="row">
                <div class="col-12">
                    <?php foreach ($orders as $order): ?>
                        <div class="card shadow-sm border-0 mb-3">
                            <div class="card-body d-flex flex-column flex-md-row justify-content-between align-items-md-center p-4">
                                
                                <div>
                                    <h5 class="fw-bold text-dark mb-1"><?= __('order_number') ?> #<?= $order['id'] ?></h5>
                                    <p class="text-muted small mb-1">
                                        <i class="fas fa-calendar-alt"></i> <?= __('order_date') ?> : <?= date('d/m/Y H:i', strtotime($order['order_date'])) ?>
                                    </p>
                                    <p class="text-muted small mb-0">
                                        <i class="fas fa-shipping-fast"></i> <?= __('order_shipping') ?> : <strong><?= htmlspecialchars($order['shipping_method']) ?></strong>
                                    </p>
                                </div>

                                <div class="my-3 my-md-0">
                                    <span class="text-muted small d-block"><?= __('order_paid') ?></span>
                                    <span class="fs-4 fw-bold text-danger"><?= number_format($order['total_amount'], 2, ',', ' ') ?> €</span>
                                </div>

                                <div>
                                    <form action="actions/buy_again.php" method="POST">
                                        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                                        <button type="submit" class="btn btn-success fw-bold shadow-sm">
                                            <i class="fas fa-redo"></i> <?= __('reorder_btn') ?>
                                        </button>
                                    </form>
                                </div>

                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>