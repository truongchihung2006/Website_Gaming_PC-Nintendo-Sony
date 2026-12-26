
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
       ORDER DETAIL SIDEBAR - CSS RIÊNG
    ====================================== */

    .order-detail-sidebar {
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

    .order-detail-sidebar .admin-logo {
        padding: 28px 15px;
        text-align: center;
        color: #fff;
        font-size: 23px;
        font-weight: 800;
        border-bottom: 1px solid rgba(255,255,255,.1);
        flex-shrink: 0;
    }

    .order-detail-sidebar .admin-logo small {
        display: block;
        margin-top: 7px;
        color: #94a3b8;
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 2px;
    }

    .order-detail-sidebar nav {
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

    .order-detail-sidebar nav a {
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

    .order-detail-sidebar nav a:hover {
        background: rgba(255,255,255,.09);
        color: #fff;
        border-left-color: #38bdf8;
        padding-left: 20px;
    }

    .order-detail-sidebar nav a.active {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #fff;
        font-weight: 700;
        border-left-color: #7dd3fc;
        box-shadow: 0 4px 12px rgba(37,99,235,.25);
    }

    .order-detail-sidebar nav::-webkit-scrollbar {
        width: 5px;
    }

    .order-detail-sidebar nav::-webkit-scrollbar-thumb {
        background: #475569;
        border-radius: 10px;
    }

    /* ======================================
       BỐ CỤC TRANG CHI TIẾT ĐƠN HÀNG
    ====================================== */

    .order-detail-layout {
        min-height: 100vh;
    }

    .order-detail-layout > .order-detail-main {
        margin-left: 260px;
        width: calc(100% - 260px);
        min-width: 0;
        box-sizing: border-box;
    }

    @media (max-width: 768px) {
        .order-detail-sidebar {
            width: 220px;
        }

        .order-detail-layout > .order-detail-main {
            margin-left: 220px;
            width: calc(100% - 220px);
        }

        .order-detail-sidebar .admin-logo {
            font-size: 20px;
        }

        .order-detail-sidebar nav a {
            font-size: 13px;
            padding: 11px 12px;
        }
    }

    @media (max-width: 480px) {
        .order-detail-sidebar {
            width: 190px;
        }

        .order-detail-layout > .order-detail-main {
            margin-left: 190px;
            width: calc(100% - 190px);
        }

        .order-detail-sidebar .admin-logo {
            font-size: 17px;
        }

        .order-detail-sidebar nav {
            padding: 15px 8px;
        }

        .order-detail-sidebar nav a {
            font-size: 12px;
            padding: 10px;
        }
    }


/* =========================================
   ORDER DETAIL - GAMING DASHBOARD THEME
   Không thay đổi cấu trúc sidebar
========================================= */

/* LOGO */

.order-detail-sidebar .admin-logo {
    padding: 28px 15px;
    text-align: center;
    flex-shrink: 0;
}

.order-detail-sidebar .admin-logo h2 {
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

.order-detail-sidebar .admin-logo span {
    display: block;
    margin-top: 9px;

    color: #a8b4c7;
    font-size: 14px;
    font-weight: 700;
    letter-spacing: 2px;
}

/* MAIN */

.order-detail-layout {
    min-height: 100vh;
    background: #0b1020;
}

.order-detail-layout > .order-detail-main {
    padding: 38px 42px;
    background: #0b1020;
    color: #f1f5f9;
}

/* TOPBAR */

.order-detail-main .admin-topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    margin-bottom: 35px;
}

.order-detail-main .admin-topbar h1 {
    font-size: 27px;
    font-weight: 800;
    color: #f1f5f9;
    margin-bottom: 9px;
}

.order-detail-main .admin-topbar p {
    color: #94a3b8;
    font-size: 13px;
}

/* CONTENT CARDS */

.order-detail-main .admin-content-card {
    padding: 27px;
    margin-bottom: 28px;

    background: #151f35;
    border: 1px solid rgba(148,163,184,.13);
    border-radius: 14px;

    box-shadow: 0 8px 25px rgba(0,0,0,.12);
}

.order-detail-main .admin-content-card h2 {
    color: #f1f5f9;
    font-size: 17px;
    font-weight: 700;
    margin-bottom: 24px;
}

/* TWO COLUMN INFORMATION */

.order-detail-main .admin-detail-grid {
    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));
    gap: 22px;
    margin-bottom: 28px;
}

.order-detail-main .admin-detail-grid .admin-content-card {
    margin-bottom: 0;
    min-width: 0;
}

/* INFORMATION LIST */

.order-detail-main .admin-info-list {
    display: flex;
    flex-direction: column;
    gap: 0;
}

.order-detail-main .admin-info-list p {
    padding: 13px 0;
    border-bottom: 1px solid rgba(148,163,184,.12);

    color: #cbd5e1;
    font-size: 12px;
    line-height: 1.7;
}

.order-detail-main .admin-info-list p:first-child {
    padding-top: 0;
}

.order-detail-main .admin-info-list p:last-child {
    border-bottom: none;
}

.order-detail-main .admin-info-list strong {
    display: inline-block;
    min-width: 145px;
    color: #94a3b8;
}

/* CURRENT STATUS */

.order-detail-main .admin-current-status {
    display: inline-flex;
    align-items: center;

    padding: 10px 17px;
    margin-bottom: 22px;

    color: #22d3ee;
    background: rgba(34,211,238,.1);
    border: 1px solid rgba(34,211,238,.2);
    border-radius: 9px;

    font-size: 13px;
    font-weight: 700;
}

/* FORM */

.order-detail-main .form-group {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-bottom: 20px;
}

.order-detail-main .form-group label {
    color: #cbd5e1;
    font-size: 12px;
    font-weight: 600;
}

.order-detail-main .form-control {
    width: 100%;
    min-height: 44px;
    padding: 12px 14px;

    color: #f1f5f9;
    background: #0e172a;

    border: 1px solid #293750;
    border-radius: 9px;

    font-family: inherit;
    font-size: 12px;
    outline: none;
    transition: .25s;
}

.order-detail-main .form-control:focus {
    border-color: #6366f1;
    box-shadow: 0 0 0 3px rgba(99,102,241,.13);
}

/* BUTTONS */

.order-detail-main .admin-btn {
    display: inline-flex;
    justify-content: center;
    align-items: center;

    padding: 12px 19px;

    color: white;
    background: linear-gradient(110deg,#6366f1,#4f46e5);

    border: none;
    border-radius: 8px;

    font-family: inherit;
    font-size: 11px;
    font-weight: 700;

    cursor: pointer;
    transition: .25s;
}

.order-detail-main .admin-btn:hover {
    background: linear-gradient(110deg,#818cf8,#6366f1);
    transform: translateY(-2px);
}

.order-detail-main .admin-btn-light {
    color: #cbd5e1;
    background: #26344c;
    border: 1px solid rgba(148,163,184,.13);
}

.order-detail-main .admin-btn-light:hover {
    color: white;
    background: #34445f;
}

/* MUTED TEXT */

.order-detail-main .admin-muted {
    color: #94a3b8;
    font-size: 12px;
    line-height: 1.7;
}

/* TABLE */

.order-detail-main .admin-table-wrapper {
    width: 100%;
    overflow-x: auto;
    border: 1px solid rgba(148,163,184,.13);
    border-radius: 11px;
}

.order-detail-main .admin-table {
    width: 100%;
    min-width: 700px;
    border-collapse: collapse;
    text-align: left;
}

.order-detail-main .admin-table thead {
    background: #1b2942;
}

.order-detail-main .admin-table th {
    padding: 17px 18px;

    color: #a5b4fc;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    white-space: nowrap;
}

.order-detail-main .admin-table td {
    padding: 17px 18px;

    color: #dbe4f0;
    font-size: 12px;

    border-top: 1px solid rgba(148,163,184,.13);
}

.order-detail-main .admin-table tbody tr {
    transition: .2s;
}

.order-detail-main .admin-table tbody tr:hover {
    background: rgba(99,102,241,.07);
}

.order-detail-main .admin-table td strong {
    color: #f1f5f9;
}

.order-detail-main .admin-empty {
    text-align: center;
    padding: 35px !important;
    color: #94a3b8 !important;
}

/* PRODUCT IN ORDER */

.order-detail-main .admin-order-product {
    display: flex;
    align-items: center;
    gap: 12px;
    min-width: 180px;
}

.order-detail-main .admin-order-product img {
    width: 55px;
    height: 55px;
    object-fit: contain;

    padding: 4px;

    background: #0e172a;
    border: 1px solid rgba(148,163,184,.15);
    border-radius: 8px;
}

.order-detail-main .admin-order-product strong {
    color: #f1f5f9;
    font-size: 12px;
}

/* TOTAL PRICE */

.order-detail-main .admin-order-total {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 15px;

    padding: 22px 5px 0;

    color: #cbd5e1;
    font-size: 14px;
    font-weight: 600;
}

.order-detail-main .admin-order-total strong {
    color: #22d3ee;
    font-size: 23px;
    font-weight: 800;
}

/* PAYMENT FORM */

.order-detail-main .admin-payment-form {
    margin-top: 25px;
    padding-top: 22px;
    border-top: 1px solid rgba(148,163,184,.13);
}

/* ALERTS */

.order-detail-main .alert {
    padding: 15px 18px;
    margin-bottom: 20px;
    border-radius: 9px;
    font-size: 12px;
    font-weight: 600;
}

.order-detail-main .alert-success {
    color: #4ade80;
    background: rgba(34,197,94,.1);
    border: 1px solid rgba(34,197,94,.25);
}

.order-detail-main .alert-error {
    color: #f87171;
    background: rgba(239,68,68,.1);
    border: 1px solid rgba(239,68,68,.25);
}

/* RESPONSIVE */

@media (max-width: 1100px) {
    .order-detail-layout > .order-detail-main {
        padding: 30px 25px;
    }

    .order-detail-main .admin-detail-grid {
        gap: 15px;
    }
}

@media (max-width: 768px) {
    .order-detail-layout > .order-detail-main {
        padding: 25px 16px;
    }

    .order-detail-main .admin-topbar {
        align-items: flex-start;
        flex-direction: column;
    }

    .order-detail-main .admin-detail-grid {
        grid-template-columns: 1fr;
    }

    .order-detail-main .admin-content-card {
        padding: 19px;
    }

    .order-detail-main .admin-info-list strong {
        min-width: 120px;
    }

    .order-detail-main .admin-order-total {
        flex-wrap: wrap;
    }
}

@media (max-width: 480px) {
    .order-detail-main .admin-topbar h1 {
        font-size: 21px;
    }

    .order-detail-main .admin-order-total strong {
        font-size: 19px;
    }
}

</style>

</head>
<body>

<div class="admin-wrapper order-detail-layout">

    <aside class="order-detail-sidebar">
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

    <main class="admin-main order-detail-main">

        <header class="admin-topbar">
            <div>
                <h1>Đơn hàng #<?= (int) $order['id'] ?></h1>
                <p>Thông tin và xử lý đơn hàng.</p>
            </div>

            <a href="orders.php" class="admin-btn admin-btn-light">
                Quay lại danh sách
            </a>
        </header>

        <?php if ($success !== ''): ?>
            <div class="alert alert-success">
                <?= e($success) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $error): ?>
                    <p><?= e($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="admin-detail-grid">

            <section class="admin-content-card">
                <h2>Thông tin khách hàng</h2>

                <div class="admin-info-list">
                    <p>
                        <strong>Người nhận:</strong>
                        <?= e($order['fullname']) ?>
                    </p>

                    <p>
                        <strong>Email tài khoản:</strong>
                        <?= e($order['email'] ?? 'Không có') ?>
                    </p>

                    <p>
                        <strong>Số điện thoại:</strong>
                        <?= e($order['phone']) ?>
                    </p>

                    <p>
                        <strong>Địa chỉ giao hàng:</strong>
                        <?= e($order['address']) ?>
                    </p>

                    <p>
                        <strong>Ghi chú:</strong>
                        <?= e($order['note'] ?? 'Không có') ?>
                    </p>

                    <p>
                        <strong>Ngày đặt:</strong>
                        <?= e(date(
                            'd/m/Y H:i',
                            strtotime($order['created_at'])
                        )) ?>
                    </p>
                </div>
            </section>

            <section class="admin-content-card">
                <h2>Trạng thái đơn hàng</h2>

                <p class="admin-current-status">
                    <?= e(detailOrderStatus($order['status'])) ?>
                </p>

                <?php
                $transitions = [
                    'pending' => ['confirmed', 'cancelled'],
                    'confirmed' => ['processing', 'cancelled'],
                    'processing' => ['shipping', 'cancelled'],
                    'shipping' => ['completed'],
                    'completed' => [],
                    'cancelled' => []
                ];

                $availableStatuses = $transitions[$order['status']] ?? [];
                ?>

                <?php if (!empty($availableStatuses)): ?>
                    <form method="POST" action="">
                        <input type="hidden" name="csrf_token"
                               value="<?= e(csrfToken()) ?>">
                        <input type="hidden" name="action"
                               value="update_order_status">

                        <div class="form-group">
                            <label>Cập nhật trạng thái</label>

                            <select name="status" class="form-control" required>
                                <option value="">Chọn trạng thái mới</option>

                                <?php foreach ($availableStatuses as $value): ?>
                                    <option value="<?= e($value) ?>">
                                        <?= e(detailOrderStatus($value)) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <button type="submit" class="admin-btn">
                            Cập nhật đơn hàng
                        </button>
                    </form>
                <?php else: ?>
                    <p class="admin-muted">
                        Đơn hàng đã kết thúc, không còn trạng thái để cập nhật.
                    </p>
                <?php endif; ?>
            </section>

        </div>

        <section class="admin-content-card">
            <h2>Sản phẩm trong đơn hàng</h2>

            <div class="admin-table-wrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Sản phẩm</th>
                            <th>Phiên bản</th>
                            <th>Đơn giá</th>
                            <th>Số lượng</th>
                            <th>Thành tiền</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($orderItems as $item): ?>
                            <tr>
                                <td>
                                    <div class="admin-order-product">
                                        <?php if (!empty($item['thumbnail'])): ?>
                                            <img
                                                src="../<?= e($item['thumbnail']) ?>"
                                                alt="<?= e($item['name'] ?? 'Sản phẩm') ?>">
                                        <?php endif; ?>

                                        <strong>
                                            <?= e($item['name'] ?? 'Sản phẩm đã bị xóa') ?>
                                        </strong>
                                    </div>
                                </td>

                                <td>
                                    <?php if ($item['variant_id'] !== null): ?>
                                        <?= e($item['variant_name'] ?? '') ?>
                                        <?= $item['color'] ? ' - ' . e($item['color']) : '' ?>
                                        <?= $item['storage'] ? ' - ' . e($item['storage']) : '' ?>
                                    <?php else: ?>
                                        Không có
                                    <?php endif; ?>
                                </td>

                                <td><?= formatPrice($item['price']) ?></td>

                                <td><?= (int) $item['quantity'] ?></td>

                                <td class="admin-money">
                                    <?= formatPrice(
                                        $item['price'] * $item['quantity']
                                    ) ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                        <?php if (empty($orderItems)): ?>
                            <tr>
                                <td colspan="5" class="admin-empty">
                                    Đơn hàng chưa có sản phẩm.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="admin-order-total">
                Tổng tiền:
                <strong><?= formatPrice($order['total_amount']) ?></strong>
            </div>
        </section>

        <section class="admin-content-card">
            <h2>Thông tin thanh toán</h2>

            <?php if ($payment): ?>

                <div class="admin-info-list">
                    <p>
                        <strong>Người nhận:</strong>
                        <?= e($order['fullname'] ?? '') ?>
                    </p>

                    <p>
                        <strong>Email tài khoản:</strong>
                        <?= e($order['email'] ?? 'Không có') ?>
                    </p>

                    <p>
                        <strong>Số điện thoại:</strong>
                        <?= e($order['phone'] ?? '') ?>
                    </p>

                    <p>
                        <strong>Địa chỉ giao hàng:</strong>
                        <?= e($order['address'] ?? '') ?>
                    </p>

                    <p>
                        <strong>Ghi chú:</strong>
                        <?= e($order['note'] ?? 'Không có') ?>
                    </p>

                    <p>
                        <strong>Ngày đặt:</strong>
                        <?= e(date(
                            'd/m/Y H:i',
                            strtotime($order['created_at'])
                        )) ?>
                    </p>
                </div>

                <?php if ($order['status'] !== 'cancelled'): ?>
                    <form method="POST" action="" class="admin-payment-form">
                        <input type="hidden" name="csrf_token"
                               value="<?= e(csrfToken()) ?>">
                        <input type="hidden" name="action"
                               value="update_payment_status">

                        <div class="form-group">
                            <label>Cập nhật trạng thái thanh toán</label>

                            <select name="payment_status"
                                    class="form-control" required>
                                <option value="pending">Chờ thanh toán</option>
                                <option value="paid">Đã thanh toán</option>
                                <option value="failed">Thanh toán thất bại</option>
                                <option value="refunded">Đã hoàn tiền</option>
                            </select>
                        </div>

                        <button type="submit" class="admin-btn">
                            Cập nhật thanh toán
                        </button>
                    </form>
                <?php endif; ?>

            <?php else: ?>
                <p class="admin-muted">
                    Chưa có thông tin thanh toán.
                </p>
            <?php endif; ?>
        </section>

    </main>
</div>

</body>
</html>
