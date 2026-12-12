<?php

class AuthController
{
    private AuthModel $authModel;

    public function __construct()
    {
        $this->authModel = new AuthModel();
    }

    public function login(): void
    {
        if (isset($_SESSION['user'])) {
            header('Location: ' . ($_SESSION['user']['role'] === 'admin' ? '?act=/' : '?act=user'));
            exit;
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrfToken();

            $email = trim(is_string($_POST['email'] ?? null) ? $_POST['email'] : '');
            $password = is_string($_POST['password'] ?? null) ? $_POST['password'] : '';
            $user = $this->authModel->findByEmail($email);

            if ($user && $user['status'] === 'active' && password_verify($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'full_name' => $user['full_name'],
                    'email' => $user['email'],
                    'role' => $user['role'],
                ];
                unset($_SESSION['csrf_token']);

                header('Location: ' . ($user['role'] === 'admin' ? '?act=/' : '?act=user'));
                exit;
            }

            $error = 'Email hoặc mật khẩu không đúng, hoặc tài khoản đã bị khóa.';
        }

        $csrfToken = csrfToken();
        require './views/login.php';
    }

    public function logout(): void
    {
        verifyCsrfToken();
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
        header('Location: ?act=login');
        exit;
    }

    public function adminDashboard(): void
    {
        requireRole('admin');
        $user = $_SESSION['user'];
        $productModel = new ProductModel();
        $error = '';
        $editingCategory = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrfToken();
            $operation = is_string($_POST['operation'] ?? null) ? $_POST['operation'] : '';

            if ($operation === 'delete') {
                $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, [
                    'options' => ['min_range' => 1],
                ]);

                if ($id === false) {
                    $error = 'Danh mục không hợp lệ.';
                } elseif (!($category = $productModel->findCategoryById((int) $id))) {
                    $error = 'Không tìm thấy danh mục cần xóa.';
                } else {
                    if ($productModel->deleteCategory((int) $id)) {
                        if (!empty($category['image_path'])) {
                            deleteFile($category['image_path']);
                        }
                    } else {
                        $error = 'Không tìm thấy danh mục cần xóa.';
                    }
                }
            } elseif ($operation === 'create' || $operation === 'update') {
                $name = trim(is_string($_POST['name'] ?? null) ? $_POST['name'] : '');
                $status = is_string($_POST['status'] ?? null) ? $_POST['status'] : '';
                $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, [
                    'options' => ['min_range' => 1],
                ]);
                $existingCategory = $operation === 'update' && $id !== false
                    ? $productModel->findCategoryById((int) $id)
                    : null;

                if ($name === '' || preg_match('/^.{1,100}$/u', $name) !== 1) {
                    $error = 'Tên danh mục phải có từ 1 đến 100 ký tự.';
                } elseif (!in_array($status, ['active', 'inactive'], true)) {
                    $error = 'Trạng thái danh mục không hợp lệ.';
                } elseif ($operation === 'update' && $id === false) {
                    $error = 'Danh mục không hợp lệ.';
                } elseif ($operation === 'update' && !$existingCategory) {
                    $error = 'Không tìm thấy danh mục cần sửa.';
                } elseif ($productModel->categoryNameExists(
                    $name,
                    $operation === 'update' ? (int) $id : null
                )) {
                    $error = 'Tên danh mục đã tồn tại.';
                } else {
                    $newImagePath = null;
                    $saved = false;
                    try {
                        $imageFile = $_FILES['image'] ?? ['error' => UPLOAD_ERR_NO_FILE];
                        if (!is_array($imageFile)) {
                            throw new RuntimeException('Tệp ảnh không hợp lệ.');
                        }
                        $newImagePath = uploadCategoryImage($imageFile);

                        if ($operation === 'create') {
                            $productModel->createCategory($name, $status, $newImagePath);
                        } else {
                            $productModel->updateCategory((int) $id, $name, $status, $newImagePath);
                        }
                        $saved = true;
                    } catch (RuntimeException $exception) {
                        $error = $exception->getMessage();
                    } catch (PDOException $exception) {
                        if ($exception->getCode() === '23000') {
                            $error = 'Tên danh mục đã tồn tại.';
                        } else {
                            throw $exception;
                        }
                    } finally {
                        if (!$saved && $newImagePath !== null) {
                            deleteFile($newImagePath);
                        }
                    }
                    if ($saved && $operation === 'update' && $newImagePath !== null && !empty($existingCategory['image_path'])) {
                        deleteFile($existingCategory['image_path']);
                    }
                }
            } else {
                $error = 'Thao tác không hợp lệ.';
            }

            if ($error === '') {
                header('Location: ?act=admin');
                exit;
            }
        } elseif (isset($_GET['edit'])) {
            $id = filter_var($_GET['edit'], FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 1],
            ]);
            if ($id === false) {
                $error = 'Danh mục không hợp lệ.';
            } else {
                $editingCategory = $productModel->findCategoryById((int) $id);
                if (!$editingCategory) {
                    $error = 'Không tìm thấy danh mục cần sửa.';
                }
            }
        }

        $categories = $productModel->getCategoriesForAdmin();
        $csrfToken = csrfToken();
        require './views/admin.php';
    }

    public function userDashboard(): void
    {
        requireRole('user');
        $user = $_SESSION['user'];
        $productModel = new ProductModel();
        $categories = $productModel->getAllCategories();
        $categoryInput = is_string($_GET['category'] ?? null) ? $_GET['category'] : '';
        $selectedCategoryId = null;
        foreach ($categories as $category) {
            if ((string) $category['id'] === $categoryInput) {
                $selectedCategoryId = (int) $category['id'];
                break;
            }
        }
        $searchKeyword = trim(is_string($_GET['q'] ?? null) ? $_GET['q'] : '');
        $searchKeyword = mb_substr($searchKeyword, 0, 100);
        $products = $productModel->getAllProduct($searchKeyword, $selectedCategoryId);
        $cartItems = is_array($_SESSION['cart'] ?? null) ? $_SESSION['cart'] : [];
        $cartCount = array_sum($cartItems);
        require './views/user.php';
    }

    public function adminOrders(): void
    {
        requireRole('admin');

        $user = $_SESSION['user'];
        $orders = (new OrderModel())->getOrdersForAdmin();
        $csrfToken = csrfToken();
        require './views/admin_orders.php';
    }
}
