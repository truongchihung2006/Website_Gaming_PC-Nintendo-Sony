
<?php
require_once 'config/database.php';
require_once 'includes/functions.php';

$stmt = $conn->prepare("
    SELECT p.*, b.name AS brand_name,
           c.name AS category_name
    FROM products p
    JOIN brands b ON p.brand_id = b.id
    JOIN categories c ON p.category_id = c.id
    WHERE p.status = 'active'
    ORDER BY p.created_at DESC
    LIMIT 8
");

$stmt->execute();
$products = $stmt->fetchAll();

$discountStmt = $conn->query("
    SELECT p.*, b.name AS brand_name
    FROM products p
    JOIN brands b ON p.brand_id = b.id
    WHERE p.status = 'active'
      AND p.discount > 0
    ORDER BY p.discount DESC
    LIMIT 4
");

$discountProducts = $discountStmt->fetchAll();

require_once 'includes/header.php';
?>

<main>

    <!-- Banner -->
    <section class="hero">
        <div class="container hero-content">
            <div>
                <span class="hero-label">WELCOME TO GAMING STORE</span>

                <h1>
                    LEVEL UP YOUR
                    <span>GAMING</span>
                    EXPERIENCE
                </h1>

                <p>
                    Khám phá thế giới PlayStation, Nintendo
                    và những thiết bị PC Gaming hàng đầu.
                </p>

                <a href="products.php" class="btn-primary">
                    Khám phá ngay
                </a>
            </div>
        </div>
    </section>

    <div class="container">

        <!-- Danh mục -->
        <section class="section">
            <div class="section-heading">
                <div>
                    <span class="section-subtitle">EXPLORE</span>
                    <h2>Danh mục sản phẩm</h2>
                </div>
            </div>

            <div class="category-grid">

                <a href="products.php?category_id=2"
                   class="category-card">
                    <div class="category-icon">🎮</div>
                    <h3>Sony PlayStation</h3>
                    <p>PlayStation 5 và phụ kiện</p>
                </a>

                <a href="products.php?category_id=3"
                   class="category-card">
                    <div class="category-icon">🕹️</div>
                    <h3>Nintendo</h3>
                    <p>Switch và phụ kiện</p>
                </a>

                <a href="products.php?category_id=4"
                   class="category-card">
                    <div class="category-icon">⌨️</div>
                    <h3>PC Gaming</h3>
                    <p>Thiết bị Gaming chuyên dụng</p>
                </a>

                <a href="products.php?category_id=9"
                   class="category-card">
                    <div class="category-icon">🎧</div>
                    <h3>Phụ kiện Gaming</h3>
                    <p>Phụ kiện dành cho mọi game thủ</p>
                </a>

            </div>
        </section>

        <!-- Sản phẩm mới -->
        <section class="section">

            <div class="section-heading">
                <div>
                    <span class="section-subtitle">NEW ARRIVALS</span>
                    <h2>Sản phẩm mới nhất</h2>
                </div>

                <a href="products.php" class="view-all">
                    Xem tất cả →
                </a>
            </div>

            <div class="product-grid">

                <?php foreach ($products as $product): ?>

                    <?php
                    $salePrice = getSalePrice(
                        $product['price'],
                        $product['discount']
                    );
                    ?>

                    <div class="product-card">

                        <a href="product-detail.php?id=<?=
                            (int)$product['id']
                        ?>" class="product-image">

                            <?php if ($product['discount'] > 0): ?>
                                <span class="discount-badge">
                                    -<?= e($product['discount']) ?>%
                                </span>
                            <?php endif; ?>

                            <img
                                src="uploads/products/<?= e($product['thumbnail']) ?>"
                                alt="<?= e($product['name']) ?>"
                                onerror="this.src='assets/images/no-image.png'"
                            >
                        </a>

                        <div class="product-info">

                            <span class="product-brand">
                                <?= e($product['brand_name']) ?>
                            </span>

                            <h3>
                                <a href="product-detail.php?id=<?=
                                    (int)$product['id']
                                ?>">
                                    <?= e($product['name']) ?>
                                </a>
                            </h3>

                            <div class="product-price">
                                <strong>
                                    <?= formatPrice($salePrice) ?>
                                </strong>

                                <?php if ($product['discount'] > 0): ?>
                                    <del>
                                        <?= formatPrice($product['price']) ?>
                                    </del>
                                <?php endif; ?>
                            </div>

                            <a
                                href="product-detail.php?id=<?=
                                    (int)$product['id']
                                ?>"
                                class="btn-detail"
                            >
                                Xem chi tiết
                            </a>

                        </div>
                    </div>

                <?php endforeach; ?>

            </div>
        </section>

        <!-- Sản phẩm khuyến mãi -->
        <section class="section">

            <div class="section-heading">
                <div>
                    <span class="section-subtitle">SPECIAL OFFERS</span>
                    <h2>Sản phẩm khuyến mãi</h2>
                </div>
            </div>

            <div class="product-grid">

                <?php foreach ($discountProducts as $product): ?>

                    <div class="product-card">

                        <a href="product-detail.php?id=<?=
                            (int)$product['id']
                        ?>" class="product-image">

                            <span class="discount-badge">
                                -<?= e($product['discount']) ?>%
                            </span>

                            <img
                                src="uploads/products/<?= e($product['thumbnail']) ?>"
                                alt="<?= e($product['name']) ?>"
                                onerror="this.src='assets/images/no-image.png'"
                            >
                        </a>

                        <div class="product-info">

                            <span class="product-brand">
                                <?= e($product['brand_name']) ?>
                            </span>

                            <h3>
                                <?= e($product['name']) ?>
                            </h3>

                            <div class="product-price">
                                <strong>
                                    <?= formatPrice(
                                        getSalePrice(
                                            $product['price'],
                                            $product['discount']
                                        )
                                    ) ?>
                                </strong>

                                <del>
                                    <?= formatPrice($product['price']) ?>
                                </del>
                            </div>

                            <a href="product-detail.php?id=<?=
                                (int)$product['id']
                            ?>" class="btn-detail">
                                Xem chi tiết
                            </a>

                        </div>
                    </div>

                <?php endforeach; ?>

            </div>
        </section>

    </div>

</main>

<?php require_once 'includes/footer.php'; ?>
