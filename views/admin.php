<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang quản trị</title>
</head>
<body>
    <h1>Trang quản trị</h1>
    <p>Xin chào <?= htmlspecialchars($user['full_name'], ENT_QUOTES, 'UTF-8') ?>. Bạn có quyền admin.</p>
    <p><a href="?act=/">Về trang chủ</a></p>

    <h2>Quản lý danh mục sản phẩm</h2>
    <?php if ($error !== ''): ?>
        <p role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>

    <?php if ($editingCategory): ?>
        <h3>Sửa danh mục</h3>
        <form method="post" action="?act=admin">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="operation" value="update">
            <input type="hidden" name="id" value="<?= (int) $editingCategory['id'] ?>">
            <label for="edit-name">Tên</label>
            <input id="edit-name" name="name" type="text" maxlength="100" required value="<?= htmlspecialchars($editingCategory['name'], ENT_QUOTES, 'UTF-8') ?>">
            <label for="edit-status">Trạng thái</label>
            <select id="edit-status" name="status">
                <option value="active" <?= $editingCategory['status'] === 'active' ? 'selected' : '' ?>>Đang hoạt động</option>
                <option value="inactive" <?= $editingCategory['status'] === 'inactive' ? 'selected' : '' ?>>Ẩn</option>
            </select>
            <button type="submit">Lưu thay đổi</button>
            <a href="?act=admin">Hủy</a>
        </form>
    <?php endif; ?>

    <h3>Thêm danh mục</h3>
    <form method="post" action="?act=admin">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
        <input type="hidden" name="operation" value="create">
        <label for="new-name">Tên</label>
        <input id="new-name" name="name" type="text" maxlength="100" required>
        <input type="hidden" name="status" value="active">
        <button type="submit">Thêm danh mục</button>
    </form>

    <?php if ($categories === []): ?>
        <p>Chưa có danh mục nào.</p>
    <?php else: ?>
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
                        <td><?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= $category['status'] === 'active' ? 'Đang hoạt động' : 'Ẩn' ?></td>
                        <td><?= (int) $category['product_count'] ?></td>
                        <td>
                            <a href="?act=admin&amp;edit=<?= (int) $category['id'] ?>">Sửa</a>
                            <form method="post" action="?act=admin" style="display:inline">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                <input type="hidden" name="operation" value="delete">
                                <input type="hidden" name="id" value="<?= (int) $category['id'] ?>">
                                <button type="submit">Xóa</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <form method="post" action="?act=logout">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
        <button type="submit">Đăng xuất</button>
    </form>
</body>
</html>
