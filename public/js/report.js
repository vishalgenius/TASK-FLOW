// ============================================================
// TaskFlow – report.js  (PDF Generation using jsPDF + autoTable)
// ============================================================

window.downloadPDFReport = async function () {
  const btn = document.getElementById('downloadReportBtn');
  if (btn) {
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Generating…';
  }

  try {
    const res  = await fetch(APP_URL + '/api/report.php');
    const data = await res.json();
    if (!data.success) { Toast.show('Failed to load report data.', 'danger'); return; }

    const { jsPDF } = window.jspdf;
    const doc = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });

    const W = doc.internal.pageSize.getWidth();
    let y   = 0;

    // ── Header Banner ─────────────────────────────────────────
    doc.setFillColor(99, 102, 241);
    doc.rect(0, 0, W, 40, 'F');

    // Gradient overlay
    doc.setFillColor(139, 92, 246);
    doc.rect(W / 2, 0, W / 2, 40, 'F');

    doc.setTextColor(255, 255, 255);
    doc.setFont('helvetica', 'bold');
    doc.setFontSize(22);
    doc.text('⚡ TaskFlow', 14, 16);

    doc.setFontSize(10);
    doc.setFont('helvetica', 'normal');
    doc.text('Task Management Report', 14, 24);
    doc.text('Generated: ' + data.generated_at, 14, 31);

    // User info (right side)
    doc.setFontSize(10);
    doc.text(data.user.name,         W - 14, 16, { align: 'right' });
    doc.text(data.user.email,        W - 14, 23, { align: 'right' });
    doc.text('Member since: ' + data.user.member_since, W - 14, 30, { align: 'right' });

    y = 48;

    // ── Summary Stats ─────────────────────────────────────────
    doc.setTextColor(30, 41, 59);
    doc.setFont('helvetica', 'bold');
    doc.setFontSize(13);
    doc.text('Summary Overview', 14, y);
    y += 7;

    const s = data.stats;
    const pct = s.total > 0 ? Math.round((s.completed / s.total) * 100) : 0;

    const statBoxes = [
      { label: 'Total Tasks',  value: s.total,       color: [99,102,241] },
      { label: 'Completed',    value: s.completed,   color: [16,185,129] },
      { label: 'Pending',      value: s.pending,     color: [245,158,11] },
      { label: 'Overdue',      value: s.overdue,     color: [239,68,68]  },
    ];

    const boxW = (W - 28 - 9) / 4;
    statBoxes.forEach((box, i) => {
      const x = 14 + i * (boxW + 3);
      doc.setFillColor(...box.color);
      doc.roundedRect(x, y, boxW, 22, 3, 3, 'F');
      doc.setTextColor(255,255,255);
      doc.setFont('helvetica', 'bold');
      doc.setFontSize(16);
      doc.text(String(box.value), x + boxW / 2, y + 11, { align: 'center' });
      doc.setFontSize(8);
      doc.setFont('helvetica', 'normal');
      doc.text(box.label, x + boxW / 2, y + 18, { align: 'center' });
    });

    y += 28;

    // Progress bar
    doc.setTextColor(30, 41, 59);
    doc.setFont('helvetica', 'bold');
    doc.setFontSize(10);
    doc.text(`Completion Rate: ${pct}%`, 14, y);
    y += 4;
    doc.setFillColor(226, 232, 240);
    doc.roundedRect(14, y, W - 28, 6, 3, 3, 'F');
    if (pct > 0) {
      doc.setFillColor(99, 102, 241);
      doc.roundedRect(14, y, (W - 28) * (pct / 100), 6, 3, 3, 'F');
    }
    y += 12;

    // ── Category Breakdown ────────────────────────────────────
    if (data.breakdown && data.breakdown.length) {
      doc.setFont('helvetica', 'bold');
      doc.setFontSize(13);
      doc.setTextColor(30, 41, 59);
      doc.text('Category Breakdown', 14, y);
      y += 3;

      doc.autoTable({
        startY: y,
        head:   [['Category', 'Total Tasks', 'Completed', 'Completion %']],
        body:   data.breakdown.map(b => [
          b.name,
          b.total,
          b.completed,
          b.total > 0 ? Math.round((b.completed / b.total) * 100) + '%' : '0%'
        ]),
        styles:      { font: 'helvetica', fontSize: 9, cellPadding: 4 },
        headStyles:  { fillColor: [99, 102, 241], textColor: 255, fontStyle: 'bold' },
        alternateRowStyles: { fillColor: [248, 250, 252] },
        margin: { left: 14, right: 14 },
      });
      y = doc.lastAutoTable.finalY + 10;
    }

    // ── All Tasks Table ───────────────────────────────────────
    if (data.tasks && data.tasks.length) {
      doc.setFont('helvetica', 'bold');
      doc.setFontSize(13);
      doc.setTextColor(30, 41, 59);
      doc.text('All Tasks (' + data.tasks.length + ')', 14, y);
      y += 3;

      const priorityColor = { high: [239,68,68], medium: [245,158,11], low: [16,185,129] };

      doc.autoTable({
        startY: y,
        head:   [['#', 'Title', 'Category', 'Priority', 'Status', 'Due Date']],
        body:   data.tasks.map((t, i) => [
          i + 1,
          t.title.length > 45 ? t.title.substring(0, 45) + '…' : t.title,
          t.category_name || '—',
          t.priority.charAt(0).toUpperCase() + t.priority.slice(1),
          t.status.replace('_', ' ').replace(/\b\w/g, c => c.toUpperCase()),
          t.due_date ? t.due_date : '—',
        ]),
        styles:      { font: 'helvetica', fontSize: 8, cellPadding: 3, overflow: 'linebreak' },
        headStyles:  { fillColor: [15, 23, 42], textColor: 255, fontStyle: 'bold' },
        alternateRowStyles: { fillColor: [248, 250, 252] },
        columnStyles: {
          0: { cellWidth: 8 },
          1: { cellWidth: 70 },
          3: { halign: 'center' },
          4: { halign: 'center' },
          5: { cellWidth: 24, halign: 'center' },
        },
        didDrawCell(hookData) {
          if (hookData.section === 'body' && hookData.column.index === 3) {
            const priority = data.tasks[hookData.row.index]?.priority;
            if (priority && priorityColor[priority]) {
              const { x, y: cy, width, height } = hookData.cell;
              doc.setFillColor(...priorityColor[priority]);
              doc.roundedRect(x + 2, cy + height / 2 - 3.5, width - 4, 7, 2, 2, 'F');
              doc.setTextColor(255,255,255);
              doc.setFontSize(7);
              doc.text(priority.charAt(0).toUpperCase() + priority.slice(1), x + width / 2, cy + height / 2 + 1, { align:'center' });
              doc.setTextColor(0);
            }
          }
        },
        margin: { left: 14, right: 14 },
      });
    }

    // ── Footer on each page ────────────────────────────────────
    const totalPages = doc.internal.getNumberOfPages();
    for (let p = 1; p <= totalPages; p++) {
      doc.setPage(p);
      doc.setFillColor(248, 250, 252);
      doc.rect(0, doc.internal.pageSize.getHeight() - 10, W, 10, 'F');
      doc.setTextColor(100, 116, 139);
      doc.setFontSize(8);
      doc.setFont('helvetica', 'normal');
      doc.text('TaskFlow Report  •  Confidential', 14, doc.internal.pageSize.getHeight() - 3);
      doc.text(`Page ${p} of ${totalPages}`, W - 14, doc.internal.pageSize.getHeight() - 3, { align: 'right' });
    }

    // ── Save ──────────────────────────────────────────────────
    const fileName = 'TaskFlow_Report_' + new Date().toISOString().split('T')[0] + '.pdf';
    doc.save(fileName);
    Toast.show('📄 Report downloaded successfully!', 'success');

  } catch (err) {
    console.error(err);
    Toast.show('Error generating PDF. Please try again.', 'danger');
  } finally {
    if (btn) {
      btn.disabled = false;
      btn.innerHTML = '<i class="bi bi-file-earmark-pdf me-2"></i>Download PDF Report';
    }
  }
};
