<?php
$pageTitle = 'My Profile';
require ROOT_PATH . '/app/Views/partials/header.php';
?>

<div class="app-layout">
    <?php require ROOT_PATH . '/app/Views/partials/sidebar.php'; ?>

    <div class="main-content">
        <?php require ROOT_PATH . '/app/Views/partials/navbar.php'; ?>

        <div class="content-body">

            <?php if (!empty($flash['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show animate__animated animate__fadeInDown">
                <i class="bi bi-check-circle-fill me-2"></i><?= $flash['success'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <?php if (!empty($flash['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show animate__animated animate__fadeInDown">
                <i class="bi bi-exclamation-triangle-fill me-2"></i><?= $flash['error'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <div class="row g-4">

                <!-- Profile Card -->
                <div class="col-lg-4 animate__animated animate__fadeInLeft">
                    <div class="card profile-card text-center">
                        <div class="card-body p-4">
                            <!-- Avatar -->
                            <div class="profile-avatar-wrap mb-3">
                                <?php if ($user['avatar']): ?>
                                <img src="<?= UPLOAD_URL . '/' . htmlspecialchars($user['avatar']) ?>"
                                     alt="Profile Picture" class="profile-avatar-img" id="previewAvatar">
                                <?php else: ?>
                                <div class="profile-avatar-placeholder" id="previewAvatar">
                                    <?= strtoupper(substr($user['name'], 0, 1)) ?>
                                </div>
                                <?php endif; ?>
                                <label class="avatar-edit-btn" for="avatarInput" title="Change Photo">
                                    <i class="bi bi-camera-fill"></i>
                                </label>
                            </div>

                            <h4 class="profile-name"><?= htmlspecialchars($user['name']) ?></h4>
                            <p class="profile-email text-muted"><?= htmlspecialchars($user['email']) ?></p>
                            <?php if ($user['bio']): ?>
                            <p class="profile-bio text-muted small"><?= htmlspecialchars($user['bio']) ?></p>
                            <?php endif; ?>
                            <div class="profile-since text-muted small">
                                <i class="bi bi-calendar3 me-1"></i>
                                Member since <?= date('M Y', strtotime($user['created_at'])) ?>
                            </div>

                            <!-- Stats Pills -->
                            <div class="profile-stats mt-4">
                                <div class="profile-stat">
                                    <span class="profile-stat-val"><?= $stats['total'] ?? 0 ?></span>
                                    <span class="profile-stat-label">Tasks</span>
                                </div>
                                <div class="profile-stat">
                                    <span class="profile-stat-val text-success"><?= $stats['completed'] ?? 0 ?></span>
                                    <span class="profile-stat-label">Done</span>
                                </div>
                                <div class="profile-stat">
                                    <span class="profile-stat-val text-warning"><?= $stats['pending'] ?? 0 ?></span>
                                    <span class="profile-stat-label">Pending</span>
                                </div>
                            </div>

                            <!-- Avatar Upload (hidden) -->
                            <form method="POST" action="<?= APP_URL ?>/profile/avatar"
                                  enctype="multipart/form-data" id="avatarForm">
                                <input type="hidden" name="csrf_token" value="<?= SessionManager::getCsrfToken() ?>">
                                <input type="file" id="avatarInput" name="avatar"
                                       accept="image/jpeg,image/png,image/gif,image/webp"
                                       class="d-none" onchange="this.form.submit()">
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Edit Forms -->
                <div class="col-lg-8 animate__animated animate__fadeInRight">

                    <!-- Update Profile -->
                    <div class="card mb-4">
                        <div class="card-header-custom">
                            <h6><i class="bi bi-person-fill me-2 text-primary"></i>Personal Information</h6>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="<?= APP_URL ?>/profile/update" id="profileForm">
                                <input type="hidden" name="csrf_token" value="<?= SessionManager::getCsrfToken() ?>">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-500" for="profName">Full Name</label>
                                        <input type="text" class="form-control" id="profName" name="name"
                                               value="<?= htmlspecialchars($user['name']) ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-500" for="profEmail">Email Address</label>
                                        <input type="email" class="form-control" id="profEmail" name="email"
                                               value="<?= htmlspecialchars($user['email']) ?>" required>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-500" for="profBio">Bio</label>
                                        <textarea class="form-control" id="profBio" name="bio" rows="3"
                                                  placeholder="Tell us a bit about yourself…"><?= htmlspecialchars($user['bio'] ?? '') ?></textarea>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-save me-2"></i>Save Changes
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Change Password -->
                    <div class="card mb-4">
                        <div class="card-header-custom">
                            <h6><i class="bi bi-shield-lock me-2 text-warning"></i>Change Password</h6>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="<?= APP_URL ?>/profile/password" id="passwordForm">
                                <input type="hidden" name="csrf_token" value="<?= SessionManager::getCsrfToken() ?>">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label fw-500" for="curPwd">Current Password</label>
                                        <div class="input-group">
                                            <input type="password" class="form-control" id="curPwd" name="current_password" required>
                                            <button type="button" class="btn btn-outline-secondary toggle-pwd" data-target="curPwd">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-500" for="newPwd">New Password</label>
                                        <div class="input-group">
                                            <input type="password" class="form-control" id="newPwd" name="new_password" minlength="8" required>
                                            <button type="button" class="btn btn-outline-secondary toggle-pwd" data-target="newPwd">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-500" for="confPwd">Confirm Password</label>
                                        <div class="input-group">
                                            <input type="password" class="form-control" id="confPwd" name="confirm_password" required>
                                            <button type="button" class="btn btn-outline-secondary toggle-pwd" data-target="confPwd">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" class="btn btn-warning">
                                            <i class="bi bi-key me-2"></i>Update Password
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Categories -->
                    <div class="card">
                        <div class="card-header-custom">
                            <h6><i class="bi bi-tags-fill me-2 text-success"></i>My Categories</h6>
                            <span class="badge bg-primary"><?= count($categories) ?></span>
                        </div>
                        <div class="card-body">
                            <div class="categories-grid">
                                <?php foreach ($categories as $cat): ?>
                                <div class="category-chip" style="border-color:<?= htmlspecialchars($cat['color']) ?>">
                                    <i class="bi <?= htmlspecialchars($cat['icon']) ?>" style="color:<?= htmlspecialchars($cat['color']) ?>"></i>
                                    <span><?= htmlspecialchars($cat['name']) ?></span>
                                    <span class="cat-count"><?= $cat['task_count'] ?></span>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.querySelectorAll('.toggle-pwd').forEach(btn => {
    btn.addEventListener('click', () => {
        const input = document.getElementById(btn.dataset.target);
        const icon  = btn.querySelector('i');
        input.type  = input.type === 'password' ? 'text' : 'password';
        icon.className = input.type === 'password' ? 'bi bi-eye' : 'bi bi-eye-slash';
    });
});

// Avatar preview
document.getElementById('avatarInput').addEventListener('change', function() {
    if (this.files && this.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            const preview = document.getElementById('previewAvatar');
            if (preview.tagName === 'IMG') {
                preview.src = e.target.result;
            } else {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'profile-avatar-img';
                img.id = 'previewAvatar';
                preview.replaceWith(img);
            }
        };
        reader.readAsDataURL(this.files[0]);
    }
});
</script>

<?php require ROOT_PATH . '/app/Views/partials/footer.php'; ?>
