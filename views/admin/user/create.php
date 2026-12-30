<?php
/** @var string $error */
$error = $error ?? '';
$old = $_POST ?? [];
?>
<div class="qldm-page-head mb-4">
    <div>
        <h1 class="qldm-title fw-bold mb-1">Thêm người dùng</h1>
        <p class="qldm-subtitle text-muted mb-0">Tạo tài khoản mới trong hệ thống</p>
    </div>
    <a href="index.php?page=user" class="btn btn-outline-secondary px-3 py-2">Quay lại</a>
</div>

<?php if ($error !== ''): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="qldm-card p-4">
    <form method="POST" action="index.php?page=user&action=create">
        <div class="mb-3">
            <label class="form-label fw-semibold">Họ tên</label>
            <input type="text" name="full_name" class="form-control" required value="<?= htmlspecialchars((string) ($old['full_name'] ?? '')) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Tên đăng nhập</label>
            <input type="text" name="username" class="form-control" required value="<?= htmlspecialchars((string) ($old['username'] ?? '')) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Email</label>
            <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars((string) ($old['email'] ?? '')) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Mật khẩu</label>
            <input type="password" name="password" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Vai trò</label>
            <select name="role" class="form-select">
                <?php $role = (string) ($old['role'] ?? 'customer'); ?>
                <option value="customer" <?= $role === 'customer' ? 'selected' : '' ?>>customer</option>
                <option value="staff" <?= $role === 'staff' ? 'selected' : '' ?>>staff</option>
                <option value="admin" <?= $role === 'admin' ? 'selected' : '' ?>>admin</option>
            </select>
        </div>
        <div class="mb-4">
            <label class="form-label fw-semibold">Trạng thái</label>
            <select name="status" class="form-select">
                <option value="1" <?= ((string) ($old['status'] ?? '1') === '1') ? 'selected' : '' ?>>Hoạt động</option>
                <option value="0" <?= ((string) ($old['status'] ?? '1') === '0') ? 'selected' : '' ?>>Ngừng hoạt động</option>
            </select>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary px-4">Lưu người dùng</button>
            <a href="index.php?page=user" class="btn btn-light border px-4">Hủy</a>
        </div>
    </form>
</div>