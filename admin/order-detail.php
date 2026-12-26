
<?php
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$pageTitle = 'Chi tiết đơn hàng';

$orderId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$orderId || $orderId < 1) {
    setFlash('error', 'Mã đơn hàng không hợp lệ.');
    redirect('orders.php');
}

$errors = [];
$success = '';

/*
|--------------------------------------------------------------------------
| Xử lý cập nhật trạng thái
|--------------------------------------------------------------------------
*/
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals(csrfToken(), $token)) {
        $errors[] = 'Phiên làm việc không hợp lệ.';
    } else {
        $action = $_POST['action'] ?? '';

        try {
            $pdo->beginTransaction();

            /*
             * Khóa đơn hàng trong lúc xử lý.
             */
            $stmt = $pdo->prepare(
                "SELECT id, status
                 FROM orders
                 WHERE id = :id
                 FOR UPDATE"
            );

            $stmt->execute(['id' => $orderId]);
            $lockedOrder = $stmt->fetch();

            if (!$lockedOrder) {
                throw new RuntimeException('Không tìm thấy đơn hàng.');
            }

            $currentStatus = $lockedOrder['status'];

            /*
             * Cập nhật trạng thái đơn hàng.
             */
            if ($action === 'update_order_status') {
                $newStatus = $_POST['status'] ?? '';

                $allowedTransitions = [
                    'pending' => ['confirmed', 'cancelled'],
                    'confirmed' => ['processing', 'cancelled'],
                    'processing' => ['shipping', 'cancelled'],
                    'shipping' => ['completed'],
                    'completed' => [],
                    'cancelled' => []
                ];

                if (
                    !isset($allowedTransitions[$currentStatus])
                    || !in_array(
                        $newStatus,
                        $allowedTransitions[$currentStatus],
                        true
                    )
                ) {
                    throw new RuntimeException(
                        'Không thể chuyển đơn hàng sang trạng thái này.'
                    );
                }

                /*
                 * Khi hủy đơn, hoàn lại tồn kho các phiên bản.
                 */
                if ($newStatus === 'cancelled') {
                    $stmt = $pdo->prepare(
                        "SELECT variant_id, quantity
                         FROM order_items
                         WHERE order_id = :order_id
                           AND variant_id IS NOT NULL
                         FOR UPDATE"
                    );

                    $stmt->execute(['order_id' => $orderId]);
                    $items = $stmt->fetchAll();

                    $restoreStock = $pdo->prepare(
                        "UPDATE product_variants
                         SET stock = stock + :quantity
                         WHERE id = :variant_id"
                    );

                    foreach ($items as $item) {
                        $restoreStock->execute([
                            'quantity' => (int) $item['quantity'],
                            'variant_id' => (int) $item['variant_id']
                        ]);

                        if ($restoreStock->rowCount() !== 1) {
                            throw new RuntimeException(
                                'Không thể hoàn lại tồn kho sản phẩm.'
                            );
                        }
                    }

                    /*
                     * Nếu khoản thanh toán còn chờ thì chuyển sang hủy.
                     * Không tự động hoàn tiền cho giao dịch đã thanh toán.
                     */
                    $stmt = $pdo->prepare(
                        "UPDATE payments
                         SET status = 'cancelled'
                         WHERE order_id = :order_id
                           AND status = 'pending'"
                    );

                    $stmt->execute(['order_id' => $orderId]);
                }

                $stmt = $pdo->prepare(
                    "UPDATE orders
                     SET status = :status
                     WHERE id = :id"
                );

                $stmt->execute([
                    'status' => $newStatus,
                    'id' => $orderId
                ]);

                $success = 'Đã cập nhật trạng thái đơn hàng.';
            }

            /*
             * Cập nhật trạng thái thanh toán.
             */
            elseif ($action === 'update_payment_status') {
                $paymentStatus = $_POST['payment_status'] ?? '';

                $allowedPaymentStatuses = [
                    'pending',
                    'paid',
                    'failed',
                    'refunded',
                    'cancelled'
                ];

                if (!in_array(
                    $paymentStatus,
                    $allowedPaymentStatuses,
                    true
                )) {
                    throw new RuntimeException(
                        'Trạng thái thanh toán không hợp lệ.'
                    );
                }

                if ($currentStatus === 'cancelled' && $paymentStatus !== 'cancelled') {
                    throw new RuntimeException(
                        'Đơn hàng đã hủy không thể chuyển sang trạng thái thanh toán khác.'
                    );
                }

                $stmt = $pdo->prepare(
                    "SELECT id
                     FROM payments
                     WHERE order_id = :order_id
                     ORDER BY id DESC
                     LIMIT 1
                     FOR UPDATE"
                );

                $stmt->execute(['order_id' => $orderId]);
                $payment = $stmt->fetch();

                if (!$payment) {
                    throw new RuntimeException(
                        'Không tìm thấy bản ghi thanh toán.'
                    );
                }

                $stmt = $pdo->prepare(
                    "UPDATE payments
                     SET status = :status
                     WHERE id = :id"
                );

                $stmt->execute([
                    'status' => $paymentStatus,
                    'id' => $payment['id']
                ]);

                $success = 'Đã cập nhật trạng thái thanh toán.';
            }

            else {
                throw new RuntimeException('Thao tác không hợp lệ.');
            }

            $pdo->commit();

        } catch (RuntimeException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            $errors[] = $e->getMessage();

        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log($e->getMessage());
            $errors[] = 'Không thể cập nhật đơn hàng. Vui lòng thử lại.';
        }
    }
}

/*
|--------------------------------------------------------------------------
| Lấy thông tin đơn hàng
|--------------------------------------------------------------------------
*/
$stmt = $pdo->prepare(
    "SELECT
        o.*,
        u.email
     FROM orders o
     LEFT JOIN users u ON o.user_id = u.id
     WHERE o.id = :id
     LIMIT 1"
);

$stmt->execute(['id' => $orderId]);
$order = $stmt->fetch();

if (!$order) {
    setFlash('error', 'Không tìm thấy đơn hàng.');
    redirect('orders.php');
}

/*
|--------------------------------------------------------------------------
| Lấy chi tiết sản phẩm
|--------------------------------------------------------------------------
*/
$stmt = $pdo->prepare(
    "SELECT
        oi.id,
        oi.product_id,
        oi.variant_id,
        oi.quantity,
        oi.price,
        p.name,
        p.thumbnail,
        pv.variant_name,
        pv.color,
        pv.storage
     FROM order_items oi
     LEFT JOIN products p ON oi.product_id = p.id
     LEFT JOIN product_variants pv ON oi.variant_id = pv.id
     WHERE oi.order_id = :order_id
     ORDER BY oi.id ASC"
);

$stmt->execute(['order_id' => $orderId]);
$orderItems = $stmt->fetchAll();

/*
|--------------------------------------------------------------------------
| Lấy thông tin thanh toán
|--------------------------------------------------------------------------
*/
$stmt = $pdo->prepare(
    "SELECT *
     FROM payments
     WHERE order_id = :order_id
     ORDER BY id DESC
     LIMIT 1"
);

$stmt->execute(['order_id' => $orderId]);
$payment = $stmt->fetch();

function detailOrderStatus(string $status): string
{
    $labels = [
        'pending' => 'Chờ xác nhận',
        'confirmed' => 'Đã xác nhận',
        'processing' => 'Đang xử lý',
        'shipping' => 'Đang giao hàng',
        'completed' => 'Hoàn thành',
        'cancelled' => 'Đã hủy'
    ];

    return $labels[$status] ?? 'Không xác định';
}

function detailPaymentStatus(?string $status): string
{
    $labels = [
        'pending' => 'Chờ thanh toán',
        'paid' => 'Đã thanh toán',
        'failed' => 'Thanh toán thất bại',
        'refunded' => 'Đã hoàn tiền',
        'cancelled' => 'Đã hủy'
    ];

    return $labels[$status ?? ''] ?? 'Chưa ghi nhận';
}

require_once __DIR__ . '/order-detail-view.php';
