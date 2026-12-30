<div class="page-heading d-flex justify-content-between align-items-center flex-wrap gap-3">
    <div>
        <div class="eyebrow">Khu vực quản trị</div>
        <h1><?= htmlspecialchars($resourceLabel, ENT_QUOTES, 'UTF-8') ?></h1>
    </div>
    <a class="btn btn-primary" href="index.php?page=<?= $resourcePage ?>&action=create">Thêm mới</a>
</div>
<div class="resource-panel table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead><tr>
            <?php foreach ($columns as $label): ?>
                <th scope="col"><?= htmlspecialchars($label, ENT_QUOTES, 'UTF-8') ?></th>
            <?php endforeach; ?>
            <th scope="col">Thao tác</th>
        </tr></thead>
        <tbody>
            <?php if (empty($items)): ?>
                <tr><td colspan="<?= count($columns) + 1 ?>" class="empty-row">
                    <?= $dataReady ? 'Chưa có dữ liệu.' : 'Bản xem trước giao diện. Danh sách sẽ được tải qua Controller.' ?>
                </td></tr>
            <?php else: ?>
                <?php foreach ($items as $item): ?>
                    <tr>
                        <?php foreach ($columns as $property => $label): ?>
                            <?php $value = $item->$property ?? null; ?>
                            <td><?= $property === 'status'
                                ? ($value ? 'Hoạt động' : 'Ngừng hoạt động')
                                : htmlspecialchars((string) ($value ?? '—'), ENT_QUOTES, 'UTF-8') ?></td>
                        <?php endforeach; ?>
                        <td><a class="btn btn-sm btn-outline-secondary"
                               href="index.php?page=<?= $resourcePage ?>&action=edit&id=<?= (int) $item->id ?>">Sửa</a></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>
