<?php $pageTitle = 'Forgot Password'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | TaskFlow</title>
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
                    <i class="bi bi-lightning-charge-fill"></i>
                </div>
                <h1 class="auth-card-title">Forgot Password?</h1>
                <p class="text-muted">Enter your registered email and we'll send a reset link.</p>
            </div>

            <?php if (!empty($flash['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <?= $flash['error'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <?php if (!empty($flash['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle-fill me-2"></i>
                <?= $flash['success'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <?php if (!empty($flash['reset_link'])): ?>
            <div class="alert alert-info">
                <strong><i class="bi bi-info-circle me-2"></i>Dev Mode Reset Link:</strong><br>
                <a href="<?= htmlspecialchars($flash['reset_link']) ?>" class="word-break-all">
                    <?= htmlspecialchars($flash['reset_link']) ?>
                </a>
            </div>
            <?php endif; ?>

            <form method="POST" action="<?= APP_URL ?>/forgot-password" id="forgotForm">
                <input type="hidden" name="csrf_token" value="<?= SessionManager::getCsrfToken() ?>">
                <div class="form-floating-group">
                    <div class="input-wrap">
                        <i class="bi bi-envelope input-icon"></i>
                        <input type="email" class="form-control auth-input" id="email" name="email"
                               placeholder="Email Address" required>
                        <label for="email">Email Address</label>
                    </div>
                </div>
                <button type="submit" class="btn-auth" id="forgotBtn">
                    <span class="btn-text"><i class="bi bi-send me-2"></i>Send Reset Link</span>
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
document.getElementById('forgotForm').addEventListener('submit', function() {
    const btn = document.getElementById('forgotBtn');
    btn.querySelector('.btn-text').textContent = 'Sending…';
    btn.querySelector('.btn-loader').classList.remove('d-none');
    btn.disabled = true;
});
</script>
</body>
</html>
