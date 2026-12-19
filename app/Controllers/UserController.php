<?php
/**
 * File: app/Controllers/UserController.php
 * Purpose: Handles Add User use case.
 */

require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../Models/UserModel.php';

class UserController
{
    private UserModel $userModel;

    public function __construct()
    {
        $db = Database::getInstance()->getConnection();
        $this->userModel = new UserModel($db);
    }
// لمتسجل دخول على صفحة المستخدمين و يضغط على زر الاضافة بعد ادخال البيانات بنضف الحقول من الفراغات ونرسل الكود الى المودل تاع المستخدم
    public function index(): void
    {
        $message = '';
        $error   = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fullName = trim($_POST['full_name'] ?? '');
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $role     = $_POST['role'] ?? 'Inventory Manager';

            if ($fullName === '' || $email === '' || $password === '') {
                $error = 'يرجى تعبئة جميع الحقول المطلوبة.';
            } elseif ($this->userModel->create($fullName, $email, $password, $role)) {
                $message = 'تمت إضافة المستخدم بنجاح.';
            } else {
                $error = 'تعذر إضافة المستخدم (قد يكون البريد الإلكتروني مستخدماً مسبقاً).';
            }
        }

        $users = $this->userModel->getAll();
        require_once __DIR__ . '/../Views/users/create.php';
    }
}