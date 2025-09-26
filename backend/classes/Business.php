<?php
class Business {
    private $conn;
    private $table = "businesses";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table}");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function apply($userId, $name, $docs) {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (user_id, name, documents, status, created_at) VALUES (:uid, :name, :docs, 'pending', NOW())");
        return $stmt->execute([":uid" => $userId, ":name" => $name, ":docs" => $docs]);
    }

    public function approve($id) {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET status='approved' WHERE id=:id");
        return $stmt->execute([":id" => $id]);
    }

    public function statistics($businessId) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) as products, SUM(orders.total) as revenue 
                                      FROM products 
                                      LEFT JOIN orders ON products.id=orders.product_id 
                                      WHERE products.business_id=:bid");
        $stmt->bindParam(":bid", $businessId);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
