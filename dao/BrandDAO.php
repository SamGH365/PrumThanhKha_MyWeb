<?php
require_once __DIR__ . "/../config/DatabasePDO.php";
require_once __DIR__ . "/../models/Brand.php";

class BrandDAO
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = DatabasePDO::getConnection();
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM brands ORDER BY id DESC";
        $stmt = $this->conn->query($sql);
        $brands = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $brand = new Brand($row["name"]);
            $brand->id = (int)$row["id"];
            $brand->slug = $row["slug"];
            $brand->description = $row["description"];
            $brand->logo = $row["logo"] ?? ($row["image"] ?? null);
            $brand->status = (int)$row["status"];
            $brand->createdAt = $row["created_at"];
            $brand->updatedAt = $row["updated_at"];
            $brands[] = $brand;
        }

        return $brands;
    }
}