
<?php
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$pageTitle = 'Quản lý sản phẩm';

$keyword = trim($_GET['keyword'] ?? '');
$categoryId = (int) ($_GET['category_id'] ?? 0);
$brandId = (int) ($_GET['brand_id'] ?? 0);
$status = trim($_GET['status'] ?? '');

$allowedStatuses = ['active', 'inactive'];

$where = [];
$params = [];

if ($keyword !== '') {
    $where[] = 'p.name LIKE :keyword';
    $params['keyword'] = '%' . $keyword . '%';
}

if ($categoryId > 0) {
    $where[] = 'p.category_id = :category_id';
    $params['category_id'] = $categoryId;
}

if ($brandId > 0) {
    $where[] = 'p.brand_id = :brand_id';
    $params['brand_id'] = $brandId;
}

if (in_array($status, $allowedStatuses, true)) {
    $where[] = 'p.status = :status';
    $params['status'] = $status;
}

$whereSql = $where
    ? 'WHERE ' . implode(' AND ', $where)
    : '';

/*
|--------------------------------------------------------------------------
| Lấy danh mục và thương hiệu
|--------------------------------------------------------------------------
*/
$categories = $pdo->query(
    "SELECT id, name FROM categories ORDER BY name"
)->fetchAll();

$brands = $pdo->query(
    "SELECT id, name FROM brands ORDER BY name"
)->fetchAll();

/*
|--------------------------------------------------------------------------
| Thống kê sản phẩm
|--------------------------------------------------------------------------
*/
$stats = $pdo->query(
    "SELECT
        COUNT(*) AS total,
        SUM(status = 'active') AS active,
        SUM(status = 'inactive') AS inactive
     FROM products"
)->fetch();

/*
|--------------------------------------------------------------------------
| Phân trang
|--------------------------------------------------------------------------
*/
$perPage = 10;
$page = max(1, (int) ($_GET['page'] ?? 1));

$countStmt = $pdo->prepare(
    "SELECT COUNT(*)
     FROM products p
     $whereSql"
);

$countStmt->execute($params);

$totalProducts = (int) $countStmt->fetchColumn();
$totalPages = max(1, (int) ceil($totalProducts / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

/*
|--------------------------------------------------------------------------
| Danh sách sản phẩm
|--------------------------------------------------------------------------
*/
$sql = "SELECT
            p.id,
            p.name,
            p.thumbnail,
            p.price,
            p.discount,
            p.status,
            p.created_at,
            b.name AS brand_name,
            c.name AS category_name,
            (
                SELECT COUNT(*)
                FROM product_variants pv
                WHERE pv.product_id = p.id
            ) AS variant_count
        FROM products p
        LEFT JOIN brands b ON p.brand_id = b.id
        LEFT JOIN categories c ON p.category_id = c.id
        $whereSql
        ORDER BY p.created_at DESC, p.id DESC
        LIMIT :limit OFFSET :offset";

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {
    $stmt->bindValue(':' . $key, $value);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();
$products = $stmt->fetchAll();

require_once __DIR__ . '/products-view.php';
