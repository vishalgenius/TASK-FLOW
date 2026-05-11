<?php $pageTitle = 'Reset Password'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | TaskFlow</title>
    <link rel="icon" href="<?= APP_URL ?>/public/images/favicon.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= APP_URL ?>/public/css/auth.css" rel="stylesheet">
</head>
<body class="auth-body">

<div class="auth-bg">
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>
</div>

<div class="auth-container auth-container-sm">
    <div class="auth-form-panel" style="flex:1">
        <div class="auth-card animate__animated animate__fadeIn" style="max-width:480px;margin:auto">
            <div class="text-center mb-4">
                <div class="brand-logo-sm mx-auto mb-3">
                    <i class="bi bi-shield-lock-fill"></i>
                </div>
                <h1 class="auth-card-title">Set New Password</h1>
                <p class="text-muted">Enter a strong new password for your account.</p>
            </div>

            <?php if (!empty($flash['error'])): ?>
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?= $flash['error'] ?>
            </div>
            <?php endif; ?>

            <form method="POST" action="<?= APP_URL ?>/reset-password" id="resetForm">
                <input type="hidden" name="csrf_token" value="<?= SessionManager::getCsrfToken() ?>">
                <input type="hidden" name="token" value="<?= htmlspecialchars($token ?? '') ?>">

                <div class="form-floating-group">
                    <div class="input-wrap">
                        <i class="bi bi-lock input-icon"></i>
                        <input type="password" class="form-control auth-input" id="newPassword" name="password"
                               placeholder="New Password" required minlength="8">
                        <label for="newPassword">New Password</label>
                        <button type="button" class="toggle-password" data-target="newPassword">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <div class="form-floating-group">
                    <div class="input-wrap">
                        <i class="bi bi-lock-fill input-icon"></i>
                        <input type="password" class="form-control auth-input" id="confirmNew" name="confirm_password"
                               placeholder="Confirm New Password" required>
                        <label for="confirmNew">Confirm New Password</label>
                        <button type="button" class="toggle-password" data-target="confirmNew">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <div class="field-feedback" id="confirmFeedback"></div>
                </div>

                <button type="submit" class="btn-auth" id="resetBtn">
                    <span class="btn-text"><i class="bi bi-check-circle me-2"></i>Reset Password</span>
                    <span class="btn-loader d-none"><span class="spinner-border spinner-border-sm"></span></span>
                </button>
            </form>

            <div class="text-center mt-4">
                <a href="<?= APP_URL ?>/login" class="back-link">
                    <i class="bi bi-arrow-left me-1"></i>Back to Login
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.querySelectorAll('.toggle-password').forEach(btn => {
    btn.addEventListener('click', () => {
        const input = document.getElementById(btn.dataset.target);
        const icon  = btn.querySelector('i');
        input.type  = input.type === 'password' ? 'text' : 'password';
        icon.className = input.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
    });
});
document.getElementById('confirmNew').addEventListener('input', function() {
    const pwd = document.getElementById('newPassword').value;
    const fb  = document.getElementById('confirmFeedback');
    if (this.value && this.value !== pwd) {
        fb.textContent = '⚠ Passwords do not match';
        fb.className   = 'field-feedback text-danger';
    } else if (this.value === pwd) {
        fb.textContent = '✓ Passwords match';
        fb.className   = 'field-feedback text-success';
    } else {
        fb.textContent = '';
    }
});
document.getElementById('resetForm').addEventListener('submit', function() {
    const btn = document.getElementById('resetBtn');
    btn.querySelector('.btn-text').textContent = 'Resetting…';
    btn.querySelector('.btn-loader').classList.remove('d-none');
    btn.disabled = true;
});
</script>
</body>
</html>
