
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
                <h1><?= e($pageTitle) ?></h1>
                <p>Nhập đầy đủ thông tin sản phẩm.</p>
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

            <form method="POST"
                  enctype="multipart/form-data"
                  class="admin-product-form">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= e(csrfToken()) ?>">

                <div class="form-group">
                    <label>Tên sản phẩm *</label>
                    <input
                        type="text"
                        name="name"
                        class="form-control"
                        value="<?= e($name) ?>"
                        required>
                </div>

                <div class="admin-form-grid">

                    <div class="form-group">
                        <label>Thương hiệu *</label>

                        <select name="brand_id"
                                class="form-control"
                                required>

                            <option value="">Chọn thương hiệu</option>

                            <?php foreach ($brands as $brand): ?>
                                <option
                                    value="<?= (int) $brand['id'] ?>"
                                    <?= (int) $brandId === (int) $brand['id']
                                        ? 'selected' : '' ?>>
                                    <?= e($brand['name']) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="form-group">
                        <label>Danh mục *</label>

                        <select name="category_id"
                                class="form-control"
                                required>

                            <option value="">Chọn danh mục</option>

                            <?php foreach ($categories as $category): ?>
                                <option
                                    value="<?= (int) $category['id'] ?>"
                                    <?= (int) $categoryId === (int) $category['id']
                                        ? 'selected' : '' ?>>
                                    <?= e($category['name']) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                </div>

                <div class="admin-form-grid">

                    <div class="form-group">
                        <label>Giá sản phẩm (VNĐ) *</label>
                        <input
                            type="number"
                            name="price"
                            min="1"
                            step="1"
                            class="form-control"
                            value="<?= e((string) $price) ?>"
                            required>
                    </div>

                    <div class="form-group">
                        <label>Giảm giá (%)</label>
                        <input
                            type="number"
                            name="discount"
                            min="0"
                            max="100"
                            step="0.01"
                            class="form-control"
                            value="<?= e((string) $discount) ?>">
                    </div>

                </div>

                <div class="form-group">
                    <label>Mô tả sản phẩm</label>
                    <textarea
                        name="description"
                        rows="7"
                        class="form-control"><?= e($description) ?></textarea>
                </div>

                <div class="form-group">
                    <label>Ảnh đại diện sản phẩm</label>
                    <input
                        type="file"
                        name="thumbnail"
                        class="form-control"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">

                    <small class="admin-muted">
                        Chỉ nhận JPG, PNG, WEBP. Dung lượng tối đa 5MB.
                    </small>
                </div>

                <div class="form-group">
                    <label>Trạng thái kinh doanh</label>

                    <select name="status" class="form-control">
                        <option value="active"
                            <?= $status === 'active' ? 'selected' : '' ?>>
                            Đang kinh doanh
                        </option>

                        <option value="inactive"
                            <?= $status === 'inactive' ? 'selected' : '' ?>>
                            Ngừng kinh doanh
                        </option>
                    </select>
                </div>

                <div class="admin-form-actions">
                    <button type="submit" class="admin-btn">
                        Lưu sản phẩm
                    </button>

                    <a href="products.php"
                       class="admin-btn admin-btn-light">
                        Hủy
                    </a>
                </div>

            </form>

        </section>

    </main>
</div>

</body>
</html>
