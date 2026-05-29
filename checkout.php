<?php
// checkout.php
session_start();
require_once 'config/db.php';

// Sécurité : Si le panier est vide, impossible de commander, on redirige vers l'index
if (empty($_SESSION['cart'])) {
    header('Location: index.php');
    exit();
}

// Calcul du sous-total du panier (exactement comme dans cart.php)
$subtotal_panier = 0;
$ids = array_keys($_SESSION['cart']);
$in_clause = implode(',', array_fill(0, count($ids), '?'));

try {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($in_clause)");
    $stmt->execute($ids);
    $products = $stmt->fetchAll();
    
    foreach ($products as $product) {
        $qty = $_SESSION['cart'][$product['id']];
        $price = $product['price'];
        $discount_percent = $qty; // Règle : remise = quantité
        $discount_amount = ($price * $qty) * ($discount_percent / 100);
        $subtotal_panier += ($price * $qty) - $discount_amount;
    }
} catch (PDOException $e) {
    die("Erreur de base de données : " . $e->getMessage());
}

// Définition des tarifs de livraison de base (Exigence Étape 13.2)
$dhl_base = 15.00;
$shipping_rates = [
    'DHL' => $dhl_base,
    'DPD' => $dhl_base - 12.00,       // 12€ moins cher que DHL (soit 3€)
    'DHL Express' => $dhl_base + 21.00 // Surcharge de +21€ (soit 36€)
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Validation de la commande - Webshop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container my-5">
        <h1 class="mb-5 text-center"><i class="fas fa-cash-register text-success"></i> Finalisation de la commande</h1>

        <div class="row">
            <div class="col-md-7 mb-4">
                <div class="card shadow-sm border-0 p-4 mb-4">
                    <h4 class="mb-4 fw-bold"><i class="fas fa-truck"></i> Mode de livraison</h4>
                    
                    <form id="checkoutForm" action="actions/process_order.php" method="POST">
                        
                        <div class="form-check p-3 border rounded mb-3 bg-white shadow-sm">
                            <input class="form-check-input ms-1 btn-shipping" type="radio" name="shipping_method" id="ship_dhl" value="DHL" data-cost="<?= $shipping_rates['DHL'] ?>" checked>
                            <label class="form-check-label ms-3" for="ship_dhl">
                                <strong class="text-dark">DHL Standard</strong> - <?= number_format($shipping_rates['DHL'], 2) ?> €
                            </label>
                        </div>

                        <div class="form-check p-3 border rounded mb-3 bg-white shadow-sm">
                            <input class="form-check-input ms-1 btn-shipping" type="radio" name="shipping_method" id="ship_dpd" value="DPD" data-cost="<?= $shipping_rates['DPD'] ?>">
                            <label class="form-check-label ms-3" for="ship_dpd">
                                <strong class="text-dark">DPD Éco</strong> (12€ moins cher que DHL) - <?= number_format($shipping_rates['DPD'], 2) ?> €
                            </label>
                        </div>

                        <div class="form-check p-3 border rounded mb-4 bg-white shadow-sm">
                            <input class="form-check-input ms-1 btn-shipping" type="radio" name="shipping_method" id="ship_express" value="DHL Express" data-cost="<?= $shipping_rates['DHL Express'] ?>">
                            <label class="form-check-label ms-3" for="ship_express">
                                <strong class="text-dark">DHL Express</strong> (Surcharge +21€) - <?= number_format($shipping_rates['DHL Express'], 2) ?> €
                            </label>
                        </div>

                        <div class="form-check p-3 border border-warning rounded mb-4 bg-warning bg-opacity-10">
                            <input class="form-check-input ms-1" type="checkbox" id="data_privacy" required>
                            <label class="form-check-label ms-3 text-dark small" for="data_privacy">
                                J'accepte les conditions générales de vente et je confirme que mes données personnelles et de connexion sont traitées conformément à la politique de protection des données du site. <strong>(Obligatoire)</strong>
                            </label>
                        </div>

                        <input type="hidden" id="applied_coupon" name="coupon_code" value="">

                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg fw-bold shadow">
                                <i class="fas fa-lock"></i> Payer et valider ma commande
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-md-5">
                <div class="card shadow-sm border-0 p-4">
                    <h4 class="mb-4 fw-bold"><i class="fas fa-receipt"></i> Total à régler</h4>
                    
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Sous-total articles :</span>
                        <span class="fw-bold"><?= number_format($subtotal_panier, 2, ',', ' ') ?> €</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Frais de livraison :</span>
                        <span id="shipping_cost_display" class="fw-bold"><?= number_format($shipping_rates['DHL'], 2, ',', ' ') ?> €</span>
                    </div>

                    <div class="d-flex justify-content-between mb-2 d-none text-success fw-bold" id="coupon_row">
                        <span>Code Promo (<span id="coupon_name_display"></span>) :</span>
                        <span>- <span id="coupon_amount_display">0,00</span> €</span>
                    </div>

                    <hr>

                    <div class="d-flex justify-content-between mb-4">
                        <span class="fs-5 text-dark fw-bold">Montant Total :</span>
                        <span id="total_amount_display" class="fs-3 text-danger fw-bold" data-base-total="<?= $subtotal_panier ?>"><?= number_format($subtotal_panier + $shipping_rates['DHL'], 2, ',', ' ') ?> €</span>
                    </div>

                    <div class="input-group mb-2">
                        <input type="text" id="coupon_input" class="form-control" placeholder="Entrez un code (Ex: PROMO10)">
                        <button class="btn btn-outline-secondary" type="button" id="btn_apply_coupon">Appliquer</button>
                    </div>
                    <div id="coupon_feedback" class="small"></div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
    $(document).ready(function() {
        let baseSubtotal = parseFloat($('#total_amount_display').data('base-total'));
        let currentShipping = parseFloat($('.btn-shipping:checked').data('cost'));
        let couponDiscount = 0;

        // Fonction globale de calcul de l'affichage du prix total
        function recalculateTotal() {
            let total = baseSubtotal + currentShipping - couponDiscount;
            if (total < 0) total = 0; // Sécurité pas de prix négatif
            
            $('#shipping_cost_display').text(currentShipping.toFixed(2).replace('.', ',') + ' €');
            $('#total_amount_display').text(total.toFixed(2).replace('.', ',') + ' €');
        }

        // 1. ÉCOUTEUR CHANGEMENT DE MODE DE LIVRAISON (Mise à jour en temps réel)
        $('.btn-shipping').on('change', function() {
            currentShipping = parseFloat($(this).data('cost'));
            recalculateTotal();
        });

        // 2. LOGIQUE DU CODE PROMO / COUPONS (Bonus Étape 13)
        $('#btn_apply_coupon').on('click', function() {
            let code = $('#coupon_input').val().trim().toUpperCase();
            let feedback = $('#coupon_feedback');
            
            feedback.removeClass('text-success text-danger');

            // On simule un code promo "PROMO10" qui offre 10€ de remise fixe
            if (code === 'PROMO10') {
                couponDiscount = 10.00;
                $('#applied_coupon').val(code); // Enregistre le code pour le formulaire
                
                $('#coupon_name_display').text(code);
                $('#coupon_amount_display').text(couponDiscount.toFixed(2).replace('.', ','));
                $('#coupon_row').removeClass('d-none');
                
                feedback.addClass('text-success').text('✔️ Code promo appliqué avec succès (-10,00 €) !');
                recalculateTotal();
            } else if (code === '') {
                feedback.addClass('text-danger').text('Veuillez saisir un code.');
            } else {
                feedback.addClass('text-danger').text('❌ Code promo invalide.');
            }
        });
    });
    </script>
</body>
</html>