<?php
$pageTitle = 'My Tasks';
require ROOT_PATH . '/app/Views/partials/header.php';
?>

<div class="app-layout">
    <?php require ROOT_PATH . '/app/Views/partials/sidebar.php'; ?>

    <div class="main-content">
        <?php require ROOT_PATH . '/app/Views/partials/navbar.php'; ?>

        <div class="content-body">

            <!-- Task Toolbar -->
            <div class="task-toolbar animate__animated animate__fadeInDown">
                <!-- Search -->
                <div class="toolbar-search">
                    <i class="bi bi-search"></i>
                    <input type="text" id="taskSearch" placeholder="Search tasks…" class="toolbar-search-input">
                </div>

                <!-- Filters -->
                <div class="toolbar-filters">
                    <select class="filter-select" id="filterStatus">
                        <option value="">All Status</option>
                        <option value="pending"     <?= ($filters['status']??'')==='pending'     ? 'selected':'' ?>>Pending</option>
                        <option value="in_progress" <?= ($filters['status']??'')==='in_progress' ? 'selected':'' ?>>In Progress</option>
                        <option value="completed"   <?= ($filters['status']??'')==='completed'   ? 'selected':'' ?>>Completed</option>
                    </select>
                    <select class="filter-select" id="filterPriority">
                        <option value="">All Priority</option>
                        <option value="high"   <?= ($filters['priority']??'')==='high'   ? 'selected':'' ?>>🔴 High</option>
                        <option value="medium" <?= ($filters['priority']??'')==='medium' ? 'selected':'' ?>>🟡 Medium</option>
                        <option value="low"    <?= ($filters['priority']??'')==='low'    ? 'selected':'' ?>>🟢 Low</option>
                    </select>
                    <select class="filter-select" id="filterCategory">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['id'] ?>" <?= ($filters['category_id']??0)==$cat['id'] ? 'selected':'' ?>>
                            <?= htmlspecialchars($cat['name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                    <select class="filter-select" id="filterDue">
                        <option value="">Any Date</option>
                        <option value="today"   <?= ($filters['due_filter']??'')==='today'   ? 'selected':'' ?>>Due Today</option>
                        <option value="week"    <?= ($filters['due_filter']??'')==='week'    ? 'selected':'' ?>>This Week</option>
                        <option value="overdue" <?= ($filters['due_filter']??'')==='overdue' ? 'selected':'' ?>>Overdue</option>
                    </select>
                    <select class="filter-select" id="sortTasks">
                        <option value="sort_order">My Order</option>
                        <option value="date_desc">Newest First</option>
                        <option value="date_asc">Oldest First</option>
                        <option value="priority_high">Priority ↑</option>
                        <option value="due_date">Due Date</option>
                        <option value="title">Title A-Z</option>
                    </select>
                </div>

                <!-- View Toggle + Add -->
                <div class="toolbar-actions">
                    <div class="view-toggle">
                        <button class="view-btn active" id="viewList" title="List View"><i class="bi bi-list-ul"></i></button>
                        <button class="view-btn" id="viewGrid" title="Grid View"><i class="bi bi-grid-3x3-gap"></i></button>
                    </div>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#taskModal" id="openAddTask">
                        <i class="bi bi-plus-lg me-1"></i>New Task
                    </button>
                </div>
            </div>

            <!-- Stats Mini Row -->
            <div class="stats-mini-row animate__animated animate__fadeIn">
                <div class="stats-mini-item">
                    <span class="stats-mini-val" id="statTotal"><?= $stats['total'] ?? 0 ?></span>
                    <span class="stats-mini-label">Total</span>
                </div>
                <div class="stats-mini-sep"></div>
                <div class="stats-mini-item text-success">
                    <span class="stats-mini-val" id="statCompleted"><?= $stats['completed'] ?? 0 ?></span>
                    <span class="stats-mini-label">Done</span>
                </div>
                <div class="stats-mini-sep"></div>
                <div class="stats-mini-item text-warning">
                    <span class="stats-mini-val" id="statPending"><?= $stats['pending'] ?? 0 ?></span>
                    <span class="stats-mini-label">Pending</span>
                </div>
                <div class="stats-mini-sep"></div>
                <div class="stats-mini-item text-danger">
                    <span class="stats-mini-val" id="statOverdue"><?= $stats['overdue'] ?? 0 ?></span>
                    <span class="stats-mini-label">Overdue</span>
                </div>
            </div>

            <!-- Task List Container -->
            <div id="taskListContainer" class="task-list-view animate__animated animate__fadeIn">
                <div id="taskList">
                    <?php if (empty($tasks)): ?>
                    <div class="empty-tasks-state" id="emptyState">
                        <div class="empty-illustration">
                            <i class="bi bi-clipboard2-check"></i>
                        </div>
                        <h4>No Tasks Found</h4>
                        <p class="text-muted">Click "New Task" to add your first task!</p>
                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#taskModal">
                            <i class="bi bi-plus-lg me-2"></i>Create Task
                        </button>
                    </div>
                    <?php else: ?>
                    <div id="sortableTaskList" class="sortable-list">
                        <?php foreach ($tasks as $task): ?>
                        <?php include ROOT_PATH . '/app/Views/tasks/_task_item.php'; ?>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- ============================================================
     Add / Edit Task Modal
============================================================ -->
<div class="modal fade" id="taskModal" tabindex="-1" aria-labelledby="taskModalLabel">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="taskModalLabel">
                    <i class="bi bi-plus-circle me-2 text-primary"></i>
                    <span id="modalTitleText">New Task</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="taskForm" novalidate>
                    <input type="hidden" id="taskId" name="id" value="">
                    <input type="hidden" name="csrf_token" id="taskCsrfToken" value="<?= SessionManager::getCsrfToken() ?>">

                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-500" for="taskTitle">Task Title <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="taskTitle" name="title"
                                   placeholder="What needs to be done?" required maxlength="255">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-500" for="taskDesc">Description / Notes</label>
                            <textarea class="form-control" id="taskDesc" name="description"
                                      rows="3" placeholder="Add details, notes, or links…"></textarea>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-500" for="taskPriority">Priority</label>
                            <select class="form-select" id="taskPriority" name="priority">
                                <option value="low">🟢 Low</option>
                                <option value="medium" selected>🟡 Medium</option>
                                <option value="high">🔴 High</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-500" for="taskStatus">Status</label>
                            <select class="form-select" id="taskStatus" name="status">
                                <option value="pending">⏳ Pending</option>
                                <option value="in_progress">🔄 In Progress</option>
                                <option value="completed">✅ Completed</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-500" for="taskCategory">Category</label>
                            <select class="form-select" id="taskCategory" name="category_id">
                                <option value="">— No Category —</option>
                                <?php foreach ($categories as $cat): ?>
                                <option value="<?= $cat['id'] ?>" data-color="<?= htmlspecialchars($cat['color']) ?>">
                                    <?= htmlspecialchars($cat['name']) ?>
                                </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-500" for="taskDueDate">Due Date</label>
                            <input type="date" class="form-control" id="taskDueDate" name="due_date"
                                   min="<?= date('Y-m-d') ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-500" for="taskDueTime">Due Time</label>
                            <input type="time" class="form-control" id="taskDueTime" name="due_time">
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="saveTaskBtn">
                    <i class="bi bi-check-lg me-1"></i>
                    <span id="saveTaskBtnText">Save Task</span>
                    <span class="spinner-border spinner-border-sm d-none" id="saveTaskSpinner"></span>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title text-danger">
                    <i class="bi bi-trash3 me-2"></i>Delete Task
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center pb-0">
                <p>Are you sure you want to delete <strong id="deleteTaskName"></strong>? This cannot be undone.</p>
            </div>
            <div class="modal-footer border-0 justify-content-center">
                <button class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                <button class="btn btn-danger btn-sm" id="confirmDeleteBtn">
                    <i class="bi bi-trash3 me-1"></i>Delete
                </button>
            </div>
        </div>
    </div>
</div>

<?php
$extraJs = '<script src="' . APP_URL . '/public/js/tasks.js"></script>';
require ROOT_PATH . '/app/Views/partials/footer.php';
?>
