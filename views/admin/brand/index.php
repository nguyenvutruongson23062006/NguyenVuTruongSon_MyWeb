<?php
$resourcePage = 'brand';
$resourceLabel = 'Quản lý thương hiệu';
$items = $brands ?? [];
$columns = [
    'id' => 'ID',
    'name' => 'Tên thương hiệu',
    'slug' => 'Slug',
    'status' => 'Trạng thái',
];
require __DIR__ . '/../partials/list-view.php';
