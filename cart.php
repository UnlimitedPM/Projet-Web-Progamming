<?php
// cart.php
session_start();
require_once 'config/db.php';

// 1. GESTION DES ACTIONS SUR LE PANIER (Mise à jour et Suppression)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Action de mise à jour de la quantité
    if (isset($_POST['action']) && $_POST['action'] === 'update' && isset($_POST['product_id']) && isset($_POST['qty'])) {
        $p_id = (int)$_POST['product_id'];
        $qty = (int)$_POST['qty'];
        
        if ($qty <= 0) {
            unset($_SESSION['cart'][$p_id]); // Si quantité <= 0, on supprime l'article (Exigence Étape 12.6)
        } else {
            $_SESSION['cart'][$p_id] = $qty; // Sinon on met à jour
        }
        header('Location: cart.php');
        exit();
    }
    
    // Action de suppression directe avec le bouton X (Exigence Étape 12.6)
    if (isset($_POST['action']) && $_POST['action'] === 'delete' && isset($_POST['product_id'])) {
        $p_id = (int)$_POST['product_id'];
        unset($_SESSION['cart'][$p_id]);
        header('Location: cart.php');
        exit();
    }
}

// 2. RÉCUPÉRATION DES PRODUITS DU PANIER DEPUIS LA BDD
$cart_items = [];
$total_global = 0;

if (!empty($_SESSION['cart'])) {
    // On crée une liste d'IDs (ex: 1, 3, 4) pour la requête SQL
    $ids = array_keys($_SESSION['cart']);
    $in_clause = implode(',', array_fill(0, count($ids), '?'));
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($in_clause)");
        $stmt->execute($ids);
        $products = $stmt->fetchAll();
        
        foreach ($products as $product) {
            $id = $product['id'];
            $quantity = $_SESSION['cart'][$id];
            $price = $product['price'];
            
            // --- LOGIQUE DE CALCUL DES REMISES (Exigence Étape 12.4) ---
            // Le pourcentage de réduction est égal à la quantité (Ex: 8 articles = 8%, 16 articles = 16%)
            $discount_percent = $quantity; 
            $discount_amount = ($price * $quantity) * ($discount_percent / 100);
            $subtotal_avec_remise = ($price * $quantity) - $discount_amount;
            
            $total_global += $subtotal_avec_remise;
            
            // On stocke les infos calculées pour l'affichage
            $cart_items[] = [
                'id' => $id,
                'name' => $product['name'],
                'price' => $price,
                'quantity' => $quantity,
                'discount_percent' => $discount_percent,
                'subtotal' => $subtotal_avec_remise
            ];
        }
    } catch (PDOException $e) {
        die("Erreur panier : " . $e->getMessage());
    }
}

// Calcul du nombre total d'éléments pour la navbar
$cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $qty) {
        $cart_count += $qty;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Panier - Webshop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php"><i class="fas fa-shopping-bag text-success"></i> Webshop</a>
            <div class="ms-auto">
                <a class="btn btn-outline-light btn-sm" href="index.php">
                    <i class="fas fa-arrow-left"></i> Retour à la boutique
                </a>
            </div>
        </div>
    </nav>

    <div class="container my-5">
        <h1 class="mb-4"><i class="fas fa-shopping-cart text-primary"></i> Votre Panier</h1>

        <?php if (empty($cart_items)): ?>
            <div class="alert alert-info text-center py-5" role="alert">
                <i class="fas fa-folder-open fs-1 d-block mb-3 text-muted"></i>
                <h4>Votre panier est actuellement vide.</h4>
                <p class="text-muted">Retournez sur la boutique pour ajouter des articles de test !</p>
                <a href="index.php" class="btn btn-primary mt-2"><i class="fas fa-shopping-basket"></i> Voir les produits</a>
            </div>
        <?php else: ?>
            <div class="row">
                <div class="col-lg-8 mb-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-0">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">Article</th>
                                        <th class="text-center">Prix Unitaire</th>
                                        <th class="text-center" style="width: 150px;">Quantité</th>
                                        <th class="text-center">Remise</th>
                                        <th class="text-end pe-3">Sous-total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($cart_items as $item): ?>
                                        <tr>
                                            <td class="ps-3 fw-bold text-dark">
                                                <?= htmlspecialchars($item['name']) ?>
                                            </td>
                                            <td class="text-center">
                                                <?= number_format($item['price'], 2, ',', ' ') ?> €
                                            </td>
                                            <td class="text-center">
                                                <form action="cart.php" method="POST" class="d-flex align-items-center">
                                                    <input type="hidden" name="action" value="update">
                                                    <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                                                    <input type="number" name="qty" class="form-control form-control-sm text-center" 
                                                           value="<?= $item['quantity'] ?>" min="0" onchange="this.form.submit()">
                                                </form>
                                            </td>
                                            <td class="text-center text-success fw-bold">
                                                - <?= $item['discount_percent'] ?> %
                                            </td>
                                            <td class="text-end pe-3 fw-bold">
                                                <?= number_format($item['subtotal'], 2, ',', ' ') ?> €
                                                
                                                <form action="cart.php" method="POST" class="d-inline ms-2">
                                                    <input type="hidden" name="action" value="delete">
                                                    <input type="hidden" name="product_id" value="<?= $item['id'] ?>">
                                                    <button type="submit" class="btn btn-link text-danger p-0" title="Supprimer l'article">
                                                        <i class="fas fa-times-circle fs-5"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4">
                            <h4 class="card-title fw-bold mb-4">Résumé</h4>
                            
                            <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                                <span class="text-muted">Nombre d'articles :</span>
                                <span class="fw-bold"><?= $cart_count ?></span>
                            </div>
                            
                            <div class="d-flex justify-content-between mb-4">
                                <span class="fs-5 text-dark fw-bold">Total Général :</span>
                                <span class="fs-4 text-danger fw-bold"><?= number_format($total_global, 2, ',', ' ') ?> €</span>
                            </div>
                            
                            <div class="alert alert-success small mb-4 text-center">
                                [cite_start]<i class="fas fa-tags"></i> Règle appliquée : Vos remises augmentent automatiquement à chaque unité ajoutée ! [cite: 33]
                            </div>

                            <div class="d-grid gap-2">
                                <a href="checkout.php" class="btn btn-primary btn-lg fw-bold">
                                    <i class="fas fa-credit-card"></i> Passer à la commande
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

</body>
</html>