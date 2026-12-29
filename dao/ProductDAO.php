<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/DatabasePDO.php';
require_once __DIR__ . '/../models/Product.php';

class ProductDAO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    public function getAll(): array
    {
        $sql = 'SELECT * FROM products ORDER BY id DESC';
        $stmt = $this->conn->query($sql);
        $products = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $name = (string) ($row['name'] ?? '');
            $price = (float) ($row['price'] ?? 0);

            $product = new Product($name, $price);
            $product->id = (int) ($row['id'] ?? 0);
            $product->categoryId = (int) ($row['category_id'] ?? 0);
            $product->brandId = isset($row['brand_id']) ? (int) $row['brand_id'] : null;
            $product->sku = $row['sku'] ?? null;
            $product->slug = $row['slug'] ?? null;
            $product->salePrice = isset($row['sale_price']) ? (float) $row['sale_price'] : null;
            $product->quantity = (int) ($row['quantity'] ?? 0);
            $product->image = $row['image'] ?? null;
            $product->description = $row['description'] ?? null;
            $product->isFeatured = (int) ($row['is_featured'] ?? 0);
            $product->status = (int) ($row['status'] ?? 1);
            $product->createdAt = $row['created_at'] ?? null;
            $product->updatedAt = $row['updated_at'] ?? null;

            $products[] = $product;
        }

        return $products;
    }
}