
<?php
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$pageTitle = 'Chỉnh sửa sản phẩm';
$errors = [];

$productId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$productId || $productId < 1) {
    redirect('products.php');
}

$stmt = $pdo->prepare(
    "SELECT *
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

$name = $product['name'];
$description = $product['description'] ?? '';
$price = $product['price'];
$discount = $product['discount'];
$brandId = $product['brand_id'];
$categoryId = $product['category_id'];
$status = $product['status'];

$categories = $pdo->query(
    "SELECT id, name FROM categories ORDER BY name"
)->fetchAll();

$brands = $pdo->query(
    "SELECT id, name FROM brands ORDER BY name"
)->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals(
        csrfToken(),
        $_POST['csrf_token'] ?? ''
    )) {
        $errors[] = 'Phiên làm việc không hợp lệ.';
    }

    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = $_POST['price'] ?? '';
    $discount = $_POST['discount'] ?? '0';
    $brandId = (int) ($_POST['brand_id'] ?? 0);
    $categoryId = (int) ($_POST['category_id'] ?? 0);
    $status = $_POST['status'] ?? '';

    if ($name === '') {
        $errors[] = 'Vui lòng nhập tên sản phẩm.';
    }

    if (!is_numeric($price) || (float) $price <= 0) {
        $errors[] = 'Giá sản phẩm không hợp lệ.';
    }

    if (
        !is_numeric($discount)
        || (float) $discount < 0
        || (float) $discount > 100
    ) {
        $errors[] = 'Giảm giá phải từ 0 đến 100%.';
    }

    if ($brandId <= 0 || $categoryId <= 0) {
        $errors[] = 'Vui lòng chọn thương hiệu và danh mục.';
    }

    if (!in_array($status, ['active', 'inactive'], true)) {
        $errors[] = 'Trạng thái không hợp lệ.';
    }

    if (empty($errors)) {
        $check = $pdo->prepare(
            "SELECT COUNT(*) FROM brands WHERE id = :id"
        );
        $check->execute(['id' => $brandId]);

        if ((int) $check->fetchColumn() === 0) {
            $errors[] = 'Thương hiệu không tồn tại.';
        }

        $check = $pdo->prepare(
            "SELECT COUNT(*) FROM categories WHERE id = :id"
        );
        $check->execute(['id' => $categoryId]);

        if ((int) $check->fetchColumn() === 0) {
            $errors[] = 'Danh mục không tồn tại.';
        }
    }

    $newThumbnailPath = null;

    if (
        isset($_FILES['thumbnail'])
        && $_FILES['thumbnail']['error'] !== UPLOAD_ERR_NO_FILE
    ) {
        $file = $_FILES['thumbnail'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Không thể tải ảnh lên.';
        } elseif ($file['size'] > 5 * 1024 * 1024) {
            $errors[] = 'Ảnh không được vượt quá 5MB.';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);

            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if (!isset($allowedTypes[$mime])) {
                $errors[] = 'Ảnh phải có định dạng JPG, PNG hoặc WEBP.';
            }
        }

        if (empty($errors)) {
            $uploadDirectory = __DIR__ . '/../uploads/products/';

            if (!is_dir($uploadDirectory)) {
                mkdir($uploadDirectory, 0755, true);
            }

            $fileName = bin2hex(random_bytes(16))
                . '.' . $allowedTypes[$mime];

            if (move_uploaded_file(
                $file['tmp_name'],
                $uploadDirectory . $fileName
            )) {
                $newThumbnailPath = 'uploads/products/' . $fileName;
            } else {
                $errors[] = 'Không thể lưu ảnh mới.';
            }
        }
    }

    if (empty($errors)) {
        try {
            $thumbnail = $newThumbnailPath ?? $product['thumbnail'];

            $stmt = $pdo->prepare(
                "UPDATE products
                 SET
                    name = :name,
                    thumbnail = :thumbnail,
                    description = :description,
                    price = :price,
                    discount = :discount,
                    brand_id = :brand_id,
                    category_id = :category_id,
                    status = :status
                 WHERE id = :id"
            );

            $stmt->execute([
                'name' => $name,
                'thumbnail' => $thumbnail,
                'description' => $description,
                'price' => $price,
                'discount' => $discount,
                'brand_id' => $brandId,
                'category_id' => $categoryId,
                'status' => $status,
                'id' => $productId
            ]);

            /*
             * Xóa ảnh cũ sau khi cập nhật thành công.
             * Chỉ xóa ảnh nằm trong thư mục uploads/products.
             */
            if (
                $newThumbnailPath !== null
                && !empty($product['thumbnail'])
                && str_starts_with(
                    $product['thumbnail'],
                    'uploads/products/'
                )
            ) {
                $oldPath = __DIR__ . '/../' . $product['thumbnail'];

                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            setFlash('success', 'Cập nhật sản phẩm thành công.');

            redirect('products.php');

        } catch (PDOException $e) {
            error_log($e->getMessage());

            if ($newThumbnailPath !== null) {
                $newPath = __DIR__ . '/../' . $newThumbnailPath;

                if (is_file($newPath)) {
                    unlink($newPath);
                }
            }

            $errors[] = 'Không thể cập nhật sản phẩm.';
        }
    }
}

require_once __DIR__ . '/product-form-view.php';
