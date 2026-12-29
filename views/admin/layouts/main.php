<?php

declare(strict_types=1);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? 'MyShop Admin', ENT_QUOTES, 'UTF-8') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="d-flex flex-column min-vh-100 bg-white">
    <?php require __DIR__ . '/header.php'; ?>

    <div class="d-flex flex-grow-1">
        <aside class="admin-sidebar bg-light border-end p-3">
            <div class="text-uppercase text-secondary small fw-bold mb-2 px-2">
                Sidebar
            </div>
            <?php require __DIR__ . '/sidebar.php'; ?>
        </aside>

        <main class="flex-grow-1 p-4">
            <div class="text-uppercase text-secondary small fw-bold mb-2">
                Content
            </div>
            <div class="admin-content-box p-4">
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
                <?= $content ?? '' ?>
            </div>
        </main>
    </div>

    <?php require __DIR__ . '/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>