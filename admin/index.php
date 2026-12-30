<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';

// Điều hướng bản xem trước View. Controller sẽ được bổ sung ở phần F.
$page = $_GET['page'] ?? 'dashboard';
$action = $_GET['action'] ?? 'index';
if (!is_string($page) || !is_string($action)) {
    $page = '';
    $action = '';
}

$viewsPath = PROJECT_ROOT . '/views/admin';
$view = $viewsPath . '/not_found.php';
$title = 'Trang không tồn tại';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    $title = 'Phương thức không được hỗ trợ';
} else {
    switch ($page) {
        case 'dashboard':
            if ($action === 'index') {
                $title = 'Tổng quan';
                $view = $viewsPath . '/dashboard.php';
            } else {
                http_response_code(404);
            }
            break;

        case 'category':
        case 'brand':
        case 'product':
        case 'user':
            $titles = [
                'category' => 'Quản lý danh mục',
                'brand' => 'Quản lý thương hiệu',
                'product' => 'Quản lý sản phẩm',
                'user' => 'Quản lý người dùng',
            ];

            switch ($action) {
                case 'index':
                    $view = $viewsPath . '/' . $page . '/index.php';
                    break;
                case 'create':
                    $view = $viewsPath . '/' . $page . '/create.php';
                    break;
                case 'edit':
                    $view = $viewsPath . '/' . $page . '/edit.php';
                    break;
                default:
                    http_response_code(404);
                    break;
            }

            if (http_response_code() !== 404) {
                $title = $titles[$page];
            }
            break;

        default:
            http_response_code(404);
            break;
    }
}

ob_start();
require $view;
$content = ob_get_clean();
require $viewsPath . '/layouts/main.php';
