
<?php
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$productId = filter_input(
    INPUT_GET,
    'product_id',
    FILTER_VALIDATE_INT
);

if (!$productId || $productId < 1) {
    redirect('products.php');
}

$stmt = $pdo->prepare(
    "SELECT id, name
     FROM products
     WHERE id = :id
     LIMIT 1"
);
$stmt->execute(['id' => $productId]);

$product = $stmt->fetch();

if (!$product) {
    setFlash('error', 'Không tìm thấy sản phẩm.');
    redirect('products.php');
}

$pageTitle = 'Quản lý phiên bản';
$errors = [];

$variantName = '';
$color = '';
$storage = '';
$variantPrice = '';
$stock = '0';

/*
|--------------------------------------------------------------------------
| Thêm phiên bản
|--------------------------------------------------------------------------
*/
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals(
        csrfToken(),
        $_POST['csrf_token'] ?? ''
    )) {
        $errors[] = 'Phiên làm việc không hợp lệ.';
    } else {
        $variantName = trim($_POST['variant_name'] ?? '');
        $color = trim($_POST['color'] ?? '');
        $storage = trim($_POST['storage'] ?? '');
        $variantPrice = $_POST['price'] ?? '';
        $stock = $_POST['stock'] ?? '';

        if ($variantName === '') {
            $errors[] = 'Vui lòng nhập tên phiên bản.';
        }

        if (
            !is_numeric($variantPrice)
            || (float) $variantPrice < 0
        ) {
            $errors[] = 'Giá phiên bản không hợp lệ.';
        }

        if (
            filter_var($stock, FILTER_VALIDATE_INT) === false
            || (int) $stock < 0
        ) {
            $errors[] = 'Số lượng tồn kho không hợp lệ.';
        }

        if (empty($errors)) {
            try {
                $stmt = $pdo->prepare(
                    "INSERT INTO product_variants
                    (
                        product_id,
                        variant_name,
                        color,
                        storage,
                        price,
                        stock
                    )
                    VALUES
                    (
                        :product_id,
                        :variant_name,
                        :color,
                        :storage,
                        :price,
                        :stock
                    )"
                );

                $stmt->execute([
                    'product_id' => $productId,
                    'variant_name' => $variantName,
                    'color' => $color,
                    'storage' => $storage,
                    'price' => $variantPrice,
                    'stock' => $stock
                ]);

                setFlash('success', 'Thêm phiên bản thành công.');

                redirect(
                    'product-variants.php?product_id=' . $productId
                );

            } catch (PDOException $e) {
                error_log($e->getMessage());
                $errors[] = 'Không thể thêm phiên bản.';
            }
        }
    }
}

/*
|--------------------------------------------------------------------------
| Lấy danh sách phiên bản
|--------------------------------------------------------------------------
*/
$stmt = $pdo->prepare(
    "SELECT *
     FROM product_variants
     WHERE product_id = :product_id
     ORDER BY id DESC"
);

$stmt->execute(['product_id' => $productId]);
$variants = $stmt->fetchAll();

require_once __DIR__ . '/product-variants-view.php';
