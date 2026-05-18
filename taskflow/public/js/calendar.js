// ============================================================
// TaskFlow – calendar.js  (FullCalendar)
// ============================================================

document.addEventListener('DOMContentLoaded', () => {
  const el = document.getElementById('taskCalendar');
  if (!el) return;
  const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';

  const calendar = new FullCalendar.Calendar(el, {
    initialView:      'dayGridMonth',
    headerToolbar: {
      left:   'prev,next today',
      center: 'title',
      right:  'dayGridMonth,timeGridWeek,listWeek'
    },
    height:         'auto',
    editable:       false,
    selectable:     true,
    dayMaxEvents:   3,
    nowIndicator:   true,
    themeSystem:    'bootstrap5',
    eventSources: [{
      url:     APP_URL + '/api/tasks.php?action=calendar',
      failure: () => console.warn('Calendar events failed to load'),
    }],
    eventClick(info) {
      const modal    = new bootstrap.Modal(document.getElementById('calendarTaskModal'));
      const p        = info.event.extendedProps;
      const dateStr  = info.event.startStr.replace('T', ' ').substring(0,16);
      document.getElementById('calTaskTitle').textContent = info.event.title;
      document.getElementById('calTaskBody').innerHTML = `
        <div class="d-flex flex-column gap-2">
          <div><strong>Priority:</strong>
            <span class="badge priority-badge priority-${p.priority} ms-1">${p.priority}</span>
          </div>
          <div><strong>Status:</strong>
            <span class="badge status-badge status-${p.status} ms-1">${p.status.replace('_',' ')}</span>
          </div>
          <div><strong>Due:</strong> ${dateStr}</div>
        </div>`;
      modal.show();
    },
    dayCellDidMount(info) {
      if (isDark) info.el.style.background = '#1e293b';
    },
    eventDidMount(info) {
      // Tooltip on hover
      info.el.title = info.event.title;
    }
  });

  calendar.render();
});
