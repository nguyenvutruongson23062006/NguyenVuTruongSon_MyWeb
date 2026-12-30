<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/app.php';

$page = $_GET['page'] ?? 'dashboard';
$action = $_GET['action'] ?? 'index';
if (!is_string($page) || !is_string($action)) {
    http_response_code(404);
    exit('Trang không tồn tại.');
}

switch ($page) {
    case 'dashboard':
        require_once PROJECT_ROOT . '/controllers/admin/DashboardController.php';
        $controller = new DashboardController();
        break;
    case 'category':
        require_once PROJECT_ROOT . '/controllers/admin/CategoryController.php';
        $controller = new CategoryController();
        break;
    case 'brand':
        require_once PROJECT_ROOT . '/controllers/admin/BrandController.php';
        $controller = new BrandController();
        break;
    case 'product':
        require_once PROJECT_ROOT . '/controllers/admin/ProductController.php';
        $controller = new ProductController();
        break;
    case 'user':
        require_once PROJECT_ROOT . '/controllers/admin/UserController.php';
        $controller = new UserController();
        break;
    default:
        http_response_code(404);
        exit('Trang không tồn tại.');
}

if ($page === 'category') {
    switch ($action) {
        case 'index':
        case 'create':
        case 'store':
        case 'edit':
        case 'update':
        case 'delete':
            $controller->$action();
            break;
        default:
            http_response_code(404);
            exit('Chức năng không tồn tại.');
    }
} elseif ($action === 'index') {
    $controller->index();
} else {
    http_response_code(404);
    exit('Chức năng không tồn tại.');
}
