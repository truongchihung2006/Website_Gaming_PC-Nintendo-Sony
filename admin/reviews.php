
<?php
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$pageTitle = 'Quản lý đánh giá sản phẩm';

// =====================================
// XỬ LÝ DUYỆT / ẨN / XÓA ĐÁNH GIÁ
// =====================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken()) {
        setFlash('error', 'Phiên làm việc không hợp lệ. Vui lòng thử lại.');
        redirect('reviews.php');
    }

    $action = $_POST['action'] ?? '';
    $reviewId = (int) ($_POST['review_id'] ?? 0);

    if ($reviewId <= 0) {
        setFlash('error', 'Mã đánh giá không hợp lệ.');
        redirect('reviews.php');
    }

    // Kiểm tra đánh giá có tồn tại không
    $stmt = $pdo->prepare(
        "SELECT id FROM reviews WHERE id = :id LIMIT 1"
    );
    $stmt->execute(['id' => $reviewId]);

    if (!$stmt->fetch()) {
        setFlash('error', 'Không tìm thấy đánh giá.');
        redirect('reviews.php');
    }

    // Duyệt đánh giá
    if ($action === 'approve') {

        $stmt = $pdo->prepare(
            "UPDATE reviews
             SET status = 'approved'
             WHERE id = :id"
        );

        $stmt->execute(['id' => $reviewId]);

        setFlash('success', 'Đã duyệt đánh giá thành công.');
        redirect('reviews.php');
    }

    // Ẩn đánh giá
    if ($action === 'hide') {

        $stmt = $pdo->prepare(
            "UPDATE reviews
             SET status = 'hidden'
             WHERE id = :id"
        );

        $stmt->execute(['id' => $reviewId]);

        setFlash('success', 'Đã ẩn đánh giá.');
        redirect('reviews.php');
    }

    // Xóa đánh giá
    if ($action === 'delete') {

        $stmt = $pdo->prepare(
            "DELETE FROM reviews WHERE id = :id"
        );

        $stmt->execute(['id' => $reviewId]);

        setFlash('success', 'Đã xóa đánh giá.');
        redirect('reviews.php');
    }

    setFlash('error', 'Thao tác không hợp lệ.');
    redirect('reviews.php');
}

// =====================================
// THỐNG KÊ ĐÁNH GIÁ
// =====================================

$totalReviews = (int) $pdo->query(
    "SELECT COUNT(*) FROM reviews"
)->fetchColumn();

$approvedReviews = (int) $pdo->query(
    "SELECT COUNT(*) FROM reviews WHERE status = 'approved'"
)->fetchColumn();

$pendingReviews = (int) $pdo->query(
    "SELECT COUNT(*) FROM reviews WHERE status = 'pending'"
)->fetchColumn();

$hiddenReviews = (int) $pdo->query(
    "SELECT COUNT(*) FROM reviews WHERE status = 'hidden'"
)->fetchColumn();

// Điểm đánh giá trung bình của các đánh giá đã duyệt
$averageRating = (float) $pdo->query(
    "SELECT COALESCE(AVG(rating), 0)
     FROM reviews
     WHERE status = 'approved'"
)->fetchColumn();

// =====================================
// TÌM KIẾM VÀ LỌC
// =====================================

$keyword = trim($_GET['keyword'] ?? '');
$statusFilter = $_GET['status'] ?? '';
$ratingFilter = $_GET['rating'] ?? '';

$page = max(1, (int) ($_GET['page'] ?? 1));
$limit = 10;

$where = [];
$params = [];

if ($keyword !== '') {
    $where[] = "(
        u.fullname LIKE :customer_name
        OR p.name LIKE :product_name
        OR r.comment LIKE :review_comment
    )";

    $searchValue = '%' . $keyword . '%';

    $params['customer_name'] = $searchValue;
    $params['product_name'] = $searchValue;
    $params['review_comment'] = $searchValue;
}

$allowedStatuses = ['pending', 'approved', 'hidden'];

if (in_array($statusFilter, $allowedStatuses, true)) {
    $where[] = "r.status = :status";
    $params['status'] = $statusFilter;
}

if (in_array($ratingFilter, ['1', '2', '3', '4', '5'], true)) {
    $where[] = "r.rating = :rating";
    $params['rating'] = (int) $ratingFilter;
}

$whereSql = $where
    ? 'WHERE ' . implode(' AND ', $where)
    : '';

// =====================================
// ĐẾM KẾT QUẢ
// =====================================

$countSql = "
    SELECT COUNT(*)
    FROM reviews r
    INNER JOIN users u ON u.id = r.user_id
    INNER JOIN products p ON p.id = r.product_id
    {$whereSql}
";

$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);

$filteredTotal = (int) $countStmt->fetchColumn();

$totalPages = max(1, (int) ceil($filteredTotal / $limit));

if ($page > $totalPages) {
    $page = $totalPages;
}

$offset = ($page - 1) * $limit;

// =====================================
// LẤY DANH SÁCH ĐÁNH GIÁ
// =====================================

$sql = "
    SELECT
        r.id,
        r.rating,
        r.comment,
        r.status,
        r.created_at,
        u.fullname,
        p.name AS product_name
    FROM reviews r
    INNER JOIN users u ON u.id = r.user_id
    INNER JOIN products p ON p.id = r.product_id
    {$whereSql}
    ORDER BY r.created_at DESC, r.id DESC
    LIMIT {$limit} OFFSET {$offset}
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$reviews = $stmt->fetchAll();

$success = getFlash('success');
$error = getFlash('error');

?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= e($pageTitle) ?> - Gaming World</title>

    <link rel="stylesheet" href="../assets/css/admin.css">

    <style>

        .admin-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 260px;
            height: 100vh;
            background: #172033;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            z-index: 1000;
            box-shadow: 3px 0 15px rgba(0, 0, 0, 0.15);
        }

        /* Logo */
        .admin-sidebar .admin-logo {
            padding: 28px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            flex-shrink: 0;
        }

        .admin-sidebar .admin-logo h2 {
            margin: 0;
            color: #ffffff;
            font-size: 23px;
            font-weight: 800;
            letter-spacing: 0.5px;
        }

        .admin-sidebar .admin-logo span {
            display: block;
            margin-top: 7px;
            color: #94a3b8;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 2px;
        }

        /* Menu điều hướng */
        .admin-sidebar .admin-nav {
            display: flex;
            flex-direction: column;
            gap: 7px;
            padding: 20px 13px 25px;
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .admin-sidebar .admin-nav a {
            display: flex;
            align-items: center;
            min-height: 47px;
            padding: 12px 16px;
            border-radius: 9px;
            color: #cbd5e1;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.25s ease;
            border-left: 3px solid transparent;
        }

        .admin-sidebar .admin-nav a:hover {
            background: rgba(255, 255, 255, 0.09);
            color: #ffffff;
            border-left-color: #38bdf8;
            padding-left: 20px;
        }

        .admin-sidebar .admin-nav a.active {
            background: linear-gradient(
                135deg,
                #2563eb,
                #1d4ed8
            );
            color: #ffffff;
            font-weight: 700;
            border-left-color: #7dd3fc;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
        }

        /* Thanh cuộn sidebar */
        .admin-sidebar .admin-nav::-webkit-scrollbar {
            width: 5px;
        }

        .admin-sidebar .admin-nav::-webkit-scrollbar-track {
            background: transparent;
        }

        .admin-sidebar .admin-nav::-webkit-scrollbar-thumb {
            background: #475569;
            border-radius: 10px;
        }

        .admin-sidebar .admin-nav::-webkit-scrollbar-thumb:hover {
            background: #64748b;
        }

        .admin-sidebar .admin-nav {
            scrollbar-width: thin;
            scrollbar-color: #475569 transparent;
        }

        /* =================================
           ĐIỀU CHỈNH VỊ TRÍ NỘI DUNG
        ================================= */

        .admin-layout {
            min-height: 100vh;
        }

        .admin-main {
            margin-left: 260px;
            width: calc(100% - 260px);
            min-width: 0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .admin-sidebar {
                width: 220px;
            }

            .admin-main {
                margin-left: 220px;
                width: calc(100% - 220px);
            }

            .admin-sidebar .admin-logo h2 {
                font-size: 20px;
            }

            .admin-sidebar .admin-nav a {
                font-size: 13px;
                padding: 11px 12px;
            }
        }

        @media (max-width: 480px) {
            .admin-sidebar {
                width: 190px;
            }

            .admin-main {
                margin-left: 190px;
                width: calc(100% - 190px);
            }

            .admin-sidebar .admin-logo {
                padding: 22px 10px;
            }

            .admin-sidebar .admin-logo h2 {
                font-size: 17px;
            }

            .admin-sidebar .admin-nav {
                padding: 15px 8px;
            }

            .admin-sidebar .admin-nav a {
                font-size: 12px;
                padding: 10px;
            }
        }


/* =========================================
   FIX SIDEBAR CHE KHUẤT NỘI DUNG ADMIN
========================================= */

.admin-layout {
    display: block !important;
    width: 100%;
    min-height: 100vh;
}

/* Sidebar */
.admin-layout > .admin-sidebar {
    position: fixed !important;
    top: 0;
    left: 0;
    bottom: 0;

    width: 260px !important;
    min-width: 260px;
    max-width: 260px;

    box-sizing: border-box !important;
    flex-shrink: 0;

    z-index: 1000;
}

/* Nội dung chính */
.admin-layout > .admin-main {
    position: relative !important;

    margin-left: 260px !important;
    margin-right: 0 !important;

    width: calc(100% - 260px) !important;
    max-width: calc(100% - 260px);

    min-width: 0;
    box-sizing: border-box !important;

    overflow-x: auto;
}

/* Máy tính bảng */
@media (max-width: 768px) {
    .admin-layout > .admin-sidebar {
        width: 220px !important;
        min-width: 220px;
        max-width: 220px;
    }

    .admin-layout > .admin-main {
        margin-left: 220px !important;
        width: calc(100% - 220px) !important;
        max-width: calc(100% - 220px);
    }
}

/* Điện thoại */
@media (max-width: 480px) {
    .admin-layout > .admin-sidebar {
        width: 190px !important;
        min-width: 190px;
        max-width: 190px;
    }

    .admin-layout > .admin-main {
        margin-left: 190px !important;
        width: calc(100% - 190px) !important;
        max-width: calc(100% - 190px);
    }
}

    </style>
</head>

<body>

<div class="admin-layout">

    <aside class="admin-sidebar">

        <div class="admin-logo">
            <h2>Gaming World</h2>
            <span>Trang quản trị</span>
        </div>

        <nav class="admin-nav">
            <a href="index.php">Tổng quan</a>
            <a href="orders.php">Quản lý đơn hàng</a>
            <a href="products.php">Quản lý sản phẩm</a>
            <a href="categories.php">Quản lý danh mục</a>
            <a href="brands.php">Quản lý thương hiệu</a>
            <a href="users.php">Quản lý khách hàng</a>
            <a href="reviews.php" class="active">Quản lý đánh giá</a>
            <a href="inventory.php">Quản lý tồn kho</a>
            <a href="reports.php">Thống kê bán hàng</a>
            <a href="../index.php">Xem website</a>
            <a href="../logout.php">Đăng xuất</a>
        </nav>

    </aside>

    <main class="admin-main">

        <header class="admin-topbar">
            <div>
                <h1>Quản lý đánh giá sản phẩm</h1>
                <p>Kiểm duyệt và quản lý đánh giá của khách hàng.</p>
            </div>
        </header>

        <?php if ($success): ?>
            <div class="admin-alert success">
                <?= e($success) ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="admin-alert error">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <!-- THỐNG KÊ -->

        <section class="admin-stats-grid">

            <div class="admin-stat-card">
                <span>Tổng đánh giá</span>
                <strong><?= number_format($totalReviews) ?></strong>
            </div>

            <div class="admin-stat-card">
                <span>Đã duyệt</span>
                <strong><?= number_format($approvedReviews) ?></strong>
            </div>

            <div class="admin-stat-card">
                <span>Chờ duyệt</span>
                <strong><?= number_format($pendingReviews) ?></strong>
            </div>

            <div class="admin-stat-card">
                <span>Đã ẩn</span>
                <strong><?= number_format($hiddenReviews) ?></strong>
            </div>

            <div class="admin-stat-card">
                <span>Điểm trung bình</span>
                <strong><?= number_format($averageRating, 1) ?>/5</strong>
            </div>

        </section>

        <!-- TÌM KIẾM VÀ LỌC -->

        <section class="admin-dashboard-section">

            <div class="admin-section-heading">
                <h2>Danh sách đánh giá</h2>
            </div>

            <form method="GET" class="admin-review-filter">

                <input
                    type="text"
                    name="keyword"
                    placeholder="Tìm khách hàng, sản phẩm hoặc nội dung..."
                    value="<?= e($keyword) ?>"
                >

                <select name="status">
                    <option value="">Tất cả trạng thái</option>

                    <option value="pending"
                        <?= $statusFilter === 'pending' ? 'selected' : '' ?>>
                        Chờ duyệt
                    </option>

                    <option value="approved"
                        <?= $statusFilter === 'approved' ? 'selected' : '' ?>>
                        Đã duyệt
                    </option>

                    <option value="hidden"
                        <?= $statusFilter === 'hidden' ? 'selected' : '' ?>>
                        Đã ẩn
                    </option>
                </select>

                <select name="rating">
                    <option value="">Tất cả số sao</option>

                    <?php for ($i = 5; $i >= 1; $i--): ?>
                        <option
                            value="<?= $i ?>"
                            <?= $ratingFilter === (string) $i ? 'selected' : '' ?>
                        >
                            <?= $i ?> sao
                        </option>
                    <?php endfor; ?>
                </select>

                <button type="submit" class="admin-primary-btn">
                    Tìm kiếm
                </button>

                <a href="reviews.php" class="admin-secondary-btn">
                    Làm mới
                </a>

            </form>

            <!-- BẢNG ĐÁNH GIÁ -->

            <div class="admin-table-wrapper">

                <table class="admin-table">

                    <thead>
                        <tr>
                            <th>Mã</th>
                            <th>Khách hàng</th>
                            <th>Sản phẩm</th>
                            <th>Đánh giá</th>
                            <th>Nội dung</th>
                            <th>Trạng thái</th>
                            <th>Ngày gửi</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($reviews): ?>

                        <?php foreach ($reviews as $review): ?>

                            <tr>

                                <td>
                                    #<?= (int) $review['id'] ?>
                                </td>

                                <td>
                                    <?= e($review['fullname']) ?>
                                </td>

                                <td>
                                    <?= e($review['product_name']) ?>
                                </td>

                                <td>
                                    <span class="admin-review-stars">
                                        <?= str_repeat('★', max(0, min(5, (int) $review['rating']))) ?>
                                    </span>
                                    <small>
                                        (<?= (int) $review['rating'] ?>/5)
                                    </small>
                                </td>

                                <td class="admin-review-comment">
                                    <?= nl2br(e($review['comment'])) ?>
                                </td>

                                <td>
                                    <?php if ($review['status'] === 'approved'): ?>
                                        <span class="admin-status active">
                                            Đã duyệt
                                        </span>
                                    <?php elseif ($review['status'] === 'pending'): ?>
                                        <span class="admin-review-pending">
                                            Chờ duyệt
                                        </span>
                                    <?php else: ?>
                                        <span class="admin-status inactive">
                                            Đã ẩn
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?= !empty($review['created_at'])
                                        ? e(date('d/m/Y H:i', strtotime($review['created_at'])))
                                        : '---' ?>
                                </td>

                                <td>
                                    <div class="admin-review-actions">

                                        <?php if ($review['status'] !== 'approved'): ?>

                                            <form method="POST">
                                                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                                <input type="hidden" name="action" value="approve">
                                                <input type="hidden" name="review_id" value="<?= (int) $review['id'] ?>">

                                                <button type="submit" class="admin-review-approve">
                                                    Duyệt
                                                </button>
                                            </form>

                                        <?php endif; ?>

                                        <?php if ($review['status'] !== 'hidden'): ?>

                                            <form
                                                method="POST"
                                                onsubmit="return confirm('Bạn có chắc muốn ẩn đánh giá này?');"
                                            >
                                                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                                <input type="hidden" name="action" value="hide">
                                                <input type="hidden" name="review_id" value="<?= (int) $review['id'] ?>">

                                                <button type="submit" class="admin-review-hide">
                                                    Ẩn
                                                </button>
                                            </form>

                                        <?php endif; ?>

                                        <form
                                            method="POST"
                                            onsubmit="return confirm('Bạn có chắc muốn xóa vĩnh viễn đánh giá này?');"
                                        >
                                            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="review_id" value="<?= (int) $review['id'] ?>">

                                            <button type="submit" class="admin-review-delete">
                                                Xóa
                                            </button>
                                        </form>

                                    </div>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="8" class="admin-empty">
                                Chưa có đánh giá phù hợp.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

            <!-- PHÂN TRANG -->

            <?php if ($totalPages > 1): ?>

                <div class="admin-pagination">

                    <?php
                    $queryParams = [
                        'keyword' => $keyword,
                        'status' => $statusFilter,
                        'rating' => $ratingFilter
                    ];
                    ?>

                    <?php if ($page > 1): ?>
                        <a href="?<?= e(http_build_query(array_merge($queryParams, ['page' => $page - 1]))) ?>">
                            Trước
                        </a>
                    <?php endif; ?>

                    <span>
                        Trang <?= $page ?> / <?= $totalPages ?>
                    </span>

                    <?php if ($page < $totalPages): ?>
                        <a href="?<?= e(http_build_query(array_merge($queryParams, ['page' => $page + 1]))) ?>">
                            Tiếp
                        </a>
                    <?php endif; ?>

                </div>

            <?php endif; ?>

        </section>

    </main>

</div>

</body>
</html>
