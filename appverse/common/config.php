<?php
// Database Configuration
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', 'root');
define('DB_NAME', 'appverse_db');

// Site Configuration
define('SITE_NAME', 'AppVerse');
define('SITE_URL', 'http://localhost/appverse');
define('ADMIN_EMAIL', 'admin@appverse.com');

// Upload Configuration
define('UPLOAD_PATH', __DIR__ . '/../assets/uploads/');
define('APP_ICONS_PATH', UPLOAD_PATH . 'app_icons/');
define('APP_SCREENSHOTS_PATH', UPLOAD_PATH . 'app_screenshots/');
define('MAX_FILE_SIZE', 50 * 1024 * 1024); // 50MB

// Session Configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Set to 1 if using HTTPS

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Timezone
date_default_timezone_set('UTC');
?>
