<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dior Store | Quản lý danh mục</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    <header class="bg-slate-900 text-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-5 py-4">
            <a class="text-xl font-bold" href="?act=/">Dior Store</a>
            <div class="flex items-center gap-3">
                <span class="rounded-full bg-slate-700 px-3 py-1 text-sm">Quản trị</span>
                <a class="rounded-lg border border-slate-500 px-3 py-2 text-sm hover:bg-slate-800" href="?act=admin-orders">Đơn hàng</a>
                <a class="rounded-lg border border-slate-500 px-3 py-2 text-sm hover:bg-slate-800" href="?act=/">Trang chủ</a>
                <a class="rounded-lg border border-slate-500 px-3 py-2 text-sm hover:bg-slate-800" href="?act=admin-products">Quản lý sản phẩm</a>
                <form method="post" action="?act=logout">
                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                    <button class="rounded-lg border border-slate-500 px-3 py-2 text-sm hover:bg-slate-800" type="submit">Đăng xuất</button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-6xl px-5 py-8">
        <section class="mb-6 flex items-center justify-between gap-5">
            <div>
                <p class="text-sm font-bold uppercase tracking-wide text-slate-500">Khu vực quản trị</p>
                <h1 class="mt-2 text-3xl font-bold">Danh mục sản phẩm</h1>
                <p class="mt-2 text-slate-500">Xin chào <?= htmlspecialchars($user['full_name'], ENT_QUOTES, 'UTF-8') ?>. Quản lý danh mục tại đây.</p>
            </div>
            <div class="min-w-32 rounded-xl border border-slate-200 bg-white px-6 py-4 text-center shadow-sm">
                <strong class="block text-2xl text-blue-600"><?= count($categories) ?></strong>
                <span class="text-sm text-slate-500">Danh mục</span>
            </div>
        </section>

        <?php if ($error !== ''): ?>
            <p class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <section class="mb-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-xl font-bold"><?= $editingCategory ? 'Sửa danh mục' : 'Thêm danh mục mới' ?></h2>
            <p class="mt-1 text-sm text-slate-500">Tên danh mục tối đa 100 ký tự.</p>

            <form class="mt-5 grid gap-4 lg:grid-cols-[1fr_180px_220px_auto] lg:items-end" method="post" action="?act=admin" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="operation" value="<?= $editingCategory ? 'update' : 'create' ?>">
                <?php if ($editingCategory): ?>
                    <input type="hidden" name="id" value="<?= (int) $editingCategory['id'] ?>">
                <?php endif; ?>

                <div>
                    <label class="mb-2 block text-sm font-semibold" for="category-name">Tên danh mục</label>
                    <input class="w-full rounded-lg border border-slate-300 px-3 py-2 outline-none focus:border-blue-600"
                           id="category-name" name="name" type="text" maxlength="100" required
                           value="<?= htmlspecialchars($editingCategory['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </div>

                <?php if ($editingCategory): ?>
                    <div>
                        <label class="mb-2 block text-sm font-semibold" for="category-status">Trạng thái</label>
                        <select class="w-full rounded-lg border border-slate-300 px-3 py-2" id="category-status" name="status">
                            <option value="active" <?= $editingCategory['status'] === 'active' ? 'selected' : '' ?>>Đang hoạt động</option>
                            <option value="inactive" <?= $editingCategory['status'] === 'inactive' ? 'selected' : '' ?>>Đang ẩn</option>
                        </select>
                    </div>
                <?php else: ?>
                    <input type="hidden" name="status" value="active">
                <?php endif; ?>

                <div>
                    <label class="mb-2 block text-sm font-semibold" for="category-image">Ảnh danh mục</label>
                    <input class="w-full text-sm" id="category-image" name="image" type="file" accept="image/jpeg,image/png,image/webp">
                    <?php if (!empty($editingCategory['image_path'])): ?>
                        <img class="mt-2 h-12 w-16 rounded object-cover"
                             src="<?= htmlspecialchars($editingCategory['image_path'], ENT_QUOTES, 'UTF-8') ?>"
                             alt="Ảnh hiện tại của danh mục">
                    <?php endif; ?>
                </div>

                <div class="flex gap-2">
                    <button class="rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700" type="submit">
                        <?= $editingCategory ? 'Lưu' : 'Thêm' ?>
                    </button>
                    <?php if ($editingCategory): ?>
                        <a class="rounded-lg border border-slate-300 px-4 py-2 font-semibold hover:bg-slate-100" href="?act=admin">Hủy</a>
                    <?php endif; ?>
                </div>
            </form>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-xl font-bold">Danh sách danh mục</h2>
            <?php if ($categories === []): ?>
                <div class="mt-5 rounded-lg border border-dashed border-slate-300 p-8 text-center text-slate-500">
                    Chưa có danh mục nào. Hãy thêm danh mục đầu tiên.
                </div>
            <?php else: ?>
                <div class="mt-5 overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b border-slate-200 text-sm text-slate-500">
                                <th class="px-3 py-3">Tên danh mục</th>
                                <th class="px-3 py-3">Trạng thái</th>
                                <th class="px-3 py-3">Số sản phẩm</th>
                                <th class="px-3 py-3">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($categories as $category): ?>
                                <tr class="border-b border-slate-100">
                                    <td class="px-3 py-4">
                                        <?php if (!empty($category['image_path'])): ?>
                                            <img class="mr-2 inline h-12 w-16 rounded object-cover"
                                                 src="<?= htmlspecialchars($category['image_path'], ENT_QUOTES, 'UTF-8') ?>" alt="">
                                        <?php endif; ?>
                                        <strong><?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?></strong>
                                    </td>
                                    <td class="px-3 py-4">
                                        <span class="<?= $category['status'] === 'active'
                                            ? 'rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700'
                                            : 'rounded-full bg-slate-200 px-3 py-1 text-xs font-semibold text-slate-600' ?>">
                                            <?= $category['status'] === 'active' ? 'Đang hoạt động' : 'Đang ẩn' ?>
                                        </span>
                                    </td>
                                    <td class="px-3 py-4"><?= (int) $category['product_count'] ?></td>
                                    <td class="px-3 py-4">
                                        <a class="mr-2 text-blue-600 hover:underline"
                                           href="?act=admin&amp;edit=<?= (int) $category['id'] ?>">Sửa</a>
                                        <form class="inline" method="post" action="?act=admin"
                                              onsubmit="return confirm('Bạn có chắc muốn xóa danh mục này?');">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="operation" value="delete">
                                            <input type="hidden" name="id" value="<?= (int) $category['id'] ?>">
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
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
