<?php

require_once __DIR__ . '/../controllers/admin/DashboardController.php';
require_once __DIR__ . '/../controllers/admin/CategoryController.php';

$page = $_GET['page'] ?? 'dashboard';

switch ($page) {
    case 'dashboard':
        $controller = new DashboardController();
        $controller->index();
        break;

    case 'category':
        $controller = new CategoryController();
        $controller->index();
        break;

    default:
        // Trả về mã trạng thái HTTP 404 (Not Found)
        http_response_code(404);
        echo 'Trang không tồn tại.';
        break;
}