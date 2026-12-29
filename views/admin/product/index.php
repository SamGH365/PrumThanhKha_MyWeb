<?php

declare(strict_types=1);
?>
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Quản lý sản phẩm</h1>
    <span class="badge text-bg-secondary">Tổng: <?= isset($products) ? count($products) : 0 ?></span>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= htmlspecialchars((string) $error, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<table class="table table-bordered table-striped align-middle mb-0">
    <thead class="table-light">
        <tr>
            <th style="width: 70px;">ID</th>
            <th style="width: 95px;">SKU</th>
            <th>Tên sản phẩm</th>
            <th style="width: 150px;">Giá</th>
            <th style="width: 150px;">Giá KM</th>
            <th style="width: 80px;">SL</th>
            <th style="width: 110px;">Trạng thái</th>
        </tr>
    </thead>
    <tbody>
        <?php if (!empty($products)): ?>
            <?php foreach ($products as $product): ?>
                <?php
                $isObj = is_object($product);
                $id = $isObj ? ($product->id ?? '') : ($product['id'] ?? '');
                $sku = $isObj ? ($product->sku ?? '') : ($product['sku'] ?? '');
                $name = $isObj ? ($product->name ?? '') : ($product['name'] ?? '');
                $price = (float) ($isObj ? ($product->price ?? 0) : ($product['price'] ?? 0));
                $saleRaw = $isObj ? ($product->salePrice ?? $product->sale_price ?? null) : ($product['sale_price'] ?? null);
                $qty = (int) ($isObj ? ($product->quantity ?? 0) : ($product['quantity'] ?? 0));
                $status = (int) ($isObj ? ($product->status ?? 0) : ($product['status'] ?? 0));
                ?>
                <tr>
                    <td><?= htmlspecialchars((string) $id, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $sku, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars((string) $name, ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= number_format($price, 0, ',', '.') ?>đ</td>
                    <td>
                        <?php if ($saleRaw !== null && $saleRaw !== ''): ?>
                            <?= number_format((float) $saleRaw, 0, ',', '.') ?>đ
                        <?php else: ?>
                            <span class="text-secondary">—</span>
                        <?php endif; ?>
                    </td>
                    <td><?= $qty ?></td>
                    <td><?= $status === 1 ? 'Hiển thị' : 'Ẩn' ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="7" class="text-center text-secondary">Chưa có dữ liệu sản phẩm.</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>