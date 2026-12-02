<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dior Store | Trang chủ</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="?act=user">Dior Store</a>
            <div class="top-actions">
                <span class="role-pill">Khách hàng</span>
                <form method="post" action="?act=logout">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                    <button class="button-secondary" type="submit">Đăng xuất</button>
                </form>
            </div>
        </div>
    </header>

    <main class="container">
        <section class="welcome-card">
            <p class="eyebrow">Trang chủ</p>
            <h1>Xin chào <?= htmlspecialchars($user['full_name'], ENT_QUOTES, 'UTF-8') ?>!</h1>
            <p class="muted">Chào mừng bạn đến với cửa hàng.</p>
        </section>

        <section class="spacer-top">
            <h2>Sản phẩm mới nhất</h2>
            <p class="muted">Các sản phẩm đang được bán tại cửa hàng.</p>
            <?php if ($products === []): ?>
                <div class="empty-state">Hiện chưa có sản phẩm đang hoạt động.</div>
            <?php else: ?>
                <div class="product-grid">
                    <?php foreach ($products as $product): ?>
                        <article class="product-card">
                            <span class="product-category"><?= htmlspecialchars($product['category_name'], ENT_QUOTES, 'UTF-8') ?></span>
                            <h3><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <p class="product-price"><?= number_format((float) $product['price'], 0, ',', '.') ?> ₫</p>
                            <p class="product-stock">
                                <?= (int) $product['stock'] > 0
                                    ? 'Còn ' . (int) $product['stock'] . ' sản phẩm'
                                    : 'Hết hàng' ?>
                            </p>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <section class="spacer-top">
            <h2>Danh mục sản phẩm</h2>
            <p class="muted">Khám phá các danh mục đang có trong cửa hàng.</p>
            <?php if ($categories === []): ?>
                <div class="empty-state">Hiện chưa có danh mục sản phẩm.</div>
            <?php else: ?>
                <div class="category-grid">
                    <?php foreach ($categories as $category): ?>
                        <article class="category-card">
                            <?php if (!empty($category['image_path'])): ?>
                                <img class="category-image" src="<?= htmlspecialchars($category['image_path'], ENT_QUOTES, 'UTF-8') ?>" alt="">
                            <?php else: ?>
                                <div class="category-placeholder" aria-hidden="true">Danh mục</div>
                            <?php endif; ?>
                            <h3><?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <span class="category-count"><?= (int) $category['product_count'] ?> sản phẩm</span>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
