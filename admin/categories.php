
<?php
require_once __DIR__ . '/../includes/functions.php';

requireAdmin();

$pageTitle = 'Quản lý danh mục';

$errors = [];
$editCategory = null;

// Thêm hoặc cập nhật danh mục
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verifyCsrfToken()) {
        setFlash('error', 'Phiên làm việc không hợp lệ. Vui lòng thử lại.');
        redirect('categories.php');
    }

    $action = $_POST['action'] ?? '';
    $name = trim($_POST['name'] ?? '');
    $id = (int) ($_POST['id'] ?? 0);

    if ($action === 'save') {

        if ($name === '') {
            $errors[] = 'Vui lòng nhập tên danh mục.';
        }

        if (mb_strlen($name) > 150) {
            $errors[] = 'Tên danh mục không được vượt quá 150 ký tự.';
        }

        // Kiểm tra trùng tên
        if (!$errors) {
            $stmt = $pdo->prepare(
                "SELECT id FROM categories
                 WHERE name = :name AND id != :id
                 LIMIT 1"
            );

            $stmt->execute([
                'name' => $name,
                'id' => $id
            ]);

            if ($stmt->fetch()) {
                $errors[] = 'Tên danh mục này đã tồn tại.';
            }
        }

        if (!$errors) {

            if ($id > 0) {
                $stmt = $pdo->prepare(
                    "UPDATE categories
                     SET name = :name
                     WHERE id = :id"
                );

                $stmt->execute([
                    'name' => $name,
                    'id' => $id
                ]);

                setFlash('success', 'Cập nhật danh mục thành công.');

            } else {
                $stmt = $pdo->prepare(
                    "INSERT INTO categories (name, status)
                     VALUES (:name, 'active')"
                );

                $stmt->execute(['name' => $name]);

                setFlash('success', 'Thêm danh mục thành công.');
            }

            redirect('categories.php');
        }
    }

    // Ẩn hoặc kích hoạt lại danh mục
    if ($action === 'toggle' && $id > 0) {

        $stmt = $pdo->prepare(
            "UPDATE categories
             SET status = CASE
                WHEN status = 'active' THEN 'inactive'
                ELSE 'active'
             END
             WHERE id = :id"
        );

        $stmt->execute(['id' => $id]);

        setFlash('success', 'Đã cập nhật trạng thái danh mục.');
        redirect('categories.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($errors) && ($id ?? 0) > 0) {
    $editCategory = [
        'id' => $id,
        'name' => $name
    ];
}

// Lấy danh mục cần sửa
$editId = (int) ($_GET['edit'] ?? 0);

if ($editId > 0) {
    $stmt = $pdo->prepare(
        "SELECT id, name, status
         FROM categories
         WHERE id = :id
         LIMIT 1"
    );

    $stmt->execute(['id' => $editId]);
    $editCategory = $stmt->fetch();

    if (!$editCategory) {
        setFlash('error', 'Không tìm thấy danh mục.');
        redirect('categories.php');
    }
}

// Tìm kiếm
$keyword = trim($_GET['keyword'] ?? '');

$sql = "SELECT
            c.id,
            c.name,
            c.status,
            COUNT(p.id) AS product_count
        FROM categories c
        LEFT JOIN products p ON p.category_id = c.id";

$params = [];

if ($keyword !== '') {
    $sql .= " WHERE c.name LIKE :keyword";
    $params['keyword'] = '%' . $keyword . '%';
}

$sql .= " GROUP BY c.id, c.name, c.status
          ORDER BY c.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$categories = $stmt->fetchAll();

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
            <a href="categories.php" class="active">Quản lý danh mục</a>
            <a href="brands.php">Quản lý thương hiệu</a>
            <a href="users.php">Quản lý khách hàng</a>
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
                <h1>Quản lý danh mục</h1>
                <p>Thêm, chỉnh sửa và quản lý các danh mục sản phẩm.</p>
            </div>
        </header>

        <?php if ($success): ?>
            <div class="admin-alert success"><?= e($success) ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="admin-alert error"><?= e($error) ?></div>
        <?php endif; ?>

        <section class="admin-dashboard-section">

            <div class="admin-section-heading">
                <h2><?= $editCategory ? 'Chỉnh sửa danh mục' : 'Thêm danh mục mới' ?></h2>
            </div>

            <?php foreach ($errors as $message): ?>
                <div class="admin-alert error"><?= e($message) ?></div>
            <?php endforeach; ?>

            <form method="POST" class="admin-simple-form">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <input type="hidden" name="action" value="save">
                <input type="hidden" name="id" value="<?= (int) ($editCategory['id'] ?? 0) ?>">

                <label for="name">Tên danh mục</label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    maxlength="150"
                    required
                    placeholder="Ví dụ: Máy chơi game PlayStation"
                    value="<?= e(
                        $editCategory['name']
                        ?? ($_POST['name'] ?? '')
                    ) ?>"
                >

                <div class="admin-form-actions">
                    <button type="submit" class="admin-primary-btn">
                        <?= $editCategory ? 'Lưu thay đổi' : 'Thêm danh mục' ?>
                    </button>

                    <?php if ($editCategory): ?>
                        <a href="categories.php" class="admin-secondary-btn">
                            Hủy
                        </a>
                    <?php endif; ?>
                </div>
            </form>

        </section>

        <section class="admin-dashboard-section">

            <div class="admin-section-heading">
                <h2>Danh sách danh mục</h2>
            </div>

            <form method="GET" class="admin-search-form">
                <input
                    type="text"
                    name="keyword"
                    placeholder="Tìm tên danh mục..."
                    value="<?= e($keyword) ?>"
                >

                <button type="submit" class="admin-primary-btn">Tìm kiếm</button>
                <a href="categories.php" class="admin-secondary-btn">Làm mới</a>
            </form>

            <div class="admin-table-wrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Tên danh mục</th>
                            <th>Số sản phẩm</th>
                            <th>Trạng thái</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php if ($categories): ?>
                        <?php foreach ($categories as $category): ?>
                            <tr>
                                <td><?= (int) $category['id'] ?></td>
                                <td><?= e($category['name']) ?></td>
                                <td><?= (int) $category['product_count'] ?></td>

                                <td>
                                    <span class="admin-status <?= $category['status'] === 'active' ? 'active' : 'inactive' ?>">
                                        <?= $category['status'] === 'active' ? 'Đang hoạt động' : 'Đã ẩn' ?>
                                    </span>
                                </td>

                                <td>
                                    <div class="admin-action-group">

                                        <a
                                            href="categories.php?edit=<?= (int) $category['id'] ?>"
                                            class="admin-edit-btn"
                                        >
                                            Sửa
                                        </a>

                                        <form method="POST" onsubmit="return confirm('Bạn có chắc muốn thay đổi trạng thái danh mục này?');">
                                            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                            <input type="hidden" name="action" value="toggle">
                                            <input type="hidden" name="id" value="<?= (int) $category['id'] ?>">

                                            <button type="submit" class="admin-delete-btn">
                                                <?= $category['status'] === 'active' ? 'Ẩn' : 'Hiện lại' ?>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="admin-empty">
                                Không tìm thấy danh mục nào.
                            </td>
                        </tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </section>

    </main>
</div>

</body>
</html>
