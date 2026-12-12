<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dior Store | Trang chủ</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    <header class="bg-slate-900 text-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-5 py-4">
            <a class="text-xl font-bold" href="?act=user">Dior Store</a>
            <div class="flex items-center gap-3">
                <span class="rounded-full bg-slate-700 px-3 py-1 text-sm">Khách hàng</span>
                <a class="rounded-lg border border-slate-500 px-3 py-2 text-sm hover:bg-slate-800" href="?act=cart">
                    Giỏ hàng (<?= (int) $cartCount ?>)
                </a>
                <form method="post" action="?act=logout">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                    <button class="rounded-lg border border-slate-500 px-3 py-2 text-sm hover:bg-slate-800" type="submit">Đăng xuất</button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-5 py-8">
        <section class="rounded-2xl bg-blue-100 p-8">
            <p class="text-sm font-bold uppercase tracking-wide text-blue-700">Trang chủ</p>
            <h1 class="mt-2 text-3xl font-bold">Xin chào <?= htmlspecialchars($user['full_name'], ENT_QUOTES, 'UTF-8') ?>!</h1>
            <p class="mt-2 text-slate-600">Chào mừng bạn đến với cửa hàng.</p>
        </section>

        <section class="mt-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="text-2xl font-bold">Sản phẩm mới nhất</h2>
                    <p class="mt-1 text-slate-500">Các sản phẩm đang được bán tại cửa hàng.</p>
                </div>
                <form class="flex gap-2" method="get" action="index.php">
                    <input type="hidden" name="act" value="user">
                    <label class="sr-only" for="product-search">Tìm sản phẩm</label>
                    <input class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2 sm:w-72"
                           id="product-search" name="q" type="search"
                           value="<?= htmlspecialchars($searchKeyword, ENT_QUOTES, 'UTF-8') ?>"
                           placeholder="Tìm tên hoặc danh mục">
                    <button class="rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700" type="submit">
                        Tìm
                    </button>
                    <?php if ($searchKeyword !== ''): ?>
                        <a class="rounded-lg border border-slate-300 px-4 py-2 font-semibold hover:bg-slate-100" href="?act=user">Xóa</a>
                    <?php endif; ?>
                </form>
            </div>
            <?php if ($products === []): ?>
                <div class="mt-5 rounded-xl border border-dashed border-slate-300 p-8 text-center text-slate-500">
                    <?= $searchKeyword !== ''
                        ? 'Không tìm thấy sản phẩm phù hợp với từ khóa "' . htmlspecialchars($searchKeyword, ENT_QUOTES, 'UTF-8') . '".'
                        : 'Hiện chưa có sản phẩm đang hoạt động.' ?>
                </div>
            <?php else: ?>
                <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <?php foreach ($products as $product): ?>
                        <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                            <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                                <?= htmlspecialchars($product['category_name'], ENT_QUOTES, 'UTF-8') ?>
                            </span>
                            <h3 class="mt-4 text-lg font-bold"><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                            <p class="mt-3 text-xl font-bold"><?= number_format((float) $product['price'], 0, ',', '.') ?> ₫</p>
                            <p class="mt-2 text-sm text-slate-500">
                                <?= (int) $product['stock'] > 0
                                    ? 'Còn ' . (int) $product['stock'] . ' sản phẩm'
                                    : 'Hết hàng' ?>
                            </p>
                            <?php if ((int) $product['stock'] > 0): ?>
                                <form class="mt-4" method="post" action="?act=cart">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="operation" value="add">
                                    <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
                                    <button class="rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700" type="submit">
                                        Thêm vào giỏ
                                    </button>
                                </form>
                            <?php else: ?>
                                <button class="mt-4 cursor-not-allowed rounded-lg bg-slate-300 px-4 py-2 font-semibold text-slate-600" type="button" disabled>
                                    Hết hàng
                                </button>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <section class="mt-8">
            <h2 class="text-2xl font-bold">Danh mục sản phẩm</h2>
            <p class="mt-1 text-slate-500">Khám phá các danh mục đang có trong cửa hàng.</p>
            <?php if ($categories === []): ?>
                <div class="mt-5 rounded-xl border border-dashed border-slate-300 p-8 text-center text-slate-500">
                    Hiện chưa có danh mục sản phẩm.
                </div>
            <?php else: ?>
                <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    <?php foreach ($categories as $category): ?>
                        <article class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                            <?php if (!empty($category['image_path'])): ?>
                                <img class="h-40 w-full object-cover" src="<?= htmlspecialchars($category['image_path'], ENT_QUOTES, 'UTF-8') ?>" alt="">
                            <?php else: ?>
                                <div class="grid h-40 place-items-center bg-slate-200 text-slate-500" aria-hidden="true">Danh mục</div>
                            <?php endif; ?>
                            <div class="p-5">
                                <h3 class="font-bold"><?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                                <span class="mt-2 block text-sm text-slate-500"><?= (int) $category['product_count'] ?> sản phẩm</span>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
