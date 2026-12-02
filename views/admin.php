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
    <form method="post" action="?act=logout">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
        <button type="submit">Đăng xuất</button>
    </form>
</body>
</html>
