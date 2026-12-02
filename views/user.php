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
    <form method="post" action="?act=logout">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
        <button type="submit">Đăng xuất</button>
    </form>
</body>
</html>
