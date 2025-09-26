<?php
class Investment {
    private $conn;
    private $table = "investments";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll() {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table}");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($investorId, $businessId, $amount) {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (investor_id, business_id, amount, created_at) VALUES (:iid, :bid, :amount, NOW())");
        return $stmt->execute([":iid" => $investorId, ":bid" => $businessId, ":amount" => $amount]);
    }

    public function update($id, $amount) {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET amount=:amount WHERE id=:id");
        return $stmt->execute([":amount" => $amount, ":id" => $id]);
    }

    public function returns($id) {
        $stmt = $this->conn->prepare("SELECT * FROM returns WHERE investment_id=:id");
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
