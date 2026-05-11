// ============================================================
// TaskFlow – tasks.js  (Task Manager AJAX + Drag & Drop)
// ============================================================

const TaskManager = {
  editingId: null,
  deleteId:  null,
  modal:     null,
  deleteModal: null,

  init() {
    this.modal       = new bootstrap.Modal(document.getElementById('taskModal'));
    this.deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));

    document.getElementById('saveTaskBtn').addEventListener('click', () => this.save());
    document.getElementById('confirmDeleteBtn').addEventListener('click', () => this.doDelete());

    // Reset modal on close
    document.getElementById('taskModal').addEventListener('hidden.bs.modal', () => this.resetForm());

    this.initFilters();
    this.initSearch();
    this.initDragDrop();
    this.initViewToggle();
  },

  // ── Open Add ────────────────────────────────────────────────
  openAdd() {
    this.editingId = null;
    document.getElementById('modalTitleText').textContent = 'New Task';
    document.getElementById('saveTaskBtnText').textContent = 'Save Task';
    this.modal.show();
  },

  // ── Open Edit ────────────────────────────────────────────────
  openEdit(task) {
    this.editingId = task.id;
    document.getElementById('modalTitleText').textContent   = 'Edit Task';
    document.getElementById('saveTaskBtnText').textContent  = 'Update Task';
    document.getElementById('taskId').value          = task.id;
    document.getElementById('taskTitle').value       = task.title || '';
    document.getElementById('taskDesc').value        = task.description || '';
    document.getElementById('taskPriority').value    = task.priority || 'medium';
    document.getElementById('taskStatus').value      = task.status || 'pending';
    document.getElementById('taskCategory').value    = task.category_id || '';
    document.getElementById('taskDueDate').value     = task.due_date || '';
    document.getElementById('taskDueTime').value     = task.due_time || '';
    this.modal.show();
  },

  // ── Save (Create / Update) ────────────────────────────────────
  async save() {
    const title = document.getElementById('taskTitle').value.trim();
    if (!title) { Toast.show('Task title is required.', 'warning'); return; }

    const btn     = document.getElementById('saveTaskBtn');
    const spinner = document.getElementById('saveTaskSpinner');
    btn.disabled  = true;
    spinner.classList.remove('d-none');

    const payload = {
      csrf_token:  CSRF_TOKEN,
      id:          document.getElementById('taskId').value,
      title,
      description: document.getElementById('taskDesc').value,
      priority:    document.getElementById('taskPriority').value,
      status:      document.getElementById('taskStatus').value,
      category_id: document.getElementById('taskCategory').value,
      due_date:    document.getElementById('taskDueDate').value,
      due_time:    document.getElementById('taskDueTime').value,
    };

    const action = this.editingId ? 'update' : 'create';
    try {
      const res  = await fetch(`${APP_URL}/api/tasks.php?action=${action}`, {
        method:  'POST',
        headers: { 'Content-Type': 'application/json' },
        body:    JSON.stringify(payload),
      });
      const data = await res.json();
      if (data.success) {
        Toast.show(data.message, 'success');
        this.modal.hide();
        setTimeout(() => location.reload(), 600);
      } else {
        Toast.show(data.message || 'Error saving task.', 'danger');
      }
    } catch (e) {
      Toast.show('Network error. Please try again.', 'danger');
    } finally {
      btn.disabled = false;
      spinner.classList.add('d-none');
    }
  },

  // ── Toggle Status ────────────────────────────────────────────
  async toggleStatus(id, newStatus) {
    try {
      const res  = await fetch(`${APP_URL}/api/tasks.php?action=toggle_status`, {
        method:  'POST',
        headers: { 'Content-Type': 'application/json' },
        body:    JSON.stringify({ id, status: newStatus, csrf_token: CSRF_TOKEN }),
      });
      const data = await res.json();
      if (data.success) {
        Toast.show(newStatus === 'completed' ? '✅ Task completed!' : 'Task marked pending.', 'success');
        setTimeout(() => location.reload(), 500);
      }
    } catch (e) { Toast.show('Error updating status.', 'danger'); }
  },

  // ── Delete ───────────────────────────────────────────────────
  confirmDelete(id, title) {
    this.deleteId = id;
    document.getElementById('deleteTaskName').textContent = title;
    this.deleteModal.show();
  },

  async doDelete() {
    if (!this.deleteId) return;
    const btn = document.getElementById('confirmDeleteBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
    try {
      const res  = await fetch(`${APP_URL}/api/tasks.php?action=delete`, {
        method:  'POST',
        headers: { 'Content-Type': 'application/json' },
        body:    JSON.stringify({ id: this.deleteId, csrf_token: CSRF_TOKEN }),
      });
      const data = await res.json();
      if (data.success) {
        const el = document.querySelector(`[data-task-id="${this.deleteId}"]`);
        if (el) {
          el.classList.add('animate__animated', 'animate__fadeOutRight');
          setTimeout(() => { el.remove(); this.updateStats(); }, 400);
        }
        this.deleteModal.hide();
        Toast.show('Task deleted!', 'success');
      } else {
        Toast.show(data.message || 'Delete failed.', 'danger');
      }
    } catch (e) {
      Toast.show('Error deleting task.', 'danger');
    } finally {
      btn.disabled = false;
      btn.innerHTML = '<i class="bi bi-trash3 me-1"></i>Delete';
      this.deleteId = null;
    }
  },

  // ── Drag & Drop ──────────────────────────────────────────────
  initDragDrop() {
    const list = document.getElementById('sortableTaskList');
    if (!list) return;
    Sortable.create(list, {
      handle:        '.drag-handle',
      animation:     200,
      ghostClass:    'sortable-ghost',
      chosenClass:   'sortable-chosen',
      dragClass:     'sortable-drag',
      onEnd: () => {
        const ids = [...list.querySelectorAll('[data-task-id]')].map(el => el.dataset.taskId);
        fetch(`${APP_URL}/api/tasks.php?action=reorder`, {
          method:  'POST',
          headers: { 'Content-Type': 'application/json' },
          body:    JSON.stringify({ ids, csrf_token: CSRF_TOKEN }),
        });
      }
    });
  },

  // ── Live Search + Filters ─────────────────────────────────────
  initSearch() {
    const input = document.getElementById('taskSearch');
    if (!input) return;
    let timer;
    input.addEventListener('input', () => {
      clearTimeout(timer);
      timer = setTimeout(() => this.applyFilters(), 300);
    });
  },

  initFilters() {
    ['filterStatus','filterPriority','filterCategory','filterDue','sortTasks'].forEach(id => {
      document.getElementById(id)?.addEventListener('change', () => this.applyFilters());
    });
  },

  async applyFilters() {
    const params = new URLSearchParams({
      action:      'list',
      search:      document.getElementById('taskSearch')?.value || '',
      status:      document.getElementById('filterStatus')?.value || '',
      priority:    document.getElementById('filterPriority')?.value || '',
      category_id: document.getElementById('filterCategory')?.value || '',
      due_filter:  document.getElementById('filterDue')?.value || '',
      sort:        document.getElementById('sortTasks')?.value || 'sort_order',
    });

    try {
      const res  = await fetch(`${APP_URL}/api/tasks.php?${params}`);
      const data = await res.json();
      this.renderTasks(data.tasks || []);
      this.updateStats();
    } catch (e) {}
  },

  renderTasks(tasks) {
    const container = document.getElementById('sortableTaskList');
    const empty     = document.getElementById('emptyState');
    if (!tasks.length) {
      if (container) container.innerHTML = '';
      if (empty) empty.style.display = '';
      return;
    }
    if (empty) empty.style.display = 'none';
    if (!container) return;

    const priorityColors = { high:'#ef4444', medium:'#f59e0b', low:'#10b981' };

    container.innerHTML = tasks.map(t => {
      const isOverdue  = t.due_date && t.due_date < new Date().toISOString().split('T')[0] && t.status !== 'completed';
      const isDueToday = t.due_date === new Date().toISOString().split('T')[0] && t.status !== 'completed';
      const catBadge   = t.category_name
        ? `<span class="badge cat-badge" style="background:${t.category_color}20;color:${t.category_color};border:1px solid ${t.category_color}40">
             <i class="bi ${t.category_icon} me-1"></i>${t.category_name}
           </span>` : '';
      const dueBadge = t.due_date
        ? `<div class="task-due ${isOverdue ? 'text-danger' : isDueToday ? 'text-warning' : 'text-muted'} small mt-1">
             <i class="bi bi-calendar3 me-1"></i>${t.due_date}
             ${isOverdue ? '<span class="badge bg-danger">Overdue</span>' : isDueToday ? '<span class="badge bg-warning text-dark">Today</span>' : ''}
           </div>` : '';
      return `
        <div class="task-item priority-border-${t.priority} ${t.status === 'completed' ? 'task-completed' : ''} animate__animated animate__fadeIn"
             data-task-id="${t.id}">
          <div class="drag-handle"><i class="bi bi-grip-vertical"></i></div>
          <div class="task-check">
            <button class="complete-btn ${t.status === 'completed' ? 'completed' : ''}"
                    onclick="TaskManager.toggleStatus(${t.id},'${t.status === 'completed' ? 'pending' : 'completed'}')">
              <i class="bi bi-${t.status === 'completed' ? 'check-circle-fill' : 'circle'}"></i>
            </button>
          </div>
          <div class="task-body flex-grow-1">
            <div class="task-title-row">
              <span class="task-title ${t.status === 'completed' ? 'text-decoration-line-through text-muted' : ''}">${t.title}</span>
              <div class="task-badges">
                <span class="badge priority-badge priority-${t.priority}">${t.priority}</span>
                <span class="badge status-badge status-${t.status}">${t.status.replace('_',' ')}</span>
                ${catBadge}
              </div>
            </div>
            ${t.description ? `<div class="task-desc text-muted small mt-1">${t.description.substring(0,100)}</div>` : ''}
            ${dueBadge}
          </div>
          <div class="task-actions">
            <button class="action-btn edit-btn" onclick="TaskManager.openEdit(${JSON.stringify(t).replace(/"/g,'&quot;')})">
              <i class="bi bi-pencil"></i>
            </button>
            <button class="action-btn delete-btn" onclick="TaskManager.confirmDelete(${t.id},'${t.title.replace(/'/g,"\\'")}')">
              <i class="bi bi-trash3"></i>
            </button>
          </div>
        </div>`;
    }).join('');
    this.initDragDrop();
  },

  async updateStats() {
    try {
      const res  = await fetch(`${APP_URL}/api/tasks.php?action=stats`);
      const data = await res.json();
      if (!data.stats) return;
      const s = data.stats;
      const set = (id, val) => { const el = document.getElementById(id); if (el) el.textContent = val; };
      set('statTotal',     s.total);
      set('statCompleted', s.completed);
      set('statPending',   s.pending);
      set('statOverdue',   s.overdue);
    } catch (e) {}
  },

  // ── View Toggle ──────────────────────────────────────────────
  initViewToggle() {
    const listBtn = document.getElementById('viewList');
    const gridBtn = document.getElementById('viewGrid');
    const cont    = document.getElementById('taskListContainer');
    listBtn?.addEventListener('click', () => {
      cont?.classList.remove('task-grid-view');
      cont?.classList.add('task-list-view');
      listBtn.classList.add('active');
      gridBtn?.classList.remove('active');
    });
    gridBtn?.addEventListener('click', () => {
      cont?.classList.remove('task-list-view');
      cont?.classList.add('task-grid-view');
      gridBtn.classList.add('active');
      listBtn?.classList.remove('active');
    });
  },

  resetForm() {
    document.getElementById('taskForm').reset();
    document.getElementById('taskId').value = '';
    this.editingId = null;
  }
};

window.TaskManager = TaskManager;
document.addEventListener('DOMContentLoaded', () => TaskManager.init());
