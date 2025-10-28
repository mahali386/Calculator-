<?php
// Installation script for EchoSphere
$dbHost = '127.0.0.1';
$dbUser = 'root';
$dbPass = 'root';
$dbName = 'echosphere';

$installationComplete = false;
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['install'])) {
    try {
        // Connect to MySQL server
        $conn = new mysqli($dbHost, $dbUser, $dbPass);
        
        if ($conn->connect_error) {
            throw new Exception("Connection failed: " . $conn->connect_error);
        }
        
        // Create database
        $sql = "CREATE DATABASE IF NOT EXISTS $dbName CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
        if (!$conn->query($sql)) {
            throw new Exception("Error creating database: " . $conn->error);
        }
        
        // Select database
        $conn->select_db($dbName);
        
        // Create users table
        $sql = "CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) UNIQUE NOT NULL,
            email VARCHAR(100) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            bio TEXT,
            profile_pic_url VARCHAR(255) DEFAULT '/assets/uploads/default-avatar.svg',
            ai_avatar_id INT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_username (username),
            INDEX idx_email (email)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        $conn->query($sql);
        
        // Create admin table
        $sql = "CREATE TABLE IF NOT EXISTS admin (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) UNIQUE NOT NULL,
            password VARCHAR(255) NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        $conn->query($sql);
        
        // Create echoes table
        $sql = "CREATE TABLE IF NOT EXISTS echoes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            content_type ENUM('text', 'image', 'video', 'voice') NOT NULL,
            content_text TEXT,
            content_url VARCHAR(255),
            is_silent TINYINT(1) DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            INDEX idx_user_id (user_id),
            INDEX idx_created_at (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        $conn->query($sql);
        
        // Create vibes table
        $sql = "CREATE TABLE IF NOT EXISTS vibes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            echo_id INT NOT NULL,
            user_id INT NOT NULL,
            vibe_type ENUM('Chill', 'Funny', 'Deep', 'Inspiring', 'Wild') NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (echo_id) REFERENCES echoes(id) ON DELETE CASCADE,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            UNIQUE KEY unique_vibe (echo_id, user_id),
            INDEX idx_echo_id (echo_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        $conn->query($sql);
        
        // Create followers table
        $sql = "CREATE TABLE IF NOT EXISTS followers (
            id INT AUTO_INCREMENT PRIMARY KEY,
            follower_id INT NOT NULL,
            following_id INT NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (follower_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (following_id) REFERENCES users(id) ON DELETE CASCADE,
            UNIQUE KEY unique_follow (follower_id, following_id),
            INDEX idx_follower (follower_id),
            INDEX idx_following (following_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        $conn->query($sql);
        
        // Create remixes table
        $sql = "CREATE TABLE IF NOT EXISTS remixes (
            id INT AUTO_INCREMENT PRIMARY KEY,
            original_echo_id INT NOT NULL,
            remix_echo_id INT NOT NULL,
            user_id INT NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (original_echo_id) REFERENCES echoes(id) ON DELETE CASCADE,
            FOREIGN KEY (remix_echo_id) REFERENCES echoes(id) ON DELETE CASCADE,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            INDEX idx_original (original_echo_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        $conn->query($sql);
        
        // Create echo_coins table
        $sql = "CREATE TABLE IF NOT EXISTS echo_coins (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            balance INT DEFAULT 0,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            UNIQUE KEY unique_user (user_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        $conn->query($sql);
        
        // Create ai_avatars table
        $sql = "CREATE TABLE IF NOT EXISTS ai_avatars (
            id INT AUTO_INCREMENT PRIMARY KEY,
            user_id INT NOT NULL,
            personality_traits TEXT,
            last_post_at DATETIME,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            UNIQUE KEY unique_user_avatar (user_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        $conn->query($sql);
        
        // Create ai_posts table
        $sql = "CREATE TABLE IF NOT EXISTS ai_posts (
            id INT AUTO_INCREMENT PRIMARY KEY,
            avatar_id INT NOT NULL,
            content TEXT NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (avatar_id) REFERENCES ai_avatars(id) ON DELETE CASCADE,
            INDEX idx_avatar (avatar_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        $conn->query($sql);
        
        // Create reports table
        $sql = "CREATE TABLE IF NOT EXISTS reports (
            id INT AUTO_INCREMENT PRIMARY KEY,
            echo_id INT NOT NULL,
            reported_by_user_id INT NOT NULL,
            reason TEXT,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (echo_id) REFERENCES echoes(id) ON DELETE CASCADE,
            FOREIGN KEY (reported_by_user_id) REFERENCES users(id) ON DELETE CASCADE,
            INDEX idx_echo (echo_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        $conn->query($sql);
        
        // Create rooms table
        $sql = "CREATE TABLE IF NOT EXISTS rooms (
            id INT AUTO_INCREMENT PRIMARY KEY,
            created_by_user_id INT NOT NULL,
            room_name VARCHAR(100) NOT NULL,
            is_active TINYINT(1) DEFAULT 1,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (created_by_user_id) REFERENCES users(id) ON DELETE CASCADE,
            INDEX idx_active (is_active)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        $conn->query($sql);
        
        // Create room_participants table
        $sql = "CREATE TABLE IF NOT EXISTS room_participants (
            id INT AUTO_INCREMENT PRIMARY KEY,
            room_id INT NOT NULL,
            user_id INT NOT NULL,
            joined_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (room_id) REFERENCES rooms(id) ON DELETE CASCADE,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            UNIQUE KEY unique_participant (room_id, user_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        $conn->query($sql);
        
        // Insert default admin
        $adminUsername = 'admin';
        $adminPassword = password_hash('password123', PASSWORD_BCRYPT);
        $stmt = $conn->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $adminUsername, $adminPassword);
        $stmt->execute();
        $stmt->close();
        
        $conn->close();
        
        $installationComplete = true;
        
    } catch (Exception $e) {
        $errorMessage = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Install EchoSphere</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-900 text-white min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full">
        <?php if ($installationComplete): ?>
            <div class="bg-gray-800 rounded-lg p-8 text-center">
                <div class="text-green-500 text-6xl mb-4">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h1 class="text-3xl font-bold mb-4">Installation Complete!</h1>
                <p class="text-gray-400 mb-6">EchoSphere has been successfully installed.</p>
                <div class="bg-gray-700 rounded-lg p-4 mb-6 text-left">
                    <p class="text-sm text-gray-300 mb-2"><strong>Admin Credentials:</strong></p>
                    <p class="text-sm text-gray-400">Username: <span class="text-white">admin</span></p>
                    <p class="text-sm text-gray-400">Password: <span class="text-white">password123</span></p>
                </div>
                <a href="/login.php" class="inline-block bg-purple-600 hover:bg-purple-700 text-white font-semibold py-3 px-6 rounded-lg transition duration-200">
                    Go to Login
                </a>
            </div>
        <?php else: ?>
            <div class="bg-gray-800 rounded-lg p-8">
                <div class="text-center mb-8">
                    <h1 class="text-4xl font-bold mb-2">EchoSphere</h1>
                    <p class="text-gray-400">Installation Setup</p>
                </div>
                
                <?php if ($errorMessage): ?>
                    <div class="bg-red-500 bg-opacity-20 border border-red-500 text-red-500 rounded-lg p-4 mb-6">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <?php echo htmlspecialchars($errorMessage); ?>
                    </div>
                <?php endif; ?>
                
                <div class="mb-6">
                    <h2 class="text-xl font-semibold mb-4">Database Configuration</h2>
                    <div class="bg-gray-700 rounded-lg p-4 space-y-2 text-sm">
                        <p><span class="text-gray-400">Host:</span> <span class="text-white">127.0.0.1</span></p>
                        <p><span class="text-gray-400">Username:</span> <span class="text-white">root</span></p>
                        <p><span class="text-gray-400">Password:</span> <span class="text-white">root</span></p>
                        <p><span class="text-gray-400">Database:</span> <span class="text-white">echosphere</span></p>
                    </div>
                </div>
                
                <div class="mb-6">
                    <h2 class="text-xl font-semibold mb-4">What will be installed?</h2>
                    <ul class="space-y-2 text-sm text-gray-400">
                        <li><i class="fas fa-check text-green-500 mr-2"></i> Database and tables</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i> Default admin account</li>
                        <li><i class="fas fa-check text-green-500 mr-2"></i> Required configurations</li>
                    </ul>
                </div>
                
                <form method="POST">
                    <button type="submit" name="install" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-semibold py-3 px-6 rounded-lg transition duration-200">
                        <i class="fas fa-download mr-2"></i> Install EchoSphere
                    </button>
                </form>
            </div>
        <?php endif; ?>
    </div>
    
    <script src="/assets/js/custom.js"></script>
</body>
</html>
