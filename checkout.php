
<?php
require_once __DIR__ . '/includes/functions.php';

requireLogin();

$pageTitle = 'Thanh toán';
$userId = (int) $_SESSION['user_id'];

$errors = [];
$success = '';

/*
|--------------------------------------------------------------------------
| Lấy thông tin khách hàng
|--------------------------------------------------------------------------
*/
$stmt = $pdo->prepare(
    "SELECT id, fullname, email, phone, address
     FROM users
     WHERE id = :id
     LIMIT 1"
);
$stmt->execute(['id' => $userId]);
$user = $stmt->fetch();

if (!$user) {
    redirect('logout.php');
}

/*
|--------------------------------------------------------------------------
| Lấy giỏ hàng
|--------------------------------------------------------------------------
*/
$stmt = $pdo->prepare(
    "SELECT id
     FROM carts
     WHERE user_id = :user_id
     LIMIT 1"
);
$stmt->execute(['user_id' => $userId]);
$cart = $stmt->fetch();

if (!$cart) {
    setFlash('error', 'Giỏ hàng của bạn đang trống.');
    redirect('cart.php');
}

$cartId = (int) $cart['id'];

/*
|--------------------------------------------------------------------------
| Hàm lấy sản phẩm trong giỏ
|--------------------------------------------------------------------------
*/
function getCheckoutItems(PDO $pdo, int $cartId): array
{
    $sql = "SELECT
                ci.id AS cart_item_id,
                ci.product_id,
                ci.variant_id,
                ci.quantity,
                p.name,
                p.thumbnail,
                p.price AS product_price,
                p.discount,
                p.status,
                pv.variant_name,
                pv.color,
                pv.storage,
                pv.price AS variant_price,
                pv.stock
            FROM cart_items ci
            INNER JOIN products p ON ci.product_id = p.id
            LEFT JOIN product_variants pv ON ci.variant_id = pv.id
            WHERE ci.cart_id = :cart_id
            ORDER BY ci.id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute(['cart_id' => $cartId]);

    $items = $stmt->fetchAll();

    $total = 0;

    foreach ($items as &$item) {
        $basePrice = (
            $item['variant_id'] !== null
            && $item['variant_price'] !== null
            && (float) $item['variant_price'] > 0
        )
            ? (float) $item['variant_price']
            : (float) $item['product_price'];

        $item['unit_price'] = getSalePrice(
            $basePrice,
            $item['discount']
        );

        $item['subtotal'] =
            $item['unit_price'] * (int) $item['quantity'];

        $total += $item['subtotal'];
    }

    unset($item);

    return [
        'items' => $items,
        'total' => $total
    ];
}

$cartData = getCheckoutItems($pdo, $cartId);
$cartItems = $cartData['items'];
$totalAmount = $cartData['total'];

if (empty($cartItems)) {
    setFlash('error', 'Giỏ hàng của bạn đang trống.');
    redirect('cart.php');
}

/*
|--------------------------------------------------------------------------
| Giá trị mặc định của biểu mẫu
|--------------------------------------------------------------------------
*/
$shippingName = $user['fullname'] ?? '';
$shippingPhone = $user['phone'] ?? '';
$shippingAddress = $user['address'] ?? '';
$note = '';
$paymentMethod = 'cod';

/*
|--------------------------------------------------------------------------
| Xử lý xác nhận đặt hàng
|--------------------------------------------------------------------------
*/
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals(csrfToken(), $token)) {
        $errors[] = 'Phiên làm việc không hợp lệ. Vui lòng tải lại trang.';
    } else {
        $shippingName = trim($_POST['shipping_name'] ?? '');
        $shippingPhone = trim($_POST['shipping_phone'] ?? '');
        $shippingAddress = trim($_POST['shipping_address'] ?? '');
        $note = trim($_POST['note'] ?? '');
        $paymentMethod = $_POST['payment_method'] ?? '';

        if ($shippingName === '') {
            $errors[] = 'Vui lòng nhập họ tên người nhận.';
        }

        if ($shippingPhone === '') {
            $errors[] = 'Vui lòng nhập số điện thoại.';
        }

        if ($shippingAddress === '') {
            $errors[] = 'Vui lòng nhập địa chỉ giao hàng.';
        }

        if (!in_array(
            $paymentMethod,
            ['cod', 'bank_transfer'],
            true
        )) {
            $errors[] = 'Phương thức thanh toán không hợp lệ.';
        }

        if (empty($errors)) {
            try {
                $pdo->beginTransaction();

                /*
                 * Khóa giỏ hàng để tránh xử lý đồng thời.
                 */
                $stmt = $pdo->prepare(
                    "SELECT id
                     FROM carts
                     WHERE id = :cart_id
                       AND user_id = :user_id
                     FOR UPDATE"
                );
                $stmt->execute([
                    'cart_id' => $cartId,
                    'user_id' => $userId
                ]);

                if (!$stmt->fetch()) {
                    throw new RuntimeException('Không tìm thấy giỏ hàng.');
                }

                /*
                 * Lấy lại giỏ hàng bên trong transaction.
                 */
                $stmt = $pdo->prepare(
                    "SELECT
                        ci.id,
                        ci.product_id,
                        ci.variant_id,
                        ci.quantity,
                        p.name,
                        p.price,
                        p.discount,
                        p.status
                     FROM cart_items ci
                     INNER JOIN products p ON ci.product_id = p.id
                     WHERE ci.cart_id = :cart_id
                     FOR UPDATE"
                );
                $stmt->execute(['cart_id' => $cartId]);

                $orderItems = $stmt->fetchAll();

                if (empty($orderItems)) {
                    throw new RuntimeException('Giỏ hàng hiện không có sản phẩm.');
                }

                $orderDetails = [];
                $newTotal = 0;

                /*
                 * Kiểm tra từng sản phẩm và tồn kho.
                 */
                foreach ($orderItems as $item) {
                    if ($item['status'] !== 'active') {
                        throw new RuntimeException(
                            'Sản phẩm "' . $item['name'] . '" đã ngừng kinh doanh.'
                        );
                    }

                    $quantity = (int) $item['quantity'];

                    if ($quantity < 1) {
                        throw new RuntimeException('Số lượng sản phẩm không hợp lệ.');
                    }

                    $basePrice = (float) $item['price'];
                    $stock = null;
                    $variantPrice = null;

                    if ($item['variant_id'] !== null) {
                        $stmt = $pdo->prepare(
                            "SELECT id, price, stock
                             FROM product_variants
                             WHERE id = :variant_id
                               AND product_id = :product_id
                             FOR UPDATE"
                        );

                        $stmt->execute([
                            'variant_id' => $item['variant_id'],
                            'product_id' => $item['product_id']
                        ]);

                        $variant = $stmt->fetch();

                        if (!$variant) {
                            throw new RuntimeException(
                                'Một phiên bản sản phẩm không còn tồn tại.'
                            );
                        }

                        $stock = (int) $variant['stock'];
                        $variantPrice = (float) $variant['price'];

                        if ($stock < $quantity) {
                            throw new RuntimeException(
                                'Sản phẩm "' . $item['name'] .
                                '" không đủ số lượng tồn kho.'
                            );
                        }

                        if ($variantPrice > 0) {
                            $basePrice = $variantPrice;
                        }
                    }

                    $unitPrice = getSalePrice(
                        $basePrice,
                        $item['discount']
                    );

                    $subtotal = $unitPrice * $quantity;

                    $newTotal += $subtotal;

                    $orderDetails[] = [
                        'product_id' => (int) $item['product_id'],
                        'variant_id' => $item['variant_id'] !== null
                            ? (int) $item['variant_id']
                            : null,
                        'quantity' => $quantity,
                        'price' => $unitPrice,
                        'stock' => $stock
                    ];
                }

                
                    /*
                    * Tạo mã đơn hàng mới.
                    */
                    $orderCode = 'GS' . date('YmdHis') . random_int(100, 999);

                    /*
                    * Tạo đơn hàng.
                    * Sử dụng đúng tên cột trong bảng orders.
                    */
                    $stmt = $pdo->prepare(
                        "INSERT INTO orders
                        (
                            user_id,
                            order_code,
                            fullname,
                            phone,
                            address,
                            total_amount,
                            shipping_fee,
                            note,
                            payment_method,
                            status,
                            created_at
                        )
                        VALUES
                        (
                            :user_id,
                            :order_code,
                            :fullname,
                            :phone,
                            :address,
                            :total_amount,
                            :shipping_fee,
                            :note,
                            :payment_method,
                            'pending',
                            NOW()
                        )"
                    );

                    $stmt->execute([
                        'user_id' => $userId,
                        'order_code' => $orderCode,
                        'fullname' => $shippingName,
                        'phone' => $shippingPhone,
                        'address' => $shippingAddress,
                        'total_amount' => $newTotal,
                        'shipping_fee' => 0,
                        'note' => $note,
                        'payment_method' => $paymentMethod
                    ]);

                    $orderId = (int) $pdo->lastInsertId();


                /*
                 * Lưu từng sản phẩm vào order_items.
                 */
                $insertItem = $pdo->prepare(
                    "INSERT INTO order_items
                    (
                        order_id,
                        product_id,
                        variant_id,
                        quantity,
                        price
                    )
                    VALUES
                    (
                        :order_id,
                        :product_id,
                        :variant_id,
                        :quantity,
                        :price
                    )"
                );

                /*
                 * Trừ tồn kho đối với sản phẩm có phiên bản.
                 */
                $updateStock = $pdo->prepare(
                    "UPDATE product_variants
                    SET stock = stock - :subtract_quantity
                    WHERE id = :variant_id
                    AND stock >= :check_quantity"
                );

                foreach ($orderDetails as $detail) {
                    $insertItem->execute([
                        'order_id' => $orderId,
                        'product_id' => $detail['product_id'],
                        'variant_id' => $detail['variant_id'],
                        'quantity' => $detail['quantity'],
                        'price' => $detail['price']
                    ]);

                    if ($detail['variant_id'] !== null) {
                        $updateStock->execute([
                            'subtract_quantity' => $detail['quantity'],
                            'variant_id' => $detail['variant_id'],
                            'check_quantity' => $detail['quantity']
                        ]);

                        if ($updateStock->rowCount() !== 1) {
                            throw new RuntimeException(
                                'Không thể cập nhật tồn kho. Vui lòng thử lại.'
                            );
                        }
                    }
                }

                /*
                 * Tạo bản ghi thanh toán.
                 */
                $stmt = $pdo->prepare(
                    "INSERT INTO payments
                    (
                        order_id,
                        payment_method,
                        amount,
                        status,
                        created_at
                    )
                    VALUES
                    (
                        :order_id,
                        :payment_method,
                        :amount,
                        'pending',
                        NOW()
                    )"
                );

                $stmt->execute([
                    'order_id' => $orderId,
                    'payment_method' => $paymentMethod,
                    'amount' => $newTotal
                ]);

                /*
                 * Xóa sản phẩm khỏi giỏ hàng.
                 */
                $stmt = $pdo->prepare(
                    "DELETE FROM cart_items
                     WHERE cart_id = :cart_id"
                );
                $stmt->execute(['cart_id' => $cartId]);

                /*
                 * Hoàn tất transaction.
                 */
                $pdo->commit();

                $_SESSION['last_order_id'] = $orderId;

                redirect('orders.php');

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

                $errors[] = 'Không thể tạo đơn hàng. Vui lòng kiểm tra lại thông tin.';
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<style>
/* ==============================
   CHECKOUT - GAMING STORE
============================== */

.checkout-container {
    max-width: 1180px;
    margin: 45px auto 65px;
    padding: 0 20px;
    color: #172033;
}

/* HEADING */

.checkout-heading {
    margin-bottom: 30px;
}

.checkout-heading h1 {
    font-size: 30px;
    font-weight: 800;
    margin-bottom: 8px;
}

.checkout-heading p {
    color: #778195;
    font-size: 15px;
}

/* ERROR */

.checkout-container .alert-error {
    padding: 15px 18px;
    margin-bottom: 22px;
    border: 1px solid #fecaca;
    border-radius: 10px;
    background: #fff1f2;
    color: #b42318;
}

/* MAIN LAYOUT */

.checkout-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 380px;
    gap: 25px;
    align-items: start;
}

.checkout-information {
    display: flex;
    flex-direction: column;
    gap: 22px;
}

/* INFORMATION CARD */

.checkout-card {
    padding: 25px;
    background: #fff;
    border: 1px solid #e8eaf0;
    border-radius: 14px;
    box-shadow: 0 4px 16px rgba(23, 32, 51, 0.04);
}

.checkout-card h2,
.checkout-summary h2 {
    margin: 0 0 22px;
    padding-bottom: 15px;
    border-bottom: 1px solid #edf0f5;
    font-size: 20px;
    font-weight: 800;
}

/* FORM */

.checkout-card .form-group {
    margin-bottom: 18px;
}

.checkout-card .form-group:last-child {
    margin-bottom: 0;
}

.checkout-card label {
    display: block;
    margin-bottom: 8px;
    color: #374151;
    font-size: 14px;
    font-weight: 700;
}

.checkout-card .form-control {
    width: 100%;
    box-sizing: border-box;
    padding: 12px 14px;
    border: 1px solid #dce1eb;
    border-radius: 8px;
    background: #fff;
    color: #172033;
    font-size: 14px;
    outline: none;
    transition: border-color .2s, box-shadow .2s;
}

.checkout-card .form-control:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
}

.checkout-card textarea.form-control {
    resize: vertical;
    min-height: 90px;
}

/* PAYMENT */

.payment-option {
    display: flex !important;
    align-items: flex-start;
    gap: 12px;
    padding: 16px;
    margin-bottom: 12px;
    border: 1px solid #e5e9f1;
    border-radius: 10px;
    cursor: pointer;
    transition: all .2s;
}

.payment-option:last-child {
    margin-bottom: 0;
}

.payment-option:hover {
    border-color: #93b4ff;
    background: #f8faff;
}

.payment-option input {
    width: 17px;
    height: 17px;
    margin-top: 3px;
    accent-color: #2563eb;
    flex-shrink: 0;
}

.payment-option span {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.payment-option strong {
    color: #172033;
    font-size: 14px;
}

.payment-option small {
    color: #7b8495;
    font-size: 12px;
    line-height: 1.5;
}

/* ORDER SUMMARY */

.checkout-summary {
    position: sticky;
    top: 20px;
    padding: 24px;
    background: #fff;
    border: 1px solid #e8eaf0;
    border-radius: 14px;
    box-shadow: 0 5px 20px rgba(23, 32, 51, .05);
}

.checkout-products {
    display: flex;
    flex-direction: column;
    gap: 17px;
    max-height: 420px;
    overflow-y: auto;
    padding-right: 5px;
}

/* PRODUCT */

.checkout-product {
    display: grid;
    grid-template-columns: 65px minmax(0, 1fr);
    gap: 12px;
    padding-bottom: 15px;
    border-bottom: 1px solid #edf0f5;
}

.checkout-product-image {
    width: 65px;
    height: 65px;
    padding: 5px;
    box-sizing: border-box;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f7f8fc;
    border: 1px solid #eef0f5;
    border-radius: 9px;
    overflow: hidden;
}

.checkout-product-image img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.checkout-product-info {
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.checkout-product-info strong {
    color: #172033;
    font-size: 13px;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

.checkout-product-info small {
    color: #818b9c;
    font-size: 11px;
    line-height: 1.5;
}

.checkout-product-price {
    grid-column: 2;
    color: #2563eb;
    font-size: 13px;
    font-weight: 800;
}

/* TOTAL */

.checkout-total {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin: 22px 0;
    padding-top: 18px;
    border-top: 1px dashed #dce1eb;
}

.checkout-total span {
    color: #555f70;
    font-size: 14px;
    font-weight: 700;
}

.checkout-total strong {
    color: #dc2626;
    font-size: 20px;
    font-weight: 800;
    text-align: right;
}

/* BUTTONS */

.checkout-submit-btn,
.checkout-back-btn {
    display: flex;
    justify-content: center;
    align-items: center;
    width: 100%;
    min-height: 46px;
    box-sizing: border-box;
    padding: 12px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 800;
    text-align: center;
    text-decoration: none;
    cursor: pointer;
    transition: all .2s ease;
}

.checkout-submit-btn {
    border: none;
    color: #fff;
    background: #2563eb;
    box-shadow: 0 4px 12px rgba(37, 99, 235, .2);
}

.checkout-submit-btn:hover {
    background: #1d4ed8;
    transform: translateY(-2px);
    box-shadow: 0 6px 15px rgba(37, 99, 235, .25);
}

.checkout-back-btn {
    margin-top: 11px;
    border: 1px solid #dce1eb;
    color: #374151;
    background: #fff;
}

.checkout-back-btn:hover {
    color: #2563eb;
    border-color: #2563eb;
    background: #f8faff;
}

/* RESPONSIVE */

@media (max-width: 900px) {
    .checkout-layout {
        grid-template-columns: 1fr;
    }

    .checkout-summary {
        position: static;
    }

    .checkout-products {
        max-height: none;
    }
}

@media (max-width: 600px) {
    .checkout-container {
        margin: 25px auto 40px;
        padding: 0 12px;
    }

    .checkout-heading h1 {
        font-size: 24px;
    }

    .checkout-card,
    .checkout-summary {
        padding: 17px;
    }

    .checkout-card h2,
    .checkout-summary h2 {
        font-size: 18px;
    }

    .checkout-product {
        grid-template-columns: 58px minmax(0, 1fr);
        gap: 10px;
    }

    .checkout-product-image {
        width: 58px;
        height: 58px;
    }

    .checkout-total strong {
        font-size: 17px;
    }
}
</style>


<section class="checkout-container">

    <div class="checkout-heading">
        <h1>Thanh toán đơn hàng</h1>
        <p>Vui lòng kiểm tra thông tin trước khi đặt hàng.</p>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $error): ?>
                <p><?= e($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="checkout.php">
        <input type="hidden" name="csrf_token"
               value="<?= e(csrfToken()) ?>">

        <div class="checkout-layout">

            <div class="checkout-information">

                <div class="checkout-card">
                    <h2>Thông tin nhận hàng</h2>

                    <div class="form-group">
                        <label>Họ và tên người nhận</label>
                        <input type="text"
                               name="shipping_name"
                               class="form-control"
                               value="<?= e($shippingName) ?>"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Số điện thoại</label>
                        <input type="tel"
                               name="shipping_phone"
                               class="form-control"
                               value="<?= e($shippingPhone) ?>"
                               required>
                    </div>

                    <div class="form-group">
                        <label>Địa chỉ giao hàng</label>
                        <textarea name="shipping_address"
                                  class="form-control"
                                  rows="3"
                                  required><?= e($shippingAddress) ?></textarea>
                    </div>

                    <div class="form-group">
                        <label>Ghi chú đơn hàng</label>
                        <textarea name="note"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Ghi chú cho người bán..."><?= e($note) ?></textarea>
                    </div>
                </div>

                <div class="checkout-card">
                    <h2>Phương thức thanh toán</h2>

                    <label class="payment-option">
                        <input type="radio"
                               name="payment_method"
                               value="cod"
                               <?= $paymentMethod === 'cod' ? 'checked' : '' ?>>
                        <span>
                            <strong>Thanh toán khi nhận hàng (COD)</strong>
                            <small>Thanh toán trực tiếp khi nhận sản phẩm.</small>
                        </span>
                    </label>

                    <label class="payment-option">
                        <input type="radio"
                               name="payment_method"
                               value="bank_transfer"
                               <?= $paymentMethod === 'bank_transfer' ? 'checked' : '' ?>>
                        <span>
                            <strong>Chuyển khoản ngân hàng</strong>
                            <small>Thông tin chuyển khoản sẽ được cung cấp sau.</small>
                        </span>
                    </label>
                </div>

            </div>

            <aside class="checkout-summary">
                <h2>Đơn hàng của bạn</h2>

                <div class="checkout-products">
                    <?php foreach ($cartItems as $item): ?>
                        <div class="checkout-product">
                            <div class="checkout-product-image">
                                <img
                                    src="<?= e($item['thumbnail'] ?: 'assets/images/no-image.png') ?>"
                                    alt="<?= e($item['name']) ?>">
                            </div>

                            <div class="checkout-product-info">
                                <strong><?= e($item['name']) ?></strong>

                                <?php if ($item['variant_id'] !== null): ?>
                                    <small>
                                        <?= e($item['variant_name'] ?? '') ?>
                                        <?= $item['color'] ? ' - ' . e($item['color']) : '' ?>
                                        <?= $item['storage'] ? ' - ' . e($item['storage']) : '' ?>
                                    </small>
                                <?php endif; ?>

                                <small>
                                    Số lượng: <?= (int) $item['quantity'] ?>
                                </small>
                            </div>

                            <strong class="checkout-product-price">
                                <?= formatPrice($item['subtotal']) ?>
                            </strong>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="checkout-total">
                    <span>Tổng thanh toán</span>
                    <strong><?= formatPrice($totalAmount) ?></strong>
                </div>

                <button type="submit" class="checkout-submit-btn">
                    Xác nhận đặt hàng
                </button>

                <a href="cart.php" class="checkout-back-btn">
                    Quay lại giỏ hàng
                </a>
            </aside>

        </div>
    </form>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
