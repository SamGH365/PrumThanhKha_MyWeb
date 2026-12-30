# MyShop (Lab 6 - PHP & MySQL MVC)

## Chức năng đã hoàn thiện
- Cấu trúc MVC phân chia Admin / Client, kết nối PDO (`DatabasePDO`).
- Layout Admin dùng chung (`header.php`, `sidebar.php`, `footer.php`, `main.php`) + Output Buffering.
- Routing tại `admin/index.php` với `switch` và HTTP 404.
- CRUD Danh mục (`Category`), Thương hiệu (`Brand`), Người dùng (`User` có `password_hash()`).
- Danh sách Sản phẩm (`ProductDAO::getAll()`, `ProductController::index()`).

## Cài đặt nhanh
1. Import `database/myshop.sql` vào MySQL/phpMyAdmin.
2. Chạy `database/fix_products_lab6.sql` (nếu cần đồng bộ tên ảnh `.png`).
3. Truy cập `http://localhost/<ThuMuc>/admin/`.