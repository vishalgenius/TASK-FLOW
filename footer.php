<!-- ============================================================
     Toast Container
============================================================ -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" id="toastContainer"></div>

<!-- ============================================================
     Scripts
============================================================ -->
<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- SortableJS (Drag & Drop) -->
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>

<!-- App JS -->
<script>
    // Expose globals to JS
    window.APP_URL    = '<?= APP_URL ?>';
    window.CSRF_TOKEN = '<?= SessionManager::getCsrfToken() ?>';
    window.USER_ID    = <?= SessionManager::getUserId() ?? 0 ?>;
    window.USER_THEME = '<?= SessionManager::get('user_theme', 'light') ?>';
</script>
<script src="<?= APP_URL ?>/public/js/app.js"></script>
<?php if (isset($extraJs)): ?>
    <?= $extraJs ?>
<?php endif; ?>
</body>
</html>
