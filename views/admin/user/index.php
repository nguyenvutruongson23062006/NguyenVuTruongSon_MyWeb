<?php
$resourcePage = 'user';
$resourceLabel = 'Quản lý người dùng';
$items = $users ?? [];
$columns = [
    'id' => 'ID',
    'fullName' => 'Họ tên',
    'username' => 'Tên đăng nhập',
    'email' => 'Email',
    'role' => 'Vai trò',
    'status' => 'Trạng thái',
];
require __DIR__ . '/../partials/list-view.php';
