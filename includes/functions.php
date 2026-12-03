
<?php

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
    return isset($_SESSION['user']);
}

// Kiểm tra quyền Admin
function isAdmin() {
    return isLoggedIn()
        && $_SESSION['user']['role'] === 'admin';
}
