<?php
$currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$userAvatar  = SessionManager::get('user_avatar');
$userName    = htmlspecialchars(SessionManager::get('user_name', 'User'));
$userTheme   = SessionManager::get('user_theme', 'light');
?>
<!-- ============================================================
     Sidebar
============================================================ -->
<aside id="sidebar" class="sidebar">
    <!-- Brand -->
    <div class="sidebar-brand">
        <div class="brand-icon">
            <i class="bi bi-lightning-charge-fill"></i>
        </div>
        <span class="brand-text">TaskFlow</span>
        <button class="sidebar-close-btn d-lg-none" id="sidebarCloseBtn">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <!-- User Info -->
    <div class="sidebar-user">
        <div class="user-avatar-wrap">
            <?php if ($userAvatar): ?>
                <img src="<?= UPLOAD_URL . '/' . htmlspecialchars($userAvatar) ?>" alt="Avatar" class="user-avatar-img">
            <?php else: ?>
                <div class="user-avatar-placeholder">
                    <?= strtoupper(substr($userName, 0, 1)) ?>
                </div>
            <?php endif; ?>
            <span class="status-dot"></span>
        </div>
        <div class="user-info">
            <span class="user-name"><?= $userName ?></span>
            <span class="user-role">Member</span>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="sidebar-nav">
        <div class="nav-section-label">MAIN MENU</div>
        <ul class="sidebar-menu">
            <li>
                <a href="<?= APP_URL ?>/dashboard" class="sidebar-link <?= str_contains($currentPath, 'dashboard') ? 'active' : '' ?>">
                    <i class="bi bi-grid-fill"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="<?= APP_URL ?>/tasks" class="sidebar-link <?= str_contains($currentPath, '/tasks') ? 'active' : '' ?>">
                    <i class="bi bi-check2-square"></i>
                    <span>My Tasks</span>
                    <?php
                    $pendingCount = (new Task())->getStats($userId ?? 0)['pending'] ?? 0;
                    if ($pendingCount > 0): ?>
                        <span class="badge-count"><?= $pendingCount ?></span>
                    <?php endif; ?>
                </a>
            </li>
            <li>
                <a href="<?= APP_URL ?>/calendar" class="sidebar-link <?= str_contains($currentPath, 'calendar') ? 'active' : '' ?>">
                    <i class="bi bi-calendar3"></i>
                    <span>Calendar</span>
                </a>
            </li>
            <li>
                <a href="<?= APP_URL ?>/profile" class="sidebar-link <?= str_contains($currentPath, 'profile') ? 'active' : '' ?>">
                    <i class="bi bi-person-circle"></i>
                    <span>Profile</span>
                </a>
            </li>
        </ul>

        <!-- Categories -->
        <div class="nav-section-label mt-3">CATEGORIES</div>
        <ul class="sidebar-menu">
            <?php foreach ($categories ?? [] as $cat): ?>
            <li>
                <a href="<?= APP_URL ?>/tasks?category_id=<?= $cat['id'] ?>"
                   class="sidebar-link <?= ($_GET['category_id'] ?? '') == $cat['id'] ? 'active' : '' ?>">
                    <i class="bi <?= htmlspecialchars($cat['icon']) ?>" style="color:<?= htmlspecialchars($cat['color']) ?>"></i>
                    <span><?= htmlspecialchars($cat['name']) ?></span>
                    <?php if ($cat['task_count'] > 0): ?>
                        <span class="badge-count" style="background:<?= htmlspecialchars($cat['color']) ?>">
                            <?= $cat['task_count'] ?>
                        </span>
                    <?php endif; ?>
                </a>
            </li>
            <?php endforeach; ?>
        </ul>

        <!-- Quick Actions -->
        <div class="nav-section-label mt-3">SETTINGS</div>
        <ul class="sidebar-menu">
            <li>
                <div class="sidebar-link theme-toggle-wrap">
                    <i class="bi bi-<?= $userTheme === 'dark' ? 'sun' : 'moon' ?>-fill" id="themeIcon"></i>
                    <span id="themeLabel"><?= $userTheme === 'dark' ? 'Light Mode' : 'Dark Mode' ?></span>
                    <div class="toggle-switch ms-auto" id="themeToggle">
                        <input type="checkbox" id="themeCheck" <?= $userTheme === 'dark' ? 'checked' : '' ?>>
                        <span class="toggle-slider"></span>
                    </div>
                </div>
            </li>
            <li>
                <a href="<?= APP_URL ?>/logout" class="sidebar-link text-danger">
                    <i class="bi bi-box-arrow-left"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </nav>
</aside>

<!-- Sidebar Overlay (mobile) -->
<div class="sidebar-overlay" id="sidebarOverlay"></div>
