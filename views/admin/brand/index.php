<?php

declare(strict_types=1);
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Quản lý thương hiệu</h1>
    <span class="badge text-bg-secondary">Tổng: <?= isset($brands) ? count($brands) : 0 ?></span>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<table class="table table-bordered table-striped align-middle mb-0">
    <thead class="table-light">
        <tr>
            <th style="width: 80px;">ID</th>
            <th>Tên thương hiệu</th>
            <th>Slug</th>
            <th style="width: 120px;">Trạng thái</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($brands)): ?>
            <?php foreach ($brands as $brand): ?>
                <?php
                $id = is_object($brand) ? ($brand->id ?? '') : ($brand['id'] ?? '');
                $name = is_object($brand) ? ($brand->name ?? $brand->NAME ?? '') : ($brand['NAME'] ?? $brand['name'] ?? '');
                $slug = is_object($brand) ? ($brand->slug ?? '') : ($brand['slug'] ?? '');
                $status = (int) (is_object($brand) ? ($brand->status ?? $brand->STATUS ?? 0) : ($brand['STATUS'] ?? $brand['status'] ?? 0));
                ?>
                <tr>
                    <td><?= htmlspecialchars((string) $id, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $name, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $slug, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= $status === 1 ? 'Hiển thị' : 'Ẩn' ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="4" class="text-center text-secondary">Chưa có dữ liệu thương hiệu.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>