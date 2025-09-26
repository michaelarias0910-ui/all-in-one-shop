<?php
class Delivery {
    private $conn;
    private $table = "deliveries";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function assign($orderId, $riderId) {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (order_id, rider_id, status, assigned_at) VALUES (:oid, :rid, 'assigned', NOW())");
        return $stmt->execute([":oid" => $orderId, ":rid" => $riderId]);
    }

    public function updateStatus($id, $status) {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET status=:status WHERE id=:id");
        return $stmt->execute([":status" => $status, ":id" => $id]);
    }

    public function track($orderId) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE order_id=:oid LIMIT 1");
        $stmt->bindParam(":oid", $orderId);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
