<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dior Store | Quản lý danh mục</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="?act=/">Dior Store</a>
            <div class="top-actions">
                <span class="role-pill">Quản trị</span>
                <a class="button button-secondary" href="?act=/">Trang chủ</a>
                <form method="post" action="?act=logout">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                    <button class="button-secondary" type="submit">Đăng xuất</button>
                </form>
            </div>
        </div>
    </header>

    <main class="container">
        <section class="page-heading">
            <div>
                <p class="eyebrow">Khu vực quản trị</p>
                <h1>Danh mục sản phẩm</h1>
                <p class="muted">Xin chào <?= htmlspecialchars($user['full_name'], ENT_QUOTES, 'UTF-8') ?>. Quản lý danh mục tại đây.</p>
            </div>
            <div class="stat-card">
                <strong><?= count($categories) ?></strong>
                <span>Danh mục</span>
            </div>
        </section>

        <?php if ($error !== ''): ?>
            <p class="alert" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endif; ?>

        <section class="card">
            <h2><?= $editingCategory ? 'Sửa danh mục' : 'Thêm danh mục mới' ?></h2>
            <p class="muted">Tên danh mục tối đa 100 ký tự.</p>
            <form class="form-row" method="post" action="?act=admin" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="operation" value="<?= $editingCategory ? 'update' : 'create' ?>">
                <?php if ($editingCategory): ?>
                    <input type="hidden" name="id" value="<?= (int) $editingCategory['id'] ?>">
                <?php endif; ?>
                <div class="field">
                    <label for="category-name">Tên danh mục</label>
                    <input id="category-name" name="name" type="text" maxlength="100" required value="<?= htmlspecialchars($editingCategory['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </div>
                <?php if ($editingCategory): ?>
                    <div class="field">
                        <label for="category-status">Trạng thái</label>
                        <select id="category-status" name="status">
                            <option value="active" <?= $editingCategory['status'] === 'active' ? 'selected' : '' ?>>Đang hoạt động</option>
                            <option value="inactive" <?= $editingCategory['status'] === 'inactive' ? 'selected' : '' ?>>Đang ẩn</option>
                        </select>
                    </div>
                <?php else: ?>
                    <input type="hidden" name="status" value="active">
                <?php endif; ?>
                <div class="field">
                    <label for="category-image">Ảnh danh mục</label>
                    <input id="category-image" name="image" type="file" accept="image/jpeg,image/png,image/webp">
                    <?php if (!empty($editingCategory['image_path'])): ?>
                        <img class="category-thumb" src="<?= htmlspecialchars($editingCategory['image_path'], ENT_QUOTES, 'UTF-8') ?>" alt="Ảnh hiện tại của danh mục">
                    <?php endif; ?>
                </div>
                <div>
                    <button type="submit"><?= $editingCategory ? 'Lưu thay đổi' : 'Thêm danh mục' ?></button>
                    <?php if ($editingCategory): ?>
                        <a href="?act=admin">Hủy</a>
                    <?php endif; ?>
                </div>
            </form>
        </section>

        <section class="card">
            <h2>Danh sách danh mục</h2>
            <?php if ($categories === []): ?>
                <div class="empty-state">Chưa có danh mục nào. Hãy thêm danh mục đầu tiên.</div>
            <?php else: ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>Tên danh mục</th>
                                <th>Trạng thái</th>
                                <th>Số sản phẩm</th>
                                <th>Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categories as $category): ?>
                                <tr>
                                    <td>
                                        <?php if (!empty($category['image_path'])): ?>
                                            <img class="category-thumb" src="<?= htmlspecialchars($category['image_path'], ENT_QUOTES, 'UTF-8') ?>" alt="">
                                        <?php endif; ?>
                                        <strong><?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                                    </td>
                                    <td>
                                        <span class="status <?= $category['status'] === 'inactive' ? 'status-inactive' : '' ?>">
                                            <?= $category['status'] === 'active' ? 'Đang hoạt động' : 'Đang ẩn' ?>
                                        </span>
                                    </td>
                                    <td><?= (int) $category['product_count'] ?></td>
                                    <td>
                                        <a href="?act=admin&amp;edit=<?= (int) $category['id'] ?>">Sửa</a>
                                        <form class="inline-form" method="post" action="?act=admin">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="operation" value="delete">
                                            <input type="hidden" name="id" value="<?= (int) $category['id'] ?>">
                                            <button class="button-danger" type="submit">Xóa</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
