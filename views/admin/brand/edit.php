<?php
/** @var object|array|null $brand */
/** @var string $error */
$brandObj = is_object($brand ?? null) ? $brand : (object) ($brand ?? []);
$error = $error ?? '';
$mess = $_GET['mess'] ?? '';

$id = (int) ($_POST['id'] ?? ($brandObj->id ?? ($_GET['id'] ?? 0)));
$name = (string) ($_POST['name'] ?? ($brandObj->name ?? ''));
$slug = (string) ($_POST['slug'] ?? ($brandObj->slug ?? ''));
$description = (string) ($_POST['description'] ?? ($brandObj->description ?? ''));
$status = (int) ($_POST['status'] ?? ($brandObj->status ?? 1));
?>

<div class="qldm-page-head mb-4">
    <div>
        <h1 class="qldm-title fw-bold mb-1">Sửa thương hiệu</h1>
        <p class="qldm-subtitle text-muted mb-0">Cập nhật thông tin thương hiệu #<?= $id ?></p>
    </div>
    <a href="index.php?page=brand" class="btn btn-outline-secondary px-3 py-2">Quay lại</a>
</div>

<?php if ($error !== ''): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
<?php elseif ($mess === 'not_found'): ?>
    <div class="alert alert-warning">Không tìm thấy thương hiệu cần sửa.</div>
<?php endif; ?>

<div class="qldm-card p-4">
    <form method="POST" action="index.php?page=brand&action=edit&id=<?= $id ?>">
        <input type="hidden" name="id" value="<?= $id ?>">

        <div class="mb-3">
            <label for="brand-name" class="form-label fw-semibold">Tên thương hiệu</label>
            <input
                type="text"
                id="brand-name"
                name="name"
                class="form-control"
                required
                value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>"
            >
        </div>

        <div class="mb-3">
            <label for="brand-slug" class="form-label fw-semibold">Slug</label>
            <input
                type="text"
                id="brand-slug"
                name="slug"
                class="form-control"
                placeholder="vd: asus, msi, acer..."
                value="<?= htmlspecialchars($slug, ENT_QUOTES, 'UTF-8') ?>"
            >
        </div>

        <div class="mb-3">
            <label for="brand-description" class="form-label fw-semibold">Mô tả</label>
            <textarea
                id="brand-description"
                name="description"
                rows="3"
                class="form-control"
            ><?= htmlspecialchars($description, ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>

        <div class="mb-4">
            <label for="brand-status" class="form-label fw-semibold">Trạng thái</label>
            <select id="brand-status" name="status" class="form-select">
                <option value="1" <?= $status === 1 ? 'selected' : '' ?>>Hoạt động</option>
                <option value="0" <?= $status === 0 ? 'selected' : '' ?>>Ngừng hoạt động</option>
            </select>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary px-4">Cập nhật</button>
            <a href="index.php?page=brand" class="btn btn-light border px-4">Hủy</a>
        </div>
    </form>
</div>