
<?php
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$pageTitle = 'Quản lý khách hàng';

$success = getFlash('success');
$error = getFlash('error');

// =====================================
// XỬ LÝ KHÓA / MỞ KHÓA TÀI KHOẢN
// =====================================

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken()) {
        setFlash('error', 'Phiên làm việc không hợp lệ. Vui lòng thử lại.');
        redirect('users.php');
    }

    $action = $_POST['action'] ?? '';
    $userId = (int) ($_POST['user_id'] ?? 0);

    if ($action === 'toggle_status' && $userId > 0) {

        // Không cho Admin tự khóa tài khoản của mình
        if ($userId === (int) $_SESSION['user_id']) {
            setFlash('error', 'Bạn không thể khóa tài khoản đang đăng nhập.');
            redirect('users.php');
        }

        // Chỉ cho phép khóa/mở khóa tài khoản khách hàng
        $stmt = $pdo->prepare(
            "SELECT id, role, status
             FROM users
             WHERE id = :id
             LIMIT 1"
        );

        $stmt->execute(['id' => $userId]);
        $targetUser = $stmt->fetch();

        if (!$targetUser) {
            setFlash('error', 'Không tìm thấy tài khoản.');
            redirect('users.php');
        }

        if ($targetUser['role'] === 'admin') {
            setFlash('error', 'Không thể khóa tài khoản quản trị viên tại đây.');
            redirect('users.php');
        }

        // status = 1: hoạt động
        // status = 0: bị khóa
        $newStatus = ((int) $targetUser['status'] === 1) ? 0 : 1;

        $stmt = $pdo->prepare(
            "UPDATE users
             SET status = :status
             WHERE id = :id AND role != 'admin'"
        );

        $stmt->execute([
            'status' => $newStatus,
            'id' => $userId
        ]);

        setFlash(
            'success',
            $newStatus === 1
                ? 'Đã mở khóa tài khoản khách hàng.'
                : 'Đã khóa tài khoản khách hàng.'
        );

        redirect('users.php');
    }

    redirect('users.php');
}

// =====================================
// BỘ LỌC VÀ TÌM KIẾM
// =====================================

$keyword = trim($_GET['keyword'] ?? '');
$roleFilter = $_GET['role'] ?? '';
$statusFilter = $_GET['status'] ?? '';

$page = max(1, (int) ($_GET['page'] ?? 1));
$limit = 10;
$offset = ($page - 1) * $limit;

$where = [];
$params = [];

// Tìm kiếm theo họ tên, email hoặc số điện thoại
if ($keyword !== '') {
    $where[] = "(
        fullname LIKE :keyword_name
        OR email LIKE :keyword_email
        OR phone LIKE :keyword_phone
    )";

    $searchKeyword = '%' . $keyword . '%';

    $params['keyword_name'] = $searchKeyword;
    $params['keyword_email'] = $searchKeyword;
    $params['keyword_phone'] = $searchKeyword;
}

// Lọc theo vai trò
if (in_array($roleFilter, ['admin', 'customer'], true)) {
    $where[] = "role = :role";
    $params['role'] = $roleFilter;
}

// Lọc theo trạng thái
if ($statusFilter === '1' || $statusFilter === '0') {
    $where[] = "status = :status";
    $params['status'] = (int) $statusFilter;
}

$whereSql = $where
    ? 'WHERE ' . implode(' AND ', $where)
    : '';

// =====================================
// THỐNG KÊ TÀI KHOẢN
// =====================================

$totalUsers = (int) $pdo->query(
    "SELECT COUNT(*) FROM users"
)->fetchColumn();

$totalCustomers = (int) $pdo->query(
    "SELECT COUNT(*) FROM users WHERE role = 'customer'"
)->fetchColumn();

$totalAdmins = (int) $pdo->query(
    "SELECT COUNT(*) FROM users WHERE role = 'admin'"
)->fetchColumn();

$activeUsers = (int) $pdo->query(
    "SELECT COUNT(*) FROM users WHERE status = 1"
)->fetchColumn();

$lockedUsers = (int) $pdo->query(
    "SELECT COUNT(*) FROM users WHERE status = 0"
)->fetchColumn();

// =====================================
// ĐẾM SỐ KẾT QUẢ PHÙ HỢP
// =====================================

$countSql = "SELECT COUNT(*) FROM users {$whereSql}";

$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);

$filteredTotal = (int) $countStmt->fetchColumn();
$totalPages = max(1, (int) ceil($filteredTotal / $limit));

// Nếu trang vượt quá số trang hiện có
if ($page > $totalPages) {
    $page = $totalPages;
    $offset = ($page - 1) * $limit;
}

// =====================================
// LẤY DANH SÁCH TÀI KHOẢN
// =====================================

$sql = "SELECT
            id,
            fullname,
            email,
            phone,
            role,
            status,
            created_at
        FROM users
        {$whereSql}
        ORDER BY id DESC
        LIMIT {$limit} OFFSET {$offset}";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$users = $stmt->fetchAll();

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
            <a href="users.php" class="active">Quản lý khách hàng</a>
            <a href="reviews.php">Quản lý đánh giá</a>
            <a href="inventory.php">Quản lý tồn kho</a>
            <a href="reports.php">Thống kê bán hàng</a>
            <a href="../index.php">Xem website</a>
            <a href="../logout.php">Đăng xuất</a>
        </nav>

    </aside>

    <main class="admin-main">

        <header class="admin-topbar">
            <div>
                <h1>Quản lý khách hàng</h1>
                <p>Xem và quản lý các tài khoản trên Gaming World.</p>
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
                <span>Tổng tài khoản</span>
                <strong><?= number_format($totalUsers) ?></strong>
            </div>

            <div class="admin-stat-card">
                <span>Khách hàng</span>
                <strong><?= number_format($totalCustomers) ?></strong>
            </div>

            <div class="admin-stat-card">
                <span>Quản trị viên</span>
                <strong><?= number_format($totalAdmins) ?></strong>
            </div>

            <div class="admin-stat-card">
                <span>Tài khoản hoạt động</span>
                <strong><?= number_format($activeUsers) ?></strong>
            </div>

            <div class="admin-stat-card">
                <span>Tài khoản bị khóa</span>
                <strong><?= number_format($lockedUsers) ?></strong>
            </div>

        </section>

        <!-- TÌM KIẾM VÀ LỌC -->

        <section class="admin-dashboard-section">

            <div class="admin-section-heading">
                <h2>Danh sách tài khoản</h2>
            </div>

            <form method="GET" class="admin-user-filter">

                <input
                    type="text"
                    name="keyword"
                    placeholder="Tìm tên, email hoặc số điện thoại..."
                    value="<?= e($keyword) ?>"
                >

                <select name="role">
                    <option value="">Tất cả vai trò</option>

                    <option
                        value="customer"
                        <?= $roleFilter === 'customer' ? 'selected' : '' ?>
                    >
                        Khách hàng
                    </option>

                    <option
                        value="admin"
                        <?= $roleFilter === 'admin' ? 'selected' : '' ?>
                    >
                        Quản trị viên
                    </option>
                </select>

                <select name="status">
                    <option value="">Tất cả trạng thái</option>

                    <option
                        value="1"
                        <?= $statusFilter === '1' ? 'selected' : '' ?>
                    >
                        Hoạt động
                    </option>

                    <option
                        value="0"
                        <?= $statusFilter === '0' ? 'selected' : '' ?>
                    >
                        Đã khóa
                    </option>
                </select>

                <button type="submit" class="admin-primary-btn">
                    Tìm kiếm
                </button>

                <a href="users.php" class="admin-secondary-btn">
                    Làm mới
                </a>

            </form>

            <!-- BẢNG TÀI KHOẢN -->

            <div class="admin-table-wrapper">

                <table class="admin-table">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Họ và tên</th>
                            <th>Email</th>
                            <th>Số điện thoại</th>
                            <th>Vai trò</th>
                            <th>Trạng thái</th>
                            <th>Ngày đăng ký</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($users): ?>

                        <?php foreach ($users as $user): ?>

                            <tr>

                                <td>
                                    #<?= (int) $user['id'] ?>
                                </td>

                                <td>
                                    <?= e($user['fullname']) ?>
                                </td>

                                <td>
                                    <?= e($user['email']) ?>
                                </td>

                                <td>
                                    <?= e($user['phone'] ?? 'Chưa cập nhật') ?>
                                </td>

                                <td>
                                    <?php if ($user['role'] === 'admin'): ?>
                                        <span class="admin-user-role admin-role-admin">
                                            Quản trị viên
                                        </span>
                                    <?php else: ?>
                                        <span class="admin-user-role admin-role-customer">
                                            Khách hàng
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?php if ((int) $user['status'] === 1): ?>
                                        <span class="admin-status active">
                                            Hoạt động
                                        </span>
                                    <?php else: ?>
                                        <span class="admin-status inactive">
                                            Đã khóa
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?= !empty($user['created_at'])
                                        ? e(date('d/m/Y', strtotime($user['created_at'])))
                                        : '---' ?>
                                </td>

                                <td>

                                    <?php if ($user['role'] !== 'admin'): ?>

                                        <form
                                            method="POST"
                                            onsubmit="return confirm('Bạn có chắc muốn thay đổi trạng thái tài khoản này?');"
                                        >

                                            <input
                                                type="hidden"
                                                name="csrf_token"
                                                value="<?= e(csrfToken()) ?>"
                                            >

                                            <input
                                                type="hidden"
                                                name="action"
                                                value="toggle_status"
                                            >

                                            <input
                                                type="hidden"
                                                name="user_id"
                                                value="<?= (int) $user['id'] ?>"
                                            >

                                            <?php if ((int) $user['status'] === 1): ?>
                                                <button
                                                    type="submit"
                                                    class="admin-delete-btn"
                                                >
                                                    Khóa tài khoản
                                                </button>
                                            <?php else: ?>
                                                <button
                                                    type="submit"
                                                    class="admin-unlock-btn"
                                                >
                                                    Mở khóa
                                                </button>
                                            <?php endif; ?>

                                        </form>

                                    <?php else: ?>

                                        <span class="admin-no-action">
                                            Không áp dụng
                                        </span>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="8" class="admin-empty">
                                Không tìm thấy tài khoản phù hợp.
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
                        'role' => $roleFilter,
                        'status' => $statusFilter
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
