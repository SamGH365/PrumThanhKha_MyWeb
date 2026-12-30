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

    public function create(): void
    {
        $title = "Thêm danh mục";
        $error = "";

        ob_start();
        require __DIR__ . "/../../views/admin/category/create.php";
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }

    public function store(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            echo "Phương thức không được hỗ trợ.";
            return;
        }

        $title = "Thêm danh mục";
        $error = "";

        $name = trim($_POST["name"] ?? "");
        $slug = trim($_POST["slug"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $status = (int) ($_POST["status"] ?? 1);

        if ($name === "") {
            $error = "Tên danh mục không được để trống.";
        } elseif (mb_strlen($name) > 100 || mb_strlen($slug) > 150) {
            $error = "Tên danh mục hoặc Slug vượt quá độ dài cho phép.";
        } elseif (!in_array($status, [0, 1], true)) {
            $error = "Trạng thái không hợp lệ.";
        } else {
            try {
                $category = new Category($name);
                $category->slug = $slug !== "" ? $slug : null;
                $category->description = $description;
                $category->status = $status;

                $categoryDAO = new CategoryDAO();
                if ($categoryDAO->insert($category)) {
                    header("Location: index.php?page=category");
                    exit;
                }
                $error = "Thêm danh mục không thành công.";
            } catch (PDOException $e) {
                $error = "Không thể thêm danh mục.";
            }
        }

        ob_start();
        require __DIR__ . "/../../views/admin/category/create.php";
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }

    public function edit(): void
    {
        $id = (int) ($_GET["id"] ?? 0);
        if ($id <= 0) {
            header("Location: index.php?page=category");
            exit;
        }

        try {
            $categoryDAO = new CategoryDAO();
            $category = $categoryDAO->getById($id);
            if (!$category) {
                header("Location: index.php?page=category");
                exit;
            }
        } catch (PDOException $e) {
            header("Location: index.php?page=category");
            exit;
        }

        $title = "Cập nhật danh mục";
        $error = "";

        ob_start();
        require __DIR__ . "/../../views/admin/category/edit.php";
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }

    public function update(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            echo "Phương thức không được hỗ trợ.";
            return;
        }

        $id = (int) ($_POST["id"] ?? 0);
        $name = trim($_POST["name"] ?? "");
        $slug = trim($_POST["slug"] ?? "");
        $description = trim($_POST["description"] ?? "");
        $status = (int) ($_POST["status"] ?? 1);

        $title = "Cập nhật danh mục";
        $error = "";

        $category = new Category($name);
        $category->id = $id;
        $category->slug = $slug !== "" ? $slug : null;
        $category->description = $description;
        $category->status = $status;

        if ($id <= 0 || $name === "") {
            $error = "Dữ liệu không hợp lệ. Tên danh mục không được để trống.";
        } elseif (mb_strlen($name) > 100 || mb_strlen($slug) > 150) {
            $error = "Tên danh mục hoặc Slug vượt quá độ dài cho phép.";
        } elseif (!in_array($status, [0, 1], true)) {
            $error = "Trạng thái không hợp lệ.";
        } else {
            try {
                $categoryDAO = new CategoryDAO();
                if ($categoryDAO->update($category)) {
                    header("Location: index.php?page=category");
                    exit;
                }
                $error = "Cập nhật danh mục không thành công.";
            } catch (PDOException $e) {
                $error = "Không thể cập nhật danh mục.";
            }
        }

        ob_start();
        require __DIR__ . "/../../views/admin/category/edit.php";
        $content = ob_get_clean();
        require __DIR__ . "/../../views/admin/layouts/main.php";
    }

    public function delete(): void
    {
        if ($_SERVER["REQUEST_METHOD"] !== "POST") {
            http_response_code(405);
            return;
        }

        $id = (int) ($_POST["id"] ?? 0);

        try {
            $categoryDAO = new CategoryDAO();
            if ($categoryDAO->delete($id)) {
                header("Location: index.php?page=category&mess=deleted");
            } else {
                header("Location: index.php?page=category&mess=delete_failed");
            }
        } catch (PDOException $e) {
            header("Location: index.php?page=category&mess=delete_failed");
        }
        exit;
    }
}