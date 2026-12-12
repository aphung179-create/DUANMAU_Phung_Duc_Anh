<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dior Store | Đơn hàng</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    <header class="bg-slate-900 text-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-5 py-4">
            <a class="text-xl font-bold" href="?act=/">Dior Store</a>
            <div class="flex items-center gap-3">
                <span class="rounded-full bg-slate-700 px-3 py-1 text-sm">Quản trị</span>
                <a class="rounded-lg border border-slate-500 px-3 py-2 text-sm hover:bg-slate-800" href="?act=admin">Danh mục</a>
                <a class="rounded-lg border border-slate-500 px-3 py-2 text-sm hover:bg-slate-800" href="?act=admin-products">Sản phẩm</a>
                <form method="post" action="?act=logout">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                    <button class="rounded-lg border border-slate-500 px-3 py-2 text-sm hover:bg-slate-800" type="submit">Đăng xuất</button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-5 py-8">
        <section class="mb-6">
            <p class="text-sm font-bold uppercase tracking-wide text-slate-500">Khu vực quản trị</p>
            <h1 class="mt-2 text-3xl font-bold">Đơn hàng</h1>
            <p class="mt-2 text-slate-500">
                Xin chào <?= htmlspecialchars($user['full_name'], ENT_QUOTES, 'UTF-8') ?>.
                Có <?= count($orders) ?> đơn hàng.
            </p>
        </section>

        <?php if ($orders === []): ?>
            <section class="rounded-xl border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500">
                Chưa có đơn hàng nào.
            </section>
        <?php else: ?>
            <div class="space-y-5">
                <?php foreach ($orders as $order): ?>
                    <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                        <div class="flex flex-col gap-3 border-b border-slate-200 p-5 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <h2 class="text-lg font-bold">Đơn hàng #<?= (int) $order['id'] ?></h2>
                                <p class="mt-1 text-sm text-slate-500">
                                    <?= htmlspecialchars($order['full_name'], ENT_QUOTES, 'UTF-8') ?>
                                    · <?= htmlspecialchars($order['email'], ENT_QUOTES, 'UTF-8') ?>
                                </p>
                            </div>
                            <div class="text-sm sm:text-right">
                                <?php
                                    $statusLabels = [
                                        'pending' => 'Chờ xử lý',
                                        'confirmed' => 'Đã xác nhận',
                                        'shipping' => 'Đang giao',
                                        'completed' => 'Hoàn tất',
                                        'cancelled' => 'Đã hủy',
                                    ];
                                ?>
                                <span class="rounded-full bg-amber-100 px-3 py-1 font-semibold text-amber-800">
                                    <?= htmlspecialchars($statusLabels[$order['status']] ?? $order['status'], ENT_QUOTES, 'UTF-8') ?>
                                </span>
                                <p class="mt-2 text-slate-500"><?= htmlspecialchars($order['created_at'], ENT_QUOTES, 'UTF-8') ?></p>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="border-b border-slate-100 text-sm text-slate-500">
                                        <th class="px-5 py-3">Sản phẩm</th>
                                        <th class="px-5 py-3">Đơn giá</th>
                                        <th class="px-5 py-3">Số lượng</th>
                                        <th class="px-5 py-3">Thành tiền</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($order['items'] as $item): ?>
                                        <tr class="border-b border-slate-100 last:border-0">
                                            <td class="px-5 py-3 font-semibold"><?= htmlspecialchars($item['product_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                            <td class="px-5 py-3"><?= number_format((float) $item['unit_price'], 0, ',', '.') ?> ₫</td>
                                            <td class="px-5 py-3"><?= (int) $item['quantity'] ?></td>
                                            <td class="px-5 py-3"><?= number_format((float) $item['line_total'], 0, ',', '.') ?> ₫</td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <div class="border-t border-slate-200 px-5 py-4 text-right text-lg font-bold">
                            Tổng đơn: <?= number_format((float) $order['total_amount'], 0, ',', '.') ?> ₫
                        </div>
                    </section>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
