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
            <section class="mt-6 rounded-xl border border-dashed border-slate-300 bg-white p-10 text-center">
                <p class="text-slate-500">Giỏ hàng của bạn đang trống.</p>
                <a class="mt-4 inline-block rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700" href="?act=user">
                    Xem sản phẩm
                </a>
            </section>
        <?php else: ?>
            <section class="mt-6 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b border-slate-200 text-sm text-slate-500">
                                <th class="px-4 py-3">Sản phẩm</th>
                                <th class="px-4 py-3">Đơn giá</th>
                                <th class="px-4 py-3">Số lượng</th>
                                <th class="px-4 py-3">Thành tiền</th>
                                <th class="px-4 py-3">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cartItems as $item): ?>
                                <tr class="border-b border-slate-100">
                                    <td class="px-4 py-4">
                                        <strong><?= htmlspecialchars($item['product']['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                                        <?php if (!$item['available']): ?>
                                            <p class="mt-1 text-sm text-red-600">Sản phẩm không khả dụng hoặc không đủ tồn kho.</p>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-4 py-4"><?= number_format((float) $item['product']['price'], 0, ',', '.') ?> ₫</td>
                                    <td class="px-4 py-4">
                                        <?php if ($item['available']): ?>
                                            <form class="flex items-center gap-2" method="post" action="?act=cart">
                                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                                <input type="hidden" name="operation" value="update">
                                                <input type="hidden" name="id" value="<?= (int) $item['product']['id'] ?>">
                                                <input class="w-20 rounded-lg border border-slate-300 px-2 py-1"
                                                       type="number" name="quantity" min="1"
                                                       max="<?= (int) $item['product']['stock'] ?>"
                                                       value="<?= (int) $item['quantity'] ?>" required>
                                                <button class="rounded-lg border border-slate-300 px-3 py-1 text-sm hover:bg-slate-100" type="submit">
                                                    Cập nhật
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <?= (int) $item['quantity'] ?>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-4 py-4 font-semibold">
                                        <?= $item['available'] ? number_format($item['line_total'], 0, ',', '.') . ' ₫' : '—' ?>
                                    </td>
                                    <td class="px-4 py-4">
                                        <form method="post" action="?act=cart">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="operation" value="remove">
                                            <input type="hidden" name="id" value="<?= (int) $item['product']['id'] ?>">
                                            <button class="rounded-lg border border-red-200 px-3 py-1 text-sm text-red-600 hover:bg-red-50" type="submit">
                                                Xóa
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <div class="flex flex-col items-start justify-between gap-4 p-5 sm:flex-row sm:items-center">
                    <p class="text-lg font-bold">Tổng tiền: <?= number_format($total, 0, ',', '.') ?> ₫</p>
                    <p class="text-sm text-slate-500">Đặt hàng sẽ được bổ sung ở bước tiếp theo.</p>
                </div>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>
