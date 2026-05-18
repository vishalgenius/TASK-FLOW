<?php
$pageTitle = 'Calendar';
require ROOT_PATH . '/app/Views/partials/header.php';
?>
<!-- FullCalendar CSS -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet">

<div class="app-layout">
    <?php require ROOT_PATH . '/app/Views/partials/sidebar.php'; ?>
    <div class="main-content">
        <?php require ROOT_PATH . '/app/Views/partials/navbar.php'; ?>
        <div class="content-body">
            <div class="card animate__animated animate__fadeIn">
                <div class="card-header-custom">
                    <h6><i class="bi bi-calendar3 me-2 text-primary"></i>Task Calendar</h6>
                    <a href="<?= APP_URL ?>/tasks" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus me-1"></i>Add Task
                    </a>
                </div>
                <div class="card-body">
                    <div id="taskCalendar"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Task Detail Modal -->
<div class="modal fade" id="calendarTaskModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="calTaskTitle">Task Detail</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="calTaskBody"></div>
            <div class="modal-footer">
                <a href="<?= APP_URL ?>/tasks" class="btn btn-primary btn-sm">
                    <i class="bi bi-pencil me-1"></i>Edit in Tasks
                </a>
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<?php
$extraJs = '
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>
<script src="' . APP_URL . '/public/js/calendar.js"></script>';
require ROOT_PATH . '/app/Views/partials/footer.php';
?>
