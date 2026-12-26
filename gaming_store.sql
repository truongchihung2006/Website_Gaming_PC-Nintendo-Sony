-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th12 21, 2026 lúc 06:38 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `gaming_store`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `brands`
--

CREATE TABLE `brands` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `description` text DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `status` tinyint(4) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `brands`
--

INSERT INTO `brands` (`id`, `name`, `slug`, `description`, `logo`, `status`, `created_at`) VALUES
(1, 'Sony', 'sony', 'Thương hiệu điện tử và máy chơi game Sony', NULL, 1, '2026-12-02 14:24:37'),
(2, 'Nintendo', 'nintendo', 'Thương hiệu máy chơi game Nintendo', NULL, 1, '2026-12-02 14:24:37'),
(3, 'Logitech', 'logitech', 'Thiết bị và phụ kiện Gaming Logitech', NULL, 1, '2026-12-02 14:24:37'),
(4, 'Razer', 'razer', 'Thiết bị Gaming Razer', NULL, 1, '2026-12-02 14:24:37'),
(5, 'ASUS ROG', 'asus-rog', 'Thiết bị Gaming ASUS Republic of Gamers', NULL, 1, '2026-12-02 14:24:37'),
(6, 'SteelSeries', 'steelseries', 'Thiết bị Gaming SteelSeries', NULL, 1, '2026-12-02 14:24:37'),
(7, 'HyperX', 'hyperx', 'Thiết bị và phụ kiện Gaming HyperX', NULL, 1, '2026-12-02 14:24:37'),
(8, 'Corsair', 'corsair', 'Thiết bị PC Gaming Corsair', NULL, 1, '2026-12-02 14:24:37'),
(9, 'Acer', 'acer', 'Thiết bị máy tính và màn hình Acer', NULL, 0, '2026-12-02 14:24:37');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `carts`
--

CREATE TABLE `carts` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `carts`
--

INSERT INTO `carts` (`id`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 2, '2026-12-02 14:25:30', '2026-12-02 14:25:30'),
(2, 3, '2026-12-02 14:25:30', '2026-12-02 14:25:30'),
(3, 4, '2026-12-02 14:25:30', '2026-12-02 14:25:30'),
(4, 5, '2026-12-08 14:00:47', '2026-12-08 14:00:47');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cart_items`
--

CREATE TABLE `cart_items` (
  `id` int(11) NOT NULL,
  `cart_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `variant_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `cart_items`
--

INSERT INTO `cart_items` (`id`, `cart_id`, `product_id`, `variant_id`, `quantity`, `created_at`) VALUES
(7, 1, 1, 1, 1, '2026-12-02 14:50:24'),
(8, 1, 15, 7, 2, '2026-12-02 14:50:24'),
(9, 2, 4, 3, 1, '2026-12-02 14:50:24'),
(10, 2, 9, NULL, 1, '2026-12-02 14:50:24'),
(11, 3, 13, NULL, 1, '2026-12-02 14:50:24'),
(12, 3, 17, NULL, 2, '2026-12-02 14:50:24'),
(13, 1, 4, 3, 1, '2026-12-08 06:12:24'),
(16, 4, 19, 9, 1, '2026-12-20 06:00:01');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `slug` varchar(180) NOT NULL,
  `description` text DEFAULT NULL,
  `parent_id` int(11) DEFAULT NULL,
  `status` tinyint(4) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `parent_id`, `status`, `created_at`) VALUES
(1, 'Máy chơi game', 'may-choi-game', 'Các dòng máy chơi game phổ biến', NULL, 1, '2026-12-02 14:24:22'),
(2, 'Sony PlayStation', 'sony-playstation', 'Máy chơi game của Sony', 1, 1, '2026-12-02 14:24:22'),
(3, 'Nintendo', 'nintendo', 'Các dòng máy chơi game Nintendo', 1, 1, '2026-12-02 14:24:22'),
(4, 'Thiết bị PC Gaming', 'thiet-bi-pc-gaming', 'Thiết bị phục vụ chơi game trên PC', NULL, 1, '2026-12-02 14:24:22'),
(5, 'Bàn phím Gaming', 'ban-phim-gaming', 'Các loại bàn phím chơi game', 4, 1, '2026-12-02 14:24:22'),
(6, 'Chuột Gaming', 'chuot-gaming', 'Các loại chuột chơi game', 4, 1, '2026-12-02 14:24:22'),
(7, 'Màn hình Gaming', 'man-hinh-gaming', 'Các loại màn hình chơi game', 4, 1, '2026-12-02 14:24:22'),
(8, 'Tai nghe Gaming', 'tai-nghe-gaming', 'Các loại tai nghe chơi game', 4, 1, '2026-12-02 14:24:22'),
(9, 'Phụ kiện Gaming', 'phu-kien-gaming', 'Các phụ kiện dành cho máy chơi game và PC', NULL, 0, '2026-12-02 14:24:22'),
(10, 'Phụ kiện PlayStation', 'phu-kien-playstation', 'Phụ kiện dành cho Sony PlayStation', 9, 1, '2026-12-02 14:24:22'),
(11, 'Phụ kiện Nintendo', 'phu-kien-nintendo', 'Phụ kiện dành cho Nintendo', 9, 1, '2026-12-02 14:24:22'),
(12, 'Phụ kiện PC Gaming', 'phu-kien-pc-gaming', 'Phụ kiện dành cho PC Gaming', 9, 0, '2026-12-02 14:24:22');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_code` varchar(50) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `phone` varchar(15) NOT NULL,
  `address` text NOT NULL,
  `total_amount` decimal(15,2) NOT NULL,
  `shipping_fee` decimal(15,2) DEFAULT 0.00,
  `note` text DEFAULT NULL,
  `payment_method` enum('cod','bank_transfer','e_wallet') DEFAULT 'cod',
  `status` enum('pending','confirmed','shipping','completed','cancelled') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `order_code`, `fullname`, `phone`, `address`, `total_amount`, `shipping_fee`, `note`, `payment_method`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 'ORD0001', 'Nguyễn Văn An', '0900000002', 'Quận 1, TP. Hồ Chí Minh', 16570000.00, 30000.00, 'Giao hàng giờ hành chính', 'cod', 'completed', '2026-12-02 14:51:32', '2026-12-02 14:51:32'),
(2, 3, 'ORD0002', 'Trần Văn Bình', '0900000003', 'Quận 3, TP. Hồ Chí Minh', 9980000.00, 30000.00, 'Kiểm tra hàng trước khi nhận', 'bank_transfer', 'completed', '2026-12-02 14:51:32', '2026-12-11 06:44:03'),
(3, 4, 'ORD0003', 'Lê Thị Hoa', '0900000004', 'Quận 7, TP. Hồ Chí Minh', 3670000.00, 30000.00, 'Giao hàng buổi chiều', 'e_wallet', '', '2026-12-02 14:51:32', '2026-12-11 06:43:45'),
(7, 5, 'GS20261211075917876', 'unknown', '0987654321', '123 Lý Thường Kiệt, TPHCM', 7115500.00, 0.00, '', 'cod', 'confirmed', '2026-12-11 06:59:17', '2026-12-11 07:00:02'),
(8, 5, 'GS20261219155230368', 'unknown', '0987654321', '123 Lý Thường Kiệt', 5950000.00, 0.00, '', 'cod', '', '2026-12-19 14:52:30', '2026-12-20 13:54:02');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `variant_id` int(11) DEFAULT NULL,
  `product_name` varchar(200) NOT NULL,
  `price` decimal(15,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `subtotal` decimal(15,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `variant_id`, `product_name`, `price`, `quantity`, `subtotal`) VALUES
(1, 1, 1, 1, 'Sony PlayStation 5 Slim', 12990000.00, 1, 12990000.00),
(2, 1, 15, 7, 'Sony DualSense Wireless Controller', 1790000.00, 2, 3580000.00),
(3, 2, 4, 3, 'Nintendo Switch OLED', 7490000.00, 1, 7490000.00),
(4, 2, 9, NULL, 'Logitech G Pro X Superlight', 2490000.00, 1, 2490000.00),
(5, 3, 13, NULL, 'HyperX Cloud III', 2490000.00, 1, 2490000.00),
(6, 3, 17, NULL, 'Nintendo Joy-Con', 590000.00, 2, 1180000.00),
(10, 7, 4, 3, '', 7115500.00, 1, 0.00),
(11, 8, 19, 9, '', 5950000.00, 1, 0.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `transaction_code` varchar(100) DEFAULT NULL,
  `payment_method` enum('cod','bank_transfer','e_wallet') NOT NULL,
  `amount` decimal(15,2) NOT NULL,
  `status` enum('pending','success','failed','refunded') DEFAULT 'pending',
  `paid_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `payments`
--

INSERT INTO `payments` (`id`, `order_id`, `transaction_code`, `payment_method`, `amount`, `status`, `paid_at`, `created_at`) VALUES
(1, 1, 'PAY0001', 'cod', 16570000.00, 'success', '2026-12-02 21:52:16', '2026-12-02 14:52:16'),
(2, 2, 'PAY0002', 'bank_transfer', 10010000.00, 'success', '2026-12-02 21:52:16', '2026-12-02 14:52:16'),
(3, 3, 'PAY0003', 'e_wallet', 3700000.00, '', NULL, '2026-12-02 14:52:16'),
(4, 7, NULL, 'cod', 7115500.00, '', NULL, '2026-12-11 06:59:17'),
(5, 8, NULL, 'cod', 5950000.00, '', NULL, '2026-12-19 14:52:30');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `brand_id` int(11) NOT NULL,
  `name` varchar(200) NOT NULL,
  `slug` varchar(220) NOT NULL,
  `description` longtext DEFAULT NULL,
  `price` decimal(15,2) NOT NULL,
  `discount` decimal(5,2) DEFAULT 0.00,
  `stock` int(11) DEFAULT 0,
  `thumbnail` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive','out_of_stock') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `products`
--

INSERT INTO `products` (`id`, `category_id`, `brand_id`, `name`, `slug`, `description`, `price`, `discount`, `stock`, `thumbnail`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 'Sony PlayStation 5 Slim', 'sony-playstation-5-slim', 'Máy chơi game Sony PlayStation 5 Slim', 12990000.00, 5.00, 15, 'assets/images/PS5 Slim.png', 'active', '2026-12-02 14:42:49', '2026-12-06 14:32:55'),
(2, 2, 1, 'Sony PlayStation 5 Pro', 'sony-playstation-5-pro', 'Máy chơi game Sony PlayStation 5 Pro', 19990000.00, 0.00, 8, 'assets/images/PS5 Pro New.png', 'active', '2026-12-02 14:42:49', '2026-12-06 14:33:37'),
(3, 2, 1, 'Sony PlayStation 5 Digital', 'sony-playstation-5-digital', 'Máy chơi game PS5 phiên bản Digital', 11990000.00, 3.00, 10, 'assets/images/PS5 Digital Edition.png', 'active', '2026-12-02 14:42:49', '2026-12-06 14:33:50'),
(4, 3, 2, 'Nintendo Switch OLED', 'nintendo-switch-oled', 'Máy chơi game Nintendo Switch OLED', 7490000.00, 5.00, 20, 'assets/images/Nintendo Switch OLED.png', 'active', '2026-12-02 14:42:49', '2026-12-06 14:38:29'),
(5, 3, 2, 'Nintendo Switch Lite Hyrule Edition', 'nintendo-switch-lite', 'Máy chơi game cầm tay Nintendo Switch Lite', 4990000.00, 0.00, 18, 'uploads/products/97f8cad3c3708346537513574d3c10cc.webp', 'active', '2026-12-02 14:42:49', '2026-12-13 07:15:22'),
(6, 3, 2, 'Nintendo Switch 2', 'nintendo-switch-2', 'Máy chơi game thế hệ mới Nintendo Switch 2', 13990000.00, 0.00, 12, 'assets/images/Nintendo Switch 2.png', 'active', '2026-12-02 14:42:49', '2026-12-07 14:47:42'),
(7, 5, 4, 'Razer Ornata V3 RZ03-04460100-R3M1', 'razer-ornata-v3-rz03-04460100-r3m1', 'Bàn phím Gaming RGB Razer Ornata V3 RZ03-04460100-R3M1', 4290000.00, 10.00, 10, 'assets/images/Bàn phím Gaming RGB Razer Ornata V3 RZ03-04460100-R3M1.png', 'active', '2026-12-02 14:42:49', '2026-12-07 14:47:57'),
(8, 5, 3, 'Logitech G316 X 98 Keyboard', 'logitech-g316-x-98-keyboard', 'Bàn phím Gaming có dây Logitech G316 X 98', 3490000.00, 5.00, 12, 'assets/images/Bàn phím Gaming có dây Logitech G316 X 98.png', 'active', '2026-12-02 14:42:49', '2026-12-07 14:48:11'),
(9, 6, 3, 'Logitech G600 MMO - RGB Backlit', 'logitech-g600-mmo-rgb-backlit', 'Chuột Gaming có dây Logitech G600 MMO - RGB Backlit', 2490000.00, 5.00, 20, 'assets/images/Chuột Gaming có dây Logitech G600 MMO - RGB Backlit.png', 'active', '2026-12-02 14:42:49', '2026-12-07 14:48:28'),
(10, 6, 4, 'Razer Basilisk V3 Pro Ergonomic', 'razer-basilisk-v3-pro-ergonomic', 'Chuột Gaming Razer Basilisk V3 Pro Ergonomic không dây', 1890000.00, 0.00, 15, 'assets/images/Chuột Gaming Razer Basilisk V3 Pro Ergonomic không dây.png', 'active', '2026-12-02 14:42:49', '2026-12-07 14:48:40'),
(11, 7, 5, 'ASUS ROG STRIX OLED Gaming Monitor', 'asus-rog-strix-oled-gaming-monitor', 'Màn hình PC Gaming ASUS ROG STRIX OLED 26.5 inch 280Hz', 12990000.00, 5.00, 6, 'assets/images/Màn hình PC Gaming ASUS ROG STRIX OLED 26.5 inch 280Hz.png', 'active', '2026-12-02 14:42:49', '2026-12-07 14:48:51'),
(12, 7, 9, 'Acer Predator X34 GS Cong 1900R Gaming Monitor', 'acer-x34-gs-cong-1900r-gaming-monitor', 'Màn hình PC Gaming Acer Predator X34 GS Cong 1900R 34 inch 180Hz', 5990000.00, 0.00, 10, 'assets/images/Màn hình PC Gaming Acer Predator X34 GS Cong 1900R 34 inch 180Hz.png', 'active', '2026-12-02 14:42:49', '2026-12-07 14:49:08'),
(13, 8, 7, 'HyperX Cloud III Wireless', 'hyperx-cloud-iii-wireless', 'Tai nghe Gaming không dây HyperX Cloud III Wireless', 2490000.00, 5.00, 14, 'assets/images/Tai nghe Gaming không dây HyperX Cloud III Wireless.png', 'active', '2026-12-02 14:42:49', '2026-12-07 14:49:24'),
(14, 8, 6, 'SteelSeries VH360 USB - LED RGB', 'steelseries-vh360-usb-led-rgb', 'Tai nghe Gaming có dây SteelSeries VH360 USB - LED RGB', 4990000.00, 0.00, 7, 'assets/images/Tai nghe Gaming có dây SteelSeries VH360 USB - LED RGB.png', 'active', '2026-12-02 14:42:49', '2026-12-07 14:49:37'),
(15, 10, 1, 'Sony DualSense Controller', 'sony-dualsense-controller', 'Tay cầm chơi game PlayStation 5', 1790000.00, 0.00, 25, 'assets/images/Tay cầm chơi game PS5 Dualsense.png', 'active', '2026-12-02 14:42:49', '2026-12-07 14:49:48'),
(16, 11, 2, 'Nintendo Joy-Con', 'nintendo-joy-con', 'Tay cầm Joy-Con dành cho Nintendo Switch', 1790000.00, 0.00, 15, 'assets/images/Joycon Nintendo Switch.png', 'active', '2026-12-02 14:42:49', '2026-12-07 14:49:58'),
(17, 11, 2, 'Nintendo Switch Carrying Case', 'nintendo-switch-carrying-case', 'Túi chống sốc Nintendo Switch - OLED - Lite', 490000.00, 0.00, 20, 'assets/images/Túi chống sốc Nintendo Switch - OLED - Lite.png', 'active', '2026-12-02 14:42:49', '2026-12-07 14:50:12'),
(18, 12, 8, 'Corsair MM300 Mouse', 'corsair-mm300-mouse', 'Chuột Gaming Corsair A5 không dây', 580000.00, 0.00, 30, 'assets/images/Chuột Gaming Corsair A5 không dây.png', 'active', '2026-12-02 14:42:49', '2026-12-10 12:00:42'),
(19, 3, 2, 'Nintendo Switch Mario Limited Edition', 'nintendo-switch-mario-limited-edition', 'Máy chơi game Nintendo Switch tuyệt vời', 7590000.00, 0.30, 0, 'uploads/products/00e6bb8dc24f3bf88d29e48b81a3b8e3.jpg', 'active', '2026-12-10 14:26:00', '2026-12-13 14:16:20'),
(20, 3, 2, 'Nintendo Switch', 'nintendo-switch-neon-blue-red', 'Máy chơi game Nintendo Switch', 7590000.00, 5.10, 20, 'uploads/products/0051d59a2c774c6c53fb5d4cbc514c55.webp', 'active', '2026-12-13 06:56:56', '2026-12-13 14:42:08'),
(21, 2, 1, 'Sony PlayStation 5 Standard', 'sony-playstation-5-standard', 'Máy chơi game PS5 Standard rất là hay', 10990000.00, 5.00, 19, 'assets/images/PS5 Standard.png', 'active', '2026-12-16 14:23:24', '2026-12-16 14:24:17'),
(22, 11, 2, 'Dán màn hình Nintendo Switch 2', '', '', 500000.00, 0.20, 0, 'uploads/products/072746444737a3d87f0364ed7d6d52be.jpg', 'active', '2026-12-20 13:58:00', '2026-12-20 13:58:00'),
(23, 11, 2, 'Joycon Nintendo Switch 2', 'joycon-nintendo-switch-2', 'Joycon Nintendo Switch 2 sẽ thay mới cho Joycon Nintendo Switch 2 mất hay bị hư hỏng.', 2500000.00, 0.20, 30, 'assets/images/Joycon Nintendo Switch 2.png', 'active', '2026-12-20 14:09:38', '2026-12-20 14:10:37');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `product_images`
--

CREATE TABLE `product_images` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `is_primary` tinyint(4) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `product_images`
--

INSERT INTO `product_images` (`id`, `product_id`, `image`, `is_primary`, `created_at`) VALUES
(1, 1, 'assets/images/PS5 Slim Black.png', 1, '2026-12-02 14:46:54'),
(2, 2, 'assets/images/PS5 Pro NEW White.png', 1, '2026-12-02 14:46:54'),
(3, 4, 'assets/images/Nintendo Switch OLED Neon Blue-Red.png', 1, '2026-12-02 14:46:54'),
(4, 5, 'assets/images/Nintendo Switch Lite.png', 1, '2026-12-02 14:46:54'),
(5, 9, 'assets/images/Chuột Gaming có dây G702 LED RGB.png', 1, '2026-12-02 14:46:54'),
(6, 15, 'assets/images/Tay cầm chơi game PS5 Dualsense.png', 1, '2026-12-02 14:46:54'),
(10, 20, 'assets/images/Nintendo Switch with Mario Kart 8 Deluxe Bundle.png', 0, '2026-12-16 14:06:38'),
(11, 4, 'assets/images/Nintendo Switch OLED Pokemon Edition.png', 0, '2026-12-16 14:15:05'),
(12, 6, 'assets/images/Nintendo Switch 2 with Mario Kart World Bundle.png', 0, '2026-12-16 14:29:07');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `product_variants`
--

CREATE TABLE `product_variants` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `sku` varchar(100) NOT NULL,
  `variant_name` varchar(150) NOT NULL,
  `color` varchar(50) DEFAULT NULL,
  `storage` varchar(50) DEFAULT NULL,
  `price` decimal(15,2) DEFAULT NULL,
  `stock` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `product_variants`
--

INSERT INTO `product_variants` (`id`, `product_id`, `sku`, `variant_name`, `color`, `storage`, `price`, `stock`, `created_at`) VALUES
(1, 1, 'PS5-SLIM-WHITE', 'PS5 Slim White', 'Trắng', '1TB', 12990000.00, 10, '2026-12-02 14:48:32'),
(2, 1, 'PS5-SLIM-BLACK', 'PS5 Slim Black', 'Đen', '1TB', 13490000.00, 10, '2026-12-02 14:48:32'),
(3, 4, 'NSW-OLED-WHITE', 'Switch OLED White', 'Trắng', NULL, 7490000.00, 0, '2026-12-02 14:48:32'),
(5, 5, 'NSW-LITE-YELLOW', 'Switch Lite Yellow', 'Vàng', NULL, 4990000.00, 10, '2026-12-02 14:48:32'),
(6, 5, 'NSW-LITE-HYRULE-EDITION', 'Switch Lite Hyrule Edition', 'Đen - Vàng', NULL, 6990000.00, 20, '2026-12-02 14:48:32'),
(7, 15, 'DS5-WHITE', 'DualSense White', 'Trắng', NULL, 1790000.00, 15, '2026-12-02 14:48:32'),
(8, 15, 'DS5-BLACK', 'DualSense Black', 'Đen', NULL, 1790000.00, 10, '2026-12-02 14:48:32'),
(9, 19, 'NSW-MARIO-LIMITED-EDITION', 'Nintendo Switch Mario Limited Edition', 'Xanh và Đỏ', '256GB', 8500000.00, 2, '2026-12-11 07:01:54'),
(10, 4, 'NSW-OLED-NEON', 'Switch OLED Neon', 'Đỏ - Xanh', NULL, 7690000.00, 10, '2026-12-13 07:13:58'),
(11, 2, 'PS5-PRO-NEW-WHITE', 'PS5 Pro White', 'Trắng', '1TB', 21990000.00, 14, '2026-12-13 14:25:05'),
(12, 2, 'PS5-PRO-NEW', 'PS5 Pro NEW', 'Đen', '1TB', 19990000.00, 12, '2026-12-13 14:30:51'),
(13, 20, 'NSW-BLUE-RED', 'Nintendo Switch', 'Đỏ - Xanh', '256GB', 7590000.00, 15, '2026-12-13 14:44:03'),
(14, 20, 'NSW-MK8DX-BUNDLE', 'Nintendo Switch with Mario Kart 8 Deluxe Bundle', 'Đỏ - Xanh', '512GB', 8690000.00, 10, '2026-12-13 14:46:04'),
(15, 4, 'NSW-OLED-POKEMON-EDITION', 'Nintendo Switch OLED Pokemon Edition', 'Đỏ - Trắng - Tím', '512GB', 10900000.00, 10, '2026-12-16 14:13:46'),
(16, 6, 'NSW-2', 'Nintendo Switch 2', 'Đỏ - Đen', '256GB', 13990000.00, 17, '2026-12-16 14:26:27'),
(17, 6, 'NSW-2-MKWORLD-BUNDLE', 'Nintendo Switch 2 with Mario Kart World Bundle', 'Đỏ - Đen', '256GB', 15990000.00, 12, '2026-12-16 14:28:10');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `rating` tinyint(4) NOT NULL,
  `comment` text DEFAULT NULL,
  `status` tinyint(4) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ;

--
-- Đang đổ dữ liệu cho bảng `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `product_id`, `rating`, `comment`, `status`, `created_at`) VALUES
(1, 2, 1, 5, 'Máy chơi game hoạt động rất tốt.', 1, '2026-12-02 14:52:28'),
(2, 2, 15, 5, 'Tay cầm DualSense sử dụng rất tốt.', 1, '2026-12-02 14:52:28'),
(3, 3, 4, 5, 'Nintendo Switch OLED có màn hình đẹp.', 1, '2026-12-02 14:52:28'),
(4, 3, 9, 4, 'Chuột nhẹ, sử dụng tốt khi chơi game.', 1, '2026-12-02 14:52:28'),
(5, 4, 13, 5, 'Tai nghe có chất lượng âm thanh tốt.', 0, '2026-12-02 14:52:28'),
(6, 5, 19, 5, 'Máy chơi game Nintendo Switch phiên bản giới hạn thật tuyệt vời.', 1, '2026-12-20 14:38:56');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `role` enum('admin','customer') DEFAULT 'customer',
  `status` tinyint(4) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `fullname`, `email`, `password`, `phone`, `address`, `role`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Admin Gaming', 'admin@gamingstore.com', '$2y$10$CdDRvOeKEj3InlsGjEej.eTlGMBA/KBZqNqoZ6HaHDkgRBlnkSIDS', '0900000001', 'TP. Hồ Chí Minh', 'admin', 1, '2026-12-02 14:24:05', '2026-12-07 14:31:31'),
(2, 'Nguyễn Văn An', 'an@gmail.com', '$2y$10$5W79pv6ehHS9pM4wJp9qUu7dteRQ4PtIoKCwlCmhlgFjbDQnlAeIC', '0900000002', 'Quận 1, TP. Hồ Chí Minh', 'customer', 0, '2026-12-02 14:24:05', '2026-12-20 14:12:56'),
(3, 'Trần Văn Bình', 'binh@gmail.com', '$2y$10$R0qkHQSIxNTo5D3iRzz7OuQm1DOg.SNMcliHVedYnK36yYtHxasku', '0900000003', 'Quận 3, TP. Hồ Chí Minh', 'customer', 1, '2026-12-02 14:24:05', '2026-12-07 14:33:07'),
(4, 'Lê Thị Hoa', 'hoa@gmail.com', '$2y$10$R0qkHQSIxNTo5D3iRzz7OuQm1DOg.SNMcliHVedYnK36yYtHxasku', '0900000004', 'Quận 7, TP. Hồ Chí Minh', 'customer', 1, '2026-12-02 14:24:05', '2026-12-10 14:13:56'),
(5, 'unknown', 'unknown12@gmail.com', '$2y$10$R0qkHQSIxNTo5D3iRzz7OuQm1DOg.SNMcliHVedYnK36yYtHxasku', '0987654321', '', 'customer', 1, '2026-12-07 13:59:26', '2026-12-10 14:13:59'),
(7, 'unknown123', 'unknown123@gmail.com', '$2y$10$R0qkHQSIxNTo5D3iRzz7OuQm1DOg.SNMcliHVedYnK36yYtHxasku', '1122334455', '', 'customer', 1, '2026-12-07 14:21:09', '2026-12-07 14:35:52');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Chỉ mục cho bảng `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Chỉ mục cho bảng `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_cart_items_cart` (`cart_id`),
  ADD KEY `fk_cart_items_product` (`product_id`),
  ADD KEY `fk_cart_items_variant` (`variant_id`);

--
-- Chỉ mục cho bảng `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `fk_categories_parent` (`parent_id`);

--
-- Chỉ mục cho bảng `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `order_code` (`order_code`),
  ADD KEY `fk_orders_user` (`user_id`);

--
-- Chỉ mục cho bảng `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_order_items_order` (`order_id`),
  ADD KEY `fk_order_items_product` (`product_id`),
  ADD KEY `fk_order_items_variant` (`variant_id`);

--
-- Chỉ mục cho bảng `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_payments_order` (`order_id`);

--
-- Chỉ mục cho bảng `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `fk_products_category` (`category_id`),
  ADD KEY `fk_products_brand` (`brand_id`);

--
-- Chỉ mục cho bảng `product_images`
--
ALTER TABLE `product_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_product_images_product` (`product_id`);

--
-- Chỉ mục cho bảng `product_variants`
--
ALTER TABLE `product_variants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD KEY `fk_variants_product` (`product_id`);

--
-- Chỉ mục cho bảng `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_user_product_review` (`user_id`,`product_id`),
  ADD KEY `fk_reviews_product` (`product_id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT cho bảng `carts`
--
ALTER TABLE `carts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT cho bảng `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT cho bảng `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT cho bảng `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT cho bảng `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT cho bảng `product_images`
--
ALTER TABLE `product_images`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT cho bảng `product_variants`
--
ALTER TABLE `product_variants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT cho bảng `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `fk_carts_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `fk_cart_items_cart` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_cart_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_cart_items_variant` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `fk_categories_parent` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_order_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_order_items_variant` FOREIGN KEY (`variant_id`) REFERENCES `product_variants` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_payments_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `fk_products_brand` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `product_images`
--
ALTER TABLE `product_images`
  ADD CONSTRAINT `fk_product_images_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `product_variants`
--
ALTER TABLE `product_variants`
  ADD CONSTRAINT `fk_variants_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Các ràng buộc cho bảng `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `fk_reviews_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_reviews_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
