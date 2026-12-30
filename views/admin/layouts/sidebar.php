<?php
$currentPage = $page ?? '';
$menuItems = [
    'dashboard' => 'Tổng quan',
    'category' => 'Quản lý danh mục',
    'brand' => 'Quản lý thương hiệu',
    'product' => 'Quản lý sản phẩm',
    'user' => 'Quản lý người dùng',
];
?>
<div class="sidebar-heading">Danh mục quản trị</div>
<nav class="sidebar-menu" aria-label="Chức năng quản trị">
    <?php foreach ($menuItems as $menuPage => $label): ?>
        <a href="index.php?page=<?= $menuPage ?>"
           class="sidebar-link<?= $currentPage === $menuPage ? ' active' : '' ?>"
           <?= $currentPage === $menuPage ? 'aria-current="page"' : '' ?>>
            <?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?>
        </a>
    <?php endforeach; ?>
</nav>
