<?php
/** @var string $error */
$error = $error ?? '';
$old = $_POST ?? [];
?>
<div class="qldm-page-head mb-4">
    <div>
        <h1 class="qldm-title fw-bold mb-1">Thêm thương hiệu</h1>
        <p class="qldm-subtitle text-muted mb-0">Tạo thương hiệu mới cho hệ thống</p>
    </div>
    <a href="index.php?page=brand" class="btn btn-outline-secondary px-3 py-2">Quay lại</a>
</div>

<?php if ($error !== ''): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="qldm-card p-4">
    <form method="POST" action="index.php?page=brand&action=create">
        <div class="mb-3">
            <label class="form-label fw-semibold">Tên thương hiệu</label>
            <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars((string) ($old['name'] ?? '')) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Slug</label>
            <input type="text" name="slug" class="form-control" placeholder="vd: asus" value="<?= htmlspecialchars((string) ($old['slug'] ?? '')) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Mô tả</label>
            <textarea name="description" rows="3" class="form-control"><?= htmlspecialchars((string) ($old['description'] ?? '')) ?></textarea>
        </div>
        <div class="mb-4">
            <label class="form-label fw-semibold">Trạng thái</label>
            <select name="status" class="form-select">
                <option value="1" <?= ((string) ($old['status'] ?? '1') === '1') ? 'selected' : '' ?>>Hoạt động</option>
                <option value="0" <?= ((string) ($old['status'] ?? '1') === '0') ? 'selected' : '' ?>>Ngừng hoạt động</option>
            </select>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary px-4">Lưu thương hiệu</button>
            <a href="index.php?page=brand" class="btn btn-light border px-4">Hủy</a>
        </div>
    </form>
</div>