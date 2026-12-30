<?php
class DashboardController
{
    public function index(): void
    {
        $title = "Tổng quan";
        $error = "";

        ob_start();
        require __DIR__ . "/../../views/admin/dashboard/index.php";
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }
}