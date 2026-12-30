<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'MyShop Admin', ENT_QUOTES, 'UTF-8') ?> | MyShop</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/assets/css/admin.css">
</head>
<body class="admin-body">
    <?php require __DIR__ . '/header.php'; ?>
    <div class="admin-shell">
        <aside class="admin-sidebar" aria-label="Menu quản trị">
            <?php require __DIR__ . '/sidebar.php'; ?>
        </aside>
        <main class="admin-content" id="main-content">
            <?= $content ?? '' ?>
        </main>
    </div>
    <?php require __DIR__ . '/footer.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
