<?php
// ============================================================
// TaskFlow – Profile Controller
// ============================================================

class ProfileController {
    private User     $userModel;
    private Category $categoryModel;
    private Task     $taskModel;

    public function __construct() {
        requireLogin();
        $this->userModel      = new User();
        $this->categoryModel  = new Category();
        $this->taskModel      = new Task();
    }

    public function show(): void {
        $userId     = SessionManager::getUserId();
        $user       = $this->userModel->findById($userId);
        $stats      = $this->taskModel->getStats($userId);
        $categories = $this->categoryModel->getByUser($userId);
        $flash      = [
            'success' => SessionManager::getFlash('success'),
            'error'   => SessionManager::getFlash('error'),
        ];
        require APP_PATH . '/Views/profile/index.php';
    }

    public function update(): void {
        verifyCSRF();
        $userId = SessionManager::getUserId();
        $name   = sanitize($_POST['name']  ?? '');
        $email  = sanitize($_POST['email'] ?? '');
        $bio    = sanitize($_POST['bio']   ?? '');

        if (strlen($name) < 2) {
            SessionManager::flash('error', 'Name must be at least 2 characters.');
            redirect('/profile');
        }
        $result = $this->userModel->updateProfile($userId, $name, $email, $bio);
        SessionManager::flash($result['success'] ? 'success' : 'error', $result['message']);
        redirect('/profile');
    }

    public function uploadAvatar(): void {
        verifyCSRF();
        $userId = SessionManager::getUserId();

        if (empty($_FILES['avatar']['tmp_name'])) {
            SessionManager::flash('error', 'No file selected.');
            redirect('/profile');
        }

        $file     = $_FILES['avatar'];
        $finfo    = new finfo(FILEINFO_MIME_TYPE);
        $mimeType = $finfo->file($file['tmp_name']);

        if (!in_array($mimeType, ALLOWED_IMAGE_TYPES)) {
            SessionManager::flash('error', 'Invalid file type. Only JPG, PNG, GIF, WebP allowed.');
            redirect('/profile');
        }
        if ($file['size'] > MAX_UPLOAD_SIZE) {
            SessionManager::flash('error', 'File is too large. Maximum size is 5MB.');
            redirect('/profile');
        }

        $ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = 'avatar_' . $userId . '_' . bin2hex(random_bytes(8)) . '.' . strtolower($ext);
        $dest     = UPLOAD_PATH . '/' . $filename;

        if (!is_dir(UPLOAD_PATH)) {
            mkdir(UPLOAD_PATH, 0755, true);
        }

        // Delete old avatar
        $currentUser = $this->userModel->findById($userId);
        if ($currentUser['avatar'] && file_exists(PUBLIC_PATH . '/uploads/profiles/' . $currentUser['avatar'])) {
            @unlink(PUBLIC_PATH . '/uploads/profiles/' . $currentUser['avatar']);
        }

        if (move_uploaded_file($file['tmp_name'], $dest)) {
            $this->userModel->updateAvatar($userId, $filename);
            SessionManager::flash('success', 'Profile picture updated successfully!');
        } else {
            SessionManager::flash('error', 'Failed to upload file. Please try again.');
        }
        redirect('/profile');
    }

    public function changePassword(): void {
        verifyCSRF();
        $userId  = SessionManager::getUserId();
        $current = $_POST['current_password'] ?? '';
        $new     = $_POST['new_password']     ?? '';
        $confirm = $_POST['confirm_password'] ?? '';

        if (strlen($new) < 8) {
            SessionManager::flash('error', 'New password must be at least 8 characters.');
            redirect('/profile');
        }
        if ($new !== $confirm) {
            SessionManager::flash('error', 'New passwords do not match.');
            redirect('/profile');
        }
        $result = $this->userModel->changePassword($userId, $current, $new);
        SessionManager::flash($result['success'] ? 'success' : 'error', $result['message']);
        redirect('/profile');
    }
}
