<?php
// Set theme BEFORE any HTML output to prevent flash
$_pageTheme = SessionManager::get('user_theme', 'light');
?><!DOCTYPE html>
<html lang="en" data-bs-theme="<?= $_pageTheme ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="TaskFlow – Advanced To-Do List Management System. Organize your tasks, track progress, and boost productivity.">
    <meta name="author" content="TaskFlow">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' | ' : '' ?>TaskFlow</title>
    <link rel="icon" href="<?= APP_URL ?>/public/images/favicon.svg" type="image/svg+xml">

    <!-- CRITICAL: Apply theme immediately to prevent flash -->
    <script>
        (function(){
            var t = '<?= $_pageTheme ?>';
            document.documentElement.setAttribute('data-bs-theme', t);
            if (t === 'dark') document.documentElement.classList.add('dark-init');
        })();
    </script>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Animate.css -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">

    <!-- App CSS -->
    <link href="<?= APP_URL ?>/public/css/style.css" rel="stylesheet">
    <?php if (isset($extraCss)): ?>
        <?= $extraCss ?>
    <?php endif; ?>
</head>
<body>
