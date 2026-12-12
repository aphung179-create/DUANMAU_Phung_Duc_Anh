<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dior Store | Trang chủ quản trị</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    <header class="bg-slate-900 text-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-5 py-4">
            <a class="text-xl font-bold" href="?act=/">Dior Store</a>
            <div class="flex items-center gap-3">
                <span class="rounded-full bg-slate-700 px-3 py-1 text-sm">Quản trị</span>
                <a class="rounded-lg border border-slate-500 px-3 py-2 text-sm hover:bg-slate-800" href="?act=admin">Quản lý danh mục</a>
                <a class="rounded-lg border border-slate-500 px-3 py-2 text-sm hover:bg-slate-800" href="?act=admin-orders">Đơn hàng</a>
                <form method="post" action="?act=logout">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">
                    <button class="rounded-lg border border-slate-500 px-3 py-2 text-sm hover:bg-slate-800" type="submit">Đăng xuất</button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-5 py-8">
        <section class="rounded-2xl bg-blue-100 p-8">
            <p class="text-sm font-bold uppercase tracking-wide text-blue-700">Trang chủ quản trị</p>
            <h1 class="mt-2 text-3xl font-bold"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h1>
            <p class="mt-3 text-slate-700"><?= htmlspecialchars($thoiTiet, ENT_QUOTES, 'UTF-8') ?></p>
            <p class="mt-2 text-slate-600">Xin chào <?= htmlspecialchars($user['full_name'], ENT_QUOTES, 'UTF-8') ?>.</p>
        </section>
    </main>
</body>
</html>