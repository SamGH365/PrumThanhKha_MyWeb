<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/Product.php";

class ProductDAO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    public function getAll(): array
    {
        $sql = "SELECT p.*, c.name AS category_name, b.name AS brand_name
                FROM products p
                LEFT JOIN categories c ON p.category_id = c.id
                LEFT JOIN brands b ON p.brand_id = b.id
                ORDER BY p.id DESC";
        $stmt = $this->conn->query($sql);
        $products = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $p = new Product((string) ($row["name"] ?? ""), (float) ($row["price"] ?? 0));
            $p->id = (int) ($row["id"] ?? 0);
            $p->categoryId = (int) ($row["category_id"] ?? 0);
            $p->brandId = isset($row["brand_id"]) ? (int) $row["brand_id"] : null;
            $p->categoryName = $row["category_name"] ?? null;
            $p->brandName = $row["brand_name"] ?? null;
            $p->sku = $row["sku"] ?? null;
            $p->slug = $row["slug"] ?? null;
            $p->salePrice = isset($row["sale_price"]) && $row["sale_price"] !== null ? (float) $row["sale_price"] : null;
            $p->quantity = (int) ($row["quantity"] ?? 0);
            $p->image = $row["image"] ?? null;
            $p->description = $row["description"] ?? null;
            $p->isFeatured = (int) ($row["is_featured"] ?? 0);
            $p->status = (int) ($row["status"] ?? 1);
            $products[] = $p;
        }

        return $products;
    }
}