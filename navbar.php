<!-- ============================================================
     Top Navbar
============================================================ -->
<nav class="top-navbar">
    <!-- Mobile menu button -->
    <button class="sidebar-toggle-btn d-lg-none" id="sidebarToggle">
        <i class="bi bi-list"></i>
    </button>

    <!-- Page Title -->
    <div class="navbar-title">
        <h1><?= $pageTitle ?? 'Dashboard' ?></h1>
    </div>

    <!-- Real-time Clock -->
    <div class="navbar-clock d-none d-md-flex">
        <i class="bi bi-clock me-2"></i>
        <span id="realTimeClock">--:--:--</span>
    </div>

    <!-- Search -->
    <div class="navbar-search d-none d-md-flex">
        <div class="search-wrap">
            <i class="bi bi-search search-icon"></i>
            <input type="text" class="search-input" id="globalSearch"
                   placeholder="Search tasks…" autocomplete="off">
            <div class="search-results" id="searchResults"></div>
        </div>
    </div>

    <!-- Quick Add Task -->
    <button class="btn btn-primary btn-sm quick-add-btn" data-bs-toggle="modal" data-bs-target="#taskModal">
        <i class="bi bi-plus-lg me-1"></i>
        <span class="d-none d-sm-inline">New Task</span>
    </button>

    <!-- Notifications -->
    <div class="dropdown notification-dropdown">
        <button class="icon-btn position-relative" data-bs-toggle="dropdown" id="notifBtn">
            <i class="bi bi-bell"></i>
            <span class="notif-badge d-none" id="notifBadge">0</span>
        </button>
        <div class="dropdown-menu dropdown-menu-end notif-panel" id="notifPanel">
            <div class="notif-header">
                <span>Notifications</span>
                <button class="btn-link" id="markAllRead">Mark all read</button>
            </div>
            <div class="notif-list" id="notifList">
                <div class="notif-empty">
                    <i class="bi bi-bell-slash"></i>
                    <p>No notifications</p>
                </div>
            </div>
        </div>
    </div>

    <!-- User Dropdown -->
    <div class="dropdown user-dropdown">
        <button class="user-menu-btn" data-bs-toggle="dropdown">
            <?php
            $userAvatar = SessionManager::get('user_avatar');
            $userName   = htmlspecialchars(SessionManager::get('user_name', 'User'));
            ?>
            <?php if ($userAvatar): ?>
                <img src="<?= UPLOAD_URL . '/' . htmlspecialchars($userAvatar) ?>" alt="Avatar" class="user-thumb">
            <?php else: ?>
                <div class="user-thumb-placeholder">
                    <?= strtoupper(substr($userName, 0, 1)) ?>
                </div>
            <?php endif; ?>
            <span class="d-none d-md-inline"><?= $userName ?></span>
            <i class="bi bi-chevron-down ms-1 small"></i>
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="<?= APP_URL ?>/profile">
                <i class="bi bi-person me-2"></i>My Profile
            </a></li>
            <li><a class="dropdown-item" href="<?= APP_URL ?>/tasks">
                <i class="bi bi-check2-square me-2"></i>My Tasks
            </a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="<?= APP_URL ?>/logout">
                <i class="bi bi-box-arrow-left me-2"></i>Logout
            </a></li>
        </ul>
    </div>
</nav>
