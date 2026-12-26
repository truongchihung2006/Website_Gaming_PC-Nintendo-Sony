
<?php
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('products.php');
}

if (!hash_equals(
    csrfToken(),
    $_POST['csrf_token'] ?? ''
)) {
    setFlash('error', 'Phiên làm việc không hợp lệ.');
    redirect('products.php');
}

$productId = filter_input(
    INPUT_POST,
    'product_id',
    FILTER_VALIDATE_INT
);

if (!$productId || $productId < 1) {
    setFlash('error', 'Mã sản phẩm không hợp lệ.');
    redirect('products.php');
}

try {
    $stmt = $pdo->prepare(
        "UPDATE products
         SET status = 'inactive'
         WHERE id = :id"
    );

    $stmt->execute(['id' => $productId]);

    if ($stmt->rowCount() > 0) {
        setFlash('success', 'Đã ngừng kinh doanh sản phẩm.');
    } else {
        setFlash('error', 'Không tìm thấy sản phẩm hoặc sản phẩm đã ngừng kinh doanh.');
    }

} catch (PDOException $e) {
    error_log($e->getMessage());
    setFlash('error', 'Không thể cập nhật trạng thái sản phẩm.');
}

redirect('products.php');
