<?php
require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../Models/UserModel.php';

class AuthController
{
    private UserModel $userModel;

    public function __construct()
    {
        $db = Database::getInstance()->getConnection();
        $this->userModel = new UserModel($db);
    }

    public function login(): void
    {
        $error = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($email === '' || $password === '') {
                $error = 'يرجى إدخال البريد الإلكتروني وكلمة المرور.';
            } else {
                $user = $this->userModel->authenticate($email, $password);
                if ($user) {
                    $_SESSION['user'] = $user;
                    header('Location: index.php?page=products');
                    exit;
                }
                $error = 'بيانات الدخول غير صحيحة.';
            }
        }

        require_once __DIR__ . '/../Views/auth/login.php';
    }

    public function logout(): void
    {
        unset($_SESSION['user']);
        session_destroy();
        header('Location: index.php?page=login');
        exit;
    }
}