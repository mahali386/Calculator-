<?php
// Database configuration
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', 'root');
define('DB_NAME', 'pixconnect_db');

$error = '';
$success = '';
$step = 1;

if (isset($_POST['install'])) {
    // Connect to MySQL
    $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS);
    
    if (!$conn) {
        $error = "Connection failed: " . mysqli_connect_error();
    } else {
        // Create database
        $sql = "CREATE DATABASE IF NOT EXISTS " . DB_NAME;
        if (mysqli_query($conn, $sql)) {
            mysqli_select_db($conn, DB_NAME);
            mysqli_set_charset($conn, "utf8mb4");
            
            // Create users table
            $sql = "CREATE TABLE IF NOT EXISTS users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                full_name VARCHAR(100) NOT NULL,
                username VARCHAR(50) UNIQUE NOT NULL,
                email VARCHAR(100) UNIQUE NOT NULL,
                password VARCHAR(255) NOT NULL,
                bio TEXT,
                profile_pic VARCHAR(255),
                created_at DATETIME NOT NULL,
                status ENUM('active', 'suspended') DEFAULT 'active',
                INDEX idx_username (username),
                INDEX idx_email (email)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
            mysqli_query($conn, $sql);
            
            // Create posts table
            $sql = "CREATE TABLE IF NOT EXISTS posts (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                caption TEXT,
                media_path VARCHAR(255) NOT NULL,
                media_type ENUM('image', 'video') NOT NULL,
                created_at DATETIME NOT NULL,
                likes_count INT DEFAULT 0,
                comments_count INT DEFAULT 0,
                status ENUM('active', 'deleted') DEFAULT 'active',
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                INDEX idx_user_id (user_id),
                INDEX idx_created_at (created_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
            mysqli_query($conn, $sql);
            
            // Create likes table
            $sql = "CREATE TABLE IF NOT EXISTS likes (
                id INT AUTO_INCREMENT PRIMARY KEY,
                post_id INT NOT NULL,
                user_id INT NOT NULL,
                created_at DATETIME NOT NULL,
                FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                UNIQUE KEY unique_like (post_id, user_id),
                INDEX idx_post_id (post_id),
                INDEX idx_user_id (user_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
            mysqli_query($conn, $sql);
            
            // Create comments table
            $sql = "CREATE TABLE IF NOT EXISTS comments (
                id INT AUTO_INCREMENT PRIMARY KEY,
                post_id INT NOT NULL,
                user_id INT NOT NULL,
                comment_text TEXT NOT NULL,
                created_at DATETIME NOT NULL,
                FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                INDEX idx_post_id (post_id),
                INDEX idx_user_id (user_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
            mysqli_query($conn, $sql);
            
            // Create followers table
            $sql = "CREATE TABLE IF NOT EXISTS followers (
                id INT AUTO_INCREMENT PRIMARY KEY,
                follower_id INT NOT NULL,
                following_id INT NOT NULL,
                created_at DATETIME NOT NULL,
                FOREIGN KEY (follower_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (following_id) REFERENCES users(id) ON DELETE CASCADE,
                UNIQUE KEY unique_follow (follower_id, following_id),
                INDEX idx_follower_id (follower_id),
                INDEX idx_following_id (following_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
            mysqli_query($conn, $sql);
            
            // Create notifications table
            $sql = "CREATE TABLE IF NOT EXISTS notifications (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                from_user_id INT NOT NULL,
                type ENUM('like', 'comment', 'follow') NOT NULL,
                message TEXT NOT NULL,
                created_at DATETIME NOT NULL,
                is_read TINYINT(1) DEFAULT 0,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (from_user_id) REFERENCES users(id) ON DELETE CASCADE,
                INDEX idx_user_id (user_id),
                INDEX idx_is_read (is_read)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
            mysqli_query($conn, $sql);
            
            // Create bookmarks table
            $sql = "CREATE TABLE IF NOT EXISTS bookmarks (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                post_id INT NOT NULL,
                created_at DATETIME NOT NULL,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
                UNIQUE KEY unique_bookmark (user_id, post_id),
                INDEX idx_user_id (user_id),
                INDEX idx_post_id (post_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
            mysqli_query($conn, $sql);
            
            // Create reports table
            $sql = "CREATE TABLE IF NOT EXISTS reports (
                id INT AUTO_INCREMENT PRIMARY KEY,
                post_id INT NOT NULL,
                user_id INT NOT NULL,
                reason VARCHAR(100) NOT NULL,
                created_at DATETIME NOT NULL,
                FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                INDEX idx_post_id (post_id),
                INDEX idx_created_at (created_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
            mysqli_query($conn, $sql);
            
            // Create admin table
            $sql = "CREATE TABLE IF NOT EXISTS admin (
                id INT AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(50) UNIQUE NOT NULL,
                password VARCHAR(255) NOT NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
            mysqli_query($conn, $sql);
            
            // Insert default admin
            $admin_username = 'admin';
            $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
            $sql = "INSERT INTO admin (username, password) VALUES (?, ?) ON DUPLICATE KEY UPDATE username=username";
            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "ss", $admin_username, $admin_password);
            mysqli_stmt_execute($stmt);
            
            $success = "Installation completed successfully! Redirecting to login page...";
            $step = 2;
            header("refresh:3;url=login.php");
        } else {
            $error = "Error creating database: " . mysqli_error($conn);
        }
        
        mysqli_close($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Install PixConnect</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#8B5CF6',
                        secondary: '#EC4899',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gradient-to-br from-primary to-secondary min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-2xl">
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center space-x-3 bg-white dark:bg-gray-800 px-6 py-3 rounded-full shadow-lg">
                <i class="fas fa-camera-retro text-3xl text-primary"></i>
                <span class="text-2xl font-bold bg-gradient-to-r from-primary to-secondary bg-clip-text text-transparent">PixConnect</span>
            </div>
        </div>

        <!-- Installation Card -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl p-8">
            <h2 class="text-2xl font-bold text-center mb-6 text-gray-900 dark:text-white">
                <i class="fas fa-download text-primary mr-2"></i>Installation Wizard
            </h2>
            
            <?php if ($error): ?>
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4">
                <i class="fas fa-exclamation-circle mr-2"></i><?php echo $error; ?>
            </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4">
                <i class="fas fa-check-circle mr-2"></i><?php echo $success; ?>
            </div>
            <?php endif; ?>

            <?php if ($step === 1): ?>
            <!-- Installation Info -->
            <div class="mb-6">
                <h3 class="text-lg font-semibold mb-3 text-gray-900 dark:text-white">Database Configuration</h3>
                <div class="bg-gray-100 dark:bg-gray-700 rounded-lg p-4 space-y-2 text-sm">
                    <p><strong>Host:</strong> <?php echo DB_HOST; ?></p>
                    <p><strong>Username:</strong> <?php echo DB_USER; ?></p>
                    <p><strong>Password:</strong> <?php echo DB_PASS; ?></p>
                    <p><strong>Database:</strong> <?php echo DB_NAME; ?></p>
                </div>
            </div>

            <div class="mb-6">
                <h3 class="text-lg font-semibold mb-3 text-gray-900 dark:text-white">Default Admin Credentials</h3>
                <div class="bg-gray-100 dark:bg-gray-700 rounded-lg p-4 space-y-2 text-sm">
                    <p><strong>Username:</strong> admin</p>
                    <p><strong>Password:</strong> admin123</p>
                </div>
                <p class="text-sm text-yellow-600 dark:text-yellow-400 mt-2">
                    <i class="fas fa-exclamation-triangle mr-1"></i>
                    Please change the admin password after first login!
                </p>
            </div>

            <div class="mb-6">
                <h3 class="text-lg font-semibold mb-3 text-gray-900 dark:text-white">What will be installed?</h3>
                <ul class="space-y-2 text-gray-700 dark:text-gray-300">
                    <li><i class="fas fa-check text-green-500 mr-2"></i>Database and all required tables</li>
                    <li><i class="fas fa-check text-green-500 mr-2"></i>User authentication system</li>
                    <li><i class="fas fa-check text-green-500 mr-2"></i>Post management system</li>
                    <li><i class="fas fa-check text-green-500 mr-2"></i>Social features (likes, comments, follows)</li>
                    <li><i class="fas fa-check text-green-500 mr-2"></i>Admin panel</li>
                    <li><i class="fas fa-check text-green-500 mr-2"></i>Notification system</li>
                </ul>
            </div>

            <form method="POST">
                <button type="submit" name="install"
                        class="w-full bg-gradient-to-r from-primary to-secondary text-white py-3 rounded-lg font-semibold hover:shadow-lg transform hover:scale-105 transition duration-200">
                    <i class="fas fa-rocket mr-2"></i>Install PixConnect
                </button>
            </form>
            <?php endif; ?>

            <?php if ($step === 2): ?>
            <div class="text-center py-8">
                <i class="fas fa-check-circle text-6xl text-green-500 mb-4"></i>
                <h3 class="text-2xl font-bold mb-2 text-gray-900 dark:text-white">Installation Complete!</h3>
                <p class="text-gray-600 dark:text-gray-400 mb-6">PixConnect has been successfully installed.</p>
                <div class="space-y-3">
                    <a href="login.php" class="block bg-primary text-white py-3 rounded-lg font-semibold hover:bg-opacity-90 transition">
                        <i class="fas fa-user mr-2"></i>Go to User Login
                    </a>
                    <a href="admin/login.php" class="block bg-secondary text-white py-3 rounded-lg font-semibold hover:bg-opacity-90 transition">
                        <i class="fas fa-shield-alt mr-2"></i>Go to Admin Panel
                    </a>
                </div>
            </div>
            <?php endif; ?>
        </div>

        <!-- Footer -->
        <div class="text-center mt-6 text-white">
            <p class="text-sm">PixConnect v1.0 - Social Media Platform</p>
        </div>
    </div>
</body>
</html>
