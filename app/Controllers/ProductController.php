<?php
/**
 * File: app/Controllers/ProductController.php
 * Purpose: Handles Add Product use case.
 */

require_once __DIR__ . '/../../core/Database.php';
require_once __DIR__ . '/../Models/ProductModel.php';

class ProductController
{
    private ProductModel $productModel;

    public function __construct()
    {
        $db = Database::getInstance()->getConnection();
        $this->productModel = new ProductModel($db);
    }
// لما يضغط على زر الاضافة بعد ادخالالبيانات بنضف الحقول من الفراغات ونرسل الكود الى المودل تاع المنتج  
    public function index(): void
    {
        $message = '';
        $error   = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'sku'           => trim($_POST['sku'] ?? ''),
                'name'          => trim($_POST['name'] ?? ''),
                'category'      => trim($_POST['category'] ?? ''),
                'quantity'      => $_POST['quantity'] ?? 0,
                'reorder_point' => $_POST['reorder_point'] ?? 10,
                'unit_cost'     => $_POST['unit_cost'] ?? 0,
                'selling_price' => $_POST['selling_price'] ?? 0,
            ];

            if ($data['sku'] === '' || $data['name'] === '' || $data['category'] === '') {
                $error = 'يرجى إدخال رمز المنتج، الاسم، والتصنيف.';
            } elseif ($this->productModel->create($data)) {
                $message = 'تمت إضافة المنتج بنجاح.';
            } else {
                $error = 'تعذر إضافة المنتج ';
            }
        }

        $products = $this->productModel->getAll();
        require_once __DIR__ . '/../Views/products/create.php';
    }
}