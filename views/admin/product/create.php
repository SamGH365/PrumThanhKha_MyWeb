<?php
/** @var array<int, object> $categories */
/** @var array<int, object> $brands */
/** @var string $error */
$categories = $categories ?? [];
$brands = $brands ?? [];
$error = $error ?? '';
$old = $_POST ?? [];
?>
<div class="qldm-page-head mb-4">
    <div>
        <h1 class="qldm-title fw-bold mb-1">Thêm sản phẩm</h1>
        <p class="qldm-subtitle text-muted mb-0">Tạo sản phẩm mới trong hệ thống</p>
    </div>
    <a href="index.php?page=product" class="btn btn-outline-secondary px-3 py-2">Quay lại</a>
</div>

<?php if ($error !== ''): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="qldm-card p-4">
    <form method="POST" action="index.php?page=product&action=create">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label fw-semibold">SKU</label>
                <input type="text" name="sku" class="form-control" required value="<?= htmlspecialchars((string) ($old['sku'] ?? '')) ?>">
            </div>
            <div class="col-md-8">
                <label class="form-label fw-semibold">Tên sản phẩm</label>
                <input type="text" name="name" class="form-control" required value="<?= htmlspecialchars((string) ($old['name'] ?? '')) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Danh mục</label>
                <select name="category_id" class="form-select">
                    <option value="">-- Chọn danh mục --</option>
                    <?php foreach ($categories as $c): ?>
                        <?php $cid = (int) ($c->id ?? 0); ?>
                        <option value="<?= $cid ?>" <?= ((string) ($old['category_id'] ?? '') === (string) $cid) ? 'selected' : '' ?>>
                            <?= htmlspecialchars((string) ($c->name ?? '')) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-semibold">Thương hiệu</label>
                <select name="brand_id" class="form-select">
                    <option value="">-- Chọn thương hiệu --</option>
                    <?php foreach ($brands as $b): ?>
                        <?php $bid = (int) ($b->id ?? 0); ?>
                        <option value="<?= $bid ?>" <?= ((string) ($old['brand_id'] ?? '') === (string) $bid) ? 'selected' : '' ?>>
                            <?= htmlspecialchars((string) ($b->name ?? '')) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Giá bán</label>
                <input type="number" step="0.01" name="price" class="form-control" required value="<?= htmlspecialchars((string) ($old['price'] ?? '0')) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Giá khuyến mãi</label>
                <input type="number" step="0.01" name="sale_price" class="form-control" value="<?= htmlspecialchars((string) ($old['sale_price'] ?? '')) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Số lượng</label>
                <input type="number" name="quantity" class="form-control" required value="<?= htmlspecialchars((string) ($old['quantity'] ?? '0')) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold">Trạng thái</label>
                <select name="status" class="form-select">
                    <option value="1" <?= ((string) ($old['status'] ?? '1') === '1') ? 'selected' : '' ?>>Hiển thị</option>
                    <option value="0" <?= ((string) ($old['status'] ?? '1') === '0') ? 'selected' : '' ?>>Ẩn</option>
                </select>
            </div>
            <div class="col-12">
                <label class="form-label fw-semibold">Mô tả</label>
                <textarea name="description" rows="3" class="form-control"><?= htmlspecialchars((string) ($old['description'] ?? '')) ?></textarea>
            </div>
        </div>
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary px-4">Lưu sản phẩm</button>
            <a href="index.php?page=product" class="btn btn-light border px-4">Hủy</a>
        </div>
    </form>
</div>