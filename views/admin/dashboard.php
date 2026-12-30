<div class="page-heading">
    <div class="eyebrow">Khu vực quản trị</div>
    <h1>Tổng quan</h1>
    <p>Theo dõi và điều hướng nhanh các khu vực quản lý của cửa hàng.</p>
</div>

<section class="welcome-banner">
    <h2>Chào mừng trở lại, Quản trị viên</h2>
    <p>Quản lý danh mục, thương hiệu, sản phẩm laptop &amp; phụ kiện và tài khoản người dùng trên một giao diện thống nhất.</p>
</section>

<section aria-label="Lối tắt quản trị">
    <h2 class="section-title">Chức năng quản trị</h2>
    <div class="quick-links">
        <?php foreach ([
            'category' => [
                'title' => 'Danh mục',
                'desc' => 'Phân nhóm laptop và phụ kiện',
                'icon' => '<path d="M4 6h16M4 12h16M4 18h10"/>',
            ],
            'brand' => [
                'title' => 'Thương hiệu',
                'desc' => 'Quản lý hãng sản xuất đối tác',
                'icon' => '<path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><circle cx="7" cy="7" r="1.5"/>',
            ],
            'product' => [
                'title' => 'Sản phẩm',
                'desc' => 'Danh sách mặt hàng, giá bán & tồn kho',
                'icon' => '<rect x="2" y="4" width="20" height="13" rx="2"/><path d="M2 20h20"/>',
            ],
            'user' => [
                'title' => 'Người dùng',
                'desc' => 'Tài khoản quản trị, nhân viên, khách hàng',
                'icon' => '<path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>',
            ],
        ] as $linkPage => $card): ?>
            <a class="quick-link" href="index.php?page=<?= $linkPage ?>">
                <span class="quick-link-icon" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <?= $card['icon'] ?>
                    </svg>
                </span>
                <div>
                    <span class="quick-link-title"><?= htmlspecialchars($card['title'], ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="quick-link-desc"><?= htmlspecialchars($card['desc'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>
