// ============================================================
// TaskFlow – dashboard.js
// ============================================================

document.addEventListener('DOMContentLoaded', () => {
  initDonutChart();
  initCategoryChart();
});

function initDonutChart() {
  const ctx = document.getElementById('donutChart');
  if (!ctx || !window.CHART_DATA) return;
  const d = window.CHART_DATA;
  const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
  new Chart(ctx, {
    type: 'doughnut',
    data: {
      labels: ['Completed', 'Pending', 'In Progress', 'Overdue'],
      datasets: [{
        data: [d.completed, d.pending, d.in_progress, d.overdue],
        backgroundColor: ['#10b981','#f59e0b','#06b6d4','#ef4444'],
        borderWidth: 3,
        borderColor: isDark ? '#1e293b' : '#ffffff',
        hoverBorderWidth: 4,
      }]
    },
    options: {
      cutout: '72%',
      responsive: true,
      maintainAspectRatio: false,
      animation: { animateRotate: true, duration: 1000 },
      plugins: {
        legend: { display: false },
        tooltip: {
          callbacks: {
            label: ctx => ` ${ctx.label}: ${ctx.raw} tasks`
          }
        }
      }
    }
  });
}

function initCategoryChart() {
  const ctx = document.getElementById('categoryChart');
  if (!ctx || !window.CATEGORY_DATA || !window.CATEGORY_DATA.length) return;
  const cats = window.CATEGORY_DATA;
  const isDark = document.documentElement.getAttribute('data-bs-theme') === 'dark';
  new Chart(ctx, {
    type: 'bar',
    data: {
      labels: cats.map(c => c.name),
      datasets: [
        {
          label: 'Total',
          data: cats.map(c => c.total),
          backgroundColor: cats.map(c => c.color + '40'),
          borderColor: cats.map(c => c.color),
          borderWidth: 2,
          borderRadius: 6,
        },
        {
          label: 'Completed',
          data: cats.map(c => c.completed),
          backgroundColor: cats.map(c => c.color + 'cc'),
          borderColor: cats.map(c => c.color),
          borderWidth: 2,
          borderRadius: 6,
        }
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      animation: { duration: 1000 },
      plugins: {
        legend: {
          labels: { color: isDark ? '#94a3b8' : '#64748b', font: { family: 'Inter' } }
        }
      },
      scales: {
        x: {
          ticks: { color: isDark ? '#94a3b8' : '#64748b' },
          grid:  { color: isDark ? '#334155' : '#f1f5f9' }
        },
        y: {
          beginAtZero: true,
          ticks: { stepSize: 1, color: isDark ? '#94a3b8' : '#64748b' },
          grid:  { color: isDark ? '#334155' : '#f1f5f9' }
        }
      }
    }
  });
}
