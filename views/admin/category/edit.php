<?php

/** @var object $category */
/** @var string $error */
$error = $error ?? "";
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="mb-0">Cập nhật danh mục</h2>
    <a href="index.php?page=category" class="btn btn-outline-secondary">Quay lại</a>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<form method="POST" action="index.php?page=category&action=update">
    <input type="hidden" name="id" value="<?= (int) $category->id ?>">

    <div class="mb-3">
        <label class="form-label">Tên danh mục</label>
        <input type="text" name="name" class="form-control"
            value="<?= htmlspecialchars($category->name) ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Slug</label>
        <input type="text" name="slug" class="form-control"
            value="<?= htmlspecialchars($category->slug ?? "") ?>"
            placeholder="Có thể để trống">
    </div>

    <div class="mb-3">
        <label class="form-label">Mô tả</label>
        <textarea name="description" class="form-control" rows="4"><?= htmlspecialchars($category->description ?? "") ?></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Trạng thái</label>
        <select name="status" class="form-select">
            <option value="1" <?= ((int) $category->status === 1) ? "selected" : "" ?>>Hoạt động</option>
            <option value="0" <?= ((int) $category->status === 0) ? "selected" : "" ?>>Ngừng hoạt động</option>
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Lưu dữ liệu</button>
    <a href="index.php?page=category" class="btn btn-secondary">Quay lại</a>
</form>