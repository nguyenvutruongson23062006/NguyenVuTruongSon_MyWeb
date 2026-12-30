<?php
$messages = [
    'created' => ['success', 'Thêm danh mục thành công.'],
    'updated' => ['success', 'Cập nhật danh mục thành công.'],
    'deleted' => ['success', 'Xóa danh mục thành công.'],
    'not_found' => ['warning', 'Không tìm thấy danh mục.'],
    'delete_failed' => ['danger', 'Không thể xóa danh mục. Danh mục có thể đang được sản phẩm sử dụng.'],
];
$messageKey = $_GET['mess'] ?? '';
$message = is_string($messageKey) && isset($messages[$messageKey]) ? $messages[$messageKey] : null;
$categoryActions = $resourcePage === 'category';
?>
<div class="page-heading d-flex justify-content-between align-items-center flex-wrap gap-3">
    <div>
        <div class="eyebrow">Khu vực quản trị</div>
        <h1><?= htmlspecialchars($resourceLabel, ENT_QUOTES, 'UTF-8') ?></h1>
        <?php if ($dataReady && empty($error)): ?>
            <p><?= count($items) ?> <?= htmlspecialchars($resourceLabel === 'Quản lý danh mục' ? 'danh mục' : 'mục', ENT_QUOTES, 'UTF-8') ?> trong hệ thống</p>
        <?php endif; ?>
    </div>
    <?php if ($categoryActions): ?>
        <a class="btn btn-primary d-inline-flex align-items-center gap-1" href="index.php?page=category&action=create">
            <span aria-hidden="true">+</span> Thêm danh mục
        </a>
    <?php endif; ?>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>
<?php if ($categoryActions && $message !== null): ?>
    <div class="alert alert-<?= $message[0] ?>"><?= htmlspecialchars($message[1], ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<div class="resource-panel table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead>
            <tr>
                <?php foreach ($columns as $label): ?>
                    <th scope="col"><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></th>
                <?php endforeach; ?>
                <?php if ($categoryActions): ?><th scope="col" class="text-end">Thao tác</th><?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($items)): ?>
                <tr>
                    <td colspan="<?= count($columns) + (int) $categoryActions ?>" class="empty-row">
                        <?= empty($error) ? 'Chưa có dữ liệu.' : 'Không có dữ liệu để hiển thị.' ?>
                    </td>
                </tr>
            <?php else: ?>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <?php foreach ($columns as $property => $label): ?>
                            <?php $value = $item->$property ?? null; ?>
                            <td>
                                <?php if ($property === 'status'): ?>
                                    <span class="status-badge <?= $value ? 'status-active' : 'status-inactive' ?>">
                                        <?= $value ? 'Hoạt động' : 'Ngừng hoạt động' ?>
                                    </span>
                                <?php elseif (($property === 'price' || $property === 'salePrice') && $value !== null && $value !== ''): ?>
                                    <?= number_format((float) $value, 0, ',', '.') ?> ₫
                                <?php else: ?>
                                    <?= htmlspecialchars((string) ($value ?? '—'), ENT_QUOTES, 'UTF-8') ?>
                                <?php endif; ?>
                            </td>
                        <?php endforeach; ?>
                        <?php if ($categoryActions): ?>
                            <td class="text-end text-nowrap">
                                <a class="btn btn-sm btn-outline-primary"
                                   href="index.php?page=category&action=edit&id=<?= (int) $item->id ?>">Sửa</a>
                                <form class="d-inline" method="post" action="index.php?page=category&action=delete"
                                      onsubmit="return confirm('Bạn có muốn xóa danh mục này?')">
                                    <input type="hidden" name="id" value="<?= (int) $item->id ?>">
                                    <button class="btn btn-sm btn-outline-danger" type="submit">Xóa</button>
                                </form>
                            </td>
                        <?php endif; ?>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
