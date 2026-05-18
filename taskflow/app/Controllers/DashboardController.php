<?php
// ============================================================
// TaskFlow – Dashboard Controller
// ============================================================

class DashboardController {
    private Task     $taskModel;
    private Category $categoryModel;

    public function __construct() {
        requireLogin();
        $this->taskModel     = new Task();
        $this->categoryModel = new Category();
    }

    public function index(): void {
        $userId     = SessionManager::getUserId();
        $stats      = $this->taskModel->getStats($userId);
        $categories = $this->categoryModel->getByUser($userId);
        $recent     = $this->taskModel->getRecentActivity($userId, 8);
        $dueToday   = $this->taskModel->getDueToday($userId);
        $overdue    = $this->taskModel->getOverdue($userId);
        $breakdown  = $this->taskModel->getCategoryBreakdown($userId);
        $flash      = [
            'success' => SessionManager::getFlash('success'),
            'error'   => SessionManager::getFlash('error'),
        ];
        require APP_PATH . '/Views/dashboard/index.php';
    }

    public function calendar(): void {
        $userId     = SessionManager::getUserId();
        $categories = $this->categoryModel->getByUser($userId);
        require APP_PATH . '/Views/dashboard/calendar.php';
    }
}
