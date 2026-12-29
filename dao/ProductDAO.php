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
        $sql = "SELECT * FROM products ORDER BY id DESC";
        $stmt = $this->conn->query($sql);
        $products = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $product = new Product($row["name"], (float)$row["price"]);
            $product->id = (int)$row["id"];
            $product->categoryId = isset($row["category_id"]) ? (int)$row["category_id"] : null;
            $product->brandId = isset($row["brand_id"]) ? (int)$row["brand_id"] : null;
            $product->slug = $row["slug"] ?? null;
            $product->salePrice = isset($row["sale_price"]) && $row["sale_price"] !== null
                ? (float)$row["sale_price"]
                : null;
            $product->quantity = (int)($row["quantity"] ?? 0);
            $product->description = $row["description"] ?? null;
            $product->thumbnail = $row["thumbnail"] ?? ($row["image"] ?? null);
            $product->status = (int)($row["status"] ?? 1);
            $product->createdAt = $row["created_at"] ?? null;
            $product->updatedAt = $row["updated_at"] ?? null;
            $products[] = $product;
        }

        return $products;
    }
}