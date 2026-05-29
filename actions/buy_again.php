<?php
// actions/buy_again.php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['user_id'])) {
    die("Accès refusé.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {
    $old_order_id = (int)$_POST['order_id'];
    $user_id = $_SESSION['user_id'];

    try {
        // 1. Récupération des informations de l'ancienne commande pour cloner le transporteur
        $stmt_old_order = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
        $stmt_old_order->execute([$old_order_id, $user_id]);
        $old_order = $stmt_old_order->fetch();

        if (!$old_order) {
            throw new Exception("Commande introuvable.");
        }

        // 2. Récupération des articles liés à cette ancienne commande
        $stmt_old_items = $pdo->prepare("
            SELECT oi.*, p.name, p.quantity_stock 
            FROM order_items oi
            JOIN products p ON oi.product_id = p.id
            WHERE oi.order_id = ?
        ");
        $stmt_old_items->execute([$old_order_id]);
        $old_items = $stmt_old_items->fetchAll();

        // 3. Début de la transaction sécurisée
        $pdo->beginTransaction();

        // Vérification des stocks physiques restants avant le clonage
        foreach ($old_items as $item) {
            if ($item['quantity_stock'] < $item['quantity']) {
                throw new Exception("Stock insuffisant pour cloner la commande avec l'article : " . $item['name']);
            }
        }

        // 4. Copie de la commande dans la table 'orders'
        $stmt_new_order = $pdo->prepare("INSERT INTO orders (user_id, shipping_method, shipping_cost, total_amount) VALUES (?, ?, ?, ?)");
        $stmt_new_order->execute([
            $user_id,
            $old_order['shipping_method'],
            $old_order['shipping_cost'],
            $old_order['total_amount']
        ]);
        $new_order_id = $pdo->lastInsertId();

        // 5. Copie des articles dans 'order_items' et déduction immédiate des stocks
        $stmt_new_item = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price_at_purchase) VALUES (?, ?, ?, ?)");
        $stmt_update_stock = $pdo->prepare("UPDATE products SET quantity_stock = quantity_stock - ? WHERE id = ?");

        foreach ($old_items as $item) {
            $stmt_new_item->execute([$new_order_id, $item['product_id'], $item['quantity'], $item['price_at_purchase']]);
            $stmt_update_stock->execute([$item['quantity'], $item['product_id']]);
        }

        // Tout s'est bien passé, on valide en BDD !
        $pdo->commit();

        // =========================================================================
        // 6. RÉGÉNÉRATION AUTOMATIQUE DE L'E-MAIL DE FACTURE HTML (Exigence Étape 15.4)
        // =========================================================================
        $to_email = $_SESSION['user_email'];
        
        $email_html = "
        <div style='font-family: Arial, sans-serif; color: #333; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #e2e8f0; border-radius: 8px;'>
            <div style='background-color: #2b6cb0; color: white; padding: 15px; text-align: center; border-radius: 6px 6px 0 0;'>
                <h2 style='margin: 0;'>Achat Instantané Réussi !</h2>
                <p style='margin: 5px 0 0; font-size: 14px;'>Nouvelle facture générée via l'option 1-Click Buy</p>
            </div>
            <div style='padding: 20px;'>
                <p><strong>Nouvelle commande :</strong> #{$new_order_id} <em>(Dupliquée de la commande #{$old_order_id})</em></p>
                <p><strong>Date d'achat :</strong> " . date('d/m/Y H:i') . "</p>
                <hr style='border: 0; border-top: 1px solid #e2e8f0; margin: 20px 0;'>
                
                <table style='width: 100%; border-collapse: collapse; text-align: left;'>
                    <thead>
                        <tr style='border-bottom: 2px solid #e2e8f0;'>
                            <th style='padding: 8px 0;'>Article</th>
                            <th style='text-align: center; padding: 8px 0;'>Quantité</th>
                            <th style='text-align: right; padding: 8px 0;'>Prix cumulé</th>
                        </tr>
                    </thead>
                    <tbody>";
                    
        foreach ($old_items as $item) {
            $email_html .= "
                        <tr style='border-bottom: 1px solid #edf2f7;'>
                            <td style='padding: 10px 0;'>" . htmlspecialchars($item['name']) . "</td>
                            <td style='text-align: center; padding: 10px 0;'>{$item['quantity']}</td>
                            <td style='text-align: right; padding: 10px 0;'>" . number_format($item['price_at_purchase'] * $item['quantity'], 2, ',', ' ') . " €</td>
                        </tr>";
        }

        $email_html .= "
                    </tbody>
                </table>
                
                <div style='margin-top: 20px; background-color: #f7fafc; padding: 15px; border-radius: 6px;'>
                    <div style='display: flex; justify-content: space-between; margin-bottom: 8px;'>
                        <span>Frais de livraison ({$old_order['shipping_method']}) :</span>
                        <strong>" . number_format($old_order['shipping_cost'], 2, ',', ' ') . " €</strong>
                    </div>
                    <div style='display: flex; justify-content: space-between; font-size: 18px; margin-top: 10px; border-top: 2px solid #e2e8f0; padding-top: 10px; color: #b7791f;'>
                        <span><strong>Montant Total Payé :</strong></span>
                        <strong>" . number_format($old_order['total_amount'], 2, ',', ' ') . " €</strong>
                    </div>
                </div>
            </div>
        </div>";

        // Sauvegarde de la facture dupliquée
        if (!is_dir('../mails_sent')) {
            mkdir('../mails_sent', 0777, true);
        }
        file_put_contents('../mails_sent/invoice_' . $new_order_id . '_1click.html', $email_html);

        // Succès : Alerte et rechargement de l'historique mis à jour
        echo "<script>
                alert('Commande #{$new_order_id} passée instantanément avec succès en un seul clic !');
                window.location.href='../orders_history.php';
              </script>";
        exit();

    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        echo "<script>alert('Erreur lors du rachat automatique : " . $e->getMessage() . "'); window.location.href='../orders_history.php';</script>";
        exit();
    }
}