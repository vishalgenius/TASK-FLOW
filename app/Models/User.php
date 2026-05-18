<?php
// ============================================================
// TaskFlow – User Model
// ============================================================

class User {
    private PDO $db;

    public function __construct() {
        $this->db = Database::getInstance();
    }

    // ── Registration ─────────────────────────────────────────
    public function register(string $name, string $email, string $password): array {
        if ($this->findByEmail($email)) {
            return ['success' => false, 'message' => 'Email is already registered.'];
        }
        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        $stmt = $this->db->prepare(
            "INSERT INTO users (name, email, password) VALUES (:name, :email, :password)"
        );
        $stmt->execute([':name' => $name, ':email' => $email, ':password' => $hash]);
        $userId = (int)$this->db->lastInsertId();

        // Create default categories for new user
        $this->createDefaultCategories($userId);

        return ['success' => true, 'user_id' => $userId];
    }

    private function createDefaultCategories(int $userId): void {
        $defaults = [
            ['Work',     '#6366f1', 'bi-briefcase'],
            ['Personal', '#10b981', 'bi-person'],
            ['Shopping', '#f59e0b', 'bi-cart'],
            ['Health',   '#ef4444', 'bi-heart-pulse'],
            ['Learning', '#8b5cf6', 'bi-book'],
        ];
        $stmt = $this->db->prepare(
            "INSERT INTO categories (user_id, name, color, icon) VALUES (:uid, :name, :color, :icon)"
        );
        foreach ($defaults as [$name, $color, $icon]) {
            $stmt->execute([':uid' => $userId, ':name' => $name, ':color' => $color, ':icon' => $icon]);
        }
    }

    // ── Authentication ────────────────────────────────────────
    public function login(string $email, string $password): array {
        $user = $this->findByEmail($email);
        if (!$user) {
            return ['success' => false, 'message' => 'Invalid email or password.'];
        }
        if (!$user['is_active']) {
            return ['success' => false, 'message' => 'Your account has been deactivated.'];
        }
        // Lockout check
        if ($user['locked_until'] && new DateTime() < new DateTime($user['locked_until'])) {
            $remaining = (new DateTime($user['locked_until']))->diff(new DateTime())->i;
            return ['success' => false, 'message' => "Account locked. Try again in {$remaining} minutes."];
        }
        if (!password_verify($password, $user['password'])) {
            $this->incrementLoginAttempts($user['id'], $user['login_attempts']);
            return ['success' => false, 'message' => 'Invalid email or password.'];
        }
        // Success – reset attempts
        $this->db->prepare("UPDATE users SET login_attempts=0, locked_until=NULL, last_login=NOW() WHERE id=:id")
                 ->execute([':id' => $user['id']]);
        return ['success' => true, 'user' => $user];
    }

    private function incrementLoginAttempts(int $id, int $attempts): void {
        $attempts++;
        $lockUntil = null;
        if ($attempts >= MAX_LOGIN_ATTEMPTS) {
            $lockUntil = date('Y-m-d H:i:s', strtotime('+' . LOCKOUT_DURATION . ' minutes'));
        }
        $this->db->prepare("UPDATE users SET login_attempts=:att, locked_until=:lock WHERE id=:id")
                 ->execute([':att' => $attempts, ':lock' => $lockUntil, ':id' => $id]);
    }

    // ── Finders ───────────────────────────────────────────────
    public function findByEmail(string $email): array|false {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email=:email LIMIT 1");
        $stmt->execute([':email' => $email]);
        return $stmt->fetch();
    }

    public function findById(int $id): array|false {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id=:id LIMIT 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    // ── Remember Me ───────────────────────────────────────────
    public function setRememberToken(int $userId): string {
        $token = bin2hex(random_bytes(32));
        $this->db->prepare("UPDATE users SET remember_token=:token WHERE id=:id")
                 ->execute([':token' => hash('sha256', $token), ':id' => $userId]);
        return $token;
    }

    public function findByRememberToken(string $token): array|false {
        $hashed = hash('sha256', $token);
        $stmt = $this->db->prepare("SELECT * FROM users WHERE remember_token=:token AND is_active=1 LIMIT 1");
        $stmt->execute([':token' => $hashed]);
        return $stmt->fetch();
    }

    public function clearRememberToken(int $userId): void {
        $this->db->prepare("UPDATE users SET remember_token=NULL WHERE id=:id")
                 ->execute([':id' => $userId]);
    }

    // ── Password Reset ────────────────────────────────────────
    public function createPasswordReset(string $email): array|false {
        $user = $this->findByEmail($email);
        if (!$user) return false;

        $token   = bin2hex(random_bytes(32));
        $expires = date('Y-m-d H:i:s', strtotime('+' . RESET_TOKEN_EXPIRY . ' minutes'));

        // Invalidate old tokens
        $this->db->prepare("UPDATE password_resets SET used=1 WHERE email=:email")
                 ->execute([':email' => $email]);

        $this->db->prepare(
            "INSERT INTO password_resets (email, token, expires_at) VALUES (:email, :token, :expires)"
        )->execute([':email' => $email, ':token' => $token, ':expires' => $expires]);

        return ['token' => $token, 'user' => $user];
    }

    public function validateResetToken(string $token): array|false {
        $stmt = $this->db->prepare(
            "SELECT * FROM password_resets WHERE token=:token AND used=0 AND expires_at > NOW() LIMIT 1"
        );
        $stmt->execute([':token' => $token]);
        return $stmt->fetch();
    }

    public function resetPassword(string $token, string $newPassword): bool {
        $reset = $this->validateResetToken($token);
        if (!$reset) return false;

        $hash = password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 12]);
        $this->db->prepare("UPDATE users SET password=:pass WHERE email=:email")
                 ->execute([':pass' => $hash, ':email' => $reset['email']]);
        $this->db->prepare("UPDATE password_resets SET used=1 WHERE token=:token")
                 ->execute([':token' => $token]);
        return true;
    }

    // ── Profile Management ────────────────────────────────────
    public function updateProfile(int $id, string $name, string $email, ?string $bio): array {
        // Check email uniqueness
        $existing = $this->findByEmail($email);
        if ($existing && (int)$existing['id'] !== $id) {
            return ['success' => false, 'message' => 'Email is already in use by another account.'];
        }
        $this->db->prepare("UPDATE users SET name=:name, email=:email, bio=:bio WHERE id=:id")
                 ->execute([':name' => $name, ':email' => $email, ':bio' => $bio, ':id' => $id]);

        // Update session
        $_SESSION['user_name']  = $name;
        $_SESSION['user_email'] = $email;
        return ['success' => true, 'message' => 'Profile updated successfully.'];
    }

    public function updateAvatar(int $id, string $avatarPath): bool {
        $this->db->prepare("UPDATE users SET avatar=:avatar WHERE id=:id")
                 ->execute([':avatar' => $avatarPath, ':id' => $id]);
        $_SESSION['user_avatar'] = $avatarPath;
        return true;
    }

    public function updateTheme(int $id, string $theme): bool {
        $this->db->prepare("UPDATE users SET theme=:theme WHERE id=:id")
                 ->execute([':theme' => $theme, ':id' => $id]);
        $_SESSION['user_theme'] = $theme;
        return true;
    }

    public function changePassword(int $id, string $currentPassword, string $newPassword): array {
        $user = $this->findById($id);
        if (!$user || !password_verify($currentPassword, $user['password'])) {
            return ['success' => false, 'message' => 'Current password is incorrect.'];
        }
        $hash = password_hash($newPassword, PASSWORD_BCRYPT, ['cost' => 12]);
        $this->db->prepare("UPDATE users SET password=:pass WHERE id=:id")
                 ->execute([':pass' => $hash, ':id' => $id]);
        return ['success' => true, 'message' => 'Password changed successfully.'];
    }
}
