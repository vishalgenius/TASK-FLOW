<?php
// ============================================================
// TaskFlow – Front Controller (index.php)
// ============================================================

define('ROOT_PATH', __DIR__);

// Load config & helpers
require_once ROOT_PATH . '/config/config.php';
require_once ROOT_PATH . '/config/database.php';
require_once ROOT_PATH . '/config/session.php';

// ── Helper Functions ─────────────────────────────────────────

function sanitize(string $s): string {
    return htmlspecialchars(strip_tags(trim($s)), ENT_QUOTES, 'UTF-8');
}

function redirect(string $path): void {
    header('Location: ' . APP_URL . $path);
    exit;
}

function requireLogin(): void {
    if (!SessionManager::isLoggedIn()) {
        SessionManager::flash('error', 'Please log in to continue.');
        redirect('/login');
    }
}

function verifyCSRF(): void {
    $token = $_POST['csrf_token'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!SessionManager::verifyCsrfToken($token)) {
        http_response_code(403);
        die('CSRF token mismatch. Please refresh and try again.');
    }
}

// ── Start Session & Remember Me ───────────────────────────────
SessionManager::start();

// Load models & controllers
require_once ROOT_PATH . '/app/Models/User.php';
require_once ROOT_PATH . '/app/Models/Task.php';
require_once ROOT_PATH . '/app/Models/Category.php';
require_once ROOT_PATH . '/app/Controllers/AuthController.php';
require_once ROOT_PATH . '/app/Controllers/DashboardController.php';
require_once ROOT_PATH . '/app/Controllers/TaskController.php';
require_once ROOT_PATH . '/app/Controllers/ProfileController.php';

// Auto-login via Remember Me
$auth = new AuthController();
$auth->checkRememberMe();

// ── Router ────────────────────────────────────────────────────
$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$uri    = rtrim(str_replace('/taskflow', '', $uri), '/') ?: '/';
$method = $_SERVER['REQUEST_METHOD'];

// Security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');

switch (true) {

    // ── Root ──────────────────────────────────────────────────
    case $uri === '/':
        SessionManager::isLoggedIn() ? redirect('/dashboard') : redirect('/login');
        break;

    // ── Auth ──────────────────────────────────────────────────
    case $uri === '/login':
        $method === 'POST' ? $auth->processLogin() : $auth->showLogin();
        break;

    case $uri === '/register':
        $method === 'POST' ? $auth->processRegister() : $auth->showRegister();
        break;

    case $uri === '/forgot-password':
        $method === 'POST' ? $auth->processForgotPassword() : $auth->showForgotPassword();
        break;

    case $uri === '/reset-password':
        $method === 'POST' ? $auth->processResetPassword() : $auth->showResetPassword();
        break;

    case $uri === '/logout':
        $auth->logout();
        break;

    // ── Dashboard ─────────────────────────────────────────────
    case $uri === '/dashboard':
        (new DashboardController())->index();
        break;

    case $uri === '/calendar':
        (new DashboardController())->calendar();
        break;

    // ── Tasks ─────────────────────────────────────────────────
    case $uri === '/tasks':
        (new TaskController())->index();
        break;

    // ── Profile ───────────────────────────────────────────────
    case $uri === '/profile':
        $method === 'POST' ? (new ProfileController())->update() : (new ProfileController())->show();
        break;

    case $uri === '/profile/update':
        (new ProfileController())->update();
        break;

    case $uri === '/profile/avatar':
        (new ProfileController())->uploadAvatar();
        break;

    case $uri === '/profile/password':
        (new ProfileController())->changePassword();
        break;

    // ── 404 ───────────────────────────────────────────────────
    default:
        http_response_code(404);
        echo '<!DOCTYPE html><html><head><title>404 | TaskFlow</title>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@700;800&display=swap" rel="stylesheet">
        <style>body{font-family:Inter,sans-serif;display:flex;flex-direction:column;align-items:center;justify-content:center;min-height:100vh;background:#0f172a;color:#e2e8f0;text-align:center;margin:0;}
        h1{font-size:6rem;font-weight:800;background:linear-gradient(135deg,#6366f1,#8b5cf6);-webkit-background-clip:text;-webkit-text-fill-color:transparent;margin:0;}
        p{color:#94a3b8;margin:12px 0 24px;}
        a{background:linear-gradient(135deg,#6366f1,#8b5cf6);color:#fff;padding:12px 28px;border-radius:12px;text-decoration:none;font-weight:600;}
        </style></head><body>
        <h1>404</h1><p>The page you\'re looking for doesn\'t exist.</p>
        <a href="' . APP_URL . '/dashboard">Back to Dashboard</a>
        </body></html>';
        break;
}
