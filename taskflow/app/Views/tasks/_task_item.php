<?php
// _task_item.php – Reusable task row
$isOverdue  = $task['due_date'] && $task['due_date'] < date('Y-m-d') && $task['status'] !== 'completed';
$isDueToday = $task['due_date'] === date('Y-m-d') && $task['status'] !== 'completed';
?>
<div class="task-item priority-border-<?= $task['priority'] ?> <?= $task['status'] === 'completed' ? 'task-completed' : '' ?>"
     data-task-id="<?= $task['id'] ?>"
     data-title="<?= htmlspecialchars($task['title']) ?>"
     data-description="<?= htmlspecialchars($task['description'] ?? '') ?>"
     data-priority="<?= $task['priority'] ?>"
     data-status="<?= $task['status'] ?>"
     data-category-id="<?= $task['category_id'] ?? '' ?>"
     data-due-date="<?= $task['due_date'] ?? '' ?>"
     data-due-time="<?= $task['due_time'] ?? '' ?>">

    <!-- Drag Handle -->
    <div class="drag-handle" title="Drag to reorder">
        <i class="bi bi-grip-vertical"></i>
    </div>

    <!-- Complete Checkbox -->
    <div class="task-check">
        <button class="complete-btn <?= $task['status'] === 'completed' ? 'completed' : '' ?>"
                onclick="TaskManager.toggleStatus(<?= $task['id'] ?>, '<?= $task['status'] === 'completed' ? 'pending' : 'completed' ?>')"
                title="<?= $task['status'] === 'completed' ? 'Mark Pending' : 'Mark Complete' ?>">
            <i class="bi bi-<?= $task['status'] === 'completed' ? 'check-circle-fill' : 'circle' ?>"></i>
        </button>
    </div>

    <!-- Task Body -->
    <div class="task-body flex-grow-1">
        <div class="task-title-row">
            <span class="task-title <?= $task['status'] === 'completed' ? 'text-decoration-line-through text-muted' : '' ?>">
                <?= htmlspecialchars($task['title']) ?>
            </span>
            <div class="task-badges">
                <!-- Priority -->
                <span class="badge priority-badge priority-<?= $task['priority'] ?>">
                    <?= ucfirst($task['priority']) ?>
                </span>
                <!-- Status -->
                <span class="badge status-badge status-<?= $task['status'] ?>">
                    <?= ucfirst(str_replace('_', ' ', $task['status'])) ?>
                </span>
                <!-- Category -->
                <?php if ($task['category_name']): ?>
                <span class="badge cat-badge" style="background:<?= htmlspecialchars($task['category_color'] ?? '#6366f1') ?>20;color:<?= htmlspecialchars($task['category_color'] ?? '#6366f1') ?>;border:1px solid <?= htmlspecialchars($task['category_color'] ?? '#6366f1') ?>40">
                    <i class="bi <?= htmlspecialchars($task['category_icon'] ?? 'bi-tag') ?> me-1"></i>
                    <?= htmlspecialchars($task['category_name']) ?>
                </span>
                <?php endif; ?>
            </div>
        </div>

        <?php if (!empty($task['description'])): ?>
        <div class="task-desc text-muted small mt-1">
            <?= htmlspecialchars(mb_strimwidth($task['description'], 0, 120, '…')) ?>
        </div>
        <?php endif; ?>

        <?php if ($task['due_date']): ?>
        <div class="task-due <?= $isOverdue ? 'text-danger' : ($isDueToday ? 'text-warning' : 'text-muted') ?> small mt-1">
            <i class="bi bi-calendar3 me-1"></i>
            <?php
            $due = new DateTime($task['due_date']);
            echo $due->format('M j, Y');
            if ($task['due_time']) echo ' at ' . date('g:i A', strtotime($task['due_time']));
            if ($isOverdue) echo ' <span class="badge bg-danger">Overdue</span>';
            elseif ($isDueToday) echo ' <span class="badge bg-warning text-dark">Today</span>';
            ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- Actions -->
    <div class="task-actions">
        <button class="action-btn edit-btn"
                onclick="TaskManager.openEdit(<?= htmlspecialchars(json_encode($task)) ?>)"
                title="Edit Task">
            <i class="bi bi-pencil"></i>
        </button>
        <button class="action-btn delete-btn"
                onclick="TaskManager.confirmDelete(<?= $task['id'] ?>, '<?= htmlspecialchars(addslashes($task['title'])) ?>')"
                title="Delete Task">
            <i class="bi bi-trash3"></i>
        </button>
    </div>
</div>
