<?php 
// Require toàn bộ các file khai báo môi trường, thực thi,...(không require view)

// Require file Common
require_once './commons/env.php'; // Khai báo biến môi trường
require_once './commons/function.php'; // Hàm hỗ trợ

session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
]);
session_start();

// Require toàn bộ file Controllers
require_once './controllers/ProductController.php';
require_once './controllers/AuthController.php';

// Require toàn bộ file Models
require_once './models/ProductModel.php';
require_once './models/OrderModel.php';
require_once './models/AuthModel.php';

// Route
$act = $_GET['act'] ?? '/';


// Để bảo bảo tính chất chỉ gọi 1 hàm Controller để xử lý request thì mình sử dụng match

match ($act) {
    // Trang chủ
    '/' => (new ProductController())->Home(),
    'login' => (new AuthController())->login(),
    'logout' => (new AuthController())->logout(),
    'admin' => (new AuthController())->adminDashboard(),
    'admin-products' => (new ProductController())->adminProducts(),
    'admin-orders' => (new AuthController())->adminOrders(),
    'cart' => (new ProductController())->cart(),
    'user' => (new AuthController())->userDashboard(),
    default => http_response_code(404),

};