
<?php
require_once __DIR__ . '/includes/functions.php';

requireLogin();

$pageTitle = 'Thông tin tài khoản';

$userId = $_SESSION['user_id'];
$errors = [];
$success = '';

$stmt = $pdo->prepare(
    "SELECT id, fullname, email, phone, address, password
     FROM users
     WHERE id = :id
     LIMIT 1"
);
$stmt->execute(['id' => $userId]);
$user = $stmt->fetch();

if (!$user) {
    $_SESSION = [];
    session_destroy();
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals(csrfToken(), $token)) {
        $errors[] = 'Phiên làm việc không hợp lệ.';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'update_profile') {
            $fullname = trim($_POST['fullname'] ?? '');
            $phone = trim($_POST['phone'] ?? '');
            $address = trim($_POST['address'] ?? '');

            if ($fullname === '') {
                $errors[] = 'Họ tên không được để trống.';
            }

            if (empty($errors)) {
                try {
                    $update = $pdo->prepare(
                        "UPDATE users
                         SET fullname = :fullname,
                             phone = :phone,
                             address = :address
                         WHERE id = :id"
                    );

                    $update->execute([
                        'fullname' => $fullname,
                        'phone' => $phone,
                        'address' => $address,
                        'id' => $userId
                    ]);

                    $_SESSION['fullname'] = $fullname;

                    $success = 'Cập nhật thông tin thành công!';

                    $stmt->execute(['id' => $userId]);
                    $user = $stmt->fetch();
                } catch (PDOException $e) {
                    error_log($e->getMessage());
                    $errors[] = 'Không thể cập nhật thông tin.';
                }
            }
        } elseif ($action === 'change_password') {
            $currentPassword = $_POST['current_password'] ?? '';
            $newPassword = $_POST['new_password'] ?? '';
            $confirmPassword = $_POST['confirm_password'] ?? '';

            if (!password_verify($currentPassword, $user['password'])) {
                $errors[] = 'Mật khẩu hiện tại không chính xác.';
            }

            if (strlen($newPassword) < 8) {
                $errors[] = 'Mật khẩu mới phải có ít nhất 8 ký tự.';
            }

            if ($newPassword !== $confirmPassword) {
                $errors[] = 'Mật khẩu xác nhận không khớp.';
            }

            if (empty($errors)) {
                try {
                    $hashedPassword = password_hash(
                        $newPassword,
                        PASSWORD_DEFAULT
                    );

                    $update = $pdo->prepare(
                        "UPDATE users
                         SET password = :password
                         WHERE id = :id"
                    );

                    $update->execute([
                        'password' => $hashedPassword,
                        'id' => $userId
                    ]);

                    $success = 'Đổi mật khẩu thành công.';

                    $stmt->execute(['id' => $userId]);
                    $user = $stmt->fetch();
                } catch (PDOException $e) {
                    error_log($e->getMessage());
                    $errors[] = 'Không thể đổi mật khẩu.';
                }
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="profile-container">
    <div class="profile-heading">
        <h1>Thông tin tài khoản</h1>
        <p>Quản lý thông tin cá nhân của bạn.</p>
    </div>

    <?php if ($success !== ''): ?>
        <div class="alert alert-success">
            <?= e($success) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <?php foreach ($errors as $error): ?>
                <p><?= e($error) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="profile-grid">
        <div class="profile-card">
            <h2>Thông tin cá nhân</h2>

            <form method="POST" action="profile.php">
                <input type="hidden" name="csrf_token"
                       value="<?= e(csrfToken()) ?>">
                <input type="hidden" name="action"
                       value="update_profile">

                <div class="form-group">
                    <label>Họ và tên</label>
                    <input type="text" name="fullname"
                           class="form-control"
                           value="<?= e($user['fullname']) ?>"
                           required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" class="form-control"
                           value="<?= e($user['email']) ?>"
                           disabled>
                    <small>Email hiện chưa hỗ trợ thay đổi.</small>
                </div>

                <div class="form-group">
                    <label>Số điện thoại</label>
                    <input type="tel" name="phone"
                           class="form-control"
                           value="<?= e($user['phone'] ?? '') ?>">
                </div>

                <div class="form-group">
                    <label>Địa chỉ</label>
                    <textarea name="address"
                              class="form-control"
                              rows="4"><?= e($user['address'] ?? '') ?></textarea>
                </div>

                <button type="submit" class="btn-submit">
                    Lưu thông tin
                </button>
            </form>
        </div>

        <div class="profile-card">
            <h2>Đổi mật khẩu</h2>

            <form method="POST" action="profile.php">
                <input type="hidden" name="csrf_token"
                       value="<?= e(csrfToken()) ?>">
                <input type="hidden" name="action"
                       value="change_password">

                <div class="form-group">
                    <label>Mật khẩu hiện tại</label>
                    <input type="password" name="current_password"
                           class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Mật khẩu mới</label>
                    <input type="password" name="new_password"
                           class="form-control"
                           minlength="8" required>
                </div>

                <div class="form-group">
                    <label>Xác nhận mật khẩu mới</label>
                    <input type="password" name="confirm_password"
                           class="form-control"
                           minlength="8" required>
                </div>

                <button type="submit" class="btn-submit">
                    Đổi mật khẩu
                </button>
            </form>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
