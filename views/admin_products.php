<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dior Store | Quản lý sản phẩm</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100 text-slate-900">
    <header class="bg-slate-900 text-white">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-5 py-4">
            <a class="text-xl font-bold" href="?act=/">Dior Store</a>
            <div class="flex items-center gap-3">
                <a class="rounded-lg border border-slate-500 px-3 py-2 text-sm hover:bg-slate-800" href="?act=admin-orders">Đơn hàng</a>
                <a class="rounded-lg border border-slate-500 px-3 py-2 text-sm hover:bg-slate-800" href="?act=admin">Danh mục</a>
                <a class="rounded-lg border border-slate-500 px-3 py-2 text-sm hover:bg-slate-800" href="?act=/">Trang chủ</a>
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
            <h1 class="mt-2 text-3xl font-bold">Quản lý sản phẩm</h1>
            <p class="mt-2 text-slate-500">Thêm, sửa hoặc xóa sản phẩm trong cửa hàng.</p>
        </section>

        <?php if ($error !== ''): ?>
            <p class="mb-5 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <section class="mb-5 rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-xl font-bold"><?= $editingProduct ? 'Sửa sản phẩm' : 'Thêm sản phẩm mới' ?></h2>
            <form class="mt-5 grid gap-4 md:grid-cols-2 lg:grid-cols-3" method="post" action="?act=admin-products" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <input type="hidden" name="operation" value="<?= $editingProduct ? 'update' : 'create' ?>">
                <?php if ($editingProduct): ?>
                    <input type="hidden" name="id" value="<?= (int) $editingProduct['id'] ?>">
                <?php endif; ?>

                <div>
                    <label class="mb-2 block text-sm font-semibold" for="product-name">Tên sản phẩm</label>
                    <input class="w-full rounded-lg border border-slate-300 px-3 py-2" id="product-name" name="name"
                           type="text" maxlength="150" required
                           value="<?= htmlspecialchars($editingProduct['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold" for="product-image">Ảnh sản phẩm</label>
                    <input class="w-full text-sm" id="product-image" name="image" type="file" accept="image/jpeg,image/png,image/webp">
                    <p class="mt-1 text-xs text-slate-500">JPG, PNG hoặc WEBP, tối đa 5 MB.</p>
                    <?php if (!empty($editingProduct['image_path'])): ?>
                        <img class="mt-2 h-20 w-20 rounded-lg border border-slate-200 object-cover"
                             src="<?= htmlspecialchars($editingProduct['image_path'], ENT_QUOTES, 'UTF-8') ?>"
                             alt="Ảnh <?= htmlspecialchars($editingProduct['name'], ENT_QUOTES, 'UTF-8') ?>">
                        <span class="text-xs text-slate-500">Để trống để giữ ảnh hiện tại.</span>
                    <?php endif; ?>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold" for="product-price">Giá (đ)</label>
                    <input class="w-full rounded-lg border border-slate-300 px-3 py-2" id="product-price" name="price"
                           type="number" min="0" max="9999999999.99" step="0.01" required
                           value="<?= htmlspecialchars((string) ($editingProduct['price'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold" for="product-stock">Số lượng</label>
                    <input class="w-full rounded-lg border border-slate-300 px-3 py-2" id="product-stock" name="stock"
                           type="number" min="0" step="1" required
                           value="<?= htmlspecialchars((string) ($editingProduct['stock'] ?? '0'), ENT_QUOTES, 'UTF-8') ?>">
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold" for="product-category">Danh mục</label>
                    <select class="w-full rounded-lg border border-slate-300 px-3 py-2" id="product-category" name="category_id">
                        <option value="">Chưa phân loại</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= (int) $category['id'] ?>"
                                <?= (string) ($editingProduct['category_id'] ?? '') === (string) $category['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($category['name'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="mb-2 block text-sm font-semibold" for="product-status">Trạng thái</label>
                    <select class="w-full rounded-lg border border-slate-300 px-3 py-2" id="product-status" name="status">
                        <option value="active" <?= ($editingProduct['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Đang bán</option>
                        <option value="inactive" <?= ($editingProduct['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Đang ẩn</option>
                    </select>
                </div>

                <div class="flex items-end gap-2">
                    <button class="rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white hover:bg-blue-700" type="submit">
                        <?= $editingProduct ? 'Lưu thay đổi' : 'Thêm sản phẩm' ?>
                    </button>
                    <?php if ($editingProduct): ?>
                        <a class="rounded-lg border border-slate-300 px-4 py-2 font-semibold hover:bg-slate-100" href="?act=admin-products">Hủy</a>
                    <?php endif; ?>
                </div>
            </form>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-xl font-bold">Danh sách sản phẩm (<?= count($products) ?>)</h2>
            <?php if ($products === []): ?>
                <div class="mt-5 rounded-lg border border-dashed border-slate-300 p-8 text-center text-slate-500">
                    Chưa có sản phẩm nào. Hãy thêm sản phẩm đầu tiên.
                </div>
            <?php else: ?>
                <div class="mt-5 overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b border-slate-200 text-sm text-slate-500">
                                <th class="px-3 py-3">Ảnh</th>
                                <th class="px-3 py-3">Tên</th>
                                <th class="px-3 py-3">Danh mục</th>
                                <th class="px-3 py-3">Giá</th>
                                <th class="px-3 py-3">Tồn kho</th>
                                <th class="px-3 py-3">Trạng thái</th>
                                <th class="px-3 py-3">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $product): ?>
                                <tr class="border-b border-slate-100">
                                    <td class="px-3 py-3">
                                        <?php if (!empty($product['image_path'])): ?>
                                            <img class="h-14 w-14 rounded-lg border border-slate-200 object-cover"
                                                 src="<?= htmlspecialchars($product['image_path'], ENT_QUOTES, 'UTF-8') ?>"
                                                 alt="">
                                        <?php else: ?>
                                            <span class="text-xs text-slate-400">Chưa có ảnh</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="px-3 py-4 font-semibold"><?= htmlspecialchars($product['name'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="px-3 py-4"><?= htmlspecialchars($product['category_name'] ?? 'Chưa phân loại', ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="px-3 py-4"><?= number_format((float) $product['price'], 0, ',', '.') ?> ₫</td>
                                    <td class="px-3 py-4"><?= (int) $product['stock'] ?></td>
                                    <td class="px-3 py-4">
                                        <span class="<?= $product['status'] === 'active'
                                            ? 'rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700'
                                            : 'rounded-full bg-slate-200 px-3 py-1 text-xs font-semibold text-slate-600' ?>">
                                            <?= $product['status'] === 'active' ? 'Đang bán' : 'Đang ẩn' ?>
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4">
                                        <a class="mr-2 text-blue-600 hover:underline"
                                           href="?act=admin-products&amp;edit=<?= (int) $product['id'] ?>">Sửa</a>
                                        <form class="inline" method="post" action="?act=admin-products"
                                              onsubmit="return confirm('Bạn có chắc muốn xóa sản phẩm này?');">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="operation" value="delete">
                                            <input type="hidden" name="id" value="<?= (int) $product['id'] ?>">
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
