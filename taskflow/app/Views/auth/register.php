<?php $pageTitle = 'Register'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Create your TaskFlow account and start organizing your tasks today.">
    <title>Register | TaskFlow</title>
    <link rel="icon" href="<?= APP_URL ?>/public/images/favicon.svg" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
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

<div class="auth-container">
    <!-- Brand Panel -->
    <div class="auth-brand-panel">
        <div class="brand-logo animate__animated animate__fadeInDown">
            <i class="bi bi-lightning-charge-fill"></i>
        </div>
        <h2 class="animate__animated animate__fadeInUp">Join TaskFlow!</h2>
        <p class="animate__animated animate__fadeInUp">Create your account and start managing tasks like a pro. Free forever.</p>
        <div class="feature-pills animate__animated animate__fadeInUp">
            <span class="feature-pill"><i class="bi bi-infinity"></i> Unlimited Tasks</span>
            <span class="feature-pill"><i class="bi bi-palette2"></i> Dark Mode</span>
            <span class="feature-pill"><i class="bi bi-phone"></i> Mobile Ready</span>
            <span class="feature-pill"><i class="bi bi-graph-up-arrow"></i> Progress Tracking</span>
        </div>
    </div>

    <!-- Form Panel -->
    <div class="auth-form-panel">
        <div class="auth-card animate__animated animate__fadeInRight">
            <div class="auth-card-header">
                <h1>Create Account</h1>
                <p>Fill in the details below to get started</p>
            </div>

            <?php if (!empty($flash['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <?= $flash['error'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <form method="POST" action="<?= APP_URL ?>/register" id="registerForm" novalidate>
                <input type="hidden" name="csrf_token" value="<?= SessionManager::getCsrfToken() ?>">

                <div class="form-floating-group">
                    <div class="input-wrap">
                        <i class="bi bi-person input-icon"></i>
                        <input type="text" class="form-control auth-input" id="name" name="name"
                               placeholder="Full Name" required minlength="2"
                               value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
                        <label for="name">Full Name</label>
                    </div>
                    <div class="field-feedback" id="nameFeedback"></div>
                </div>

                <div class="form-floating-group">
                    <div class="input-wrap">
                        <i class="bi bi-envelope input-icon"></i>
                        <input type="email" class="form-control auth-input" id="regEmail" name="email"
                               placeholder="Email Address" required
                               value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                        <label for="regEmail">Email Address</label>
                    </div>
                    <div class="field-feedback" id="emailFeedback"></div>
                </div>

                <div class="form-floating-group">
                    <div class="input-wrap">
                        <i class="bi bi-lock input-icon"></i>
                        <input type="password" class="form-control auth-input" id="regPassword" name="password"
                               placeholder="Password" required minlength="8">
                        <label for="regPassword">Password</label>
                        <button type="button" class="toggle-password" data-target="regPassword">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <!-- Password Strength -->
                    <div class="password-strength" id="strengthWrap">
                        <div class="strength-bar">
                            <div class="strength-fill" id="strengthFill"></div>
                        </div>
                        <span class="strength-label" id="strengthLabel">Enter a password</span>
                    </div>
                </div>

                <div class="form-floating-group">
                    <div class="input-wrap">
                        <i class="bi bi-lock-fill input-icon"></i>
                        <input type="password" class="form-control auth-input" id="confirmPassword" name="confirm_password"
                               placeholder="Confirm Password" required>
                        <label for="confirmPassword">Confirm Password</label>
                        <button type="button" class="toggle-password" data-target="confirmPassword">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <div class="field-feedback" id="confirmFeedback"></div>
                </div>

                <button type="submit" class="btn-auth" id="registerBtn">
                    <span class="btn-text">Create Account</span>
                    <i class="bi bi-arrow-right-circle-fill btn-icon"></i>
                    <span class="btn-loader d-none"><span class="spinner-border spinner-border-sm"></span></span>
                </button>
            </form>

            <div class="auth-divider"><span>Already have an account?</span></div>
            <a href="<?= APP_URL ?>/login" class="btn-auth-outline">
                <i class="bi bi-box-arrow-in-right me-2"></i>Sign In Instead
            </a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Toggle password
document.querySelectorAll('.toggle-password').forEach(btn => {
    btn.addEventListener('click', () => {
        const input = document.getElementById(btn.dataset.target);
        const icon  = btn.querySelector('i');
        input.type  = input.type === 'password' ? 'text' : 'password';
        icon.className = input.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
    });
});

// Password strength
const pwdInput = document.getElementById('regPassword');
const strengthFill  = document.getElementById('strengthFill');
const strengthLabel = document.getElementById('strengthLabel');

pwdInput.addEventListener('input', () => {
    const val = pwdInput.value;
    let score = 0;
    if (val.length >= 8)             score++;
    if (/[A-Z]/.test(val))           score++;
    if (/[0-9]/.test(val))           score++;
    if (/[^A-Za-z0-9]/.test(val))    score++;
    const levels = [
        {pct:'20%', color:'#ef4444', label:'Very Weak'},
        {pct:'40%', color:'#f97316', label:'Weak'},
        {pct:'60%', color:'#f59e0b', label:'Fair'},
        {pct:'80%', color:'#84cc16', label:'Good'},
        {pct:'100%',color:'#22c55e', label:'Strong'},
    ];
    const lvl = levels[score] || levels[0];
    strengthFill.style.width = lvl.pct;
    strengthFill.style.background = lvl.color;
    strengthLabel.textContent = lvl.label;
    strengthLabel.style.color = lvl.color;
});

// Confirm password check
document.getElementById('confirmPassword').addEventListener('input', function() {
    const feedback = document.getElementById('confirmFeedback');
    if (this.value && this.value !== pwdInput.value) {
        feedback.textContent = '⚠ Passwords do not match';
        feedback.className   = 'field-feedback text-danger';
    } else if (this.value === pwdInput.value) {
        feedback.textContent = '✓ Passwords match';
        feedback.className   = 'field-feedback text-success';
    } else {
        feedback.textContent = '';
    }
});

document.getElementById('registerForm').addEventListener('submit', function() {
    const btn = document.getElementById('registerBtn');
    btn.querySelector('.btn-text').textContent = 'Creating Account…';
    btn.querySelector('.btn-icon').classList.add('d-none');
    btn.querySelector('.btn-loader').classList.remove('d-none');
    btn.disabled = true;
});
</script>
</body>
</html>
