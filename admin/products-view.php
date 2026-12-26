
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> - Gaming World Admin</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="admin-layout">

    <aside class="admin-sidebar">
        <div class="admin-logo">
            <h2>GAMING WORLD</h2>
            <small>Trang quản trị</small>
        </div>

        <nav>
            <a href="index.php">Tổng quan</a>
            <a href="orders.php">Quản lý đơn hàng</a>
            <a href="products.php" class="active">Quản lý sản phẩm</a>
            <a href="categories.php">Quản lý danh mục</a>
            <a href="brands.php">Quản lý thương hiệu</a>
            <a href="users.php">Quản lý khách hàng</a>
            <a href="reviews.php">Quản lý đánh giá</a>
            <a href="inventory.php">Quản lý tồn kho</a>
            <a href="reports.php">Thống kê bán hàng</a>
            <a href="../index.php">Xem website</a>
            <a href="../logout.php">Đăng xuất</a>
        </nav>
    </aside>

    <main class="admin-main">

        <header class="admin-topbar">
            <div>
                <h1>Quản lý sản phẩm</h1>
                <p>Thêm, sửa và quản lý sản phẩm Gaming World.</p>
            </div>

            <a href="product-add.php" class="admin-btn">
                + Thêm sản phẩm
            </a>

            <?php if ($message = getFlash('success')): ?>
                <div class="alert alert-success">
                    <?= e($message) ?>
                </div>
            <?php endif; ?>

            <?php if ($message = getFlash('error')): ?>
                <div class="alert alert-error">
                    <?= e($message) ?>
                </div>
            <?php endif; ?>
        </header>

        <section class="admin-stats">

            <div class="admin-stat-card">
                <span>Tổng sản phẩm</span>
                <strong><?= (int) $stats['total'] ?></strong>
            </div>

            <div class="admin-stat-card">
                <span>Đang kinh doanh</span>
                <strong><?= (int) $stats['active'] ?></strong>
            </div>

            <div class="admin-stat-card">
                <span>Ngừng kinh doanh</span>
                <strong><?= (int) $stats['inactive'] ?></strong>
            </div>

        </section>

        <section class="admin-content-card">

            <form method="GET" class="admin-filter-form">

                <input
                    type="text"
                    name="keyword"
                    placeholder="Tìm tên sản phẩm..."
                    value="<?= e($keyword) ?>">

                <select name="category_id">
                    <option value="0">Tất cả danh mục</option>

                    <?php foreach ($categories as $category): ?>
                        <option
                            value="<?= (int) $category['id'] ?>"
                            <?= $categoryId === (int) $category['id']
                                ? 'selected' : '' ?>>
                            <?= e($category['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <select name="brand_id">
                    <option value="0">Tất cả thương hiệu</option>

                    <?php foreach ($brands as $brand): ?>
                        <option
                            value="<?= (int) $brand['id'] ?>"
                            <?= $brandId === (int) $brand['id']
                                ? 'selected' : '' ?>>
                            <?= e($brand['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <select name="status">
                    <option value="">Tất cả trạng thái</option>
                    <option value="active"
                        <?= $status === 'active' ? 'selected' : '' ?>>
                        Đang kinh doanh
                    </option>
                    <option value="inactive"
                        <?= $status === 'inactive' ? 'selected' : '' ?>>
                        Ngừng kinh doanh
                    </option>
                </select>

                <button type="submit" class="admin-btn">
                    Lọc sản phẩm
                </button>

                <a href="products.php"
                   class="admin-btn admin-btn-light">
                    Đặt lại
                </a>

            </form>

            <div class="admin-table-wrapper">

                <table class="admin-table">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Sản phẩm</th>
                            <th>Thương hiệu</th>
                            <th>Danh mục</th>
                            <th>Giá</th>
                            <th>Phiên bản</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="8" class="admin-empty">
                                Không tìm thấy sản phẩm.
                            </td>
                        </tr>
                    <?php else: ?>

                        <?php foreach ($products as $product): ?>
                            <tr>

                                <td>#<?= (int) $product['id'] ?></td>

                                <td>
                                    <div class="admin-order-product">

                                        <img
                                            src="../<?= e($product['thumbnail'] ?: 'assets/images/no-image.png') ?>"
                                            alt="<?= e($product['name']) ?>">

                                        <strong>
                                            <?= e($product['name']) ?>
                                        </strong>

                                    </div>
                                </td>

                                <td><?= e($product['brand_name'] ?? 'Chưa có') ?></td>

                                <td><?= e($product['category_name'] ?? 'Chưa có') ?></td>

                                <td class="admin-money">
                                    <?= formatPrice($product['price']) ?>
                                </td>

                                <td>
                                    <?= (int) $product['variant_count'] ?>
                                </td>

                                <td>
                                    <span class="admin-status status-<?= e($product['status']) ?>">
                                        <?= $product['status'] === 'active'
                                            ? 'Đang kinh doanh'
                                            : 'Ngừng kinh doanh' ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="admin-product-actions">

                                        <a href="product-edit.php?id=<?= (int) $product['id'] ?>">
                                            Sửa
                                        </a>

                                        <a href="product-variants.php?product_id=<?= (int) $product['id'] ?>">
                                            Phiên bản
                                        </a>

                                        <?php if ($product['status'] === 'active'): ?>
                                            <form method="POST"
                                                action="product-delete.php"
                                                onsubmit="return confirm('Bạn có chắc muốn ngừng kinh doanh sản phẩm này?');">

                                                <input type="hidden"
                                                    name="csrf_token"
                                                    value="<?= e(csrfToken()) ?>">

                                                <input type="hidden"
                                                    name="product_id"
                                                    value="<?= (int) $product['id'] ?>">

                                                <button type="submit" class="admin-delete-btn">
                                                    Ngừng bán
                                                </button>

                                            </form>
                                        <?php endif; ?>

                                    </div>
                                </td>

                            </tr>
                        <?php endforeach; ?>

                    <?php endif; ?>

                    </tbody>
                </table>

            </div>

            <?php if ($totalPages > 1): ?>
                <div class="admin-pagination">

                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <a
                            href="?keyword=<?= urlencode($keyword) ?>&category_id=<?= $categoryId ?>&brand_id=<?= $brandId ?>&status=<?= urlencode($status) ?>&page=<?= $i ?>"
                            class="<?= $page === $i ? 'active' : '' ?>">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>

                </div>
            <?php endif; ?>

        </section>

    </main>
</div>

</body>
</html>
