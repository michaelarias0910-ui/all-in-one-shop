<?php
class Cart {
    private $conn;
    private $table = "cart";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getItems($userId) {
        $stmt = $this->conn->prepare("SELECT c.*, p.name, p.price 
                                      FROM {$this->table} c 
                                      JOIN products p ON c.product_id=p.id 
                                      WHERE c.user_id=:uid");
        $stmt->bindParam(":uid", $userId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function add($userId, $productId, $qty) {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (user_id, product_id, quantity) VALUES (:uid, :pid, :qty)");
        return $stmt->execute([":uid" => $userId, ":pid" => $productId, ":qty" => $qty]);
    }

    public function update($id, $qty) {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET quantity=:qty WHERE id=:id");
        return $stmt->execute([":qty" => $qty, ":id" => $id]);
    }

    public function remove($id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id=:id");
        return $stmt->execute([":id" => $id]);
    }

    public function clear($userId) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE user_id=:uid");
        return $stmt->execute([":uid" => $userId]);
    }
}
