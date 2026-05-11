<?php
// ============================================================
// TaskFlow – Auth Controller
// ============================================================

class AuthController {
    private User $userModel;

    public function __construct() {
        $this->userModel = new User();
    }

    // ── Login ─────────────────────────────────────────────────
    public function showLogin(): void {
        if (SessionManager::isLoggedIn()) {
            redirect('/dashboard');
        }
        $flash = [
            'error'   => SessionManager::getFlash('error'),
            'success' => SessionManager::getFlash('success'),
        ];
        require APP_PATH . '/Views/auth/login.php';
    }

    public function processLogin(): void {
        verifyCSRF();

        $email    = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $remember = isset($_POST['remember_me']);

        $errors = [];
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
        if (empty($password))                           $errors[] = 'Password is required.';

        if (!empty($errors)) {
            SessionManager::flash('error', implode('<br>', $errors));
            redirect('/login');
        }

        $result = $this->userModel->login($email, $password);
        if (!$result['success']) {
            SessionManager::flash('error', $result['message']);
            redirect('/login');
        }

        $user = $result['user'];
        SessionManager::setUser($user);

        if ($remember) {
            $token = $this->userModel->setRememberToken($user['id']);
            setcookie('remember_token', $token, [
                'expires'  => time() + (REMEMBER_ME_DAYS * 24 * 3600),
                'path'     => '/',
                'httponly' => true,
                'samesite' => 'Strict',
            ]);
        }
        redirect('/dashboard');
    }

    // ── Register ──────────────────────────────────────────────
    public function showRegister(): void {
        if (SessionManager::isLoggedIn()) redirect('/dashboard');
        $flash = [
            'error'   => SessionManager::getFlash('error'),
            'success' => SessionManager::getFlash('success'),
        ];
        require APP_PATH . '/Views/auth/register.php';
    }

    public function processRegister(): void {
        verifyCSRF();

        $name     = sanitize($_POST['name'] ?? '');
        $email    = sanitize($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm_password'] ?? '';

        $errors = [];
        if (strlen($name) < 2)                              $errors[] = 'Name must be at least 2 characters.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL))     $errors[] = 'Valid email is required.';
        if (strlen($password) < 8)                          $errors[] = 'Password must be at least 8 characters.';
        if ($password !== $confirm)                         $errors[] = 'Passwords do not match.';

        if (!empty($errors)) {
            SessionManager::flash('error', implode('<br>', $errors));
            redirect('/register');
        }

        $result = $this->userModel->register($name, $email, $password);
        if (!$result['success']) {
            SessionManager::flash('error', $result['message']);
            redirect('/register');
        }

        SessionManager::flash('success', 'Account created! Please log in.');
        redirect('/login');
    }

    // ── Forgot Password ───────────────────────────────────────
    public function showForgotPassword(): void {
        if (SessionManager::isLoggedIn()) redirect('/dashboard');
        $flash = [
            'error'      => SessionManager::getFlash('error'),
            'success'    => SessionManager::getFlash('success'),
            'reset_link' => SessionManager::getFlash('reset_link'),
        ];
        require APP_PATH . '/Views/auth/forgot_password.php';
    }

    public function processForgotPassword(): void {
        verifyCSRF();
        $email = sanitize($_POST['email'] ?? '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            SessionManager::flash('error', 'Please enter a valid email address.');
            redirect('/forgot-password');
        }

        $result = $this->userModel->createPasswordReset($email);

        // Always show success to prevent email enumeration
        if ($result) {
            $resetLink = APP_URL . '/reset-password?token=' . $result['token'];

            if (MAIL_ENABLED) {
                $this->sendResetEmail($result['user']['email'], $result['user']['name'], $resetLink);
                SessionManager::flash('success', 'Password reset link has been sent to your email.');
            } else {
                // Dev mode: show link directly
                SessionManager::flash('success', 'Reset link generated (dev mode).');
                SessionManager::flash('reset_link', $resetLink);
            }
        } else {
            SessionManager::flash('success', 'If that email exists, a reset link has been sent.');
        }
        redirect('/forgot-password');
    }

    // ── Reset Password ────────────────────────────────────────
    public function showResetPassword(): void {
        $token = sanitize($_GET['token'] ?? '');
        $flash = ['error' => SessionManager::getFlash('error')];
        if (!$token || !$this->userModel->validateResetToken($token)) {
            SessionManager::flash('error', 'Invalid or expired reset link.');
            redirect('/forgot-password');
        }
        require APP_PATH . '/Views/auth/reset_password.php';
    }

    public function processResetPassword(): void {
        verifyCSRF();
        $token    = sanitize($_POST['token'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm_password'] ?? '';

        $errors = [];
        if (strlen($password) < 8)    $errors[] = 'Password must be at least 8 characters.';
        if ($password !== $confirm)   $errors[] = 'Passwords do not match.';

        if (!empty($errors)) {
            SessionManager::flash('error', implode('<br>', $errors));
            redirect('/reset-password?token=' . urlencode($token));
        }

        if ($this->userModel->resetPassword($token, $password)) {
            SessionManager::flash('success', 'Password reset successfully! Please log in.');
            redirect('/login');
        }
        SessionManager::flash('error', 'Invalid or expired reset link.');
        redirect('/forgot-password');
    }

    // ── Logout ────────────────────────────────────────────────
    public function logout(): void {
        $userId = SessionManager::getUserId();
        if ($userId) {
            $this->userModel->clearRememberToken($userId);
        }
        if (isset($_COOKIE['remember_token'])) {
            setcookie('remember_token', '', time() - 3600, '/', '', false, true);
        }
        SessionManager::destroy();
        redirect('/login');
    }

    // ── Remember Me Auto-login ────────────────────────────────
    public function checkRememberMe(): void {
        if (!SessionManager::isLoggedIn() && isset($_COOKIE['remember_token'])) {
            $user = $this->userModel->findByRememberToken($_COOKIE['remember_token']);
            if ($user) {
                SessionManager::setUser($user);
            }
        }
    }

    // ── Private Helpers ───────────────────────────────────────
    private function sendResetEmail(string $email, string $name, string $link): void {
        // PHPMailer integration point — configure SMTP in config.php
        $subject = APP_NAME . ' – Password Reset Request';
        $body    = "Hi {$name},\n\nClick the link below to reset your password:\n{$link}\n\nThis link expires in " . RESET_TOKEN_EXPIRY . " minutes.\n\nIf you didn't request this, ignore this email.";
        @mail($email, $subject, $body, "From: " . MAIL_FROM_EMAIL);
    }
}
