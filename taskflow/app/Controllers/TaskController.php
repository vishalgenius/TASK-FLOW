<?php
// ============================================================
// TaskFlow – Task Controller
// ============================================================

class TaskController {
    private Task     $taskModel;
    private Category $categoryModel;

    public function __construct() {
        requireLogin();
        $this->taskModel     = new Task();
        $this->categoryModel = new Category();
    }

    public function index(): void {
        $userId     = SessionManager::getUserId();
        $categories = $this->categoryModel->getByUser($userId);
        $filters    = [
            'status'      => sanitize($_GET['status']      ?? ''),
            'priority'    => sanitize($_GET['priority']    ?? ''),
            'category_id' => (int)($_GET['category_id']   ?? 0),
            'search'      => sanitize($_GET['search']      ?? ''),
            'due_filter'  => sanitize($_GET['due_filter']  ?? ''),
            'sort'        => sanitize($_GET['sort']        ?? 'sort_order'),
        ];
        $tasks = $this->taskModel->getAll($userId, $filters);
        $stats = $this->taskModel->getStats($userId);
        require APP_PATH . '/Views/tasks/index.php';
    }
}
