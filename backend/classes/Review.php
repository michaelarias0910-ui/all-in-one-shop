<?php
class Review {
    private $conn;
    private $table = "reviews";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll($productId) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE product_id=:pid");
        $stmt->bindParam(":pid", $productId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($userId, $productId, $rating, $comment) {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (user_id, product_id, rating, comment, created_at) VALUES (:uid, :pid, :rating, :comment, NOW())");
        return $stmt->execute([":uid" => $userId, ":pid" => $productId, ":rating" => $rating, ":comment" => $comment]);
    }

    public function update($id, $rating, $comment) {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET rating=:rating, comment=:comment WHERE id=:id");
        return $stmt->execute([":rating" => $rating, ":comment" => $comment, ":id" => $id]);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id=:id");
        return $stmt->execute([":id" => $id]);
    }
}
