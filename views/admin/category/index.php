<?php
$resourcePage = 'category';
$resourceLabel = 'Quản lý danh mục';
$items = $categories ?? [];
$columns = [
    'id' => 'ID',
    'name' => 'Tên danh mục',
    'slug' => 'Slug',
    'status' => 'Trạng thái',
];
require __DIR__ . '/../partials/list-view.php';
