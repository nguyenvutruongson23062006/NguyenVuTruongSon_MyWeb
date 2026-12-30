<?php
declare(strict_types=1);

require_once __DIR__ . '/BaseAdminController.php';
require_once PROJECT_ROOT . '/dao/ProductDAO.php';

class ProductController extends BaseAdminController
{
    public function index(): void
    {
        $products = [];
        $error = '';
        try {
            $products = (new ProductDAO())->getAll();
        } catch (PDOException $exception) {
            $error = 'Không thể tải danh sách sản phẩm.';
        }
        $this->render('product/index', [
            'title' => 'Quản lý sản phẩm',
            'page' => 'product',
            'products' => $products,
            'dataReady' => true,
            'error' => $error,
        ]);
    }
}