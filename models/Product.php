<?php

class Product
{
    public ?int $id = null;
    public ?int $categoryId = null;
    public ?int $brandId = null;
    public string $name;
    public ?string $slug = null;
    public float $price = 0.0;
    public ?float $salePrice = null;
    public int $quantity = 0;
    public ?string $description = null;
    public ?string $thumbnail = null;
    public int $status = 1;
    public ?string $createdAt = null;
    public ?string $updatedAt = null;

    public function __construct(string $name = "", float $price = 0.0)
    {
        $this->name = $name;
        $this->price = $price;
    }
}