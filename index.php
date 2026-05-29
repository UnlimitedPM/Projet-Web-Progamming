<?php
// index.php
session_start();
require_once 'config/db.php';
require_once 'config/lang.php';

$is_logged_in = isset($_SESSION['user_id']);
$user_email = $is_logged_in ? $_SESSION['user_email'] : '';
$last_login_string = "Première connexion";

if ($is_logged_in) {
    try {
        $stmt_login = $pdo->prepare("SELECT login_date FROM login_history WHERE user_id = ? ORDER BY id DESC LIMIT 1 OFFSET 1");
        $stmt_login->execute([$_SESSION['user_id']]);
        $last_login = $stmt_login->fetch();
        if ($last_login) {
            $last_login_string = date('d/m/Y à H:i', strtotime($last_login['login_date']));
        } else {
            $last_login_string = date('d/m/Y à H:i'); 
        }
    } catch (PDOException $e) {
        // Ignorer
    }
}

try {
    $stmt_products = $pdo->query("SELECT * FROM products");
    $products = $stmt_products->fetchAll();
} catch (PDOException $e) {
    die("Erreur de récupération des articles : " . $e->getMessage());
}

$cart_count = 0;
if (isset($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $qty) {
        $cart_count += $qty;
    }
}
?>
<!DOCTYPE html>
<html lang="<?= $current_lang ?>">
<head>
    <meta charset="UTF-8">
    <title>Boutique - Webshop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        /* Chrome, Safari, Edge, Opera */
        .qty-input::-webkit-outer-spin-button,
        .qty-input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* Firefox */
        .qty-input[type=number] {
            -moz-appearance: textfield;
        }
    </style>
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="index.php"><i class="fas fa-shopping-bag text-success"></i> Webshop</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    
                    <li class="nav-item dropdown me-3">
                        <a class="nav-link dropdown-toggle text-white btn btn-sm btn-outline-secondary px-2 text-uppercase" href="#" id="langMenu" data-bs-toggle="dropdown">
                            <i class="fas fa-globe text-muted"></i> <?= $current_lang ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="index.php?lang=fr">🇫🇷 Français</a></li>
                            <li><a class="dropdown-item" href="index.php?lang=en">🇬🇧 English</a></li>
                            <li><a class="dropdown-item" href="index.php?lang=de">🇩🇪 Deutsch</a></li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <span class="navbar-text text-muted me-3">
                            <i class="fas fa-users text-info"></i> <?= __('online_users') ?> : <span id="online-counter" class="fw-bold text-white">1</span>
                        </span>
                    </li>

                    <li class="nav-item me-3">
                        <a class="nav-link position-relative text-white fs-5" href="cart.php" title="<?= __('cart') ?>">
                            <i class="fas fa-shopping-cart"></i>
                            <span id="cart-badge" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger <?= $cart_count == 0 ? 'd-none' : '' ?>">
                                <?= $cart_count ?>
                            </span>
                        </a>
                    </li>

                    <?php if ($is_logged_in): ?>
                        <li class="nav-item dropdown">
                            <a class="btn btn-outline-light dropdown-toggle btn-sm" href="#" id="userMenu" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle"></i> <?= htmlspecialchars($user_email) ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="orders_history.php"><i class="fas fa-history"></i> <?= __('history') ?></a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="actions/logout.php"><i class="fas fa-sign-out-alt"></i> <?= __('logout') ?></a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="btn btn-success btn-sm px-3" href="login.php"><i class="fas fa-sign-in-alt"></i> <?= __('login') ?></a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <?php if ($is_logged_in): ?>
        <div class="bg-white border-bottom py-3">
            <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
                <a href="orders_history.php" class="btn btn-outline-primary btn-sm fw-bold">
                    <i class="fas fa-history text-warning"></i> <?= __('history') ?>
                </a>
                <span class="text-muted small text-center text-sm-end">
                    <i class="fas fa-hand-sparkles text-warning"></i> <?= __('welcome') ?> <strong><?= htmlspecialchars($user_email) ?></strong>. 
                    <br class="d-sm-none"> <?= __('last_login') ?> : <span class="text-dark fw-bold"><?= $last_login_string ?></span>
                </span>
            </div>
        </div>
    <?php endif; ?>

    <div class="container mt-4">
        <div id="shopCarousel" class="carousel slide shadow rounded overflow-hidden mb-5" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#shopCarousel" data-bs-slide-to="0" class="active"></button>
                <button type="button" data-bs-target="#shopCarousel" data-bs-slide-to="1"></button>
                <button type="button" data-bs-target="#shopCarousel" data-bs-slide-to="2"></button>
            </div>
            <div class="carousel-inner" style="max-height: 350px;">
                <div class="carousel-item active">
                    <img src="https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?auto=format&fit=crop&w=1200&q=80" class="d-block w-100" alt="Promo">
                </div>
                <div class="carousel-item">
                    <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=80" class="d-block w-100" alt="Tech">
                </div>
                <div class="carousel-item">
                    <img src="https://images.unsplash.com/photo-1542751371-adc38448a05e?auto=format&fit=crop&w=1200&q=80" class="d-block w-100" alt="Gaming">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#shopCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#shopCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>

        <h2 class="mb-4"><i class="fas fa-th-large text-primary"></i> <?= __('our_products') ?></h2>
        <div class="row row-cols-1 row-cols-md-3 g-4 mb-5">
            <?php foreach ($products as $product): ?>
                <div class="col">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body">
                            <h5 class="card-title fw-bold"><?= htmlspecialchars(get_product_name($product)) ?></h5>
                            <p class="card-text text-danger fs-5 fw-bold mb-1"><?= number_format($product['price'], 2, ',', ' ') ?> €</p>
                            <p class="text-muted small mb-3"><?= __('stock') ?> : <?= $product['quantity_stock'] ?> unités</p>
                            
                            <div class="input-group mb-3" style="max-width: 140px;">
                                <button class="btn btn-outline-secondary btn-minus" type="button">-</button>
                                <input type="number" class="form-control text-center qty-input" value="1" min="1" max="<?= $product['quantity_stock'] ?>">
                                <button class="btn btn-outline-secondary btn-plus" type="button">+</button>
                            </div>

                            <button class="btn btn-primary w-100 btn-add-cart" data-id="<?= $product['id'] ?>">
                                <i class="fas fa-cart-plus"></i> <?= __('add_to_cart') ?>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
    $(document).ready(function() {
        
        // 1. Gestion des boutons + et -
        $('.btn-plus').on('click', function() {
            let input = $(this).siblings('.qty-input');
            let current = parseInt(input.val()) || 1;
            let max = parseInt(input.attr('max'));
            if (current < max) input.val(current + 1);
        });

        $('.btn-minus').on('click', function() {
            let input = $(this).siblings('.qty-input');
            let current = parseInt(input.val()) || 1;
            if (current > 1) input.val(current - 1);
        });

        // 2. Sécurité Clavier : Corrige la valeur si l'utilisateur tape n'importe quoi en direct
        $('.qty-input').on('change keyup', function() {
            let val = parseInt($(this).val());
            let max = parseInt($(this).attr('max'));
            
            if (isNaN(val) || val < 1) {
                $(this).val(1);
            } else if (val > max) {
                $(this).val(max); // Bloque automatiquement au stock maximum
            }
        });

        // 3. Compteur d'utilisateurs en ligne (AJAX)
        function updateOnlineCount() {
            $.ajax({
                url: 'actions/online_count.php',
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $('#online-counter').text(data.count);
                }
            });
        }
        updateOnlineCount();
        setInterval(updateOnlineCount, 5000);

        // 4. Ajout au panier (AJAX)
        $('.btn-add-cart').on('click', function() {
            let productId = $(this).data('id');
            let quantity = parseInt($(this).siblings('.input-group').find('.qty-input').val()) || 1;

            $.ajax({
                url: 'actions/add_to_cart.php',
                type: 'POST',
                data: { product_id: productId, qty: quantity },
                dataType: 'json',
                success: function(response) {
                    if(response.total_items > 0) {
                        $('#cart-badge').removeClass('d-none').text(response.total_items);
                    }
                    alert('Produit ajouté au panier ! / Product added! / Produkt hinzugefügt!');
                }
            });
        });
    });
    </script>
</body>
</html>