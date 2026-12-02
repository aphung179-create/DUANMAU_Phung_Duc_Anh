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
        require './views/admin.php';
    }

    public function userDashboard(): void
    {
        requireRole('user');
        $user = $_SESSION['user'];
        require './views/user.php';
    }
}
