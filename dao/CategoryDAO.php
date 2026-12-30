<?php
declare(strict_types=1);

require_once __DIR__ . '/BaseDAO.php';
require_once __DIR__ . '/../models/Category.php';

class CategoryDAO extends BaseDAO
{
    /** @return Category[] */
    public function getAll(): array
    {
        $rows = $this->run('SELECT * FROM categories ORDER BY id DESC')->fetchAll();
        return array_map(fn(array $row): Category => $this->map($row), $rows);
    }

    public function getById(int $id): ?Category
    {
        $row = $this->findRow('SELECT * FROM categories WHERE id = :id', ['id' => $id]);
        return $row === null ? null : $this->map($row);
    }

    public function insert(Category $category): bool
    {
        $this->run(
            'INSERT INTO categories (name, slug, description, image, status)
             VALUES (:name, :slug, :description, :image, :status)',
            $this->parameters($category)
        );
        $category->id = (int) $this->connection->lastInsertId();
        return true;
    }

    public function update(Category $category): bool
    {
        if ($category->id === null) {
            return false;
        }
        $parameters = $this->parameters($category);
        $parameters['id'] = $category->id;
        $this->run(
            'UPDATE categories SET name = :name, slug = :slug,
             description = :description, image = :image, status = :status WHERE id = :id',
            $parameters
        );
        return true;
    }

    public function delete(int $id): bool
    {
        return $this->run('DELETE FROM categories WHERE id = :id', ['id' => $id])->rowCount() > 0;
    }

    private function parameters(Category $category): array
    {
        return [
            'name' => $category->name,
            'slug' => $category->slug,
            'description' => $category->description,
            'image' => $category->image,
            'status' => $category->status,
        ];
    }

    private function map(array $row): Category
    {
        $category = new Category($row['name']);
        $category->id = (int) $row['id'];
        $category->slug = $row['slug'];
        $category->description = $row['description'];
        $category->image = $row['image'];
        $category->status = (int) $row['status'];
        $category->createdAt = $row['created_at'];
        $category->updatedAt = $row['updated_at'];
        return $category;
    }
}
