<div class="page-heading">
    <div class="eyebrow">Khu vực quản trị</div>
    <h1>Tổng quan</h1>
    <p>Trang quản trị website bán laptop và phụ kiện.</p>
</div>
<section class="welcome-panel">
    <h2>Chào mừng đến MyShop</h2>
    <p>Chọn chức năng trên thanh bên để quản lý danh mục, thương hiệu, sản phẩm và người dùng.</p>
</section>
<section class="mt-4" aria-label="Lối tắt quản trị">
    <h2 class="section-title">Chức năng quản trị</h2>
    <div class="quick-links">
        <?php foreach ([
            'category' => 'Danh mục',
            'brand' => 'Thương hiệu',
            'product' => 'Sản phẩm',
            'user' => 'Người dùng',
        ] as $linkPage => $linkTitle): ?>
            <a class="quick-link card" href="index.php?page=<?= $linkPage ?>">
                <span><?= htmlspecialchars($linkTitle, ENT_QUOTES, 'UTF-8') ?></span>
                <small>Mở mục quản lý →</small>
            </a>
        <?php endforeach; ?>
    </div>
</section>
