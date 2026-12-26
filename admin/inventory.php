
<?php
require_once '../includes/functions.php';
requireAdmin();

$pageTitle = 'Quản lý tồn kho';
$threshold = 5;
$perPage = 10;

$keyword = trim($_GET['keyword'] ?? '');
$stockFilter = $_GET['stock'] ?? 'all';
$page = max(1, (int)($_GET['page'] ?? 1));

$allowedFilters = ['all', 'out', 'low', 'available'];
if (!in_array($stockFilter, $allowedFilters, true)) {
    $stockFilter = 'all';
}

$success = '';
$error = '';

// Cập nhật tồn kho
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrfToken();

    $variantId = (int)($_POST['variant_id'] ?? 0);
    $newStock = filter_var(
        $_POST['stock'] ?? null,
        FILTER_VALIDATE_INT
    );

    if ($variantId <= 0 || $newStock === false || $newStock < 0) {
        setFlash('error', 'Dữ liệu tồn kho không hợp lệ.');
    } else {
        $stmt = $pdo->prepare("
            UPDATE product_variants
            SET stock = :stock
            WHERE id = :id
        ");

        $stmt->execute([
            ':stock' => $newStock,
            ':id' => $variantId
        ]);

        if ($stmt->rowCount() > 0) {
            setFlash('success', 'Cập nhật tồn kho thành công.');
        } else {
            // Có thể số lượng mới bằng số lượng cũ.
            $check = $pdo->prepare("
                SELECT id
                FROM product_variants
                WHERE id = :id
            ");
            $check->execute([':id' => $variantId]);

            if ($check->fetch()) {
                setFlash('success', 'Số lượng tồn kho hiện tại đã được giữ nguyên.');
            } else {
                setFlash('error', 'Không tìm thấy biến thể sản phẩm.');
            }
        }
    }

    $query = http_build_query([
        'keyword' => $keyword,
        'stock' => $stockFilter,
        'page' => $page
    ]);

    redirect('inventory.php?' . $query);
}

$success = getFlash('success') ?? '';
$error = getFlash('error') ?? '';

// Điều kiện lọc
$where = [];
$params = [];

if ($keyword !== '') {
    $where[] = "p.name LIKE :keyword";
    $params[':keyword'] = '%' . $keyword . '%';
}

if ($stockFilter === 'out') {
    $where[] = "pv.stock = 0";
} elseif ($stockFilter === 'low') {
    $where[] = "pv.stock BETWEEN 1 AND :threshold";
    $params[':threshold'] = $threshold;
} elseif ($stockFilter === 'available') {
    $where[] = "pv.stock > :threshold";
    $params[':threshold'] = $threshold;
}

$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// Tổng số biến thể
$countSql = "
    SELECT COUNT(*)
    FROM product_variants pv
    INNER JOIN products p ON p.id = pv.product_id
    $whereSql
";

$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);
$totalRows = (int)$countStmt->fetchColumn();

$totalPages = max(1, (int)ceil($totalRows / $perPage));
$page = min($page, $totalPages);
$offset = ($page - 1) * $perPage;

// Danh sách biến thể
$listSql = "
    SELECT
        pv.id AS variant_id,
        pv.product_id,
        pv.variant_name,
        pv.color,
        pv.storage,
        pv.price,
        pv.stock,
        p.name AS product_name,
        p.thumbnail
    FROM product_variants pv
    INNER JOIN products p ON p.id = pv.product_id
    $whereSql
    ORDER BY pv.stock ASC, p.name ASC
    LIMIT :limit OFFSET :offset
";

$listStmt = $pdo->prepare($listSql);

foreach ($params as $key => $value) {
    $listStmt->bindValue($key, $value);
}

$listStmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
$listStmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$listStmt->execute();

$variants = $listStmt->fetchAll();

// Thống kê tồn kho toàn hệ thống
$inventoryStats = $pdo->query("
    SELECT
        COUNT(*) AS total_variants,
        COALESCE(SUM(stock), 0) AS total_stock,
        SUM(stock = 0) AS out_of_stock,
        SUM(stock BETWEEN 1 AND 5) AS low_stock
    FROM product_variants
")->fetch();

?>
<style>
    /* ======================================
       INVENTORY SIDEBAR - CSS RIÊNG
    ====================================== */

    .inventory-sidebar {
        position: fixed;
        top: 0;
        left: 0;
        width: 260px;
        height: 100vh;
        background: #172033;
        color: #fff;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        z-index: 1000;
        box-shadow: 3px 0 15px rgba(0, 0, 0, 0.15);
    }

    .inventory-sidebar h2 {
        margin: 0;
        color: #fff;
        font-size: 23px;
        font-weight: 800;
        text-align: center;
        padding: 28px 15px 8px;
    }

    .inventory-sidebar .admin-sidebar-subtitle {
        margin: 0;
        padding: 0 15px 22px;
        text-align: center;
        color: #94a3b8;
        font-size: 12px;
        border-bottom: 1px solid rgba(255,255,255,.1);
    }

    .inventory-sidebar nav {
        display: flex;
        flex-direction: column;
        gap: 7px;
        padding: 20px 13px 25px;
        flex: 1;
        min-height: 0;
        overflow-y: auto;
        overflow-x: hidden;
        scrollbar-width: thin;
        scrollbar-color: #475569 transparent;
    }

    .inventory-sidebar nav a {
        display: flex;
        align-items: center;
        min-height: 47px;
        padding: 12px 16px;
        border-radius: 9px;
        color: #cbd5e1;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        border-left: 3px solid transparent;
        transition: all .25s ease;
    }

    .inventory-sidebar nav a:hover {
        background: rgba(255,255,255,.09);
        color: #fff;
        border-left-color: #38bdf8;
        padding-left: 20px;
    }

    .inventory-sidebar nav a.active {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: #fff;
        font-weight: 700;
        border-left-color: #7dd3fc;
        box-shadow: 0 4px 12px rgba(37,99,235,.25);
    }

    .inventory-sidebar nav::-webkit-scrollbar {
        width: 5px;
    }

    .inventory-sidebar nav::-webkit-scrollbar-thumb {
        background: #475569;
        border-radius: 10px;
    }

    /* ======================================
       RESPONSIVE
    ====================================== */

    @media (max-width: 768px) {
        .inventory-sidebar {
            width: 220px;
        }

        .inventory-sidebar h2 {
            font-size: 20px;
        }

        .inventory-sidebar nav a {
            font-size: 13px;
            padding: 11px 12px;
        }
    }

    @media (max-width: 480px) {
        .inventory-sidebar {
            width: 190px;
        }

        .inventory-sidebar h2 {
            font-size: 17px;
        }

        .inventory-sidebar nav {
            padding: 15px 8px;
        }

        .inventory-sidebar nav a {
            font-size: 12px;
            padding: 10px;
        }
    }


/* ======================================
   ĐẨY NỘI DUNG SANG PHẢI SIDEBAR
====================================== */

.admin-layout {
    display: block;
    width: 100%;
    min-height: 100vh;
}

.admin-layout > .admin-main {
    margin-left: 260px !important;
    width: calc(100% - 260px) !important;
    max-width: none;
    min-width: 0;
    box-sizing: border-box;
    padding: 30px;
}

/* Đảm bảo bảng không bị tràn khỏi nội dung */
.admin-main .admin-table-wrapper {
    max-width: 100%;
    overflow-x: auto;
}

/* Responsive */
@media (max-width: 768px) {
    .admin-layout > .admin-main {
        margin-left: 220px !important;
        width: calc(100% - 220px) !important;
        padding: 20px;
    }
}

@media (max-width: 480px) {
    .admin-layout > .admin-main {
        margin-left: 190px !important;
        width: calc(100% - 190px) !important;
        padding: 15px;
    }
}

</style>
<?php

require 'inventory-view.php';
