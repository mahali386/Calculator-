<?php
// Application Configuration
session_start();

// Site Settings
define('SITE_NAME', 'FestivaVerse X');
define('SITE_URL', 'http://localhost/festivaverse');
define('UPLOAD_PATH', __DIR__ . '/../uploads/');
define('UPLOAD_URL', SITE_URL . '/uploads/');

// Security
define('HASH_ALGO', PASSWORD_BCRYPT);
define('HASH_COST', 12);

// Pagination
define('ITEMS_PER_PAGE', 20);

// XP & Rewards
define('XP_CREATE_GREETING', 10);
define('XP_PLAY_GAME', 5);
define('XP_SHARE_POST', 3);
define('XP_COMMENT', 2);
define('XP_LIKE', 1);

define('COINS_CREATE_GREETING', 5);
define('COINS_PLAY_GAME', 10);
define('COINS_WIN_GAME', 20);

// Level Thresholds
$LEVEL_THRESHOLDS = [
    1 => 0,
    2 => 100,
    3 => 250,
    4 => 500,
    5 => 1000,
    6 => 2000,
    7 => 3500,
    8 => 5000,
    9 => 7500,
    10 => 10000
];

// Languages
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
function sanitize($data) {
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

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
    
    // Check level up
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
    }
    
    $conn->close();
}

function getTranslation($key, $lang = 'en') {
    $translations = [
        'en' => [
            'welcome' => 'Welcome to FestivaVerse X',
            'login' => 'Login',
            'signup' => 'Sign Up',
            'logout' => 'Logout',
            'profile' => 'Profile',
            'create_greeting' => 'Create Greeting',
            'games' => 'Games',
            'community' => 'Community',
            'festivals' => 'Festivals',
            'leaderboard' => 'Leaderboard'
        ],
        'hi' => [
            'welcome' => 'फेस्टिवावर्स एक्स में आपका स्वागत है',
            'login' => 'लॉगिन',
            'signup' => 'साइन अप',
            'logout' => 'लॉगआउट',
            'profile' => 'प्रोफ़ाइल',
            'create_greeting' => 'ग्रीटिंग बनाएं',
            'games' => 'खेल',
            'community' => 'समुदाय',
            'festivals' => 'त्योहार',
            'leaderboard' => 'लीडरबोर्ड'
        ],
        'or' => [
            'welcome' => 'ଫେଷ୍ଟିଭାଭର୍ସ ଏକ୍ସକୁ ସ୍ୱାଗତ',
            'login' => 'ଲଗଇନ୍',
            'signup' => 'ସାଇନ ଅପ୍',
            'logout' => 'ଲଗଆଉଟ୍',
            'profile' => 'ପ୍ରୋଫାଇଲ୍',
            'create_greeting' => 'ଗ୍ରୀଟିଂ ସୃଷ୍ଟି କରନ୍ତୁ',
            'games' => 'ଖେଳ',
            'community' => 'ସମ୍ପ୍ରଦାୟ',
            'festivals' => 'ପର୍ବ',
            'leaderboard' => 'ଲିଡରବୋର୍ଡ'
        ]
    ];
    
    return $translations[$lang][$key] ?? $translations['en'][$key] ?? $key;
}
?>
