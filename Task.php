<?php
// ============================================================
// TaskFlow – Task Model
// ============================================================

class Task {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    // ── Create ─────────────────────────────────────────────────
    public function create(int $userId, array $data): array {
        $maxOrder = $this->getMaxSortOrder($userId);
        $stmt = $this->db->prepare("
            INSERT INTO tasks (user_id, category_id, title, description, priority, status, due_date, due_time, sort_order)
            VALUES (:uid, :cat, :title, :desc, :priority, :status, :due_date, :due_time, :sort_order)
        ");
        $stmt->execute([
            ':uid'        => $userId,
            ':cat'        => $data['category_id'] ?: null,
            ':title'      => $data['title'],
            ':desc'       => $data['description'] ?? null,
            ':priority'   => $data['priority'] ?? 'medium',
            ':status'     => $data['status'] ?? 'pending',
            ':due_date'   => $data['due_date'] ?: null,
            ':due_time'   => $data['due_time'] ?: null,
            ':sort_order' => $maxOrder + 1,
        ]);
        return $this->findById((int)$this->db->lastInsertId(), $userId);
    }

    // ── Read ───────────────────────────────────────────────────
    public function findById(int $id, int $userId): array|false {
        $stmt = $this->db->prepare("
            SELECT t.*, c.name AS category_name, c.color AS category_color, c.icon AS category_icon
            FROM tasks t
            LEFT JOIN categories c ON t.category_id = c.id
            WHERE t.id=:id AND t.user_id=:uid
            LIMIT 1
        ");
        $stmt->execute([':id' => $id, ':uid' => $userId]);
        return $stmt->fetch();
    }

    public function getAll(int $userId, array $filters = []): array {
        $where  = ['t.user_id = :uid'];
        $params = [':uid' => $userId];

        if (!empty($filters['status'])) {
            $where[] = 't.status = :status';
            $params[':status'] = $filters['status'];
        }
        if (!empty($filters['priority'])) {
            $where[] = 't.priority = :priority';
            $params[':priority'] = $filters['priority'];
        }
        if (!empty($filters['category_id'])) {
            $where[] = 't.category_id = :cat_id';
            $params[':cat_id'] = (int)$filters['category_id'];
        }
        if (!empty($filters['search'])) {
            $where[] = '(t.title LIKE :search OR t.description LIKE :search)';
            $params[':search'] = '%' . $filters['search'] . '%';
        }
        if (!empty($filters['due_filter'])) {
            switch ($filters['due_filter']) {
                case 'today':
                    $where[] = 't.due_date = CURDATE()'; break;
                case 'week':
                    $where[] = 't.due_date BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)'; break;
                case 'overdue':
                    $where[] = "t.due_date < CURDATE() AND t.status != 'completed'"; break;
            }
        }

        $sortMap = [
            'date_asc'      => 't.created_at ASC',
            'date_desc'     => 't.created_at DESC',
            'priority_high' => "FIELD(t.priority,'high','medium','low')",
            'priority_low'  => "FIELD(t.priority,'low','medium','high')",
            'due_date'      => 't.due_date ASC',
            'title'         => 't.title ASC',
            'sort_order'    => 't.sort_order ASC',
        ];
        $orderBy = $sortMap[$filters['sort'] ?? 'sort_order'];

        $sql = "
            SELECT t.*, c.name AS category_name, c.color AS category_color, c.icon AS category_icon
            FROM tasks t
            LEFT JOIN categories c ON t.category_id = c.id
            WHERE " . implode(' AND ', $where) . "
            ORDER BY {$orderBy}
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getStats(int $userId): array {
        $stmt = $this->db->prepare("
            SELECT
              COUNT(*) AS total,
              SUM(status='completed') AS completed,
              SUM(status='pending') AS pending,
              SUM(status='in_progress') AS in_progress,
              SUM(status!='completed' AND due_date < CURDATE()) AS overdue
            FROM tasks WHERE user_id=:uid
        ");
        $stmt->execute([':uid' => $userId]);
        return $stmt->fetch();
    }

    public function getForCalendar(int $userId): array {
        $stmt = $this->db->prepare("
            SELECT id, title, due_date, due_time, priority, status,
                   c.color AS category_color
            FROM tasks t
            LEFT JOIN categories c ON t.category_id = c.id
            WHERE t.user_id=:uid AND t.due_date IS NOT NULL
        ");
        $stmt->execute([':uid' => $userId]);
        return $stmt->fetchAll();
    }

    public function getDueToday(int $userId): array {
        $stmt = $this->db->prepare("
            SELECT * FROM tasks
            WHERE user_id=:uid AND due_date=CURDATE() AND status!='completed'
            ORDER BY due_time ASC
        ");
        $stmt->execute([':uid' => $userId]);
        return $stmt->fetchAll();
    }

    public function getOverdue(int $userId): array {
        $stmt = $this->db->prepare("
            SELECT * FROM tasks
            WHERE user_id=:uid AND due_date < CURDATE() AND status!='completed'
            ORDER BY due_date ASC
        ");
        $stmt->execute([':uid' => $userId]);
        return $stmt->fetchAll();
    }

    public function getRecentActivity(int $userId, int $limit = 5): array {
        $stmt = $this->db->prepare("
            SELECT * FROM tasks
            WHERE user_id=:uid
            ORDER BY updated_at DESC
            LIMIT :lim
        ");
        $stmt->bindValue(':uid', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':lim', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getCategoryBreakdown(int $userId): array {
        $stmt = $this->db->prepare("
            SELECT c.name, c.color,
                   COUNT(t.id) AS total,
                   SUM(t.status='completed') AS completed
            FROM categories c
            LEFT JOIN tasks t ON t.category_id = c.id AND t.user_id = c.user_id
            WHERE c.user_id=:uid
            GROUP BY c.id
        ");
        $stmt->execute([':uid' => $userId]);
        return $stmt->fetchAll();
    }

    // ── Update ─────────────────────────────────────────────────
    public function update(int $id, int $userId, array $data): array|false {
        $stmt = $this->db->prepare("
            UPDATE tasks SET
              category_id=:cat, title=:title, description=:desc,
              priority=:priority, status=:status,
              due_date=:due_date, due_time=:due_time
            WHERE id=:id AND user_id=:uid
        ");
        $stmt->execute([
            ':cat'      => $data['category_id'] ?: null,
            ':title'    => $data['title'],
            ':desc'     => $data['description'] ?? null,
            ':priority' => $data['priority'] ?? 'medium',
            ':status'   => $data['status'] ?? 'pending',
            ':due_date' => $data['due_date'] ?: null,
            ':due_time' => $data['due_time'] ?: null,
            ':id'       => $id,
            ':uid'      => $userId,
        ]);
        return $this->findById($id, $userId);
    }

    public function updateStatus(int $id, int $userId, string $status): bool {
        $stmt = $this->db->prepare(
            "UPDATE tasks SET status=:status WHERE id=:id AND user_id=:uid"
        );
        return $stmt->execute([':status' => $status, ':id' => $id, ':uid' => $userId]);
    }

    public function updateSortOrder(int $userId, array $orderedIds): bool {
        $stmt = $this->db->prepare(
            "UPDATE tasks SET sort_order=:order WHERE id=:id AND user_id=:uid"
        );
        foreach ($orderedIds as $pos => $taskId) {
            $stmt->execute([':order' => $pos, ':id' => (int)$taskId, ':uid' => $userId]);
        }
        return true;
    }

    // ── Delete ─────────────────────────────────────────────────
    public function delete(int $id, int $userId): bool {
        $stmt = $this->db->prepare("DELETE FROM tasks WHERE id=:id AND user_id=:uid");
        return $stmt->execute([':id' => $id, ':uid' => $userId]);
    }

    // ── Helpers ────────────────────────────────────────────────
    private function getMaxSortOrder(int $userId): int {
        $stmt = $this->db->prepare("SELECT MAX(sort_order) FROM tasks WHERE user_id=:uid");
        $stmt->execute([':uid' => $userId]);
        return (int)$stmt->fetchColumn();
    }
}
