<?php
// ============================================================
// TaskFlow – Application Configuration
// ============================================================

define('APP_NAME',    'TaskFlow');
define('APP_VERSION', '1.0.0');
define('APP_URL',     'http://localhost/taskflow');
define('APP_ENV',     'development'); // 'production' on live server

// Timezone
date_default_timezone_set('Asia/Kolkata');

// Paths
defined('ROOT_PATH')   || define('ROOT_PATH',   dirname(__DIR__));
defined('APP_PATH')    || define('APP_PATH',    ROOT_PATH . '/app');
defined('PUBLIC_PATH') || define('PUBLIC_PATH', ROOT_PATH . '/public');
defined('UPLOAD_PATH') || define('UPLOAD_PATH', PUBLIC_PATH . '/uploads/profiles');
defined('UPLOAD_URL')  || define('UPLOAD_URL',  APP_URL . '/public/uploads/profiles');

// File Upload
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5 MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/png', 'image/gif', 'image/webp']);

// Session
define('SESSION_NAME',     'taskflow_session');
define('SESSION_LIFETIME', 7 * 24 * 60 * 60); // 7 days
define('REMEMBER_ME_DAYS', 30);

// Security
define('CSRF_TOKEN_NAME', 'csrf_token');
define('MAX_LOGIN_ATTEMPTS', 5);
define('LOCKOUT_DURATION', 15); // minutes

// Password Reset
define('RESET_TOKEN_EXPIRY', 60); // minutes

// PHPMailer (SMTP) – update these for production
define('MAIL_HOST',       'smtp.gmail.com');
define('MAIL_PORT',       587);
define('MAIL_USERNAME',   'your_email@gmail.com');
define('MAIL_PASSWORD',   'your_app_password');
define('MAIL_FROM_EMAIL', 'noreply@taskflow.com');
define('MAIL_FROM_NAME',  APP_NAME);
define('MAIL_ENABLED',    false); // Set to true when SMTP is configured

// Pagination
define('TASKS_PER_PAGE', 20);
