<?php

declare(strict_types=1);

class Product
{
    public int $id = 0;
    public int $categoryId = 0;
    public ?int $brandId = null;
    public string $categoryName = '';
    public string $brandName = '';
    public ?string $sku = null;
    public ?string $slug = null;
    public string $name;
    public float $price;
    public ?float $salePrice = null;
    public int $quantity = 0;
    public ?string $image = null;
    public ?string $description = null;
    public int $isFeatured = 0;
    public int $status = 1;
    public ?string $createdAt = null;
    public ?string $updatedAt = null;
    public function __construct(string $name, float $price)
    {
        $this->name = $name;
        $this->price = $price;
    }
}
