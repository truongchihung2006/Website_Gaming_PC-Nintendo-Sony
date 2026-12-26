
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
                <h1>Quản lý phiên bản</h1>
                <p><?= e($product['name']) ?></p>
            </div>

            <a href="products.php" class="admin-btn admin-btn-light">
                Quay lại
            </a>
        </header>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $error): ?>
                    <p><?= e($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <section class="admin-content-card">

            <h2>Thêm phiên bản mới</h2>

            <form method="POST" class="admin-product-form">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= e(csrfToken()) ?>">

                <div class="form-group">
                    <label>Tên phiên bản *</label>
                    <input type="text"
                           name="variant_name"
                           class="form-control"
                           value="<?= e($variantName) ?>"
                           placeholder="Ví dụ: Phiên bản OLED"
                           required>
                </div>

                <div class="admin-form-grid">

                    <div class="form-group">
                        <label>Màu sắc</label>
                        <input type="text"
                               name="color"
                               class="form-control"
                               value="<?= e($color) ?>"
                               placeholder="Ví dụ: Trắng">
                    </div>

                    <div class="form-group">
                        <label>Dung lượng / cấu hình</label>
                        <input type="text"
                               name="storage"
                               class="form-control"
                               value="<?= e($storage) ?>"
                               placeholder="Ví dụ: 256GB">
                    </div>

                </div>

                <div class="admin-form-grid">

                    <div class="form-group">
                        <label>Giá phiên bản (VNĐ)</label>
                        <input type="number"
                               name="price"
                               min="0"
                               step="1"
                               class="form-control"
                               value="<?= e((string) $variantPrice) ?>"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Số lượng tồn kho</label>
                        <input type="number"
                               name="stock"
                               min="0"
                               step="1"
                               class="form-control"
                               value="<?= e((string) $stock) ?>"
                               required>
                    </div>

                </div>

                <button type="submit" class="admin-btn">
                    Thêm phiên bản
                </button>

            </form>

        </section>

        <section class="admin-content-card">

            <h2>Danh sách phiên bản</h2>

            <div class="admin-table-wrapper">
                <table class="admin-table">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tên phiên bản</th>
                            <th>Màu sắc</th>
                            <th>Dung lượng</th>
                            <th>Giá</th>
                            <th>Tồn kho</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if (empty($variants)): ?>
                            <tr>
                                <td colspan="6" class="admin-empty">
                                    Sản phẩm chưa có phiên bản.
                                </td>
                            </tr>
                        <?php else: ?>

                            <?php foreach ($variants as $variant): ?>
                                <tr>
                                    <td>#<?= (int) $variant['id'] ?></td>

                                    <td>
                                        <?= e($variant['variant_name']) ?>
                                    </td>

                                    <td>
                                        <?= e($variant['color'] ?? '') ?>
                                    </td>

                                    <td>
                                        <?= e($variant['storage'] ?? '') ?>
                                    </td>

                                    <td class="admin-money">
                                        <?= formatPrice($variant['price']) ?>
                                    </td>

                                    <td>
                                        <?= (int) $variant['stock'] ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                        <?php endif; ?>

                    </tbody>
                </table>
            </div>

        </section>

    </main>
</div>

</body>
</html>
