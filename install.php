<?php
/**
 * BWM DIGITAL STORE - Installation Script
 * 
 * IMPORTANT: Run this file ONCE after setting up config.php
 * After successful installation, DELETE or RESTRICT access to this file!
 * 
 * This script creates all required database tables
 */

ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'config.php';

echo "<!DOCTYPE html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>BWM Digital Store - Installation</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 50px auto; padding: 20px; background: #f5f5f5; }
        .container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { color: #333; border-bottom: 3px solid #4CAF50; padding-bottom: 10px; }
        .success { color: #4CAF50; padding: 10px; background: #e8f5e9; border-radius: 5px; margin: 10px 0; }
        .error { color: #f44336; padding: 10px; background: #ffebee; border-radius: 5px; margin: 10px 0; }
        .warning { color: #ff9800; padding: 10px; background: #fff3e0; border-radius: 5px; margin: 10px 0; }
        .info { color: #2196F3; padding: 10px; background: #e3f2fd; border-radius: 5px; margin: 10px 0; }
    </style>
</head>
<body>
<div class='container'>
<h1>🚀 BWM Digital Store Installation</h1>";

try {
    // Test database connection
    echo "<div class='info'>Testing database connection...</div>";
    $pdo->query("SELECT 1");
    echo "<div class='success'>✓ Database connection successful!</div>";

    // Create users table
    echo "<div class='info'>Creating users table...</div>";
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(200) NOT NULL,
        email VARCHAR(200) UNIQUE NOT NULL,
        password VARCHAR(255) NOT NULL,
        role ENUM('user','seller','admin') DEFAULT 'user',
        wallet_balance DECIMAL(10,2) DEFAULT 0.00,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_email (email),
        INDEX idx_role (role)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    echo "<div class='success'>✓ Users table created</div>";

    // Create sellers table
    echo "<div class='info'>Creating sellers table...</div>";
    $pdo->exec("CREATE TABLE IF NOT EXISTS sellers (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT UNIQUE NOT NULL,
        store_name VARCHAR(200) NOT NULL,
        upi_id VARCHAR(100),
        profile_img VARCHAR(500),
        verified TINYINT(1) DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        INDEX idx_user_id (user_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    echo "<div class='success'>✓ Sellers table created</div>";

    // Create products table
    echo "<div class='info'>Creating products table...</div>";
    $pdo->exec("CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        seller_id INT NOT NULL,
        title VARCHAR(300) NOT NULL,
        description TEXT,
        category VARCHAR(150),
        price DECIMAL(10,2) NOT NULL,
        img_url VARCHAR(500),
        youtube_url VARCHAR(500),
        download_url VARCHAR(1000),
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (seller_id) REFERENCES sellers(user_id) ON DELETE CASCADE,
        INDEX idx_seller_id (seller_id),
        INDEX idx_category (category),
        INDEX idx_created_at (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    echo "<div class='success'>✓ Products table created</div>";

    // Create orders table
    echo "<div class='info'>Creating orders table...</div>";
    $pdo->exec("CREATE TABLE IF NOT EXISTS orders (
        id INT AUTO_INCREMENT PRIMARY KEY,
        buyer_id INT NOT NULL,
        product_id INT NOT NULL,
        amount DECIMAL(10,2) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (buyer_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
        INDEX idx_buyer_id (buyer_id),
        INDEX idx_product_id (product_id),
        UNIQUE KEY unique_purchase (buyer_id, product_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    echo "<div class='success'>✓ Orders table created</div>";

    // Create wallet_requests table
    echo "<div class='info'>Creating wallet_requests table...</div>";
    $pdo->exec("CREATE TABLE IF NOT EXISTS wallet_requests (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        amount DECIMAL(10,2) NOT NULL,
        proof_img VARCHAR(500),
        txn_id VARCHAR(200),
        status ENUM('pending','approved','rejected') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        INDEX idx_user_id (user_id),
        INDEX idx_status (status)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    echo "<div class='success'>✓ Wallet requests table created</div>";

    // Create withdraw_requests table
    echo "<div class='info'>Creating withdraw_requests table...</div>";
    $pdo->exec("CREATE TABLE IF NOT EXISTS withdraw_requests (
        id INT AUTO_INCREMENT PRIMARY KEY,
        seller_id INT NOT NULL,
        upi_id VARCHAR(200) NOT NULL,
        amount DECIMAL(10,2) NOT NULL,
        status ENUM('pending','approved','rejected') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (seller_id) REFERENCES sellers(user_id) ON DELETE CASCADE,
        INDEX idx_seller_id (seller_id),
        INDEX idx_status (status)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    echo "<div class='success'>✓ Withdraw requests table created</div>";

    // Create transactions table
    echo "<div class='info'>Creating transactions table...</div>";
    $pdo->exec("CREATE TABLE IF NOT EXISTS transactions (
        id INT AUTO_INCREMENT PRIMARY KEY,
        sender_id INT NULL,
        receiver_id INT NULL,
        amount DECIMAL(10,2) NOT NULL,
        type VARCHAR(50) NOT NULL,
        fee DECIMAL(10,2) DEFAULT 0.00,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_sender_id (sender_id),
        INDEX idx_receiver_id (receiver_id),
        INDEX idx_type (type)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    echo "<div class='success'>✓ Transactions table created</div>";

    // Create platform_earnings table
    echo "<div class='info'>Creating platform_earnings table...</div>";
    $pdo->exec("CREATE TABLE IF NOT EXISTS platform_earnings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        total DECIMAL(12,2) DEFAULT 0.00,
        last_update TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    
    // Insert initial platform earnings record
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM platform_earnings");
    $result = $stmt->fetch();
    if ($result['count'] == 0) {
        $pdo->exec("INSERT INTO platform_earnings (total) VALUES (0.00)");
    }
    echo "<div class='success'>✓ Platform earnings table created</div>";

    // Create settings table
    echo "<div class='info'>Creating settings table...</div>";
    $pdo->exec("CREATE TABLE IF NOT EXISTS settings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        splash_logo VARCHAR(500) DEFAULT 'https://via.placeholder.com/200x200?text=BWM+STORE',
        splash_text VARCHAR(500) DEFAULT 'BWM DIGITAL STORE',
        platform_fee DECIMAL(5,2) DEFAULT 10.00,
        qr_image VARCHAR(500) DEFAULT 'https://via.placeholder.com/300x300?text=Payment+QR'
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci");
    
    // Insert default settings
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM settings");
    $result = $stmt->fetch();
    if ($result['count'] == 0) {
        $pdo->exec("INSERT INTO settings (splash_logo, splash_text, platform_fee, qr_image) 
                    VALUES ('https://via.placeholder.com/200x200?text=BWM+STORE', 
                            'BWM DIGITAL STORE', 
                            10.00, 
                            'https://via.placeholder.com/300x300?text=Payment+QR')");
    }
    echo "<div class='success'>✓ Settings table created with defaults</div>";

    // Create default admin account
    echo "<div class='info'>Creating default admin account...</div>";
    $adminEmail = 'admin@bwmstore.com';
    $adminPassword = password_hash('admin123', PASSWORD_BCRYPT);
    
    $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM users WHERE email = ?");
    $stmt->execute([$adminEmail]);
    $result = $stmt->fetch();
    
    if ($result['count'] == 0) {
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, wallet_balance) 
                               VALUES (?, ?, ?, 'admin', 0.00)");
        $stmt->execute(['Admin', $adminEmail, $adminPassword]);
        echo "<div class='success'>✓ Default admin account created<br>
              <strong>Email:</strong> admin@bwmstore.com<br>
              <strong>Password:</strong> admin123<br>
              <span style='color: red;'>⚠️ CHANGE THIS PASSWORD IMMEDIATELY!</span></div>";
    } else {
        echo "<div class='warning'>⚠ Admin account already exists</div>";
    }

    echo "<div class='success' style='margin-top: 30px; font-size: 18px;'>
          <strong>🎉 Installation completed successfully!</strong><br><br>
          <strong>Next Steps:</strong><br>
          1. DELETE or RESTRICT access to install.php<br>
          2. Update config.php with your database credentials if not done<br>
          3. Change the default admin password<br>
          4. Visit <a href='splash.html'>splash.html</a> to start using BWM Digital Store<br>
          5. Configure settings in admin panel<br><br>
          <strong>Default Admin Credentials:</strong><br>
          Email: admin@bwmstore.com<br>
          Password: admin123
          </div>";

} catch (PDOException $e) {
    echo "<div class='error'><strong>❌ Installation Failed!</strong><br>";
    echo "Error: " . htmlspecialchars($e->getMessage()) . "</div>";
    echo "<div class='warning'>Please check your database credentials in config.php and try again.</div>";
}

echo "</div></body></html>";
?>
