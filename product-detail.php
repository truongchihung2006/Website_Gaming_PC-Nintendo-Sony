
<?php
require_once __DIR__ . '/includes/functions.php';

$productId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$productId || $productId < 1) {
    http_response_code(404);
    exit('Sản phẩm không hợp lệ.');
}

$product = null;
$images = [];
$variants = [];
$reviews = [];
$errorMessage = null;

try {
    // Lấy thông tin sản phẩm.
    $stmt = $pdo->prepare("
        SELECT
            p.id,
            p.name,
            p.thumbnail,
            p.description,
            p.price,
            p.discount,
            p.status,
            p.brand_id,
            p.category_id,
            b.name AS brand_name,
            c.name AS category_name
        FROM products p
        LEFT JOIN brands b ON p.brand_id = b.id
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.id = :id
          AND p.status = 'active'
        LIMIT 1
    ");

    $stmt->execute(['id' => $productId]);
    $product = $stmt->fetch();

    if (!$product) {
        http_response_code(404);
        exit('Không tìm thấy sản phẩm hoặc sản phẩm hiện không được kinh doanh.');
    }

    // Lấy hình ảnh bổ sung.
    $imageStmt = $pdo->prepare("
        SELECT image
        FROM product_images
        WHERE product_id = :product_id
    ");

    $imageStmt->execute(['product_id' => $productId]);
    $images = $imageStmt->fetchAll();

    // Lấy các phiên bản sản phẩm.
    $variantStmt = $pdo->prepare("
        SELECT
            id,
            variant_name,
            color,
            storage,
            price,
            stock
        FROM product_variants
        WHERE product_id = :product_id
        ORDER BY id ASC
    ");

    $variantStmt->execute(['product_id' => $productId]);
    $variants = $variantStmt->fetchAll();

    // Lấy đánh giá đã được duyệt.
    $reviewStmt = $pdo->prepare("
        SELECT
            r.rating,
            r.comment,
            r.created_at,
            u.fullname
        FROM reviews r
        INNER JOIN users u ON r.user_id = u.id
        WHERE r.product_id = :product_id
          AND r.status = 1
        ORDER BY r.created_at DESC
    ");

    $reviewStmt->execute(['product_id' => $productId]);
    $reviews = $reviewStmt->fetchAll();

} catch (PDOException $e) {
    error_log('Product detail error: ' . $e->getMessage());
    $errorMessage = 'Không thể tải thông tin sản phẩm. Vui lòng thử lại sau.';
}

if ($errorMessage !== null) {
    $pageTitle = 'Lỗi tải sản phẩm - Gaming Store';
    require_once __DIR__ . '/includes/header.php';
    echo '<div class="container empty-products">' . e($errorMessage) . '</div>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$pageTitle = $product['name'] . ' - Gaming Store';

// Chọn phiên bản đầu tiên làm mặc định.
$selectedVariant = $variants[0] ?? null;

$basePrice = (float)$product['price'];

if ($selectedVariant && (float)$selectedVariant['price'] > 0) {
    $basePrice = (float)$selectedVariant['price'];
}

$salePrice = getSalePrice($basePrice, $product['discount']);

$discount = (float)$product['discount'];

if ($discount > 0 && $discount <= 1) {
    $discount *= 100;
}

// Tính điểm đánh giá trung bình.
$totalReviews = count($reviews);
$averageRating = 0;

if ($totalReviews > 0) {
    $ratingTotal = array_sum(array_column($reviews, 'rating'));
    $averageRating = $ratingTotal / $totalReviews;
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="container product-detail-page">

    <div class="breadcrumb">
        <a href="index.php">Trang chủ</a>
        <span>/</span>
        <a href="products.php">Sản phẩm</a>
        <span>/</span>
        <span><?= e($product['name']) ?></span>
    </div>

    <div class="product-detail-layout">

        <!-- HÌNH ẢNH -->
        <div class="detail-gallery">

            <div class="main-product-image">
                <?php if (!empty($product['thumbnail'])): ?>
                    <img
                        id="mainProductImage"
                        src="<?= e($product['thumbnail']) ?>"
                        alt="<?= e($product['name']) ?>"
                    >
                <?php else: ?>
                    <div class="no-product-image">
                        GAMING WORLD
                    </div>
                <?php endif; ?>
            </div>

            <div class="thumbnail-list">

                <?php if (!empty($product['thumbnail'])): ?>
                    <button
                        type="button"
                        class="thumbnail-item active"
                        data-image="<?= e($product['thumbnail']) ?>"
                        aria-label="Xem ảnh sản phẩm chính"
                    >
                        <img src="<?= e($product['thumbnail']) ?>" alt="">
                    </button>
                <?php endif; ?>

                <?php foreach ($images as $image): ?>
                    <?php if (!empty($image['image'])): ?>
                        <button
                            type="button"
                            class="thumbnail-item"
                            data-image="<?= e($image['image']) ?>"
                            aria-label="Xem ảnh sản phẩm"
                        >
                            <img src="<?= e($image['image']) ?>" alt="">
                        </button>
                    <?php endif; ?>
                <?php endforeach; ?>

            </div>

        </div>

        <!-- THÔNG TIN SẢN PHẨM -->
        <div class="detail-information">

            <span class="detail-category">
                <?= e($product['category_name'] ?? 'Gaming') ?>
            </span>

            <h1><?= e($product['name']) ?></h1>

            <p class="detail-brand">
                Thương hiệu:
                <strong><?= e($product['brand_name'] ?? 'Đang cập nhật') ?></strong>
            </p>

            <div class="detail-rating">
                <?php if ($totalReviews > 0): ?>
                    <span class="rating-stars">
                        <?= str_repeat('★', (int)round($averageRating)) ?>
                        <?= str_repeat('☆', 5 - (int)round($averageRating)) ?>
                    </span>

                    <span>
                        <?= number_format($averageRating, 1) ?>/5
                        (<?= $totalReviews ?> đánh giá)
                    </span>
                <?php else: ?>
                    <span>Chưa có đánh giá</span>
                <?php endif; ?>
            </div>

            <div class="detail-price">
                <strong id="detailSalePrice">
                    <?= formatPrice($salePrice) ?>
                </strong>

                <del
                    id="detailOriginalPrice"
                    <?= $discount <= 0 ? 'hidden' : '' ?>
                >
                    <?= formatPrice($basePrice) ?>
                </del>

                <?php if ($discount > 0): ?>
                    <span class="detail-discount">
                        -<?= e(number_format($discount, 0)) ?>%
                    </span>
                <?php endif; ?>
            </div>

            <div class="detail-description">
                <h3>Mô tả sản phẩm</h3>

                <?php if (!empty($product['description'])): ?>
                    <p><?= nl2br(e($product['description'])) ?></p>
                <?php else: ?>
                    <p>Thông tin mô tả sản phẩm đang được cập nhật.</p>
                <?php endif; ?>
            </div>

            <!-- FORM THÊM VÀO GIỎ HÀNG -->
            <form action="cart.php" method="POST" class="add-cart-form">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e(csrfToken()) ?>"
                >

                <input 
                    type="hidden"
                    name="action"
                    value="add"
                >

                <input
                    type="hidden"
                    name="product_id"
                    value="<?= (int)$product['id'] ?>"
                >

                <?php if (!empty($variants)): ?>

                    <div class="variant-group">
                        <label for="variant_id">Chọn phiên bản:</label>

                        <select
                            name="variant_id"
                            id="variant_id"
                            required
                        >

                            <?php foreach ($variants as $variant): ?>

                                <?php
                                $variantPrice = (float)$variant['price'] > 0
                                    ? (float)$variant['price']
                                    : (float)$product['price'];

                                $variantSalePrice = getSalePrice(
                                    $variantPrice,
                                    $product['discount']
                                );

                                $variantLabel = $variant['variant_name'] ?? '';

                                if (!empty($variant['color'])) {
                                    $variantLabel .= ' - ' . $variant['color'];
                                }

                                if (!empty($variant['storage'])) {
                                    $variantLabel .= ' - ' . $variant['storage'];
                                }

                                if ($variantLabel === '') {
                                    $variantLabel = 'Phiên bản #' . $variant['id'];
                                }
                                ?>

                                <option
                                    value="<?= (int)$variant['id'] ?>"
                                    data-price="<?= e($variantPrice) ?>"
                                    data-sale-price="<?= e($variantSalePrice) ?>"
                                    data-stock="<?= (int)$variant['stock'] ?>"
                                    <?= (int)$variant['id'] === (int)$selectedVariant['id'] ? 'selected' : '' ?>
                                    <?= (int)$variant['stock'] <= 0 ? 'disabled' : '' ?>
                                >
                                    <?= e($variantLabel) ?>
                                    <?= (int)$variant['stock'] <= 0 ? ' - Hết hàng' : '' ?>
                                </option>

                            <?php endforeach; ?>

                        </select>
                    </div>

                <?php else: ?>

                    <input type="hidden" name="variant_id" value="">

                <?php endif; ?>

                <div class="stock-information" id="stockInformation">
                    <?php if ($selectedVariant): ?>
                        <?php if ((int)$selectedVariant['stock'] > 0): ?>
                            Còn <?= (int)$selectedVariant['stock'] ?> sản phẩm
                        <?php else: ?>
                            Tạm hết hàng
                        <?php endif; ?>
                    <?php else: ?>
                        Vui lòng liên hệ để kiểm tra tình trạng hàng.
                    <?php endif; ?>
                </div>

                <div class="quantity-group">
                    <label for="quantity">Số lượng:</label>

                    <input
                        type="number"
                        id="quantity"
                        name="quantity"
                        value="1"
                        min="1"
                        max="<?= $selectedVariant ? max(1, (int)$selectedVariant['stock']) : 99 ?>"
                        required
                    >
                </div>

                <button
                    type="submit"
                    class="btn-add-cart"
                    id="addCartButton"
                    <?= $selectedVariant && (int)$selectedVariant['stock'] <= 0 ? 'disabled' : '' ?>
                >
                    Thêm vào giỏ hàng
                </button>

            </form>

        </div>

    </div>

    <!-- ĐÁNH GIÁ -->
    <section class="review-section">

        <h2>Đánh giá sản phẩm</h2>

        <?php if (empty($reviews)): ?>

            <div class="empty-products">
                Sản phẩm chưa có đánh giá nào.
            </div>

        <?php else: ?>

            <?php foreach ($reviews as $review): ?>

                <div class="review-card">

                    <div class="review-header">
                        <strong><?= e($review['fullname']) ?></strong>

                        <span class="rating-stars">
                            <?= str_repeat('★', (int)$review['rating']) ?>
                            <?= str_repeat('☆', 5 - (int)$review['rating']) ?>
                        </span>
                    </div>

                    <p><?= nl2br(e($review['comment'])) ?></p>

                    <small>
                        <?= e(date('d/m/Y', strtotime($review['created_at']))) ?>
                    </small>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </section>

</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
