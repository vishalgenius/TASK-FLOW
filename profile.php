<?php
// ============================================================
// TaskFlow – Profile API
// ============================================================

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/config/session.php';
require_once dirname(__DIR__) . '/app/Models/User.php';

SessionManager::start();
header('Content-Type: application/json');

if (!SessionManager::isLoggedIn()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

$userId    = SessionManager::getUserId();
$action    = $_GET['action'] ?? '';
$userModel = new User();

function sanitize(string $s): string {
    return htmlspecialchars(strip_tags(trim($s)), ENT_QUOTES, 'UTF-8');
}

try {
    switch ($action) {
        case 'toggle_theme':
            $theme = sanitize($_POST['theme'] ?? 'light');
            if (!in_array($theme, ['light', 'dark'])) {
                echo json_encode(['success' => false]);
                break;
            }
            $userModel->updateTheme($userId, $theme);
            echo json_encode(['success' => true, 'theme' => $theme]);
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Unknown action']);
    }
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Error']);
}
