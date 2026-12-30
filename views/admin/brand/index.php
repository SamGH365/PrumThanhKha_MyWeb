<?php
/** @var array<int, object> $brands */
/** @var string $error */
$brands = $brands ?? [];
$mess = $_GET['mess'] ?? '';
$messages = [
    'created' => ['success', 'Đã thêm thương hiệu mới.'],
    'updated' => ['success', 'Đã cập nhật thương hiệu.'],
    'deleted' => ['success', 'Đã xóa thương hiệu.'],
    'delete_failed' => ['danger', 'Không thể xóa thương hiệu.'],
    'not_found' => ['warning', 'Không tìm thấy thương hiệu.'],
];
?>
<div class="qldm-page-head mb-4">
    <div>
        <h1 class="qldm-title fw-bold mb-1">Quản lý thương hiệu</h1>
        <p class="qldm-subtitle text-muted mb-0"><?= count($brands) ?> thương hiệu trong hệ thống</p>
    </div>
    <a href="index.php?page=brand&action=create" class="btn btn-primary fw-semibold px-3 py-2">+ Thêm thương hiệu</a>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>
<?php if ($mess !== '' && isset($messages[$mess])): ?>
    <div class="alert alert-<?= $messages[$mess][0] ?>"><?= htmlspecialchars($messages[$mess][1]) ?></div>
<?php endif; ?>

<div class="qldm-card">
    <div class="table-responsive">
        <table class="table qldm-table align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 70px;">ID</th>
                    <th>Tên thương hiệu</th>
                    <th>Slug</th>
                    <th>Mô tả</th>
                    <th style="width: 140px;">Trạng thái</th>
                    <th style="width: 150px;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($brands)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">Chưa có thương hiệu nào.</td></tr>
                <?php else: ?>
                    <?php foreach ($brands as $b): ?>
                        <?php $id = (int) ($b->id ?? 0); $active = (int) ($b->status ?? 1) === 1; ?>
                        <tr>
                            <td><?= $id ?></td>
                            <td class="fw-semibold"><?= htmlspecialchars((string) ($b->name ?? '')) ?></td>
                            <td class="text-muted"><?= htmlspecialchars((string) ($b->slug ?? '')) ?></td>
                            <td><?= htmlspecialchars((string) ($b->description ?? '')) ?></td>
                            <td>
                                <span class="qldm-badge <?= $active ? 'is-active' : 'is-inactive' ?>">
                                    <?= $active ? 'Hoạt động' : 'Ngừng hoạt động' ?>
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="index.php?page=brand&action=edit&id=<?= $id ?>" class="btn btn-sm btn-outline-warning">Sửa</a>
                                    <form method="POST" action="index.php?page=brand&action=delete" onsubmit="return confirm('Xóa thương hiệu này?');">
                                        <input type="hidden" name="id" value="<?= $id ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Xóa</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>