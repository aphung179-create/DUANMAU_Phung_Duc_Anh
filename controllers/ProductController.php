<?php
// có class chứa các function thực thi xử lý logic 
class ProductController
{
    public $modelProduct;

    public function __construct()
    {
        $this->modelProduct = new ProductModel();
    }

    public function Home()
    {
        requireLogin();
        if ($_SESSION['user']['role'] === 'user') {
            header('Location: ?act=user');
            exit;
        }

        $title = "Đây là trang chủ nhé hahaa";
        $thoiTiet = "Hôm nay trời có vẻ là mưa";
        $user = $_SESSION['user'];
        require_once './views/trangchu.php';
    }
}
