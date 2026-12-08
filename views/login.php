<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dior Store | Đăng nhập</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center p-5">
    <main class="w-full max-w-md rounded-2xl bg-white p-8 shadow-lg">
        <p class="text-sm font-bold uppercase tracking-wide text-slate-500">Dior Store</p>
        <h1 class="mt-2 text-3xl font-bold text-slate-900">Đăng nhập</h1>
        <p class="mt-2 text-slate-500">Nhập thông tin để tiếp tục.</p>

        <?php if ($error !== ''): ?>
            <p class="mt-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <form class="mt-6 space-y-5" method="post" action="?act=login">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">

            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700" for="email">Email</label>
                <input class="w-full rounded-lg border border-slate-300 px-3 py-3 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100"
                       id="email" name="email" type="email" required autocomplete="username">
            </div>

            <div>
                <label class="mb-2 block text-sm font-semibold text-slate-700" for="password">Mật khẩu</label>
                <input class="w-full rounded-lg border border-slate-300 px-3 py-3 outline-none focus:border-blue-600 focus:ring-2 focus:ring-blue-100"
                       id="password" name="password" type="password" required autocomplete="current-password">
            </div>

            <button class="w-full rounded-lg bg-blue-600 px-4 py-3 font-semibold text-white hover:bg-blue-700" type="submit">
                Đăng nhập
            </button>
        </form>
    </main>
</body>
</html>
