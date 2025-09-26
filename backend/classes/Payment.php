<?php
class Payment {
    private $conn;
    private $table = "payments";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function process($orderId, $method, $amount) {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (order_id, method, amount, status, created_at) VALUES (:oid, :method, :amount, 'pending', NOW())");
        return $stmt->execute([":oid" => $orderId, ":method" => $method, ":amount" => $amount]);
    }

    public function verify($paymentId) {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET status='verified' WHERE id=:id");
        return $stmt->execute([":id" => $paymentId]);
    }

    public function refund($paymentId) {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET status='refunded' WHERE id=:id");
        return $stmt->execute([":id" => $paymentId]);
    }

    public function getMethods() {
        return ["GCash", "PayPal", "Maya", "COD"];
    }
}
