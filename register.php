
<?php
require_once __DIR__ . '/includes/functions.php';

$pageTitle = 'Đăng ký tài khoản';

$errors = [];
$fullname = '';
$email = '';
$phone = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';

    if (!hash_equals(csrfToken(), $token)) {
        $errors[] = 'Phiên làm việc không hợp lệ. Vui lòng tải lại trang.';
    }

    $fullname = trim($_POST['fullname'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($fullname === '') {
        $errors[] = 'Vui lòng nhập họ và tên.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Địa chỉ email không hợp lệ.';
    }

    if ($password === '' || strlen($password) < 3) {
        $errors[] = 'Mật khẩu phải có ít nhất 3 ký tự.';
    }

    if ($password !== $confirmPassword) {
        $errors[] = 'Mật khẩu xác nhận không khớp.';
    }

    if (empty($errors)) {
        try {
            $check = $pdo->prepare(
                "SELECT id FROM users WHERE email = :email LIMIT 1"
            );
            $check->execute(['email' => $email]);

            if ($check->fetch()) {
                $errors[] = 'Email này đã được đăng ký.';
            } else {
                $hashedPassword = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                $sql = "INSERT INTO users
                        (fullname, email, phone, password, address, role, status)
                        VALUES
                        (:fullname, :email, :phone, :password, '', 'customer', '1')";

                $stmt = $pdo->prepare($sql);
                $stmt->execute([
                    'fullname' => $fullname,
                    'email' => $email,
                    'phone' => $phone,
                    'password' => $hashedPassword
                ]);

                setFlash('success', 'Đăng ký thành công! Hãy đăng nhập.');
                redirect('login.php');
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $errors[] = 'Không thể tạo tài khoản. Vui lòng kiểm tra database.';
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="auth-container">
    <div class="auth-card">
        <h1>Tạo tài khoản</h1>
        <p class="auth-description">
            Đăng ký để mua sắm các sản phẩm Gaming Store.
        </p>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $error): ?>
                    <p><?= e($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="register.php">
            <input type="hidden" name="csrf_token"
                   value="<?= e(csrfToken()) ?>">

            <div class="form-group">
                <label>Họ và tên</label>
                <input type="text" name="fullname"
                       class="form-control"
                       value="<?= e($fullname) ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email"
                       class="form-control"
                       value="<?= e($email) ?>"
                       required>
            </div>

            <div class="form-group">
                <label>Số điện thoại</label>
                <input type="tel" name="phone"
                       class="form-control"
                       value="<?= e($phone) ?>">
            </div>

            <div class="form-group">
                <label>Mật khẩu</label>
                <input type="password" name="password"
                       class="form-control"
                       minlength="8" required>
            </div>

            <div class="form-group">
                <label>Xác nhận mật khẩu</label>
                <input type="password" name="confirm_password"
                       class="form-control"
                       minlength="8" required>
            </div>

            <button type="submit" class="btn-submit">
                Đăng ký
            </button>
        </form>

        <p class="auth-switch">
            Đã có tài khoản?
            <a href="login.php">Đăng nhập ngay</a>
        </p>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
