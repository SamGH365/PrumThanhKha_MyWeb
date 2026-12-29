<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/DatabasePDO.php';
require_once __DIR__ . '/../models/Brand.php';

class BrandDAO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    public function getAll(): array
    {
        $sql = 'SELECT * FROM brands ORDER BY id DESC';
        $stmt = $this->conn->query($sql);
        $brands = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $name = (string) ($row['NAME'] ?? $row['name'] ?? '');

            $brand = new Brand($name);
            $brand->id = (int) ($row['id'] ?? 0);
            $brand->slug = $row['slug'] ?? null;
            $brand->description = $row['description'] ?? null;
            $brand->logo = $row['image'] ?? $row['logo'] ?? null;
            $brand->status = (int) ($row['STATUS'] ?? $row['status'] ?? 1);
            $brand->createdAt = $row['created_at'] ?? null;
            $brand->updatedAt = $row['updated_at'] ?? null;

            $brands[] = $brand;
        }

        return $brands;
    }
}