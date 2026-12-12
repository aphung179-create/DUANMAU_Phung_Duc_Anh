<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dior Store | Giỏ hàng</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    <header class="bg-slate-900 text-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-5 py-4">
            <a class="text-xl font-bold" href="?act=user">Dior Store</a>
            <div class="flex items-center gap-3">
                <a class="rounded-lg border border-slate-500 px-3 py-2 text-sm hover:bg-slate-800" href="?act=user">Tiếp tục mua sắm</a>
                <form method="post" action="?act=logout">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                    <button class="rounded-lg border border-slate-500 px-3 py-2 text-sm hover:bg-slate-800" type="submit">Đăng xuất</button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-5 py-8">
        <h1 class="text-3xl font-bold">Giỏ hàng</h1>
        <p class="mt-2 text-slate-500">Xin chào <?= htmlspecialchars($user['full_name'], ENT_QUOTES, 'UTF-8') ?>.</p>

        <?php if ($error !== ''): ?>
            <p class="mt-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <?php if ($message !== ''): ?>
            <p class="mt-5 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700" role="status">
                <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <?php if ($cartItems === []): ?>
            <section class="mt-6 rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
                <p class="text-slate-500">Giỏ hàng của bạn đang trống.</p>
                <a class="mt-4 inline-block rounded-lg bg-slate-900 px-4 py-2 font-semibold text-white hover:bg-slate-700" href="?act=user">
                    Xem sản phẩm
                </a>
            </section>
        <?php else: ?>
            <section class="mt-6 grid items-start gap-6 lg:grid-cols-[minmax(0,1fr)_320px]">
                <div class="space-y-4">
                    <?php foreach ($cartItems as $item): ?>
                        <article class="flex gap-4 rounded-2xl border border-slate-200 bg-white p-3 shadow-sm sm:gap-5 sm:p-4">
                            <?php if (!empty($item['product']['image_path'])): ?>
                                <img class="h-28 w-24 shrink-0 rounded-xl bg-[#f7f6f3] object-contain p-2 sm:h-36 sm:w-32"
                                     src="<?= htmlspecialchars($item['product']['image_path'], ENT_QUOTES, 'UTF-8') ?>"
                                     alt="<?= htmlspecialchars($item['product']['name'], ENT_QUOTES, 'UTF-8') ?>">
                            <?php else: ?>
                                <div class="grid h-28 w-24 shrink-0 place-items-center rounded-xl bg-[#f7f6f3] text-center text-xs text-slate-500 sm:h-36 sm:w-32">
                                    Chưa có ảnh
                                </div>
                            <?php endif; ?>

                            <div class="flex min-w-0 flex-1 flex-col justify-between gap-3 py-1">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <h2 class="font-semibold text-slate-900"><?= htmlspecialchars($item['product']['name'], ENT_QUOTES, 'UTF-8') ?></h2>
                                        <p class="mt-1 text-sm text-slate-500">
                                            Đơn giá: <?= number_format((float) $item['product']['price'], 0, ',', '.') ?> ₫
                                        </p>
                                        <?php if (!$item['available']): ?>
                                            <p class="mt-2 text-sm text-red-600">Sản phẩm không khả dụng hoặc không đủ tồn kho.</p>
                                        <?php endif; ?>
                                    </div>
                                    <form method="post" action="?act=cart">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="operation" value="remove">
                                        <input type="hidden" name="id" value="<?= (int) $item['product']['id'] ?>">
                                        <button class="rounded-lg px-2 py-1 text-sm text-slate-500 hover:bg-red-50 hover:text-red-700" type="submit">
                                            Xóa
                                        </button>
                                    </form>
                                </div>

                                <div class="flex flex-wrap items-end justify-between gap-3">
                                    <?php if ($item['available']): ?>
                                        <form class="flex items-end gap-2" method="post" action="?act=cart">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="operation" value="update">
                                            <input type="hidden" name="id" value="<?= (int) $item['product']['id'] ?>">
                                            <div>
                                                <label class="mb-1 block text-xs text-slate-500" for="quantity-<?= (int) $item['product']['id'] ?>">Số lượng</label>
                                                <input class="w-20 rounded-lg border border-slate-300 px-2 py-1.5"
                                                       id="quantity-<?= (int) $item['product']['id'] ?>"
                                                       type="number" name="quantity" min="1"
                                                       max="<?= (int) $item['product']['stock'] ?>"
                                                       value="<?= (int) $item['quantity'] ?>" required>
                                            </div>
                                            <button class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm hover:bg-slate-50" type="submit">
                                                Cập nhật
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                    <p class="font-serif text-lg font-bold italic text-red-700">
                                        <?= $item['available'] ? number_format($item['line_total'], 0, ',', '.') . ' ₫' : '—' ?>
                                    </p>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>

                <aside class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm lg:sticky lg:top-5">
                    <h2 class="text-lg font-semibold">Tóm tắt đơn hàng</h2>
                    <div class="mt-4 flex justify-between border-b border-slate-100 pb-4 text-sm text-slate-600">
                        <span><?= count($cartItems) ?> sản phẩm</span>
                        <span><?= number_format($total, 0, ',', '.') ?> ₫</span>
                    </div>
                    <div class="flex justify-between py-4 text-lg font-bold">
                        <span>Tổng tiền</span>
                        <span class="text-red-700"><?= number_format($total, 0, ',', '.') ?> ₫</span>
                    </div>
                    <form method="post" action="?act=cart">
                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                        <input type="hidden" name="operation" value="checkout">
                        <button class="w-full rounded-lg bg-slate-900 px-5 py-3 font-semibold text-white hover:bg-slate-700 disabled:cursor-not-allowed disabled:bg-slate-300"
                                type="submit" <?= $canCheckout ? '' : 'disabled' ?>>
                            Mua hàng
                        </button>
                    </form>
                    <p class="mt-3 text-center text-xs text-slate-500">Chưa tích hợp thanh toán trực tuyến.</p>
                    <a class="mt-4 block text-center text-sm text-slate-600 underline underline-offset-4 hover:text-slate-900" href="?act=user">
                        Tiếp tục mua sắm
                    </a>
                </aside>
            </section>
        <?php endif; ?>
    </main>
    <?php require './views/partials/footer.php'; ?>
</body>
</html>
