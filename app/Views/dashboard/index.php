<?php
$pageTitle = 'Dashboard';
$userId    = SessionManager::getUserId();
require ROOT_PATH . '/app/Views/partials/header.php';
?>

<div class="app-layout">
    <?php require ROOT_PATH . '/app/Views/partials/sidebar.php'; ?>

    <div class="main-content">
        <?php require ROOT_PATH . '/app/Views/partials/navbar.php'; ?>

        <div class="content-body">

            <?php if (!empty($flash['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show animate__animated animate__fadeInDown" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i><?= $flash['success'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php endif; ?>

            <!-- Welcome Header -->
            <div class="dashboard-welcome animate__animated animate__fadeInDown">
                <div>
                    <h2 class="welcome-title">
                        Good <?= date('H') < 12 ? 'Morning' : (date('H') < 17 ? 'Afternoon' : 'Evening') ?>,
                        <?= htmlspecialchars(explode(' ', SessionManager::get('user_name', 'User'))[0]) ?>! 👋
                    </h2>
                    <p class="welcome-subtitle">
                        <?php
                        $pending = (int)($stats['pending'] ?? 0);
                        $due     = count($dueToday);
                        if ($pending === 0) echo "You're all caught up! Great work.";
                        else echo "You have {$pending} pending task" . ($pending > 1 ? 's' : '') . ($due > 0 ? " and {$due} due today." : '.');
                        ?>
                    </p>
                </div>
                <a href="<?= APP_URL ?>/tasks" class="btn btn-primary">
                    <i class="bi bi-plus-lg me-2"></i>Add New Task
                </a>
                <button class="btn btn-outline-danger" id="downloadReportBtn" onclick="downloadPDFReport()">
                    <i class="bi bi-file-earmark-pdf me-2"></i>Download PDF Report
                </button>
            </div>

            <!-- Stats Cards -->
            <div class="row g-4 mb-4">
                <?php
                $statCards = [
                    ['icon'=>'check2-all',         'label'=>'Total Tasks',     'value'=>$stats['total']       ?? 0, 'color'=>'primary',  'bg'=>'bg-primary'],
                    ['icon'=>'check-circle-fill',   'label'=>'Completed',       'value'=>$stats['completed']   ?? 0, 'color'=>'success',  'bg'=>'bg-success'],
                    ['icon'=>'hourglass-split',     'label'=>'Pending',         'value'=>$stats['pending']     ?? 0, 'color'=>'warning',  'bg'=>'bg-warning'],
                    ['icon'=>'exclamation-triangle','label'=>'Overdue',         'value'=>$stats['overdue']     ?? 0, 'color'=>'danger',   'bg'=>'bg-danger'],
                ];
                foreach ($statCards as $i => $card):
                    $total     = max(1, (int)($stats['total'] ?? 1));
                    $pct       = round(((int)$card['value'] / $total) * 100);
                ?>
                <div class="col-6 col-xl-3 animate__animated animate__fadeInUp" style="animation-delay:<?= $i * 0.1 ?>s">
                    <div class="stat-card stat-card-<?= $card['color'] ?>">
                        <div class="stat-icon-wrap <?= $card['bg'] ?>">
                            <i class="bi bi-<?= $card['icon'] ?>"></i>
                        </div>
                        <div class="stat-body">
                            <div class="stat-value" data-target="<?= $card['value'] ?>">0</div>
                            <div class="stat-label"><?= $card['label'] ?></div>
                        </div>
                        <div class="stat-progress">
                            <div class="progress" style="height:4px">
                                <div class="progress-bar bg-<?= $card['color'] ?>" style="width:0%" data-width="<?= $pct ?>%"></div>
                            </div>
                            <span class="stat-pct"><?= $pct ?>%</span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <!-- Progress Bar -->
            <?php
            $total     = max(1, (int)($stats['total'] ?? 0));
            $completed = (int)($stats['completed'] ?? 0);
            $pct       = round(($completed / $total) * 100);
            ?>
            <div class="progress-overview card mb-4 animate__animated animate__fadeInUp">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <h6 class="mb-0 fw-600">Overall Progress</h6>
                            <small class="text-muted"><?= $completed ?> of <?= $total ?> tasks completed</small>
                        </div>
                        <div class="progress-pct-badge"><?= $pct ?>%</div>
                    </div>
                    <div class="progress main-progress">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-primary"
                             style="width:0%" data-width="<?= $pct ?>%"
                             role="progressbar" aria-valuenow="<?= $pct ?>" aria-valuemin="0" aria-valuemax="100">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Charts + Recent Activity -->
            <div class="row g-4 mb-4">
                <!-- Doughnut Chart -->
                <div class="col-md-5 col-xl-4 animate__animated animate__fadeInLeft">
                    <div class="card chart-card h-100">
                        <div class="card-header-custom">
                            <h6><i class="bi bi-pie-chart-fill me-2 text-primary"></i>Task Distribution</h6>
                        </div>
                        <div class="card-body d-flex align-items-center justify-content-center">
                            <div style="position:relative;width:220px;height:220px">
                                <canvas id="donutChart"></canvas>
                                <div class="donut-center-text">
                                    <span class="donut-pct"><?= $pct ?>%</span>
                                    <span class="donut-label">Done</span>
                                </div>
                            </div>
                        </div>
                        <div class="card-body pt-0">
                            <div class="chart-legend">
                                <div class="legend-item"><span class="legend-dot bg-success"></span>Completed (<?= $stats['completed'] ?? 0 ?>)</div>
                                <div class="legend-item"><span class="legend-dot bg-warning"></span>Pending (<?= $stats['pending'] ?? 0 ?>)</div>
                                <div class="legend-item"><span class="legend-dot bg-info"></span>In Progress (<?= $stats['in_progress'] ?? 0 ?>)</div>
                                <div class="legend-item"><span class="legend-dot bg-danger"></span>Overdue (<?= $stats['overdue'] ?? 0 ?>)</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Category Breakdown -->
                <div class="col-md-7 col-xl-8 animate__animated animate__fadeInRight">
                    <div class="card chart-card h-100">
                        <div class="card-header-custom">
                            <h6><i class="bi bi-bar-chart-fill me-2 text-primary"></i>Category Breakdown</h6>
                        </div>
                        <div class="card-body">
                            <canvas id="categoryChart" height="180"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Due Today + Recent Activity -->
            <div class="row g-4">

                <!-- Due Today -->
                <?php if (!empty($dueToday)): ?>
                <div class="col-lg-5 animate__animated animate__fadeInUp">
                    <div class="card h-100">
                        <div class="card-header-custom">
                            <h6><i class="bi bi-calendar-check me-2 text-warning"></i>Due Today</h6>
                            <span class="badge bg-warning text-dark"><?= count($dueToday) ?></span>
                        </div>
                        <div class="card-body p-0">
                            <ul class="task-quick-list">
                                <?php foreach ($dueToday as $t): ?>
                                <li class="task-quick-item">
                                    <span class="priority-dot priority-<?= $t['priority'] ?>"></span>
                                    <span class="task-quick-title"><?= htmlspecialchars($t['title']) ?></span>
                                    <?php if ($t['due_time']): ?>
                                    <span class="task-quick-time">
                                        <i class="bi bi-clock me-1"></i><?= date('g:i A', strtotime($t['due_time'])) ?>
                                    </span>
                                    <?php endif; ?>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Recent Activity -->
                <div class="col-lg-<?= !empty($dueToday) ? '7' : '12' ?> animate__animated animate__fadeInUp">
                    <div class="card h-100">
                        <div class="card-header-custom">
                            <h6><i class="bi bi-activity me-2 text-primary"></i>Recent Activity</h6>
                            <a href="<?= APP_URL ?>/tasks" class="btn btn-sm btn-outline-primary">View All</a>
                        </div>
                        <div class="card-body p-0">
                            <?php if (empty($recent)): ?>
                            <div class="empty-state p-4 text-center">
                                <i class="bi bi-inbox fs-1 text-muted mb-2 d-block"></i>
                                <p class="text-muted">No tasks yet. <a href="<?= APP_URL ?>/tasks">Create your first task!</a></p>
                            </div>
                            <?php else: ?>
                            <ul class="task-quick-list">
                                <?php foreach ($recent as $t): ?>
                                <li class="task-quick-item">
                                    <span class="priority-dot priority-<?= $t['priority'] ?>"></span>
                                    <div class="flex-grow-1">
                                        <div class="task-quick-title <?= $t['status']==='completed' ? 'text-decoration-line-through text-muted' : '' ?>">
                                            <?= htmlspecialchars($t['title']) ?>
                                        </div>
                                        <small class="text-muted"><?= date('M j, g:i A', strtotime($t['updated_at'])) ?></small>
                                    </div>
                                    <span class="badge status-badge status-<?= $t['status'] ?>">
                                        <?= ucfirst(str_replace('_', ' ', $t['status'])) ?>
                                    </span>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

        </div><!-- /.content-body -->
    </div><!-- /.main-content -->
</div>

<?php
$breakdown  = $breakdown ?? [];
$extraJs = '
<!-- jsPDF + autoTable for PDF report -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>
<script src="' . APP_URL . '/public/js/report.js"></script>
<script src="' . APP_URL . '/public/js/dashboard.js"></script>
<script>
    window.CHART_DATA = {
        completed:  ' . ($stats['completed']  ?? 0) . ',
        pending:    ' . ($stats['pending']    ?? 0) . ',
        in_progress:' . ($stats['in_progress']?? 0) . ',
        overdue:    ' . ($stats['overdue']    ?? 0) . ',
    };
    window.CATEGORY_DATA = ' . json_encode(array_map(fn($b) => [
        'name'      => $b['name'],
        'color'     => $b['color'],
        'total'     => (int)$b['total'],
        'completed' => (int)$b['completed'],
    ], $breakdown)) . ';
</script>';
require ROOT_PATH . '/app/Views/partials/footer.php';
?>
