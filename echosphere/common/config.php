<?php
// Database Configuration
define('DB_HOST', '127.0.0.1');
define('DB_USER', 'root');
define('DB_PASS', 'root');
define('DB_NAME', 'echosphere');

// Application Configuration
define('APP_NAME', 'EchoSphere');
define('BASE_URL', 'http://localhost');
define('UPLOAD_DIR', __DIR__ . '/../assets/uploads/');
define('MAX_FILE_SIZE', 10485760); // 10MB
define('DEFAULT_AVATAR', '/assets/uploads/default-avatar.svg');

// Create database connection
function getDBConnection() {
    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }
        
        $conn->set_charset("utf8mb4");
        return $conn;
    } catch (Exception $e) {
        die("Database connection error: " . $e->getMessage());
    }
}

// Check if database exists
function checkDatabaseExists() {
    try {
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS);
        $result = $conn->query("SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = '" . DB_NAME . "'");
        $exists = $result && $result->num_rows > 0;
        $conn->close();
        return $exists;
    } catch (Exception $e) {
        return false;
    }
}

// Redirect to install if database doesn't exist
if (!checkDatabaseExists() && basename($_SERVER['PHP_SELF']) != 'install.php') {
    header('Location: /install.php');
    exit();
}
?>
