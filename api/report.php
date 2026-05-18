<?php
// ============================================================
// TaskFlow – Report API (PDF data source)
// ============================================================

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/config/session.php';
require_once dirname(__DIR__) . '/app/Models/Task.php';
require_once dirname(__DIR__) . '/app/Models/Category.php';
require_once dirname(__DIR__) . '/app/Models/User.php';

SessionManager::start();
header('Content-Type: application/json');

if (!SessionManager::isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$userId        = SessionManager::getUserId();
$taskModel     = new Task();
$categoryModel = new Category();
$userModel     = new User();

$user       = $userModel->findById($userId);
$stats      = $taskModel->getStats($userId);
$allTasks   = $taskModel->getAll($userId, []);
$categories = $categoryModel->getByUser($userId);
$breakdown  = $taskModel->getCategoryBreakdown($userId);

echo json_encode([
    'success'    => true,
    'user'       => [
        'name'       => $user['name'],
        'email'      => $user['email'],
        'member_since'=> date('M d, Y', strtotime($user['created_at'])),
    ],
    'generated_at' => date('M d, Y \a\t h:i A'),
    'stats'      => $stats,
    'tasks'      => $allTasks,
    'categories' => $categories,
    'breakdown'  => $breakdown,
]);
