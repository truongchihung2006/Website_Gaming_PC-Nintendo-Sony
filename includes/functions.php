
<?php

// Khởi tạo Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Làm sạch dữ liệu khi hiển thị HTML
function e($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

// Định dạng tiền VNĐ
function formatPrice($price) {
    return number_format($price, 0, ',', '.') . ' ₫';
}

// Tính giá sau giảm giá
function getSalePrice($price, $discount) {
    return $price * (1 - $discount / 100);
}

// Kiểm tra đăng nhập
function isLoggedIn() {
    return isset($_SESSION['user']['id']);
}

// Kiểm tra quyền Admin
function isAdmin() {
    return isLoggedIn()
        && $_SESSION['user']['role'] === 'admin';
}

// Yêu cầu người dùng đăng nhập
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

// Yêu cầu quyền Admin
function requireAdmin() {
    requireLogin();

    if (!isAdmin()) {
        http_response_code(403);
        exit('Bạn không có quyền truy cập trang này.');
    }
}

// Tạo CSRF Token
function csrfToken() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(
            random_bytes(32)
        );
    }

    return $_SESSION['csrf_token'];
}

// Kiểm tra CSRF Token
function verifyCsrfToken() {
    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals(csrfToken(), $token)
    ) {
        http_response_code(403);
        exit('Yêu cầu không hợp lệ. Vui lòng tải lại trang.');
    }
}

// Lưu thông báo Session
function setFlash($type, $message) {
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

// Hiển thị thông báo Session
function showFlash() {
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];

        echo '<div class="alert alert-' .
            e($flash['type']) . '">';

        echo e($flash['message']);

        echo '</div>';

        unset($_SESSION['flash']);
    }
}

// Chuyển trang
function redirect($url) {
    header('Location: ' . $url);
    exit;
}
