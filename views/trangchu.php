<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ</title>
</head>
<body>
    <h1><?php echo $title; ?></h1>
    <h2><?php echo $thoiTiet; ?></h2>
    <p>Xin chào <?= htmlspecialchars($user['full_name'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8') ?>).</p>
    <?php if ($user['role'] === 'admin'): ?>
        <p><a href="?act=admin">Vào trang quản trị</a></p>
    <?php endif; ?>
    <form method="post" action="?act=logout">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
        <button type="submit">Đăng xuất</button>
    </form>
</body>
</html>