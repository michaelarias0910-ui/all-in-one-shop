<?php
class User {
    private $conn;
    private $table = "users";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function findByEmail($email) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE email = :email LIMIT 1");
        $stmt->bindParam(":email", $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function create($name, $email, $password, $role = "customer") {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (name, email, password, role, created_at) VALUES (:name, :email, :password, :role, NOW())");
        return $stmt->execute([
            ":name" => $name,
            ":email" => $email,
            ":password" => $hash,
            ":role" => $role
        ]);
    }

    public function updateProfile($id, $name, $email) {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET name = :name, email = :email WHERE id = :id");
        return $stmt->execute([":name" => $name, ":email" => $email, ":id" => $id]);
    }

    public function changePassword($id, $newPassword) {
        $hash = password_hash($newPassword, PASSWORD_BCRYPT);
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET password = :password WHERE id = :id");
        return $stmt->execute([":password" => $hash, ":id" => $id]);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute([":id" => $id]);
    }
}
