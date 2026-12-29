<?php

require_once __DIR__ . "/../../dao/CategoryDAO.php";

class CategoryController
{
    public function index(): void
    {
        $title = "Quản lý danh mục";
        $categories = [];
        $error = "";

        try {
            $categoryDAO = new CategoryDAO();
            $categories = $categoryDAO->getAll();
        } catch (PDOException $e) {
            $error = "Không thể tải dữ liệu danh mục.";
        }

        ob_start();
        require __DIR__ . "/../../views/admin/category/index.php";
        $content = ob_get_clean();

        require __DIR__ . "/../../views/admin/layouts/main.php";
    }
}