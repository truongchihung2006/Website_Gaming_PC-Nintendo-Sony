
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> - Gaming World Admin</title>

    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="../assets/css/admin.css">
    

<style>
    /* ======================================
       ORDERS SIDEBAR - CSS RIÊNG
    ====================================== */

    .orders-sidebar {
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

    .orders-sidebar .admin-logo {
        padding: 28px 15px;
        text-align: center;
        color: #fff;
        font-size: 23px;
        font-weight: 800;
        border-bottom: 1px solid rgba(255,255,255,.1);
        flex-shrink: 0;
    }

    .orders-sidebar .admin-logo small {
        display: block;
        margin-top: 7px;
        color: #94a3b8;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 2px;
    }

    .orders-sidebar nav {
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

    .orders-sidebar nav a {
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

    .orders-sidebar nav a:hover {
        background: rgba(255,255,255,.09);
        color: #fff;
        border-left-color: #38bdf8;
        padding-left: 20px;
    }

    .orders-sidebar nav a.active {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #fff;
        font-weight: 700;
        border-left-color: #7dd3fc;
        box-shadow: 0 4px 12px rgba(37,99,235,.25);
    }

    .orders-sidebar nav::-webkit-scrollbar {
        width: 5px;
    }

    .orders-sidebar nav::-webkit-scrollbar-thumb {
        background: #475569;
        border-radius: 10px;
    }

    /* ======================================
       BỐ CỤC TRANG ĐƠN HÀNG
    ====================================== */

    .orders-layout {
        min-height: 100vh;
    }

    .orders-layout > .orders-main {
        margin-left: 260px;
        width: calc(100% - 260px);
        min-width: 0;
        box-sizing: border-box;
    }

    @media (max-width: 768px) {
        .orders-sidebar {
            width: 220px;
        }

        .orders-layout > .orders-main {
            margin-left: 220px;
            width: calc(100% - 220px);
        }

        .orders-sidebar .admin-logo {
            font-size: 20px;
        }

        .orders-sidebar nav a {
            font-size: 13px;
            padding: 11px 12px;
        }
    }

    @media (max-width: 480px) {
        .orders-sidebar {
            width: 190px;
        }

        .orders-layout > .orders-main {
            margin-left: 190px;
            width: calc(100% - 190px);
        }

        .orders-sidebar .admin-logo {
            font-size: 17px;
        }

        .orders-sidebar nav {
            padding: 15px 8px;
        }

        .orders-sidebar nav a {
            font-size: 12px;
            padding: 10px;
        }
    }


/* =========================================
   ORDERS PAGE - GAMING DASHBOARD THEME
   Không thay đổi cấu trúc sidebar
========================================= */

/* LOGO */

.orders-sidebar .admin-logo {
    padding: 28px 15px;
    text-align: center;
    flex-shrink: 0;
}

.orders-sidebar .admin-logo h2 {
    font-size: 30px;
    font-weight: 800;
    margin: 0;

    background: linear-gradient(
        90deg,
        #22d3ee,
        #818cf8,
        #a78bfa
    );

    -webkit-background-clip: text;
    background-clip: text;
    -webkit-text-fill-color: transparent;
}

.orders-sidebar .admin-logo span {
    display: block;
    margin-top: 9px;

    color: #a8b4c7;
    font-size: 14px;
    font-weight: 700;
    letter-spacing: 2px;
}

/* MAIN CONTENT */

.orders-layout {
    background: #0b1020;
    min-height: 100vh;
}

.orders-layout > .orders-main {
    padding: 38px 42px;
    color: #f1f5f9;
    background: #0b1020;
}

/* TOPBAR */

.orders-main .admin-topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 35px;
}

.orders-main .admin-topbar h1 {
    color: #f1f5f9;
    font-size: 27px;
    font-weight: 800;
    margin-bottom: 9px;
}

.orders-main .admin-topbar p {
    color: #94a3b8;
    font-size: 13px;
}

.orders-main .admin-user {
    color: #cbd5e1;
    background: #151f35;
    border: 1px solid rgba(148,163,184,.13);
    padding: 12px 18px;
    border-radius: 10px;
    font-size: 12px;
    font-weight: 600;
}

/* STATISTICS */

.orders-main .admin-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 20px;
    margin-bottom: 35px;
}

.orders-main .admin-stat-card {
    padding: 25px;
    position: relative;
    overflow: hidden;

    background: linear-gradient(
        145deg,
        #192641,
        #121b30
    );

    border: 1px solid rgba(148,163,184,.13);
    border-radius: 14px;

    transition: .3s;
}

.orders-main .admin-stat-card:hover {
    transform: translateY(-5px);
    border-color: rgba(99,102,241,.5);
    box-shadow: 0 12px 30px rgba(0,0,0,.2);
}

.orders-main .admin-stat-card span {
    display: block;
    color: #94a3b8;
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 17px;
}

.orders-main .admin-stat-card strong {
    display: block;
    font-size: 30px;
    font-weight: 800;
    color: #f1f5f9;
}

/* CONTENT CARD */

.orders-main .admin-content-card {
    background: #151f35;
    border: 1px solid rgba(148,163,184,.13);
    border-radius: 14px;
    padding: 27px;
    margin-bottom: 28px;

    box-shadow: 0 8px 25px rgba(0,0,0,.12);
}

/* FILTER FORM */

.orders-main .admin-filter-form {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 12px;
    margin-bottom: 24px;
}

.orders-main .admin-filter-form input,
.orders-main .admin-filter-form select {
    min-height: 44px;
    padding: 11px 14px;

    background: #0e172a;
    border: 1px solid #293750;
    border-radius: 9px;

    color: #f1f5f9;
    font-family: inherit;
    font-size: 12px;
    outline: none;
    transition: .25s;
}

.orders-main .admin-filter-form input {
    flex: 1;
    min-width: 220px;
}

.orders-main .admin-filter-form select {
    min-width: 160px;
}

.orders-main .admin-filter-form input:focus,
.orders-main .admin-filter-form select:focus {
    border-color: #6366f1;
    box-shadow: 0 0 0 3px rgba(99,102,241,.13);
}

/* BUTTONS */

.orders-main .admin-btn {
    display: inline-flex;
    justify-content: center;
    align-items: center;

    padding: 12px 18px;
    border: none;
    border-radius: 8px;

    background: linear-gradient(110deg,#6366f1,#4f46e5);
    color: #fff;

    font-family: inherit;
    font-size: 11px;
    font-weight: 700;

    cursor: pointer;
    transition: .25s;
    white-space: nowrap;
}

.orders-main .admin-btn:hover {
    background: linear-gradient(110deg,#818cf8,#6366f1);
    transform: translateY(-2px);
}

.orders-main .admin-btn-light {
    background: #26344c;
    color: #cbd5e1;
    border: 1px solid rgba(148,163,184,.13);
}

.orders-main .admin-btn-light:hover {
    background: #34445f;
    color: #fff;
}

/* TABLE */

.orders-main .admin-table-wrapper {
    width: 100%;
    overflow-x: auto;
    border: 1px solid rgba(148,163,184,.13);
    border-radius: 11px;
}

.orders-main .admin-table {
    width: 100%;
    min-width: 950px;
    border-collapse: collapse;
    text-align: left;
}

.orders-main .admin-table thead {
    background: #1b2942;
}

.orders-main .admin-table th {
    padding: 17px 18px;
    color: #a5b4fc;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    white-space: nowrap;
}

.orders-main .admin-table td {
    padding: 17px 18px;
    color: #dbe4f0;
    font-size: 12px;
    border-top: 1px solid rgba(148,163,184,.13);
}

.orders-main .admin-table tbody tr {
    transition: .2s;
}

.orders-main .admin-table tbody tr:hover {
    background: rgba(99,102,241,.07);
}

.orders-main .admin-table td strong {
    color: #f1f5f9;
}

.orders-main .admin-table td small {
    display: block;
    margin-top: 5px;
    color: #94a3b8;
    font-size: 11px;
}

.orders-main .admin-empty {
    text-align: center;
    padding: 35px !important;
    color: #94a3b8 !important;
}

/* ORDER STATUS */

.orders-main .admin-status,
.orders-main .admin-payment-status {
    display: inline-flex;
    align-items: center;
    justify-content: center;

    padding: 6px 11px;
    border-radius: 30px;

    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.orders-main .status-pending {
    color: #fbbf24;
    background: rgba(245,158,11,.12);
    border: 1px solid rgba(245,158,11,.2);
}

.orders-main .status-confirmed {
    color: #60a5fa;
    background: rgba(59,130,246,.12);
    border: 1px solid rgba(59,130,246,.2);
}

.orders-main .status-processing {
    color: #c084fc;
    background: rgba(168,85,247,.12);
    border: 1px solid rgba(168,85,247,.2);
}

.orders-main .status-shipping {
    color: #22d3ee;
    background: rgba(34,211,238,.12);
    border: 1px solid rgba(34,211,238,.2);
}

.orders-main .status-completed {
    color: #4ade80;
    background: rgba(34,197,94,.12);
    border: 1px solid rgba(34,197,94,.2);
}

.orders-main .status-cancelled {
    color: #f87171;
    background: rgba(239,68,68,.12);
    border: 1px solid rgba(239,68,68,.2);
}

.orders-main .admin-payment-status {
    color: #4ade80;
    background: rgba(34,197,94,.12);
}

/* DETAIL LINK */

.orders-main .admin-detail-link {
    display: inline-flex;
    padding: 8px 13px;

    color: #22d3ee;
    background: rgba(34,211,238,.1);
    border: 1px solid rgba(34,211,238,.2);
    border-radius: 7px;

    font-size: 11px;
    font-weight: 700;
    transition: .2s;
}

.orders-main .admin-detail-link:hover {
    background: rgba(34,211,238,.23);
}

/* PAGINATION */

.orders-main .admin-pagination {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 8px;
    margin-top: 25px;
}

.orders-main .admin-pagination a {
    display: flex;
    align-items: center;
    justify-content: center;

    min-width: 36px;
    height: 36px;
    padding: 0 10px;

    color: #cbd5e1;
    background: #26344c;
    border-radius: 8px;

    font-size: 12px;
    font-weight: 600;
    transition: .2s;
}

.orders-main .admin-pagination a:hover,
.orders-main .admin-pagination a.active {
    color: #fff;
    background: #4f46e5;
}

/* RESPONSIVE */

@media (max-width: 1100px) {
    .orders-layout > .orders-main {
        padding: 30px 25px;
    }

    .orders-main .admin-stats {
        grid-template-columns: repeat(2,minmax(0,1fr));
    }
}

@media (max-width: 768px) {
    .orders-layout > .orders-main {
        padding: 25px 16px;
    }

    .orders-main .admin-topbar {
        align-items: flex-start;
        flex-direction: column;
    }

    .orders-main .admin-content-card {
        padding: 19px;
    }

    .orders-main .admin-filter-form input {
        flex-basis: 100%;
    }
}

@media (max-width: 480px) {
    .orders-main .admin-stats {
        grid-template-columns: 1fr;
    }

    .orders-main .admin-stat-card strong {
        font-size: 25px;
    }
}

</style>

</head>
<body>

<div class="admin-wrapper orders-layout">

    <aside class="orders-sidebar">
        <div class="admin-logo">
            <h2>GAMING WORLD</h2>
            <small>Trang quản trị</small>
        </div>

        <nav>
            <a href="index.php">Tổng quan</a>
            <a href="orders.php" class="active">Quản lý đơn hàng</a>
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

    <main class="admin-main orders-main">

        <header class="admin-topbar">
            <div>
                <h1>Quản lý đơn hàng</h1>
                <p>Quản lý và theo dõi các đơn hàng của khách hàng.</p>
            </div>

            <div class="admin-user">
                Xin chào, <?= e($_SESSION['fullname'] ?? 'Admin') ?>
            </div>
        </header>

        <section class="admin-stats">

            <div class="admin-stat-card">
                <span>Tổng đơn hàng</span>
                <strong><?= (int) $stats['total'] ?></strong>
            </div>

            <div class="admin-stat-card">
                <span>Chờ xác nhận</span>
                <strong><?= (int) $stats['pending'] ?></strong>
            </div>

            <div class="admin-stat-card">
                <span>Đang giao hàng</span>
                <strong><?= (int) $stats['shipping'] ?></strong>
            </div>

            <div class="admin-stat-card">
                <span>Hoàn thành</span>
                <strong><?= (int) $stats['completed'] ?></strong>
            </div>

            <div class="admin-stat-card">
                <span>Đã hủy</span>
                <strong><?= (int) $stats['cancelled'] ?></strong>
            </div>

        </section>

        <section class="admin-content-card">

            <form method="GET" action="orders.php"
                  class="admin-filter-form">

                <input type="text"
                       name="keyword"
                       value="<?= e($keyword) ?>"
                       placeholder="Tìm mã đơn hàng hoặc tên người nhận...">

                <select name="status">
                    <option value="">Tất cả trạng thái</option>

                    <?php foreach ($allowedStatuses as $value): ?>
                        <option value="<?= e($value) ?>"
                            <?= $status === $value ? 'selected' : '' ?>>
                            <?= e(adminOrderStatus($value)) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <button type="submit" class="admin-btn">
                    Tìm kiếm
                </button>

                <a href="orders.php" class="admin-btn admin-btn-light">
                    Đặt lại
                </a>

            </form>

            <div class="admin-table-wrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Mã đơn</th>
                            <th>Khách hàng</th>
                            <th>Số sản phẩm</th>
                            <th>Tổng tiền</th>
                            <th>Thanh toán</th>
                            <th>Trạng thái</th>
                            <th>Ngày đặt</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (empty($orders)): ?>
                            <tr>
                                <td colspan="8" class="admin-empty">
                                    Không tìm thấy đơn hàng nào.
                                </td>
                            </tr>
                        <?php else: ?>

                            <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td>
                                        <strong>
                                            #<?= (int) $order['id'] ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <strong>
                                            <?= e($order['shipping_name']) ?>
                                        </strong>
                                        <small>
                                            <?= e($order['shipping_phone']) ?>
                                        </small>
                                    </td>

                                    <td>
                                        <?= (int) $order['item_count'] ?>
                                    </td>

                                    <td class="admin-money">
                                        <?= formatPrice($order['total_amount']) ?>
                                    </td>

                                    <td>
                                        <span class="admin-payment-status">
                                            <?= e(adminPaymentStatus(
                                                $order['payment_status']
                                            )) ?>
                                        </span>
                                        <small>
                                            <?= e(adminPaymentMethod(
                                                $order['payment_method']
                                            )) ?>
                                        </small>
                                    </td>

                                    <td>
                                        <span class="admin-status status-<?= e($order['status']) ?>">
                                            <?= e(adminOrderStatus($order['status'])) ?>
                                        </span>
                                    </td>

                                    <td>
                                        <?= e(date(
                                            'd/m/Y H:i',
                                            strtotime($order['created_at'])
                                        )) ?>
                                    </td>

                                    <td>
                                        <a class="admin-detail-link"
                                           href="order-detail.php?id=<?= (int) $order['id'] ?>">
                                            Chi tiết
                                        </a>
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
                            href="?keyword=<?= urlencode($keyword) ?>&status=<?= urlencode($status) ?>&page=<?= $i ?>"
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
