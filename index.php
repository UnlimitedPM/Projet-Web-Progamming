<?php
// index.php

// On inclut le fichier de connexion créé juste avant
require_once 'config/db.php';

try {
    // Test : On récupère les 9 produits de la base de données
    $stmt = $pdo->query("SELECT id, name, price, quantity_stock FROM products");
    $products = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Erreur lors de la récupération des produits : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Test Webshop Connexion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container my-5">
        <h1 class="mb-4 text-center">Bienvenue sur le Webshop 🚀</h1>
        <p class="text-muted text-center">Si cette page s'affiche sans erreur, ta connexion PHP <-> MySQL fonctionne parfaitement !</p>
        
        <h2 class="mt-5 mb-3">Liste des articles en BDD :</h2>
        <div class="row g-3">
            <?php foreach ($products as $product): ?>
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                            <p class="card-text text-danger fw-bold"><?= number_format($product['price'], 2, ',', ' ') ?> €</p>
                            <p class="card-text text-muted">Stock : <?= $product['quantity_stock'] ?> unités</p>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

</body>
</html>