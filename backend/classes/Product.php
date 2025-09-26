<?php
class Product {
    private $conn;
    private $table = "products";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll($limit = 50) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} ORDER BY created_at DESC LIMIT :limit");
        $stmt->bindValue(":limit", $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id = :id LIMIT 1");
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function search($keyword) {
        $like = "%" . $keyword . "%";
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE name LIKE :keyword OR description LIKE :keyword");
        $stmt->bindParam(":keyword", $like);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($businessId, $name, $price, $stock, $category) {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (business_id, name, price, stock, category, created_at) VALUES (:business_id, :name, :price, :stock, :category, NOW())");
        return $stmt->execute([
            ":business_id" => $businessId,
            ":name" => $name,
            ":price" => $price,
            ":stock" => $stock,
            ":category" => $category
        ]);
    }

    public function update($id, $name, $price, $stock, $category) {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET name=:name, price=:price, stock=:stock, category=:category WHERE id=:id");
        return $stmt->execute([
            ":name" => $name,
            ":price" => $price,
            ":stock" => $stock,
            ":category" => $category,
            ":id" => $id
        ]);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id=:id");
        return $stmt->execute([":id" => $id]);
    }
}
