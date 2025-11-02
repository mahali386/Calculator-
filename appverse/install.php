<?php
// Installation script for AppVerse
$page_title = "Installation";

// Check if already installed
if (file_exists(__DIR__ . '/common/installed.lock')) {
    die('AppVerse is already installed. Please delete the installed.lock file to reinstall.');
}

$error = '';
$success = '';
$step = isset($_POST['step']) ? $_POST['step'] : 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $step == 2) {
    // Database configuration
    $db_host = '127.0.0.1';
    $db_user = 'root';
    $db_pass = 'root';
    $db_name = 'appverse_db';
    
    try {
        // Create connection without database
        $conn = new mysqli($db_host, $db_user, $db_pass);
        
        if ($conn->connect_error) {
            throw new Exception("Connection failed: " . $conn->connect_error);
        }
        
        // Create database
        $sql = "CREATE DATABASE IF NOT EXISTS $db_name CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
        if (!$conn->query($sql)) {
            throw new Exception("Error creating database: " . $conn->error);
        }
        
        // Select database
        $conn->select_db($db_name);
        
        // Create tables
        $tables = [
            // Users table
            "CREATE TABLE IF NOT EXISTS users (
                id INT AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(50) NOT NULL UNIQUE,
                email VARCHAR(100) NOT NULL UNIQUE,
                password VARCHAR(255) NOT NULL,
                role ENUM('user', 'developer') DEFAULT 'user',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_email (email),
                INDEX idx_role (role)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
            
            // Admin table
            "CREATE TABLE IF NOT EXISTS admin (
                id INT AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(50) NOT NULL UNIQUE,
                password VARCHAR(255) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
            
            // Categories table
            "CREATE TABLE IF NOT EXISTS categories (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(50) NOT NULL UNIQUE,
                icon_class VARCHAR(50) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
            
            // Apps table
            "CREATE TABLE IF NOT EXISTS apps (
                id INT AUTO_INCREMENT PRIMARY KEY,
                developer_id INT NOT NULL,
                name VARCHAR(100) NOT NULL,
                description TEXT,
                category_id INT NOT NULL,
                version VARCHAR(20) DEFAULT '1.0.0',
                size VARCHAR(20) DEFAULT '0 MB',
                icon_url VARCHAR(255),
                app_file_url VARCHAR(255),
                status ENUM('pending', 'published', 'rejected') DEFAULT 'pending',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                FOREIGN KEY (developer_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE,
                INDEX idx_status (status),
                INDEX idx_category (category_id),
                INDEX idx_developer (developer_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
            
            // App screenshots table
            "CREATE TABLE IF NOT EXISTS app_screenshots (
                id INT AUTO_INCREMENT PRIMARY KEY,
                app_id INT NOT NULL,
                image_url VARCHAR(255) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (app_id) REFERENCES apps(id) ON DELETE CASCADE,
                INDEX idx_app (app_id)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
            
            // Reviews table
            "CREATE TABLE IF NOT EXISTS reviews (
                id INT AUTO_INCREMENT PRIMARY KEY,
                app_id INT NOT NULL,
                user_id INT NOT NULL,
                rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
                comment TEXT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (app_id) REFERENCES apps(id) ON DELETE CASCADE,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                UNIQUE KEY unique_user_app_review (user_id, app_id),
                INDEX idx_app (app_id),
                INDEX idx_rating (rating)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
            
            // Downloads table
            "CREATE TABLE IF NOT EXISTS downloads (
                id INT AUTO_INCREMENT PRIMARY KEY,
                app_id INT NOT NULL,
                user_id INT NOT NULL,
                download_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (app_id) REFERENCES apps(id) ON DELETE CASCADE,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                INDEX idx_app (app_id),
                INDEX idx_user (user_id),
                INDEX idx_time (download_time)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
            
            // App views table
            "CREATE TABLE IF NOT EXISTS app_views (
                id INT AUTO_INCREMENT PRIMARY KEY,
                app_id INT NOT NULL,
                user_id INT NOT NULL,
                view_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (app_id) REFERENCES apps(id) ON DELETE CASCADE,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                INDEX idx_app (app_id),
                INDEX idx_user (user_id),
                INDEX idx_time (view_time)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
            
            // Featured apps table
            "CREATE TABLE IF NOT EXISTS featured_apps (
                id INT AUTO_INCREMENT PRIMARY KEY,
                app_id INT NOT NULL,
                start_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                end_date TIMESTAMP NULL,
                FOREIGN KEY (app_id) REFERENCES apps(id) ON DELETE CASCADE,
                INDEX idx_app (app_id),
                INDEX idx_dates (start_date, end_date)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci"
        ];
        
        foreach ($tables as $table_sql) {
            if (!$conn->query($table_sql)) {
                throw new Exception("Error creating table: " . $conn->error);
            }
        }
        
        // Insert default admin
        $admin_username = 'admin';
        $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO admin (username, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $admin_username, $admin_password);
        $stmt->execute();
        $stmt->close();
        
        // Insert default categories
        $categories = [
            ['Games', 'fa-gamepad'],
            ['Tools', 'fa-wrench'],
            ['Productivity', 'fa-briefcase'],
            ['Social', 'fa-users'],
            ['Entertainment', 'fa-film'],
            ['Education', 'fa-graduation-cap'],
            ['Health', 'fa-heartbeat'],
            ['Shopping', 'fa-shopping-cart'],
            ['Music', 'fa-music'],
            ['Photography', 'fa-camera']
        ];
        
        $stmt = $conn->prepare("INSERT INTO categories (name, icon_class) VALUES (?, ?)");
        foreach ($categories as $category) {
            $stmt->bind_param("ss", $category[0], $category[1]);
            $stmt->execute();
        }
        $stmt->close();
        
        // Create upload directories
        $upload_dirs = [
            __DIR__ . '/assets/uploads',
            __DIR__ . '/assets/uploads/app_icons',
            __DIR__ . '/assets/uploads/app_screenshots'
        ];
        
        foreach ($upload_dirs as $dir) {
            if (!file_exists($dir)) {
                mkdir($dir, 0755, true);
            }
        }
        
        // Create lock file
        file_put_contents(__DIR__ . '/common/installed.lock', date('Y-m-d H:i:s'));
        
        $conn->close();
        
        $success = "Installation completed successfully! Redirecting to login page...";
        header("refresh:3;url=login.php");
        
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Install AppVerse</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        dark: {
                            bg: '#0f172a',
                            card: '#1e293b',
                            hover: '#334155',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-dark-bg text-gray-100 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-2xl w-full">
        <div class="text-center mb-8">
            <i class="fas fa-cube text-6xl text-blue-500 mb-4"></i>
            <h1 class="text-4xl font-bold bg-gradient-to-r from-blue-500 to-purple-600 bg-clip-text text-transparent">AppVerse</h1>
            <p class="text-gray-400 mt-2">Installation Wizard</p>
        </div>
        
        <div class="bg-dark-card rounded-lg shadow-xl p-8 border border-gray-700">
            <?php if ($error): ?>
                <div class="bg-red-500/10 border border-red-500 text-red-500 rounded-lg p-4 mb-6">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="bg-green-500/10 border border-green-500 text-green-500 rounded-lg p-4 mb-6">
                    <i class="fas fa-check-circle mr-2"></i>
                    <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($step == 1): ?>
                <h2 class="text-2xl font-bold mb-6">Welcome to AppVerse</h2>
                
                <div class="space-y-4 mb-8">
                    <div class="flex items-start space-x-3">
                        <i class="fas fa-check-circle text-green-500 mt-1"></i>
                        <div>
                            <h3 class="font-semibold">Database Setup</h3>
                            <p class="text-gray-400 text-sm">Automatically creates database and tables</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-3">
                        <i class="fas fa-check-circle text-green-500 mt-1"></i>
                        <div>
                            <h3 class="font-semibold">Default Admin Account</h3>
                            <p class="text-gray-400 text-sm">Username: <code class="bg-dark-bg px-2 py-1 rounded">admin</code> | Password: <code class="bg-dark-bg px-2 py-1 rounded">admin123</code></p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-3">
                        <i class="fas fa-check-circle text-green-500 mt-1"></i>
                        <div>
                            <h3 class="font-semibold">Upload Directories</h3>
                            <p class="text-gray-400 text-sm">Creates necessary folders for app uploads</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-3">
                        <i class="fas fa-check-circle text-green-500 mt-1"></i>
                        <div>
                            <h3 class="font-semibold">Default Categories</h3>
                            <p class="text-gray-400 text-sm">Pre-populates app categories</p>
                        </div>
                    </div>
                </div>
                
                <div class="bg-yellow-500/10 border border-yellow-500 text-yellow-500 rounded-lg p-4 mb-6">
                    <i class="fas fa-info-circle mr-2"></i>
                    <strong>Database Configuration:</strong> Host: 127.0.0.1, User: root, Password: root, Database: appverse_db
                </div>
                
                <form method="POST">
                    <input type="hidden" name="step" value="2">
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition">
                        <i class="fas fa-rocket mr-2"></i>Start Installation
                    </button>
                </form>
            <?php endif; ?>
        </div>
        
        <p class="text-center text-gray-400 text-sm mt-6">
            &copy; <?php echo date('Y'); ?> AppVerse. All rights reserved.
        </p>
    </div>
    
    <script src="/appverse/assets/js/main.js"></script>
</body>
</html>
