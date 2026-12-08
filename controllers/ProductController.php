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
}
