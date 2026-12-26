
<?php
require_once __DIR__ . '/includes/functions.php';

requireLogin();

$pageTitle = 'Giỏ hàng của tôi';
$userId = (int) $_SESSION['user_id'];
$errors = [];

/*
|--------------------------------------------------------------------------
| Lấy hoặc tạo giỏ hàng của người dùng
|--------------------------------------------------------------------------
*/
function getOrCreateCart(PDO $pdo, int $userId): int
{
    $stmt = $pdo->prepare(
        "SELECT id FROM carts WHERE user_id = :user_id LIMIT 1"
    );
    $stmt->execute(['user_id' => $userId]);

    $cart = $stmt->fetch();

    if ($cart) {
        return (int) $cart['id'];
    }

    $stmt = $pdo->prepare(
        "INSERT INTO carts (user_id, created_at)
         VALUES (:user_id, NOW())"
    );
    $stmt->execute(['user_id' => $userId]);

    return (int) $pdo->lastInsertId();
}

$cartId = getOrCreateCart($pdo, $userId);

/*
|--------------------------------------------------------------------------
| Xử lý POST
|--------------------------------------------------------------------------
*/
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals(csrfToken(), $token)) {
        $errors[] = 'Phiên làm việc không hợp lệ. Vui lòng tải lại trang.';
    } else {
        $action = $_POST['action'] ?? '';

        try {
            /*
            | Thêm sản phẩm
            */
            if ($action === 'add') {
                $productId = filter_var(
                    $_POST['product_id'] ?? null,
                    FILTER_VALIDATE_INT
                );

                $variantId = $_POST['variant_id'] ?? '';
                $variantId = $variantId === '' ? null : filter_var(
                    $variantId,
                    FILTER_VALIDATE_INT
                );

                $quantity = filter_var(
                    $_POST['quantity'] ?? 1,
                    FILTER_VALIDATE_INT
                );

                if (!$productId || !$quantity || $quantity < 1) {
                    throw new RuntimeException('Thông tin sản phẩm không hợp lệ.');
                }

                $stmt = $pdo->prepare(
                    "SELECT id, name, status
                     FROM products
                     WHERE id = :id AND status = 'active'
                     LIMIT 1"
                );
                $stmt->execute(['id' => $productId]);

                $product = $stmt->fetch();

                if (!$product) {
                    throw new RuntimeException('Sản phẩm không tồn tại hoặc đã ngừng bán.');
                }

                $stock = null;

                if ($variantId !== null) {
                    if (!$variantId || $variantId < 1) {
                        throw new RuntimeException('Phiên bản sản phẩm không hợp lệ.');
                    }

                    $stmt = $pdo->prepare(
                        "SELECT id, stock
                         FROM product_variants
                         WHERE id = :variant_id
                           AND product_id = :product_id
                         LIMIT 1"
                    );
                    $stmt->execute([
                        'variant_id' => $variantId,
                        'product_id' => $productId
                    ]);

                    $variant = $stmt->fetch();

                    if (!$variant) {
                        throw new RuntimeException('Phiên bản sản phẩm không tồn tại.');
                    }

                    $stock = (int) $variant['stock'];
                }

                if ($stock !== null && $stock < 1) {
                    throw new RuntimeException('Phiên bản này đã hết hàng.');
                }

                /*
                 * Tìm sản phẩm đã có trong giỏ hay chưa.
                 */
                if ($variantId === null) {
                    $stmt = $pdo->prepare(
                        "SELECT id, quantity
                         FROM cart_items
                         WHERE cart_id = :cart_id
                           AND product_id = :product_id
                           AND variant_id IS NULL
                         LIMIT 1"
                    );

                    $stmt->execute([
                        'cart_id' => $cartId,
                        'product_id' => $productId
                    ]);
                } else {
                    $stmt = $pdo->prepare(
                        "SELECT id, quantity
                         FROM cart_items
                         WHERE cart_id = :cart_id
                           AND product_id = :product_id
                           AND variant_id = :variant_id
                         LIMIT 1"
                    );

                    $stmt->execute([
                        'cart_id' => $cartId,
                        'product_id' => $productId,
                        'variant_id' => $variantId
                    ]);
                }

                $existingItem = $stmt->fetch();

                $newQuantity = $quantity;

                if ($existingItem) {
                    $newQuantity += (int) $existingItem['quantity'];
                }

                if ($stock !== null && $newQuantity > $stock) {
                    throw new RuntimeException(
                        'Số lượng vượt quá tồn kho. Hiện còn ' . $stock . ' sản phẩm.'
                    );
                }

                if ($existingItem) {
                    $stmt = $pdo->prepare(
                        "UPDATE cart_items
                         SET quantity = :quantity
                         WHERE id = :id AND cart_id = :cart_id"
                    );

                    $stmt->execute([
                        'quantity' => $newQuantity,
                        'id' => $existingItem['id'],
                        'cart_id' => $cartId
                    ]);
                } else {
                    $stmt = $pdo->prepare(
                        "INSERT INTO cart_items
                         (cart_id, product_id, variant_id, quantity)
                         VALUES (:cart_id, :product_id, :variant_id, :quantity)"
                    );

                    $stmt->execute([
                        'cart_id' => $cartId,
                        'product_id' => $productId,
                        'variant_id' => $variantId,
                        'quantity' => $quantity
                    ]);
                }

                setFlash('success', 'Đã thêm sản phẩm vào giỏ hàng.');
                redirect('cart.php');
            }

            /*
            | Cập nhật số lượng
            */
            elseif ($action === 'update') {
                $itemId = filter_var(
                    $_POST['item_id'] ?? null,
                    FILTER_VALIDATE_INT
                );

                $quantity = filter_var(
                    $_POST['quantity'] ?? null,
                    FILTER_VALIDATE_INT
                );

                if (!$itemId || !$quantity || $quantity < 1) {
                    throw new RuntimeException('Số lượng hoặc sản phẩm không hợp lệ.');
                }

                $stmt = $pdo->prepare(
                    "SELECT ci.id, ci.variant_id, ci.product_id,
                            pv.stock
                     FROM cart_items ci
                     LEFT JOIN product_variants pv
                       ON ci.variant_id = pv.id
                     WHERE ci.id = :item_id
                       AND ci.cart_id = :cart_id
                     LIMIT 1"
                );

                $stmt->execute([
                    'item_id' => $itemId,
                    'cart_id' => $cartId
                ]);

                $item = $stmt->fetch();

                if (!$item) {
                    throw new RuntimeException('Không tìm thấy sản phẩm trong giỏ.');
                }

                if (
                    $item['variant_id'] !== null
                    && $quantity > (int) $item['stock']
                ) {
                    throw new RuntimeException(
                        'Số lượng vượt quá tồn kho. Hiện còn ' .
                        (int) $item['stock'] . ' sản phẩm.'
                    );
                }

                $stmt = $pdo->prepare(
                    "UPDATE cart_items
                     SET quantity = :quantity
                     WHERE id = :id AND cart_id = :cart_id"
                );

                $stmt->execute([
                    'quantity' => $quantity,
                    'id' => $itemId,
                    'cart_id' => $cartId
                ]);

                setFlash('success', 'Đã cập nhật giỏ hàng.');
                redirect('cart.php');
            }

            /*
            | Xóa sản phẩm
            */
            elseif ($action === 'delete') {
                $itemId = filter_var(
                    $_POST['item_id'] ?? null,
                    FILTER_VALIDATE_INT
                );

                if (!$itemId) {
                    throw new RuntimeException('Sản phẩm không hợp lệ.');
                }

                $stmt = $pdo->prepare(
                    "DELETE FROM cart_items
                     WHERE id = :id AND cart_id = :cart_id"
                );

                $stmt->execute([
                    'id' => $itemId,
                    'cart_id' => $cartId
                ]);

                setFlash('success', 'Đã xóa sản phẩm khỏi giỏ hàng.');
                redirect('cart.php');
            }

            else {
                throw new RuntimeException('Thao tác không hợp lệ.');
            }

        } catch (RuntimeException $e) {
            $errors[] = $e->getMessage();
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors[] = 'Có lỗi xảy ra khi xử lý giỏ hàng. Vui lòng thử lại.';
        }
    }
}

/*
|--------------------------------------------------------------------------
| Lấy danh sách sản phẩm trong giỏ
|--------------------------------------------------------------------------
*/
$sql = "SELECT
            ci.id AS cart_item_id,
            ci.quantity,
            p.id AS product_id,
            p.name,
            p.thumbnail,
            p.price AS product_price,
            p.discount,
            p.status,
            pv.id AS variant_id,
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
$cartItems = $stmt->fetchAll();

$totalAmount = 0;

foreach ($cartItems as &$item) {
    $basePrice = (
        $item['variant_id'] !== null
        && $item['variant_price'] !== null
        && (float) $item['variant_price'] > 0
    )
        ? (float) $item['variant_price']
        : (float) $item['product_price'];

    $unitPrice = getSalePrice($basePrice, $item['discount']);
    $item['unit_price'] = $unitPrice;
    $item['subtotal'] = $unitPrice * (int) $item['quantity'];

    $totalAmount += $item['subtotal'];
}
unset($item);

require_once __DIR__ . '/includes/header.php';
?>

<style>
/* ========================================
   SHOPPING CART - GAMING STORE
======================================== */

.cart-container {
    width: 100%;
    max-width: 1250px;
    margin: 45px auto 70px;
    padding: 0 22px;
    color: #252b36;
}

.cart-heading {
    margin-bottom: 30px;
}

.cart-heading h1 {
    font-size: 30px;
    font-weight: 800;
    color: #172033;
    margin: 0 0 10px;
}

.cart-heading p {
    color: #737d8c;
    font-size: 15px;
    margin: 0;
}

/* ========================================
   ALERT
======================================== */

.cart-container .alert {
    padding: 15px 18px;
    margin-bottom: 22px;
    border-radius: 10px;
    font-size: 14px;
}

.cart-container .alert-error {
    background: #fff0f0;
    border: 1px solid #ffcaca;
    color: #c62828;
}

.cart-container .alert p {
    margin: 4px 0;
}

/* ========================================
   CART LAYOUT
======================================== */

.cart-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 340px;
    gap: 25px;
    align-items: start;
}

.cart-products {
    display: flex;
    flex-direction: column;
    gap: 18px;
}

/* ========================================
   CART ITEM
======================================== */

.cart-item {
    display: grid;
    grid-template-columns: 115px minmax(0, 1fr) 150px;
    align-items: center;
    gap: 22px;
    padding: 22px;
    background: #ffffff;
    border: 1px solid #e8ebf0;
    border-radius: 14px;
    box-shadow: 0 4px 15px rgba(20, 30, 50, 0.045);
    transition: 0.25s ease;
}

.cart-item:hover {
    border-color: #cbd5e1;
    box-shadow: 0 8px 22px rgba(20, 30, 50, 0.08);
}

/* ========================================
   PRODUCT IMAGE
======================================== */

.cart-product-image {
    width: 115px;
    height: 115px;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    background: #f6f7f9;
    border-radius: 11px;
    padding: 8px;
}

.cart-product-image img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    transition: transform 0.3s ease;
}

.cart-product-image:hover img {
    transform: scale(1.06);
}

/* ========================================
   PRODUCT INFORMATION
======================================== */

.cart-product-info {
    min-width: 0;
}

.cart-product-info h3 {
    margin: 0 0 10px;
    font-size: 17px;
    font-weight: 700;
    line-height: 1.5;
}

.cart-product-info h3 a {
    color: #202938;
    text-decoration: none;
    transition: color 0.2s ease;
}

.cart-product-info h3 a:hover {
    color: #2563eb;
}

.cart-variant {
    margin: 0 0 8px;
    font-size: 13px;
    color: #7b8492;
}

.cart-unit-price {
    margin: 0 0 10px;
    font-size: 15px;
    font-weight: 700;
    color: #e53935;
}

.cart-warning {
    margin: 7px 0;
    color: #dc2626;
    font-size: 13px;
    font-weight: 600;
}

.cart-stock {
    margin: 6px 0;
    color: #64748b;
    font-size: 13px;
}

/* ========================================
   QUANTITY AND ACTION BUTTONS
======================================== */

.cart-item-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px;
    margin-top: 13px;
}

.cart-quantity-form {
    display: flex;
    align-items: center;
    gap: 7px;
}

.cart-quantity-form input[type="number"] {
    width: 65px;
    height: 36px;
    padding: 5px 8px;
    border: 1px solid #d8dee8;
    border-radius: 7px;
    outline: none;
    font-size: 14px;
    text-align: center;
    background: #ffffff;
}

.cart-quantity-form input[type="number"]:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

.cart-update-btn,
.cart-delete-btn {
    min-height: 36px;
    padding: 0 13px;
    border: none;
    border-radius: 7px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.2s ease;
}

.cart-update-btn {
    color: #ffffff;
    background: #2563eb;
}

.cart-update-btn:hover {
    background: #1d4ed8;
    transform: translateY(-1px);
}

.cart-delete-btn {
    color: #dc2626;
    background: #fff1f2;
    border: 1px solid #fecdd3;
}

.cart-delete-btn:hover {
    color: #ffffff;
    background: #dc2626;
    border-color: #dc2626;
}

/* ========================================
   PRODUCT SUBTOTAL
======================================== */

.cart-subtotal {
    text-align: right;
    font-size: 17px;
    font-weight: 800;
    color: #e53935;
    white-space: nowrap;
}

/* ========================================
   ORDER SUMMARY
======================================== */

.cart-summary {
    position: sticky;
    top: 25px;
    padding: 25px;
    background: #ffffff;
    border: 1px solid #e8ebf0;
    border-radius: 14px;
    box-shadow: 0 5px 20px rgba(20, 30, 50, 0.06);
}

.cart-summary h2 {
    margin: 0 0 22px;
    padding-bottom: 15px;
    border-bottom: 1px solid #edf0f4;
    color: #172033;
    font-size: 20px;
    font-weight: 800;
}

.cart-summary-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-bottom: 17px;
    color: #687386;
    font-size: 14px;
}

.cart-summary-row strong {
    color: #263244;
    font-size: 14px;
}

.cart-summary-total {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-top: 20px;
    padding-top: 18px;
    border-top: 1px dashed #d9dee7;
}

.cart-summary-total span {
    color: #263244;
    font-size: 15px;
    font-weight: 700;
}

.cart-summary-total strong {
    color: #e53935;
    font-size: 21px;
    font-weight: 800;
}

.cart-note {
    margin: 16px 0 20px;
    color: #8992a0;
    font-size: 12px;
    line-height: 1.6;
}

/* ========================================
   CHECKOUT BUTTON
======================================== */

.cart-checkout-btn,
.cart-continue-btn,
.cart-shopping-btn {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 100%;
    min-height: 46px;
    padding: 11px 15px;
    border-radius: 8px;
    text-align: center;
    text-decoration: none;
    font-size: 14px;
    font-weight: 700;
    transition: 0.25s ease;
}

.cart-checkout-btn {
    color: #ffffff;
    background: #e53935;
    box-shadow: 0 4px 12px rgba(229, 57, 53, 0.2);
}

.cart-checkout-btn:hover {
    color: #ffffff;
    background: #c62828;
    transform: translateY(-2px);
    box-shadow: 0 7px 16px rgba(229, 57, 53, 0.25);
}

.cart-continue-btn {
    margin-top: 11px;
    color: #334155;
    background: #f1f5f9;
    border: 1px solid #e2e8f0;
}

.cart-continue-btn:hover {
    color: #1d4ed8;
    background: #eaf1ff;
    border-color: #bfdbfe;
}

/* ========================================
   EMPTY CART
======================================== */

.cart-empty {
    padding: 65px 20px;
    text-align: center;
    background: #ffffff;
    border: 1px solid #e8ebf0;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(20, 30, 50, 0.04);
}

.cart-empty-icon {
    margin-bottom: 15px;
    font-size: 55px;
}

.cart-empty h2 {
    margin: 0 0 10px;
    color: #202938;
    font-size: 23px;
}

.cart-empty p {
    margin: 0 0 22px;
    color: #7b8492;
    font-size: 14px;
}

.cart-shopping-btn {
    width: auto;
    max-width: 220px;
    margin: 0 auto;
    color: #ffffff;
    background: #2563eb;
}

.cart-shopping-btn:hover {
    color: #ffffff;
    background: #1d4ed8;
}

/* ========================================
   RESPONSIVE TABLET
======================================== */

@media (max-width: 1000px) {
    .cart-layout {
        grid-template-columns: 1fr;
    }

    .cart-summary {
        position: static;
    }
}

/* ========================================
   RESPONSIVE MOBILE
======================================== */

@media (max-width: 650px) {
    .cart-container {
        margin: 28px auto 45px;
        padding: 0 13px;
    }

    .cart-heading h1 {
        font-size: 25px;
    }

    .cart-item {
        grid-template-columns: 85px minmax(0, 1fr);
        gap: 13px;
        padding: 14px;
    }

    .cart-product-image {
        width: 85px;
        height: 85px;
    }

    .cart-product-info h3 {
        font-size: 15px;
    }

    .cart-subtotal {
        grid-column: 2;
        text-align: left;
        font-size: 16px;
        margin-top: -5px;
    }

    .cart-item-actions {
        gap: 8px;
    }

    .cart-quantity-form {
        flex-wrap: wrap;
    }

    .cart-summary {
        padding: 19px;
    }

    .cart-summary-total strong {
        font-size: 18px;
    }
}

@media (max-width: 380px) {
    .cart-item {
        grid-template-columns: 1fr;
    }

    .cart-product-image {
        width: 100%;
        height: 150px;
    }

    .cart-subtotal {
        grid-column: 1;
    }
}
</style>


<section class="cart-container">
    <div class="cart-heading">
        <h1>Giỏ hàng của tôi</h1>
        <p>Kiểm tra các sản phẩm bạn đã lựa chọn.</p>
    </div>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $error): ?>
                <p><?= e($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <?php if (empty($cartItems)): ?>
        <div class="cart-empty">
            <div class="cart-empty-icon">🛒</div>
            <h2>Giỏ hàng đang trống</h2>
            <p>Hãy khám phá các sản phẩm Gaming Store nhé!</p>
            <a href="products.php" class="cart-shopping-btn">
                Tiếp tục mua sắm
            </a>
        </div>
    <?php else: ?>

        <div class="cart-layout">
            <div class="cart-products">
                <?php foreach ($cartItems as $item): ?>
                    <div class="cart-item">

                        <a href="product-detail.php?id=<?= (int) $item['product_id'] ?>"
                           class="cart-product-image">
                            <img
                                src="<?= e($item['thumbnail'] ?: 'assets/images/no-image.png') ?>"
                                alt="<?= e($item['name']) ?>">
                        </a>

                        <div class="cart-product-info">
                            <h3>
                                <a href="product-detail.php?id=<?= (int) $item['product_id'] ?>">
                                    <?= e($item['name']) ?>
                                </a>
                            </h3>

                            <?php if ($item['variant_id'] !== null): ?>
                                <p class="cart-variant">
                                    <?= e($item['variant_name'] ?? '') ?>
                                    <?= $item['color'] ? ' - ' . e($item['color']) : '' ?>
                                    <?= $item['storage'] ? ' - ' . e($item['storage']) : '' ?>
                                </p>
                            <?php endif; ?>

                            <p class="cart-unit-price">
                                <?= formatPrice($item['unit_price']) ?>
                            </p>

                            <?php if ($item['status'] !== 'active'): ?>
                                <p class="cart-warning">
                                    Sản phẩm hiện đã ngừng kinh doanh.
                                </p>
                            <?php endif; ?>

                            <?php if ($item['variant_id'] !== null): ?>
                                <p class="cart-stock">
                                    Tồn kho: <?= (int) $item['stock'] ?>
                                </p>
                            <?php endif; ?>

                            <div class="cart-item-actions">
                                <form method="POST" action="cart.php"
                                      class="cart-quantity-form">
                                    <input type="hidden" name="csrf_token"
                                           value="<?= e(csrfToken()) ?>">
                                    <input type="hidden" name="action"
                                           value="update">
                                    <input type="hidden" name="item_id"
                                           value="<?= (int) $item['cart_item_id'] ?>">

                                    <input type="number" name="quantity"
                                           min="1"
                                           <?php if ($item['variant_id'] !== null): ?>
                                               max="<?= (int) $item['stock'] ?>"
                                           <?php endif; ?>
                                           value="<?= (int) $item['quantity'] ?>"
                                           required>

                                    <button type="submit" class="cart-update-btn">
                                        Cập nhật
                                    </button>
                                </form>

                                <form method="POST" action="cart.php"
                                      onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này?');">
                                    <input type="hidden" name="csrf_token"
                                           value="<?= e(csrfToken()) ?>">
                                    <input type="hidden" name="action"
                                           value="delete">
                                    <input type="hidden" name="item_id"
                                           value="<?= (int) $item['cart_item_id'] ?>">

                                    <button type="submit" class="cart-delete-btn">
                                        Xóa
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="cart-subtotal">
                            <?= formatPrice($item['subtotal']) ?>
                        </div>

                    </div>
                <?php endforeach; ?>
            </div>

            <aside class="cart-summary">
                <h2>Tổng đơn hàng</h2>

                <div class="cart-summary-row">
                    <span>Số loại sản phẩm</span>
                    <strong><?= count($cartItems) ?></strong>
                </div>

                <div class="cart-summary-row">
                    <span>Tạm tính</span>
                    <strong><?= formatPrice($totalAmount) ?></strong>
                </div>

                <div class="cart-summary-total">
                    <span>Tổng cộng</span>
                    <strong><?= formatPrice($totalAmount) ?></strong>
                </div>

                <p class="cart-note">
                    Phí vận chuyển sẽ được tính ở bước thanh toán.
                </p>

                <a href="checkout.php" class="cart-checkout-btn">
                    Tiến hành thanh toán
                </a>

                <a href="products.php" class="cart-continue-btn">
                    Tiếp tục mua sắm
                </a>
            </aside>
        </div>

    <?php endif; ?>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
