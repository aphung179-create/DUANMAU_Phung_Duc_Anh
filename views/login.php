<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập</title>
</head>
<body>
    <h1>Đăng nhập</h1>
    <?php if ($error !== ''): ?>
        <p role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
    <?php endif; ?>
    <form method="post" action="?act=login">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
        <p>
            <label for="email">Email</label><br>
            <input id="email" name="email" type="email" required autocomplete="username">
        </p>
        <p>
            <label for="password">Mật khẩu</label><br>
            <input id="password" name="password" type="password" required autocomplete="current-password">
        </p>
        <button type="submit">Đăng nhập</button>
    </form>
</body>
</html>
