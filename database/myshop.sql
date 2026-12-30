-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th12 29, 2026 lúc 07:43 AM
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
-- Cơ sở dữ liệu: `myshop`
--
CREATE DATABASE IF NOT EXISTS `myshop` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `myshop`;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `brands`
--

CREATE TABLE `brands` (
  `id` int(11) NOT NULL,
  `NAME` varchar(100) NOT NULL,
  `slug` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `STATUS` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `brands`
--

INSERT INTO `brands` (`id`, `NAME`, `slug`, `description`, `image`, `STATUS`, `created_at`, `updated_at`) VALUES
(1, 'ASUS', 'asus', 'Thương hiệu laptop gaming nổi tiếng với dòng ROG và TUF.', 'asus.png', 1, '2026-12-29 12:59:18', '2026-12-29 12:59:18'),
(2, 'MSI', 'msi', 'Chuyên laptop gaming hiệu năng cao và tản nhiệt tốt.', 'msi.png', 1, '2026-12-29 12:59:18', '2026-12-29 12:59:18'),
(3, 'Acer', 'acer', 'Nổi bật với dòng Predator cao cấp và Nitro tầm trung.', 'acer.png', 1, '2026-12-29 12:59:18', '2026-12-29 12:59:18'),
(4, 'Lenovo', 'lenovo', 'Được ưa chuộng nhờ dòng Legion và LOQ cân bằng hiệu năng.', 'lenovo.png', 1, '2026-12-29 12:59:18', '2026-12-29 12:59:18'),
(5, 'Gigabyte', 'gigabyte', 'Thương hiệu phần cứng với dòng AORUS và G-series.', 'gigabyte.png', 1, '2026-12-29 12:59:18', '2026-12-29 12:59:18');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Điện thoại', 'dien-thoai', 'Các dòng điện thoại thông minh mới nhất.', 'dien-thoai.jpg', 1, '2026-12-29 12:58:11', '2026-12-29 12:58:11'),
(2, 'Laptop', 'laptop', 'Máy tính xách tay văn phòng và gaming.', 'laptop.jpg', 1, '2026-12-29 12:58:11', '2026-12-29 12:58:11'),
(3, 'Máy tính bảng', 'may-tinh-bang', 'Tablet phục vụ học tập và giải trí.', 'tablet.jpg', 1, '2026-12-29 12:58:11', '2026-12-29 12:58:11'),
(4, 'Đồng hồ thông minh', 'dong-ho-thong-minh', 'Smartwatch theo dõi sức khỏe và thể thao.', 'smartwatch.jpg', 1, '2026-12-29 12:58:11', '2026-12-29 12:58:11'),
(5, 'Phụ kiện', 'phu-kien', 'Tai nghe, sạc dự phòng, cáp sạc chính hãng.', 'phu-kien.jpg', 1, '2026-12-29 12:58:11', '2026-12-29 12:58:11');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `brand_id` int(11) DEFAULT NULL,
  `sku` varchar(50) DEFAULT NULL,
  `name` varchar(200) NOT NULL,
  `slug` varchar(250) DEFAULT NULL,
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `sale_price` decimal(12,2) DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_featured` tinyint(4) NOT NULL DEFAULT 0,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `products`
--

INSERT INTO `products` (`id`, `category_id`, `brand_id`, `sku`, `name`, `slug`, `price`, `sale_price`, `quantity`, `image`, `description`, `is_featured`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'GM001', 'ASUS ROG Strix G16 G614', 'asus-rog-strix-g16-g614', 36990000.00, 34490000.00, 18, 'rog-g16.jpg', 'Laptop gaming màn hình 165Hz, tản nhiệt 3 quạt.', 1, 1, '2026-12-29 13:00:11', '2026-12-29 13:00:11'),
(2, 1, 1, 'GM002', 'ASUS TUF Gaming A15 FA507', 'asus-tuf-gaming-a15-fa507', 25990000.00, 23990000.00, 25, 'tuf-a15.jpg', 'Độ bền chuẩn quân đội, pin khỏe cho chơi game.', 1, 1, '2026-12-29 13:00:11', '2026-12-29 13:00:11'),
(3, 2, 1, 'GM003', 'ASUS ROG Strix XG27ACS', 'asus-rog-strix-xg27acs', 8490000.00, 7790000.00, 30, 'rog-mon.jpg', 'Màn hình gaming 27 inch 2K 180Hz.', 0, 1, '2026-12-29 13:00:11', '2026-12-29 13:00:11'),
(4, 3, 1, 'GM004', 'ASUS ROG Harpe Ace Aim Lab', 'asus-rog-harpe-ace-aim-lab', 3290000.00, NULL, 40, 'rog-mouse.jpg', 'Chuột gaming siêu nhẹ cho FPS.', 0, 1, '2026-12-29 13:00:11', '2026-12-29 13:00:11'),
(5, 1, 2, 'GM005', 'MSI Katana 15 B13VFK', 'msi-katana-15-b13vfk', 28990000.00, 26990000.00, 20, 'msi-katana-15.jpg', 'Cấu hình mạnh mẽ cho game AAA và eSports.', 1, 1, '2026-12-29 13:00:11', '2026-12-29 13:00:11'),
(6, 1, 2, 'GM006', 'MSI Cyborg 15 A13VE', 'msi-cyborg-15-a13ve', 22490000.00, 20490000.00, 22, 'msi-cyborg-15.jpg', 'Thiết kế bán trong suốt gọn nhẹ.', 0, 1, '2026-12-29 13:00:11', '2026-12-29 13:00:11'),
(7, 1, 2, 'GM007', 'MSI Raider GE78 HX', 'msi-raider-ge78-hx', 64990000.00, 59990000.00, 8, 'msi-raider.jpg', 'Dòng flagship màn hình lớn, dải LED Matrix.', 1, 1, '2026-12-29 13:00:11', '2026-12-29 13:00:11'),
(8, 4, 2, 'GM008', 'MSI Immerse GH50', 'msi-immerse-gh50', 1790000.00, 1490000.00, 35, 'msi-headset.jpg', 'Tai nghe giả lập âm thanh vòm 7.1.', 0, 1, '2026-12-29 13:00:11', '2026-12-29 13:00:11'),
(9, 1, 3, 'GM009', 'Acer Nitro 5 Tiger AN515', 'acer-nitro-5-tiger-an515', 23990000.00, 21490000.00, 28, 'nitro-5.jpg', 'Quốc dân phân khúc gaming phổ thông.', 1, 1, '2026-12-29 13:00:11', '2026-12-29 13:00:11'),
(10, 1, 3, 'GM010', 'Acer Nitro V 15 ANV15', 'acer-nitro-v-15-anv15', 21990000.00, NULL, 32, 'nitro-v15.jpg', 'Tản nhiệt quạt kép, dễ nâng cấp RAM/SSD.', 0, 1, '2026-12-29 13:00:11', '2026-12-29 13:00:11'),
(11, 1, 3, 'GM011', 'Acer Predator Helios Neo 16', 'acer-predator-helios-neo-16', 38990000.00, 35990000.00, 12, 'helios-neo-16.jpg', 'Màn hình 16 inch 165Hz chuẩn màu cao.', 1, 1, '2026-12-29 13:00:11', '2026-12-29 13:00:11'),
(12, 5, 3, 'GM012', 'Acer Predator Galea 350', 'acer-predator-galea-350', 2190000.00, 1890000.00, 20, 'predator-audio.jpg', 'Tai nghe gaming khung kim loại chắc chắn.', 0, 1, '2026-12-29 13:00:11', '2026-12-29 13:00:11'),
(13, 1, 4, 'GM013', 'Lenovo Legion 5 Pro 16IRX9', 'lenovo-legion-5-pro-16irx9', 41990000.00, 39490000.00, 15, 'legion-5-pro.jpg', 'Tỷ lệ 16:10, công suất GPU cao.', 1, 1, '2026-12-29 13:00:11', '2026-12-29 13:00:11'),
(14, 1, 4, 'GM014', 'Lenovo LOQ 15IAX9', 'lenovo-loq-15iax9', 22990000.00, 20990000.00, 30, 'loq-15.jpg', 'Kế thừa thiết kế tản nhiệt từ Legion.', 1, 1, '2026-12-29 13:00:11', '2026-12-29 13:00:11'),
(15, 1, 4, 'GM015', 'Lenovo Legion Slim 5 14', 'lenovo-legion-slim-5-14', 35990000.00, 33990000.00, 10, 'legion-slim-5.jpg', 'Màn hình OLED mỏng nhẹ, hiệu năng cao.', 0, 1, '2026-12-29 13:00:11', '2026-12-29 13:00:11'),
(16, 3, 4, 'GM016', 'Lenovo Legion K500 RGB', 'lenovo-legion-k500-rgb', 1690000.00, NULL, 45, 'legion-kb.jpg', 'Bàn phím cơ gaming switch đỏ.', 0, 1, '2026-12-29 13:00:11', '2026-12-29 13:00:11'),
(17, 1, 5, 'GM017', 'Gigabyte G5 MF', 'gigabyte-g5-mf', 20990000.00, 18990000.00, 24, 'gigabyte-g5.jpg', 'Giá dễ tiếp cận cho sinh viên chơi game.', 0, 1, '2026-12-29 13:00:11', '2026-12-29 13:00:11'),
(18, 1, 5, 'GM018', 'Gigabyte AORUS 16X', 'gigabyte-aorus-16x', 44990000.00, 41990000.00, 9, 'aorus-16x.jpg', 'Viền mỏng, hỗ trợ AI tối ưu hiệu năng.', 1, 1, '2026-12-29 13:00:11', '2026-12-29 13:00:11'),
(19, 2, 5, 'GM019', 'Gigabyte M27Q X', 'gigabyte-m27q-x', 9690000.00, 8890000.00, 16, 'm27q-x.jpg', 'Màn hình 240Hz tích hợp KVM switch.', 0, 1, '2026-12-29 13:00:11', '2026-12-29 13:00:11'),
(20, 5, 5, 'GM020', 'Gigabyte AORUS NVMe 1TB', 'gigabyte-aorus-nvme-1tb', 2490000.00, 2190000.00, 50, 'aorus-ssd.jpg', 'SSD tốc độ cao giảm thời gian tải game.', 0, 1, '2026-12-29 13:00:11', '2026-12-29 13:00:11');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'customer',
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `fullname`, `username`, `email`, `password_hash`, `phone`, `address`, `avatar`, `role`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Nguyễn Minh Anh', 'admin', 'admin@myshop.com', '$2y$10$WleESYMUB8P4.HJKPUl2jeTBaXu0gzkWYTYrxDKXLisoQewQHZDVG', '0901234567', 'Quận 1, TP. Hồ Chí Minh', 'admin.png', 'admin', 1, '2026-12-29 13:33:31', '2026-12-29 13:40:20'),
(2, 'Trần Quốc Bảo', 'staff', 'staff@myshop.com', '$2y$10$WleESYMUB8P4.HJKPUl2jeTBaXu0gzkWYTYrxDKXLisoQewQHZDVG', '0912345678', 'Quận 3, TP. Hồ Chí Minh', 'staff.png', 'staff', 1, '2026-12-29 13:33:31', '2026-12-29 13:40:20'),
(3, 'Lê Thu Hà', 'customer', 'customer@myshop.com', '$2y$10$WleESYMUB8P4.HJKPUl2jeTBaXu0gzkWYTYrxDKXLisoQewQHZDVG', '0987654321', 'TP. Thủ Đức, TP. Hồ Chí Minh', 'customer.png', 'customer', 1, '2026-12-29 13:33:31', '2026-12-29 13:40:20');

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
-- Chỉ mục cho bảng `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Chỉ mục cho bảng `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `brand_id` (`brand_id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
INSERT INTO products (
    sku, slug, name, category_id, brand_id,
    price, sale_price, quantity, image,
    description, is_featured, status
) VALUES
(
    'GM021', 'man-hinh-dell-pro-p2726h', 'Màn hình Dell Pro P2726H',
    1, 1, 4590000, 4190000, 15,
    '55639_man_hinh_dell_pro_p_p2726h__3_.jpg',
    'Màn hình văn phòng Dell Pro P2726H', 0, 1
),
(
    'GM022', 'pc-gaming-asus-rog-agent', 'PC Gaming ASUS ROG Agent',
    2, 2, 54990000, 51990000, 5,
    '57137_agent_pc_55_0ce57e9fd7e249a0a07e94768d56ca40_master.jpg',
    'PC Gaming cấu hình cao RTX', 1, 1
),
(
    'GM023', 'lenovo-idea-tab-plus', 'Lenovo Idea Tab Plus',
    3, 3, 7990000, 7290000, 20,
    '63488_m__y_t__nh_b___ng_lenovo_idea_tab_plus_zag70979vn.jpg',
    'Máy tính bảng Lenovo Idea Tab Plus', 0, 1
),
(
    'GM024', 'acer-aspire-gaming-7', 'Acer Aspire Gaming 7',
    4, 4, 21990000, 19990000, 12,
    '65127_laptop_acer_aspire_gaming_7_a715_59g_59rd__3_.jpg',
    'Laptop gaming Acer Aspire 7', 1, 1
),
(
    'GM025', 'apple-watch-ultra-49mm', 'Apple Watch Ultra 49mm',
    5, 5, 21990000, NULL, 10,
    'apple-watch-ultra-4-gps-cellular-49mm-vien-titanium-day-milan-titan-tu-nhien-2-639248520137467716.webp',
    'Đồng hồ thông minh viền titanium', 1, 1
),
(
    'GM026', 'nubia-gaming-phone', 'Nubia Gaming Phone',
    6, 6, 13990000, 12990000, 18,
    'download.webp',
    'Điện thoại gaming Nubia', 0, 1
);