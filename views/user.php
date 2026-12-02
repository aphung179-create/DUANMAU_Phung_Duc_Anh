<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ người dùng</title>
</head>
<body>
    <h1>Trang chủ</h1>
    <p>Xin chào <?= htmlspecialchars($user['full_name'], ENT_QUOTES, 'UTF-8') ?>!</p>
    <p>Chào mừng bạn đến với cửa hàng.</p>
    <h2>Danh mục sản phẩm</h2>
    <?php if ($categories === []): ?>
        <p>Hiện chưa có danh mục sản phẩm.</p>
    <?php else: ?>
        <ul>
            <?php foreach ($categories as $category): ?>
                <li>
                    <?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?>
                    (<?= (int) $category['product_count'] ?> sản phẩm)
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
    <form method="post" action="?act=logout">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
        <button type="submit">Đăng xuất</button>
    </form>
</body>
</html>
