<?php

declare(strict_types=1);

$rootDir = dirname(__DIR__);
$controllerDir = $rootDir . '/controllers/admin/';

require_once $controllerDir . 'DashboardController.php';
require_once $controllerDir . 'CategoryController.php';
require_once $controllerDir . 'BrandController.php';
require_once $controllerDir . 'ProductController.php';
require_once $controllerDir . 'UserController.php';

$page = $_GET['page'] ?? 'dashboard';

$controllers = [
    'dashboard' => DashboardController::class,
    'category'  => CategoryController::class,
    'brand'     => BrandController::class,
    'product'   => ProductController::class,
    'user'      => UserController::class,
];

if (!isset($controllers[$page])) {
    http_response_code(404);
    $title = 'Không tìm thấy trang';
    $error = 'Trang không tồn tại.';
    ob_start();
    ?>
    <div class="alert alert-danger mb-0">Trang không tồn tại.</div>
    <?php
    $content = ob_get_clean();
    require $rootDir . '/views/admin/layouts/main.php';
    exit;
}

$controllerClass = $controllers[$page];
(new $controllerClass())->index();