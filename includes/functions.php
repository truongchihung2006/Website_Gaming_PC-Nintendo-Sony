
<?php

// Khởi tạo session nếu chưa tồn tại.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Kết nối database.
require_once __DIR__ . '/../config/database.php';

// Chuyển đổi dữ liệu để tránh HTML Injection.
function e($value): string
{
    return htmlspecialchars(
        (string)($value ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

// Định dạng giá tiền Việt Nam.
function formatPrice($price): string
{
    return number_format((float)$price, 0, ',', '.') . ' đ';
}

// Tính giá bán sau giảm giá.
// discount có thể lưu dạng 10 (10%) hoặc 0.10 (10%).
function getSalePrice($price, $discount = 0): float
{
    $price = max(0, (float)$price);
    $discount = max(0, (float)$discount);

    if ($discount > 1) {
        $discount = $discount / 100;
    }

    $discount = min($discount, 1);

    return $price * (1 - $discount);
}

// Kiểm tra người dùng đã đăng nhập.
function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']);
}

// Kiểm tra tài khoản quản trị.
function isAdmin(): bool
{
    return isLoggedIn()
        && isset($_SESSION['role'])
        && $_SESSION['role'] === 'admin';
}

// Chuyển hướng trang.
function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

// Tạo mã CSRF.
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

// Kiểm tra mã CSRF gửi lên.
function verifyCsrfToken(): bool
{
    $token = $_POST['csrf_token'] ?? '';

    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

// Lưu thông báo tạm thời.
function setFlash(string $key, string $message): void
{
    $_SESSION['flash'][$key] = $message;
}

// Lấy và xóa thông báo tạm thời.
function getFlash(string $key): ?string
{
    if (!isset($_SESSION['flash'][$key])) {
        return null;
    }

    $message = $_SESSION['flash'][$key];
    unset($_SESSION['flash'][$key]);

    return $message;
}

// Yêu cầu người dùng đăng nhập.
function requireLogin(): void
{
    if (!isLoggedIn()) {
        setFlash('error', 'Vui lòng đăng nhập để tiếp tục.');
        redirect('login.php');
    }
}

// Yêu cầu quyền quản trị.
function requireAdmin(): void
{
    if (!isAdmin()) {
        setFlash('error', 'Bạn không có quyền truy cập chức năng này.');
        redirect('../login.php');
    }
}
