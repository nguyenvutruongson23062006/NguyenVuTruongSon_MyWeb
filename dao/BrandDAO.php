<?php
declare(strict_types=1);

require_once __DIR__ . '/BaseDAO.php';
require_once __DIR__ . '/../models/Brand.php';

class BrandDAO extends BaseDAO
{
    /** @return Brand[] */
    public function getAll(): array
    {
        $rows = $this->run('SELECT * FROM brands ORDER BY id DESC')->fetchAll();
        return array_map(fn(array $row): Brand => $this->map($row), $rows);
    }

    public function getById(int $id): ?Brand
    {
        $row = $this->findRow('SELECT * FROM brands WHERE id = :id', ['id' => $id]);
        return $row === null ? null : $this->map($row);
    }

    public function insert(Brand $brand): bool
    {
        $this->run(
            'INSERT INTO brands (name, slug, description, image, status)
             VALUES (:name, :slug, :description, :image, :status)',
            $this->parameters($brand)
        );
        $brand->id = (int) $this->connection->lastInsertId();
        return true;
    }

    public function update(Brand $brand): bool
    {
        if ($brand->id === null) {
            return false;
        }
        $parameters = $this->parameters($brand);
        $parameters['id'] = $brand->id;
        $this->run(
            'UPDATE brands SET name = :name, slug = :slug,
             description = :description, image = :image, status = :status WHERE id = :id',
            $parameters
        );
        return true;
    }

    public function delete(int $id): bool
    {
        return $this->run('DELETE FROM brands WHERE id = :id', ['id' => $id])->rowCount() > 0;
    }

    private function parameters(Brand $brand): array
    {
        return [
            'name' => $brand->name,
            'slug' => $brand->slug,
            'description' => $brand->description,
            'image' => $brand->image,
            'status' => $brand->status,
        ];
    }

    private function map(array $row): Brand
    {
        $brand = new Brand($row['name']);
        $brand->id = (int) $row['id'];
        $brand->slug = $row['slug'];
        $brand->description = $row['description'];
        $brand->image = $row['image'];
        $brand->status = (int) $row['status'];
        $brand->createdAt = $row['created_at'];
        $brand->updatedAt = $row['updated_at'];
        return $brand;
    }
}
