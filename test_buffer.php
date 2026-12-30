<?php
declare(strict_types=1);
$mode = $_GET['mode'] ?? '3';
if (!is_string($mode) || !in_array($mode, ['1', '2', '3'], true)) {
    http_response_code(400);
    exit('Chọn mode 1, 2 hoặc 3.');
}
if ($mode === '1') {
    echo '<h2>Trang tổng quan</h2><p>Nội dung trang</p>';
} elseif ($mode === '2') {
    ob_start();
    echo '<h2>Trang tổng quan</h2><p>Nội dung trang</p>';
    $content = ob_get_clean();
    echo 'Nội dung đã lưu trong bộ đệm, chưa xuất ra trang.';
} else {
    ob_start();
    echo '<h2>Trang tổng quan</h2><p>Nội dung trang</p>';
    $content = ob_get_clean();
    echo '<h1>MyShop Admin</h1>';
    echo $content;
    echo '<footer>Copyright MyShop</footer>';
}