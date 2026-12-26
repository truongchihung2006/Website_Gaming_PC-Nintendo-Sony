
<?php
require_once __DIR__ . '/includes/functions.php';

if (isLoggedIn()) {
    redirect('index.php');
}

$pageTitle = 'Đăng nhập';
$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals(csrfToken(), $token)) {
        $error = 'Phiên làm việc không hợp lệ. Vui lòng tải lại trang.';
    } else {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($email === '' || $password === '') {
            $error = 'Vui lòng nhập email và mật khẩu.';
        } else {
            try {
                $stmt = $pdo->prepare(
                    "SELECT id, fullname, email, password, role, status
                     FROM users
                     WHERE email = :email
                     LIMIT 1"
                );

                $stmt->execute(['email' => $email]);
                $user = $stmt->fetch();

                if (!$user || !password_verify($password, $user['password'])) {
                    $error = 'Email hoặc mật khẩu không chính xác.';
                } elseif ((int)$user['status'] !== 1) {
                    $error = 'Tài khoản hiện không thể đăng nhập.';
                } else {
                    session_regenerate_id(true);

                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['fullname'] = $user['fullname'];
                    $_SESSION['email'] = $user['email'];
                    $_SESSION['role'] = $user['role'];

                    setFlash('success', 'Đăng nhập thành công!');

                    if ($user['role'] === 'admin') {
                        redirect('admin/index.php');
                    }

                    redirect('index.php');
                }
            } catch (PDOException $e) {
                error_log($e->getMessage());
                $error = 'Không thể đăng nhập. Vui lòng thử lại.';
            }
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="auth-container">
    <div class="auth-card">
        <h1>Đăng nhập</h1>
        <p class="auth-description">
            Chào mừng bạn quay trở lại Gaming Store.
        </p>

        <?php if ($error !== ''): ?>
            <div class="alert alert-error">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <input type="hidden" name="csrf_token"
                   value="<?= e(csrfToken()) ?>">

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email"
                       class="form-control"
                       value="<?= e($email) ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Mật khẩu</label>
                <input type="password" name="password"
                       class="form-control"
                       required>
            </div>

            <button type="submit" class="btn-submit">
                Đăng nhập
            </button>
        </form>

        <p class="auth-switch">
            Chưa có tài khoản?
            <a href="register.php">Đăng ký ngay</a>
        </p>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
