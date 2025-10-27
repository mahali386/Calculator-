<?php
// Application Configuration
session_start();

// Site Settings
define('SITE_NAME', 'FestivaVerse X');
define('SITE_URL', 'http://localhost/festivaverse');
define('UPLOAD_PATH', __DIR__ . '/../uploads/');
define('UPLOAD_URL', SITE_URL . '/uploads/');

// Security Settings
define('HASH_ALGO', PASSWORD_BCRYPT);
define('HASH_COST', 12);

// XP and Coins Configuration
define('XP_CREATE_GREETING', 10);
define('XP_PLAY_GAME', 5);
define('XP_SHARE_POST', 3);
define('XP_COMMENT', 2);
define('XP_LIKE', 1);

define('COINS_CREATE_GREETING', 5);
define('COINS_PLAY_GAME', 10);
define('COINS_DAILY_LOGIN', 20);

// Level Thresholds
$LEVEL_THRESHOLDS = [
    1 => 0,
    2 => 100,
    3 => 250,
    4 => 500,
    5 => 1000,
    6 => 2000,
    7 => 3500,
    8 => 5500,
    9 => 8000,
    10 => 12000
];

// Language Support
$LANGUAGES = [
    'en' => 'English',
    'hi' => 'हिंदी',
    'or' => 'ଓଡ଼ିଆ'
];

// Timezone
date_default_timezone_set('Asia/Kolkata');

// Error Reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database
require_once __DIR__ . '/database.php';

// Helper Functions
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . SITE_URL . '/login.php');
        exit();
    }
}

function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    $conn->close();
    
    return $user;
}

function addXP($user_id, $xp) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("UPDATE users SET xp = xp + ? WHERE id = ?");
    $stmt->bind_param("ii", $xp, $user_id);
    $stmt->execute();
    $stmt->close();
    
    // Check for level up
    checkLevelUp($user_id);
    
    $conn->close();
}

function addCoins($user_id, $coins) {
    $conn = getDBConnection();
    $stmt = $conn->prepare("UPDATE users SET coins = coins + ? WHERE id = ?");
    $stmt->bind_param("ii", $coins, $user_id);
    $stmt->execute();
    $stmt->close();
    $conn->close();
}

function checkLevelUp($user_id) {
    global $LEVEL_THRESHOLDS;
    
    $conn = getDBConnection();
    $stmt = $conn->prepare("SELECT xp, level FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    $stmt->close();
    
    $current_xp = $user['xp'];
    $current_level = $user['level'];
    $new_level = $current_level;
    
    foreach ($LEVEL_THRESHOLDS as $level => $required_xp) {
        if ($current_xp >= $required_xp && $level > $new_level) {
            $new_level = $level;
        }
    }
    
    if ($new_level > $current_level) {
        $stmt = $conn->prepare("UPDATE users SET level = ? WHERE id = ?");
        $stmt->bind_param("ii", $new_level, $user_id);
        $stmt->execute();
        $stmt->close();
        
        // Award bonus coins for leveling up
        addCoins($user_id, $new_level * 50);
    }
    
    $conn->close();
}

function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}
?>
