<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Quản lý sản phẩm</h2>
</div>

<?php if (!empty($error)): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<table class="table table-bordered table-hover align-middle text-center product-table">
    <thead class="table-light">
        <tr>
            <th>ID</th>
            <th>Hình ảnh</th>
            <th>Tên sản phẩm</th>
            <th>Danh mục</th>
            <th>Thương hiệu</th>
            <th>Giá bán</th>
            <th>Tồn kho</th>
            <th>Trạng thái</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($products)): ?>
            <tr>
                <td colspan="8" class="text-muted">Chưa có sản phẩm nào.</td>
            </tr>
        <?php else: ?>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><?= $product->id ?></td>
                    <td>
                        <?php if (!empty($product->image)): ?>
                            <img src="../uploads/<?= htmlspecialchars($product->image) ?>" class="product-thumb" alt="">
                        <?php endif; ?>
                    </td>
                    <td>
                        <div><?= htmlspecialchars($product->name) ?></div>
                        <small class="text-secondary"><?= htmlspecialchars($product->sku ?? "") ?></small>
                    </td>
                    <td><?= htmlspecialchars($product->categoryName ?? "") ?></td>
                    <td><?= htmlspecialchars($product->brandName ?? "") ?></td>
                    <td><?= number_format((float) $product->price, 0, ",", ".") ?> đ</td>
                    <td><?= (int) $product->quantity ?></td>
                    <td><?= ((int) $product->status === 1) ? "Hoạt động" : "Ngừng hoạt động" ?></td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>