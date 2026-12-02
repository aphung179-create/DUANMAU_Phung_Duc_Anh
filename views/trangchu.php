<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dior Store | Trang chủ quản trị</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="?act=/">Dior Store</a>
            <div class="top-actions">
                <span class="role-pill">Quản trị</span>
                <a class="button button-secondary" href="?act=admin">Quản lý danh mục</a>
                <form method="post" action="?act=logout">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                    <button class="button-secondary" type="submit">Đăng xuất</button>
                </form>
            </div>
        </div>
    </header>
    <main class="container">
        <section class="welcome-card">
            <p class="eyebrow">Trang chủ quản trị</p>
            <h1><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h1>
            <p><?= htmlspecialchars($thoiTiet, ENT_QUOTES, 'UTF-8') ?></p>
            <p class="muted">Xin chào <?= htmlspecialchars($user['full_name'], ENT_QUOTES, 'UTF-8') ?>.</p>
        </section>
    </main>
</body>
</html>