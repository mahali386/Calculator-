<?php
session_start();

// Database configuration
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', 'root');
define('DB_NAME', 'pixconnect_db');

// Create database connection
$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Set charset to UTF-8
mysqli_set_charset($conn, "utf8mb4");

// Base URL configuration
define('BASE_URL', '/PixConnect');

// Upload directories
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('PROFILE_PIC_DIR', UPLOAD_DIR . 'profile_pics/');
define('POST_DIR', UPLOAD_DIR . 'posts/');

// Helper function to check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Helper function to check if user is admin
function isAdmin() {
    return isset($_SESSION['admin_id']);
}

// Helper function to redirect
function redirect($page) {
    header("Location: " . BASE_URL . "/" . $page);
    exit();
}

// Helper function to sanitize input
function sanitize($data) {
    global $conn;
    return mysqli_real_escape_string($conn, trim(htmlspecialchars($data)));
}

// Helper function to format time ago
function timeAgo($timestamp) {
    $time = strtotime($timestamp);
    $diff = time() - $time;
    
    if ($diff < 60) {
        return $diff . 's ago';
    } elseif ($diff < 3600) {
        return floor($diff / 60) . 'm ago';
    } elseif ($diff < 86400) {
        return floor($diff / 3600) . 'h ago';
    } elseif ($diff < 604800) {
        return floor($diff / 86400) . 'd ago';
    } else {
        return date('M j, Y', $time);
    }
}

// Get theme preference
if (!isset($_SESSION['theme'])) {
    $_SESSION['theme'] = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'dark';
}

// Handle theme toggle
if (isset($_POST['toggle_theme'])) {
    $_SESSION['theme'] = $_SESSION['theme'] === 'dark' ? 'light' : 'dark';
    setcookie('theme', $_SESSION['theme'], time() + (86400 * 365), '/');
    header("Location: " . $_SERVER['PHP_SELF']);
    exit();
}

$theme = $_SESSION['theme'];
?>
