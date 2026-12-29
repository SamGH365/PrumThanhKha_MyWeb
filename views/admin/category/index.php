<?php
/** @var array<int, mixed> $categories */
/** @var string $error */
?>
<h2>Quản lý danh mục</h2>

<?php $items = is_array($categories ?? null) ? $categories : []; ?>
<p>Số lượng danh mục: <?= count($items) ?></p>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?>
    </div>
<?php endif; ?>