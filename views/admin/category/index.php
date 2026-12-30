<?php
/** @var array<int, object> $categories */
$categories = $categories ?? [];
$mess = $_GET['mess'] ?? '';
?>

<style>
.cat-wrap { padding: 8px 4px 24px; }
.cat-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; margin-bottom: 18px; flex-wrap: wrap; }
.cat-h1 { margin: 0; font-size: 2rem; font-weight: 800; color: #1f2937; }
.cat-sub { color: #6b7280; font-size: .92rem; margin-top: 4px; }
.cat-add { background: #1d63ed; color: #fff !important; text-decoration: none; padding: 10px 18px; border-radius: 10px; font-weight: 600; white-space: nowrap; }
.cat-box { background: #fff; border: 1px solid #e5e7eb; border-radius: 12px; box-shadow: 0 8px 24px rgba(15,23,42,.06); overflow-x: auto; }
.cat-tbl { width: 100%; min-width: 760px; border-collapse: collapse; }
.cat-tbl th, .cat-tbl td { padding: 16px 18px; border-bottom: 1px solid #eef2f7; vertical-align: middle; text-align: left; }
.cat-tbl th { font-size: .9rem; font-weight: 700; color: #1f2937; background: #fff; white-space: nowrap; }
.cat-tbl tr:last-child td { border-bottom: none; }
.cat-nowrap { white-space: nowrap; }
.cat-pill { display: inline-block; background: #1f7a46; color: #fff; font-size: .82rem; font-weight: 700; padding: 4px 12px; border-radius: 6px; white-space: nowrap; }
.cat-act { display: inline-flex; gap: 8px; align-items: center; white-space: nowrap; }
.cat-edit { color: #2563eb !important; border: 1.5px solid #60a5fa; background: #fff; padding: 4px 12px; border-radius: 7px; text-decoration: none; font-weight: 600; font-size: .88rem; }
.cat-del { color: #dc2626; border: 1.5px solid #f87171; background: #fff; padding: 4px 12px; border-radius: 7px; font-weight: 600; font-size: .88rem; cursor: pointer; }
</style>

<div class="cat-wrap">
    <div class="cat-top">
        <div>
            <h1 class="cat-h1">Quản lý danh mục</h1>
            <div class="cat-sub"><?= count($categories) ?> danh mục trong hệ thống</div>
        </div>
        <a href="index.php?page=category&action=create" class="cat-add">+ Thêm danh mục</a>
    </div>

    <div class="cat-box">
        <table class="cat-tbl">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên danh mục</th>
                    <th>Slug</th>
                    <th>Mô tả</th>
                    <th>Trạng thái</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $category): ?>
                    <tr>
                        <td class="cat-nowrap"><?= (int) $category->id ?></td>
                        <td class="cat-nowrap"><strong><?= htmlspecialchars($category->name) ?></strong></td>
                        <td class="cat-nowrap"><?= htmlspecialchars($category->slug ?? '') ?></td>
                        <td><?= htmlspecialchars($category->description ?? '') ?></td>
                        <td class="cat-nowrap">
                            <?php if ((int) ($category->status ?? 1) === 1): ?>
                                <span class="cat-pill">Hoạt động</span>
                            <?php else: ?>
                                <span class="badge text-bg-secondary">Ngừng hoạt động</span>
                            <?php endif; ?>
                        </td>
                        <td class="cat-nowrap">
                            <div class="cat-act">
                                <a href="index.php?page=category&action=edit&id=<?= (int) $category->id ?>" class="cat-edit">Sửa</a>
                                <form method="POST" action="index.php?page=category&action=delete" style="display:inline;" onsubmit="return confirm('Bạn có muốn xóa danh mục này?')">
                                    <input type="hidden" name="id" value="<?= (int) $category->id ?>">
                                    <button type="submit" class="cat-del">Xóa</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>