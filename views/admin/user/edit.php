<?php
/** @var object $user */
/** @var string $error */
$error = $error ?? '';
$id = (int) ($user->id ?? 0);
$fullName = (string) ($_POST['full_name'] ?? ($user->full_name ?? ''));
$username = (string) ($_POST['username'] ?? ($user->username ?? ''));
$email = (string) ($_POST['email'] ?? ($user->email ?? ''));
$role = (string) ($_POST['role'] ?? ($user->role ?? 'customer'));
$status = (int) ($_POST['status'] ?? ($user->status ?? 1));
?>
<div class="qldm-page-head mb-4">
    <div>
        <h1 class="qldm-title fw-bold mb-1">Sửa người dùng</h1>
        <p class="qldm-subtitle text-muted mb-0">Cập nhật tài khoản #<?= $id ?></p>
    </div>
    <a href="index.php?page=user" class="btn btn-outline-secondary px-3 py-2">Quay lại</a>
</div>

<?php if ($error !== ''): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="qldm-card p-4">
    <form method="POST" action="index.php?page=user&action=edit&id=<?= $id ?>">
        <input type="hidden" name="id" value="<?= $id ?>">
        <div class="mb-3">
            <label class="form-label fw-semibold">Họ tên</label>
            <input type="text" name="full_name" class="form-control" required value="<?= htmlspecialchars($fullName) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Tên đăng nhập</label>
            <input type="text" name="username" class="form-control" required value="<?= htmlspecialchars($username) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Email</label>
            <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($email) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Mật khẩu mới (để trống nếu giữ nguyên)</label>
            <input type="password" name="password" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label fw-semibold">Vai trò</label>
            <select name="role" class="form-select">
                <option value="customer" <?= $role === 'customer' ? 'selected' : '' ?>>customer</option>
                <option value="staff" <?= $role === 'staff' ? 'selected' : '' ?>>staff</option>
                <option value="admin" <?= $role === 'admin' ? 'selected' : '' ?>>admin</option>
            </select>
        </div>
        <div class="mb-4">
            <label class="form-label fw-semibold">Trạng thái</label>
            <select name="status" class="form-select">
                <option value="1" <?= $status === 1 ? 'selected' : '' ?>>Hoạt động</option>
                <option value="0" <?= $status === 0 ? 'selected' : '' ?>>Ngừng hoạt động</option>
            </select>
        </div>
        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary px-4">Cập nhật</button>
            <a href="index.php?page=user" class="btn btn-light border px-4">Hủy</a>
        </div>
    </form>
</div>