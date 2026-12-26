<?php
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$pageTitle = 'Tổng quan quản trị';

// Thống kê tổng số dữ liệu
$totalProducts = (int) $pdo->query(
    "SELECT COUNT(*) FROM products"
)->fetchColumn();

$totalUsers = (int) $pdo->query(
    "SELECT COUNT(*) FROM users"
)->fetchColumn();

$totalOrders = (int) $pdo->query(
    "SELECT COUNT(*) FROM orders"
)->fetchColumn();

$totalCategories = (int) $pdo->query(
    "SELECT COUNT(*) FROM categories WHERE status = 'active'"
)->fetchColumn();

$totalBrands = (int) $pdo->query(
    "SELECT COUNT(*) FROM brands WHERE status = 'active'"
)->fetchColumn();

// Đơn hàng đang chờ xác nhận
$pendingOrders = (int) $pdo->query(
    "SELECT COUNT(*) FROM orders WHERE status = 'pending'"
)->fetchColumn();

// Doanh thu từ đơn hàng đã hoàn thành
$revenue = (float) $pdo->query(
    "SELECT COALESCE(SUM(total_amount), 0)
     FROM orders
     WHERE status = 'completed'"
)->fetchColumn();

// Các đơn hàng mới nhất
$stmt = $pdo->query(
    "SELECT
        o.id,
        o.total_amount,
        o.status,
        o.created_at,
        u.fullname
     FROM orders o
     LEFT JOIN users u ON u.id = o.user_id
     ORDER BY o.created_at DESC
     LIMIT 5"
);

$recentOrders = $stmt->fetchAll();

$statusLabels = [
    'pending' => 'Chờ xác nhận',
    'confirmed' => 'Đã xác nhận',
    'processing' => 'Đang xử lý',
    'shipping' => 'Đang giao hàng',
    'completed' => 'Hoàn thành',
    'cancelled' => 'Đã hủy'
];

$success = getFlash('success');
$error = getFlash('error');
?>


<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> - Gaming World Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">

    <style>

        .admin-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            height: 100vh;
            background: #172033;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            z-index: 1000;
            box-shadow: 3px 0 15px rgba(0, 0, 0, 0.15);
        }

        /* Logo */
        .admin-sidebar .admin-logo {
            padding: 28px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            flex-shrink: 0;
        }

        .admin-sidebar .admin-logo h2 {
            margin: 0;
            color: #ffffff;
            font-size: 23px;
            font-weight: 800;
            letter-spacing: 0.5px;
        }

        .admin-sidebar .admin-logo span {
            display: block;
            margin-top: 7px;
            color: #94a3b8;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 2px;
        }

        /* Menu điều hướng */
        .admin-sidebar .admin-nav {
            display: flex;
            flex-direction: column;
            gap: 7px;
            padding: 20px 13px 25px;
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .admin-sidebar .admin-nav a {
            display: flex;
            align-items: center;
            min-height: 47px;
            padding: 12px 16px;
            border-radius: 9px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.25s ease;
            border-left: 3px solid transparent;
        }

        .admin-sidebar .admin-nav a:hover {
            background: rgba(255, 255, 255, 0.09);
            color: #ffffff;
            border-left-color: #38bdf8;
            padding-left: 20px;
        }

        .admin-sidebar .admin-nav a.active {
            background: linear-gradient(
                135deg,
                #2563eb,
                #1d4ed8
            );
            color: #ffffff;
            font-weight: 700;
            border-left-color: #7dd3fc;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
        }

        /* Thanh cuộn sidebar */
        .admin-sidebar .admin-nav::-webkit-scrollbar {
            width: 5px;
        }

        .admin-sidebar .admin-nav::-webkit-scrollbar-track {
            background: transparent;
        }

        .admin-sidebar .admin-nav::-webkit-scrollbar-thumb {
            background: #475569;
            border-radius: 10px;
        }

        .admin-sidebar .admin-nav::-webkit-scrollbar-thumb:hover {
            background: #64748b;
        }

        .admin-sidebar .admin-nav {
            scrollbar-width: thin;
            scrollbar-color: #475569 transparent;
        }

        /* =================================
           ĐIỀU CHỈNH VỊ TRÍ NỘI DUNG
        ================================= */

        .admin-layout {
            min-height: 100vh;
        }

        .admin-main {
            margin-left: 260px;
            width: calc(100% - 260px);
            min-width: 0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .admin-sidebar {
                width: 220px;
            }

            .admin-main {
                margin-left: 220px;
                width: calc(100% - 220px);
            }

            .admin-sidebar .admin-logo h2 {
                font-size: 20px;
            }

            .admin-sidebar .admin-nav a {
                font-size: 13px;
                padding: 11px 12px;
            }
        }

        @media (max-width: 480px) {
            .admin-sidebar {
                width: 190px;
            }

            .admin-main {
                margin-left: 190px;
                width: calc(100% - 190px);
            }

            .admin-sidebar .admin-logo {
                padding: 22px 10px;
            }

            .admin-sidebar .admin-logo h2 {
                font-size: 17px;
            }

            .admin-sidebar .admin-nav {
                padding: 15px 8px;
            }

            .admin-sidebar .admin-nav a {
                font-size: 12px;
                padding: 10px;
            }
        }


/* =========================================
   FIX SIDEBAR CHE KHUẤT NỘI DUNG ADMIN
========================================= */

.admin-layout {
    display: block !important;
    width: 100%;
    min-height: 100vh;
}

/* Sidebar */
.admin-layout > .admin-sidebar {
    position: fixed !important;
    top: 0;
    left: 0;
    bottom: 0;

    width: 260px !important;
    min-width: 260px;
    max-width: 260px;

    box-sizing: border-box !important;
    flex-shrink: 0;

    z-index: 1000;
}

/* Nội dung chính */
.admin-layout > .admin-main {
    position: relative !important;

    margin-left: 260px !important;
    margin-right: 0 !important;

    width: calc(100% - 260px) !important;
    max-width: calc(100% - 260px);

    min-width: 0;
    box-sizing: border-box !important;

    overflow-x: auto;
}

/* Máy tính bảng */
@media (max-width: 768px) {
    .admin-layout > .admin-sidebar {
        width: 220px !important;
        min-width: 220px;
        max-width: 220px;
    }

    .admin-layout > .admin-main {
        margin-left: 220px !important;
        width: calc(100% - 220px) !important;
        max-width: calc(100% - 220px);
    }
}

/* Điện thoại */
@media (max-width: 480px) {
    .admin-layout > .admin-sidebar {
        width: 190px !important;
        min-width: 190px;
        max-width: 190px;
    }

    .admin-layout > .admin-main {
        margin-left: 190px !important;
        width: calc(100% - 190px) !important;
        max-width: calc(100% - 190px);
    }
}

    </style>
</head>

<body>

<div class="admin-layout">

    <aside class="admin-sidebar">
        <div class="admin-logo">
            <h2>Gaming World</h2>
            <span>Trang quản trị</span>
        </div>

        <nav class="admin-nav">
            <a href="index.php" class="active">Tổng quan</a>
            <a href="orders.php">Quản lý đơn hàng</a>
            <a href="products.php">Quản lý sản phẩm</a>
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
                <h1>Tổng quan quản trị</h1>
                <p>Chào mừng bạn đến với hệ thống quản lý Gaming World.</p>
            </div>
        </header>

        <?php if ($success): ?>
            <div class="admin-alert success"><?= e($success) ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="admin-alert error"><?= e($error) ?></div>
        <?php endif; ?>

        <section class="admin-stats-grid">

            <div class="admin-stat-card">
                <span>Tổng sản phẩm</span>
                <strong><?= number_format($totalProducts) ?></strong>
            </div>

            <div class="admin-stat-card">
                <span>Tổng người dùng</span>
                <strong><?= number_format($totalUsers) ?></strong>
            </div>

            <div class="admin-stat-card">
                <span>Tổng đơn hàng</span>
                <strong><?= number_format($totalOrders) ?></strong>
            </div>

            <div class="admin-stat-card">
                <span>Đơn chờ xác nhận</span>
                <strong><?= number_format($pendingOrders) ?></strong>
            </div>

            <div class="admin-stat-card">
                <span>Danh mục đang hoạt động</span>
                <strong><?= number_format($totalCategories) ?></strong>
            </div>

            <div class="admin-stat-card">
                <span>Thương hiệu đang hoạt động</span>
                <strong><?= number_format($totalBrands) ?></strong>
            </div>

        </section>

        <section class="admin-dashboard-section">
            <div class="admin-section-heading">
                <h2>Doanh thu đơn hàng hoàn thành</h2>
            </div>

            <div class="admin-revenue-card">
                <strong><?= formatPrice($revenue) ?></strong>
                <p>Chỉ tính các đơn hàng có trạng thái Hoàn thành.</p>
            </div>
        </section>

        <section class="admin-dashboard-section">
            <div class="admin-section-heading">
                <h2>Đơn hàng mới nhất</h2>
                <a href="orders.php">Xem tất cả</a>
            </div>

            <div class="admin-table-wrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Mã đơn</th>
                            <th>Khách hàng</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                            <th>Ngày đặt</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if ($recentOrders): ?>
                        <?php foreach ($recentOrders as $order): ?>
                            <tr>
                                <td>#<?= (int) $order['id'] ?></td>
                                <td><?= e($order['fullname'] ?? 'Khách hàng') ?></td>
                                <td><?= formatPrice($order['total_amount']) ?></td>
                                <td>
                                    <?= e(
                                        $statusLabels[$order['status']]
                                        ?? $order['status']
                                    ) ?>
                                </td>
                                <td>
                                    <?= e(date(
                                        'd/m/Y H:i',
                                        strtotime($order['created_at'])
                                    )) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="admin-empty">
                                Chưa có đơn hàng nào.
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>

    </main>
</div>

</body>
</html>
