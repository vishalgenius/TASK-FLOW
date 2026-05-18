<?php
// ============================================================
// TaskFlow – Secure Session Management
// ============================================================

class SessionManager {

    public static function start(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_name(SESSION_NAME);
            session_set_cookie_params([
                'lifetime' => SESSION_LIFETIME,
                'path'     => '/',
                'domain'   => '',
                'secure'   => false, // set true on HTTPS
                'httponly' => true,
                'samesite' => 'Strict',
            ]);
            session_start();

            // Regenerate session ID periodically to prevent fixation
            if (!isset($_SESSION['last_regenerated'])) {
                session_regenerate_id(true);
                $_SESSION['last_regenerated'] = time();
            } elseif (time() - $_SESSION['last_regenerated'] > 1800) {
                session_regenerate_id(true);
                $_SESSION['last_regenerated'] = time();
            }

            // Generate CSRF token
            if (empty($_SESSION[CSRF_TOKEN_NAME])) {
                self::generateCsrfToken();
            }
        }
    }

    public static function generateCsrfToken(): string {
        $token = bin2hex(random_bytes(32));
        $_SESSION[CSRF_TOKEN_NAME] = $token;
        return $token;
    }

    public static function getCsrfToken(): string {
        if (empty($_SESSION[CSRF_TOKEN_NAME])) {
            return self::generateCsrfToken();
        }
        return $_SESSION[CSRF_TOKEN_NAME];
    }

    public static function verifyCsrfToken(string $token): bool {
        if (empty($_SESSION[CSRF_TOKEN_NAME])) return false;
        return hash_equals($_SESSION[CSRF_TOKEN_NAME], $token);
    }

    public static function setUser(array $user): void {
        $_SESSION['user_id']    = $user['id'];
        $_SESSION['user_name']  = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_avatar']= $user['avatar'];
        $_SESSION['user_theme'] = $user['theme'];
        $_SESSION['logged_in']  = true;
    }

    public static function isLoggedIn(): bool {
        return !empty($_SESSION['logged_in']) && !empty($_SESSION['user_id']);
    }

    public static function getUserId(): ?int {
        return self::isLoggedIn() ? (int)$_SESSION['user_id'] : null;
    }

    public static function get(string $key, mixed $default = null): mixed {
        return $_SESSION[$key] ?? $default;
    }

    public static function set(string $key, mixed $value): void {
        $_SESSION[$key] = $value;
    }

    public static function flash(string $key, mixed $value): void {
        $_SESSION['_flash'][$key] = $value;
    }

    public static function getFlash(string $key, mixed $default = null): mixed {
        $val = $_SESSION['_flash'][$key] ?? $default;
        unset($_SESSION['_flash'][$key]);
        return $val;
    }

    public static function destroy(): void {
        session_unset();
        session_destroy();
        if (isset($_COOKIE[SESSION_NAME])) {
            setcookie(SESSION_NAME, '', time() - 3600, '/');
        }
    }
}
