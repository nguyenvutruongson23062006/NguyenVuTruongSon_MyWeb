<?php
declare(strict_types=1);

define('PROJECT_ROOT', dirname(__DIR__));

// Xác định URL gốc khi chạy từ trang chủ hoặc khu vực admin.
$scriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
$basePath = str_replace('\\', '/', dirname($scriptPath));
if (basename($basePath) === 'admin') {
    $basePath = str_replace('\\', '/', dirname($basePath));
}
$basePath = $basePath === '/' || $basePath === '.' ? '' : rtrim($basePath, '/');
define('BASE_URL', $basePath);
