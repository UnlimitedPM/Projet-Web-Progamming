<?php
// actions/process_order.php
session_start();
require_once '../config/db.php';

// 1. VÉRIFICATION DE SÉCURITÉ : L'utilisateur doit être connecté
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Vous devez être connecté pour passer une commande.'); window.location.href='../login.php';</script>";
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_SESSION['cart'])) {
    
    $user_id = $_SESSION['user_id'];
    $shipping_method = isset($_POST['shipping_method']) ? $_POST['shipping_method'] : 'DHL Standard';
    $coupon_code = isset($_POST['coupon_code']) ? trim($_POST['coupon_code']) : '';

    // Définition des coûts de livraison synchronisée avec checkout.php (MàJ)
    $dhl_base = 15.00;
    $shipping_rates = [
        'DHL Standard' => $dhl_base,
        'DPD Eco'       => $dhl_base - 12.00, // Réduction de 12€ (Tarif : 3€)
        'DHL Express'   => $dhl_base + 21.00  // Surcharge de +21€ (Tarif : 36€)
    ];
    
    // Sécurité de secours au cas où la clé n'existe pas
    $shipping_cost = isset($shipping_rates[$shipping_method]) ? $shipping_rates[$shipping_method] : $dhl_base;

    try {
        // Début d'une TRANSACTION SQL
        $pdo->beginTransaction();

        // 2. CALCUL DU TOTAL ET RÉCUPÉRATION DES PRODUITS
        $subtotal_panier = 0;
        $products_data = [];
        
        $ids = array_keys($_SESSION['cart']);
        $in_clause = implode(',', array_fill(0, count($ids), '?'));
        
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($in_clause)");
        $stmt->execute($ids);
        $db_products = $stmt->fetchAll();

        foreach ($db_products as $product) {
            $id = $product['id'];
            $qty_bought = $_SESSION['cart'][$id];
            
            // Vérification du stock disponible
            if ($product['quantity_stock'] < $qty_bought) {
                throw new Exception("Désolé, le produit '" . $product['name'] . "' n'a pas assez de stock.");
            }

            $price = $product['price'];
            $discount_percent = $qty_bought; // Règle : remise = quantité
            $discount_amount = ($price * $qty_bought) * ($discount_percent / 100);
            $final_item_price = ($price * $qty_bought) - $discount_amount;
            
            $subtotal_panier += $final_item_price;

            $products_data[] = [
                'id' => $id,
                'name' => $product['name'],
                'qty' => $qty_bought,
                'price_unit' => $price,
                'final_price' => $final_item_price / $qty_bought
            ];
        }

        // Application du coupon bonus (PROMO10 = -10€)
        $discount_coupon = 0;
        if ($coupon_code === 'PROMO10') {
            $discount_coupon = 10.00;
        }

        $total_amount = $subtotal_panier + $shipping_cost - $discount_coupon;
        if ($total_amount < 0) $total_amount = 0;

        // 3. INSERTION DANS LA TABLE ORDERS
        $stmt_order = $pdo->prepare("INSERT INTO orders (user_id, shipping_method, shipping_cost, total_amount) VALUES (?, ?, ?, ?)");
        $stmt_order->execute([$user_id, $shipping_method, $shipping_cost, $total_amount]);
        
        // Numéro de commande unique généré par MySQL
        $order_id = $pdo->lastInsertId();

        // 4. INSERTION DES ARTICLES AND MISE À JUOR DU STOCK
        $stmt_item = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price_at_purchase) VALUES (?, ?, ?, ?)");
        $stmt_update_stock = $pdo->prepare("UPDATE products SET quantity_stock = quantity_stock - ? WHERE id = ?");

        foreach ($products_data as $item) {
            $stmt_item->execute([$order_id, $item['id'], $item['qty'], $item['final_price']]);
            $stmt_update_stock->execute([$item['qty'], $item['id']]);
        }

        // Si tout s'est bien passé, on valide la transaction
        $pdo->commit();

        // 5. CRÉATION DE L'E-MAIL DE FACTURE HTML
        $to_email = $_SESSION['user_email'];
        
        $email_html = "
        <div style='font-family: Arial, sans-serif; color: #333; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e2e8f0; border-radius: 8px;'>
            <div style='background-color: #2f855a; color: white; padding: 15px; text-align: center; border-radius: 6px 6px 0 0;'>
                <h2 style='margin: 0;'>Merci pour votre achat !</h2>
                <p style='margin: 5px 0 0; font-size: 14px;'>Facture officielle de votre commande</p>
            </div>
            <div style='padding: 20px;'>
                <p><strong>Numéro de commande :</strong> #{$order_id}</p>
                <p><strong>Date :</strong> " . date('d/m/Y H:i') . "</p>
                <hr style='border: 0; border-top: 1px solid #e2e8f0; margin: 20px 0;'>
                
                <table style='width: 100%; border-collapse: collapse; text-align: left;'>
                    <thead>
                        <tr style='border-bottom: 2px solid #e2e8f0;'>
                            <th style='padding: 8px 0;'>Article</th>
                            <th style='text-align: center; padding: 8px 0;'>Quantité</th>
                            <th style='text-align: right; padding: 8px 0;'>Prix</th>
                        </tr>
                    </thead>
                    <tbody>";
                    
        foreach ($products_data as $item) {
            $email_html .= "
                        <tr style='border-bottom: 1px solid #edf2f7;'>
                            <td style='padding: 10px 0;'>" . htmlspecialchars($item['name']) . "</td>
                            <td style='text-align: center; padding: 10px 0;'>{$item['qty']}</td>
                            <td style='text-align: right; padding: 10px 0;'>" . number_format($item['final_price'] * $item['qty'], 2, ',', ' ') . " €</td>
                        </tr>";
        }

        $email_html .= "
                    </tbody>
                </table>
                
                <div style='margin-top: 20px; background-color: #f7fafc; padding: 15px; border-radius: 6px;'>
                    <div style='display: flex; justify-content: space-between; margin-bottom: 8px;'>
                        <span>Mode de livraison ({$shipping_method}) :</span>
                        <strong>" . number_format($shipping_cost, 2, ',', ' ') . " €</strong>
                    </div>";
        if ($discount_coupon > 0) {
            $email_html .= "
                    <div style='display: flex; justify-content: space-between; margin-bottom: 8px; color: #38a169;'>
                        <span>Code Promo ({$coupon_code}) :</span>
                        <strong>- " . number_format($discount_coupon, 2, ',', ' ') . " €</strong>
                    </div>";
        }
        $email_html .= "
                    <div style='display: flex; justify-content: space-between; font-size: 18px; margin-top: 10px; border-top: 2px solid #e2e8f0; padding-top: 10px; color: #c53030;'>
                        <span><strong>Montant Total :</strong></span>
                        <strong>" . number_format($total_amount, 2, ',', ' ') . " €</strong>
                    </div>
                </div>
            </div>
        </div>";

        if (!is_dir('../mails_sent')) {
            mkdir('../mails_sent', 0777, true);
        }
        $filename = '../mails_sent/invoice_' . $order_id . '.html';
        file_put_contents($filename, $email_html);

        // 6. VIDER LE PANIER APRÈS LE PAIEMENT
        unset($_SESSION['cart']);

        $_SESSION['last_order_id'] = $order_id;
        header('Location: ../thankyou.php');
        exit();

    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        echo "<script>alert('Erreur lors de la commande : " . $e->getMessage() . "'); window.location.href='../cart.php';</script>";
        exit();
    }

} else {
    header('Location: ../index.php');
    exit();
}