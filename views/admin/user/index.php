<?php

declare(strict_types=1);
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Quản lý người dùng</h1>
    <span class="badge text-bg-secondary">Tổng: <?= isset($users) ? count($users) : 0 ?></span>
</div>

<table class="table table-bordered table-striped align-middle mb-0">
    <thead class="table-light">
        <tr>
            <th style="width: 80px;">ID</th>
            <th>Họ tên</th>
            <th>Tên đăng nhập</th>
            <th>Email</th>
            <th style="width: 110px;">Vai trò</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($users)): ?>
            <?php foreach ($users as $user): ?>
                <?php
                $id = is_object($user) ? ($user->id ?? '') : ($user['id'] ?? '');
                $fullname = is_object($user) ? ($user->fullname ?? '') : ($user['fullname'] ?? '');
                $username = is_object($user) ? ($user->username ?? '') : ($user['username'] ?? '');
                $email = is_object($user) ? ($user->email ?? '') : ($user['email'] ?? '');
                $role = is_object($user) ? ($user->role ?? '') : ($user['role'] ?? '');
                ?>
                <tr>
                    <td><?= htmlspecialchars((string) $id, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $fullname, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $username, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $email, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $role, ENT_QUOTES, 'UTF-8') ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="5" class="text-center text-secondary">Chưa có dữ liệu người dùng.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>