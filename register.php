<?php
// register.php
session_start();
require_once 'config/lang.php';

$lang_param = isset($_SESSION['lang']) ? '?lang=' . $_SESSION['lang'] : '';
$is_success = (isset($_GET['success']) && $_GET['success'] === 'registered');
?>
<!DOCTYPE html>
<html lang="<?= $current_lang ?>">
<head>
    <meta charset="UTF-8">
    <title><?= __('register_title') ?> - Webshop</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container my-5">
    
    <div class="row justify-content-center mb-3">
        <div class="col-md-5 text-end">
            <div class="dropdown">
                <a class="btn btn-sm btn-secondary dropdown-toggle text-uppercase" href="#" id="langMenu" data-bs-toggle="dropdown">
                    <i class="fas fa-globe me-1"></i> <?= $current_lang ?>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="?lang=fr">🇫🇷 Français</a></li>
                    <li><a class="dropdown-item" href="?lang=en">🇬🇧 English</a></li>
                    <li><a class="dropdown-item" href="?lang=de">🇩🇪 Deutsch</a></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow rounded-3 border-0">
                <div class="card-header bg-primary text-white text-center py-3">
                    <h3 class="mb-0"><i class="fas fa-user-plus"></i> <?= __('register_title') ?></h3>
                </div>
                <div class="card-body p-4">

                    <?php if ($is_success): ?>
                        <div class="text-center py-3">
                            <div class="mb-3">
                                <i class="fas fa-check-circle text-success" style="font-size: 3.5rem;"></i>
                            </div>
                            <div class="alert alert-success fw-bold">
                                <?= __('success_reg') ?>
                            </div>
                            
                            <div class="d-grid gap-2 mt-4">
                                <a href="login.php<?= $lang_param ?>" class="btn btn-success btn-lg fw-bold shadow-sm">
                                    <i class="fas fa-sign-in-alt me-2"></i> <?= __('login_title') ?>
                                </a>
                            </div>
                        </div>

                    <?php else: ?>
                        
                        <?php if (isset($_GET['error']) && $_GET['error'] === 'already_exists'): ?>
                            <div class="alert alert-danger"><?= __('error_exist') ?></div>
                        <?php endif; ?>

                        <form action="actions/process_register.php" method="POST">
                            
                            <div class="mb-4">
                                <label for="email" class="form-label fw-bold"><?= __('email_label') ?></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope text-muted"></i></span>
                                    <input type="email" class="form-control" id="email" name="email" placeholder="exemple@mail.com" required>
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg fw-bold shadow-sm">
                                    <i class="fas fa-user-plus"></i> <?= __('btn_register') ?>
                                </button>
                            </div>
                        </form>

                        <hr class="text-muted">
                        <div class="text-center">
                            <p class="mb-0"><a href="login.php<?= $lang_param ?>" class="fw-bold text-primary text-decoration-none"><?= __('already_account') ?></a></p>
                        </div>

                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>