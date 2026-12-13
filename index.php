
<?php
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Gaming World - Thế giới thiết bị Gaming và phụ kiện chơi game';

try {
    // Lấy sản phẩm mới nhất.
    $newSql = "
        SELECT
            p.id,
            p.name,
            p.thumbnail,
            p.price,
            p.discount,
            p.created_at,
            b.name AS brand_name,
            c.name AS category_name
        FROM products p
        LEFT JOIN brands b ON p.brand_id = b.id
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.status = 'active'
        ORDER BY p.created_at DESC
        LIMIT 32
    ";

    $newProducts = $pdo->query($newSql)->fetchAll();

    // Lấy sản phẩm đang có khuyến mãi.
    $featuredSql = "
        SELECT
            p.id,
            p.name,
            p.thumbnail,
            p.price,
            p.discount,
            p.created_at,
            b.name AS brand_name,
            c.name AS category_name
        FROM products p
        LEFT JOIN brands b ON p.brand_id = b.id
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.status = 'active'
          AND p.discount > 0
        ORDER BY p.discount DESC, p.created_at DESC
        LIMIT 16
    ";

    $featuredProducts = $pdo->query($featuredSql)->fetchAll();

} catch (PDOException $e) {
    error_log('Homepage query error: ' . $e->getMessage());

    $newProducts = [];
    $featuredProducts = [];
    $databaseError = true;
}

require_once __DIR__ . '/includes/header.php';
?>

<!-- BANNER -->
<section class="hero">
    <div class="container hero-content">
        <div class="hero-text">
            <span class="hero-label">WELCOME TO GAMING WORLD</span>

            <h1>
                Khám phá thế giới
                <span>Gaming</span>
            </h1>

            <p>
                Cung cấp máy chơi game PlayStation, Nintendo,
                thiết bị PC Gaming và phụ kiện dành cho game thủ.
            </p>

            <a href="products.php" class="btn-primary">
                Khám phá sản phẩm
            </a>
        </div>

        <div class="hero-visual">
            <div class="hero-circle">
                <span>GAMING</span>
                <strong>WORLD</strong>
            </div>
        </div>
    </div>
</section>

<!-- DANH MỤC -->
<section class="section container">
    <div class="section-heading">
        <div>
            <span class="section-subtitle">SHOP BY CATEGORY</span>
            <h2>Danh mục sản phẩm</h2>
        </div>
    </div>

    <div class="category-grid">

        <a href="products.php" class="category-card category-playstation">
            <div class="category-icon">PS</div>
            <h3>PlayStation</h3>
            <p>Máy chơi game và phụ kiện Sony</p>
        </a>

        <a href="products.php" class="category-card category-nintendo">
            <div class="category-icon">N</div>
            <h3>Nintendo</h3>
            <p>Máy chơi game và phụ kiện Nintendo</p>
        </a>

        <a href="products.php" class="category-card category-pc">
            <div class="category-icon">PC</div>
            <h3>PC Gaming</h3>
            <p>Thiết bị và phụ kiện PC Gaming</p>
        </a>

        <a href="products.php" class="category-card category-accessory">
            <div class="category-icon">+</div>
            <h3>Phụ kiện Gaming</h3>
            <p>Phụ kiện dành cho game thủ</p>
        </a>

    </div>
</section>

<!-- SẢN PHẨM KHUYẾN MÃI -->
<section class="section featured-section">
    <div class="container">

        <div class="section-heading">
            <div>
                <span class="section-subtitle">SPECIAL OFFERS</span>
                <h2>Sản phẩm khuyến mãi</h2>
            </div>

            <a href="products.php" class="view-all">
                Xem tất cả →
            </a>
        </div>

        <?php if (empty($featuredProducts)): ?>

            <div class="empty-products">
                Hiện chưa có sản phẩm khuyến mãi.
            </div>

        <?php else: ?>

            <div class="product-grid">

                <?php foreach ($featuredProducts as $product): ?>

                    <?php
                    $salePrice = getSalePrice(
                        $product['price'],
                        $product['discount']
                    );

                    $discount = (float)$product['discount'];

                    if ($discount > 0 && $discount <= 1) {
                        $discount *= 100;
                    }
                    ?>

                    <div class="product-card">

                        <div class="product-image">

                            <?php if (!empty($product['thumbnail'])): ?>

                                <img
                                    src="<?= e($product['thumbnail']) ?>"
                                    alt="<?= e($product['name']) ?>"
                                    loading="lazy"
                                >

                            <?php else: ?>

                                <div class="no-product-image">
                                    GAMING STORE
                                </div>

                            <?php endif; ?>

                            <span class="discount-badge">
                                -<?= e(number_format($discount, 0)) ?>%
                            </span>

                        </div>

                        <div class="product-info">

                            <p class="product-category">
                                <?= e($product['category_name'] ?? 'Gaming') ?>
                            </p>

                            <h3>
                                <?= e($product['name']) ?>
                            </h3>

                            <p class="product-brand">
                                Thương hiệu:
                                <?= e($product['brand_name'] ?? 'Đang cập nhật') ?>
                            </p>

                            <div class="product-price">
                                <strong>
                                    <?= formatPrice($salePrice) ?>
                                </strong>

                                <del>
                                    <?= formatPrice($product['price']) ?>
                                </del>
                            </div>

                            <a
                                href="product-detail.php?id=<?= (int)$product['id'] ?>"
                                class="btn-product"
                            >
                                Xem chi tiết
                            </a>

                        </div>

                    </div>

                <?php endforeach; ?>

            </div>

        <?php endif; ?>

    </div>
</section>

<!-- SẢN PHẨM MỚI NHẤT -->
<section class="section container">

    <div class="section-heading">
        <div>
            <span class="section-subtitle">NEW ARRIVALS</span>
            <h2>Sản phẩm mới nhất</h2>
        </div>

        <a href="products.php" class="view-all">
            Xem tất cả →
        </a>
    </div>

    <?php if (empty($newProducts)): ?>

        <div class="empty-products">
            Hiện chưa có sản phẩm để hiển thị.
        </div>

    <?php else: ?>

        <div class="product-grid">

            <?php foreach ($newProducts as $product): ?>

                <?php
                $salePrice = getSalePrice(
                    $product['price'],
                    $product['discount']
                );

                $discount = (float)$product['discount'];

                if ($discount > 0 && $discount <= 1) {
                    $discount *= 100;
                }
                ?>

                <div class="product-card">

                    <div class="product-image">

                        <?php if (!empty($product['thumbnail'])): ?>

                            <img
                                src="<?= e($product['thumbnail']) ?>"
                                alt="<?= e($product['name']) ?>"
                                loading="lazy"
                            >

                        <?php else: ?>

                            <div class="no-product-image">
                                GAMING STORE
                            </div>

                        <?php endif; ?>

                        <?php if ($discount > 0): ?>
                            <span class="discount-badge">
                                -<?= e(number_format($discount, 0)) ?>%
                            </span>
                        <?php endif; ?>

                    </div>

                    <div class="product-info">

                        <p class="product-category">
                            <?= e($product['category_name'] ?? 'Gaming') ?>
                        </p>

                        <h3>
                            <?= e($product['name']) ?>
                        </h3>

                        <p class="product-brand">
                            Thương hiệu:
                            <?= e($product['brand_name'] ?? 'Đang cập nhật') ?>
                        </p>

                        <div class="product-price">
                            <strong>
                                <?= formatPrice($salePrice) ?>
                            </strong>

                            <?php if ($discount > 0): ?>
                                <del>
                                    <?= formatPrice($product['price']) ?>
                                </del>
                            <?php endif; ?>
                        </div>

                        <a
                            href="product-detail.php?id=<?= (int)$product['id'] ?>"
                            class="btn-product"
                        >
                            Xem chi tiết
                        </a>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</section>

<!-- GIỚI THIỆU -->
<section class="store-benefits">
    <div class="container benefits-grid">

        <div class="benefit-item">
            <span>01</span>
            <h3>Sản phẩm đa dạng</h3>
            <p>Nhiều lựa chọn thiết bị và phụ kiện Gaming.</p>
        </div>

        <div class="benefit-item">
            <span>02</span>
            <h3>Thông tin rõ ràng</h3>
            <p>Thông tin sản phẩm và giá bán được trình bày cụ thể.</p>
        </div>

        <div class="benefit-item">
            <span>03</span>
            <h3>Đặt hàng thuận tiện</h3>
            <p>Dễ dàng lựa chọn sản phẩm và đặt hàng trực tuyến.</p>
        </div>

    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
