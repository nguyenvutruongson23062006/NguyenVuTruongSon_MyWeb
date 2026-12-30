<?php
$resourcePage = 'product';
$resourceLabel = 'Quản lý sản phẩm';
$items = $products ?? [];
$columns = [
    'id' => 'ID',
    'name' => 'Tên sản phẩm',
    'sku' => 'SKU',
    'price' => 'Giá bán',
    'quantity' => 'Số lượng',
    'status' => 'Trạng thái',
];
require __DIR__ . '/../partials/list-view.php';
