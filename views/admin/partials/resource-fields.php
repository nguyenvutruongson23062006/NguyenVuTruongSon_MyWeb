<?php
$statusField = [
    'name' => 'status', 'label' => 'Trạng thái', 'type' => 'select',
    'default' => 1, 'options' => [1 => 'Hoạt động', 0 => 'Ngừng hoạt động'],
];
$namedFields = [
    ['name' => 'name', 'label' => 'Tên', 'type' => 'text', 'required' => true],
    ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
    ['name' => 'description', 'label' => 'Mô tả', 'type' => 'textarea'],
    ['name' => 'image', 'label' => 'Đường dẫn hình ảnh', 'type' => 'text'],
    $statusField,
];

if ($resourcePage === 'category' || $resourcePage === 'brand') {
    $fields = $namedFields;
} elseif ($resourcePage === 'product') {
    $fields = [
        ['name' => 'name', 'label' => 'Tên sản phẩm', 'type' => 'text', 'required' => true],
        ['name' => 'slug', 'label' => 'Slug', 'type' => 'text'],
        ['name' => 'sku', 'label' => 'Mã SKU', 'type' => 'text'],
        ['name' => 'categoryId', 'label' => 'Danh mục', 'type' => 'select',
            'options' => ['' => 'Chọn danh mục'] + ($categoryOptions ?? [])],
        ['name' => 'brandId', 'label' => 'Thương hiệu', 'type' => 'select',
            'options' => ['' => 'Chọn thương hiệu'] + ($brandOptions ?? [])],
        ['name' => 'price', 'label' => 'Giá bán', 'type' => 'number', 'default' => 0],
        ['name' => 'salePrice', 'label' => 'Giá khuyến mãi', 'type' => 'number'],
        ['name' => 'quantity', 'label' => 'Số lượng', 'type' => 'number', 'default' => 0],
        ['name' => 'image', 'label' => 'Đường dẫn hình ảnh', 'type' => 'text'],
        ['name' => 'description', 'label' => 'Mô tả', 'type' => 'textarea'],
        ['name' => 'isFeatured', 'label' => 'Sản phẩm nổi bật', 'type' => 'select',
            'default' => 0, 'options' => [0 => 'Không', 1 => 'Có']],
        $statusField,
    ];
} elseif ($resourcePage === 'user') {
    $fields = [
        ['name' => 'fullName', 'label' => 'Họ tên', 'type' => 'text', 'required' => true],
        ['name' => 'username', 'label' => 'Tên đăng nhập', 'type' => 'text', 'required' => true],
        ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'required' => true],
        ['name' => 'phone', 'label' => 'Số điện thoại', 'type' => 'text'],
        ['name' => 'address', 'label' => 'Địa chỉ', 'type' => 'text'],
        ['name' => 'avatar', 'label' => 'Đường dẫn ảnh đại diện', 'type' => 'text'],
        ['name' => 'role', 'label' => 'Vai trò', 'type' => 'select', 'default' => 'customer',
            'options' => ['admin' => 'Quản trị viên', 'staff' => 'Nhân viên', 'customer' => 'Khách hàng']],
        $statusField,
    ];
}
