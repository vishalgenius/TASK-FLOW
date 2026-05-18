<?php
// ============================================================
// TaskFlow – Category Model
// ============================================================

class Category {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    public function getByUser(int $userId): array {
        $stmt = $this->db->prepare("
            SELECT c.*, COUNT(t.id) AS task_count
            FROM categories c
            LEFT JOIN tasks t ON t.category_id = c.id
            WHERE c.user_id = :uid
            GROUP BY c.id
            ORDER BY c.name ASC
        ");
        $stmt->execute([':uid' => $userId]);
        return $stmt->fetchAll();
    }

    public function findById(int $id, int $userId): array|false {
        $stmt = $this->db->prepare(
            "SELECT * FROM categories WHERE id=:id AND user_id=:uid LIMIT 1"
        );
        $stmt->execute([':id' => $id, ':uid' => $userId]);
        return $stmt->fetch();
    }

    public function create(int $userId, string $name, string $color, string $icon): array|false {
        $stmt = $this->db->prepare(
            "INSERT INTO categories (user_id, name, color, icon) VALUES (:uid, :name, :color, :icon)"
        );
        $stmt->execute([':uid' => $userId, ':name' => $name, ':color' => $color, ':icon' => $icon]);
        return $this->findById((int)$this->db->lastInsertId(), $userId);
    }

    public function update(int $id, int $userId, string $name, string $color, string $icon): bool {
        $stmt = $this->db->prepare(
            "UPDATE categories SET name=:name, color=:color, icon=:icon WHERE id=:id AND user_id=:uid"
        );
        return $stmt->execute([':name' => $name, ':color' => $color, ':icon' => $icon, ':id' => $id, ':uid' => $userId]);
    }

    public function delete(int $id, int $userId): bool {
        $stmt = $this->db->prepare("DELETE FROM categories WHERE id=:id AND user_id=:uid");
        return $stmt->execute([':id' => $id, ':uid' => $userId]);
    }
}
