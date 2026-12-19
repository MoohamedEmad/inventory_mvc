<?php
class UserModel
{
    private mysqli $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }
//تضيف القيم الى قاعدة البيانات وترجع يا ترو يا فولس
    public function create(string $fullName, string $email, string $password, string $role = 'Inventory Manager'): bool
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare(
            'INSERT INTO users (full_name, email, password_hash, role) VALUES (?, ?, ?, ?)'
        );
        if (!$stmt) {
            return false;
        }
        $stmt->bind_param('ssss', $fullName, $email, $hash, $role);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
// دالة تتحقق من الايميل والباسورد المدخل بلمخزن في قاعدة البيانات واذا وجد ترجعو بمصفوفة اسمها يوزر
    public function authenticate(string $email, string $password): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT id, full_name, email, password_hash, role FROM users WHERE email = ? LIMIT 1'
        );
        if (!$stmt) {
            return null;
        }
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result ? $result->fetch_assoc() : null;
        $stmt->close();

        if ($user && password_verify($password, $user['password_hash'])) {
            unset($user['password_hash']);
            return $user;
        }
        return null;
    }

    public function getAll(): array
    {
        $res = $this->db->query('SELECT id, full_name, email, role, created_at FROM users ORDER BY id DESC');
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }
}