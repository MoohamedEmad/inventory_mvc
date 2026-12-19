<?php
/**
 * File: app/Models/ProductModel.php
 * Purpose: Handles adding and listing products using MySQLi.
 */

class ProductModel
{
    private mysqli $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    /**
     * Inserts a new product into the products table.
     */
    public function create(array $data): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO products (sku, name, category, quantity, reorder_point, unit_cost, selling_price)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        if (!$stmt) {
            return false;
        }

        $sku          = $data['sku'];
        $name         = $data['name'];
        $category     = $data['category'];
        $quantity     = (int) $data['quantity'];
        $reorderPoint = (int) $data['reorder_point'];
        $unitCost     = (float) $data['unit_cost'];
        $sellingPrice = (float) $data['selling_price'];
// ربط المتغيرت بعد تحويلها لنوع المناسب ودمجهم مكان علامة الاستفهام 
        $stmt->bind_param('sssiidd', $sku, $name, $category, $quantity, $reorderPoint, $unitCost, $sellingPrice);
        //لتنفيذ الاستعلام 
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    /**
     * Fetches all products for display.
     */
    public function getAll(): array
    {
        $res = $this->db->query('SELECT * FROM products ORDER BY id DESC');
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }
}