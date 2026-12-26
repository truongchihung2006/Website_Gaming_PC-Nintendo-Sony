
<?php
require_once '../includes/functions.php';
requireAdmin();

$pageTitle = 'Thống kê bán hàng';

// Mặc định: từ đầu tháng đến hôm nay
$defaultStart = date('Y-m-01');
$defaultEnd = date('Y-m-d');

$dateStart = $_GET['date_start'] ?? $defaultStart;
$dateEnd = $_GET['date_end'] ?? $defaultEnd;

// Kiểm tra định dạng ngày
function isValidReportDate($date): bool
{
    if (!is_string($date)) {
        return false;
    }

    $parsed = DateTime::createFromFormat('!Y-m-d', $date);

    return $parsed && $parsed->format('Y-m-d') === $date;
}

if (!isValidReportDate($dateStart)) {
    $dateStart = $defaultStart;
}

if (!isValidReportDate($dateEnd)) {
    $dateEnd = $defaultEnd;
}

if ($dateStart > $dateEnd) {
    [$dateStart, $dateEnd] = [$dateEnd, $dateStart];
}

// Dùng mốc kết thúc là ngày tiếp theo để lấy trọn ngày được chọn
$endExclusive = date(
    'Y-m-d',
    strtotime($dateEnd . ' +1 day')
);

// Thống kê tổng quan
$summaryStmt = $pdo->prepare("
    SELECT
        COUNT(*) AS total_orders,
        SUM(status = 'completed') AS completed_orders,
        SUM(status = 'cancelled') AS cancelled_orders,
        COALESCE(
            SUM(
                CASE
                    WHEN status = 'completed' THEN total_amount
                    ELSE 0
                END
            ),
            0
        ) AS total_revenue
    FROM orders
    WHERE created_at >= :date_start
      AND created_at < :date_end
");

$summaryStmt->execute([
    ':date_start' => $dateStart,
    ':date_end' => $endExclusive
]);

$summary = $summaryStmt->fetch();

$totalOrders = (int)($summary['total_orders'] ?? 0);
$completedOrders = (int)($summary['completed_orders'] ?? 0);
$cancelledOrders = (int)($summary['cancelled_orders'] ?? 0);
$totalRevenue = (float)($summary['total_revenue'] ?? 0);

$averageOrderValue = $completedOrders > 0
    ? $totalRevenue / $completedOrders
    : 0;

// Doanh thu theo ngày
$dailyStmt = $pdo->prepare("
    SELECT
        DATE(created_at) AS report_date,
        COUNT(*) AS completed_orders,
        SUM(total_amount) AS revenue
    FROM orders
    WHERE status = 'completed'
      AND created_at >= :daily_start
      AND created_at < :daily_end
    GROUP BY DATE(created_at)
    ORDER BY report_date DESC
");

$dailyStmt->execute([
    ':daily_start' => $dateStart,
    ':daily_end' => $endExclusive
]);

$dailyReports = $dailyStmt->fetchAll();

// Top 5 sản phẩm bán chạy
$topProductsStmt = $pdo->prepare("
    SELECT
        p.id,
        p.name,
        p.thumbnail,
        SUM(oi.quantity) AS total_quantity,
        SUM(oi.quantity * oi.price) AS total_sales
    FROM order_items oi
    INNER JOIN orders o ON o.id = oi.order_id
    INNER JOIN products p ON p.id = oi.product_id
    WHERE o.status = 'completed'
      AND o.created_at >= :top_start
      AND o.created_at < :top_end
    GROUP BY p.id, p.name, p.thumbnail
    ORDER BY total_quantity DESC, total_sales DESC
    LIMIT 5
");

$topProductsStmt->execute([
    ':top_start' => $dateStart,
    ':top_end' => $endExclusive
]);

$topProducts = $topProductsStmt->fetchAll();


require 'reports-view.php';
