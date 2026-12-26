
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="../assets/css/admin.css">

    <style>

/* ======================================
   REPORTS SIDEBAR - CSS RIÊNG
====================================== */

.reports-sidebar {
    position: fixed;
    top: 0;
    left: 0;
    width: 260px;
    height: 100vh;
    background: #172033;
    color: #fff;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    z-index: 1000;
    box-shadow: 3px 0 15px rgba(0, 0, 0, 0.15);
}

/* Logo */

.reports-sidebar h2 {
    margin: 0;
    padding: 28px 15px 8px;
    text-align: center;
    color: #fff;
    font-size: 23px;
    font-weight: 800;
}

.reports-sidebar .admin-sidebar-subtitle {
    margin: 0;
    padding: 0 15px 22px;
    text-align: center;
    color: #94a3b8;
    font-size: 12px;
    border-bottom: 1px solid rgba(255,255,255,.1);
}

/* Menu */

.reports-sidebar nav {
    display: flex;
    flex-direction: column;
    gap: 7px;
    padding: 20px 13px 25px;
    flex: 1;
    min-height: 0;
    overflow-y: auto;
    overflow-x: hidden;
    scrollbar-width: thin;
    scrollbar-color: #475569 transparent;
}

.reports-sidebar nav a {
    display: flex;
    align-items: center;
    min-height: 47px;
    padding: 12px 16px;
    border-radius: 9px;
    color: #cbd5e1;
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    border-left: 3px solid transparent;
    transition: all .25s ease;
}

.reports-sidebar nav a:hover {
    background: rgba(255,255,255,.09);
    color: #fff;
    border-left-color: #38bdf8;
    padding-left: 20px;
}

.reports-sidebar nav a.active {
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: #fff;
    font-weight: 700;
    border-left-color: #7dd3fc;
    box-shadow: 0 4px 12px rgba(37,99,235,.25);
}

/* Scrollbar */

.reports-sidebar nav::-webkit-scrollbar {
    width: 5px;
}

.reports-sidebar nav::-webkit-scrollbar-thumb {
    background: #475569;
    border-radius: 10px;
}

/* ======================================
   BỐ CỤC NỘI DUNG REPORTS
====================================== */

.reports-layout {
    display: block;
    width: 100%;
    min-height: 100vh;
}

.reports-layout > .reports-main {
    margin-left: 260px;
    width: calc(100% - 260px);
    max-width: none;
    min-width: 0;
    box-sizing: border-box;
    padding: 30px;
}

/* Responsive */

@media (max-width: 768px) {
    .reports-sidebar {
        width: 220px;
    }

    .reports-layout > .reports-main {
        margin-left: 220px;
        width: calc(100% - 220px);
        padding: 20px;
    }

    .reports-sidebar h2 {
        font-size: 20px;
    }

    .reports-sidebar nav a {
        font-size: 13px;
        padding: 11px 12px;
    }
}

@media (max-width: 480px) {
    .reports-sidebar {
        width: 190px;
    }

    .reports-layout > .reports-main {
        margin-left: 190px;
        width: calc(100% - 190px);
        padding: 15px;
    }

    .reports-sidebar h2 {
        font-size: 17px;
    }

    .reports-sidebar nav {
        padding: 15px 8px;
    }

    .reports-sidebar nav a {
        font-size: 12px;
        padding: 10px;
    }
}

    </style>
    
</head>
<body>

<div class="admin-layout reports-layout">

    <aside class="reports-sidebar">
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
            <a href="inventory.php">Quản lý tồn kho</a>
            <a href="reports.php" class="active">Thống kê bán hàng</a>
            <a href="../index.php">Về trang chủ</a>
            <a href="../logout.php">Đăng xuất</a>
        </nav>
    </aside>

    <main class="admin-main reports-main">

        <div class="admin-page-heading">
            <div>
                <h1>Thống kê bán hàng</h1>
                <p>Theo dõi doanh thu và tình hình kinh doanh của cửa hàng.</p>
            </div>
        </div>

        <section class="admin-panel">

            <h2 class="admin-section-title">Chọn khoảng thời gian</h2>

            <form method="GET" class="admin-report-filter">

                <div>
                    <label for="date_start">Từ ngày</label>
                    <input
                        type="date"
                        id="date_start"
                        name="date_start"
                        value="<?= e($dateStart) ?>"
                        required
                    >
                </div>

                <div>
                    <label for="date_end">Đến ngày</label>
                    <input
                        type="date"
                        id="date_end"
                        name="date_end"
                        value="<?= e($dateEnd) ?>"
                        required
                    >
                </div>

                <button type="submit" class="admin-btn">
                    Xem thống kê
                </button>

                <a href="reports.php" class="admin-btn-secondary">
                    Tháng hiện tại
                </a>

            </form>

        </section>

        <section class="admin-stats-grid">

            <div class="admin-stat-card">
                <span>Tổng số đơn hàng</span>
                <strong><?= number_format($totalOrders) ?></strong>
            </div>

            <div class="admin-stat-card">
                <span>Đơn hoàn thành</span>
                <strong><?= number_format($completedOrders) ?></strong>
            </div>

            <div class="admin-stat-card">
                <span>Đơn đã hủy</span>
                <strong><?= number_format($cancelledOrders) ?></strong>
            </div>

            <div class="admin-stat-card">
                <span>Tổng doanh thu</span>
                <strong><?= formatPrice($totalRevenue) ?></strong>
            </div>

            <div class="admin-stat-card">
                <span>Giá trị đơn trung bình</span>
                <strong><?= formatPrice($averageOrderValue) ?></strong>
            </div>

        </section>

        <section class="admin-panel">

            <div class="admin-section-heading">
                <h2>Doanh thu theo ngày</h2>
                <span>
                    <?= e($dateStart) ?> đến <?= e($dateEnd) ?>
                </span>
            </div>

            <div class="admin-table-wrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Ngày</th>
                            <th>Số đơn hoàn thành</th>
                            <th>Doanh thu</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if (empty($dailyReports)): ?>
                        <tr>
                            <td colspan="3" class="admin-empty">
                                Chưa có doanh thu trong khoảng thời gian này.
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($dailyReports as $day): ?>
                            <tr>
                                <td>
                                    <?= date(
                                        'd/m/Y',
                                        strtotime($day['report_date'])
                                    ) ?>
                                </td>

                                <td>
                                    <?= number_format($day['completed_orders']) ?>
                                </td>

                                <td>
                                    <strong>
                                        <?= formatPrice($day['revenue']) ?>
                                    </strong>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </section>

        <section class="admin-panel">

            <div class="admin-section-heading">
                <h2>Top 5 sản phẩm bán chạy</h2>
                <span>Theo số lượng đã bán</span>
            </div>

            <div class="admin-table-wrapper">
                <table class="admin-table">

                    <thead>
                        <tr>
                            <th>Hạng</th>
                            <th>Sản phẩm</th>
                            <th>Số lượng đã bán</th>
                            <th>Doanh số sản phẩm</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (empty($topProducts)): ?>
                        <tr>
                            <td colspan="4" class="admin-empty">
                                Chưa có sản phẩm được bán trong khoảng thời gian này.
                            </td>
                        </tr>
                    <?php else: ?>

                        <?php foreach ($topProducts as $index => $product): ?>
                            <tr>
                                <td>
                                    <strong>#<?= $index + 1 ?></strong>
                                </td>

                                <td>
                                    <div class="admin-inventory-product">
                                        <?php if (!empty($product['thumbnail'])): ?>
                                            <img
                                                src="../<?= e($product['thumbnail']) ?>"
                                                alt="<?= e($product['name']) ?>"
                                            >
                                        <?php endif; ?>

                                        <strong><?= e($product['name']) ?></strong>
                                    </div>
                                </td>

                                <td>
                                    <?= number_format($product['total_quantity']) ?>
                                </td>

                                <td>
                                    <?= formatPrice($product['total_sales']) ?>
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
