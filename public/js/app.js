// ============================================================
// TaskFlow – app.js  (Global JS)
// ============================================================

// ── Toast System ─────────────────────────────────────────────
const Toast = {
  show(message, type = 'success', duration = 3500) {
    const icons = { success:'check-circle-fill', danger:'exclamation-triangle-fill', warning:'exclamation-circle-fill', info:'info-circle-fill' };
    const id    = 'toast-' + Date.now();
    const html  = `
      <div id="${id}" class="toast align-items-center text-bg-${type} border-0 animate__animated animate__slideInRight"
           role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
          <div class="toast-body d-flex align-items-center gap-2">
            <i class="bi bi-${icons[type] || 'info-circle-fill'}"></i>
            ${message}
          </div>
          <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
      </div>`;
    document.getElementById('toastContainer').insertAdjacentHTML('beforeend', html);
    const toastEl = document.getElementById(id);
    const bsToast = new bootstrap.Toast(toastEl, { delay: duration });
    bsToast.show();
    toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
  }
};
window.Toast = Toast;

// ── Dark / Light Mode ─────────────────────────────────────────
const ThemeToggle = {
  init() {
    const toggle = document.getElementById('themeCheck');
    if (!toggle) return;

    // Sync checkbox to current theme (already set on <html> server-side)
    const currentTheme = document.documentElement.getAttribute('data-bs-theme') || 'light';
    toggle.checked = (currentTheme === 'dark');
    this._updateIcons(currentTheme === 'dark');

    toggle.addEventListener('change', () => this.apply(toggle.checked));
  },

  apply(isDark) {
    const theme = isDark ? 'dark' : 'light';
    // Update <html> attribute — Bootstrap 5.3 reads this
    document.documentElement.setAttribute('data-bs-theme', theme);
    this._updateIcons(isDark);

    // Persist to server
    fetch(APP_URL + '/api/profile.php?action=toggle_theme', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'theme=' + theme + '&csrf_token=' + CSRF_TOKEN
    }).then(r => r.json()).then(data => {
      if (data.success) Toast.show('Switched to ' + (isDark ? 'Dark' : 'Light') + ' mode', 'info', 2000);
    }).catch(() => {});
  },

  _updateIcons(isDark) {
    const icon  = document.getElementById('themeIcon');
    const label = document.getElementById('themeLabel');
    if (icon)  icon.className   = isDark ? 'bi bi-sun-fill' : 'bi bi-moon-fill';
    if (label) label.textContent = isDark ? 'Light Mode' : 'Dark Mode';
  }
};

// ── Real-time Clock ───────────────────────────────────────────
function startClock() {
  const el = document.getElementById('realTimeClock');
  if (!el) return;
  const tick = () => {
    const now = new Date();
    el.textContent = now.toLocaleTimeString('en-IN', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
  };
  tick();
  setInterval(tick, 1000);
}

// ── Sidebar Toggle (mobile) ───────────────────────────────────
function initSidebar() {
  const sidebar  = document.getElementById('sidebar');
  const overlay  = document.getElementById('sidebarOverlay');
  const toggleBtn= document.getElementById('sidebarToggle');
  const closeBtn = document.getElementById('sidebarCloseBtn');

  const open  = () => { sidebar?.classList.add('open'); overlay?.classList.add('open'); };
  const close = () => { sidebar?.classList.remove('open'); overlay?.classList.remove('open'); };

  toggleBtn?.addEventListener('click', open);
  closeBtn?.addEventListener('click', close);
  overlay?.addEventListener('click', close);
}

// ── Animated Counters ─────────────────────────────────────────
function animateCounters() {
  document.querySelectorAll('[data-target]').forEach(el => {
    const target = parseInt(el.dataset.target, 10);
    let current  = 0;
    const step   = Math.ceil(target / 30);
    const timer  = setInterval(() => {
      current = Math.min(current + step, target);
      el.textContent = current;
      if (current >= target) clearInterval(timer);
    }, 40);
  });
}

// ── Progress Bar Animation ────────────────────────────────────
function animateProgressBars() {
  document.querySelectorAll('[data-width]').forEach(el => {
    setTimeout(() => { el.style.width = el.dataset.width; }, 300);
  });
}

// ── Global Search (live) ──────────────────────────────────────
function initGlobalSearch() {
  const input   = document.getElementById('globalSearch');
  const results = document.getElementById('searchResults');
  if (!input || !results) return;

  let debounceTimer;
  input.addEventListener('input', () => {
    clearTimeout(debounceTimer);
    const q = input.value.trim();
    if (q.length < 2) { results.style.display = 'none'; return; }
    debounceTimer = setTimeout(() => {
      fetch(`${APP_URL}/api/tasks.php?action=list&search=${encodeURIComponent(q)}`)
        .then(r => r.json())
        .then(data => {
          if (!data.tasks?.length) { results.style.display = 'none'; return; }
          results.innerHTML = data.tasks.slice(0, 6).map(t => `
            <div class="search-result-item" onclick="window.location='${APP_URL}/tasks'">
              <span class="priority-dot priority-${t.priority}"></span>
              <span>${t.title}</span>
              <span class="ms-auto badge status-badge status-${t.status}">${t.status.replace('_',' ')}</span>
            </div>`).join('');
          results.style.display = 'block';
        });
    }, 300);
  });
  document.addEventListener('click', e => {
    if (!input.contains(e.target) && !results.contains(e.target)) results.style.display = 'none';
  });
}

// ── Notifications ─────────────────────────────────────────────
function loadNotifications() {
  fetch(`${APP_URL}/api/tasks.php?action=notifications`)
    .then(r => r.json())
    .then(data => {
      const badge = document.getElementById('notifBadge');
      const list  = document.getElementById('notifList');
      if (!badge || !list) return;

      const count = data.notifications?.length || 0;
      if (count > 0) {
        badge.textContent = count > 9 ? '9+' : count;
        badge.classList.remove('d-none');
        const colors = { danger: 'bi-exclamation-triangle-fill text-danger', warning: 'bi-exclamation-circle-fill text-warning', info: 'bi-info-circle-fill text-info' };
        list.innerHTML = data.notifications.map(n => `
          <div class="notif-item">
            <i class="bi ${colors[n.type] || 'bi-bell'}"></i>
            <span>${n.message}</span>
          </div>`).join('');
      }
      document.getElementById('markAllRead')?.addEventListener('click', () => {
        badge.classList.add('d-none');
        list.innerHTML = '<div class="notif-empty"><i class="bi bi-bell-slash"></i><p>No notifications</p></div>';
      });
    }).catch(() => {});
}

// ── Init ──────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
  ThemeToggle.init();
  startClock();
  initSidebar();
  animateCounters();
  animateProgressBars();
  initGlobalSearch();
  loadNotifications();
});
