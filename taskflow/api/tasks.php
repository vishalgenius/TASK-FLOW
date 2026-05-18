<?php
// ============================================================
// TaskFlow – Tasks API (AJAX Endpoints)
// ============================================================

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/config/session.php';
require_once dirname(__DIR__) . '/app/Models/Task.php';
require_once dirname(__DIR__) . '/app/Models/Category.php';

SessionManager::start();
header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');

// Auth check
if (!SessionManager::isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$userId    = SessionManager::getUserId();
$method    = $_SERVER['REQUEST_METHOD'];
$action    = sanitize($_GET['action'] ?? '');
$taskModel = new Task();

// Helper functions (inline for API)
function sanitize(string $s): string {
    return htmlspecialchars(strip_tags(trim($s)), ENT_QUOTES, 'UTF-8');
}

function getBody(): array {
    $raw = file_get_contents('php://input');
    return json_decode($raw, true) ?? $_POST;
}

function verifyCsrf(array $data): void {
    $token = $data['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!SessionManager::verifyCsrfToken($token)) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'CSRF token mismatch']);
        exit;
    }
}

try {
    switch ($action) {

        // GET /api/tasks.php?action=list
        case 'list':
            $filters = [
                'status'      => sanitize($_GET['status']      ?? ''),
                'priority'    => sanitize($_GET['priority']    ?? ''),
                'category_id' => (int)($_GET['category_id']   ?? 0),
                'search'      => sanitize($_GET['search']      ?? ''),
                'due_filter'  => sanitize($_GET['due_filter']  ?? ''),
                'sort'        => sanitize($_GET['sort']        ?? 'sort_order'),
            ];
            $tasks = $taskModel->getAll($userId, $filters);
            echo json_encode(['success' => true, 'tasks' => $tasks, 'count' => count($tasks)]);
            break;

        // POST /api/tasks.php?action=create
        case 'create':
            $data = getBody();
            verifyCsrf($data);
            if (empty(trim($data['title'] ?? ''))) {
                echo json_encode(['success' => false, 'message' => 'Task title is required.']);
                break;
            }
            $task = $taskModel->create($userId, $data);
            echo json_encode(['success' => true, 'task' => $task, 'message' => 'Task created successfully!']);
            break;

        // POST /api/tasks.php?action=update
        case 'update':
            $data = getBody();
            verifyCsrf($data);
            $id = (int)($data['id'] ?? 0);
            if (!$id || empty(trim($data['title'] ?? ''))) {
                echo json_encode(['success' => false, 'message' => 'Invalid task data.']);
                break;
            }
            $task = $taskModel->update($id, $userId, $data);
            if ($task) {
                echo json_encode(['success' => true, 'task' => $task, 'message' => 'Task updated!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Task not found.']);
            }
            break;

        // POST /api/tasks.php?action=delete
        case 'delete':
            $data = getBody();
            verifyCsrf($data);
            $id = (int)($data['id'] ?? 0);
            if ($taskModel->delete($id, $userId)) {
                echo json_encode(['success' => true, 'message' => 'Task deleted!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to delete task.']);
            }
            break;

        // POST /api/tasks.php?action=toggle_status
        case 'toggle_status':
            $data   = getBody();
            verifyCsrf($data);
            $id     = (int)($data['id'] ?? 0);
            $status = sanitize($data['status'] ?? 'pending');
            if (!in_array($status, ['pending', 'in_progress', 'completed'])) {
                echo json_encode(['success' => false, 'message' => 'Invalid status.']);
                break;
            }
            $taskModel->updateStatus($id, $userId, $status);
            $stats = $taskModel->getStats($userId);
            echo json_encode(['success' => true, 'stats' => $stats, 'message' => 'Status updated!']);
            break;

        // POST /api/tasks.php?action=reorder
        case 'reorder':
            $data = getBody();
            verifyCsrf($data);
            $ids = array_map('intval', $data['ids'] ?? []);
            $taskModel->updateSortOrder($userId, $ids);
            echo json_encode(['success' => true]);
            break;

        // GET /api/tasks.php?action=stats
        case 'stats':
            $stats = $taskModel->getStats($userId);
            echo json_encode(['success' => true, 'stats' => $stats]);
            break;

        // GET /api/tasks.php?action=calendar
        case 'calendar':
            $events = $taskModel->getForCalendar($userId);
            $formatted = array_map(function ($t) {
                $color = match($t['priority']) {
                    'high'   => '#ef4444',
                    'medium' => '#f59e0b',
                    default  => '#10b981',
                };
                if ($t['status'] === 'completed') $color = '#6b7280';
                $date = $t['due_date'];
                if ($t['due_time']) $date .= 'T' . $t['due_time'];
                return [
                    'id'              => $t['id'],
                    'title'           => $t['title'],
                    'start'           => $date,
                    'backgroundColor' => $t['category_color'] ?? $color,
                    'borderColor'     => $t['category_color'] ?? $color,
                    'textColor'       => '#fff',
                    'extendedProps'   => [
                        'priority' => $t['priority'],
                        'status'   => $t['status'],
                    ],
                ];
            }, $events);
            echo json_encode($formatted);
            break;

        // GET /api/tasks.php?action=notifications
        case 'notifications':
            $dueToday = $taskModel->getDueToday($userId);
            $overdue  = $taskModel->getOverdue($userId);
            $notifs   = [];
            foreach ($overdue as $t) {
                $notifs[] = ['type' => 'danger', 'message' => "Overdue: {$t['title']}", 'task_id' => $t['id']];
            }
            foreach ($dueToday as $t) {
                $notifs[] = ['type' => 'warning', 'message' => "Due today: {$t['title']}", 'task_id' => $t['id']];
            }
            echo json_encode(['success' => true, 'notifications' => $notifs, 'count' => count($notifs)]);
            break;

        default:
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Unknown action.']);
    }
} catch (Exception $e) {
    http_response_code(500);
    $msg = APP_ENV === 'development' ? $e->getMessage() : 'An error occurred.';
    echo json_encode(['success' => false, 'message' => $msg]);
}
