
<?php
require_once __DIR__ . '/functions.php';

$pageTitle = $pageTitle ?? 'Gaming World - Thế giới thiết bị Gaming và phụ kiện chơi game';

$successMessage = getFlash('success');
$errorMessage = getFlash('error');
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($pageTitle) ?></title>

    <link rel="stylesheet" href="assets/css/style.css">
</head>

<style>
    .sign-in-link {
        background: #01e71f;
        color: white;
        padding: 8px 15px;
        border-radius: 5px;
    }

    .sign-in-link:hover {
        background: #026d10;
        transform: translateY(-2px);
    }

    .register-link:hover {
        background: #8f0b16;
        transform: translateY(-2px);
    }
    
</style>

<body>

<header class="site-header">
    <div class="container header-container">

        <a href="index.php" class="logo">
            <span>GAMING</span><span> WORLD</span>
        </a>

        <nav class="main-nav">
            <a href="index.php">Trang chủ</a>
            <a href="products.php">Sản phẩm</a>
            <a href="products.php?category=playstation">PlayStation</a>
            <a href="products.php?category=nintendo">Nintendo</a>
            <a href="products.php?category=pc-gaming">PC Gaming</a>
        </nav>

        <div class="header-actions">
            
            <?php if (isLoggedIn()): ?>

                <a href="profile.php" class="header-link">
                    Tài khoản
                </a>

                <a href="cart.php" class="header-link">
                Giỏ hàng
                </a>

                <a href="orders.php" class="header-link">
                    Đơn hàng
                </a>

                <a href="logout.php" class="header-link">
                    Đăng xuất
                </a>

                <?php if (isAdmin()): ?>
                    <a href="admin/index.php" class="header-link admin-link">
                        Quản trị
                    </a>
                <?php endif; ?>

            <?php else: ?>

                <a href="login.php" class="sign-in-link">
                    Đăng nhập
                </a>

                <a href="register.php" class="register-link">
                    Đăng ký
                </a>

            <?php endif; ?>
        </div>

    </div>
</header>

<?php if ($successMessage): ?>
    <div class="container">
        <div class="alert alert-success">
            <?= e($successMessage) ?>
        </div>
    </div>
<?php endif; ?>

<?php if ($errorMessage): ?>
    <div class="container">
        <div class="alert alert-error">
            <?= e($errorMessage) ?>
        </div>
    </div>
<?php endif; ?>

<main class="main-content">
