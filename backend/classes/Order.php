<?php
class Order {
    private $conn;
    private $table = "orders";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getUserOrders($userId) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE user_id = :uid ORDER BY created_at DESC");
        $stmt->bindParam(":uid", $userId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($userId, $total, $status = "pending") {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (user_id, total, status, created_at) VALUES (:uid, :total, :status, NOW())");
        return $stmt->execute([
            ":uid" => $userId,
            ":total" => $total,
            ":status" => $status
        ]);
    }

    public function updateStatus($id, $status) {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET status=:status WHERE id=:id");
        return $stmt->execute([":status" => $status, ":id" => $id]);
    }

    public function cancel($id) {
        return $this->updateStatus($id, "cancelled");
    }
}
