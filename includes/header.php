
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

    .account-link {
        background: #3a04fb;
        color: #333;
        padding: 8px 15px;
        border-radius: 5px;
    }

    .account-link:hover {
        background: #0d0585;
        color: white;
        transform: translateY(-2px);
    }

    .cart-link {
        background: #f5e903;
        color: #333;
        padding: 8px 15px;
        border-radius: 5px;
    }

    .cart-link:hover {
        background: #cab300;
        color: white;
        transform: translateY(-2px);
    }

    .orders-link {
        background: #c57300;
        color: #333;
        padding: 8px 15px;
        border-radius: 5px;
    }

    .orders-link:hover {
        background: #d48e02;
        color: white;
        transform: translateY(-2px);
    }

    .logout-link {
        background: #e63946;
        color: #333;
        padding: 8px 15px;
        border-radius: 5px;
    }

    .logout-link:hover {
        background: #930b16;
        color: white;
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

                <a href="/Website Gaming/tai-khoan" class="account-link">
                    Tài khoản
                </a>

                <a href="/Website Gaming/gio-hang" class="cart-link">
                    Giỏ hàng
                </a>

                <a href="/Website Gaming/don-hang" class="orders-link">
                    Đơn hàng
                </a>

                <a href="/Website Gaming/dang-xuat" class="logout-link">
                    Đăng xuất
                </a>

                <?php if (isAdmin()): ?>
                    <a href="/Website Gaming/admin" class="header-link admin-link">
                        Quản trị
                    </a>

                    <a href="/Website Gaming/admin/orders.php" class="header-link admin-link">
                        Quản lý đơn hàng
                    </a>
                <?php endif; ?>

            <?php else: ?>

                <a href="/Website Gaming/dang-nhap" class="sign-in-link">
                    Đăng nhập
                </a>

                <a href="/Website Gaming/dang-ky" class="register-link">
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
