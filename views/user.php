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

    <nav class="overflow-x-auto border-b border-slate-200 bg-white" aria-label="Danh mục sản phẩm">
        <div class="mx-auto flex max-w-6xl min-w-max items-center gap-8 px-5">
            <?php
                $isAllSelected = $selectedCategoryId === null;
                $allProductsUrl = '?act=user';
                if ($searchKeyword !== '') {
                    $allProductsUrl .= '&amp;q=' . rawurlencode($searchKeyword);
                }
            ?>
            <a class="<?= $isAllSelected
                ? 'border-b-2 border-red-700 text-slate-900'
                : 'border-b-2 border-transparent text-slate-600 hover:text-slate-900' ?> py-4 text-sm font-medium"
               href="<?= $allProductsUrl ?>"
               <?= $isAllSelected ? 'aria-current="page"' : '' ?>>
                Tất cả
            </a>
            <?php foreach ($categories as $category): ?>
                <?php
                    $isSelectedCategory = $selectedCategoryId === (int) $category['id'];
                    $categoryLabel = $category['name'] === 'Giày dép' ? 'Giày' : $category['name'];
                    $categoryUrl = '?act=user&amp;category=' . (int) $category['id'];
                    if ($searchKeyword !== '') {
                        $categoryUrl .= '&amp;q=' . rawurlencode($searchKeyword);
                    }
                ?>
                <a class="<?= $isSelectedCategory
                    ? 'border-b-2 border-red-700 text-slate-900'
                    : 'border-b-2 border-transparent text-slate-600 hover:text-slate-900' ?> py-4 text-sm font-medium"
                   href="<?= $categoryUrl ?>"
                   <?= $isSelectedCategory ? 'aria-current="page"' : '' ?>>
                    <?= htmlspecialchars($categoryLabel, ENT_QUOTES, 'UTF-8') ?>
                </a>
            <?php endforeach; ?>
        </div>
    </nav>

    <main class="mx-auto max-w-6xl px-5 py-8">
        <section class="rounded-2xl bg-[#f5f2ec] p-8">
            <p class="text-sm font-semibold uppercase tracking-[0.2em] text-slate-500">Dior Store</p>
            <h1 class="mt-2 text-3xl font-semibold">Xin chào <?= htmlspecialchars($user['full_name'], ENT_QUOTES, 'UTF-8') ?>!</h1>
            <p class="mt-2 text-slate-600">Khám phá bộ sưu tập của chúng tôi.</p>
        </section>

        <section class="mt-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-500">Cửa hàng</p>
                    <h2 class="mt-1 text-2xl font-semibold">Sản phẩm Dior</h2>
                </div>
                <form class="flex gap-2" method="get" action="index.php">
                    <input type="hidden" name="act" value="user">
                    <?php if ($selectedCategoryId !== null): ?>
                        <input type="hidden" name="category" value="<?= $selectedCategoryId ?>">
                    <?php endif; ?>
                    <label class="sr-only" for="product-search">Tìm sản phẩm</label>
                    <input class="w-full rounded-lg border border-slate-300 bg-white px-4 py-2 sm:w-72"
                           id="product-search" name="q" type="search"
                           value="<?= htmlspecialchars($searchKeyword, ENT_QUOTES, 'UTF-8') ?>"
                           placeholder="Tìm tên hoặc danh mục">
                    <button class="rounded-lg bg-slate-900 px-4 py-2 font-semibold text-white hover:bg-slate-700" type="submit">
                        Tìm
                    </button>
                    <?php if ($searchKeyword !== ''): ?>
                        <a class="rounded-lg border border-slate-300 px-4 py-2 font-semibold hover:bg-slate-100" href="?act=user">Xóa</a>
                    <?php endif; ?>
                </form>
            </div>
            <?php if ($products === []): ?>
                <div class="mt-5 rounded-xl border border-dashed border-slate-300 p-8 text-center text-slate-500">
                    <?php if ($searchKeyword !== ''): ?>
                        Không tìm thấy sản phẩm phù hợp với từ khóa "<?= htmlspecialchars($searchKeyword, ENT_QUOTES, 'UTF-8') ?>".
                    <?php elseif ($selectedCategoryId !== null): ?>
                        Danh mục này hiện chưa có sản phẩm.
                    <?php else: ?>
                        Hiện chưa có sản phẩm đang hoạt động.
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="mt-5 grid grid-cols-2 gap-x-4 gap-y-7 sm:grid-cols-3 lg:grid-cols-4">
                    <?php foreach ($products as $product): ?>
                        <article class="overflow-hidden bg-white">
                            <div class="relative">
                                <?php if (!empty($product['image_path'])): ?>
                                    <img class="h-56 w-full bg-[#f7f6f3] object-contain p-3"
                                         src="<?= htmlspecialchars($product['image_path'], ENT_QUOTES, 'UTF-8') ?>"
                                         alt="<?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?>"
                                         loading="lazy">
                                <?php else: ?>
                                    <div class="grid h-56 place-items-center bg-[#f7f6f3] text-sm text-slate-500">
                                        Chưa có ảnh sản phẩm
                                    </div>
                                <?php endif; ?>
                                <span class="absolute left-3 top-3 rounded-full bg-white/90 px-3 py-1 text-[11px] font-medium text-slate-700">
                                    <?= htmlspecialchars($product['category_name'] === 'Giày dép' ? 'Giày' : $product['category_name'], ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </div>
                            <div class="px-1 pb-4 pt-3">
                                <h3 class="min-h-10 text-sm leading-5 text-slate-800"><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></h3>
                                <div class="mt-2 flex items-center justify-between gap-2">
                                    <div>
                                        <p class="font-serif text-lg font-bold italic text-red-700"><?= number_format((float) $product['price'], 0, ',', '.') ?> ₫</p>
                                        <p class="mt-1 text-xs text-slate-500">
                                            <?= (int) $product['stock'] > 0
                                                ? 'Còn ' . (int) $product['stock'] . ' sản phẩm'
                                                : 'Hết hàng' ?>
                                        </p>
                                    </div>
                                    <?php if ((int) $product['stock'] > 0): ?>
                                        <form method="post" action="?act=cart">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="operation" value="add">
                                            <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
                                            <button class="grid h-10 w-10 place-items-center rounded-lg border border-amber-200 bg-amber-50 text-slate-800 transition hover:bg-amber-100"
                                                    type="submit"
                                                    aria-label="Thêm <?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?> vào giỏ hàng">
                                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                                    <path d="M5 8h14l-1 13H6L5 8Z" stroke-linejoin="round"/>
                                                    <path d="M9 8V6a3 3 0 0 1 6 0v2M12 12v5m-2.5-2.5h5" stroke-linecap="round" stroke-linejoin="round"/>
                                                </svg>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <button class="grid h-10 w-10 cursor-not-allowed place-items-center rounded-lg border border-slate-200 bg-slate-100 text-slate-400"
                                                type="button" aria-label="Sản phẩm đã hết hàng" disabled>
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                                <path d="M5 8h14l-1 13H6L5 8Z" stroke-linejoin="round"/>
                                                <path d="M9 8V6a3 3 0 0 1 6 0v2" stroke-linecap="round"/>
                                            </svg>
                                        </button>
                                    <?php endif; ?>
                                </div>
                                <?php if (!empty($product['image_path']) && strpos($product['image_path'], 'assets/products/') === 0): ?>
                                    <p class="mt-2 text-[10px] text-slate-400">Ảnh minh họa</p>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

    </main>
    <?php require './views/partials/footer.php'; ?>
</body>
</html>
