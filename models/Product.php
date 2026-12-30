<?php
declare(strict_types=1);

class Product
{
    public ?int $id = null;
    public int $categoryId;
    public ?int $brandId = null;
    public ?string $sku = null;
    public string $name;
    public ?string $slug = null;
    public string $price = '0.00';
    public ?string $salePrice = null;
    public int $quantity = 0;
    public ?string $image = null;
    public ?string $description = null;
    public int $isFeatured = 0;
    public int $status = 1;
    public ?string $createdAt = null;
    public ?string $updatedAt = null;

    public function __construct(string $name, int $categoryId)
    {
        $this->name = $name;
        $this->categoryId = $categoryId;
    }
}
