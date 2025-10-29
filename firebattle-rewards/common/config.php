<?php
/**
 * Database Configuration
 * FireBattle Rewards - Centralized DB Connection
 */

define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', 'root');
define('DB_NAME', 'firebattle_db');

// Create PDO connection
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    // If database doesn't exist, redirect to install
    if (strpos($e->getMessage(), 'Unknown database') !== false) {
        if (!strpos($_SERVER['REQUEST_URI'], 'install.php')) {
            header('Location: /install/install.php');
            exit;
        }
    } else {
        die("Database connection failed: " . $e->getMessage());
    }
}

// Site Configuration
define('SITE_NAME', 'FireBattle Rewards');
define('SITE_URL', 'http://localhost');
define('UPLOAD_DIR', __DIR__ . '/../assets/uploads/');
define('UPLOAD_URL', '/assets/uploads/');
define('MAX_UPLOAD_SIZE', 5242880); // 5MB

// Timezone
date_default_timezone_set('Asia/Kolkata');
?>
