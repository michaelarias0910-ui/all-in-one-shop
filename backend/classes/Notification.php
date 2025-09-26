<?php
class Notification {
    private $conn;
    private $table = "notifications";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll($userId) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE user_id=:uid ORDER BY created_at DESC");
        $stmt->bindParam(":uid", $userId);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function send($userId, $message) {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (user_id, message, status, created_at) VALUES (:uid, :msg, 'unread', NOW())");
        return $stmt->execute([":uid" => $userId, ":msg" => $message]);
    }

    public function markRead($id) {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET status='read' WHERE id=:id");
        return $stmt->execute([":id" => $id]);
    }
}
