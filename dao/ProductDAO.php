<?php
declare(strict_types=1);

require_once __DIR__ . '/BaseDAO.php';
require_once __DIR__ . '/../models/Product.php';

class ProductDAO extends BaseDAO
{
    /** @return Product[] */
    public function getAll(): array
    {
        $rows = $this->run('SELECT * FROM products ORDER BY id DESC')->fetchAll();
        return array_map(fn(array $row): Product => $this->map($row), $rows);
    }

    private function map(array $row): Product
    {
        $product = new Product($row['name'], (int) $row['category_id']);
        $product->id = (int) $row['id'];
        $product->brandId = $row['brand_id'] === null ? null : (int) $row['brand_id'];
        $product->sku = $row['sku'];
        $product->slug = $row['slug'];
        $product->price = (string) $row['price'];
        $product->salePrice = $row['sale_price'] === null ? null : (string) $row['sale_price'];
        $product->quantity = (int) $row['quantity'];
        $product->image = $row['image'];
        $product->description = $row['description'];
        $product->isFeatured = (int) $row['is_featured'];
        $product->status = (int) $row['status'];
        $product->createdAt = $row['created_at'];
        $product->updatedAt = $row['updated_at'];
        return $product;
    }
}
