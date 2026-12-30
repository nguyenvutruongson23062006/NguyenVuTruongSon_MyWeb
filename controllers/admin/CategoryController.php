<?php
declare(strict_types=1);

require_once __DIR__ . '/BaseAdminController.php';
require_once PROJECT_ROOT . '/dao/CategoryDAO.php';

class CategoryController extends BaseAdminController
{
    public function index(): void
    {
        $categories = [];
        $error = '';
        try {
            $categories = (new CategoryDAO())->getAll();
        } catch (PDOException $exception) {
            $error = 'Không thể tải danh sách danh mục.';
        }
        $this->render('category/index', [
            'title' => 'Quản lý danh mục', 'page' => 'category',
            'categories' => $categories, 'dataReady' => true, 'error' => $error,
        ]);
    }
}
