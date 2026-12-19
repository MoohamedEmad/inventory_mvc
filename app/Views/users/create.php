<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>إضافة مستخدم</title>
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

    <h2>إضافة مستخدم جديد</h2>

    <?php if (!empty($message)): ?>
        <p style="color: green;"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>
    <?php if (!empty($error)): ?>
        <p style="color: red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <label>الاسم الكامل:</label><br>
        <input type="text" name="full_name" required><br><br>

        <label>البريد الإلكتروني:</label><br>
        <input type="email" name="email" required><br><br>

        <label>كلمة المرور:</label><br>
        <input type="password" name="password" required><br><br>

        <label>الدور الوظيفي:</label><br>
        <select name="role">
            <option value="Inventory Manager">Inventory Manager</option>
            <option value="Admin">Admin</option>
            <option value="Purchasing Staff">Purchasing Staff</option>
            <option value="Accountant">Accountant</option>
        </select><br><br>

        <button type="submit">حفظ المستخدم</button>
    </form>

    <h3>المستخدمون المسجلون</h3>
    <table border="1" cellpadding="6">
        <tr>
            <th>#</th>
            <th>الاسم</th>
            <th>البريد</th>
            <th>الدور</th>
        </tr>
        <?php foreach ($users as $u): ?>
            <tr>
                <td><?= (int) $u['id'] ?></td>
                <td><?= htmlspecialchars($u['full_name']) ?></td>
                <td><?= htmlspecialchars($u['email']) ?></td>
                <td><?= htmlspecialchars($u['role']) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>