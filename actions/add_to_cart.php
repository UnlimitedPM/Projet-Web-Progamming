<?php
// actions/add_to_cart.php
session_start();

$response = ['total_items' => 0];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id']) && isset($_POST['qty'])) {
    $product_id = (int)$_POST['product_id'];
    $qty = (int)$_POST['qty'];

    // Sécurité de base pour éviter les quantités bizarres ou négatives (Exigence Étape 12.7)
    if ($qty < 1) {
        $qty = 1;
    }

    // Si le panier n'existe pas encore dans la session, on le crée sous forme de tableau
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Si l'article est déjà présent, on cumule la quantité, sinon on l'ajoute
    if (isset($_SESSION['cart'][$product_id])) {
        $_SESSION['cart'][$product_id] += $qty;
    } else {
        $_SESSION['cart'][$product_id] = $qty;
    }

    // Calcul du nombre total d'articles présents dans le panier pour le badge
    foreach ($_SESSION['cart'] as $item_qty) {
        $response['total_items'] += $item_qty;
    }
}

// On renvoie la réponse au script jQuery de l'index
header('Content-Type: application/json');
echo json_encode($response);