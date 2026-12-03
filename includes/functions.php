
<?php
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gaming Store - Thế giới Gaming</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="top-bar">
    Chào mừng bạn đến với Gaming Store - Thiên đường Gaming!
</div>

<header class="main-header">
    <div class="container header-content">

        <a href="index.php" class="logo">
            <span>GAMING</span> STORE
        </a>

        <form action="products.php" method="GET" class="search-box">
            <input
                type="text"
                name="q"
                placeholder="Tìm kiếm máy chơi game, phụ kiện..."
            >
            <button type="submit">Tìm kiếm</button>
        </form>

        <div class="header-actions">
            <a href="login.php">Tài khoản</a>
            <a href="cart.php" class="cart-link">
                Giỏ hàng
                <span class="cart-count">0</span>
            </a>
        </div>

    </div>
</header>

<nav class="navbar">
    <div class="container nav-content">

        <button class="menu-toggle" id="menuToggle">
            ☰ Danh mục
        </button>

        <ul class="nav-menu" id="navMenu">
            <li>
                <a href="index.php">Trang chủ</a>
            </li>

            <li>
                <a href="products.php?category_id=2">Sony PlayStation</a>
            </li>

            <li>
                <a href="products.php?category_id=3">Nintendo</a>
            </li>

            <li>
                <a href="products.php?category_id=4">PC Gaming</a>
            </li>

            <li>
                <a href="products.php?category_id=9">Phụ kiện Gaming</a>
            </li>
        </ul>

    </div>
</nav>
</body>
</html>
