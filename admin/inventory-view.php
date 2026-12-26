
<?php
$baseUrl = 'inventory.php?' . http_build_query([
    'keyword' => $keyword,
    'stock' => $stockFilter
]);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>

<body>

<div class="admin-layout">

    <aside class="inventory-sidebar">
        <h2>Gaming World</h2>
        <p class="admin-sidebar-subtitle">Trang quản trị</p>

        <nav>
            <a href="index.php">Tổng quan</a>
            <a href="orders.php">Quản lý đơn hàng</a>
            <a href="products.php">Quản lý sản phẩm</a>
            <a href="categories.php">Quản lý danh mục</a>
            <a href="brands.php">Quản lý thương hiệu</a>
            <a href="users.php">Quản lý người dùng</a>
            <a href="reviews.php">Quản lý đánh giá</a>
            <a href="inventory.php" class="active">Quản lý tồn kho</a>
            <a href="reports.php">Thống kê bán hàng</a>
            <a href="../index.php">Về trang chủ</a>
            <a href="../logout.php">Đăng xuất</a>
        </nav>
    </aside>

    <main class="admin-main">

        <div class="admin-page-heading">
            <div>
                <h1>Quản lý tồn kho</h1>
                <p>Theo dõi và cập nhật số lượng sản phẩm trong kho.</p>
            </div>
        </div>

        <?php if ($success): ?>
            <div class="admin-alert admin-alert-success">
                <?= e($success) ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="admin-alert admin-alert-error">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <section class="admin-stats-grid">

            <div class="admin-stat-card">
                <span>Tổng biến thể</span>
                <strong><?= number_format($inventoryStats['total_variants']) ?></strong>
            </div>

            <div class="admin-stat-card">
                <span>Tổng số lượng tồn</span>
                <strong><?= number_format($inventoryStats['total_stock']) ?></strong>
            </div>

            <div class="admin-stat-card">
                <span>Sắp hết hàng</span>
                <strong><?= number_format($inventoryStats['low_stock']) ?></strong>
            </div>

            <div class="admin-stat-card">
                <span>Đã hết hàng</span>
                <strong><?= number_format($inventoryStats['out_of_stock']) ?></strong>
            </div>

        </section>

        <section class="admin-panel">

            <form method="GET" class="admin-inventory-filter">

                <input
                    type="text"
                    name="keyword"
                    placeholder="Tìm tên sản phẩm..."
                    value="<?= e($keyword) ?>"
                >

                <select name="stock">
                    <option value="all" <?= $stockFilter === 'all' ? 'selected' : '' ?>>
                        Tất cả tồn kho
                    </option>

                    <option value="out" <?= $stockFilter === 'out' ? 'selected' : '' ?>>
                        Hết hàng
                    </option>

                    <option value="low" <?= $stockFilter === 'low' ? 'selected' : '' ?>>
                        Sắp hết hàng (1–5)
                    </option>

                    <option value="available" <?= $stockFilter === 'available' ? 'selected' : '' ?>>
                        Còn hàng (trên 5)
                    </option>
                </select>

                <button type="submit" class="admin-btn">
                    Tìm kiếm
                </button>

                <a href="inventory.php" class="admin-btn-secondary">
                    Làm mới
                </a>

            </form>

            <div class="admin-table-wrapper">
                <table class="admin-table">

                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Biến thể</th>
                            <th>Màu sắc</th>
                            <th>Dung lượng</th>
                            <th>Giá</th>
                            <th>Tồn kho</th>
                            <th>Cập nhật</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (empty($variants)): ?>
                        <tr>
                            <td colspan="7" class="admin-empty">
                                Không tìm thấy biến thể sản phẩm.
                            </td>
                        </tr>
                    <?php else: ?>

                        <?php foreach ($variants as $item): ?>
                            <tr>
                                <td>
                                    <div class="admin-inventory-product">
                                        <?php if (!empty($item['thumbnail'])): ?>
                                            <img
                                                src="../<?= e($item['thumbnail']) ?>"
                                                alt="<?= e($item['product_name']) ?>"
                                            >
                                        <?php endif; ?>

                                        <strong><?= e($item['product_name']) ?></strong>
                                    </div>
                                </td>

                                <td><?= e($item['variant_name'] ?? 'Mặc định') ?></td>
                                <td><?= e($item['color'] ?? '—') ?></td>
                                <td><?= e($item['storage'] ?? '—') ?></td>
                                <td><?= formatPrice($item['price']) ?></td>

                                <td>
                                    <?php if ((int)$item['stock'] === 0): ?>
                                        <span class="admin-stock-badge out">
                                            Hết hàng
                                        </span>
                                    <?php elseif ((int)$item['stock'] <= 5): ?>
                                        <span class="admin-stock-badge low">
                                            <?= number_format($item['stock']) ?> sản phẩm
                                        </span>
                                    <?php else: ?>
                                        <span class="admin-stock-badge available">
                                            <?= number_format($item['stock']) ?> sản phẩm
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <form method="POST" class="admin-stock-update">
                                        <input
                                            type="hidden"
                                            name="csrf_token"
                                            value="<?= e(csrfToken()) ?>"
                                        >

                                        <input
                                            type="hidden"
                                            name="variant_id"
                                            value="<?= (int)$item['variant_id'] ?>"
                                        >

                                        <input
                                            type="number"
                                            name="stock"
                                            min="0"
                                            step="1"
                                            value="<?= (int)$item['stock'] ?>"
                                            required
                                        >

                                        <button type="submit" class="admin-btn">
                                            Lưu
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php endif; ?>

                    </tbody>
                </table>
            </div>

            <?php if ($totalPages > 1): ?>
                <div class="admin-pagination">

                    <?php if ($page > 1): ?>
                        <a href="<?= e($baseUrl) ?>&page=<?= $page - 1 ?>">
                            Trước
                        </a>
                    <?php endif; ?>

                    <span>Trang <?= $page ?> / <?= $totalPages ?></span>

                    <?php if ($page < $totalPages): ?>
                        <a href="<?= e($baseUrl) ?>&page=<?= $page + 1 ?>">
                            Sau
                        </a>
                    <?php endif; ?>

                </div>
            <?php endif; ?>

        </section>

    </main>
</div>

</body>
</html>
