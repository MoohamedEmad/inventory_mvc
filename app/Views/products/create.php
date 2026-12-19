<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة منتج</title>
    <style>
    body { font-family: Arial, sans-serif; max-width: 850px; margin: 30px auto; padding: 0 15px; background: #f9fafb; color: #111827; }
    nav a { text-decoration: none; font-weight: bold; color: #2563eb; margin-left: 10px; }
    form { background: #ffffff; padding: 20px; border: 1px solid #e5e7eb; border-radius: 8px; margin-bottom: 25px; }
    input, select { width: 100%; max-width: 400px; padding: 8px; margin-top: 4px; border: 1px solid #cbd5e1; border-radius: 5px; }
    button { background: #2563eb; color: #fff; border: none; padding: 10px 18px; border-radius: 5px; cursor: pointer; font-weight: bold; }
    button:hover { background: #1d4ed8; }
    table { width: 100%; border-collapse: collapse; background: #ffffff; }
    th, td { border: 1px solid #e5e7eb; padding: 10px; text-align: right; }
    th { background: #f1f5f9; }
</style>
</head>
<body>
    <nav>
        <a href="index.php?page=users">إضافة مستخدم</a> |
        <a href="index.php?page=products">إضافة منتج</a>
    </nav>
    <hr>

    <h2>إضافة منتج جديد</h2>

    <?php if (!empty($message)): ?>
        <p style="color: green;"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <p style="color: red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <label>رمز المنتج (SKU):</label><br>
        <input type="text" name="sku" required><br><br>

        <label>اسم المنتج:</label><br>
        <input type="text" name="name" required><br><br>

        <label>التصنيف:</label><br>
        <input type="text" name="category" required><br><br>

        <label>الكمية:</label><br>
        <input type="number" name="quantity" value="0" min="0" required><br><br>

        <label>نقطة إعادة الطلب:</label><br>
        <input type="number" name="reorder_point" value="10" min="0" required><br><br>

        <label>تكلفة الوحدة:</label><br>
        <input type="number" step="0.01" name="unit_cost" value="0.00" min="0" required><br><br>

        <label>سعر البيع:</label><br>
        <input type="number" step="0.01" name="selling_price" value="0.00" min="0" required><br><br>

        <button type="submit">حفظ المنتج</button>
    </form>

    <h3>المنتجات المضافة</h3>
    <table border="1" cellpadding="6">
        <tr>
            <th>#</th>
            <th>SKU</th>
            <th>الاسم</th>
            <th>التصنيف</th>
            <th>الكمية</th>
            <th>نقطة إعادة الطلب</th>
            <th>التكلفة</th>
            <th>السعر</th>
        </tr>
        <?php foreach ($products as $p): ?>
            <tr>
                <td><?= (int) $p['id'] ?></td>
                <td><?= htmlspecialchars($p['sku']) ?></td>
                <td><?= htmlspecialchars($p['name']) ?></td>
                <td><?= htmlspecialchars($p['category']) ?></td>
                <td><?= (int) $p['quantity'] ?></td>
                <td><?= (int) $p['reorder_point'] ?></td>
                <td><?= htmlspecialchars($p['unit_cost']) ?></td>
                <td><?= htmlspecialchars($p['selling_price']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>