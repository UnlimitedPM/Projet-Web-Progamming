<?php
// checkout.php
session_start();
require_once 'config/db.php';
require_once 'config/lang.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$total_articles = 0;
if (!empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    $in_clause = implode(',', array_fill(0, count($ids), '?'));
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($in_clause)");
        $stmt->execute($ids);
        $products = $stmt->fetchAll();
        
        foreach ($products as $product) {
            $qty = $_SESSION['cart'][$product['id']];
            $price = $product['price'];
            $discount_percent = $qty; 
            $subtotal = ($price * $qty) * (1 - ($discount_percent / 100));
            $total_articles += $subtotal;
        }
    } catch (PDOException $e) {
        die("Erreur de calcul : " . $e->getMessage());
    }
} else {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="<?= $current_lang ?>">
<head>
    <meta charset="UTF-8">
    <title><?= __('checkout_title') ?> - Webshop</title>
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
                <a class="btn btn-outline-light btn-sm" href="cart.php">
                    <i class="fas fa-arrow-left"></i>
                </a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <h1 class="mb-4"><i class="fas fa-credit-card text-primary"></i> <?= __('checkout_title') ?></h1>

        <form action="actions/process_order.php" method="POST" id="checkoutForm">
            <div class="row">
                
                <div class="col-lg-7 mb-4">
                    <div class="card shadow-sm border-0 p-4 mb-4">
                        <h4 class="mb-3 fw-bold"><i class="fas fa-truck text-success"></i> <?= __('shipping_method_title') ?></h4>
                        
                        <div class="form-check p-3 border rounded mb-2 bg-white shadow-sm">
                            <input class="form-check-input ms-1" type="radio" name="shipping_method" id="dhl" value="DHL Standard" checked>
                            <label class="form-check-label ms-2 fw-bold text-dark" for="dhl">
                                <i class="fas fa-truck text-primary me-2"></i> <?= __('dhl_label') ?>
                            </label>
                        </div>
                        
                        <div class="form-check p-3 border rounded mb-2 bg-white shadow-sm">
                            <input class="form-check-input ms-1" type="radio" name="shipping_method" id="dpd" value="DPD Eco">
                            <label class="form-check-label ms-2 fw-bold text-success" for="dpd">
                                <i class="fas fa-boxes text-success me-2"></i> <?= __('dpd_label') ?>
                            </label>
                        </div>
                        
                        <div class="form-check p-3 border rounded mb-3 bg-white shadow-sm">
                            <input class="form-check-input ms-1" type="radio" name="shipping_method" id="express" value="DHL Express">
                            <label class="form-check-label ms-2 fw-bold text-danger" for="express">
                                <i class="fas fa-bolt text-warning me-2"></i> <?= __('express_label') ?>
                            </label>
                        </div>
                    </div>

                    <div class="card shadow-sm border-0 p-4 border-start border-warning border-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="gdpr" required>
                            <label class="form-check-label text-muted small fw-bold" for="gdpr">
                                <i class="fas fa-shield-alt text-warning me-1"></i> <?= __('gdpr_text') ?>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="card shadow-sm border-0 p-4">
                        <h4 class="mb-4 fw-bold"><i class="fas fa-receipt text-muted"></i> <?= __('summary') ?></h4>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted"><?= __('subtotal_label') ?></span>
                            <span class="fw-bold" id="subtotal-display"><?= number_format($total_articles, 2, ',', ' ') ?> €</span>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                            <span class="text-muted"><?= __('shipping_label') ?></span>
                            <span class="fw-bold text-dark" id="shipping-display">0,00 €</span>
                        </div>

                        <div class="mb-4">
                            <label class="form-label small text-muted fw-bold"><?= __('coupon_label') ?></label>
                            <div class="input-group input-group-sm">
                                <input type="text" class="form-control" id="coupon_code" name="coupon_code" placeholder="<?= __('coupon_placeholder') ?>">
                                <button class="btn btn-secondary" type="button" id="apply_coupon"><?= __('coupon_btn') ?></button>
                            </div>
                            <div id="coupon-message" class="form-text small fw-bold mt-1"></div>
                        </div>
                        
                        <div class="d-flex justify-content-between mb-4">
                            <span class="fs-5 fw-bold text-dark">Total :</span>
                            <span class="fs-3 fw-bold text-danger" id="total-display"><?= number_format($total_articles, 2, ',', ' ') ?> €</span>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg fw-bold shadow-sm">
                                <i class="fas fa-check-circle"></i> <?= __('pay_btn') ?>
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </form>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    $(document).ready(function() {
        let baseArticles = <?= $total_articles ?>;
        let shippingCost = 0;
        let couponDiscount = 0;

        // 1. Fonction globale de mise à jour du prix total affiché
        function recalculateTotal() {
            let finalTotal = baseArticles + shippingCost - couponDiscount;
            if (finalTotal < 0) finalTotal = 0; // Évite les totaux négatifs
            $('#total-display').text(finalTotal.toFixed(2).replace('.', ',') + ' €');
        }

        // 2. Gestion du changement de transporteur
        $('[name="shipping_method"]').on('change', function() {
            let method = $(this).val();
            
            if (method === 'DHL Standard') {
                shippingCost = 0;
                $('#shipping-display').text('0,00 €').removeClass().addClass('fw-bold text-dark');
            } else if (method === 'DPD Eco') {
                shippingCost = -12;
                $('#shipping-display').text('- 12,00 €').removeClass().addClass('fw-bold text-success');
            } else if (method === 'DHL Express') {
                shippingCost = 21;
                $('#shipping-display').text('+ 21,00 €').removeClass().addClass('fw-bold text-danger');
            }
            recalculateTotal();
        });

        // 3. Gestion de l'application du Code Promo (Nouveau & Corrigé)
        $('#apply_coupon').on('click', function() {
            let code = $('#coupon_code').val().trim().toUpperCase();
            let msgDiv = $('#coupon-message');

            if (code === 'PROMO10') {
                couponDiscount = 10.00;
                msgDiv.removeClass('text-danger').addClass('text-success').text('✅ Code appliqué : -10,00 € sur votre commande !');
                // On verrouille le champ pour éviter d'appliquer le code plusieurs fois
                $('#coupon_code').prop('readonly', true);
                $('#apply_coupon').prop('disabled', true);
            } else if (code === '') {
                couponDiscount = 0;
                msgDiv.text('');
            } else {
                couponDiscount = 0;
                msgDiv.removeClass('text-success').addClass('text-danger').text('❌ Code promo invalide.');
            }
            recalculateTotal();
        });
    });
    </script>
</body>
</html>