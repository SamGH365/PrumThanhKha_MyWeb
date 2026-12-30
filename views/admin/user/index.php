<?php
/** @var array<int, object> $users */
/** @var string $error */
$users = $users ?? [];
$mess = $_GET['mess'] ?? '';
$messages = [
    'created' => ['success', 'Đã thêm người dùng mới.'],
    'updated' => ['success', 'Đã cập nhật người dùng.'],
    'deleted' => ['success', 'Đã xóa người dùng.'],
    'delete_failed' => ['danger', 'Không thể xóa người dùng.'],
    'not_found' => ['warning', 'Không tìm thấy người dùng.'],
];
?>
<div class="qldm-page-head mb-4">
    <div>
        <h1 class="qldm-title fw-bold mb-1">Quản lý người dùng</h1>
        <p class="qldm-subtitle text-muted mb-0"><?= count($users) ?> người dùng trong hệ thống</p>
    </div>
    <a href="index.php?page=user&action=create" class="btn btn-primary fw-semibold px-3 py-2">+ Thêm người dùng</a>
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
                    <th>Họ tên</th>
                    <th>Tên đăng nhập</th>
                    <th>Email</th>
                    <th>Vai trò</th>
                    <th style="width: 140px;">Trạng thái</th>
                    <th style="width: 150px;">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr><td colspan="7" class="text-center text-muted py-4">Chưa có người dùng nào.</td></tr>
                <?php else: ?>
                    <?php foreach ($users as $u): ?>
                        <?php $id = (int) ($u->id ?? 0); $active = (int) ($u->status ?? 1) === 1; ?>
                        <tr>
                            <td><?= $id ?></td>
                            <td class="fw-semibold"><?= htmlspecialchars((string) ($u->full_name ?? '')) ?></td>
                            <td class="text-muted"><?= htmlspecialchars((string) ($u->username ?? '')) ?></td>
                            <td><?= htmlspecialchars((string) ($u->email ?? '')) ?></td>
                            <td><span class="badge bg-light text-dark border"><?= htmlspecialchars((string) ($u->role ?? 'user')) ?></span></td>
                            <td>
                                <span class="qldm-badge <?= $active ? 'is-active' : 'is-inactive' ?>">
                                    <?= $active ? 'Hoạt động' : 'Ngừng hoạt động' ?>
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="index.php?page=user&action=edit&id=<?= $id ?>" class="btn btn-sm btn-outline-warning">Sửa</a>
                                    <form method="POST" action="index.php?page=user&action=delete" onsubmit="return confirm('Xóa người dùng này?');">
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