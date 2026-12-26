
<?php
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$pageTitle = 'Quản lý đơn hàng';

/*
|--------------------------------------------------------------------------
| Nhận dữ liệu tìm kiếm và lọc
|--------------------------------------------------------------------------
*/

$keyword = trim($_GET['keyword'] ?? '');
$status = trim($_GET['status'] ?? '');

$allowedStatuses = [
    'pending',
    'confirmed',
    'processing',
    'shipping',
    'completed',
    'cancelled'
];

$where = [];
$params = [];


/*
|--------------------------------------------------------------------------
| Tìm kiếm và lọc đơn hàng
|--------------------------------------------------------------------------
*/

$where = [];
$params = [];

if ($keyword !== '') {

    $searchConditions = [
        "o.order_code LIKE :keyword_code",
        "o.fullname LIKE :keyword_name",
        "o.phone LIKE :keyword_phone"
    ];

    $searchKeyword = '%' . $keyword . '%';

    $params['keyword_code'] = $searchKeyword;
    $params['keyword_name'] = $searchKeyword;
    $params['keyword_phone'] = $searchKeyword;

    // Nếu từ khóa là số, tìm thêm theo ID đơn hàng.
    if (ctype_digit($keyword)) {

        $searchConditions[] = "o.id = :order_id";

        $params['order_id'] = (int) $keyword;
    }

    $where[] = '(' . implode(' OR ', $searchConditions) . ')';
}

// Lọc theo trạng thái đơn hàng.
if (
    $status !== ''
    && in_array($status, $allowedStatuses, true)
) {

    $where[] = "o.status = :status";

    $params['status'] = $status;
}

$whereSql = $where
    ? 'WHERE ' . implode(' AND ', $where)
    : '';


/*
|--------------------------------------------------------------------------
| Tạo điều kiện WHERE
|--------------------------------------------------------------------------
*/

$whereSql = $where
    ? 'WHERE ' . implode(' AND ', $where)
    : '';

/*
|--------------------------------------------------------------------------
| Phân trang
|--------------------------------------------------------------------------
*/

$perPage = 10;

$page = max(1, (int) ($_GET['page'] ?? 1));

$countSql = "
    SELECT COUNT(*)
    FROM orders o
    $whereSql
";

$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);

$totalOrders = (int) $countStmt->fetchColumn();

$totalPages = max(
    1,
    (int) ceil($totalOrders / $perPage)
);

$page = min($page, $totalPages);

$offset = ($page - 1) * $perPage;

/*
|--------------------------------------------------------------------------
| Thống kê nhanh
|--------------------------------------------------------------------------
*/

$stats = [
    'total' => 0,
    'pending' => 0,
    'shipping' => 0,
    'completed' => 0,
    'cancelled' => 0
];

$statStmt = $pdo->query(
    "SELECT
        COUNT(*) AS total,
        COALESCE(SUM(status = 'pending'), 0) AS pending,
        COALESCE(SUM(status = 'shipping'), 0) AS shipping,
        COALESCE(SUM(status = 'completed'), 0) AS completed,
        COALESCE(SUM(status = 'cancelled'), 0) AS cancelled
     FROM orders"
);

$stats = $statStmt->fetch(PDO::FETCH_ASSOC) ?: $stats;

/*
|--------------------------------------------------------------------------
| Lấy danh sách đơn hàng
|--------------------------------------------------------------------------
| Sử dụng đúng tên cột trong bảng orders:
| fullname, phone, address
|
| Alias để tương thích với giao diện cũ:
| shipping_name, shipping_phone, shipping_address
|
| Bảng hiện tại chưa có created_at nên chưa thể hiển thị ngày đặt.
|--------------------------------------------------------------------------
*/

$sql = "
    SELECT
        o.id,
        o.user_id,
        o.order_code,
        o.fullname AS shipping_name,
        o.phone AS shipping_phone,
        o.address AS shipping_address,
        o.total_amount,
        o.shipping_fee,
        o.note,
        o.status,
        o.payment_method,

        NULL AS created_at,

        u.email,

        (
            SELECT COUNT(*)
            FROM order_items oi
            WHERE oi.order_id = o.id
        ) AS item_count,

        (
            SELECT p.status
            FROM payments p
            WHERE p.order_id = o.id
            ORDER BY p.id DESC
            LIMIT 1
        ) AS payment_status

    FROM orders o

    LEFT JOIN users u
        ON o.user_id = u.id

    $whereSql

    ORDER BY o.id DESC

    LIMIT :limit OFFSET :offset
";

$stmt = $pdo->prepare($sql);

foreach ($params as $key => $value) {

    $type = is_int($value)
        ? PDO::PARAM_INT
        : PDO::PARAM_STR;

    $stmt->bindValue(':' . $key, $value, $type);
}

$stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

$stmt->execute();

$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

/*
|--------------------------------------------------------------------------
| Chuyển trạng thái đơn hàng thành tiếng Việt
|--------------------------------------------------------------------------
*/

function adminOrderStatus(string $status): string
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

/*
|--------------------------------------------------------------------------
| Chuyển trạng thái thanh toán thành tiếng Việt
|--------------------------------------------------------------------------
*/

function adminPaymentStatus(?string $status): string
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

/*
|--------------------------------------------------------------------------
| Chuyển phương thức thanh toán thành tiếng Việt
|--------------------------------------------------------------------------
*/

function adminPaymentMethod(string $method): string
{
    $labels = [
        'cod' => 'Thanh toán khi nhận hàng',
        'bank_transfer' => 'Chuyển khoản ngân hàng',
        'e_wallet' => 'Ví điện tử'
    ];

    return $labels[$method] ?? 'Khác';
}

/*
|--------------------------------------------------------------------------
| Hiển thị giao diện quản lý đơn hàng
|--------------------------------------------------------------------------
*/

require_once __DIR__ . '/orders-view.php';
