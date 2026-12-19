<?php

session_start();

$page = $_GET['page'] ?? 'login';

if ($page === 'logout') {
    require_once __DIR__ . '/../app/Controllers/AuthController.php';
    (new AuthController())->logout();
    exit;
}

if ($page === 'login') {
    require_once __DIR__ . '/../app/Controllers/AuthController.php';
    (new AuthController())->login();
    exit;
}

// إذا لم يكن مسجلاً الدخول، يوجه لصفحة تسجيل الدخول
if (empty($_SESSION['user'])) {
    header('Location: index.php?page=login');
    exit;
}

if ($page === 'users') {
    require_once __DIR__ . '/../app/Controllers/UserController.php';
    (new UserController())->index();
} else {
    require_once __DIR__ . '/../app/Controllers/ProductController.php';
    (new ProductController())->index();
}