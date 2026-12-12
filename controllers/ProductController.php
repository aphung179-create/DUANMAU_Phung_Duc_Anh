<?php
class ProductController
{
    public $modelProduct;

    public function __construct()
    {
        $this->modelProduct = new ProductModel();
    }

    public function Home(): void
    {
        requireLogin();

        if ($_SESSION['user']['role'] === 'user') {
            header('Location: ?act=user');
            exit;
        }

        $title = 'Trang chủ quản trị';
        $thoiTiet = 'Chào mừng bạn đến với hệ thống quản lý cửa hàng.';
        $user = $_SESSION['user'];
        require_once './views/trangchu.php';
    }

    public function adminProducts(): void
    {
        requireRole('admin');

        $error = '';
        $editingProduct = null;
        $productId = null;
        $productModel = new ProductModel();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrfToken();

            $operation = is_string($_POST['operation'] ?? null) ? $_POST['operation'] : '';
            $productId = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 1],
            ]);

            if ($operation === 'delete') {
                $existingProduct = $productId === false
                    ? null
                    : $productModel->findProductById((int) $productId);

                if ($productId === false) {
                    $error = 'Sản phẩm không hợp lệ.';
                } elseif (!$existingProduct) {
                    $error = 'Không tìm thấy sản phẩm cần xóa.';
                } elseif (!$productModel->deleteProduct((int) $productId)) {
                    $error = 'Không tìm thấy sản phẩm cần xóa.';
                } else {
                    deleteProductImage($existingProduct['image_path']);
                }
            } elseif ($operation === 'create' || $operation === 'update') {
                $name = trim(is_string($_POST['name'] ?? null) ? $_POST['name'] : '');
                $priceInput = trim(is_string($_POST['price'] ?? null) ? $_POST['price'] : '');
                $stock = filter_var($_POST['stock'] ?? null, FILTER_VALIDATE_INT, [
                    'options' => ['min_range' => 0, 'max_range' => 4294967295],
                ]);
                $categoryInput = is_string($_POST['category_id'] ?? null) ? $_POST['category_id'] : '';
                $status = is_string($_POST['status'] ?? null) ? $_POST['status'] : '';
                $categoryId = null;
                $existingProduct = $operation === 'update' && $productId !== false
                    ? $productModel->findProductById((int) $productId)
                    : null;
                $editingProduct = $existingProduct;

                if ($operation === 'update' && $productId === false) {
                    $error = 'Sản phẩm không hợp lệ.';
                } elseif ($operation === 'update' && !$existingProduct) {
                    $error = 'Không tìm thấy sản phẩm cần sửa.';
                } elseif ($name === '' || preg_match('/^.{1,150}$/u', $name) !== 1) {
                    $error = 'Tên sản phẩm phải có từ 1 đến 150 ký tự.';
                } elseif (preg_match('/^\d{1,10}(\.\d{1,2})?$/D', $priceInput) !== 1) {
                    $error = 'Giá phải là số dương, tối đa 2 chữ số thập phân.';
                } elseif ($stock === false) {
                    $error = 'Số lượng phải là số nguyên không âm.';
                } elseif (!in_array($status, ['active', 'inactive'], true)) {
                    $error = 'Trạng thái sản phẩm không hợp lệ.';
                } elseif ($categoryInput !== '' && (
                    ($categoryId = filter_var($categoryInput, FILTER_VALIDATE_INT, [
                        'options' => ['min_range' => 1],
                    ])) === false
                    || !$productModel->findCategoryById((int) $categoryId)
                )) {
                    $error = 'Danh mục sản phẩm không hợp lệ.';
                } else {
                    $price = (float) $priceInput;
                    $newImagePath = null;
                    $saved = false;

                    try {
                        $imageFile = $_FILES['image'] ?? ['error' => UPLOAD_ERR_NO_FILE];
                        if (!is_array($imageFile)) {
                            throw new RuntimeException('Tệp ảnh không hợp lệ.');
                        }
                        $newImagePath = uploadProductImage($imageFile);

                        if ($operation === 'create') {
                            $productModel->createProduct($name, $price, (int) $stock, $categoryId, $status, $newImagePath);
                        } else {
                            $productModel->updateProduct(
                                (int) $productId,
                                $name,
                                $price,
                                (int) $stock,
                                $categoryId,
                                $status,
                                $newImagePath
                            );
                        }
                        $saved = true;
                    } catch (PDOException $exception) {
                        throw $exception;
                    } catch (RuntimeException $exception) {
                        $error = $exception->getMessage();
                    } finally {
                        if (!$saved) {
                            deleteProductImage($newImagePath);
                        }
                    }

                    if ($saved && $operation === 'update' && $newImagePath !== null) {
                        deleteProductImage($existingProduct['image_path']);
                    }
                }
            } else {
                $error = 'Thao tác không hợp lệ.';
            }

            if ($error === '') {
                header('Location: ?act=admin-products');
                exit;
            }
        } elseif (isset($_GET['edit'])) {
            $productId = filter_var($_GET['edit'], FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 1],
            ]);

            if ($productId === false) {
                $error = 'Sản phẩm không hợp lệ.';
            } else {
                $editingProduct = $productModel->findProductById((int) $productId);
                if (!$editingProduct) {
                    $error = 'Không tìm thấy sản phẩm cần sửa.';
                }
            }
        }

        $user = $_SESSION['user'];
        $products = $productModel->getProductsForAdmin();
        $categories = $productModel->getProductCategories();
        $csrfToken = csrfToken();
        require './views/admin_products.php';
    }

    public function cart(): void
    {
        requireRole('user');

        if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
            $_SESSION['cart'] = [];
        }

        $productModel = new ProductModel();
        $orderModel = new OrderModel();
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrfToken();

            $operation = is_string($_POST['operation'] ?? null) ? $_POST['operation'] : '';
            if ($operation === 'checkout') {
                try {
                    $orderId = $orderModel->createOrder((int) $_SESSION['user']['id'], $_SESSION['cart']);
                    $_SESSION['cart'] = [];
                    $_SESSION['cart_message'] = 'Đặt hàng thành công. Mã đơn hàng: #' . $orderId;
                    header('Location: ?act=cart');
                    exit;
                } catch (PDOException $exception) {
                    throw $exception;
                } catch (RuntimeException $exception) {
                    $error = $exception->getMessage();
                }
            } else {
                $productId = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, [
                    'options' => ['min_range' => 1],
                ]);

                if ($productId === false) {
                    $error = 'Sản phẩm không hợp lệ.';
                } elseif ($operation === 'remove') {
                    unset($_SESSION['cart'][$productId]);
                } else {
                    $product = $productModel->findActiveProductById((int) $productId);

                    if (!$product) {
                        $error = 'Sản phẩm không còn được bán.';
                    } elseif ($operation === 'add') {
                        $currentQuantity = (int) ($_SESSION['cart'][$productId] ?? 0);

                        if ((int) $product['stock'] < 1) {
                            $error = 'Sản phẩm hiện đã hết hàng.';
                        } elseif ($currentQuantity + 1 > (int) $product['stock']) {
                            $error = 'Số lượng trong giỏ đã đạt mức tồn kho.';
                        } else {
                            $_SESSION['cart'][$productId] = $currentQuantity + 1;
                            $_SESSION['cart_message'] = 'Đã thêm sản phẩm vào giỏ hàng.';
                        }
                    } elseif ($operation === 'update') {
                        $quantity = filter_var($_POST['quantity'] ?? null, FILTER_VALIDATE_INT, [
                            'options' => ['min_range' => 1],
                        ]);

                        if ($quantity === false) {
                            $error = 'Số lượng phải lớn hơn 0.';
                        } elseif ($quantity > (int) $product['stock']) {
                            $error = 'Số lượng vượt quá tồn kho.';
                        } else {
                            $_SESSION['cart'][$productId] = $quantity;
                        }
                    } else {
                        $error = 'Thao tác giỏ hàng không hợp lệ.';
                    }
                }

                if ($error === '') {
                    header('Location: ?act=cart');
                    exit;
                }
            }
        }

        $cartItems = [];
        $total = 0;
        $canCheckout = $_SESSION['cart'] !== [];
        foreach ($_SESSION['cart'] as $productId => $quantity) {
            $product = $productModel->findProductById((int) $productId);
            if (!$product) {
                unset($_SESSION['cart'][$productId]);
                $canCheckout = false;
                continue;
            }

            $quantity = (int) $quantity;
            $available = $product['status'] === 'active'
                && (int) $product['stock'] > 0
                && $quantity <= (int) $product['stock'];
            $lineTotal = $available ? (float) $product['price'] * $quantity : 0;

            $cartItems[] = [
                'product' => $product,
                'quantity' => $quantity,
                'available' => $available,
                'line_total' => $lineTotal,
            ];
            if (!$available) {
                $canCheckout = false;
            }
            $total += $lineTotal;
        }

        $user = $_SESSION['user'];
        $message = is_string($_SESSION['cart_message'] ?? null) ? $_SESSION['cart_message'] : '';
        unset($_SESSION['cart_message']);
        $csrfToken = csrfToken();
        require './views/cart.php';
    }
}
