<?php
declare(strict_types=1);

require_once __DIR__ . '/BaseAdminController.php';
require_once PROJECT_ROOT . '/dao/BrandDAO.php';

class BrandController extends BaseAdminController
{
    public function index(): void
    {
        $brands = [];
        $error = '';
        try {
            $brands = (new BrandDAO())->getAll();
        } catch (PDOException $exception) {
            $error = 'Không thể tải danh sách thương hiệu.';
        }
        $this->render('brand/index', [
            'title' => 'Quản lý thương hiệu',
            'page' => 'brand',
            'brands' => $brands,
            'dataReady' => true,
            'error' => $error,
        ]);
    }
}