<div class="page-heading">
    <div class="eyebrow">Khu vực quản trị</div>
    <h1><?= htmlspecialchars(($formMode === 'create' ? 'Thêm ' : 'Cập nhật ') . $resourceLabel, ENT_QUOTES, 'UTF-8') ?></h1>
</div>
<div class="resource-panel form-panel">
    <?php if (!$canSubmit): ?>
        <div class="alert alert-info">Bản xem trước biểu mẫu. Chức năng lưu sẽ được nối với Controller ở bước sau.</div>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>
    <form method="post" action="index.php?page=<?= $resourcePage ?>&action=<?= $formMode === 'create' ? 'store' : 'update' ?>">
        <?php if ($formMode === 'edit' && $record !== null): ?>
            <input type="hidden" name="id" value="<?= (int) $record->id ?>">
        <?php endif; ?>
        <?php foreach ($fields as $field): ?>
            <?php
            $name = $field['name'];
            $property = $field['property'] ?? $name;
            $value = $old[$name] ?? ($record->$property ?? ($field['default'] ?? ''));
            ?>
            <div class="mb-3">
                <label class="form-label" for="field-<?= $name ?>"><?= htmlspecialchars($field['label'], ENT_QUOTES, 'UTF-8') ?></label>
                <?php if ($field['type'] === 'textarea'): ?>
                    <textarea class="form-control" id="field-<?= $name ?>" name="<?= $name ?>" rows="4"><?= htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8') ?></textarea>
                <?php elseif ($field['type'] === 'select'): ?>
                    <select class="form-select" id="field-<?= $name ?>" name="<?= $name ?>">
                        <?php foreach ($field['options'] as $optionValue => $optionLabel): ?>
                            <option value="<?= htmlspecialchars((string) $optionValue, ENT_QUOTES, 'UTF-8') ?>" <?= (string) $value === (string) $optionValue ? 'selected' : '' ?>><?= htmlspecialchars($optionLabel, ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                <?php else: ?>
                    <input class="form-control" id="field-<?= $name ?>" name="<?= $name ?>"
                           type="<?= $field['type'] ?>" value="<?= htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8') ?>"
                           <?= !empty($field['required']) ? 'required' : '' ?>
                           <?= $field['type'] === 'number' ? 'step="any"' : '' ?>>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
        <button class="btn btn-primary" type="submit" <?= $canSubmit ? '' : 'disabled' ?>>Lưu dữ liệu</button>
        <a class="btn btn-outline-secondary" href="index.php?page=<?= $resourcePage ?>">Quay lại</a>
    </form>
</div>
