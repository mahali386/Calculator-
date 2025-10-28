<?php
// Installation Script for EchoSphere

$db_host = '127.0.0.1';
$db_user = 'root';
$db_pass = 'root';
$db_name = 'echosphere';

$success_messages = [];
$error_messages = [];

// Connect to MySQL
$conn = new mysqli($db_host, $db_user, $db_pass);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create Database
$sql = "CREATE DATABASE IF NOT EXISTS $db_name CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if ($conn->query($sql) === TRUE) {
    $success_messages[] = "Database created successfully";
} else {
    $error_messages[] = "Error creating database: " . $conn->error;
}

// Select Database
$conn->select_db($db_name);

// Create Tables
$tables = [
    "users" => "CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        email VARCHAR(100) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        bio TEXT,
        profile_pic_url VARCHAR(255) DEFAULT 'default-avatar.png',
        ai_avatar_id INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_username (username),
        INDEX idx_email (email)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    "admin" => "CREATE TABLE IF NOT EXISTS admin (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    "echoes" => "CREATE TABLE IF NOT EXISTS echoes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        content_type ENUM('text', 'image', 'video', 'voice') DEFAULT 'text',
        content_text TEXT,
        content_url VARCHAR(255),
        is_silent BOOLEAN DEFAULT FALSE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        INDEX idx_user_id (user_id),
        INDEX idx_created_at (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    "vibes" => "CREATE TABLE IF NOT EXISTS vibes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        echo_id INT NOT NULL,
        user_id INT NOT NULL,
        vibe_type ENUM('Chill', 'Funny', 'Deep', 'Inspiring', 'Wild') NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (echo_id) REFERENCES echoes(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        UNIQUE KEY unique_vibe (echo_id, user_id),
        INDEX idx_echo_id (echo_id),
        INDEX idx_user_id (user_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    "followers" => "CREATE TABLE IF NOT EXISTS followers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        follower_id INT NOT NULL,
        following_id INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (follower_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (following_id) REFERENCES users(id) ON DELETE CASCADE,
        UNIQUE KEY unique_follow (follower_id, following_id),
        INDEX idx_follower (follower_id),
        INDEX idx_following (following_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    "remixes" => "CREATE TABLE IF NOT EXISTS remixes (
        id INT AUTO_INCREMENT PRIMARY KEY,
        original_echo_id INT NOT NULL,
        remix_echo_id INT NOT NULL,
        user_id INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (original_echo_id) REFERENCES echoes(id) ON DELETE CASCADE,
        FOREIGN KEY (remix_echo_id) REFERENCES echoes(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        INDEX idx_original (original_echo_id),
        INDEX idx_remix (remix_echo_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    "echo_coins" => "CREATE TABLE IF NOT EXISTS echo_coins (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT UNIQUE NOT NULL,
        balance INT DEFAULT 0,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        INDEX idx_user_id (user_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    "ai_avatars" => "CREATE TABLE IF NOT EXISTS ai_avatars (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT UNIQUE NOT NULL,
        personality_traits TEXT,
        last_post_at TIMESTAMP NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        INDEX idx_user_id (user_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    "ai_posts" => "CREATE TABLE IF NOT EXISTS ai_posts (
        id INT AUTO_INCREMENT PRIMARY KEY,
        avatar_id INT NOT NULL,
        content TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (avatar_id) REFERENCES ai_avatars(id) ON DELETE CASCADE,
        INDEX idx_avatar_id (avatar_id),
        INDEX idx_created_at (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    "reports" => "CREATE TABLE IF NOT EXISTS reports (
        id INT AUTO_INCREMENT PRIMARY KEY,
        echo_id INT NOT NULL,
        reported_by_user_id INT NOT NULL,
        reason TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (echo_id) REFERENCES echoes(id) ON DELETE CASCADE,
        FOREIGN KEY (reported_by_user_id) REFERENCES users(id) ON DELETE CASCADE,
        INDEX idx_echo_id (echo_id),
        INDEX idx_reported_by (reported_by_user_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    "rooms" => "CREATE TABLE IF NOT EXISTS rooms (
        id INT AUTO_INCREMENT PRIMARY KEY,
        created_by_user_id INT NOT NULL,
        room_name VARCHAR(100) NOT NULL,
        is_active BOOLEAN DEFAULT TRUE,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (created_by_user_id) REFERENCES users(id) ON DELETE CASCADE,
        INDEX idx_created_by (created_by_user_id),
        INDEX idx_is_active (is_active)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    "amplifies" => "CREATE TABLE IF NOT EXISTS amplifies (
        id INT AUTO_INCREMENT PRIMARY KEY,
        echo_id INT NOT NULL,
        user_id INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (echo_id) REFERENCES echoes(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        UNIQUE KEY unique_amplify (echo_id, user_id),
        INDEX idx_echo_id (echo_id),
        INDEX idx_user_id (user_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
    
    "comments" => "CREATE TABLE IF NOT EXISTS comments (
        id INT AUTO_INCREMENT PRIMARY KEY,
        echo_id INT NOT NULL,
        user_id INT NOT NULL,
        comment_text TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (echo_id) REFERENCES echoes(id) ON DELETE CASCADE,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        INDEX idx_echo_id (echo_id),
        INDEX idx_user_id (user_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
];

foreach ($tables as $table_name => $sql) {
    if ($conn->query($sql) === TRUE) {
        $success_messages[] = "Table '$table_name' created successfully";
    } else {
        $error_messages[] = "Error creating table '$table_name': " . $conn->error;
    }
}

// Insert default admin
$admin_username = 'admin';
$admin_password = password_hash('password123', PASSWORD_BCRYPT);

$check_admin = $conn->query("SELECT id FROM admin WHERE username = '$admin_username'");
if ($check_admin->num_rows == 0) {
    $sql = "INSERT INTO admin (username, password) VALUES ('$admin_username', '$admin_password')";
    if ($conn->query($sql) === TRUE) {
        $success_messages[] = "Default admin created (username: admin, password: password123)";
    } else {
        $error_messages[] = "Error creating admin: " . $conn->error;
    }
} else {
    $success_messages[] = "Admin already exists";
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EchoSphere Installation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl p-8 max-w-2xl w-full">
        <div class="text-center mb-8">
            <i class="fas fa-broadcast-tower text-6xl text-purple-600 mb-4"></i>
            <h1 class="text-4xl font-bold text-gray-800 mb-2">EchoSphere</h1>
            <p class="text-gray-600">Installation Complete</p>
        </div>
        
        <?php if (!empty($success_messages)): ?>
        <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6">
            <div class="flex items-start">
                <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                <div class="flex-1">
                    <h3 class="text-green-800 font-semibold mb-2">Success</h3>
                    <ul class="text-green-700 text-sm space-y-1">
                        <?php foreach ($success_messages as $msg): ?>
                        <li><?php echo htmlspecialchars($msg); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <?php if (!empty($error_messages)): ?>
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6">
            <div class="flex items-start">
                <i class="fas fa-exclamation-circle text-red-500 mt-1 mr-3"></i>
                <div class="flex-1">
                    <h3 class="text-red-800 font-semibold mb-2">Errors</h3>
                    <ul class="text-red-700 text-sm space-y-1">
                        <?php foreach ($error_messages as $msg): ?>
                        <li><?php echo htmlspecialchars($msg); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <div class="bg-gray-50 rounded-lg p-6 mb-6">
            <h3 class="font-semibold text-gray-800 mb-3">Default Credentials</h3>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-600">Admin Username:</span>
                    <span class="font-mono font-semibold">admin</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Admin Password:</span>
                    <span class="font-mono font-semibold">password123</span>
                </div>
            </div>
        </div>
        
        <div class="flex gap-4">
            <a href="login.php" class="flex-1 bg-purple-600 hover:bg-purple-700 text-white font-semibold py-3 px-6 rounded-lg text-center transition duration-200">
                <i class="fas fa-user mr-2"></i>User Login
            </a>
            <a href="admin/login.php" class="flex-1 bg-gray-800 hover:bg-gray-900 text-white font-semibold py-3 px-6 rounded-lg text-center transition duration-200">
                <i class="fas fa-shield-alt mr-2"></i>Admin Panel
            </a>
        </div>
        
        <p class="text-center text-gray-500 text-sm mt-6">
            <i class="fas fa-info-circle mr-1"></i>
            Please delete install.php after installation for security
        </p>
    </div>
</body>
</html>
