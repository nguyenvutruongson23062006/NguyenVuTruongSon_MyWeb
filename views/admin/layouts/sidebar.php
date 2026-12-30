<?php
$currentPage = $page ?? '';
$menuItems = [
    'dashboard' => [
        'label' => 'Tổng quan',
        'icon' => '<rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/>',
    ],
    'category' => [
        'label' => 'Quản lý danh mục',
        'icon' => '<path d="M4 6h16M4 12h16M4 18h10"/>',
    ],
    'brand' => [
        'label' => 'Quản lý thương hiệu',
        'icon' => '<path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><circle cx="7" cy="7" r="1.5"/>',
    ],
    'product' => [
        'label' => 'Quản lý sản phẩm',
        'icon' => '<rect x="2" y="4" width="20" height="13" rx="2"/><path d="M2 20h20"/>',
    ],
    'user' => [
        'label' => 'Quản lý người dùng',
        'icon' => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>',
    ],
];
?>
<div class="sidebar-heading">Quản lý cửa hàng</div>
<nav class="sidebar-menu" aria-label="Chức năng quản trị">
    <?php foreach ($menuItems as $menuPage => $item): ?>
        <a href="index.php?page=<?= $menuPage ?>"
           class="sidebar-link<?= $currentPage === $menuPage ? ' active' : '' ?>"
           <?= $currentPage === $menuPage ? 'aria-current="page"' : '' ?>>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <?= $item['icon'] ?>
            </svg>
            <span><?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?></span>
        </a>
    <?php endforeach; ?>
</nav>
