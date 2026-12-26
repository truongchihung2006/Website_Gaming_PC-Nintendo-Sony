
<?php
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$pageTitle = 'Thêm sản phẩm';
$errors = [];

$name = '';
$description = '';
$price = '';
$discount = '0';
$brandId = '';
$categoryId = '';
$status = 'active';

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
    $status = $_POST['status'] ?? 'active';

    if ($name === '') {
        $errors[] = 'Vui lòng nhập tên sản phẩm.';
    }

    if (!is_numeric($price) || (float) $price <= 0) {
        $errors[] = 'Giá sản phẩm phải lớn hơn 0.';
    }

    if (
        !is_numeric($discount)
        || (float) $discount < 0
        || (float) $discount > 100
    ) {
        $errors[] = 'Giảm giá phải nằm trong khoảng 0 đến 100%.';
    }

    if ($brandId <= 0) {
        $errors[] = 'Vui lòng chọn thương hiệu.';
    }

    if ($categoryId <= 0) {
        $errors[] = 'Vui lòng chọn danh mục.';
    }

    if (!in_array($status, ['active', 'inactive'], true)) {
        $errors[] = 'Trạng thái sản phẩm không hợp lệ.';
    }

    /*
     * Kiểm tra thương hiệu và danh mục có tồn tại.
     */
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

    /*
     * Kiểm tra ảnh đại diện.
     */
    $thumbnail = null;

    if (
        isset($_FILES['thumbnail'])
        && $_FILES['thumbnail']['error'] !== UPLOAD_ERR_NO_FILE
    ) {
        $file = $_FILES['thumbnail'];

        if ($file['error'] !== UPLOAD_ERR_OK) {
            $errors[] = 'Tải ảnh lên không thành công.';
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
                $errors[] = 'Chỉ chấp nhận ảnh JPG, PNG hoặc WEBP.';
            }
        }
    }

    if (empty($errors)) {
        $uploadDirectory = __DIR__ . '/../uploads/products/';

        if (!is_dir($uploadDirectory)) {
            mkdir($uploadDirectory, 0755, true);
        }

        $thumbnailPath = null;

        if (
            isset($_FILES['thumbnail'])
            && $_FILES['thumbnail']['error'] === UPLOAD_ERR_OK
        ) {
            $extension = $allowedTypes[$mime];
            $fileName = bin2hex(random_bytes(16)) . '.' . $extension;
            $destination = $uploadDirectory . $fileName;

            if (!move_uploaded_file(
                $_FILES['thumbnail']['tmp_name'],
                $destination
            )) {
                $errors[] = 'Không thể lưu ảnh sản phẩm.';
            } else {
                $thumbnailPath = 'uploads/products/' . $fileName;
            }
        }

        if (empty($errors)) {
            try {
                $stmt = $pdo->prepare(
                    "INSERT INTO products
                    (
                        name,
                        thumbnail,
                        description,
                        price,
                        discount,
                        brand_id,
                        category_id,
                        status,
                        created_at
                    )
                    VALUES
                    (
                        :name,
                        :thumbnail,
                        :description,
                        :price,
                        :discount,
                        :brand_id,
                        :category_id,
                        :status,
                        NOW()
                    )"
                );

                $stmt->execute([
                    'name' => $name,
                    'thumbnail' => $thumbnailPath,
                    'description' => $description,
                    'price' => $price,
                    'discount' => $discount,
                    'brand_id' => $brandId,
                    'category_id' => $categoryId,
                    'status' => $status
                ]);

                $newProductId = (int) $pdo->lastInsertId();

                setFlash('success', 'Thêm sản phẩm thành công.');

                redirect(
                    'product-variants.php?product_id=' . $newProductId
                );

            } catch (PDOException $e) {
                error_log($e->getMessage());

                if ($thumbnailPath !== null) {
                    $savedFile = __DIR__ . '/../' . $thumbnailPath;

                    if (is_file($savedFile)) {
                        unlink($savedFile);
                    }
                }

                $errors[] = 'Không thể thêm sản phẩm vào cơ sở dữ liệu.';
            }
        }
    }
}

require_once __DIR__ . '/product-form-view.php';
