<?php $pageTitle = 'Login'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Login to TaskFlow – Your Advanced To-Do List Manager">
    <title>Login | TaskFlow</title>
    <link rel="icon" href="<?= APP_URL ?>/public/images/favicon.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="<?= APP_URL ?>/public/css/auth.css" rel="stylesheet">
</head>
<body class="auth-body">

<!-- Animated Background -->
<div class="auth-bg">
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>
    <div class="particles" id="particles"></div>
</div>

<div class="auth-container">
    <!-- Brand Panel -->
    <div class="auth-brand-panel">
        <div class="brand-logo animate__animated animate__fadeInDown">
            <i class="bi bi-lightning-charge-fill"></i>
        </div>
        <h2 class="animate__animated animate__fadeInUp">Welcome Back!</h2>
        <p class="animate__animated animate__fadeInUp">Organize your life with TaskFlow. Track tasks, meet deadlines, and achieve more.</p>

        <div class="feature-pills animate__animated animate__fadeInUp">
            <span class="feature-pill"><i class="bi bi-check-circle-fill"></i> Smart Tasks</span>
            <span class="feature-pill"><i class="bi bi-bar-chart-fill"></i> Analytics</span>
            <span class="feature-pill"><i class="bi bi-calendar3"></i> Calendar</span>
            <span class="feature-pill"><i class="bi bi-shield-check"></i> Secure</span>
        </div>
    </div>

    <!-- Auth Form Panel -->
    <div class="auth-form-panel">
        <div class="auth-card animate__animated animate__fadeInRight">
            <div class="auth-card-header">
                <h1>Sign In</h1>
                <p>Enter your credentials to access your dashboard</p>
            </div>

            <?php if (!empty($flash['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <?= $flash['error'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <?php if (!empty($flash['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                <?= $flash['success'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <form method="POST" action="<?= APP_URL ?>/login" id="loginForm" novalidate>
                <input type="hidden" name="csrf_token" value="<?= SessionManager::getCsrfToken() ?>">

                <div class="form-floating-group">
                    <div class="input-wrap">
                        <i class="bi bi-envelope input-icon"></i>
                        <input type="email" class="form-control auth-input" id="email" name="email"
                               placeholder="Email Address" required autocomplete="email"
                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                        <label for="email">Email Address</label>
                    </div>
                </div>

                <div class="form-floating-group">
                    <div class="input-wrap">
                        <i class="bi bi-lock input-icon"></i>
                        <input type="password" class="form-control auth-input" id="password" name="password"
                               placeholder="Password" required autocomplete="current-password">
                        <label for="password">Password</label>
                        <button type="button" class="toggle-password" data-target="password">
                            <i class="bi bi-eye" id="eyePassword"></i>
                        </button>
                    </div>
                </div>

                <div class="form-options">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="remember_me" name="remember_me">
                        <label class="form-check-label" for="remember_me">Remember me for 30 days</label>
                    </div>
                    <a href="<?= APP_URL ?>/forgot-password" class="forgot-link">Forgot password?</a>
                </div>

                <button type="submit" class="btn-auth" id="loginBtn">
                    <span class="btn-text">Sign In</span>
                    <i class="bi bi-arrow-right-circle-fill btn-icon"></i>
                    <span class="btn-loader d-none">
                        <span class="spinner-border spinner-border-sm"></span>
                    </span>
                </button>
            </form>

            <div class="auth-divider"><span>Don't have an account?</span></div>

            <a href="<?= APP_URL ?>/register" class="btn-auth-outline">
                <i class="bi bi-person-plus me-2"></i>Create Free Account
            </a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Toggle password visibility
document.querySelectorAll('.toggle-password').forEach(btn => {
    btn.addEventListener('click', () => {
        const input = document.getElementById(btn.dataset.target);
        const icon  = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'bi bi-eye-slash';
        } else {
            input.type = 'password';
            icon.className = 'bi bi-eye';
        }
    });
});

// Form loading state
document.getElementById('loginForm').addEventListener('submit', function() {
    const btn = document.getElementById('loginBtn');
    btn.querySelector('.btn-text').textContent = 'Signing In…';
    btn.querySelector('.btn-icon').classList.add('d-none');
    btn.querySelector('.btn-loader').classList.remove('d-none');
    btn.disabled = true;
});

// Particle animation
const container = document.getElementById('particles');
for (let i = 0; i < 30; i++) {
    const p = document.createElement('div');
    p.className = 'particle';
    p.style.cssText = `
        left: ${Math.random() * 100}%;
        top: ${Math.random() * 100}%;
        width: ${Math.random() * 6 + 2}px;
        height: ${Math.random() * 6 + 2}px;
        animation-delay: ${Math.random() * 4}s;
        animation-duration: ${Math.random() * 6 + 4}s;
    `;
    container.appendChild(p);
}
</script>
</body>
</html>
