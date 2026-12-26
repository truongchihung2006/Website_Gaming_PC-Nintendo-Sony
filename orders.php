
<?php
require_once __DIR__ . '/includes/functions.php';

requireLogin();

$pageTitle = 'Đơn hàng của tôi';

$userId = (int) $_SESSION['user_id'];

/*
|--------------------------------------------------------------------------
| Chuyển trạng thái đơn hàng thành tiếng Việt
|--------------------------------------------------------------------------
*/
function getOrderStatusLabel(string $status): string
{
    $statuses = [
        'pending'    => 'Chờ xác nhận',
        'confirmed'  => 'Đã xác nhận',
        'processing' => 'Đang xử lý',
        'shipping'   => 'Đang giao hàng',
        'completed'  => 'Hoàn thành',
        'cancelled'  => 'Đã hủy'
    ];

    return $statuses[$status] ?? 'Chưa xác định';
}

/*
|--------------------------------------------------------------------------
| Chuyển trạng thái thành class CSS
|--------------------------------------------------------------------------
*/
function getOrderStatusClass(string $status): string
{
    $classes = [
        'pending'    => 'status-pending',
        'confirmed'  => 'status-confirmed',
        'processing' => 'status-processing',
        'shipping'   => 'status-shipping',
        'completed'  => 'status-completed',
        'cancelled'  => 'status-cancelled'
    ];

    return $classes[$status] ?? 'status-unknown';
}

/*
|--------------------------------------------------------------------------
| Chuyển phương thức thanh toán thành tiếng Việt
|--------------------------------------------------------------------------
*/
function getPaymentMethodLabel(string $method): string
{
    $methods = [
        'cod'           => 'Thanh toán khi nhận hàng (COD)',
        'bank_transfer' => 'Chuyển khoản ngân hàng',
        'e_wallet'      => 'Ví điện tử'
    ];

    return $methods[$method] ?? 'Phương thức khác';
}

/*
|--------------------------------------------------------------------------
| Lấy danh sách đơn hàng của người dùng
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare(
    "SELECT
        id,
        user_id,
        order_code,
        fullname,
        phone,
        address,
        total_amount,
        shipping_fee,
        note,
        payment_method,
        status
     FROM orders
     WHERE user_id = :user_id
     ORDER BY id DESC"
);

$stmt->execute([
    'user_id' => $userId
]);

$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

/*
|--------------------------------------------------------------------------
| Xác định đơn hàng vừa đặt thành công
|--------------------------------------------------------------------------
*/
$lastOrderId = isset($_SESSION['last_order_id'])
    ? (int) $_SESSION['last_order_id']
    : 0;

$lastOrderCode = '';

if ($lastOrderId > 0) {
    foreach ($orders as $order) {
        if ((int) $order['id'] === $lastOrderId) {
            $lastOrderCode = $order['order_code'];
            break;
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>


<style>
/* ========================================
   MY ORDERS - GAMING STORE
======================================== */

.orders-container {
    max-width: 1200px;
    margin: 45px auto 70px;
    padding: 0 22px;
    color: #263244;
}

.orders-heading {
    margin-bottom: 30px;
}

.orders-heading h1 {
    margin: 0 0 10px;
    color: #172033;
    font-size: 30px;
    font-weight: 800;
}

.orders-heading p {
    margin: 0;
    color: #778293;
    font-size: 15px;
    line-height: 1.6;
}

/* ========================================
   SUCCESS MESSAGE
======================================== */

.orders-container .alert-success {
    margin-bottom: 25px;
    padding: 17px 20px;
    color: #166534;
    background: #f0fdf4;
    border: 1px solid #bbf7d0;
    border-left: 5px solid #22c55e;
    border-radius: 10px;
    font-size: 14px;
    line-height: 1.6;
}

.orders-container .alert-success p {
    margin: 5px 0 0;
}

/* ========================================
   ORDERS LIST
======================================== */

.orders-list {
    display: flex;
    flex-direction: column;
    gap: 22px;
}

.order-card {
    overflow: hidden;
    background: #ffffff;
    border: 1px solid #e5eaf0;
    border-radius: 14px;
    box-shadow: 0 4px 16px rgba(20, 30, 50, 0.05);
    transition: all 0.25s ease;
}

.order-card:hover {
    border-color: #cbd5e1;
    box-shadow: 0 9px 24px rgba(20, 30, 50, 0.09);
    transform: translateY(-2px);
}

/* ========================================
   ORDER HEADER
======================================== */

.order-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 18px;
    padding: 22px 25px;
    background: #f8fafc;
    border-bottom: 1px solid #edf0f4;
}

.order-header-info h3 {
    margin: 0 0 7px;
    color: #1e293b;
    font-size: 18px;
    font-weight: 800;
}

.order-header-info p {
    margin: 0;
    color: #8992a0;
    font-size: 13px;
}

/* ========================================
   ORDER STATUS
======================================== */

.order-status {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 8px 14px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.status-pending {
    color: #a16207;
    background: #fef9c3;
}

.status-confirmed {
    color: #1d4ed8;
    background: #dbeafe;
}

.status-processing {
    color: #6d28d9;
    background: #ede9fe;
}

.status-shipping {
    color: #0369a1;
    background: #e0f2fe;
}

.status-completed {
    color: #15803d;
    background: #dcfce7;
}

.status-cancelled {
    color: #b91c1c;
    background: #fee2e2;
}

.status-unknown {
    color: #475569;
    background: #e2e8f0;
}

/* ========================================
   ORDER INFORMATION
======================================== */

.order-card-body {
    display: flex;
    flex-direction: column;
    gap: 15px;
    padding: 25px;
}

.order-info-row {
    display: grid;
    grid-template-columns: 210px minmax(0, 1fr);
    gap: 15px;
    align-items: start;
    font-size: 14px;
    line-height: 1.7;
}

.order-info-row strong {
    color: #475569;
    font-weight: 700;
}

.order-info-row span {
    color: #263244;
    overflow-wrap: anywhere;
}

/* ========================================
   ORDER FOOTER
======================================== */

.order-card-footer {
    padding: 21px 25px;
    background: #fafbfc;
    border-top: 1px solid #edf0f4;
}

.order-price-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 13px;
    font-size: 14px;
}

.order-price-row span {
    color: #64748b;
}

.order-price-row strong {
    color: #334155;
    font-weight: 600;
}

.order-total-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-top: 18px;
    padding-top: 18px;
    border-top: 1px dashed #d8dee8;
}

.order-total-row span {
    color: #1e293b;
    font-size: 16px;
    font-weight: 800;
}

.order-total-row strong {
    color: #e53935;
    font-size: 22px;
    font-weight: 800;
}

/* ========================================
   EMPTY ORDERS
======================================== */

.orders-empty {
    padding: 70px 25px;
    text-align: center;
    background: #ffffff;
    border: 1px solid #e5eaf0;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(20, 30, 50, 0.04);
}

.orders-empty-icon {
    margin-bottom: 18px;
    font-size: 58px;
}

.orders-empty h2 {
    margin: 0 0 12px;
    color: #1e293b;
    font-size: 24px;
    font-weight: 800;
}

.orders-empty p {
    max-width: 500px;
    margin: 0 auto 24px;
    color: #778293;
    font-size: 14px;
    line-height: 1.7;
}

.orders-shopping-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 46px;
    padding: 0 24px;
    color: #ffffff;
    background: #2563eb;
    border-radius: 8px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 700;
    transition: all 0.25s ease;
}

.orders-shopping-btn:hover {
    color: #ffffff;
    background: #1d4ed8;
    transform: translateY(-2px);
    box-shadow: 0 5px 14px rgba(37, 99, 235, 0.2);
}

/* ========================================
   RESPONSIVE - TABLET
======================================== */

@media (max-width: 768px) {
    .orders-container {
        margin: 32px auto 50px;
    }

    .order-card-header {
        padding: 19px;
    }

    .order-card-body {
        padding: 20px;
    }

    .order-card-footer {
        padding: 19px;
    }
}

/* ========================================
   RESPONSIVE - MOBILE
======================================== */

@media (max-width: 600px) {
    .orders-container {
        margin: 25px auto 40px;
        padding: 0 13px;
    }

    .orders-heading h1 {
        font-size: 25px;
    }

    .orders-heading p {
        font-size: 14px;
    }

    .order-card-header {
        align-items: flex-start;
        flex-direction: column;
        gap: 13px;
    }

    .order-header-info h3 {
        font-size: 16px;
    }

    .order-info-row {
        grid-template-columns: 1fr;
        gap: 3px;
    }

    .order-total-row strong {
        font-size: 19px;
    }

    .orders-empty {
        padding: 50px 18px;
    }

    .orders-empty h2 {
        font-size: 20px;
    }
}
</style>


<section class="orders-container">

    <!-- Tiêu đề -->
    <div class="orders-heading">
        <h1>Đơn hàng của tôi</h1>
        <p>
            Theo dõi và kiểm tra các đơn hàng bạn đã đặt tại Gaming World.
        </p>
    </div>

    <!-- Thông báo đặt hàng thành công -->
    <?php if ($lastOrderId > 0): ?>

        <div class="alert alert-success">
            <strong>Đặt hàng thành công!</strong>

            <p>
                Đơn hàng của bạn đã được ghi nhận.
                Mã đơn hàng:
                <strong>
                    <?= e($lastOrderCode ?: ('#' . $lastOrderId)) ?>
                </strong>
            </p>
        </div>

        <?php unset($_SESSION['last_order_id']); ?>

    <?php endif; ?>


    <!-- Danh sách đơn hàng -->
    <?php if (empty($orders)): ?>

        <div class="orders-empty">

            <div class="orders-empty-icon">📦</div>

            <h2>Bạn chưa có đơn hàng nào</h2>

            <p>
                Hãy khám phá các sản phẩm Gaming Store và lựa chọn
                sản phẩm yêu thích của bạn.
            </p>

            <a href="products.php" class="orders-shopping-btn">
                Tiếp tục mua sắm
            </a>

        </div>

    <?php else: ?>

        <div class="orders-list">

            <?php foreach ($orders as $order): ?>

                <?php
                    $status = (string) $order['status'];
                    $paymentMethod = (string) $order['payment_method'];

                    $shippingFee = (float) $order['shipping_fee'];
                    $totalAmount = (float) $order['total_amount'];
                ?>

                <article class="order-card">

                    <!-- Phần đầu đơn hàng -->
                    <div class="order-card-header">

                        <div class="order-header-info">

                            <h3>
                                Đơn hàng
                                #<?= e($order['order_code']) ?>
                            </h3>

                            <p>
                                Mã đơn hàng:
                                <?= (int) $order['id'] ?>
                            </p>

                        </div>

                        <span class="order-status <?= e(getOrderStatusClass($status)) ?>">
                            <?= e(getOrderStatusLabel($status)) ?>
                        </span>

                    </div>


                    <!-- Thông tin người nhận -->
                    <div class="order-card-body">

                        <div class="order-info-row">
                            <strong>Người nhận:</strong>
                            <span><?= e($order['fullname']) ?></span>
                        </div>

                        <div class="order-info-row">
                            <strong>Số điện thoại:</strong>
                            <span><?= e($order['phone']) ?></span>
                        </div>

                        <div class="order-info-row">
                            <strong>Địa chỉ giao hàng:</strong>
                            <span><?= e($order['address']) ?></span>
                        </div>

                        <div class="order-info-row">
                            <strong>Phương thức thanh toán:</strong>
                            <span>
                                <?= e(getPaymentMethodLabel($paymentMethod)) ?>
                            </span>
                        </div>

                        <?php if (!empty($order['note'])): ?>

                            <div class="order-info-row">
                                <strong>Ghi chú:</strong>
                                <span><?= e($order['note']) ?></span>
                            </div>

                        <?php endif; ?>

                    </div>


                    <!-- Tổng tiền -->
                    <div class="order-card-footer">

                        <div class="order-price-row">
                            <span>Giá trị đơn hàng</span>
                            <strong>
                                <?= formatPrice($totalAmount) ?>
                            </strong>
                        </div>

                        <div class="order-price-row">
                            <span>Phí vận chuyển</span>
                            <strong>
                                <?= formatPrice($shippingFee) ?>
                            </strong>
                        </div>

                        <div class="order-total-row">
                            <span>Tổng tiền</span>
                            <strong>
                                <?= formatPrice($totalAmount + $shippingFee) ?>
                            </strong>
                        </div>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>

</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
