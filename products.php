
<?php
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Danh sách sản phẩm - Gaming World';

$keyword = trim($_GET['keyword'] ?? '');
$categoryId = filter_input(INPUT_GET, 'category_id', FILTER_VALIDATE_INT) ?: 0;
$brandId = filter_input(INPUT_GET, 'brand_id', FILTER_VALIDATE_INT) ?: 0;
$minPrice = isset($_GET['min_price']) && $_GET['min_price'] !== ''
    ? max(0, (float)$_GET['min_price']) : null;
$maxPrice = isset($_GET['max_price']) && $_GET['max_price'] !== ''
    ? max(0, (float)$_GET['max_price']) : null;

$sort = $_GET['sort'] ?? 'newest';

$sortOptions = [
    'newest' => 'p.created_at DESC',
    'price_asc' => 'p.price ASC',
    'price_desc' => 'p.price DESC',
    'name_asc' => 'p.name ASC'
];

$orderBy = $sortOptions[$sort] ?? $sortOptions['newest'];

$currentPage = max(1, (int)($_GET['page'] ?? 1));
$limit = 12;
$offset = ($currentPage - 1) * $limit;

$products = [];
$categories = [];
$brands = [];
$totalPages = 0;
$totalProducts = 0;
$errorMessage = null;

try {
    // Lấy danh mục.
    $categories = $pdo->query("
        SELECT id, name
        FROM categories
        ORDER BY name ASC
    ")->fetchAll();

    // Lấy thương hiệu.
    $brands = $pdo->query("
        SELECT id, name
        FROM brands
        ORDER BY name ASC
    ")->fetchAll();

    // Xây dựng điều kiện lọc.
    $conditions = ["p.status = 'active'"];
    $params = [];

    if ($keyword !== '') {
        $conditions[] = "p.name LIKE :keyword";
        $params['keyword'] = '%' . $keyword . '%';
    }

    if ($categoryId > 0) {
        $conditions[] = "p.category_id = :category_id";
        $params['category_id'] = $categoryId;
    }

    if ($brandId > 0) {
        $conditions[] = "p.brand_id = :brand_id";
        $params['brand_id'] = $brandId;
    }

    if ($minPrice !== null) {
        $conditions[] = "p.price >= :min_price";
        $params['min_price'] = $minPrice;
    }

    if ($maxPrice !== null) {
        $conditions[] = "p.price <= :max_price";
        $params['max_price'] = $maxPrice;
    }

    $whereSql = implode(' AND ', $conditions);

    // Đếm tổng sản phẩm.
    $countSql = "
        SELECT COUNT(*)
        FROM products p
        WHERE $whereSql
    ";

    $countStmt = $pdo->prepare($countSql);
    $countStmt->execute($params);

    $totalProducts = (int)$countStmt->fetchColumn();
    $totalPages = (int)ceil($totalProducts / $limit);

    // Tránh trang vượt quá tổng số trang.
    if ($totalPages > 0 && $currentPage > $totalPages) {
        $currentPage = $totalPages;
        $offset = ($currentPage - 1) * $limit;
    }

    // Lấy danh sách sản phẩm.
    $sql = "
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
        WHERE $whereSql
        ORDER BY $orderBy
        LIMIT :limit OFFSET :offset
    ";

    $stmt = $pdo->prepare($sql);

    foreach ($params as $key => $value) {
        $stmt->bindValue(':' . $key, $value);
    }

    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

    $stmt->execute();
    $products = $stmt->fetchAll();

} catch (PDOException $e) {
    error_log('Products page error: ' . $e->getMessage());
    $errorMessage = 'Không thể tải danh sách sản phẩm. Vui lòng kiểm tra cấu trúc database.';
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="container products-page">

    <div class="products-heading">
        <div>
            <span class="section-subtitle">GAMING WORLD</span>
            <h1>Danh sách sản phẩm</h1>
            <p>Khám phá các thiết bị và phụ kiện Gaming.</p>
        </div>
    </div>

    <div class="products-layout">

        <!-- BỘ LỌC -->
        <aside class="filter-sidebar">

            <h2>Bộ lọc sản phẩm</h2>

            <form action="products.php" method="GET">

                <div class="filter-group">
                    <label for="keyword">Tìm kiếm sản phẩm</label>
                    <input
                        type="text"
                        id="keyword"
                        name="keyword"
                        placeholder="Nhập tên sản phẩm..."
                        value="<?= e($keyword) ?>"
                    >
                </div>

                <div class="filter-group">
                    <label for="category_id">Danh mục</label>

                    <select id="category_id" name="category_id">
                        <option value="0">Tất cả danh mục</option>

                        <?php foreach ($categories as $category): ?>
                            <option
                                value="<?= (int)$category['id'] ?>"
                                <?= $categoryId === (int)$category['id'] ? 'selected' : '' ?>
                            >
                                <?= e($category['name']) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="filter-group">
                    <label for="brand_id">Thương hiệu</label>

                    <select id="brand_id" name="brand_id">
                        <option value="0">Tất cả thương hiệu</option>

                        <?php foreach ($brands as $brand): ?>
                            <option
                                value="<?= (int)$brand['id'] ?>"
                                <?= $brandId === (int)$brand['id'] ? 'selected' : '' ?>
                            >
                                <?= e($brand['name']) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="filter-group">
                    <label>Khoảng giá (VNĐ)</label>

                    <input
                        type="number"
                        name="min_price"
                        min="0"
                        placeholder="Giá thấp nhất"
                        value="<?= $minPrice !== null ? e($minPrice) : '' ?>"
                    >

                    <input
                        type="number"
                        name="max_price"
                        min="0"
                        placeholder="Giá cao nhất"
                        value="<?= $maxPrice !== null ? e($maxPrice) : '' ?>"
                    >
                </div>

                <button type="submit" class="btn-filter">
                    Áp dụng bộ lọc
                </button>

                <a href="/Website Gaming/san-pham" class="btn-reset">
                    Xóa bộ lọc
                </a>

            </form>

        </aside>

        <!-- DANH SÁCH -->
        <div class="products-content">

            <div class="products-toolbar">

                <p>
                    Tìm thấy
                    <strong><?= $totalProducts ?></strong>
                    sản phẩm
                </p>

                <form method="GET" action="products.php" class="sort-form">

                    <input type="hidden" name="keyword" value="<?= e($keyword) ?>">
                    <input type="hidden" name="category_id" value="<?= $categoryId ?>">
                    <input type="hidden" name="brand_id" value="<?= $brandId ?>">

                    <?php if ($minPrice !== null): ?>
                        <input type="hidden" name="min_price" value="<?= e($minPrice) ?>">
                    <?php endif; ?>

                    <?php if ($maxPrice !== null): ?>
                        <input type="hidden" name="max_price" value="<?= e($maxPrice) ?>">
                    <?php endif; ?>

                    <label for="sort">Sắp xếp:</label>

                    <select id="sort" name="sort" onchange="this.form.submit()">
                        <option value="newest" <?= $sort === 'newest' ? 'selected' : '' ?>>
                            Mới nhất
                        </option>

                        <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>
                            Giá thấp đến cao
                        </option>

                        <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>
                            Giá cao đến thấp
                        </option>

                        <option value="name_asc" <?= $sort === 'name_asc' ? 'selected' : '' ?>>
                            Tên A - Z
                        </option>
                    </select>

                </form>

            </div>

            <?php if ($errorMessage): ?>

                <div class="empty-products">
                    <?= e($errorMessage) ?>
                </div>

            <?php elseif (empty($products)): ?>

                <div class="empty-products">
                    Không tìm thấy sản phẩm phù hợp.
                </div>

            <?php else: ?>

                <div class="product-grid">

                    <?php foreach ($products as $product): ?>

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
                                        GAMING WORLD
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

                                <h3><?= e($product['name']) ?></h3>

                                <p class="product-brand">
                                    <?= e($product['brand_name'] ?? 'Đang cập nhật') ?>
                                </p>

                                <div class="product-price">
                                    <strong><?= formatPrice($salePrice) ?></strong>

                                    <?php if ($discount > 0): ?>
                                        <del><?= formatPrice($product['price']) ?></del>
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

                <!-- PHÂN TRANG -->
                <?php if ($totalPages > 1): ?>

                    <div class="pagination">

                        <?php
                        $queryParams = $_GET;
                        unset($queryParams['page']);
                        ?>

                        <?php if ($currentPage > 1): ?>
                            <?php
                            $queryParams['page'] = $currentPage - 1;
                            ?>
                            <a href="?<?= e(http_build_query($queryParams)) ?>">
                                &laquo;
                            </a>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                            <?php
                            $queryParams['page'] = $i;
                            ?>

                            <a
                                href="?<?= e(http_build_query($queryParams)) ?>"
                                class="<?= $i === $currentPage ? 'active' : '' ?>"
                            >
                                <?= $i ?>
                            </a>

                        <?php endfor; ?>

                        <?php if ($currentPage < $totalPages): ?>

                            <?php
                            $queryParams['page'] = $currentPage + 1;
                            ?>

                            <a href="?<?= e(http_build_query($queryParams)) ?>">
                                &raquo;
                            </a>

                        <?php endif; ?>

                    </div>

                <?php endif; ?>

            <?php endif; ?>

        </div>

    </div>

</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
